<x-dynamic-component :component="'layouts.app'" title="Hasil Evaluasi Laporan" subtitle="Laporan penilaian komprehensif berbasis rubrik 4 kriteria Google Gemini AI">
    <div class="space-y-8">
        <!-- Top Action & Navigation Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3 min-w-0">
                <a href="{{ route('dashboard') }}" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition shrink-0" title="Kembali ke Dashboard">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 min-w-0">
                        <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight break-all sm:break-words">{{ $report->original_name }}</h2>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold border shrink-0 {{ $report->status_badge['bg'] }} {{ $report->status_badge['text'] }} {{ $report->status_badge['border'] }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $report->status_badge['dot'] }}"></span>
                            {{ $report->status_label }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5 break-words">
                        Diperiksa pada {{ $report->created_at->translatedFormat('d F Y, H:i') }} WIB &bull; Diunggah oleh <span class="font-semibold text-slate-700">{{ $report->user->name }}</span>
                    </p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto shrink-0">
                <!-- Unduh PDF Asli -->
                <a href="{{ route('reports.download', $report) }}"
                    class="flex-1 sm:flex-initial justify-center inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-xl text-xs font-semibold bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 shadow-xs transition whitespace-nowrap">
                    <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Unduh PDF Asli</span>
                </a>

                <!-- Ekspor Hasil Penilaian PDF -->
                <a href="{{ Route::has('evaluations.export') ? route('evaluations.export', $report) : '#' }}"
                    class="flex-1 sm:flex-initial justify-center inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-xl text-xs font-semibold bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 transition whitespace-nowrap">
                    <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Ekspor Hasil Penilaian (PDF)</span>
                </a>

                <!-- Re-Analyze / Evaluasi Ulang -->
                <form action="{{ route('evaluations.analyze', $report) }}" method="POST" class="flex-1 sm:flex-initial" onsubmit="return confirm('Apakah Anda yakin ingin melakukan evaluasi ulang laporan ini dengan Gemini AI?')">
                    @csrf
                    <button type="submit"
                        class="w-full justify-center inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm shadow-indigo-600/20 transition whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>{{ $report->evaluation ? 'Evaluasi Ulang AI' : 'Mulai Evaluasi AI' }}</span>
                    </button>
                </form>

                <!-- Tombol Hapus (Khusus Admin) -->
                @if(auth()->user()->isAdmin())
                    <form action="{{ route('reports.destroy', $report) }}" method="POST" class="inline" onsubmit="return confirm('Hapus laporan ini beserta seluruh data penilaian secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition" title="Hapus Laporan">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if (! $report->evaluation)
            <!-- Un-evaluated State Banner -->
            <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 text-center shadow-xs">
                <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Laporan Menunggu Evaluasi AI</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto mt-1 mb-6">
                    Berkas PDF telah tersimpan di sistem. Klik tombol di bawah ini untuk memulai pembacaan dan penilaian otomatis oleh Google Gemini AI.
                </p>
                <form action="{{ route('evaluations.analyze', $report) }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-md shadow-indigo-600/20 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span>Mulai Analisis Dokumen Sekarang</span>
                    </button>
                </form>
            </div>
        @else
            <!-- Main Evaluation Results -->
            <!-- 1. Identity & Score Summary Card -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Metadata Mahasiswa & Dokumen (2 Cols) -->
                <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs">
                    <div class="flex items-center justify-between mb-4 pb-4 border-b border-slate-100">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Identitas Laporan Praktikum</span>
                        <span class="inline-flex items-center gap-1 text-xs text-slate-500 font-semibold">
                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            {{ $report->page_count }} Halaman PDF
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-6 text-xs">
                        <div>
                            <span class="text-slate-400 font-medium block">Nama Mahasiswa</span>
                            <span class="text-sm font-bold text-slate-900 block mt-0.5">{{ $report->student_name ?? 'Tidak Terdeteksi' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 font-medium block">Nomor Induk Mahasiswa (NIM)</span>
                            <span class="text-sm font-mono font-bold text-slate-800 block mt-0.5">{{ $report->nim ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 font-medium block">Mata Kuliah</span>
                            <span class="text-sm font-semibold text-slate-900 block mt-0.5">{{ $report->course ?? 'Praktikum' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 font-medium block">Topik / Modul Praktikum</span>
                            <span class="text-sm font-semibold text-slate-900 block mt-0.5">{{ $report->topic ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Final Score Card (1 Col) -->
                <div class="bg-gradient-to-tr from-slate-900 to-indigo-950 text-white rounded-3xl p-6 sm:p-8 flex flex-col justify-between shadow-lg shadow-indigo-950/15">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-indigo-300">Nilai Akhir Evaluasi</span>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $evaluation->category_badge['bg'] }} {{ $evaluation->category_badge['text'] }}">
                            {{ $evaluation->category }}
                        </span>
                    </div>

                    <div class="my-6 text-center">
                        <div class="text-5xl sm:text-6xl font-extrabold tracking-tight text-white">
                            {{ $evaluation->final_score }}
                        </div>
                        <p class="text-xs text-indigo-200 mt-2 font-medium">
                            Skala 0 – 100 &bull; Akumulasi Total Skor: <span class="font-bold text-white">{{ $evaluation->total_score }} / 20</span>
                        </p>
                    </div>

                    <div class="pt-4 border-t border-indigo-900/60 text-center text-[11px] text-indigo-300">
                        Formula: (Total Skor 4 Kriteria / 20) &times; 100
                    </div>
                </div>
            </div>

            <!-- 2. Breakdown of the 4 Evaluation Criteria -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Rincian Penilaian 4 Kriteria Rubrik</h3>
                        <p class="text-xs text-slate-500">Hasil telaah objektif per kriteria dengan rujukan nomor halaman bukti</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach ($evaluation->details as $detail)
                        <div class="min-w-0 bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-xs flex flex-col justify-between">
                            <div>
                                <!-- Criterion Header -->
                                <div class="flex items-start justify-between gap-3 mb-3">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-extrabold px-2 py-0.5 rounded-lg bg-indigo-50 text-indigo-700 uppercase tracking-wider">
                                                {{ $detail->criterion_key }}
                                            </span>
                                            <h4 class="text-sm font-bold text-slate-900">{{ $detail->criterion_name }}</h4>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="text-lg font-extrabold text-slate-900">{{ $detail->score }}</span>
                                        <span class="text-xs text-slate-400 font-medium">/ 5</span>
                                    </div>
                                </div>

                                <!-- Progress Bar Indicator -->
                                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden mb-4">
                                    <div class="h-full rounded-full {{ $detail->progress_bar_color }}" style="width: {{ $detail->percentage }}%"></div>
                                </div>

                                <!-- Findings / Temuan -->
                                <div class="mb-4">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Temuan Pemeriksaan:</span>
                                    <p class="text-xs text-slate-700 leading-relaxed">{{ $detail->findings }}</p>
                                </div>

                                <!-- Evidence with Page Numbers -->
                                @if (!empty($detail->evidence) && count($detail->evidence) > 0)
                                    <div class="mb-4">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-500 block mb-1.5">Bukti Halaman Dokumen:</span>
                                        <ul class="space-y-1.5">
                                            @foreach ($detail->evidence as $ev)
                                                <li class="flex items-start gap-2 text-xs text-slate-600 bg-indigo-50/50 p-2 rounded-xl border border-indigo-100/60">
                                                    <span class="inline-block px-1.5 py-0.5 rounded-md bg-indigo-600 text-white font-mono text-[10px] font-bold shrink-0">
                                                        Hal. {{ $ev['page'] ?? '?' }}
                                                    </span>
                                                    <span class="text-[11px] leading-snug min-w-0 break-words">{{ $ev['detail'] ?? '-' }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Weaknesses -->
                                @if ($detail->weaknesses)
                                    <div class="pt-3 border-t border-slate-100">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-rose-500 block mb-1">Catatan Kekurangan:</span>
                                        <p class="text-xs text-slate-600 leading-relaxed">{{ $detail->weaknesses }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 3. Recommendations & Conclusion Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Rekomendasi Perbaikan Berdasarkan Prioritas (2 Cols) -->
                <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs">
                    <h3 class="text-base font-bold text-slate-900 mb-1">Rekomendasi Perbaikan Laporan</h3>
                    <p class="text-xs text-slate-500 mb-5">Panduan perbaikan terarah untuk mahasiswa pada laporan berikutnya</p>

                    <div class="space-y-4">
                        <!-- Prioritas Tinggi -->
                        @if (!empty($evaluation->recommendations['high']) && count($evaluation->recommendations['high']) > 0)
                            <div class="p-4 rounded-2xl bg-rose-50/60 border border-rose-200">
                                <span class="text-xs font-bold text-rose-800 uppercase tracking-wider flex items-center gap-1.5 mb-2">
                                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                    Prioritas Tinggi (High Priority)
                                </span>
                                <ul class="list-disc list-inside text-xs text-rose-900 space-y-1">
                                    @foreach ($evaluation->recommendations['high'] as $rec)
                                        <li>{{ $rec }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Prioritas Menengah -->
                        @if (!empty($evaluation->recommendations['medium']) && count($evaluation->recommendations['medium']) > 0)
                            <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200">
                                <span class="text-xs font-bold text-amber-800 uppercase tracking-wider flex items-center gap-1.5 mb-2">
                                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                    Prioritas Menengah (Medium Priority)
                                </span>
                                <ul class="list-disc list-inside text-xs text-amber-900 space-y-1">
                                    @foreach ($evaluation->recommendations['medium'] as $rec)
                                        <li>{{ $rec }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Minor / Low -->
                        @if (!empty($evaluation->recommendations['low']) && count($evaluation->recommendations['low']) > 0)
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5 mb-2">
                                    <svg class="w-4 h-4 text-slate-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                    </svg>
                                    Catatan Tambahan (Low Priority)
                                </span>
                                <ul class="list-disc list-inside text-xs text-slate-700 space-y-1">
                                    @foreach ($evaluation->recommendations['low'] as $rec)
                                        <li>{{ $rec }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Kesimpulan & Keterbatasan (1 Col) -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs flex flex-col justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 mb-2">Kesimpulan Evaluasi</h3>
                        <p class="text-xs text-slate-700 leading-relaxed bg-slate-50 p-4 rounded-2xl border border-slate-200/80">
                            {{ $evaluation->conclusion }}
                        </p>

                        @if (!empty($evaluation->limitations) && count($evaluation->limitations) > 0)
                            <div class="mt-5">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-2">
                                    Keterbatasan Pemeriksaan AI:
                                </span>
                                <ul class="space-y-1.5 text-xs text-slate-500">
                                    @foreach ($evaluation->limitations as $lim)
                                        <li class="flex items-start gap-1.5">
                                            <span class="text-indigo-500">&bull;</span>
                                            <span>{{ $lim }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                        <span>Model: {{ config('laprak.gemini.model') }}</span>
                        <span>Evaluasi Terverifikasi</span>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-dynamic-component>
