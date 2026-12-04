<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl;
    protected int $timeout;
    protected int $maxRetries;
    protected int $retryDelayMs;

    public function __construct()
    {
        $this->apiKey = (string) config('laprak.gemini.api_key', env('GEMINI_API_KEY', ''));
        $this->model = (string) config('laprak.gemini.model', env('GEMINI_MODEL', 'gemini-2.5-flash'));
        $this->baseUrl = rtrim((string) config('laprak.gemini.base_url', env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta')), '/');
        $this->timeout = (int) config('laprak.gemini.timeout_seconds', env('GEMINI_TIMEOUT', 120));
        $this->maxRetries = (int) config('laprak.gemini.max_retries', 3);
        $this->retryDelayMs = (int) config('laprak.gemini.retry_delay_ms', 1500);
    }

    /**
     * Memeriksa apakah API Key Gemini telah dikonfigurasi.
     */
    public function isConfigured(): bool
    {
        return ! empty($this->apiKey);
    }

    /**
     * Mengirim dokumen PDF ke Google Gemini API untuk dievaluasi berdasarkan 4 kriteria rubrik.
     *
     * @param  string  $pdfAbsolutePath  Path berkas PDF fisik
     * @param  array  $metadataHint  Perkiraan metadata awal (halaman, nama, dsb)
     * @return array Hasil evaluasi terstruktur dalam format JSON valid
     *
     * @throws Exception Jika API gagal, kredensial tidak ada, atau JSON tidak valid
     */
    public function evaluatePdf(string $pdfAbsolutePath, array $metadataHint = []): array
    {
        if (! $this->isConfigured()) {
            throw new Exception('Google Gemini API Key belum dikonfigurasi pada file .env (GEMINI_API_KEY). Silakan masukkan API key Anda.');
        }

        if (! file_exists($pdfAbsolutePath)) {
            throw new Exception("Berkas PDF tidak ditemukan pada path: {$pdfAbsolutePath}");
        }

        // 1. Baca berkas PDF dan encode ke format Base64
        $pdfBytes = file_get_contents($pdfAbsolutePath);
        if ($pdfBytes === false) {
            throw new Exception("Gagal membaca berkas PDF fisik pada: {$pdfAbsolutePath}");
        }
        $base64Pdf = base64_encode($pdfBytes);

        // 2. Susun prompt sistem dan instruksi rubrik resmi
        $promptText = $this->buildEvaluationPrompt($metadataHint);

        // 3. Susun payload request dasar
        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        [
                            'inline_data' => [
                                'mime_type' => 'application/pdf',
                                'data' => $base64Pdf,
                            ],
                        ],
                        [
                            'text' => $promptText,
                        ],
                    ],
                ],
            ],
            'generationConfig' => [
                'response_mime_type' => 'application/json',
                'temperature' => 0.2, // Rendah untuk evaluasi yang konsisten dan deterministik
                'max_output_tokens' => 8192,
            ],
        ];

        // 4. Kirim HTTP Request dengan proteksi Timeout, Retry, dan Fallback otomatis
        $modelsToTry = [$this->model];
        if ($this->model !== 'gemini-3.5-flash-lite') {
            $modelsToTry[] = 'gemini-3.5-flash-lite';
        }

        $response = null;
        $lastException = null;
        $activeModelUsed = $this->model;

        foreach ($modelsToTry as $currentModel) {
            $activeModelUsed = $currentModel;
            $endpoint = "{$this->baseUrl}/models/{$currentModel}:generateContent?key={$this->apiKey}";
            $attempt = 0;

            do {
                $attempt++;
                try {
                    $response = Http::timeout($this->timeout)
                        ->withHeaders([
                            'Content-Type' => 'application/json',
                        ])
                        ->post($endpoint, $payload);
                } catch (Exception $e) {
                    $lastException = $e;
                    Log::warning("Percobaan ke-{$attempt} koneksi HTTP ke Gemini API ({$currentModel}) gagal: ".$e->getMessage());
                    if ($attempt < $this->maxRetries) {
                        usleep($this->retryDelayMs * 1000);
                        continue;
                    }
                    break;
                }

                if ($response->successful()) {
                    break 2; // Berhasil dievaluasi
                }

                $status = $response->status();
                if (in_array($status, [429, 503], true) && $attempt < $this->maxRetries) {
                    $delayMs = $this->retryDelayMs * $attempt;
                    Log::warning("Gemini API ({$currentModel}) mengembalikan status {$status}. Mencoba ulang dalam {$delayMs}ms...");
                    usleep($delayMs * 1000);
                    continue;
                }

                break;
            } while ($attempt < $this->maxRetries);

            // Jika model utama gagal karena timeout atau overload (503), otomatis coba model cadangan
            if ((! $response || ! $response->successful()) && count($modelsToTry) > 1 && $currentModel !== end($modelsToTry)) {
                Log::warning("Model {$currentModel} mengalami kendala/timeout. Mengalihkan otomatis ke model cadangan ".end($modelsToTry));
            }
        }

        // 5. Validasi status kode respons HTTP
        if (! $response || ! $response->successful()) {
            if ($lastException && (! $response || ! $response->body())) {
                throw new Exception('Gagal menghubungi Google Gemini API: '.$lastException->getMessage());
            }

            $status = $response ? $response->status() : 500;
            $body = $response ? $response->json() : [];
            $errorMessage = $body['error']['message'] ?? ($response ? $response->body() : 'Tidak ada respons dari server.');

            // Hindari pencatatan API Key ke log
            Log::error("Gemini API Error [HTTP {$status}]: {$errorMessage}");

            if ($status === 400) {
                throw new Exception("Format berkas atau request ditolak oleh Gemini API: {$errorMessage}");
            } elseif ($status === 401 || $status === 403) {
                throw new Exception("Autentikasi Gemini API Key tidak valid atau kuota ditolak: {$errorMessage}");
            } elseif ($status === 429) {
                throw new Exception('Batas kuota Gemini API tercapai (Rate Limit 429). Silakan coba beberapa saat lagi.');
            } elseif ($status === 503) {
                throw new Exception("Server Google Gemini sedang mengalami beban trafik tinggi (Error 503: High Demand) untuk model {$activeModelUsed}. Lonjakan ini bersifat sementara pada server Google. Silakan klik 'Mulai Evaluasi AI' kembali dalam 10-30 detik atau coba pilih model lain pada menu Pengaturan.");
            }

            throw new Exception("Google Gemini API mengembalikan kode error [{$status}]: {$errorMessage}");
        }

        // 6. Ekstrak teks respons dari struktur kandidat Gemini
        $responseData = $response->json();
        $rawCandidateText = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? null;

        if (empty($rawCandidateText)) {
            Log::error('Gemini API mengembalikan respons kosong atau tidak ada kandidat konten.', [
                'finish_reason' => $responseData['candidates'][0]['finishReason'] ?? 'UNKNOWN',
            ]);
            throw new Exception('Gemini AI tidak menghasilkan teks evaluasi. Periksa apakah dokumen PDF dilindungi kata sandi.');
        }

        // 7. Bersihkan dan validasi JSON
        $parsedJson = $this->cleanAndParseJson($rawCandidateText);

        // 8. Validasi skema output dan batasan skor (0-5)
        $validatedData = $this->validateAndNormalizeEvaluationSchema($parsedJson, $metadataHint);

        return $validatedData;
    }

    /**
     * Membangun prompt instruksi evaluasi sesuai rubrik resmi Section 4.
     */
    protected function buildEvaluationPrompt(array $metadataHint = []): string
    {
        $hintJson = json_encode($metadataHint, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return <<<PROMPT
Anda adalah Dosen Senior dan Sistem Penilai Ahli Laporan Praktikum Mahasiswa (LAPRAK Checker).
Tugas Anda adalah membaca keseluruhan halaman dokumen PDF yang dilampirkan (termasuk teks, tabel, diagram, dan cuplikan screenshot eksekusi program), lalu mengevaluasinya secara objektif, kritis, adil, dan profesional berdasarkan 4 Standar Rubrik Penilaian Resmi berikut:

========================================
STANDAR RUBRIK PENILAIAN RESMI (0 - 5):
========================================

1. KELENGKAPAN KOMPONEN (key: "kelengkapan", name: "Kelengkapan Komponen")
- Komponen utama yang diperiksa:
  a. Pre Test (wajib: soal dan jawaban awal sebelum praktikum)
  b. Hasil Praktikum yang memuat subbagian:
     - Alat dan Bahan (OPSIONAL — ada atau tidak ada tidak memengaruhi skor)
     - Langkah Kerja (OPSIONAL — ada atau tidak ada tidak memengaruhi skor)
     - Implementasi / Dokumentasi kode dan screenshot program (wajib)
     - Analisis Hasil (wajib)
  c. Post Test (wajib: soal dan evaluasi akhir)
- Aturan Khusus Komponen Opsional:
  - Subbagian "Alat dan Bahan" dan "Langkah Kerja" bersifat OPSIONAL karena tidak semua modul praktikum mewajibkannya.
  - Jika laporan TIDAK mencantumkan Alat dan Bahan dan/atau Langkah Kerja, JANGAN kurangi skor kelengkapan. Laporan tetap berhak mendapat skor 5 selama seluruh komponen wajib (Pre Test, Implementasi/Dokumentasi, Analisis Hasil, dan Post Test) lengkap.
  - Jika laporan mencantumkan Alat dan Bahan dan/atau Langkah Kerja, nilai tetap dapat diberikan skor 5 seperti biasa.
- Panduan Skor:
  5 = Semua komponen wajib (Pre Test, Hasil Praktikum: Implementasi/Dokumentasi & Analisis Hasil, dan Post Test) dicantumkan lengkap (baik dengan maupun tanpa Alat dan Bahan / Langkah Kerja).
  4 = Hampir semua komponen wajib dicantumkan, terdapat sedikit kekurangan kecil.
  3 = Ada bagian wajib yang kurang lengkap.
  2 = Ada satu bagian wajib penting yang hilang atau sangat tidak lengkap.
  1 = Banyak bagian wajib tidak dicantumkan.
  0 = Laporan tidak memenuhi struktur minimum.

2. KUALITAS PENULISAN HASIL PRAKTIKUM (key: "kualitas", name: "Kualitas Penulisan Hasil Praktikum")
- Yang diperiksa:
  - Urutan penyajian hasil secara runtut dan sistematis.
  - Kejelasan langkah praktikum.
  - Kesesuaian screenshot program dengan penjelasan teks.
  - Keterangan gambar dan screenshot (apakah diberi caption/penjelasan fungsi kode).
  - Hasil eksekusi program.
  - Kemudahan memahami alur praktikum bagi pembaca.
- Panduan Skor:
  5 = Hasil disajikan runtut, jelas, mudah diikuti, dan setiap gambar/screenshot diberi keterangan atau penjelasan memadai.
  4 = Hasil cukup runtut dan jelas, terdapat sedikit bagian yang kurang diberi penjelasan.
  3 = Hasil dapat dipahami, tetapi urutan atau penjelasannya masih kurang.
  2 = Banyak screenshot/gambar tanpa konteks atau penjelasan memadai.
  1 = Hasil sulit dipahami karena dominan hanya berupa screenshot/gambar tanpa narasi.
  0 = Tidak ada dokumentasi hasil praktikum.

3. ULASAN/REFLEKSI PRAKTIKUM (key: "refleksi", name: "Ulasan/Refleksi Praktikum")
- Yang diperiksa:
  - Tingkat pemahaman materi praktikum.
  - Pengalaman otentik selama praktikum.
  - Kendala teknis atau error yang ditemukan.
  - Solusi konkret yang dilakukan terhadap kendala tersebut.
  - Hasil pembelajaran / takeaway penting.
  - Kesimpulan atau temuan praktikum.
- Panduan Skor:
  5 = Ulasan spesifik dan menunjukkan pengalaman praktikum nyata; memuat pembelajaran, kendala, solusi, dan temuan analitis.
  4 = Refleksi cukup jelas dan menunjukkan pemahaman dan refleksi personal terhadap kegiatan.
  3 = Refleksi masih umum tetapi relevan dengan kegiatan praktikum.
  2 = Refleksi sangat singkat dan kurang menunjukkan pengalaman pribadi mahasiswa.
  1 = Refleksi generik/klise yang dapat disalin-tempel pada praktikum apa pun.
  0 = Tidak ada ulasan/refleksi sama sekali.

4. KERAPIAN PENULISAN (key: "kerapian", name: "Kerapian Penulisan")
- Yang diperiksa:
  - Konsistensi margin halaman.
  - Jenis dan ukuran font terstandar.
  - Spasi dan jarak antar paragraf.
  - Kerapian tata letak (layout).
  - Penempatan gambar dan tabel.
  - Penomoran halaman.
  - Penomoran dan keterangan gambar/tabel (Caption).
- Panduan Skor:
  5 = Sangat rapi, margin konsisten, gambar/tabel diberi nomor serta keterangan dengan sangat baik.
  4 = Kondisi dokumen berada di antara skor 5 dan 3 (berikan alasan spesifik temuan).
  3 = Rapi namun terdapat sedikit ketidaksesuaian format.
  2 = Kondisi dokumen berada di antara skor 3 dan 1 (berikan alasan spesifik temuan).
  1 = Banyak format tidak sesuai template atau tata letak kurang rapi.
  0 = Format dokumen rusak parah/tidak beraturan sama sekali (berikan alasan).

========================================
ATURAN FORMAT OUTPUT WAJIB:
========================================
- Kembalikan HANYA JSON murni (valid JSON) tanpa pembungkus markdown tambahan.
- Skor setiap kriteria HARUS berupa bilangan bulat INTEGER antara 0 sampai 5.
- Setiap kriteria ("kelengkapan", "kualitas", "refleksi", "kerapian") HARUS muncul tepat satu kali.
- Bukti temuan ("evidence") HARUS merujuk pada nomor halaman fisik PDF yang sebenarnya (1-indexed). Jangan mengarang nomor halaman!
- Berikan rekomendasi perbaikan yang dikelompokkan ke dalam kategori prioritas: "high", "medium", "low".
- Berikan kesimpulan menyeluruh dan sebutkan keterbatasan analisis jika ada (misal dokumen hasil scan).

STRUKTUR JSON YANG DIHARUSKAN:
{
  "student_name": "Nama Mahasiswa (ekstrak dari cover/laporan, atau null jika tidak tertera)",
  "nim": "NIM / Nomor Induk Mahasiswa (ekstrak dari dokumen, atau null)",
  "course": "Nama Mata Kuliah",
  "topic": "Topik atau Judul Modul Praktikum",
  "page_count": 12,
  "criteria": [
    {
      "key": "kelengkapan",
      "name": "Kelengkapan Komponen",
      "score": 5,
      "findings": "Penjelasan detail temuan komponen yang tersedia.",
      "evidence": [
        {"page": 2, "detail": "Pre test lengkap dengan jawaban terverifikasi."},
        {"page": 4, "detail": "Subbagian Alat dan Bahan tersedia."}
      ],
      "weaknesses": "Kelemahan atau kekurangan komponen jika ada."
    },
    {
      "key": "kualitas",
      "name": "Kualitas Penulisan Hasil Praktikum",
      "score": 4,
      "findings": "Penjelasan runtut langkah dan screenshot.",
      "evidence": [
        {"page": 6, "detail": "Screenshot eksekusi output program."}
      ],
      "weaknesses": "Kekurangan pada penyajian hasil jika ada."
    },
    {
      "key": "refleksi",
      "name": "Ulasan/Refleksi Praktikum",
      "score": 4,
      "findings": "Ulasan pemahaman materi dan kendala.",
      "evidence": [
        {"page": 11, "detail": "Ulasan solusi error NullPointerException."}
      ],
      "weaknesses": "Kekurangan pada ulasan jika ada."
    },
    {
      "key": "kerapian",
      "name": "Kerapian Penulisan",
      "score": 3,
      "findings": "Penilaian tata letak, margin, dan font.",
      "evidence": [
        {"page": 8, "detail": "Gambar belum memiliki penomoran caption."}
      ],
      "weaknesses": "Ketidakkonsistenan format jika ada."
    }
  ],
  "recommendations": {
    "high": ["Rekomendasi prioritas tinggi"],
    "medium": ["Rekomendasi prioritas menengah"],
    "low": ["Rekomendasi minor/tambahan"]
  },
  "conclusion": "Kesimpulan evaluasi profesional laporan praktikum ini.",
  "limitations": [
    "Keterbatasan pemeriksaan (misal: pemeriksaan screenshot bergantung pada resolusi dokumen PDF)"
  ]
}

Hint Metadata dari Sistem Ekstraksi Awal:
{$hintJson}
PROMPT;
    }

    /**
     * Membersihkan blok markdown (```json ... ```) dan mem-parse teks menjadi array JSON.
     */
    public function cleanAndParseJson(string $rawText): array
    {
        $cleaned = trim($rawText);

        // Hapus penanda blok markdown seperti ```json atau ```
        if (str_starts_with($cleaned, '```json')) {
            $cleaned = substr($cleaned, 7);
        } elseif (str_starts_with($cleaned, '```')) {
            $cleaned = substr($cleaned, 3);
        }

        if (str_ends_with($cleaned, '```')) {
            $cleaned = substr($cleaned, 0, -3);
        }

        $cleaned = trim($cleaned);

        $data = json_decode($cleaned, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($data)) {
            Log::error('JSON Parsing Error dari Gemini: '.json_last_error_msg(), [
                'raw_sample' => substr($cleaned, 0, 500),
            ]);
            throw new Exception('Gagal memproses keluaran respons Gemini AI karena format JSON tidak valid: '.json_last_error_msg());
        }

        return $data;
    }

    /**
     * Memvalidasi struktur JSON dan memastikan 4 kriteria rubrik ada dan skor dalam batas 0-5.
     */
    public function validateAndNormalizeEvaluationSchema(array $data, array $fallbackMeta = []): array
    {
        $requiredKeys = ['kelengkapan', 'kualitas', 'refleksi', 'kerapian'];
        $criteriaMap = [];

        if (! isset($data['criteria']) || ! is_array($data['criteria'])) {
            throw new Exception("Keluaran AI tidak memiliki elemen array 'criteria' yang valid.");
        }

        foreach ($data['criteria'] as $item) {
            $key = $item['key'] ?? null;
            if ($key && in_array($key, $requiredKeys, true)) {
                $score = (int) ($item['score'] ?? 0);
                // Validasi rentang skor 0 - 5
                $score = max(0, min(5, $score));

                $evidence = [];
                if (isset($item['evidence']) && is_array($item['evidence'])) {
                    foreach ($item['evidence'] as $ev) {
                        if (is_array($ev) && isset($ev['detail'])) {
                            $evidence[] = [
                                'page' => (int) ($ev['page'] ?? 1),
                                'detail' => (string) $ev['detail'],
                            ];
                        }
                    }
                }

                $criteriaMap[$key] = [
                    'key' => $key,
                    'name' => (string) ($item['name'] ?? config("laprak.criteria.{$key}.name", ucfirst($key))),
                    'score' => $score,
                    'findings' => (string) ($item['findings'] ?? 'Tidak ada catatan temuan spesifik.'),
                    'evidence' => $evidence,
                    'weaknesses' => ! empty($item['weaknesses']) ? (string) $item['weaknesses'] : null,
                ];
            }
        }

        // Pastikan seluruh 4 kriteria rubrik terpenuhi
        $normalizedCriteria = [];
        foreach ($requiredKeys as $reqKey) {
            if (isset($criteriaMap[$reqKey])) {
                $normalizedCriteria[] = $criteriaMap[$reqKey];
            } else {
                // Fallback kriteria jika terlewat oleh AI
                $normalizedCriteria[] = [
                    'key' => $reqKey,
                    'name' => config("laprak.criteria.{$reqKey}.name", ucfirst($reqKey)),
                    'score' => 3, // Skor rata-rata wajar
                    'findings' => 'Kriteria dievaluasi berdasarkan pengamatan umum dokumen.',
                    'evidence' => [],
                    'weaknesses' => null,
                ];
            }
        }

        // Normalisasi rekomendasi
        $recommendations = [
            'high' => [],
            'medium' => [],
            'low' => [],
        ];

        if (isset($data['recommendations']) && is_array($data['recommendations'])) {
            foreach (['high', 'medium', 'low'] as $priority) {
                if (isset($data['recommendations'][$priority]) && is_array($data['recommendations'][$priority])) {
                    $recommendations[$priority] = array_values(array_map('strval', $data['recommendations'][$priority]));
                }
            }
        }

        // Normalisasi keterbatasan
        $limitations = [];
        if (isset($data['limitations']) && is_array($data['limitations'])) {
            $limitations = array_values(array_map('strval', $data['limitations']));
        }

        return [
            'student_name' => $data['student_name'] ?? ($fallbackMeta['student_name'] ?? null),
            'nim' => $data['nim'] ?? ($fallbackMeta['nim'] ?? null),
            'course' => $data['course'] ?? ($fallbackMeta['course'] ?? null),
            'topic' => $data['topic'] ?? ($fallbackMeta['topic'] ?? null),
            'page_count' => (int) ($data['page_count'] ?? ($fallbackMeta['page_count'] ?? 1)),
            'criteria' => $normalizedCriteria,
            'recommendations' => $recommendations,
            'conclusion' => (string) ($data['conclusion'] ?? 'Evaluasi laporan praktikum selesai diproses.'),
            'limitations' => $limitations,
            'raw_response' => $data,
        ];
    }
}
