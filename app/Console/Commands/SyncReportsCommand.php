<?php

namespace App\Console\Commands;

use App\Models\Report;
use App\Models\User;
use App\Services\PdfAnalysisService;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SyncReportsCommand extends Command
{
    protected $signature = 'laprak:sync-reports';
    protected $description = 'Sinkronisasi berkas PDF di private storage ke tabel reports database';

    public function handle(PdfAnalysisService $pdfService): int
    {
        $this->info('Memulai sinkronisasi berkas PDF di storage/app/private/reports/...');

        $files = glob(storage_path('app/private/reports/report_*.pdf'));
        if (empty($files)) {
            $this->warn('Tidak ada berkas PDF ditemukan di direktori private storage.');
            return 0;
        }

        $user = User::where('role', User::ROLE_ASISTEN)->first()
            ?? User::where('role', User::ROLE_DOSEN)->first()
            ?? User::first();

        if (! $user) {
            $this->error('Tidak ada akun pengguna di database. Jalankan php artisan db:seed terlebih dahulu.');
            return 1;
        }

        $restored = 0;
        $skipped = 0;

        foreach ($files as $file) {
            $filename = basename($file);
            $relPath = 'reports/' . $filename;

            // Jangan duplikasi jika sudah terdaftar
            if (Report::where('stored_path', $relPath)->exists()) {
                $skipped++;
                continue;
            }

            $pageCount = 1;
            $meta = [];

            try {
                $parsed = $pdfService->parsePdf($file);
                $pageCount = $parsed['page_count'] ?? 1;
                $meta = $parsed['detected_metadata'] ?? [];
            } catch (Exception $e) {
                // Ignore PDF parse errors for damaged or encrypted files
            }

            $cleanStudent = $this->cleanString($meta['student_name'] ?? null);
            $cleanNim = $this->cleanString($meta['nim'] ?? null);
            $cleanCourse = $this->cleanString($meta['course'] ?? null);
            $cleanTopic = $this->cleanString($meta['topic'] ?? null);

            $originalName = $cleanStudent
                ? ('Laporan_' . Str::slug($cleanStudent) . '.pdf')
                : ('Laporan_Praktikum_' . substr($filename, 0, 24) . '.pdf');

            Report::create([
                'user_id' => $user->id,
                'original_name' => $originalName,
                'stored_path' => $relPath,
                'student_name' => $cleanStudent,
                'nim' => $cleanNim,
                'course' => $cleanCourse,
                'topic' => $cleanTopic,
                'page_count' => $pageCount,
                'status' => Report::STATUS_PENDING,
            ]);

            $restored++;
        }

        $this->info("Sinkronisasi Selesai! Berhasil memulihkan {$restored} laporan praktikum ke database. ({$skipped} laporan sudah ada).");

        return 0;
    }

    protected function cleanString(?string $string): ?string
    {
        if ($string === null) {
            return null;
        }

        // Hilangkan karakter non-UTF8 atau biner rusak
        $cleaned = mb_convert_encoding($string, 'UTF-8', 'UTF-8');
        $cleaned = preg_replace('/[^\P{C}\n]+/u', '', $cleaned);
        $cleaned = trim(preg_replace('/\s+/', ' ', $cleaned));

        return !empty($cleaned) ? Str::limit($cleaned, 250, '') : null;
    }
}
