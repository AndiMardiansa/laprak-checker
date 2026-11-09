<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna memiliki otorisasi untuk melakukan permintaan ini.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Dapatkan aturan validasi yang berlaku untuk permintaan ini.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'app_name' => ['required', 'string', 'max:255'],
            'max_upload_size_mb' => ['required', 'integer', 'min:1', 'max:100'],
            'gemini_model' => ['required', 'string', 'max:100'],
            'gemini_api_key' => ['nullable', 'string', 'max:255'],
            'gemini_timeout' => ['required', 'integer', 'min:10', 'max:300'],
            'gemini_base_url' => ['required', 'url', 'max:255'],
        ];
    }

    /**
     * Dapatkan pesan kesalahan kustom untuk validasi.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'app_name.required' => 'Nama aplikasi wajib diisi.',
            'max_upload_size_mb.required' => 'Batas ukuran file upload wajib ditentukan.',
            'max_upload_size_mb.integer' => 'Batas ukuran file harus berupa angka bulat.',
            'max_upload_size_mb.min' => 'Batas minimal ukuran file adalah 1 MB.',
            'max_upload_size_mb.max' => 'Batas maksimal ukuran file adalah 100 MB.',
            'gemini_model.required' => 'Model Gemini AI wajib ditentukan.',
            'gemini_timeout.required' => 'Timeout request Gemini wajib diisi.',
            'gemini_timeout.min' => 'Timeout minimal adalah 10 detik.',
            'gemini_timeout.max' => 'Timeout maksimal adalah 300 detik.',
            'gemini_base_url.required' => 'Base URL Gemini API wajib diisi.',
            'gemini_base_url.url' => 'Format Base URL Gemini tidak valid.',
        ];
    }
}
