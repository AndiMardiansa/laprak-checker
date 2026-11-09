<?php

namespace Tests\Feature;

use App\Models\Evaluation;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HistoryAndExportTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Uji halaman riwayat pemeriksaan dapat diakses dan menampilkan data laporan pengguna.
     */
    public function test_history_screen_can_be_rendered(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Histori',
            'email' => 'histori@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $report = Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'LAPRAK_BasisData_Modul3.pdf',
            'stored_path' => 'reports/sample_bd.pdf',
            'student_name' => 'Dimas Anggara',
            'nim' => '20210801011',
            'course' => 'Basis Data',
            'status' => Report::STATUS_COMPLETED,
        ]);

        $response = $this->actingAs($dosen)->get('/history');

        $response->assertStatus(200);
        $response->assertSee('Riwayat Pemeriksaan');
        $response->assertSee('Dimas Anggara');
        $response->assertSee('20210801011');
        $response->assertSee('LAPRAK_BasisData_Modul3.pdf');
    }

    /**
     * Uji filter pencarian berdasarkan kata kunci nama mahasiswa / NIM.
     */
    public function test_history_search_filter_by_keyword(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Filter',
            'email' => 'filter@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'LAPRAK_Rudi.pdf',
            'stored_path' => 'reports/rudi.pdf',
            'student_name' => 'Rudi Ardiansyah',
            'nim' => '11112222',
            'status' => Report::STATUS_COMPLETED,
        ]);

        Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'LAPRAK_Siti.pdf',
            'stored_path' => 'reports/siti.pdf',
            'student_name' => 'Siti Rahma',
            'nim' => '33334444',
            'status' => Report::STATUS_COMPLETED,
        ]);

        $response = $this->actingAs($dosen)->get('/history?search=Rudi');

        $response->assertStatus(200);
        $response->assertSee('Rudi Ardiansyah');
        $response->assertDontSee('Siti Rahma');
    }

    /**
     * Uji filter riwayat berdasarkan status laporan.
     */
    public function test_history_status_filter(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Status',
            'email' => 'status@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'Laporan_Sukses.pdf',
            'stored_path' => 'reports/sukses.pdf',
            'student_name' => 'Mahasiswa Sukses',
            'status' => Report::STATUS_COMPLETED,
        ]);

        Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'Laporan_Gagal.pdf',
            'stored_path' => 'reports/gagal.pdf',
            'student_name' => 'Mahasiswa Gagal',
            'status' => Report::STATUS_FAILED,
        ]);

        $response = $this->actingAs($dosen)->get('/history?status=failed');

        $response->assertStatus(200);
        $response->assertSee('Mahasiswa Gagal');
        $response->assertDontSee('Mahasiswa Sukses');
    }

    /**
     * Uji filter riwayat berdasarkan kategori mutu evaluasi.
     */
    public function test_history_category_filter(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Kategori',
            'email' => 'kategori@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $reportA = Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'Laporan_A.pdf',
            'stored_path' => 'reports/a.pdf',
            'student_name' => 'Juara Satu',
            'status' => Report::STATUS_COMPLETED,
        ]);

        Evaluation::create([
            'report_id' => $reportA->id,
            'total_score' => 20.0,
            'final_score' => 100.0,
            'category' => 'Sangat Baik',
            'conclusion' => 'Sempurna',
        ]);

        $reportB = Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'Laporan_B.pdf',
            'stored_path' => 'reports/b.pdf',
            'student_name' => 'Kurang Rajin',
            'status' => Report::STATUS_COMPLETED,
        ]);

        Evaluation::create([
            'report_id' => $reportB->id,
            'total_score' => 12.0,
            'final_score' => 60.0,
            'category' => 'Kurang',
            'conclusion' => 'Banyak kekurangan',
        ]);

        $response = $this->actingAs($dosen)->get('/history?category=Sangat Baik');

        $response->assertStatus(200);
        $response->assertSee('Juara Satu');
        $response->assertDontSee('Kurang Rajin');
    }

    /**
     * Uji ekspor hasil evaluasi laporan ke berkas PDF via DomPDF.
     */
    public function test_export_pdf_returns_pdf_download_response(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Ekspor',
            'email' => 'ekspor@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $report = Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'LAPRAK_Final.pdf',
            'stored_path' => 'reports/final.pdf',
            'student_name' => 'Kevin Sanjaya',
            'nim' => '20210801777',
            'course' => 'Rekayasa Perangkat Lunak',
            'topic' => 'Agile Scrum',
            'page_count' => 18,
            'status' => Report::STATUS_COMPLETED,
        ]);

        $eval = Evaluation::create([
            'report_id' => $report->id,
            'total_score' => 19.0,
            'final_score' => 95.0,
            'category' => 'Sangat Baik',
            'conclusion' => 'Laporan sangat memuaskan.',
            'recommendations' => ['high' => [], 'medium' => ['Tingkatkan referensi'], 'low' => []],
        ]);

        $eval->details()->create([
            'criterion_key' => 'kelengkapan',
            'criterion_name' => 'Kelengkapan Komponen',
            'score' => 5,
            'findings' => 'Seluruh struktur lengkap',
            'evidence' => [['page' => 2, 'detail' => 'Pretest lengkap']],
        ]);

        $response = $this->actingAs($dosen)->get("/reports/{$report->id}/export-pdf");

        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
        $this->assertStringContainsString('attachment', (string) $response->headers->get('content-disposition'));
        $this->assertStringContainsString('Lembar_Penilaian_LAPRAK_20210801777_kevin_sanjaya.pdf', (string) $response->headers->get('content-disposition'));
    }

    /**
     * Uji otorisasi ekspor PDF: Dosen lain dilarang mengunduh berkas laporan orang lain.
     */
    public function test_export_pdf_unauthorized_user_is_forbidden(): void
    {
        $dosenA = User::create(['name' => 'Dosen A', 'email' => 'a.exp@test.com', 'password' => '123', 'role' => User::ROLE_DOSEN]);
        $dosenB = User::create(['name' => 'Dosen B', 'email' => 'b.exp@test.com', 'password' => '123', 'role' => User::ROLE_DOSEN]);

        $reportA = Report::create([
            'user_id' => $dosenA->id,
            'original_name' => 'doc_a.pdf',
            'stored_path' => 'reports/doc_a.pdf',
            'status' => Report::STATUS_COMPLETED,
        ]);

        Evaluation::create([
            'report_id' => $reportA->id,
            'total_score' => 16.0,
            'final_score' => 80.0,
            'category' => 'Baik',
        ]);

        $response = $this->actingAs($dosenB)->get("/reports/{$reportA->id}/export-pdf");
        $response->assertStatus(403);
    }
}
