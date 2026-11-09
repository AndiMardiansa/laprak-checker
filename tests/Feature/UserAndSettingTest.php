<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserAndSettingTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $dosen;
    protected User $asisten;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'name' => 'System Administrator',
            'email' => 'admin@laprak.test',
            'role' => User::ROLE_ADMIN,
            'password' => Hash::make('password'),
        ]);

        $this->dosen = User::factory()->create([
            'name' => 'Dr. Dosen Pengampu',
            'email' => 'dosen@laprak.test',
            'role' => User::ROLE_DOSEN,
            'password' => Hash::make('password'),
        ]);

        $this->asisten = User::factory()->create([
            'name' => 'Asisten Lab',
            'email' => 'asisten@laprak.test',
            'role' => User::ROLE_ASISTEN,
            'password' => Hash::make('password'),
        ]);
    }

    public function test_admin_can_view_user_list_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('users.index'));

        $response->assertStatus(200);
        $response->assertViewIs('users.index');
        $response->assertSee('Manajemen Pengguna');
        $response->assertSee('System Administrator');
        $response->assertSee('Dr. Dosen Pengampu');
        $response->assertSee('Asisten Lab');
    }

    public function test_admin_can_filter_users_by_search_and_role(): void
    {
        // Search by name
        $response = $this->actingAs($this->admin)->get(route('users.index', [
            'search' => 'Dosen',
        ]));
        $response->assertStatus(200);
        $response->assertSee('Dr. Dosen Pengampu');
        $response->assertDontSee('Asisten Lab');

        // Filter by role
        $responseRole = $this->actingAs($this->admin)->get(route('users.index', [
            'role' => User::ROLE_ASISTEN,
        ]));
        $responseRole->assertStatus(200);
        $responseRole->assertSee('Asisten Lab');
        $responseRole->assertDontSee('Dr. Dosen Pengampu');
    }

    public function test_admin_can_view_create_user_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('users.create'));

        $response->assertStatus(200);
        $response->assertViewIs('users.create');
        $response->assertSee('Tambah Pengguna Baru');
    }

    public function test_admin_can_create_new_user(): void
    {
        $payload = [
            'name' => 'Budi Prakoso, M.T.',
            'email' => 'budi.prakoso@laprak.test',
            'role' => User::ROLE_DOSEN,
            'password' => 'secret12345',
            'password_confirmation' => 'secret12345',
        ];

        $response = $this->actingAs($this->admin)->post(route('users.store'), $payload);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'Budi Prakoso, M.T.',
            'email' => 'budi.prakoso@laprak.test',
            'role' => User::ROLE_DOSEN,
        ]);

        $createdUser = User::where('email', 'budi.prakoso@laprak.test')->first();
        $this->assertTrue(Hash::check('secret12345', $createdUser->password));

        // Verifikasi Activity Log tercatat
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->admin->id,
            'activity' => 'user_created',
        ]);
    }

    public function test_admin_can_view_edit_user_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('users.edit', $this->dosen));

        $response->assertStatus(200);
        $response->assertViewIs('users.edit');
        $response->assertSee($this->dosen->name);
        $response->assertSee($this->dosen->email);
    }

    public function test_admin_can_update_user_profile_and_password(): void
    {
        $payload = [
            'name' => 'Dr. Dosen Pengampu Updated',
            'email' => 'dosen.updated@laprak.test',
            'role' => User::ROLE_DOSEN,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ];

        $response = $this->actingAs($this->admin)->put(route('users.update', $this->dosen), $payload);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        $this->dosen->refresh();
        $this->assertEquals('Dr. Dosen Pengampu Updated', $this->dosen->name);
        $this->assertEquals('dosen.updated@laprak.test', $this->dosen->email);
        $this->assertTrue(Hash::check('newpassword123', $this->dosen->password));

        // Verifikasi Activity Log
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->admin->id,
            'activity' => 'user_updated',
        ]);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $response = $this->actingAs($this->admin)->delete(route('users.destroy', $this->admin));

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('error', 'Anda tidak dapat menghapus akun Anda sendiri.');

        $this->assertDatabaseHas('users', [
            'id' => $this->admin->id,
        ]);
    }

    public function test_admin_can_delete_other_user(): void
    {
        $targetUser = User::factory()->create([
            'name' => 'User To Delete',
            'email' => 'delete.me@laprak.test',
            'role' => User::ROLE_ASISTEN,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('users.destroy', $targetUser));

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', [
            'id' => $targetUser->id,
        ]);

        // Verifikasi Activity Log
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->admin->id,
            'activity' => 'user_deleted',
        ]);
    }

    public function test_non_admin_cannot_access_user_management(): void
    {
        // Dosen dilarang mengakses
        $responseDosen = $this->actingAs($this->dosen)->get(route('users.index'));
        $responseDosen->assertStatus(403);

        $responseDosenCreate = $this->actingAs($this->dosen)->get(route('users.create'));
        $responseDosenCreate->assertStatus(403);

        // Asisten dilarang mengakses
        $responseAsisten = $this->actingAs($this->asisten)->get(route('users.index'));
        $responseAsisten->assertStatus(403);
    }

    public function test_admin_can_view_settings_page_with_masked_api_key(): void
    {
        config(['laprak.gemini.api_key' => 'AIzaSySecretTestingApiKey123456789']);

        $response = $this->actingAs($this->admin)->get(route('settings.index'));

        $response->assertStatus(200);
        $response->assertViewIs('settings.index');
        $response->assertSee('Pengaturan Sistem');
        $response->assertSee('Integrasi Google Gemini AI');
        // Kunci API asli tidak boleh muncul polos, melainkan disensor (masked)
        $response->assertDontSee('AIzaSySecretTestingApiKey123456789');
        $response->assertSee('AIzaSy');
    }

    public function test_admin_can_update_settings(): void
    {
        $payload = [
            'app_name' => 'LAPRAK Checker Pro AI',
            'max_upload_size_mb' => 20,
            'gemini_model' => 'gemini-2.5-flash',
            'gemini_base_url' => 'https://generativelanguage.googleapis.com/v1beta',
            'gemini_timeout' => 90,
            'gemini_api_key' => 'AIzaSyUpdatedApiKeyNewVersion123',
        ];

        $response = $this->actingAs($this->admin)->put(route('settings.update'), $payload);

        $response->assertRedirect(route('settings.index'));
        $response->assertSessionHas('success');

        // Verifikasi Activity Log tercatat
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->admin->id,
            'activity' => 'settings_updated',
        ]);
    }

    public function test_non_admin_cannot_access_settings(): void
    {
        $responseDosen = $this->actingAs($this->dosen)->get(route('settings.index'));
        $responseDosen->assertStatus(403);

        $responseDosenUpdate = $this->actingAs($this->dosen)->put(route('settings.update'), [
            'app_name' => 'Hacked Name',
        ]);
        $responseDosenUpdate->assertStatus(403);

        $responseAsisten = $this->actingAs($this->asisten)->get(route('settings.index'));
        $responseAsisten->assertStatus(403);
    }

    public function test_user_store_validation_errors(): void
    {
        $response = $this->actingAs($this->admin)->post(route('users.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'role' => 'invalid_role',
            'password' => '123',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'role', 'password']);
    }
}
