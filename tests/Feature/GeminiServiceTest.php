<?php

namespace Tests\Feature;

use App\Services\GeminiService;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GeminiServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Uji GeminiService melempar exception jika API key belum diisi.
     */
    public function test_gemini_service_throws_exception_if_api_key_not_configured(): void
    {
        Config::set('laprak.gemini.api_key', '');

        $service = new GeminiService();

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Google Gemini API Key belum dikonfigurasi');

        $service->evaluatePdf('/path/dummy.pdf');
    }

    /**
     * Uji GeminiService melempar exception jika berkas PDF tidak ditemukan di disk.
     */
    public function test_gemini_service_throws_exception_if_pdf_file_missing(): void
    {
        Config::set('laprak.gemini.api_key', 'dummy_api_key_123');

        $service = new GeminiService();

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Berkas PDF tidak ditemukan');

        $service->evaluatePdf('/path/berkas_ga_ada.pdf');
    }

    /**
     * Uji pembersihan blok kode markdown ```json ... ``` pada respons Gemini.
     */
    public function test_clean_and_parse_json_removes_markdown_fences(): void
    {
        $service = new GeminiService();

        $rawJsonWithFences = "```json\n{\n  \"student_name\": \"Budi\",\n  \"score\": 5\n}\n```";
        $parsed = $service->cleanAndParseJson($rawJsonWithFences);

        $this->assertEquals('Budi', $parsed['student_name']);
        $this->assertEquals(5, $parsed['score']);
    }

    /**
     * Uji penolakan format JSON rusak dari Gemini.
     */
    public function test_clean_and_parse_json_throws_on_malformed_json(): void
    {
        $service = new GeminiService();

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('format JSON tidak valid');

        $service->cleanAndParseJson('ini bukan json { rusak');
    }

    /**
     * Uji normalisasi skema: menjamin 4 kriteria rubrik dan clamping skor 0-5.
     */
    public function test_validate_and_normalize_evaluation_schema_ensures_four_criteria_and_clamps_scores(): void
    {
        $service = new GeminiService();

        $rawPayload = [
            'student_name' => 'Farhan',
            'nim' => '2021001',
            'criteria' => [
                [
                    'key' => 'kelengkapan',
                    'name' => 'Kelengkapan Komponen',
                    'score' => 99, // Harus di-clamp ke 5
                    'findings' => 'Lengkap sekali',
                    'evidence' => [['page' => 1, 'detail' => 'Cover']],
                ],
                [
                    'key' => 'kualitas',
                    'name' => 'Kualitas Penulisan',
                    'score' => -10, // Harus di-clamp ke 0
                    'findings' => 'Buruk',
                ],
                // 'refleksi' dan 'kerapian' sengaja diabaikan untuk menguji fallback
            ],
            'recommendations' => [
                'high' => ['Perbaiki font'],
            ],
            'conclusion' => 'Cukup baik.',
        ];

        $normalized = $service->validateAndNormalizeEvaluationSchema($rawPayload);

        $this->assertCount(4, $normalized['criteria']);

        $kelengkapan = collect($normalized['criteria'])->firstWhere('key', 'kelengkapan');
        $this->assertEquals(5, $kelengkapan['score']);

        $kualitas = collect($normalized['criteria'])->firstWhere('key', 'kualitas');
        $this->assertEquals(0, $kualitas['score']);

        $refleksi = collect($normalized['criteria'])->firstWhere('key', 'refleksi');
        $this->assertNotNull($refleksi);
        $this->assertEquals('refleksi', $refleksi['key']);
    }

    /**
     * Uji integrasi HTTP Gemini API sukses menggunakan Http::fake().
     */
    public function test_gemini_service_successful_api_call_with_http_fake(): void
    {
        Config::set('laprak.gemini.api_key', 'test_gemini_key');
        Config::set('laprak.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta');
        Config::set('laprak.gemini.model', 'gemini-2.5-flash');

        $mockJsonResult = json_encode([
            'student_name' => 'Ahmad Dani',
            'nim' => '20210801088',
            'course' => 'Pemrograman Web Lanjut',
            'topic' => 'Integrasi AI Laravel',
            'page_count' => 10,
            'criteria' => [
                ['key' => 'kelengkapan', 'name' => 'Kelengkapan Komponen', 'score' => 5, 'findings' => 'Lengkap', 'evidence' => []],
                ['key' => 'kualitas', 'name' => 'Kualitas Penulisan', 'score' => 4, 'findings' => 'Bagus', 'evidence' => []],
                ['key' => 'refleksi', 'name' => 'Ulasan/Refleksi Praktikum', 'score' => 4, 'findings' => 'Tajam', 'evidence' => []],
                ['key' => 'kerapian', 'name' => 'Kerapian Penulisan', 'score' => 4, 'findings' => 'Rapi', 'evidence' => []],
            ],
            'recommendations' => [
                'high' => [],
                'medium' => ['Tingkatkan dokumentasi kode'],
                'low' => [],
            ],
            'conclusion' => 'Laporan berkualitas sangat baik.',
            'limitations' => ['Evaluasi berbasis teks dan screenshot.'],
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => "```json\n{$mockJsonResult}\n```"],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        // Buat file PDF sementara
        $tmpPdf = tempnam(sys_get_temp_dir(), 'test_pdf_');
        file_put_contents($tmpPdf, "%PDF-1.4 Mock dummy pdf content for testing");

        $service = new GeminiService();
        $result = $service->evaluatePdf($tmpPdf);

        @unlink($tmpPdf);

        $this->assertEquals('Ahmad Dani', $result['student_name']);
        $this->assertEquals('20210801088', $result['nim']);
        $this->assertCount(4, $result['criteria']);
        $this->assertEquals('Laporan berkualitas sangat baik.', $result['conclusion']);
    }

    /**
     * Uji penanganan error HTTP status 429 (Rate Limit) dari Gemini.
     */
    public function test_gemini_service_handles_rate_limit_error_gracefully(): void
    {
        Config::set('laprak.gemini.api_key', 'test_gemini_key');
        Config::set('laprak.gemini.max_retries', 0);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'error' => [
                    'code' => 429,
                    'message' => 'Resource has been exhausted (e.g. check quota).',
                ],
            ], 429),
        ]);

        $tmpPdf = tempnam(sys_get_temp_dir(), 'test_pdf_');
        file_put_contents($tmpPdf, "%PDF-1.4 Mock dummy pdf content");

        $service = new GeminiService();

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Batas kuota Gemini API tercapai (Rate Limit 429)');

        try {
            $service->evaluatePdf($tmpPdf);
        } finally {
            @unlink($tmpPdf);
        }
    }

    /**
     * Uji penanganan error HTTP status 503 (High Demand) dari Gemini.
     */
    public function test_gemini_service_handles_503_high_demand_error_gracefully(): void
    {
        Config::set('laprak.gemini.api_key', 'test_gemini_key');
        Config::set('laprak.gemini.max_retries', 1);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'error' => [
                    'code' => 503,
                    'message' => 'This model is currently experiencing high demand. Spikes in demand are usually temporary. Please try again later.',
                ],
            ], 503),
        ]);

        $tmpPdf = tempnam(sys_get_temp_dir(), 'test_pdf_503_');
        file_put_contents($tmpPdf, "%PDF-1.4 Mock dummy pdf content");

        $service = new GeminiService();

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Server Google Gemini sedang mengalami beban trafik tinggi (Error 503: High Demand)');

        try {
            $service->evaluatePdf($tmpPdf);
        } finally {
            @unlink($tmpPdf);
        }
    }

    /**
     * Uji prompt evaluasi menandai Alat dan Bahan serta Langkah Kerja sebagai opsional pada kriteria Kelengkapan.
     */
    public function test_evaluation_prompt_treats_alat_bahan_and_langkah_kerja_as_optional(): void
    {
        Config::set('laprak.gemini.api_key', 'test_gemini_key');
        Config::set('laprak.gemini.max_retries', 1);

        $capturedPrompt = '';

        Http::fake(function ($request) use (&$capturedPrompt) {
            $data = $request->data();
            $capturedPrompt = $data['contents'][0]['parts'][1]['text'] ?? '';

            return Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'student_name' => 'Test',
                                        'criteria' => [
                                            ['key' => 'kelengkapan', 'name' => 'Kelengkapan Komponen', 'score' => 5, 'findings' => 'Lengkap', 'evidence' => []],
                                        ],
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200);
        });

        $tmpPdf = tempnam(sys_get_temp_dir(), 'test_pdf_prompt_');
        file_put_contents($tmpPdf, "%PDF-1.4 Mock dummy pdf content");

        try {
            (new GeminiService())->evaluatePdf($tmpPdf);
        } finally {
            @unlink($tmpPdf);
        }

        $this->assertStringContainsString('Alat dan Bahan (OPSIONAL', $capturedPrompt);
        $this->assertStringContainsString('Langkah Kerja (OPSIONAL', $capturedPrompt);
        $this->assertStringContainsString('tetap berhak mendapat skor 5', $capturedPrompt);
    }
}
