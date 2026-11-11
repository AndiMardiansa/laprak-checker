<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class VercelReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_vercel_configuration_files_exist_and_route_assets_before_php(): void
    {
        $vercelJsonPath = base_path('vercel.json');
        $apiIndexPath = base_path('api/index.php');
        $vercelIgnorePath = base_path('.vercelignore');

        $this->assertFileExists($vercelJsonPath);
        $this->assertFileExists($apiIndexPath);
        $this->assertFileExists($vercelIgnorePath);

        $config = json_decode((string) file_get_contents($vercelJsonPath), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame('npm run build', $config['buildCommand']);
        $this->assertSame('public', $config['outputDirectory']);
        $this->assertSame('vercel-php@0.7.4', $config['functions']['api/index.php']['runtime']);

        $routes = $config['routes'];
        $buildRouteIndex = array_search('/build/(.*)', array_column($routes, 'src'), true);
        $fallbackRouteIndex = array_search('/(.*)', array_column($routes, 'src'), true);

        $this->assertIsInt($buildRouteIndex);
        $this->assertIsInt($fallbackRouteIndex);
        $this->assertLessThan($fallbackRouteIndex, $buildRouteIndex);
        $this->assertSame('/build/$1', $routes[$buildRouteIndex]['dest']);
        $this->assertSame('/api/index.php', $routes[$fallbackRouteIndex]['dest']);
    }

    public function test_admin_receives_clear_error_when_updating_settings_in_vercel_environment(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'password' => Hash::make('password'),
        ]);

        $previousEnv = $_ENV['VERCEL'] ?? null;
        $_ENV['VERCEL'] = '1';

        try {
            $response = $this->actingAs($admin)->put(route('settings.update'), [
                'app_name' => 'LAPRAK Checker',
                'max_upload_size_mb' => 4,
                'gemini_model' => 'gemini-3.5-flash',
                'gemini_base_url' => 'https://generativelanguage.googleapis.com/v1beta',
                'gemini_timeout' => 55,
            ]);

            $response->assertRedirect(route('settings.index'));
            $response->assertSessionHasErrors('env');
        } finally {
            if ($previousEnv === null) {
                unset($_ENV['VERCEL']);
            } else {
                $_ENV['VERCEL'] = $previousEnv;
            }
        }
    }
}
