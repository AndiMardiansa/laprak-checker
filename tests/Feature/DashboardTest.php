<?php

namespace Tests\Feature;

use App\Models\Evaluation;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Uji pengguna yang belum login dialihkan ke halaman login.
     */
    public function test_unauthenticated_user_redirected_from_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    /**
     * Uji Admin dapat mengakses dashboard dan melihat KPI lengkap termasuk total pengguna.
     */
    public function test_admin_can_access_dashboard_with_all_metrics(): void
    {
        $admin = User::create([
            'name' => 'Admin Dashboard',
            'email' => 'admin.dash@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Statistik');
        $response->assertSee('Total Dokumen');
        $response->assertSee('Selesai Dianalisis');
        $response->assertSee('Nilai Rata-rata');
        $response->assertSee('Pengguna Terdaftar');
    }

    /**
     * Uji Dosen dapat mengakses dashboard tanpa metrik khusus admin.
     */
    public function test_dosen_can_access_dashboard_with_personal_metrics(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Dashboard',
            'email' => 'dosen.dash@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $response = $this->actingAs($dosen)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Statistik');
        $response->assertSee('Total Dokumen');
        $response->assertDontSee('Pengguna Terdaftar');
    }

    /**
     * Uji laporan praktikum terbaru tampil di dashboard.
     */
    public function test_dashboard_displays_recent_reports(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Penilai',
            'email' => 'dosen.penilai@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $report = Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'LAPRAK_Kriptografi_AES.pdf',
            'stored_path' => 'reports/kripto_aes.pdf',
            'student_name' => 'Muhammad Farhan',
            'nim' => '2021098877',
            'course' => 'Kriptografi & Keamanan Informasi',
            'topic' => 'Implementasi Enkripsi AES-256',
            'page_count' => 16,
            'status' => Report::STATUS_COMPLETED,
        ]);

        Evaluation::create([
            'report_id' => $report->id,
            'total_score' => 18.00,
            'final_score' => 90.00,
            'category' => 'Sangat Baik',
            'conclusion' => 'Laporan sangat memuaskan.',
        ]);

        $response = $this->actingAs($dosen)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Muhammad Farhan');
        $response->assertSee('2021098877');
        $response->assertSee('Kriptografi & Keamanan Informasi');
        $response->assertSee('Sangat Baik');
        $response->assertSee('90');
    }
}
