<?php

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;

class UploadReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $maxKilobytes = config('laprak.max_upload_size_mb', 15) * 1024;

        return [
            'report_file' => [
                'required',
                'file',
                'mimes:pdf',
                'mimetypes:application/pdf',
                "max:{$maxKilobytes}",
            ],
            'student_name' => ['nullable', 'string', 'max:255'],
            'nim' => ['nullable', 'string', 'max:50'],
            'course' => ['nullable', 'string', 'max:255'],
            'topic' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Pesan kustom validasi bahasa Indonesia.
     */
    public function messages(): array
    {
        $maxMb = config('laprak.max_upload_size_mb', 15);

        return [
            'report_file.required' => 'Silakan pilih berkas PDF laporan praktikum yang ingin diunggah.',
            'report_file.file' => 'Berkas yang diunggah harus berupa file yang valid.',
            'report_file.uploaded' => "Berkas PDF gagal diunggah ke server. Pastikan ukuran berkas tidak melebihi {$maxMb} MB.",
            'report_file.mimes' => 'Format file yang diterima hanya dokumen PDF (.pdf).',
            'report_file.mimetypes' => 'MIME type file harus berupa application/pdf.',
            'report_file.max' => "Ukuran berkas PDF tidak boleh melebihi batas {$maxMb} MB.",
        ];
    }
}
