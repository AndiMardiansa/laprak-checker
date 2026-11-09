<?php

namespace App\Jobs;

use App\Models\ActivityLog;
use App\Models\Report;
use App\Services\EvaluationScoringService;
use App\Services\GeminiService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class AnalyzeReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Jumlah maksimum percobaan eksekusi antrean.
     */
    public int $tries = 2;

    /**
     * Waktu tunggu eksekusi sebelum timeout (detik).
     */
    public int $timeout = 180;

    /**
     * Create a new job instance.
     */
    public function __construct(public Report $report)
    {
    }

    /**
     * Jalankan proses evaluasi laporan oleh Gemini AI dan simpan hasilnya.
     */
    public function handle(GeminiService $geminiService, EvaluationScoringService $scoringService): void
    {
        $this->report->update([
            'status' => Report::STATUS_PROCESSING,
            'error_message' => null,
        ]);

        $absolutePath = Storage::disk('local')->path($this->report->stored_path);

        if (! file_exists($absolutePath)) {
            throw new Exception("Berkas fisik PDF laporan tidak ditemukan pada: {$absolutePath}");
        }

        $hint = [
            'student_name' => $this->report->student_name,
            'nim' => $this->report->nim,
            'course' => $this->report->course,
            'topic' => $this->report->topic,
            'page_count' => $this->report->page_count,
        ];

        // 1. Panggil evaluasi Google Gemini AI
        $aiResult = $geminiService->evaluatePdf($absolutePath, $hint);

        // 2. Hitung nilai akhir dan simpan evaluasi ke database
        $scoringService->saveEvaluation($this->report, $aiResult);
    }

    /**
     * Tangani kegagalan eksekusi job jika terjadi error kritis.
     */
    public function failed(Throwable $exception): void
    {
        Log::error("Kegagalan pada AnalyzeReportJob ID {$this->report->id}: {$exception->getMessage()}");

        $this->report->update([
            'status' => Report::STATUS_FAILED,
            'error_message' => $exception->getMessage(),
        ]);

        ActivityLog::record(
            $this->report->user_id,
            'REPORT_EVALUATION_FAILED',
            "Evaluasi AI laporan '{$this->report->original_name}' gagal: {$exception->getMessage()}"
        );
    }
}
