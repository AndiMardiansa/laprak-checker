<?php

namespace Tests\Feature;

use App\Jobs\AnalyzeReportJob;
use App\Models\ActivityLog;
use App\Models\Evaluation;
use App\Models\Report;
use App\Models\User;
use App\Services\EvaluationScoringService;
use App\Services\GeminiService;
use App\Services\PdfAnalysisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ComprehensiveIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 1. Uji Alur Lengkap End-to-End:
     * Dosen login -> Unggah PDF -> AI Gemini Evaluasi -> Skor Dihitung -> Lembar Hasil -> Ekspor PDF -> Riwayat.
     */
    public function test_complete_end_to_end_practicum_evaluation_flow(): void
    {
        Storage::fake('local');
        Config::set('laprak.gemini.api_key', 'test_key_valid_ai');

        // A. Autentikasi Dosen
        $dosen = User::create([
            'name' => 'Dosen E2E',
            'email' => 'dosen.e2e@test.local',
            'password' => Hash::make('password'),
            'role' => User::ROLE_DOSEN,
        ]);

        $loginResponse = $this->post('/login', [
            'email' => 'dosen.e2e@test.local',
            'password' => 'password',
        ]);
        $loginResponse->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($dosen);

        // B. Unggah Laporan Praktikum PDF
        $file = UploadedFile::fake()->create('LAPRAK_Jaringan_Modul4.pdf', 600, 'application/pdf');

        $uploadResponse = $this->actingAs($dosen)->post('/reports/upload', [
            'report_file' => $file,
            'student_name' => 'Bintang Ramadhan',
            'nim' => '20210801199',
            'course' => 'Jaringan Komputer',
            'topic' => 'Routing OSPF',
        ]);

        $report = Report::where('original_name', 'LAPRAK_Jaringan_Modul4.pdf')->first();
        $this->assertNotNull($report);
        $uploadResponse->assertRedirect(route('evaluations.analyze', $report));

        // C. Simulasi Respons AI Gemini
        $mockJsonResult = json_encode([
            'student_name' => 'Bintang Ramadhan',
            'nim' => '20210801199',
            'course' => 'Jaringan Komputer',
            'topic' => 'Routing OSPF',
            'page_count' => 12,
            'criteria' => [
                ['key' => 'kelengkapan', 'name' => 'Kelengkapan Komponen', 'score' => 5, 'findings' => 'Semua komponen ada', 'evidence' => [['page' => 2, 'detail' => 'Pretest lengkap']]],
                ['key' => 'kualitas', 'name' => 'Kualitas Penulisan', 'score' => 4, 'findings' => 'Screenshot topologi router jelas', 'evidence' => [['page' => 5, 'detail' => 'Screenshot CLI Router']]],
                ['key' => 'refleksi', 'name' => 'Ulasan/Refleksi', 'score' => 4, 'findings' => 'Refleksi kendala adjacency', 'evidence' => []],
                ['key' => 'kerapian', 'name' => 'Kerapian Penulisan', 'score' => 3, 'findings' => 'Tata letak rapi, caption kurang lengkap', 'evidence' => []],
            ],
            'recommendations' => [
                'high' => ['Lengkapi penomoran gambar tabel routing'],
                'medium' => ['Tingkatkan analisis perbandingan static vs dynamic routing'],
                'low' => ['Format margin halaman 7'],
            ],
            'conclusion' => 'Laporan memenuhi standar kompetensi praktikum jaringan.',
            'limitations' => ['Pemeriksaan difokuskan pada teks dan screenshot konfigurasi.'],
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => $mockJsonResult]]]]],
            ], 200),
        ]);

        // D. Eksekusi Analisis Laporan
        $analyzeResponse = $this->actingAs($dosen)->post("/reports/{$report->id}/analyze");
        $analyzeResponse->assertRedirect("/reports/{$report->id}");

        // E. Verifikasi Perhitungan Nilai di Database
        $report->refresh();
        $this->assertTrue($report->isCompleted());
        $this->assertNotNull($report->evaluation);

        // Rumus: (5 + 4 + 4 + 3) = 16 / 20 * 100 = 80.0
        $this->assertEquals(16.0, $report->evaluation->total_score);
        $this->assertEquals(80.0, $report->evaluation->final_score);
        $this->assertEquals('Baik', $report->evaluation->category);
        $this->assertCount(4, $report->evaluation->details);

        // F. Buka Lembar Hasil Evaluasi
        $showResponse = $this->actingAs($dosen)->get("/reports/{$report->id}");
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Hasil Evaluasi Laporan');
        $showResponse->assertSee('80');
        $showResponse->assertSee('Baik');
        $showResponse->assertSee('Screenshot CLI Router');

        // G. Ekspor Lembar Penilaian ke PDF
        $exportResponse = $this->actingAs($dosen)->get("/reports/{$report->id}/export-pdf");
        $exportResponse->assertStatus(200);
        $this->assertEquals('application/pdf', $exportResponse->headers->get('content-type'));

        // H. Periksa Keberadaan Dokumen pada Riwayat
        $historyResponse = $this->actingAs($dosen)->get('/history?search=Bintang');
        $historyResponse->assertStatus(200);
        $historyResponse->assertSee('Bintang Ramadhan');
        $historyResponse->assertSee('80');
    }

    /**
     * 2. Uji Deteksi Dokumen Hasil Scan (Scanned PDF Detection).
     */
    public function test_scanned_pdf_detection_heuristics(): void
    {
        $service = new PdfAnalysisService();

        // Buat PDF dummy kosong tanpa teks (mensimulasikan dokumen hasil foto/scan)
        $tmpPdf = tempnam(sys_get_temp_dir(), 'scan_');
        file_put_contents($tmpPdf, "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj 2 0 obj<</Type/Pages/Count 1/Kids[3 0 R]>>endobj 3 0 obj<</Type/Page/Parent 2 0 R>>endobj\nxref\n0 4\n0000000000 65535 f\n0000000009 00000 n\n0000000052 00000 n\n0000000101 00000 n\ntrailer<</Size 4/Root 1 0 R>>\nstartxref\n149\n%%EOF");

        $result = $service->parsePdf($tmpPdf);
        @unlink($tmpPdf);

        // Dokumen tanpa karakter teks harus terdeteksi sebagai scanned
        $this->assertTrue($result['is_scanned']);
        $this->assertEquals(0, $result['total_characters']);
    }

    /**
     * 3. Uji Eksekusi Antrean Queue Job (AnalyzeReportJob).
     */
    public function test_analyze_report_job_execution(): void
    {
        Storage::fake('local');
        Config::set('laprak.gemini.api_key', 'test_key');

        $dosen = User::create(['name' => 'Dosen Queue', 'email' => 'queue@test.local', 'password' => '123', 'role' => User::ROLE_DOSEN]);
        Storage::disk('local')->put('reports/job_report.pdf', '%PDF-1.4 dummy pdf');

        $report = Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'job_report.pdf',
            'stored_path' => 'reports/job_report.pdf',
            'status' => Report::STATUS_PENDING,
        ]);

        $mockJson = json_encode([
            'student_name' => 'Mahasiswa Job',
            'nim' => '202100099',
            'course' => 'Komputasi Awan',
            'topic' => 'Docker Kubernetes',
            'page_count' => 10,
            'criteria' => [
                ['key' => 'kelengkapan', 'name' => 'Kelengkapan', 'score' => 5],
                ['key' => 'kualitas', 'name' => 'Kualitas', 'score' => 5],
                ['key' => 'refleksi', 'name' => 'Refleksi', 'score' => 5],
                ['key' => 'kerapian', 'name' => 'Kerapian', 'score' => 5],
            ],
            'recommendations' => ['high' => [], 'medium' => [], 'low' => []],
            'conclusion' => 'Sempurna',
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => $mockJson]]]]],
            ], 200),
        ]);

        $job = new AnalyzeReportJob($report);
        $job->handle(new GeminiService(), new EvaluationScoringService());

        $report->refresh();
        $this->assertTrue($report->isCompleted());
        $this->assertEquals(100.0, $report->evaluation->final_score);
    }

    /**
     * 4. Uji Proteksi Rate Limiting pada Login (Maksimal 5 Percobaan Gagal).
     */
    public function test_login_rate_limiting_locks_out_after_multiple_failures(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'locked@test.local',
                'password' => 'wrongpass',
            ]);
        }

        // Percobaan ke-6 harus ditolak oleh Rate Limiter
        $response = $this->post('/login', [
            'email' => 'locked@test.local',
            'password' => 'wrongpass',
        ]);

        $response->assertSessionHasErrors('email');
        $errorMessage = session('errors')->first('email');
        $this->assertStringContainsString('Terlalu banyak percobaan masuk', $errorMessage);
    }

    /**
     * 5. Uji Integritas Audit Trail Log Aktivitas.
     */
    public function test_activity_log_audit_trail_recorded_properly(): void
    {
        $admin = User::create(['name' => 'Audit Admin', 'email' => 'audit@test.local', 'password' => '123', 'role' => User::ROLE_ADMIN]);

        ActivityLog::record($admin->id, 'SYSTEM_CONFIG_CHANGED', 'Mengubah batas maksimal berkas PDF menjadi 20 MB.');

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'activity' => 'SYSTEM_CONFIG_CHANGED',
            'description' => 'Mengubah batas maksimal berkas PDF menjadi 20 MB.',
        ]);
    }
}
