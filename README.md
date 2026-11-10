# LAPRAK Checker — Automatic Practicum Report Evaluation System

[![Laravel Version](https://img.shields.io/badge/Laravel-13.x-red.svg)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.3%2B-blue.svg)](https://php.net)
[![MySQL Version](https://img.shields.io/badge/MySQL-8.0%2B-orange.svg)](https://mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/TailwindCSS-v4.0-38bdf8.svg)](https://tailwindcss.com)
[![Tests Status](https://img.shields.io/badge/Tests-62%20Passed-emerald.svg)](tests)
[![AI Integration](https://img.shields.io/badge/Google%20Gemini-Multimodal%20PDF-purple.svg)](https://ai.google.dev)

Sistem evaluasi dan penilaian laporan praktikum mahasiswa berbasis web modern menggunakan **Laravel 13**, **MySQL**, **Tailwind CSS**, **Alpine.js**, **Chart.js**, dan kecerdasan buatan **Google Gemini AI**. Sistem ini membaca berkas dokumen PDF secara multimodal (teks, diagram, tabel, screenshot program), mengidentifikasi komponen laporan secara otomatis, melakukan penilaian objektif berpedoman pada **4 rubrik kriteria resmi**, menghitung nilai akhir secara matematis di sisi backend, menghasilkan bukti temuan per halaman dokumen, serta menyediakan ekspor sertifikat lembar penilaian PDF berstandar A4.

---

## 📑 Daftar Isi
1. [Fitur Utama Sistem](#-fitur-utama-sistem)
2. [Rubrik Penilaian & Formula Matematis](#-rubrik-penilaian--formula-matematis)
3. [Arsitektur & Tumpukan Teknologi](#-arsitektur--tumpukan-teknologi)
4. [Kebutuhan Lingkungan (Prerequisites)](#-kebutuhan-lingkungan-prerequisites)
5. [Panduan Instalasi & Konfigurasi Cepat](#-panduan-instalasi--konfigurasi-cepat)
6. [Kredensial Akun Bawaan (Default Accounts)](#-kredensial-akun-bawaan-default-accounts)
7. [Menjalankan Pemrosesan Latar Belakang (Queue Worker)](#-menjalankan-pemrosesan-latar-belakang-queue-worker)
8. [Pengujian Otomatis (Automated Testing)](#-pengujian-otomatis-automated-testing)
9. [Panduan Integrasi Google Gemini AI](#-panduan-integrasi-google-gemini-ai)
10. [Struktur Direktori Proyek](#-struktur-direktori-proyek)
11. [Keamanan & Deployment Produksi](#-keamanan--deployment-produksi)

---

## 🚀 Fitur Utama Sistem

### 1. Autentikasi & Otorisasi Berbasis Peran (Multi-Role RBAC)
- **Role Administrator**: Mengelola seluruh akun pengguna, konfigurasi model & API key AI, melihat semua laporan, menghapus berkas, dan memantau audit aktivitas sistem.
- **Role Dosen & Asisten Praktikum**: Mengunggah berkas PDF praktikum, memicu analisis AI, memeriksa hasil dan bukti temuan, mengunduh laporan PDF penilaian resmi, serta mengelola riwayat miliknya.
- **Keamanan Akun**: Proteksi brute-force login throttling (maksimal 5 percobaan gagal per menit dengan auto-lockout), form request validation, enkripsi kata sandi menggunakan Bcrypt (cost 12), dan Laravel Authorization Policies.

### 2. Dashboard Analitik & Visualisasi Data
- **Ringkasan KPI Real-time**: Total laporan diunggah, laporan selesai dinilai, laporan gagal, nilai rata-rata keseluruhan, dan total pengguna aktif.
- **Grafik Interaktif (Chart.js)**:
  - *Line Chart Tren Nilai Laporan*: Pergerakan skor praktikum berdasarkan tanggal.
  - *Doughnut Chart Distribusi Kategori Nilai*: Sebaran predikat dari "Sangat Baik" hingga "Sangat Kurang".
- **Tabel Laporan Terbaru & Feed Timeline Aktivitas**: Log rekaman aksi pengguna sistem.

### 3. Pengolahan & Validasi Dokumen PDF
- Antarmuka drag-and-drop modern dengan validasi MIME `application/pdf`, ekstensi, dan pembatasan ukuran berkas dinamis (default 15 MB).
- Penyimpanan dokumen pada Laravel Private Storage (`storage/app/private/reports/`) agar tidak dapat diakses langsung oleh publik tanpa otorisasi.
- Ekstraksi metadata otomatis (Nama Mahasiswa, NIM, Mata Kuliah, Judul Praktikum) menggunakan `smalot/pdfparser` dan fallback regex heuristik.
- Deteksi dokumen hasil pemindaian (Scanned PDF) untuk memberikan peringatan dini kepada asisten jika teks tidak dapat diekstraksi secara langsung.

### 4. Analisis Multimodal AI (Google Gemini 2.5 Flash / Pro)
- Mengirim dokumen PDF sebagai payload base64 multimodal ke REST API Google Gemini.
- Penerapan prompt terstruktur ketat (*JSON Schema Output*) yang memaksa AI menghasilkan skor bilangan bulat (0–5), analisis objektif, referensi nomor halaman temuan bukti, kelemahan laporan, rekomendasi perbaikan, serta batas pemeriksaan.
- Penanganan timeout, retry otomatis dengan eksponensial backoff untuk error sementara (503/429), dan pembersihan response markdown.

### 5. Backend Mathematical Scoring & Validation
- **Perhitungan Deterministik**: Nilai akhir dan kategori predikat dihitung ulang 100% di backend Laravel untuk menjamin konsistensi matematis dan mencegah manipulasi skor oleh AI.
- Transaksi database atomik (`DB::transaction`) untuk memastikan integritas data evaluasi dan rincian kriteria.

### 6. Riwayat Pemeriksaan & Filter Lengkap
- Pencarian multi-kolom (Nama mahasiswa, NIM, Mata kuliah, Nama berkas asli).
- Filter status analisis (Selesai, Sedang Diproses, Gagal).
- Filter kategori predikat nilai (Sangat Baik, Baik, Cukup, Kurang, Sangat Kurang).
- Filter rentang tanggal pengunggahan disertai navigasi pagination responsif.

### 7. Ekspor Lembar Evaluasi Resmi PDF (A4)
- Dihasilkan menggunakan `barryvdh/laravel-dompdf`.
- Format tata letak dokumen resmi institusional (Kop surat, metadata mahasiswa, ringkasan nilai & badge predikat, tabel 4 kriteria dengan bobot skor, rincian kelemahan laporan, serta poin rekomendasi perbaikan untuk mahasiswa).

### 8. Manajemen Pengguna & Pengaturan Sistem (Khusus Admin)
- CRUD Pengguna (Nama, Email, Role, Kata Sandi, proteksi agar admin tidak dapat menghapus akunnya sendiri).
- Panel Pengaturan Sistem: Penggantian model Gemini AI, pembaruan API key (disertai sensor masking keamanan), Base URL, timeout request, dan kapasitas unggah berkas.
- Audit Trail komprehensif (`activity_logs`) mencatat setiap aksi login, unggah, analisis, pembaruan pengguna, dan perubahan konfigurasi.

---

## 📊 Rubrik Penilaian & Formula Matematis

Sistem mengacu pada 4 kriteria rubrik baku dengan rentang skor **0 hingga 5** untuk setiap kriteria:

| No | Kriteria Evaluasi | Bobot Maksimal | Indikator Utama yang Diperiksa |
|:---:|:---|:---:|:---|
| **1** | **Kelengkapan Komponen** | **5** | Keberadaan Pre Test, Hasil Praktikum (Alat & Bahan, Langkah Kerja, Implementasi/Dokumentasi Screenshot Program, Analisis Hasil), dan Post Test. |
| **2** | **Kualitas Penulisan Hasil Praktikum** | **5** | Alur penyajian berurutan, kejelasan langkah, kesesuaian screenshot dengan penjelasan kode, adanya keterangan gambar (*caption*), dan kemudahan memahami hasil eksekusi program. |
| **3** | **Ulasan / Refleksi Praktikum** | **5** | Kedalaman refleksi pemahaman materi, kendala teknis yang dihadapi, solusi pemecahan masalah, temuan hasil praktikum, dan pembelajaran yang didapat. |
| **4** | **Kerapian Penulisan Dokumen** | **5** | Konsistensi margin halaman, ukuran dan jenis font, spasi paragraf, kerapian tata letak tabel/gambar, penomoran halaman, serta penomoran caption gambar/tabel. |

### Rumus Perhitungan Nilai Akhir
Total skor maksimal adalah **20 poin**. Nilai akhir dihitung secara matematis menggunakan rumus:

$$\text{Nilai Akhir} = \left(\frac{\text{Total Skor}}{20}\right) \times 100$$

### Rentang & Kategori Predikat Nilai

| Rentang Nilai Akhir | Predikat | Keterangan Status Kelulusan |
|:---:|:---:|:---|
| **90.00 – 100.00** | **Sangat Baik** | Memenuhi seluruh rubrik dengan kualitas tinggi dan dokumentasi sempurna. |
| **80.00 – 89.99** | **Baik** | Struktur lengkap dan jelas dengan sedikit catatan penyempurnaan minor. |
| **70.00 – 79.99** | **Cukup** | Memenuhi standar minimum namun membutuhkan penguatan pada analisis/refleksi. |
| **60.00 – 69.99** | **Kurang** | Terdapat komponen penting yang hilang atau hasil sulit dipahami. |
| **0.00 – 59.99** | **Sangat Kurang** | Laporan tidak memenuhi kriteria kelayakan dokumen praktikum. |

---

## 🛠 Arsitektur & Tumpukan Teknologi

- **Server Backend**: PHP 8.3+, Laravel 13 Framework (MVC Architecture).
- **Basis Data**: MySQL 8.0+ dengan InnoDB engine, Foreign Key Cascading, dan Transaksi Atomik.
- **Antarmuka Frontend**: Blade Template Engine, Tailwind CSS v4, Alpine.js v3, Lucide Icons.
- **Visualisasi Grafik**: Chart.js v4.
- **Pengolah PDF**: `smalot/pdfparser` (Ekstraksi teks cover & halaman) dan `barryvdh/laravel-dompdf` (Cetak lembar penilaian A4).
- **Kecerdasan Buatan**: Google Gemini AI (REST API `gemini-2.5-flash` / `gemini-2.5-pro` multimodal).
- **Task Queue Worker**: Laravel Database Queue untuk pemrosesan asinkron dokumen bervolume tinggi.
- **Build Tool**: Vite v8.

---

## 💻 Kebutuhan Lingkungan (Prerequisites)

Sebelum menjalankan aplikasi, pastikan sistem operasi Linux/macOS/Windows Anda telah terpasang:
- **PHP** versi 8.2 atau 8.3 dengan ekstensi: `php-cli`, `php-mbstring`, `php-xml`, `php-curl`, `php-mysql`, `php-gd`, `php-zip`.
- **Composer** versi 2.6+.
- **MySQL Server** versi 8.0+.
- **Node.js** versi 18+ (disarankan Node 20 LTS atau Node 24) & **npm**.
- **Git**.

---

## 📥 Panduan Instalasi & Konfigurasi Cepat

Ikuti langkah-langkah berikut untuk menyiapkan aplikasi secara lokal:

### 1. Masuk ke Direktori Proyek
```bash
cd laprak-checker
```

### 2. Salin Berkas Lingkungan (.env)
```bash
cp .env.example .env
```

### 3. Pasang Dependensi Composer & Node
```bash
composer install
npm install
```

### 4. Buat Application Encryption Key
```bash
php artisan key:generate
```

### 5. Konfigurasi Database di Berkas `.env`
Buka file `.env` dan sesuaikan koneksi database MySQL Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laprak_checker
DB_USERNAME=root
DB_PASSWORD=
```
*(Catatan: Buat database `laprak_checker` terlebih dahulu di MySQL jika belum tersedia).*

### 6. Masukkan Google Gemini API Key
Dapatkan API Key gratis di [Google AI Studio](https://aistudio.google.com/):
```env
GEMINI_API_KEY=AIzaSyBxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
GEMINI_MODEL=gemini-2.5-flash
```

### 7. Jalankan Migrasi Basis Data & Database Seeder
```bash
php artisan migrate:fresh --seed
```
Perintah ini akan membuat struktur seluruh tabel dan mengisi akun pengguna awal serta contoh laporan evaluasi.

### 8. Kompilasi Aset Frontend
```bash
npm run build
# Atau untuk mode hot-reload pengembangan:
# npm run dev
```

### 9. Jalankan Development Server
```bash
php artisan serve
```
Buka peramban (browser) dan akses: **http://localhost:8000**

---

## 🔑 Kredensial Akun Bawaan (Default Accounts)

Setelah menjalankan `php artisan db:seed`, Anda dapat langsung masuk menggunakan akun default berikut:

| Peran (Role) | Alamat Email | Kata Sandi | Hak Akses Utama |
|:---|:---|:---|:---|
| **Administrator** | `admin@laprak.test` | `password` | Akses penuh, kelola pengguna, ubah setting AI, hapus laporan |
| **Dosen Pengampu** | `dosen@laprak.test` | `password` | Unggah PDF, evaluasi AI, periksa bukti temuan, unduh lembar penilaian |
| **Asisten Praktikum** | `asisten@laprak.test` | `password` | Unggah PDF, evaluasi AI, periksa laporan, ekspor sertifikat penilaian |

---

## ⚙️ Menjalankan Pemrosesan Latar Belakang (Queue Worker)

Untuk pemrosesan berkas PDF yang membutuhkan waktu lama tanpa memblokir peramban pengguna, analisis AI dapat dieksekusi secara asinkron menggunakan Laravel Queue Worker:

```bash
php artisan queue:work --timeout=180 --tries=3
```

Konfigurasi antrean pada `.env`:
- Mode pengujian cepat / sinkron: `QUEUE_CONNECTION=sync`
- Mode antrean database produksi: `QUEUE_CONNECTION=database`

---

## 🧪 Pengujian Otomatis (Automated Testing)

Aplikasi dilengkapi pengujian komprehensif (Feature & Unit Tests) yang mencakup seluruh skenario sistem:

```bash
# Menjalankan seluruh test suite (62 skenario pengujian)
php artisan test

# Menjalankan spesifik test module
php artisan test --filter=AuthTest
php artisan test --filter=ReportUploadTest
php artisan test --filter=GeminiServiceTest
php artisan test --filter=EvaluationTest
php artisan test --filter=HistoryAndExportTest
php artisan test --filter=UserAndSettingTest
php artisan test --filter=ComprehensiveIntegrationTest
```

**Cakupan Pengujian:**
- [x] Autentikasi, otorisasi RBAC, middleware role protection, dan throttling lockout.
- [x] Pengunggahan berkas PDF, validasi ukuran/tipe, deteksi metadata cover regex & scanned PDF.
- [x] Mocking REST API Google Gemini multimodal, clamping skor (0–5), dan parsing format JSON tangguh.
- [x] Validasi matematis backend: $\text{Nilai Akhir} = (\text{Total Skor} / 20) \times 100$ dan kategori predikat.
- [x] Pencarian riwayat multi-kriteria dan ekspor lembar evaluasi PDF DomPDF.
- [x] Manajemen CRUD pengguna oleh Admin dan pencegahan admin menghapus akun miliknya sendiri.
- [x] Pengaturan sistem dan sensor masking API key pada antarmuka.

---

## 🤖 Panduan Integrasi Google Gemini AI

Aplikasi menggunakan REST API resmi Google Gemini v1beta multimodal:
- **Model Default**: `gemini-2.5-flash` (Pilihan terbaik untuk performa cepat, efisiensi kuota, dan kapabilitas penalaran multimodal membaca teks dan visual dokumen PDF).
- **Model Alternatif**: `gemini-2.5-pro` (Dapat diaktifkan melalui menu **Pengaturan** oleh Admin untuk pemeriksaan laporan skripsi/proyek akhir berdokumen tebal).
- **Format Payload**: Berkas PDF dikirim secara inline base64 (`application/pdf`) langsung ke endpoint model `generateContent`.
- **Skema Output**: AI diinstruksikan menghasilkan respons JSON murni dengan skema:
```json
{
  "summary": "Ringkasan evaluasi keseluruhan dokumen...",
  "criteria": {
    "kelengkapan": { "score": 5, "analysis": "...", "page_evidence": "Halaman 1, 3, 10" },
    "kualitas": { "score": 4, "analysis": "...", "page_evidence": "Halaman 4-7" },
    "refleksi": { "score": 4, "analysis": "...", "page_evidence": "Halaman 11" },
    "kerapian": { "score": 4, "analysis": "...", "page_evidence": "Halaman 2, 8" }
  },
  "weaknesses": ["Kekurangan 1", "Kekurangan 2"],
  "recommendations": ["Rekomendasi 1", "Rekomendasi 2"],
  "limitations": "Catatan keterbatasan pembacaan AI..."
}
```

---

## 📁 Struktur Direktori Proyek

```text
laprak-checker/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── EvaluationController.php
│   │   │   ├── HistoryController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── ReportController.php
│   │   │   ├── SettingController.php
│   │   │   └── UserController.php
│   │   ├── Middleware/
│   │   │   └── EnsureUserHasRole.php
│   │   └── Requests/
│   │       ├── Auth/LoginRequest.php
│   │       ├── Profile/UpdatePasswordRequest.php
│   │       ├── Profile/UpdateProfileRequest.php
│   │       ├── Report/UploadReportRequest.php
│   │       ├── Setting/UpdateSettingRequest.php
│   │       └── User/StoreUserRequest.php & UpdateUserRequest.php
│   ├── Jobs/
│   │   └── AnalyzeReportJob.php
│   ├── Models/
│   │   ├── ActivityLog.php
│   │   ├── Evaluation.php
│   │   ├── EvaluationDetail.php
│   │   ├── Report.php
│   │   └── User.php
│   ├── Policies/
│   │   ├── ReportPolicy.php
│   │   └── UserPolicy.php
│   └── Services/
│       ├── EvaluationScoringService.php
│       ├── GeminiService.php
│       └── PdfAnalysisService.php
├── config/
│   └── laprak.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── auth/login.blade.php
│   │   ├── components/layouts/app.blade.php & auth.blade.php
│   │   ├── dashboard/index.blade.php
│   │   ├── evaluations/show.blade.php & pdf.blade.php
│   │   ├── history/index.blade.php
│   │   ├── profile/edit.blade.php
│   │   ├── reports/create.blade.php
│   │   ├── settings/index.blade.php
│   │   └── users/index.blade.php, create.blade.php, edit.blade.php
├── routes/
│   └── web.php
└── tests/
    └── Feature/ (62 automated tests)
```

---

## 🔒 Keamanan & Deployment Produksi

Sebelum melakukan deployment ke server produksi:
1. Pastikan `APP_DEBUG=false` dan `APP_ENV=production` pada berkas `.env`.
2. Jalankan optimasi cache:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
3. Atur permission direktori storage dan cache:
   ```bash
   chmod -R 775 storage bootstrap/cache
   chown -R www-data:www-data storage bootstrap/cache
   ```
4. Pastikan file PDF yang diunggah tersimpan di private storage (`storage/app/private/reports/`) dan **JANGAN PERNAH** membuat symbolic link publik (`php artisan storage:link`) ke direktori private tersebut guna menjaga privasi dokumen praktikum mahasiswa.
5. Jalankan antrean dengan Process Manager seperti **Supervisor** atau **systemd service** untuk mengawasi worker `php artisan queue:work`.

---

## 📄 Lisensi

Aplikasi ini dilisensikan di bawah lisensi institusi dan ditujukan untuk peningkatan mutu kegiatan praktikum akademik.

mysql -u root --socket=/tmp/laprak_mysql.sock -D laprak_checker

cd laprak-checker
./start.sh