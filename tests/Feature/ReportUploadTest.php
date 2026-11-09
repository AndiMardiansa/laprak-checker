<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use App\Services\PdfAnalysisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportUploadTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Uji formulir unggah laporan dapat diakses oleh Dosen yang telah login.
     */
    public function test_upload_screen_can_be_rendered(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Upload',
            'email' => 'dosen.up@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $response = $this->actingAs($dosen)->get('/reports/upload');

        $response->assertStatus(200);
        $response->assertSee('Unggah Laporan Praktikum');
        $response->assertSee('Tarik dan letakkan berkas PDF di sini');
    }

    /**
     * Uji pengunggahan berkas PDF yang valid berhasil disimpan ke private storage dan database.
     */
    public function test_valid_pdf_can_be_uploaded_and_stored(): void
    {
        Storage::fake('local');

        $dosen = User::create([
            'name' => 'Dosen Upload Valid',
            'email' => 'dosen.valid@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        // Buat fake berkas PDF valid
        $file = UploadedFile::fake()->create('LAPRAK_StrukturData_BST.pdf', 800, 'application/pdf');

        $response = $this->actingAs($dosen)->post('/reports/upload', [
            'report_file' => $file,
            'student_name' => 'Ahmad Fikri',
            'nim' => '20210801999',
            'course' => 'Struktur Data & Algoritma',
            'topic' => 'Binary Search Tree',
        ]);

        $response->assertRedirect(route('evaluations.analyze', 1));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('reports', [
            'user_id' => $dosen->id,
            'original_name' => 'LAPRAK_StrukturData_BST.pdf',
            'student_name' => 'Ahmad Fikri',
            'nim' => '20210801999',
            'status' => Report::STATUS_PENDING,
        ]);

        $report = Report::where('original_name', 'LAPRAK_StrukturData_BST.pdf')->first();
        $this->assertNotNull($report);
        Storage::disk('local')->assertExists($report->stored_path);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $dosen->id,
            'activity' => 'REPORT_UPLOAD',
        ]);
    }

    /**
     * Uji berkas non-PDF (seperti file TXT atau gambar) ditolak oleh sistem.
     */
    public function test_non_pdf_file_is_rejected(): void
    {
        Storage::fake('local');

        $dosen = User::create([
            'name' => 'Dosen Upload Invalid',
            'email' => 'dosen.inv@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $file = UploadedFile::fake()->create('dokumen_palsu.docx', 500, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $response = $this->actingAs($dosen)->post('/reports/upload', [
            'report_file' => $file,
        ]);

        $response->assertSessionHasErrors('report_file');
        $this->assertDatabaseCount('reports', 0);
    }

    /**
     * Uji berkas yang melebihi batas ukuran (misal 20 MB) ditolak oleh validasi.
     */
    public function test_file_exceeding_max_size_is_rejected(): void
    {
        Storage::fake('local');

        $dosen = User::create([
            'name' => 'Dosen Upload Big',
            'email' => 'dosen.big@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        // Buat file yang melampaui batas ukuran maksimal
        $maxKb = (config('laprak.max_upload_size_mb', 15) * 1024) + 2048;
        $file = UploadedFile::fake()->create('laporan_raksasa.pdf', $maxKb, 'application/pdf');

        $response = $this->actingAs($dosen)->post('/reports/upload', [
            'report_file' => $file,
        ]);

        $response->assertSessionHasErrors('report_file');
        $this->assertDatabaseCount('reports', 0);
    }

    /**
     * Uji PdfAnalysisService mendeteksi metadata teks cover dengan benar.
     */
    public function test_pdf_analysis_service_detects_metadata_from_text(): void
    {
        $service = new PdfAnalysisService();

        $sampleText = "LAPORAN PRAKTIKUM\nMata Kuliah: Sistem Operasi\nModul: Manajemen Memori dan Virtual Memory\nNama Mahasiswa: Aditya Pratama\nNIM: 20210801123\n";

        $reflection = new \ReflectionClass($service);
        $method = $reflection->getMethod('detectMetadataFromText');
        $method->setAccessible(true);

        $metadata = $method->invoke($service, $sampleText);

        $this->assertEquals('20210801123', $metadata['nim']);
        $this->assertEquals('Aditya Pratama', $metadata['student_name']);
        $this->assertEquals('Sistem Operasi', $metadata['course']);
        $this->assertEquals('Manajemen Memori dan Virtual Memory', $metadata['topic']);
    }

    /**
     * Uji Dosen dapat mengunduh laporannya sendiri dan diblokir mengunduh laporan dosen lain.
     */
    public function test_report_download_authorization(): void
    {
        Storage::fake('local');

        $dosenA = User::create(['name' => 'Dosen A', 'email' => 'dosenA@test.com', 'password' => '123', 'role' => User::ROLE_DOSEN]);
        $dosenB = User::create(['name' => 'Dosen B', 'email' => 'dosenB@test.com', 'password' => '123', 'role' => User::ROLE_DOSEN]);

        Storage::disk('local')->put('reports/laporan_a.pdf', 'dummy content pdf');

        $reportA = Report::create([
            'user_id' => $dosenA->id,
            'original_name' => 'laporan_a.pdf',
            'stored_path' => 'reports/laporan_a.pdf',
            'status' => Report::STATUS_COMPLETED,
        ]);

        // Dosen A sukses mengunduh
        $responseA = $this->actingAs($dosenA)->get("/reports/{$reportA->id}/download");
        $responseA->assertStatus(200);

        // Dosen B ditolak (403 Forbidden)
        $responseB = $this->actingAs($dosenB)->get("/reports/{$reportA->id}/download");
        $responseB->assertStatus(403);
    }

    /**
     * Uji Admin dapat menghapus laporan dan menghapus berkas fisik pada storage.
     */
    public function test_admin_can_delete_report_and_removes_physical_file(): void
    {
        Storage::fake('local');

        $admin = User::create(['name' => 'Admin Del', 'email' => 'adm.del@test.com', 'password' => '123', 'role' => User::ROLE_ADMIN]);
        $dosen = User::create(['name' => 'Dosen Target', 'email' => 'dos.del@test.com', 'password' => '123', 'role' => User::ROLE_DOSEN]);

        Storage::disk('local')->put('reports/target.pdf', 'content');

        $report = Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'target.pdf',
            'stored_path' => 'reports/target.pdf',
            'status' => Report::STATUS_COMPLETED,
        ]);

        // Non-admin gagal menghapus
        $responseDosen = $this->actingAs($dosen)->delete("/reports/{$report->id}");
        $responseDosen->assertStatus(403);

        // Admin berhasil menghapus
        $responseAdmin = $this->actingAs($admin)->delete("/reports/{$report->id}");
        $responseAdmin->assertStatus(302);

        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
        Storage::disk('local')->assertMissing('reports/target.pdf');
    }
}
