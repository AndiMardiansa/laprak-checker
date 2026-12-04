<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Uji halaman formulir login dapat diakses.
     */
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Portal Penilaian');
    }

    /**
     * Uji login pengguna Admin berhasil dan diarahkan ke dashboard.
     */
    public function test_admin_user_can_authenticate_and_redirect_to_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin.auth@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->post('/login', [
            'email' => 'admin.auth@test.local',
            'password' => 'secret123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'activity' => 'AUTH_LOGIN',
        ]);
    }

    /**
     * Uji login pengguna Dosen berhasil.
     */
    public function test_dosen_user_can_authenticate(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Test',
            'email' => 'dosen.auth@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $response = $this->post('/login', [
            'email' => 'dosen.auth@test.local',
            'password' => 'secret123',
        ]);

        $this->assertAuthenticatedAs($dosen);
        $response->assertRedirect('/dashboard');
    }

    /**
     * Uji login gagal jika password salah.
     */
    public function test_user_cannot_authenticate_with_invalid_password(): void
    {
        $user = User::create([
            'name' => 'User Test',
            'email' => 'user.fail@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $response = $this->post('/login', [
            'email' => 'user.fail@test.local',
            'password' => 'wrongpassword',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    /**
     * Uji proses logout pengguna.
     */
    public function test_user_can_logout(): void
    {
        $user = User::create([
            'name' => 'User Logout',
            'email' => 'logout@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_ASISTEN,
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/login');
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'activity' => 'AUTH_LOGOUT',
        ]);
    }

    /**
     * Uji pembaruan nama dan email profil.
     */
    public function test_user_can_update_profile_info(): void
    {
        $user = User::create([
            'name' => 'Nama Lama',
            'email' => 'lama@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $response = $this->actingAs($user)->put('/profile', [
            'name' => 'Nama Baru Dosen',
            'email' => 'baru@test.local',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru Dosen',
            'email' => 'baru@test.local',
        ]);
    }

    /**
     * Uji pembaruan password pengguna.
     */
    public function test_user_can_update_password(): void
    {
        $user = User::create([
            'name' => 'Password User',
            'email' => 'password@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $response = $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'secret123',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check('newpassword456', $user->fresh()->password));
        $this->assertFalse(Hash::check('secret123', $user->fresh()->password));

        // Logout lalu pastikan login dengan password lama ditolak dan password baru diterima
        $this->post('/logout');

        $oldLogin = $this->post('/login', [
            'email' => 'password@test.local',
            'password' => 'secret123',
        ]);
        $oldLogin->assertSessionHasErrors('email');
        $this->assertGuest();

        $newLogin = $this->post('/login', [
            'email' => 'password@test.local',
            'password' => 'newpassword456',
        ]);
        $newLogin->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user->fresh());
    }

    /**
     * Uji RoleMiddleware memblokir akses Dosen ke rute admin.
     */
    public function test_role_middleware_blocks_dosen_from_admin_route(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Test',
            'email' => 'dosen.blocked@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_DOSEN,
        ]);

        $response = $this->actingAs($dosen)->get('/admin/settings-test');

        $response->assertStatus(403);
    }

    /**
     * Uji RoleMiddleware mengizinkan akses Admin.
     */
    public function test_role_middleware_allows_admin(): void
    {
        $admin = User::create([
            'name' => 'Admin Allowed',
            'email' => 'admin.allowed@test.local',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->actingAs($admin)->get('/admin/settings-test');

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Akses Admin Berhasil Diberikan']);
    }

    /**
     * Uji ReportPolicy untuk hak akses laporan antar pengguna.
     */
    public function test_report_policy_authorization(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'adm@test.com', 'password' => '123', 'role' => User::ROLE_ADMIN]);
        $dosenA = User::create(['name' => 'Dosen A', 'email' => 'dosA@test.com', 'password' => '123', 'role' => User::ROLE_DOSEN]);
        $dosenB = User::create(['name' => 'Dosen B', 'email' => 'dosB@test.com', 'password' => '123', 'role' => User::ROLE_DOSEN]);

        $reportA = Report::create([
            'user_id' => $dosenA->id,
            'original_name' => 'laprak.pdf',
            'stored_path' => 'reports/laprak.pdf',
            'status' => Report::STATUS_COMPLETED,
        ]);

        // Dosen A dapat melihat laporannya sendiri
        $this->assertTrue(Gate::forUser($dosenA)->allows('view', $reportA));

        // Dosen B tidak dapat melihat laporan Dosen A
        $this->assertFalse(Gate::forUser($dosenB)->allows('view', $reportA));

        // Admin dapat melihat seluruh laporan
        $this->assertTrue(Gate::forUser($admin)->allows('view', $reportA));

        // Hanya Admin yang dapat menghapus laporan
        $this->assertTrue(Gate::forUser($admin)->allows('delete', $reportA));
        $this->assertFalse(Gate::forUser($dosenA)->allows('delete', $reportA));
    }
}
