<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Evaluation;
use App\Models\EvaluationDetail;
use App\Models\Report;
use Exception;
use Illuminate\Support\Facades\DB;

class EvaluationScoringService
{
    /**
     * Menghitung total skor, nilai akhir (0-100), dan kategori rubrik secara matematis di backend.
     *
     * @param  array  $criteria  Daftar kriteria hasil validasi (masing-masing skor 0-5)
     * @return array Hasil kalkulasi nilai dan kategori mutu
     */
    public function calculateScores(array $criteria): array
    {
        $totalScore = 0;
        $normalizedCriteria = [];

        foreach ($criteria as $item) {
            $key = $item['key'] ?? 'unknown';
            $score = (int) ($item['score'] ?? 0);

            // Validasi batas skor 0 - 5
            $score = max(0, min(5, $score));

            $totalScore += $score;

            $normalizedCriteria[] = array_merge($item, [
                'score' => $score,
            ]);
        }

        // Rumus Resmi: Nilai Akhir = (Total Skor / 20) * 100
        $finalScore = ($totalScore / 20.0) * 100.0;
        $finalScore = round($finalScore, 2);

        // Penentuan Kategori Nilai Berdasarkan Rubrik Resmi
        $category = $this->determineGradeCategory($finalScore);

        return [
            'total_score' => (float) $totalScore,
            'final_score' => (float) $finalScore,
            'category' => $category,
            'criteria' => $normalizedCriteria,
        ];
    }

    /**
     * Menentukan kategori mutu berdasarkan nilai akhir (0-100).
     */
    public function determineGradeCategory(float $score): string
    {
        return match (true) {
            $score >= 90.0 => 'Sangat Baik',
            $score >= 80.0 => 'Baik',
            $score >= 70.0 => 'Cukup',
            $score >= 60.0 => 'Kurang',
            default => 'Sangat Kurang',
        };
    }

    /**
     * Menyimpan hasil evaluasi AI dan rincian skor ke dalam database melalui database transaction.
     *
     * @param  Report  $report  Model laporan yang sedang dievaluasi
     * @param  array  $aiPayload  Hasil evaluasi yang telah tervalidasi dari GeminiService
     * @return Evaluation Model evaluasi yang berhasil disimpan
     *
     * @throws Exception Jika penyimpanan database gagal
     */
    public function saveEvaluation(Report $report, array $aiPayload): Evaluation
    {
        return DB::transaction(function () use ($report, $aiPayload) {
            // 1. Hitung ulang total skor dan nilai akhir secara ketat di backend
            $scoring = $this->calculateScores($aiPayload['criteria'] ?? []);

            // 2. Perbarui metadata laporan praktikum
            $report->update([
                'student_name' => $report->student_name ?: ($aiPayload['student_name'] ?? null),
                'nim' => $report->nim ?: ($aiPayload['nim'] ?? null),
                'course' => $report->course ?: ($aiPayload['course'] ?? null),
                'topic' => $report->topic ?: ($aiPayload['topic'] ?? null),
                'page_count' => $aiPayload['page_count'] ?? $report->page_count,
                'status' => Report::STATUS_COMPLETED,
                'error_message' => null,
            ]);

            // 3. Simpan atau perbarui entitas induk evaluasi
            $evaluation = Evaluation::updateOrCreate(
                ['report_id' => $report->id],
                [
                    'total_score' => $scoring['total_score'],
                    'final_score' => $scoring['final_score'],
                    'category' => $scoring['category'],
                    'conclusion' => $aiPayload['conclusion'] ?? 'Evaluasi laporan praktikum selesai diproses.',
                    'limitations' => $aiPayload['limitations'] ?? [],
                    'recommendations' => $aiPayload['recommendations'] ?? ['high' => [], 'medium' => [], 'low' => []],
                    'raw_response' => $aiPayload['raw_response'] ?? null,
                ]
            );

            // 4. Bersihkan rincian evaluasi sebelumnya jika ada (re-evaluasi)
            $evaluation->details()->delete();

            // 5. Simpan 4 rincian kriteria rubrik
            foreach ($scoring['criteria'] as $criterion) {
                EvaluationDetail::create([
                    'evaluation_id' => $evaluation->id,
                    'criterion_key' => $criterion['key'],
                    'criterion_name' => $criterion['name'],
                    'score' => $criterion['score'],
                    'findings' => $criterion['findings'] ?? '',
                    'evidence' => $criterion['evidence'] ?? [],
                    'weaknesses' => $criterion['weaknesses'] ?? null,
                ]);
            }

            // 6. Catat aktivitas audit
            ActivityLog::record(
                $report->user_id,
                'REPORT_EVALUATED',
                "Evaluasi AI untuk laporan '{$report->original_name}' selesai. Skor: {$scoring['total_score']}/20 (Nilai: {$scoring['final_score']} - {$scoring['category']})."
            );

            return $evaluation->load('details');
        });
    }
}
