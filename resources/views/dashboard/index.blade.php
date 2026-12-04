<x-dynamic-component :component="'layouts.app'" title="Dashboard Statistik" subtitle="Ikhtisar performa dan hasil evaluasi laporan praktikum">
    <div class="space-y-8">
        <!-- Welcome Hero Banner -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-900 via-indigo-800 to-slate-900 p-6 sm:p-8 text-white shadow-lg shadow-indigo-950/10">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="max-w-xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-200 border border-indigo-400/30 mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        AI Evaluation Engine Active
                    </div>
                    <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                        Selamat Datang, {{ auth()->user()->name }}!
                    </h2>
                    <p class="mt-2 text-xs sm:text-sm text-indigo-100/80 leading-relaxed">
                        Sistem LAPRAK Checker siap memeriksa kelengkapan struktur, kualitas narasi langkah kerja, ulasan refleksi, dan kerapian format dokumen praktikum mahasiswa secara objektif.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ Route::has('reports.create') ? route('reports.create') : '#' }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-white text-indigo-900 hover:bg-indigo-50 shadow-sm transition">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Periksa Laporan Baru</span>
                    </a>
                    <a href="{{ Route::has('history.index') ? route('history.index') : (Route::has('reports.index') ? route('reports.index') : '#') }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-indigo-800/60 hover:bg-indigo-700/60 text-white border border-indigo-700/50 transition">
                        <svg class="w-4 h-4 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Lihat Riwayat</span>
                    </a>
                </div>
            </div>

            <!-- Background Aesthetic Shapes -->
            <div class="absolute -right-12 -top-12 w-64 h-64 rounded-full bg-indigo-500/10 blur-2xl pointer-events-none"></div>
            <div class="absolute right-48 -bottom-12 w-48 h-48 rounded-full bg-indigo-400/10 blur-xl pointer-events-none"></div>
        </div>

        <!-- Metric KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 {{ $isAdmin ? 'xl:grid-cols-5' : 'xl:grid-cols-4' }} gap-4 sm:gap-5">
            <!-- Card 1: Total Laporan -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-indigo-200 transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Dokumen</span>
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-slate-900">{{ number_format($metrics['total']) }}</span>
                    <span class="text-xs text-slate-500 font-medium">berkas PDF</span>
                </div>
                <div class="mt-2 text-[11px] text-slate-400">Total laporan yang diunggah</div>
            </div>

            <!-- Card 2: Laporan Selesai -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-emerald-200 transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Selesai Dianalisis</span>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-emerald-600">{{ number_format($metrics['completed']) }}</span>
                    <span class="text-xs text-emerald-700 font-medium">selesai</span>
                </div>
                <div class="mt-2 text-[11px] text-slate-400">Siap dilihat & diekspor</div>
            </div>

            <!-- Card 3: Laporan Gagal / Antrean -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-rose-200 transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Gagal / Masalah</span>
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-rose-600">{{ number_format($metrics['failed']) }}</span>
                    <span class="text-xs text-slate-500 font-medium">laporan</span>
                </div>
                <div class="mt-2 text-[11px] text-slate-400">File korup / format salah</div>
            </div>

            <!-- Card 4: Nilai Rata-rata -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-indigo-200 transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Nilai Rata-rata</span>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-slate-900">{{ $metrics['average_score'] }}</span>
                    <span class="text-xs text-slate-500 font-medium">/ 100</span>
                </div>
                <div class="mt-2 text-[11px] text-slate-400">Akumulasi seluruh praktikan</div>
            </div>

            <!-- Card 5: Khusus Admin - Total Pengguna -->
            @if ($isAdmin)
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-indigo-200 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pengguna Terdaftar</span>
                        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-purple-600">{{ number_format($metrics['total_users']) }}</span>
                        <span class="text-xs text-purple-700 font-medium">akun</span>
                    </div>
                    <div class="mt-2 text-[11px] text-slate-400">Admin, Dosen, & Asisten</div>
                </div>
            @endif
        </div>

        <!-- Charts Grid (Chart.js) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Line & Bar Chart: Tren Rata-rata Nilai 6 Bulan -->
            <div class="lg:col-span-2 min-w-0 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Tren Nilai & Aktivitas Evaluasi</h3>
                        <p class="text-xs text-slate-500">Perkembangan rata-rata skor praktikum 6 bulan terakhir</p>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span> Skor Rata-rata</span>
                    </div>
                </div>
                <div class="h-64 relative">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

            <!-- Doughnut Chart: Distribusi Kategori Nilai Rubrik -->
            <div class="min-w-0 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Distribusi Mutu Nilai</h3>
                        <p class="text-xs text-slate-500">Berdasarkan 5 kategori rubrik resmi</p>
                    </div>
                </div>
                <div class="h-64 relative flex items-center justify-center">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Reports Table & Activity Logs Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Reports Table (2 Cols) -->
            <div class="lg:col-span-2 min-w-0 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Pemeriksaan Terbaru</h3>
                        <p class="text-xs text-slate-500">Dokumen praktikum yang baru saja selesai diproses</p>
                    </div>
                    <a href="{{ Route::has('history.index') ? route('history.index') : (Route::has('reports.index') ? route('reports.index') : '#') }}"
                        class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition shrink-0">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <!-- Mobile Card List -->
                <div class="md:hidden divide-y divide-slate-100 text-xs">
                    @forelse ($recentReports as $report)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900 truncate">{{ $report->student_name ?? 'Mahasiswa' }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono truncate">{{ $report->nim ?? '-' }} &bull; {{ $report->original_name }}</div>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold border shrink-0 {{ $report->status_badge['bg'] }} {{ $report->status_badge['text'] }} {{ $report->status_badge['border'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $report->status_badge['dot'] }}"></span>
                                    {{ $report->status_label }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-3 pt-1">
                                <div class="min-w-0">
                                    <span class="font-medium text-slate-700 block truncate">{{ $report->course ?? 'Umum' }}</span>
                                    @if ($report->evaluation)
                                        <div class="flex items-center gap-1.5 mt-1">
                                            <span class="font-extrabold text-sm text-slate-900">{{ $report->evaluation->final_score }}</span>
                                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $report->evaluation->category_badge['bg'] }} {{ $report->evaluation->category_badge['text'] }}">
                                                {{ $report->evaluation->category }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                @if ($report->evaluation)
                                    <a href="{{ Route::has('reports.show') ? route('reports.show', $report) : '#' }}"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 text-[11px] font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition shrink-0">
                                        <span>Detail</span>
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400 text-xs">
                            Belum ada data pemeriksaan laporan praktikum.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop & Tablet Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50/80 text-slate-500 font-semibold border-b border-slate-100">
                                <th class="py-3 px-4">Praktikan & Dokumen</th>
                                <th class="py-3 px-4">Mata Kuliah</th>
                                <th class="py-3 px-4 text-center">Nilai Akhir</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse ($recentReports as $report)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-900">{{ $report->student_name ?? 'Mahasiswa' }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">{{ $report->nim ?? '-' }} &bull; {{ Str::limit($report->original_name, 22) }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-medium text-slate-800">{{ $report->course ?? 'Umum' }}</div>
                                        <div class="text-[11px] text-slate-400">{{ Str::limit($report->topic ?? '-', 24) }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if ($report->evaluation)
                                            <div class="font-extrabold text-sm text-slate-900">{{ $report->evaluation->final_score }}</div>
                                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $report->evaluation->category_badge['bg'] }} {{ $report->evaluation->category_badge['text'] }}">
                                                {{ $report->evaluation->category }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold border {{ $report->status_badge['bg'] }} {{ $report->status_badge['text'] }} {{ $report->status_badge['border'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $report->status_badge['dot'] }}"></span>
                                            {{ $report->status_label }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        @if ($report->evaluation)
                                            <a href="{{ Route::has('reports.show') ? route('reports.show', $report) : '#' }}"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 text-[11px] font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition">
                                                <span>Detail</span>
                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </a>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400 text-xs">
                                        Belum ada data pemeriksaan laporan praktikum.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Activity Logs Widget (1 Col) -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Aktivitas Terbaru</h3>
                        <p class="text-xs text-slate-500">Log operasional sistem evaluasi</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse ($recentActivities as $activity)
                        <div class="flex items-start gap-3 text-xs">
                            <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-slate-800 font-semibold truncate">{{ $activity->activity }}</p>
                                <p class="text-slate-500 text-[11px] leading-tight mt-0.5 line-clamp-2">{{ $activity->description }}</p>
                                <span class="text-[10px] text-slate-400 mt-1 block">{{ $activity->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-6">Belum ada riwayat aktivitas.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Script Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Line & Bar Chart: Tren Nilai Bulanan
            const trendCtx = document.getElementById('trendChart');
            if (trendCtx && window.Chart) {
                new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: @json($charts['monthly']['labels']),
                        datasets: [
                            {
                                label: 'Rata-rata Skor (0-100)',
                                data: @json($charts['monthly']['scores']),
                                borderColor: '#4f46e5',
                                backgroundColor: 'rgba(79, 70, 229, 0.08)',
                                fill: true,
                                tension: 0.35,
                                borderWidth: 2.5,
                                pointBackgroundColor: '#4f46e5',
                                pointRadius: 4,
                                pointHoverRadius: 6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                padding: 10,
                                cornerRadius: 8,
                            }
                        },
                        scales: {
                            y: {
                                min: 0,
                                max: 100,
                                grid: { color: '#f1f5f9' },
                                ticks: { font: { size: 10 } }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 10 } }
                            }
                        }
                    }
                });
            }

            // 2. Doughnut Chart: Distribusi Kategori
            const catCtx = document.getElementById('categoryChart');
            if (catCtx && window.Chart) {
                new Chart(catCtx, {
                    type: 'doughnut',
                    data: {
                        labels: Object.keys(@json($charts['categories'])),
                        datasets: [{
                            data: Object.values(@json($charts['categories'])),
                            backgroundColor: [
                                '#10b981', // Sangat Baik (emerald)
                                '#3b82f6', // Baik (blue)
                                '#f59e0b', // Cukup (amber)
                                '#f97316', // Kurang (orange)
                                '#f43f5e'  // Sangat Kurang (rose)
                            ],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 10,
                                    font: { size: 10 },
                                    padding: 12
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-dynamic-component>
