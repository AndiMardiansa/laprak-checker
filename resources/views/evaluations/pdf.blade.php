<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lembar Penilaian Laporan Praktikum — {{ $report->student_name }}</title>
    <style>
        @page {
            margin: 28px 36px;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            font-size: 11px;
            line-height: 1.45;
        }
        /* Kop Surat Resmi */
        .header-table {
            width: 100%;
            border-bottom: 2.5px solid #1e1b4b;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header-title {
            font-size: 15px;
            font-weight: bold;
            color: #1e1b4b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header-subtitle {
            font-size: 10px;
            color: #475569;
            margin-top: 2px;
        }
        .header-doc-id {
            text-align: right;
            font-size: 9px;
            color: #64748b;
        }

        /* Identity Box */
        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #312e81;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 10px;
            margin-bottom: 5px;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 2px;
        }
        .identity-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .identity-table td {
            padding: 3px 6px;
            vertical-align: top;
        }
        .identity-label {
            width: 22%;
            color: #64748b;
            font-weight: bold;
        }
        .identity-colon {
            width: 2%;
            color: #64748b;
        }
        .identity-value {
            width: 76%;
            color: #0f172a;
            font-weight: 500;
        }

        /* Score Summary Box */
        .score-summary-box {
            width: 100%;
            border: 1.5px solid #4338ca;
            background-color: #f5f3ff;
            border-radius: 6px;
            margin-bottom: 14px;
            padding: 8px 12px;
        }
        .score-box-table {
            width: 100%;
            border-collapse: collapse;
        }
        .score-large {
            font-size: 26px;
            font-weight: bold;
            color: #312e81;
            line-height: 1;
        }
        .category-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 10px;
            background-color: #312e81;
            color: #ffffff;
        }

        /* Criteria Table */
        .criteria-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .criteria-table th {
            background-color: #1e1b4b;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 6px 8px;
            text-align: left;
            border: 1px solid #1e1b4b;
        }
        .criteria-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: top;
            font-size: 10px;
        }
        .criteria-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .score-col {
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            color: #1e1b4b;
        }
        .evidence-pill {
            display: inline-block;
            background-color: #e0e7ff;
            color: #3730a3;
            font-size: 8.5px;
            font-weight: bold;
            padding: 1px 5px;
            border-radius: 4px;
            margin-right: 3px;
        }

        /* Recommendations & Conclusion */
        .box-container {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            border-radius: 5px;
            padding: 8px 10px;
            margin-bottom: 10px;
        }
        .rec-item {
            margin-bottom: 3px;
        }
        .badge-high { color: #b91c1c; font-weight: bold; }
        .badge-medium { color: #b45309; font-weight: bold; }
        .badge-low { color: #475569; font-weight: bold; }

        /* Signatures */
        .sig-table {
            width: 100%;
            margin-top: 18px;
            border-collapse: collapse;
        }
        .sig-table td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            font-size: 10px;
        }
        .sig-space {
            height: 50px;
        }
    </style>
</head>
<body>
    <!-- Kop Resmi Dokumen -->
    <table class="header-table">
        <tr>
            <td style="width: 70%;">
                <div class="header-title">LAPRAK Checker — AI Evaluation System</div>
                <div class="header-subtitle">Lembar Hasil Evaluasi dan Penilaian Resmi Laporan Praktikum Mahasiswa</div>
            </td>
            <td class="header-doc-id" style="width: 30%;">
                <div><strong>No. Laporan:</strong> #LPR-{{ str_pad($report->id, 5, '0', STR_PAD_LEFT) }}</div>
                <div><strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
            </td>
        </tr>
    </table>

    <!-- Identitas Laporan & Mahasiswa -->
    <div class="section-title">I. Identitas Laporan Praktikum</div>
    <table class="identity-table">
        <tr>
            <td class="identity-label">Nama Mahasiswa</td>
            <td class="identity-colon">:</td>
            <td class="identity-value">{{ $report->student_name ?? 'Tidak Tertera' }}</td>
        </tr>
        <tr>
            <td class="identity-label">Nomor Induk Mahasiswa (NIM)</td>
            <td class="identity-colon">:</td>
            <td class="identity-value">{{ $report->nim ?? '-' }}</td>
        </tr>
        <tr>
            <td class="identity-label">Mata Kuliah</td>
            <td class="identity-colon">:</td>
            <td class="identity-value">{{ $report->course ?? 'Praktikum Komputer' }}</td>
        </tr>
        <tr>
            <td class="identity-label">Materi / Topik Praktikum</td>
            <td class="identity-colon">:</td>
            <td class="identity-value">{{ $report->topic ?? '-' }}</td>
        </tr>
        <tr>
            <td class="identity-label">Nama Berkas PDF & Halaman</td>
            <td class="identity-colon">:</td>
            <td class="identity-value">{{ $report->original_name }} ({{ $report->page_count }} Halaman)</td>
        </tr>
        <tr>
            <td class="identity-label">Dosen / Asisten Pengunggah</td>
            <td class="identity-colon">:</td>
            <td class="identity-value">{{ $report->user->name }} ({{ $report->user->email }})</td>
        </tr>
    </table>

    <!-- Ringkasan Nilai Akhir -->
    <div class="section-title">II. Ringkasan Hasil Penilaian</div>
    <div class="score-summary-box">
        <table class="score-box-table">
            <tr>
                <td style="width: 35%; text-align: center; border-right: 1.5px solid #c7d2fe;">
                    <div style="font-size: 9px; color: #4338ca; font-weight: bold; text-transform: uppercase;">Nilai Akhir (0 - 100)</div>
                    <div class="score-large">{{ $evaluation->final_score }}</div>
                    <div style="font-size: 8.5px; color: #6b7280;">Skor Maksimal 100</div>
                </td>
                <td style="width: 35%; text-align: center; border-right: 1.5px solid #c7d2fe;">
                    <div style="font-size: 9px; color: #4338ca; font-weight: bold; text-transform: uppercase;">Total Skor Rubrik</div>
                    <div style="font-size: 20px; font-weight: bold; color: #1e1b4b; margin-top: 4px;">
                        {{ $evaluation->total_score }} <span style="font-size: 12px; color: #64748b;">/ 20</span>
                    </div>
                    <div style="font-size: 8.5px; color: #6b7280;">Akumulasi 4 Kriteria</div>
                </td>
                <td style="width: 30%; text-align: center;">
                    <div style="font-size: 9px; color: #4338ca; font-weight: bold; text-transform: uppercase; margin-bottom: 5px;">Predikat / Mutu</div>
                    <span class="category-badge">{{ $evaluation->category }}</span>
                    <div style="font-size: 8px; color: #6b7280; margin-top: 5px;">Terstandar Rubrik Resmi</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Rincian 4 Kriteria Rubrik -->
    <div class="section-title">III. Rincian Evaluasi 4 Kriteria Rubrik</div>
    <table class="criteria-table">
        <thead>
            <tr>
                <th style="width: 4%; text-align: center;">No</th>
                <th style="width: 25%;">Kriteria Penilaian</th>
                <th style="width: 8%; text-align: center;">Skor</th>
                <th style="width: 38%;">Temuan Pemeriksaan & Bukti Halaman</th>
                <th style="width: 25%;">Kekurangan / Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($evaluation->details as $idx => $detail)
                <tr>
                    <td style="text-align: center; font-weight: bold;">{{ $idx + 1 }}</td>
                    <td>
                        <strong style="color: #1e1b4b;">{{ $detail->criterion_name }}</strong>
                        <div style="font-size: 8.5px; color: #64748b; margin-top: 2px;">Key: [{{ $detail->criterion_key }}]</div>
                    </td>
                    <td class="score-col">
                        {{ $detail->score }}<span style="font-size: 8.5px; color: #94a3b8;">/5</span>
                    </td>
                    <td>
                        <div>{{ $detail->findings }}</div>
                        @if (!empty($detail->evidence) && count($detail->evidence) > 0)
                            <div style="margin-top: 4px;">
                                @foreach ($detail->evidence as $ev)
                                    <div style="margin-bottom: 2px;">
                                        <span class="evidence-pill">Hal. {{ $ev['page'] ?? '?' }}</span>
                                        <span style="font-size: 9px; color: #334155;">{{ $ev['detail'] ?? '-' }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </td>
                    <td style="color: #475569;">
                        {{ $detail->weaknesses ?? 'Tidak ada kekurangan khusus.' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Rekomendasi Perbaikan & Kesimpulan -->
    <div class="section-title">IV. Rekomendasi Perbaikan & Kesimpulan</div>
    <div class="box-container">
        <strong>Rekomendasi Tindak Lanjut:</strong>
        <div style="margin-top: 4px;">
            @if (!empty($evaluation->recommendations['high']) && count($evaluation->recommendations['high']) > 0)
                <div class="rec-item">
                    <span class="badge-high">[Prioritas Tinggi]:</span>
                    <span>{{ implode('; ', $evaluation->recommendations['high']) }}</span>
                </div>
            @endif
            @if (!empty($evaluation->recommendations['medium']) && count($evaluation->recommendations['medium']) > 0)
                <div class="rec-item">
                    <span class="badge-medium">[Prioritas Menengah]:</span>
                    <span>{{ implode('; ', $evaluation->recommendations['medium']) }}</span>
                </div>
            @endif
            @if (!empty($evaluation->recommendations['low']) && count($evaluation->recommendations['low']) > 0)
                <div class="rec-item">
                    <span class="badge-low">[Saran Tambahan]:</span>
                    <span>{{ implode('; ', $evaluation->recommendations['low']) }}</span>
                </div>
            @endif
        </div>

        <div style="margin-top: 8px; border-top: 1px dashed #cbd5e1; padding-top: 6px;">
            <strong>Kesimpulan Evaluator:</strong>
            <div style="margin-top: 2px; color: #334155;">{{ $evaluation->conclusion }}</div>
        </div>
    </div>

    <!-- Tanda Tangan & Verifikasi Resmi -->
    <table class="sig-table">
        <tr>
            <td>
                <div>Verifikasi Sistem AI</div>
                <div style="color: #64748b; font-size: 9px;">Google Gemini Model Engine</div>
                <div class="sig-space" style="line-height: 50px; color: #4338ca; font-weight: bold; font-family: monospace;">
                    [VERIFIED AUTOMATION]
                </div>
                <div><strong>LAPRAK Checker System</strong></div>
                <div style="font-size: 8.5px; color: #64748b;">SHA256 Token Terverifikasi</div>
            </td>
            <td>
                <div>Dosen / Asisten Praktikum</div>
                <div style="color: #64748b; font-size: 9px;">Tanggal: {{ now()->translatedFormat('d F Y') }}</div>
                <div class="sig-space"></div>
                <div><strong>( {{ $report->user->name }} )</strong></div>
                <div style="font-size: 8.5px; color: #64748b;">NIP / ID: {{ $report->user->email }}</div>
            </td>
        </tr>
    </table>
</body>
</html>
