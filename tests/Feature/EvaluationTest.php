<?php

namespace Tests\Feature;

use App\Models\Evaluation;
use App\Models\Report;
use App\Models\User;
use App\Services\EvaluationScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EvaluationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Uji rumus perhitungan skor matematis resmi: (Total Skor / 20) * 100.
     */
    public function test_evaluation_scoring_service_calculates_scores_and_categories_correctly(): void
    {
        $service = new EvaluationScoringService();

        // Contoh Rubrik Resmi: 5, 4, 4, 3 => Total: 16, Nilai: 80, Kategori: Baik
        $criteriaSample = [
            ['key' => 'kelengkapan', 'name' => 'Kelengkapan Komponen', 'score' => 5],
            ['key' => 'kualitas', 'name' => 'Kualitas Penulisan Hasil Praktikum', 'score' => 4],
            ['key' => 'refleksi', 'name' => 'Ulasan/Refleksi Praktikum', 'score' => 4],
            ['key' => 'kerapian', 'name' => 'Kerapian Penulisan', 'score' => 3],
        ];

        $result = $service->calculateScores($criteriaSample);

        $this->assertEquals(16.0, $result['total_score']);
        $this->assertEquals(80.0, $result['final_score']);
        $this->assertEquals('Baik', $result['category']);

        // Uji Nilai Sempurna: 5, 5, 5, 5 => Total: 20, Nilai: 100, Kategori: Sangat Baik
        $perfectCriteria = [
            ['key' => 'kelengkapan', 'score' => 5],
            ['key' => 'kualitas', 'score' => 5],
            ['key' => 'refleksi', 'score' => 5],
            ['key' => 'kerapian', 'score' => 5],
        ];
        $perfectResult = $service->calculateScores($perfectCriteria);
        $this->assertEquals(20.0, $perfectResult['total_score']);
        $this->assertEquals(100.0, $perfectResult['final_score']);
        $this->assertEquals('Sangat Baik', $perfectResult['category']);

        // Uji Kategori Nilai Lainnya
        $this->assertEquals('Cukup', $service->determineGradeCategory(75.0));
        $this->assertEquals('Kurang', $service->determineGradeCategory(65.0));
        $this->assertEquals('Sangat Kurang', $service->determineGradeCategory(50.0));
    }

    /**
     * Uji penyimpanan hasil evaluasi dan 4 rincian kriteria ke database.
     */
    public function test_save_evaluation_stores_evaluation_and_details_in_database(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Scoring',
            'email' => 'scoring@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $report = Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'LAPRAK_Jaringan_Modul1.pdf',
            'stored_path' => 'reports/sample_jaringan.pdf',
            'status' => Report::STATUS_PENDING,
        ]);

        $aiPayload = [
            'student_name' => 'Fajar Pratama',
            'nim' => '20210801122',
            'course' => 'Jaringan Komputer',
            'topic' => 'Subnetting IPv4',
            'page_count' => 12,
            'criteria' => [
                ['key' => 'kelengkapan', 'name' => 'Kelengkapan Komponen', 'score' => 5, 'findings' => 'Semua ada', 'evidence' => [['page' => 2, 'detail' => 'Pretest lengkap']]],
                ['key' => 'kualitas', 'name' => 'Kualitas Penulisan', 'score' => 4, 'findings' => 'Screenshot jelas', 'evidence' => []],
                ['key' => 'refleksi', 'name' => 'Ulasan/Refleksi', 'score' => 4, 'findings' => 'Ulasan kendala router', 'evidence' => []],
                ['key' => 'kerapian', 'name' => 'Kerapian Penulisan', 'score' => 4, 'findings' => 'Margin konsisten', 'evidence' => []],
            ],
            'recommendations' => ['high' => ['Lengkapi caption router']],
            'conclusion' => 'Laporan sangat memadai.',
            'limitations' => ['Analisis berbasis teks dan gambar'],
        ];

        $service = new EvaluationScoringService();
        $evaluation = $service->saveEvaluation($report, $aiPayload);

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'student_name' => 'Fajar Pratama',
            'status' => Report::STATUS_COMPLETED,
        ]);

        $this->assertDatabaseHas('evaluations', [
            'report_id' => $report->id,
            'total_score' => 17.0,
            'final_score' => 85.0,
            'category' => 'Baik',
        ]);

        $this->assertDatabaseCount('evaluation_details', 4);
    }

    /**
     * Uji halaman lembar evaluasi (show) menampilkan skor, bukti temuan, dan rekomendasi.
     */
    public function test_evaluation_show_screen_displays_criteria_evidence_and_scores(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Viewer',
            'email' => 'viewer@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $report = Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'LAPRAK_Kripto.pdf',
            'stored_path' => 'reports/kripto.pdf',
            'student_name' => 'Nur Aini',
            'nim' => '20210801050',
            'course' => 'Kriptografi',
            'topic' => 'RSA Encryption',
            'page_count' => 15,
            'status' => Report::STATUS_COMPLETED,
        ]);

        $eval = Evaluation::create([
            'report_id' => $report->id,
            'total_score' => 18.0,
            'final_score' => 90.0,
            'category' => 'Sangat Baik',
            'conclusion' => 'Analisis matematika RSA sangat mendalam.',
        ]);

        $eval->details()->create([
            'criterion_key' => 'kelengkapan',
            'criterion_name' => 'Kelengkapan Komponen',
            'score' => 5,
            'findings' => 'Komponen lengkap',
            'evidence' => [['page' => 3, 'detail' => 'Bukti pretest ditemukan']],
        ]);

        $response = $this->actingAs($dosen)->get("/reports/{$report->id}");

        $response->assertStatus(200);
        $response->assertSee('Hasil Evaluasi Laporan');
        $response->assertSee('Nur Aini');
        $response->assertSee('20210801050');
        $response->assertSee('90');
        $response->assertSee('Sangat Baik');
        $response->assertSee('Bukti pretest ditemukan');
    }

    /**
     * Uji endpoint evaluasi analyze memicu Gemini AI dan memperbarui database via Http::fake().
     */
    public function test_analyze_endpoint_triggers_gemini_and_updates_report(): void
    {
        Storage::fake('local');
        Config::set('laprak.gemini.api_key', 'valid_test_key');

        $dosen = User::create([
            'name' => 'Dosen AI',
            'email' => 'dosen.ai@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        Storage::disk('local')->put('reports/laprak_test.pdf', '%PDF-1.4 Mock Dummy Content');

        $report = Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'laprak_test.pdf',
            'stored_path' => 'reports/laprak_test.pdf',
            'status' => Report::STATUS_PENDING,
        ]);

        $mockJsonResult = json_encode([
            'student_name' => 'Bambang Sudiro',
            'nim' => '20210801033',
            'course' => 'Kecerdasan Buatan',
            'topic' => 'Machine Learning Klasifikasi',
            'page_count' => 14,
            'criteria' => [
                ['key' => 'kelengkapan', 'name' => 'Kelengkapan Komponen', 'score' => 5, 'findings' => 'Semua komponen ada', 'evidence' => []],
                ['key' => 'kualitas', 'name' => 'Kualitas Penulisan', 'score' => 5, 'findings' => 'Screenshot sangat jelas', 'evidence' => []],
                ['key' => 'refleksi', 'name' => 'Ulasan/Refleksi', 'score' => 5, 'findings' => 'Analisis akurasi model tajam', 'evidence' => []],
                ['key' => 'kerapian', 'name' => 'Kerapian Penulisan', 'score' => 5, 'findings' => 'Format standar rapi', 'evidence' => []],
            ],
            'recommendations' => ['high' => [], 'medium' => [], 'low' => []],
            'conclusion' => 'Laporan sempurna.',
            'limitations' => [],
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [['text' => $mockJsonResult]]]],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($dosen)->post("/reports/{$report->id}/analyze");

        $response->assertRedirect("/reports/{$report->id}");
        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'student_name' => 'Bambang Sudiro',
            'status' => Report::STATUS_COMPLETED,
        ]);

        $this->assertDatabaseHas('evaluations', [
            'report_id' => $report->id,
            'final_score' => 100.0,
            'category' => 'Sangat Baik',
        ]);
    }

    /**
     * Uji pemanggilan analisis AI melalui metode HTTP GET (redirect pasca-upload).
     */
    public function test_instructor_can_trigger_analyze_via_get_request(): void
    {
        config(['laprak.gemini.api_key' => 'AIzaSyTestingMockKeyValid']);

        $dosen = User::create([
            'name' => 'Dosen GET Analyze',
            'email' => 'dosen.get@test.com',
            'password' => '123',
            'role' => User::ROLE_DOSEN,
        ]);

        Storage::disk('local')->put('reports/sample_get.pdf', '%PDF-1.4 mock pdf content');

        $report = Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'laporan_get.pdf',
            'stored_path' => 'reports/sample_get.pdf',
            'student_name' => 'Siti Nurhaliza',
            'nim' => '2023001',
            'course' => 'Pemrograman Web',
            'topic' => 'Laravel REST API',
            'page_count' => 5,
            'status' => Report::STATUS_PENDING,
        ]);

        $mockJsonResult = json_encode([
            'student_name' => 'Siti Nurhaliza',
            'nim' => '2023001',
            'course' => 'Pemrograman Web',
            'topic' => 'Laravel REST API',
            'page_count' => 5,
            'criteria' => [
                ['key' => 'kelengkapan', 'name' => 'Kelengkapan Komponen', 'score' => 5, 'findings' => 'Lengkap', 'evidence' => []],
                ['key' => 'kualitas', 'name' => 'Kualitas Penulisan', 'score' => 5, 'findings' => 'Bagus', 'evidence' => []],
                ['key' => 'refleksi', 'name' => 'Ulasan/Refleksi', 'score' => 5, 'findings' => 'Refleksi mendalam', 'evidence' => []],
                ['key' => 'kerapian', 'name' => 'Kerapian Penulisan', 'score' => 5, 'findings' => 'Rapi sekali', 'evidence' => []],
            ],
            'recommendations' => ['high' => [], 'medium' => [], 'low' => []],
            'conclusion' => 'Laporan sangat baik.',
            'limitations' => [],
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [['text' => $mockJsonResult]]]],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($dosen)->get("/reports/{$report->id}/analyze");

        $response->assertRedirect("/reports/{$report->id}");
        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => Report::STATUS_COMPLETED,
        ]);
        $this->assertDatabaseHas('evaluations', [
            'report_id' => $report->id,
            'final_score' => 100.0,
            'category' => 'Sangat Baik',
        ]);
    }

    /**
     * Uji proteksi otorisasi: Dosen lain tidak dapat melihat hasil evaluasi laporan dosen lain.
     */
    public function test_unauthorized_user_cannot_view_other_users_evaluation(): void
    {
        $dosenA = User::create(['name' => 'Dosen A', 'email' => 'a@test.com', 'password' => '123', 'role' => User::ROLE_DOSEN]);
        $dosenB = User::create(['name' => 'Dosen B', 'email' => 'b@test.com', 'password' => '123', 'role' => User::ROLE_DOSEN]);
        $admin = User::create(['name' => 'Admin User', 'email' => 'admin.eval@test.com', 'password' => '123', 'role' => User::ROLE_ADMIN]);

        $reportA = Report::create([
            'user_id' => $dosenA->id,
            'original_name' => 'dokumen_a.pdf',
            'stored_path' => 'reports/dokumen_a.pdf',
            'status' => Report::STATUS_COMPLETED,
        ]);

        // Dosen B ditolak (403 Forbidden)
        $this->actingAs($dosenB)->get("/reports/{$reportA->id}")->assertStatus(403);

        // Dosen A diizinkan (200 OK)
        $this->actingAs($dosenA)->get("/reports/{$reportA->id}")->assertStatus(200);

        // Admin diizinkan (200 OK)
        $this->actingAs($admin)->get("/reports/{$reportA->id}")->assertStatus(200);
    }
}
