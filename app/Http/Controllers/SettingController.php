<?php

namespace App\Http\Controllers;

use App\Http\Requests\Setting\UpdateSettingRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan konfigurasi sistem dan informasi lingkungan.
     */
    public function index(): View
    {
        $currentApiKey = (string) config('laprak.gemini.api_key', '');
        $isApiKeySet = !empty($currentApiKey);
        $maskedApiKey = $this->maskApiKey($currentApiKey);

        $settings = [
            'app_name' => config('app.name', 'LAPRAK Checker'),
            'max_upload_size_mb' => config('laprak.max_upload_size_mb', 15),
            'gemini_model' => config('laprak.gemini.model', 'gemini-2.5-flash'),
            'gemini_base_url' => config('laprak.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta'),
            'gemini_timeout' => config('laprak.gemini.timeout_seconds', 120),
            'is_api_key_set' => $isApiKeySet,
            'masked_api_key' => $maskedApiKey,
        ];

        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'environment' => app()->environment(),
            'database_connection' => config('database.default'),
            'queue_connection' => config('queue.default'),
            'storage_disk' => config('laprak.storage_disk', 'local'),
            'server_time' => now()->translatedFormat('d F Y, H:i:s T'),
        ];

        $availableModels = [
            'gemini-3.5-flash-lite' => 'Gemini 3.5 Flash Lite (Direkomendasikan — Paling Ringan, Cepat ~7 Detik & Bebas Antrean)',
            'gemini-3.5-flash' => 'Gemini 3.5 Flash (Standar — Sedang Sering Antre/Overload di Server Google)',
            'gemini-3.8-flash' => 'Gemini 3.8 Flash (Model Generasi Terbaru)',
        ];

        return view('settings.index', compact('settings', 'systemInfo', 'availableModels'));
    }

    /**
     * Perbarui konfigurasi sistem pada file .env dan runtime.
     */
    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $envUpdates = [
            'APP_NAME' => $validated['app_name'],
            'MAX_UPLOAD_SIZE_MB' => (string) $validated['max_upload_size_mb'],
            'GEMINI_MODEL' => $validated['gemini_model'],
            'GEMINI_BASE_URL' => $validated['gemini_base_url'],
            'GEMINI_TIMEOUT' => (string) $validated['gemini_timeout'],
        ];

        if (!empty($validated['gemini_api_key'])) {
            $envUpdates['GEMINI_API_KEY'] = $validated['gemini_api_key'];
        }

        if (! $this->updateEnvFile($envUpdates)) {
            return redirect()->route('settings.index')
                ->withErrors([
                    'env' => 'Berkas .env tidak tersedia atau bersifat read-only pada lingkungan serverless. Perbarui variabel konfigurasi melalui dashboard hosting (misalnya Vercel Environment Variables).',
                ]);
        }

        ActivityLog::record(
            auth()->id(),
            'settings_updated',
            "Memperbarui pengaturan sistem: Model AI ({$validated['gemini_model']}), Max Upload ({$validated['max_upload_size_mb']} MB)"
        );

        return redirect()->route('settings.index')
            ->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }

    /**
     * Sensor kunci API untuk ditampilkan secara aman pada antarmuka pengguna.
     */
    protected function maskApiKey(string $key): string
    {
        if (empty($key)) {
            return 'Belum Dikonfigurasi (Silakan isi API Key)';
        }

        $length = strlen($key);
        if ($length <= 8) {
            return str_repeat('•', $length);
        }

        return substr($key, 0, 6) . str_repeat('•', max(6, $length - 10)) . substr($key, -4);
    }

    /**
     * Tulis dan perbarui variabel konfigurasi di berkas .env aplikasi.
     *
     * @param array<string, string> $values
     */
    protected function updateEnvFile(array $values): bool
    {
        if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL')) {
            return false;
        }

        if (app()->environment('testing')) {
            return true;
        }

        $envPath = base_path('.env');
        if (! File::exists($envPath) || ! is_writable($envPath)) {
            return false;
        }

        $envContent = File::get($envPath);

        foreach ($values as $key => $value) {
            $escaped = str_replace('"', '\"', $value);
            $formatted = (str_contains($value, ' ') || str_contains($value, '$') || str_contains($value, '#'))
                ? '"' . $escaped . '"'
                : $value;

            if (preg_match("/^{$key}=.*/m", $envContent)) {
                $envContent = preg_replace("/^{$key}=.*/m", "{$key}={$formatted}", $envContent);
            } else {
                $envContent .= "\n{$key}={$formatted}";
            }
        }

        File::put($envPath, $envContent);

        return true;
    }
}
