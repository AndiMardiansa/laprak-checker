<?php

return [
    /*
    |--------------------------------------------------------------------------
    | LAPRAK Checker System Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi dasar untuk sistem evaluasi laporan praktikum mahasiswa,
    | termasuk batas file upload, kredensial Gemini AI, dan rubrik kriteria.
    |
    */

    'app_name' => env('APP_NAME', 'LAPRAK Checker — Automatic Practicum Report Evaluation System'),

    // Batas maksimal ukuran upload file PDF dalam Megabyte (MB)
    'max_upload_size_mb' => (int) env('MAX_UPLOAD_SIZE_MB', 15),

    // Direktori private storage untuk menyimpan file PDF laporan praktikum
    'storage_disk' => env('REPORTS_STORAGE_DISK', 'local'),
    'storage_directory' => 'reports',

    // Konfigurasi Google Gemini AI
    'gemini' => [
        'api_key' => env('GEMINI_API_KEY', ''),
        'model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
        'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
        'timeout_seconds' => (int) env('GEMINI_TIMEOUT', 60),
        'max_retries' => (int) env('GEMINI_MAX_RETRIES', 2),
        'retry_delay_ms' => (int) env('GEMINI_RETRY_DELAY_MS', 1500),
    ],

    // 4 Kriteria Rubrik Penilaian Resmi
    'criteria' => [
        'kelengkapan' => [
            'key' => 'kelengkapan',
            'name' => 'Kelengkapan Komponen',
            'max_score' => 5,
            'description' => 'Memeriksa Pre Test, Hasil Praktikum (Implementasi/Dokumentasi, Analisis Hasil; Alat & Bahan serta Langkah Kerja bersifat opsional), dan Post Test.',
        ],
        'kualitas' => [
            'key' => 'kualitas',
            'name' => 'Kualitas Penulisan Hasil Praktikum',
            'max_score' => 5,
            'description' => 'Memeriksa urutan penyajian, kejelasan langkah, keterangan screenshot, dan kemudahan pemahaman.',
        ],
        'refleksi' => [
            'key' => 'refleksi',
            'name' => 'Ulasan/Refleksi Praktikum',
            'max_score' => 5,
            'description' => 'Memeriksa refleksi pemahaman materi, pengalaman, kendala, solusi, dan temuan pembelajaran.',
        ],
        'kerapian' => [
            'key' => 'kerapian',
            'name' => 'Kerapian Penulisan',
            'max_score' => 5,
            'description' => 'Memeriksa margin, jenis font, spasi paragraf, penomoran halaman, serta nomor dan keterangan gambar/tabel.',
        ],
    ],

    // Rentang dan Kategori Nilai Akhir
    'grade_categories' => [
        ['min' => 90, 'max' => 100, 'label' => 'Sangat Baik', 'badge' => 'emerald'],
        ['min' => 80, 'max' => 89.99, 'label' => 'Baik', 'badge' => 'blue'],
        ['min' => 70, 'max' => 79.99, 'label' => 'Cukup', 'badge' => 'amber'],
        ['min' => 60, 'max' => 69.99, 'label' => 'Kurang', 'badge' => 'orange'],
        ['min' => 0,  'max' => 59.99, 'label' => 'Sangat Kurang', 'badge' => 'rose'],
    ],
];
