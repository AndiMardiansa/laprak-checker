<?php

namespace App\Http\Controllers;

use App\Http\Requests\Report\UploadReportRequest;
use App\Models\ActivityLog;
use App\Models\Report;
use App\Services\PdfAnalysisService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Tampilkan formulir unggah berkas PDF laporan praktikum.
     */
    public function create(): View
    {
        return view('reports.create', [
            'maxSizeMb' => config('laprak.max_upload_size_mb', 15),
        ]);
    }

    /**
     * Simpan file PDF ke private storage, ekstrak metadata teks, dan catat laporan.
     */
    public function store(UploadReportRequest $request, PdfAnalysisService $pdfService): RedirectResponse
    {
        $file = $request->file('report_file');
        $originalName = $file->getClientOriginalName();
        $user = $request->user();

        // 1. Buat nama file penyimpanan yang unik dan aman
        $storedFilename = sprintf(
            'report_%s_%s.%s',
            now()->format('Ymd_His'),
            Str::random(12),
            $file->getClientOriginalExtension()
        );

        // 2. Simpan ke private storage (storage/app/private/reports/ atau storage/app/reports/)
        $storageDir = config('laprak.storage_directory', 'reports');
        $storedPath = $file->storeAs($storageDir, $storedFilename, 'local');

        $absolutePath = Storage::disk('local')->path($storedPath);

        // 3. Ekstraksi struktur dan metadata PDF
        $pageCount = 1;
        $isScanned = false;
        $extractedMeta = [];

        try {
            $analysisResult = $pdfService->parsePdf($absolutePath);
            $pageCount = $analysisResult['page_count'] ?? 1;
            $isScanned = $analysisResult['is_scanned'] ?? false;
            $extractedMeta = $analysisResult['detected_metadata'] ?? [];
        } catch (Exception $e) {
            // Log warning tetapi lanjutkan penyimpanan laporan
        }

        // 4. Siapkan nilai kolom metadata (prioritaskan input formulir, fallback ke ekstraksi teks PDF)
        $studentName = $request->input('student_name') ?: ($extractedMeta['student_name'] ?? null);
        $nim = $request->input('nim') ?: ($extractedMeta['nim'] ?? null);
        $course = $request->input('course') ?: ($extractedMeta['course'] ?? null);
        $topic = $request->input('topic') ?: ($extractedMeta['topic'] ?? null);

        // 5. Simpan record laporan ke database
        $report = Report::create([
            'user_id' => $user->id,
            'original_name' => $originalName,
            'stored_path' => $storedPath,
            'student_name' => $studentName,
            'nim' => $nim,
            'course' => $course,
            'topic' => $topic,
            'page_count' => $pageCount,
            'status' => Report::STATUS_PENDING,
            'error_message' => null,
        ]);

        // 6. Catat log aktivitas
        ActivityLog::record(
            $user->id,
            'REPORT_UPLOAD',
            "Pengguna {$user->name} mengunggah berkas '{$originalName}' ({$pageCount} halaman".($isScanned ? ', terdeteksi dokumen hasil scan' : '').').'
        );

        $flashMessage = "Laporan '{$originalName}' berhasil diunggah ({$pageCount} halaman) dan siap untuk dievaluasi oleh Gemini AI.";

        // Jika rute evaluasi/analisis sudah tersedia di tahap berikutnya, arahkan langsung ke analisis
        if (Route::has('evaluations.analyze')) {
            return redirect()->route('evaluations.analyze', $report)->with('status', $flashMessage);
        }

        return redirect()->route('dashboard')->with('status', $flashMessage);
    }

    /**
     * Unduh berkas PDF laporan asli dengan pengecekan otorisasi.
     */
    public function download(Report $report): StreamedResponse|RedirectResponse
    {
        Gate::authorize('download', $report);

        if (! Storage::disk('local')->exists($report->stored_path)) {
            return redirect()->back()->withErrors([
                'file' => 'Berkas PDF fisik tidak ditemukan di sistem penyimpanan server.',
            ]);
        }

        return Storage::disk('local')->download($report->stored_path, $report->original_name);
    }

    /**
     * Hapus berkas laporan dan evaluasinya (Khusus Admin).
     */
    public function destroy(Report $report): RedirectResponse
    {
        Gate::authorize('delete', $report);

        $reportName = $report->original_name;

        // Hapus berkas fisik dari private storage
        if (Storage::disk('local')->exists($report->stored_path)) {
            Storage::disk('local')->delete($report->stored_path);
        }

        $report->delete();

        ActivityLog::record(
            auth()->id(),
            'REPORT_DELETE',
            "Admin menghapus laporan '{$reportName}' beserta hasil evaluasinya."
        );

        return redirect()->back()->with('status', "Laporan '{$reportName}' berhasil dihapus.");
    }
}
