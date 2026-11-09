<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\EvaluationScoringService;
use App\Services\GeminiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class EvaluationController extends Controller
{
    /**
     * Jalankan analisis dokumen laporan menggunakan Gemini AI secara interaktif.
     */
    public function analyze(
        Report $report,
        GeminiService $geminiService,
        EvaluationScoringService $scoringService
    ): RedirectResponse {
        Gate::authorize('view', $report);

        if (! $geminiService->isConfigured()) {
            return redirect()->route('reports.show', $report)->withErrors([
                'gemini' => 'Google Gemini API Key belum dikonfigurasi di file .env (GEMINI_API_KEY). Silakan masukkan API key Anda di pengaturan atau file .env.',
            ]);
        }

        $report->update([
            'status' => Report::STATUS_PROCESSING,
            'error_message' => null,
        ]);

        $absolutePath = Storage::disk('local')->path($report->stored_path);

        if (! file_exists($absolutePath)) {
            $report->update([
                'status' => Report::STATUS_FAILED,
                'error_message' => 'Berkas PDF fisik tidak ditemukan pada server penyimpanan.',
            ]);

            return redirect()->route('reports.show', $report)->withErrors([
                'file' => 'Berkas PDF fisik tidak ditemukan pada penyimpanan server.',
            ]);
        }

        try {
            $hint = [
                'student_name' => $report->student_name,
                'nim' => $report->nim,
                'course' => $report->course,
                'topic' => $report->topic,
                'page_count' => $report->page_count,
            ];

            // 1. Analisis multimodal dokumen melalui Gemini AI
            $geminiResult = $geminiService->evaluatePdf($absolutePath, $hint);

            // 2. Kalkulasi nilai dan simpan evaluasi ke database
            $evaluation = $scoringService->saveEvaluation($report, $geminiResult);

            return redirect()->route('reports.show', $report)->with(
                'status',
                "Evaluasi dokumen '{$report->original_name}' berhasil diselesaikan oleh Gemini AI! Nilai Akhir: {$evaluation->final_score} ({$evaluation->category})."
            );
        } catch (Throwable $e) {
            $report->update([
                'status' => Report::STATUS_FAILED,
                'error_message' => $e->getMessage(),
            ]);

            return redirect()->route('reports.show', $report)->withErrors([
                'eval' => 'Proses evaluasi laporan oleh Gemini AI gagal: '.$e->getMessage(),
            ]);
        }
    }

    /**
     * Tampilkan lembar hasil evaluasi detail laporan praktikum mahasiswa.
     */
    public function show(Report $report): View
    {
        Gate::authorize('view', $report);

        $report->load(['user', 'evaluation.details']);

        return view('evaluations.show', [
            'report' => $report,
            'evaluation' => $report->evaluation,
        ]);
    }

    /**
     * Ekspor lembar hasil penilaian resmi ke dalam format PDF standar.
     */
    public function exportPdf(Report $report): Response|RedirectResponse
    {
        Gate::authorize('download', $report);

        if (! $report->evaluation) {
            return redirect()->route('reports.show', $report)->withErrors([
                'eval' => 'Laporan ini belum selesai dievaluasi, lembar PDF penilaian belum tersedia.',
            ]);
        }

        $report->load(['user', 'evaluation.details']);
        $evaluation = $report->evaluation;

        $pdf = Pdf::loadView('evaluations.pdf', [
            'report' => $report,
            'evaluation' => $evaluation,
        ]);

        $pdf->setPaper('a4', 'portrait');

        $safeName = Str::slug($report->student_name ?: 'Mahasiswa', '_');
        $safeNim = Str::slug($report->nim ?: 'NIM', '_');
        $filename = "Lembar_Penilaian_LAPRAK_{$safeNim}_{$safeName}.pdf";

        return $pdf->download($filename);
    }
}
