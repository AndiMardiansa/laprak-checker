<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Evaluation;
use App\Models\EvaluationDetail;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dosen = User::where('email', 'dosen@laprak.test')->first();
        $asisten = User::where('email', 'asisten@laprak.test')->first();

        if (! $dosen || ! $asisten) {
            return;
        }

        // Contoh Laporan 1 (Nilai: 80 - Baik)
        $report1 = Report::create([
            'user_id' => $dosen->id,
            'original_name' => 'LAPRAK_PBO_Modul4_RizkyAnanda.pdf',
            'stored_path' => 'reports/sample_report_1.pdf',
            'student_name' => 'Rizky Ananda Putra',
            'nim' => '20210801045',
            'course' => 'Pemrograman Berorientasi Objek',
            'topic' => 'Polimorfisme dan Interface Java',
            'page_count' => 14,
            'status' => Report::STATUS_COMPLETED,
            'error_message' => null,
            'created_at' => now()->subDays(2),
        ]);

        $eval1 = Evaluation::create([
            'report_id' => $report1->id,
            'total_score' => 16.00,
            'final_score' => 80.00,
            'category' => 'Baik',
            'conclusion' => 'Laporan telah memenuhi standar kompetensi praktikum dengan pembahasan implementasi yang terstruktur.',
            'limitations' => [
                'Pemeriksaan difokuskan pada teks, diagram UML, dan screenshot source code.',
            ],
            'recommendations' => [
                'high' => ['Lengkapi keterangan gambar pada tangkapan layar output console modul interface.'],
                'medium' => ['Perbaiki konsistensi margin kanan pada halaman 8-11 agar sesuai template.'],
                'low' => ['Tambahkan referensi dokumentasi Oracle Java pada daftar pustaka.'],
            ],
            'created_at' => now()->subDays(2),
        ]);

        EvaluationDetail::create([
            'evaluation_id' => $eval1->id,
            'criterion_key' => 'kelengkapan',
            'criterion_name' => 'Kelengkapan Komponen',
            'score' => 5,
            'findings' => 'Seluruh komponen wajib (Pre Test, Hasil Praktikum: Alat & Bahan, Langkah Kerja, Implementasi, Analisis, dan Post Test) dicantumkan lengkap.',
            'evidence' => [
                ['page' => 2, 'detail' => 'Soal dan jawaban Pre Test terverifikasi.'],
                ['page' => 4, 'detail' => 'Spesifikasi JDK 21 dan NetBeans IDE pada Alat & Bahan.'],
                ['page' => 13, 'detail' => 'Lembar Post Test terisi lengkap.'],
            ],
            'weaknesses' => 'Tidak ada kekurangan pada kelengkapan struktur.',
        ]);

        EvaluationDetail::create([
            'evaluation_id' => $eval1->id,
            'criterion_key' => 'kualitas',
            'criterion_name' => 'Kualitas Penulisan Hasil Praktikum',
            'score' => 4,
            'findings' => 'Hasil praktikum disajikan runtut dengan cuplikan kode yang jelas, sebagian besar screenshot memiliki deskripsi.',
            'evidence' => [
                ['page' => 6, 'detail' => 'Tangkapan layar eksekusi abstract class Hewan dan subclass Kucing.'],
                ['page' => 9, 'detail' => 'Output eksekusi polimorfisme runtime berhasil ditampilkan.'],
            ],
            'weaknesses' => 'Screenshot baris kode pada halaman 10 belum diberi penjelasan detail alur logika.',
        ]);

        EvaluationDetail::create([
            'evaluation_id' => $eval1->id,
            'criterion_key' => 'refleksi',
            'criterion_name' => 'Ulasan/Refleksi Praktikum',
            'score' => 4,
            'findings' => 'Refleksi mencerminkan pemahaman mendalam tentang dynamic method dispatch serta kendala NullPointerException yang berhasil diselesaikan.',
            'evidence' => [
                ['page' => 12, 'detail' => 'Bagian kendala dan solusi kompilasi interface diuraikan secara spesifik.'],
            ],
            'weaknesses' => 'Hasil pembelajaran dapat diperluas dengan relevansi pada framework modern seperti Spring Boot.',
        ]);

        EvaluationDetail::create([
            'evaluation_id' => $eval1->id,
            'criterion_key' => 'kerapian',
            'criterion_name' => 'Kerapian Penulisan',
            'score' => 3,
            'findings' => 'Dokumen rapi namun ditemukan sedikit pergeseran margin dan penomoran gambar yang belum seragam.',
            'evidence' => [
                ['page' => 8, 'detail' => 'Gambar 4.2 tidak memiliki nomor urut dan caption gambar.'],
            ],
            'weaknesses' => 'Jarak antar paragraf tidak seragam pada subbab implementasi antarmuka.',
        ]);

        // Contoh Laporan 2 (Nilai: 95 - Sangat Baik)
        $report2 = Report::create([
            'user_id' => $asisten->id,
            'original_name' => 'LAPRAK_BDL_Modul2_SitiNurhaliza.pdf',
            'stored_path' => 'reports/sample_report_2.pdf',
            'student_name' => 'Siti Nurhaliza',
            'nim' => '20210801099',
            'course' => 'Basis Data Lanjut',
            'topic' => 'Optimasi Indexing dan Query Execution Plan MySQL',
            'page_count' => 18,
            'status' => Report::STATUS_COMPLETED,
            'error_message' => null,
            'created_at' => now()->subDay(),
        ]);

        $eval2 = Evaluation::create([
            'report_id' => $report2->id,
            'total_score' => 19.00,
            'final_score' => 95.00,
            'category' => 'Sangat Baik',
            'conclusion' => 'Laporan istimewa dengan analisis performa query yang sangat mendalam dan visualisasi benchmark EXPLAIN yang akurat.',
            'limitations' => [
                'Dokumen dianalisis secara menyeluruh termasuk tabel visual hasil benchmark.',
            ],
            'recommendations' => [
                'high' => [],
                'medium' => ['Pertahankan kerapian format dan metode benchmarking pada modul selanjutnya.'],
                'low' => ['Tambahkan perbandingan B-Tree vs Hash index.'],
            ],
            'created_at' => now()->subDay(),
        ]);

        EvaluationDetail::create([
            'evaluation_id' => $eval2->id,
            'criterion_key' => 'kelengkapan',
            'criterion_name' => 'Kelengkapan Komponen',
            'score' => 5,
            'findings' => 'Seluruh komponen laporan terpenuhi secara paripurna tanpa ada yang terlewat.',
            'evidence' => [
                ['page' => 1, 'detail' => 'Cover dan Pre Test lengkap dengan referensi.'],
                ['page' => 17, 'detail' => 'Post Test terjawab dengan simulasi query.'],
            ],
            'weaknesses' => 'Tidak ada kekurangan.',
        ]);

        EvaluationDetail::create([
            'evaluation_id' => $eval2->id,
            'criterion_key' => 'kualitas',
            'criterion_name' => 'Kualitas Penulisan Hasil Praktikum',
            'score' => 5,
            'findings' => 'Penyajian komparasi latency sebelum dan sesudah komposit index disajikan secara analitis dan sangat mudah dipahami.',
            'evidence' => [
                ['page' => 7, 'detail' => 'Output EXPLAIN ANALYZE sebelum indexing (rows examined: 50.000).'],
                ['page' => 11, 'detail' => 'Output EXPLAIN ANALYZE setelah B-Tree index (rows examined: 12).'],
            ],
            'weaknesses' => 'Tidak ditemukan kelemahan berarti.',
        ]);

        EvaluationDetail::create([
            'evaluation_id' => $eval2->id,
            'criterion_key' => 'refleksi',
            'criterion_name' => 'Ulasan/Refleksi Praktikum',
            'score' => 5,
            'findings' => 'Refleksi sangat kontekstual, menjelaskan secara analitis trade-off biaya write overhead saat menambahkan terlalu banyak indeks.',
            'evidence' => [
                ['page' => 16, 'detail' => 'Ulasan dampak index terhadap operasi INSERT/UPDATE massal.'],
            ],
            'weaknesses' => 'Tidak ada kelemahan.',
        ]);

        EvaluationDetail::create([
            'evaluation_id' => $eval2->id,
            'criterion_key' => 'kerapian',
            'criterion_name' => 'Kerapian Penulisan',
            'score' => 4,
            'findings' => 'Tata letak sangat rapi, penomoran tabel dan gambar terstruktur rapi sesuai kaidah akademik.',
            'evidence' => [
                ['page' => 5, 'detail' => 'Tabel 2.1 Format Skema Tabel User Activity.'],
            ],
            'weaknesses' => 'Terdapat satu gambar diagram relasi di halaman 4 dengan margin sisi kiri sedikit berlebih.',
        ]);

        // Catat activity log
        ActivityLog::record($dosen->id, 'EVALUASI_LAPORAN', 'Evaluasi otomatis laporan LAPRAK_PBO_Modul4_RizkyAnanda.pdf selesai.');
        ActivityLog::record($asisten->id, 'EVALUASI_LAPORAN', 'Evaluasi otomatis laporan LAPRAK_BDL_Modul2_SitiNurhaliza.pdf selesai.');
    }
}
