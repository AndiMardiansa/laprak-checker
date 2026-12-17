<x-dynamic-component :component="'layouts.app'" title="Dashboard Statistik" subtitle="Ikhtisar performa dan hasil evaluasi laporan praktikum">
    <div class="space-y-8">
        <!-- Welcome Hero Banner -->
        <div class="relative overflow-hidden neu-card p-6 sm:p-8" style="background: linear-gradient(120deg, var(--neu-brand-soft) 0%, var(--neu-card) 55%);">
            <div class="neu-blob w-56 h-56 -right-10 -top-16" aria-hidden="true"></div>
            <div class="neu-blob w-40 h-40 right-40 -bottom-14" aria-hidden="true"></div>

            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="max-w-xl">
                    <div class="neu-inset-pill inline-flex items-center gap-2 px-3 py-1.5 text-xs font-semibold t-muted mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        AI Evaluation Engine Active
                    </div>
                    <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight t-ink">
                        Selamat Datang, {{ auth()->user()->name }}!
                    </h2>
                    <p class="mt-2 text-xs sm:text-sm t-muted leading-relaxed">
                        Sistem LAPRAK Checker siap memeriksa kelengkapan struktur, kualitas narasi langkah kerja, ulasan refleksi, dan kerapian format dokumen praktikum mahasiswa secara objektif.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ Route::has('reports.create') ? route('reports.create') : '#' }}"
                        class="neu-btn-primary px-4 py-2.5 text-xs sm:text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Periksa Laporan Baru</span>
                    </a>
                    <a href="{{ Route::has('history.index') ? route('history.index') : (Route::has('reports.index') ? route('reports.index') : '#') }}"
                        class="neu-btn px-4 py-2.5 text-xs sm:text-sm">
                        <svg class="w-4 h-4 t-brand" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Lihat Riwayat</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Metric KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 {{ $isAdmin ? 'xl:grid-cols-5' : 'xl:grid-cols-4' }} gap-4 sm:gap-5">
            <!-- Card 1: Total Laporan -->
            <div class="neu-card p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold t-muted">Total dokumen</span>
                    <div class="neu-icon-tile w-10 h-10 bg-brand-soft t-brand">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold t-ink">{{ number_format($metrics['total']) }}</span>
                    <span class="text-xs t-muted font-medium">berkas PDF</span>
                </div>
                <div class="mt-2 text-[11px] t-faint">Total laporan yang diunggah</div>
            </div>

            <!-- Card 2: Laporan Selesai -->
            <div class="neu-card p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold t-muted">Selesai dianalisis</span>
                    <div class="neu-icon-tile w-10 h-10 bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ number_format($metrics['completed']) }}</span>
                    <span class="text-xs text-emerald-700 dark:text-emerald-300 font-medium">selesai</span>
                </div>
                <div class="mt-2 text-[11px] t-faint">Siap dilihat &amp; diekspor</div>
            </div>

            <!-- Card 3: Laporan Gagal / Antrean -->
            <div class="neu-card p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold t-muted">Gagal / masalah</span>
                    <div class="neu-icon-tile w-10 h-10 bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-rose-600 dark:text-rose-400">{{ number_format($metrics['failed']) }}</span>
                    <span class="text-xs t-muted font-medium">laporan</span>
                </div>
                <div class="mt-2 text-[11px] t-faint">File korup / format salah</div>
            </div>

            <!-- Card 4: Nilai Rata-rata -->
            <div class="neu-card p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold t-muted">Nilai rata-rata</span>
                    <div class="neu-icon-tile w-10 h-10 bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold t-ink">{{ $metrics['average_score'] }}</span>
                    <span class="text-xs t-muted font-medium">/ 100</span>
                </div>
                <div class="mt-2 text-[11px] t-faint">Akumulasi seluruh praktikan</div>
            </div>

            <!-- Card 5: Khusus Admin - Total Pengguna -->
            @if ($isAdmin)
                <div class="neu-card p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold t-muted">Pengguna terdaftar</span>
                        <div class="neu-icon-tile w-10 h-10 bg-brand-soft t-brand">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold t-brand">{{ number_format($metrics['total_users']) }}</span>
                        <span class="text-xs t-brand font-medium">akun</span>
                    </div>
                    <div class="mt-2 text-[11px] t-faint">Admin, Dosen, &amp; Asisten</div>
                </div>
            @endif
        </div>

        <!-- Charts Grid (Chart.js) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Line & Bar Chart: Tren Rata-rata Nilai 6 Bulan -->
            <div class="lg:col-span-2 min-w-0 neu-card p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-base font-bold t-ink">Tren Nilai &amp; Aktivitas Evaluasi</h3>
                        <p class="text-xs t-muted">Perkembangan rata-rata skor praktikum 6 bulan terakhir</p>
                    </div>
                    <div class="flex items-center gap-2 text-xs t-muted">
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full" style="background: var(--neu-brand);"></span> Skor Rata-rata</span>
                    </div>
                </div>
                <div class="h-64 relative">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

            <!-- Doughnut Chart: Distribusi Kategori Nilai Rubrik -->
            <div class="min-w-0 neu-card p-5 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold t-ink">Distribusi Mutu Nilai</h3>
                        <p class="text-xs t-muted">Berdasarkan 5 kategori rubrik resmi</p>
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
            <div class="lg:col-span-2 min-w-0 neu-card overflow-hidden">
                <div class="p-5 sm:p-6 flex flex-wrap items-center justify-between gap-3" style="border-bottom: 1px solid var(--neu-border);">
                    <div>
                        <h3 class="text-base font-bold t-ink">Pemeriksaan Terbaru</h3>
                        <p class="text-xs t-muted">Dokumen praktikum yang baru saja selesai diproses</p>
                    </div>
                    <a href="{{ Route::has('history.index') ? route('history.index') : (Route::has('reports.index') ? route('reports.index') : '#') }}"
                        class="text-xs font-semibold t-brand hover:underline transition shrink-0">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <!-- Mobile Card List -->
                <div class="md:hidden divide-y neu-divide text-xs">
                    @forelse ($recentReports as $report)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="font-bold t-ink truncate">{{ $report->student_name ?? 'Mahasiswa' }}</div>
                                    <div class="text-[11px] t-faint font-mono truncate">{{ $report->nim ?? '-' }} &bull; {{ $report->original_name }}</div>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold border shrink-0 {{ $report->status_badge['bg'] }} {{ $report->status_badge['text'] }} {{ $report->status_badge['border'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $report->status_badge['dot'] }}"></span>
                                    {{ $report->status_label }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-3 pt-1">
                                <div class="min-w-0">
                                    <span class="font-medium t-ink block truncate">{{ $report->course ?? 'Umum' }}</span>
                                    @if ($report->evaluation)
                                        <div class="flex items-center gap-1.5 mt-1">
                                            <span class="font-extrabold text-sm t-ink">{{ $report->evaluation->final_score }}</span>
                                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $report->evaluation->category_badge['bg'] }} {{ $report->evaluation->category_badge['text'] }}">
                                                {{ $report->evaluation->category }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                @if ($report->evaluation)
                                    <a href="{{ Route::has('reports.show') ? route('reports.show', $report) : '#' }}"
                                        class="neu-btn px-3 py-1.5 text-[11px] shrink-0">
                                        <span>Detail</span>
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center t-faint text-xs">
                            Belum ada data pemeriksaan laporan praktikum.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop & Tablet Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="neu-table-head font-semibold" style="border-bottom: 1px solid var(--neu-border);">
                                <th class="py-3 px-4">Praktikan &amp; Dokumen</th>
                                <th class="py-3 px-4">Mata Kuliah</th>
                                <th class="py-3 px-4 text-center">Nilai Akhir</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y neu-divide t-muted">
                            @forelse ($recentReports as $report)
                                <tr class="transition hover:bg-white/40 dark:hover:bg-white/5">
                                    <td class="py-3 px-4">
                                        <div class="font-bold t-ink">{{ $report->student_name ?? 'Mahasiswa' }}</div>
                                        <div class="text-[11px] t-faint font-mono">{{ $report->nim ?? '-' }} &bull; {{ Str::limit($report->original_name, 22) }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-medium t-ink">{{ $report->course ?? 'Umum' }}</div>
                                        <div class="text-[11px] t-faint">{{ Str::limit($report->topic ?? '-', 24) }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if ($report->evaluation)
                                            <div class="font-extrabold text-sm t-ink">{{ $report->evaluation->final_score }}</div>
                                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $report->evaluation->category_badge['bg'] }} {{ $report->evaluation->category_badge['text'] }}">
                                                {{ $report->evaluation->category }}
                                            </span>
                                        @else
                                            <span class="t-faint">-</span>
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
                                                class="neu-btn px-2.5 py-1.5 text-[11px]">
                                                <span>Detail</span>
                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </a>
                                        @else
                                            <span class="t-faint">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center t-faint text-xs">
                                        Belum ada data pemeriksaan laporan praktikum.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Activity Logs Widget (1 Col) -->
            <div class="neu-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold t-ink">Aktivitas Terbaru</h3>
                        <p class="text-xs t-muted">Log operasional sistem evaluasi</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse ($recentActivities as $activity)
                        <div class="flex items-start gap-3 text-xs">
                            <div class="neu-icon-tile w-7 h-7 rounded-lg bg-brand-soft t-brand shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="t-ink font-semibold truncate">{{ $activity->activity }}</p>
                                <p class="t-muted text-[11px] leading-tight mt-0.5 line-clamp-2">{{ $activity->description }}</p>
                                <span class="text-[10px] t-faint mt-1 block">{{ $activity->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs t-faint text-center py-6">Belum ada riwayat aktivitas.</p>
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
                                borderColor: '#2563eb',
                                backgroundColor: 'rgba(37, 99, 235, 0.08)',
                                fill: true,
                                tension: 0.35,
                                borderWidth: 2.5,
                                pointBackgroundColor: '#2563eb',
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
                                grid: { color: '#dbe4f3' },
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
