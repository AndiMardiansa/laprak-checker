<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Smalot\PdfParser\Parser;

class PdfAnalysisService
{
    protected Parser $parser;

    public function __construct()
    {
        $this->parser = new Parser();
    }

    /**
     * Membaca dan mengekstraksi struktur teks dokumen PDF.
     *
     * @param  string  $absolutePath  Path absolut ke berkas PDF pada storage
     * @return array Metadata dokumen, teks per halaman, dan deteksi scan
     *
     * @throws Exception Jika PDF rusak atau tidak dapat dibaca
     */
    public function parsePdf(string $absolutePath): array
    {
        if (! file_exists($absolutePath)) {
            throw new Exception("File PDF tidak ditemukan pada path: {$absolutePath}");
        }

        try {
            $pdf = $this->parser->parseFile($absolutePath);
            $pages = $pdf->getPages();
            $pageCount = count($pages);

            $pagesText = [];
            $fullText = '';
            $totalChars = 0;

            foreach ($pages as $index => $page) {
                $pageNum = $index + 1;
                $text = trim($page->getText());
                $pagesText[$pageNum] = $text;
                $fullText .= "\n--- HALAMAN {$pageNum} ---\n".$text;
                $totalChars += mb_strlen($text);
            }

            // Hitung rata-rata karakter per halaman
            $avgCharsPerPage = $pageCount > 0 ? ($totalChars / $pageCount) : 0;

            // Deteksi Dokumen Hasil Scan / Pemindaian:
            // Jika dokumen memiliki sangat sedikit teks (< 60 karakter per halaman atau total < 100),
            // berarti dokumen dominan berupa gambar scan atau screenshot yang memerlukan OCR visual.
            $isScanned = ($avgCharsPerPage < 60) || ($totalChars < 100);

            // Deteksi metadata awal dari halaman 1-3 (Cover / Identitas Mahasiswa)
            $extractedMetadata = $this->detectMetadataFromText($fullText);

            return [
                'success' => true,
                'page_count' => $pageCount,
                'is_scanned' => $isScanned,
                'total_characters' => $totalChars,
                'avg_chars_per_page' => round($avgCharsPerPage, 1),
                'pages_text' => $pagesText,
                'full_text' => trim($fullText),
                'detected_metadata' => $extractedMetadata,
            ];
        } catch (Exception $e) {
            Log::error('Gagal mengekstraksi dokumen PDF: '.$e->getMessage(), [
                'file' => $absolutePath,
            ]);

            // Jika parser gagal membaca teks (misalnya format stream terkompresi murni gambar),
            // tetap kembalikan status fallback dengan estimasi halaman agar AI Gemini dapat memproses visual
            return [
                'success' => false,
                'page_count' => 1,
                'is_scanned' => true,
                'total_characters' => 0,
                'avg_chars_per_page' => 0,
                'pages_text' => [],
                'full_text' => '',
                'detected_metadata' => [],
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Mengekstrak perkiraan identitas mahasiswa dari teks cover (NIM, Nama, Mata Kuliah).
     */
    protected function detectMetadataFromText(string $text): array
    {
        $metadata = [
            'student_name' => null,
            'nim' => null,
            'course' => null,
            'topic' => null,
        ];

        // 1. Ekstraksi NIM (pola angka 8-12 digit atau kata kunci NIM)
        if (preg_match('/(?:NIM|NPM|NRP|No\.?\s*Induk)\s*[:=]\s*([0-9\/\-]{7,20})/i', $text, $matches)) {
            $metadata['nim'] = trim($matches[1]);
        }

        // 2. Ekstraksi Nama Mahasiswa
        if (preg_match('/(?:Nama(?:\s+Lengkap|\s+Mahasiswa)?)\s*[:=]\s*([^\r\n]{3,50})/i', $text, $matches)) {
            $cleanedName = trim($matches[1]);
            if (mb_strlen($cleanedName) >= 3 && ! preg_match('/(?:NIM|NPM|Kelas|Dosen)/i', $cleanedName)) {
                $metadata['student_name'] = $cleanedName;
            }
        }

        // 3. Ekstraksi Mata Kuliah (harus ada tanda : atau =)
        if (preg_match('/(?:Mata\s*Kuliah|Praktikum)\s*[:=]\s*([^\r\n]{3,60})/i', $text, $matches)) {
            $cleanedCourse = trim($matches[1]);
            if (mb_strlen($cleanedCourse) >= 3) {
                $metadata['course'] = $cleanedCourse;
            }
        }

        // 4. Ekstraksi Topik / Modul (harus ada tanda : atau =)
        if (preg_match('/(?:Modul|Topik|Materi|Judul(?:\s+Praktikum)?)\s*[:=]\s*([^\r\n]{3,80})/i', $text, $matches)) {
            $cleanedTopic = trim($matches[1]);
            if (mb_strlen($cleanedTopic) >= 3) {
                $metadata['topic'] = $cleanedTopic;
            }
        }

        return $metadata;
    }
}
