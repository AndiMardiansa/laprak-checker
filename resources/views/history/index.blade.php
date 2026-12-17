<x-dynamic-component :component="'layouts.app'" title="Riwayat Pemeriksaan" subtitle="Daftar seluruh laporan praktikum mahasiswa yang telah diunggah dan dievaluasi">
    <div class="space-y-6">
        <!-- Status Tab Summary Pills -->
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('history.index') }}"
                class="neu-pill {{ empty($filters['status']) ? 'neu-pill-active' : '' }}">
                <span>Semua Dokumen</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ empty($filters['status']) ? 'bg-white/25 text-white' : 'bg-black/5 dark:bg-white/10' }}">{{ $counts['all'] }}</span>
            </a>

            <a href="{{ route('history.index', array_merge(request()->query(), ['status' => 'completed'])) }}"
                class="{{ ($filters['status'] ?? '') === 'completed' ? 'neu-inset-pill px-3.5 py-1.5 text-xs font-bold text-emerald-600 dark:text-emerald-400 inline-flex items-center gap-2' : 'neu-pill' }}">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span>Selesai</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] bg-black/5 dark:bg-white/10">{{ $counts['completed'] }}</span>
            </a>

            <a href="{{ route('history.index', array_merge(request()->query(), ['status' => 'processing'])) }}"
                class="{{ in_array($filters['status'] ?? '', ['processing', 'pending'], true) ? 'neu-inset-pill px-3.5 py-1.5 text-xs font-bold t-brand inline-flex items-center gap-2' : 'neu-pill' }}">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                <span>Diproses / Antrean</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] bg-black/5 dark:bg-white/10">{{ $counts['processing'] }}</span>
            </a>

            <a href="{{ route('history.index', array_merge(request()->query(), ['status' => 'failed'])) }}"
                class="{{ ($filters['status'] ?? '') === 'failed' ? 'neu-inset-pill px-3.5 py-1.5 text-xs font-bold text-rose-600 dark:text-rose-400 inline-flex items-center gap-2' : 'neu-pill' }}">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                <span>Gagal</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] bg-black/5 dark:bg-white/10">{{ $counts['failed'] }}</span>
            </a>
        </div>

        <!-- Filter & Search Card -->
        <div class="neu-card p-5" x-data="{ expanded: {{ (!empty($filters['date_from']) || !empty($filters['date_to']) || !empty($filters['category'])) ? 'true' : 'false' }} }">
            <form action="{{ route('history.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <!-- Search Input -->
                    <div class="sm:col-span-6 lg:col-span-5 relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none t-faint">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                            placeholder="Cari mahasiswa, NIM, mata kuliah, topik, atau nama file..."
                            class="neu-input pl-10 pr-3.5 py-2.5 text-xs">
                    </div>

                    <!-- Status Filter -->
                    <div class="sm:col-span-3 lg:col-span-3">
                        <select name="status" class="neu-field px-3 py-2.5 text-xs">
                            <option value="">-- Semua Status --</option>
                            @foreach ($statuses as $statKey => $statLabel)
                                <option value="{{ $statKey }}" {{ ($filters['status'] ?? '') === $statKey ? 'selected' : '' }}>
                                    {{ $statLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Category Filter -->
                    <div class="sm:col-span-3 lg:col-span-2">
                        <select name="category" class="neu-field px-3 py-2.5 text-xs">
                            <option value="">-- Kategori Nilai --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" {{ ($filters['category'] ?? '') === $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="sm:col-span-12 lg:col-span-2 flex items-center gap-2">
                        <button type="submit"
                            class="neu-btn-primary w-full px-3 py-2.5 text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            <span>Filter</span>
                        </button>

                        <button type="button" @click="expanded = !expanded"
                            class="neu-icon-btn p-2.5"
                            title="Rentang Tanggal">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Date Range Accordion -->
                <div x-show="expanded" x-cloak class="pt-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs items-center" style="border-top: 1px solid var(--neu-border);">
                    <div>
                        <label class="block t-muted font-semibold mb-1">Dari Tanggal:</label>
                        <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}"
                            class="neu-field px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block t-muted font-semibold mb-1">Sampai Tanggal:</label>
                        <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}"
                            class="neu-field px-3 py-2 text-xs">
                    </div>
                    <div class="sm:col-span-2 flex items-end justify-end gap-2 pt-4">
                        <a href="{{ route('history.index') }}" class="neu-btn px-3 py-1.5 text-xs">
                            Reset Filter
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Reports Data Table -->
        <div class="neu-card overflow-hidden">
            <!-- Mobile Card List -->
            <div class="md:hidden divide-y neu-divide text-xs">
                @forelse ($reports as $report)
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-bold t-ink truncate">{{ $report->student_name ?? 'Mahasiswa' }}</div>
                                <div class="text-[11px] t-faint font-mono">{{ $report->nim ?? '-' }}</div>
                            </div>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold border shrink-0 {{ $report->status_badge['bg'] }} {{ $report->status_badge['text'] }} {{ $report->status_badge['border'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $report->status_badge['dot'] }}"></span>
                                {{ $report->status_label }}
                            </span>
                        </div>

                        <div class="text-[11px] t-brand flex items-start gap-1.5 min-w-0">
                            <svg class="w-3.5 h-3.5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <span class="break-all">{{ $report->original_name }}</span>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] t-muted">
                            <div class="min-w-0">
                                <span class="font-semibold t-ink">{{ $report->course ?? 'Umum' }}</span>
                                <span class="t-faint"> &bull; {{ Str::limit($report->topic ?? '-', 28) }}</span>
                                <div class="text-[10px] t-faint mt-0.5">{{ $report->created_at->translatedFormat('d M Y, H:i') }} WIB &bull; {{ $report->page_count }} Hal</div>
                            </div>
                            @if ($report->evaluation)
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <span class="font-extrabold text-sm t-ink">{{ $report->evaluation->final_score }}</span>
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $report->evaluation->category_badge['bg'] }} {{ $report->evaluation->category_badge['text'] }}">
                                        {{ $report->evaluation->category }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            <a href="{{ route('reports.show', $report) }}"
                                class="neu-btn-primary flex-1 px-3 py-2 text-xs">
                                <span>Lihat Hasil</span>
                            </a>

                            @if ($report->evaluation)
                                <a href="{{ route('evaluations.export', $report) }}"
                                    class="neu-btn px-3 py-2 text-xs">
                                    <span>Unduh PDF</span>
                                </a>
                            @endif

                            @if ($isAdmin)
                                <form action="{{ route('reports.destroy', $report) }}" method="POST" class="inline" onsubmit="return confirm('Hapus dokumen ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="neu-icon-btn p-2 text-rose-500 hover:text-rose-600" title="Hapus Laporan">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-12 px-4 text-center t-faint text-xs">
                        <p class="font-semibold t-ink">Tidak ada laporan yang sesuai dengan kriteria filter.</p>
                        <p class="text-[11px] t-faint mt-0.5">Silakan sesuaikan kata kunci atau ubah pilihan filter Anda.</p>
                    </div>
                @endforelse
            </div>

            <!-- Desktop & Tablet Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="neu-table-head font-semibold" style="border-bottom: 1px solid var(--neu-border);">
                            <th class="py-3.5 px-4">Praktikan &amp; Berkas PDF</th>
                            <th class="py-3.5 px-4">Mata Kuliah &amp; Modul</th>
                            <th class="py-3.5 px-4 text-center">Nilai Akhir</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            <th class="py-3.5 px-4">Waktu Pemeriksaan</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y neu-divide t-muted">
                        @forelse ($reports as $report)
                            <tr class="transition hover:bg-white/40 dark:hover:bg-white/5">
                                <td class="py-3.5 px-4">
                                    <div class="font-bold t-ink">{{ $report->student_name ?? 'Mahasiswa' }}</div>
                                    <div class="text-[11px] t-faint font-mono">{{ $report->nim ?? '-' }}</div>
                                    <div class="text-[11px] t-brand truncate max-w-xs flex items-center gap-1 mt-0.5">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <span class="truncate">{{ $report->original_name }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold t-ink">{{ $report->course ?? 'Umum' }}</div>
                                    <div class="text-[11px] t-muted">{{ Str::limit($report->topic ?? '-', 30) }}</div>
                                    <span class="text-[10px] t-faint">{{ $report->page_count }} Halaman</span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if ($report->evaluation)
                                        <div class="font-extrabold text-sm t-ink">{{ $report->evaluation->final_score }}</div>
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $report->evaluation->category_badge['bg'] }} {{ $report->evaluation->category_badge['text'] }}">
                                            {{ $report->evaluation->category }}
                                        </span>
                                    @else
                                        <span class="t-faint font-mono">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold border {{ $report->status_badge['bg'] }} {{ $report->status_badge['text'] }} {{ $report->status_badge['border'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $report->status_badge['dot'] }}"></span>
                                        {{ $report->status_label }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 t-muted">
                                    <div>{{ $report->created_at->translatedFormat('d M Y') }}</div>
                                    <div class="text-[10px] t-faint">{{ $report->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Lihat Detail -->
                                        <a href="{{ route('reports.show', $report) }}"
                                            class="neu-icon-btn p-1.5 t-brand" title="Lihat Hasil Evaluasi">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <!-- Unduh PDF Hasil Penilaian -->
                                        @if ($report->evaluation)
                                            <a href="{{ route('evaluations.export', $report) }}"
                                                class="neu-icon-btn p-1.5" title="Unduh Lembar PDF Penilaian">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </a>
                                        @endif

                                        <!-- Hapus (Khusus Admin) -->
                                        @if ($isAdmin)
                                            <form action="{{ route('reports.destroy', $report) }}" method="POST" class="inline" onsubmit="return confirm('Hapus dokumen ini secara permanen?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="neu-icon-btn p-1.5 text-rose-500 hover:text-rose-600" title="Hapus Laporan">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center t-faint text-xs">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-10 h-10 t-faint mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="font-semibold t-ink">Tidak ada laporan yang sesuai dengan kriteria filter.</p>
                                        <p class="text-[11px] t-faint mt-0.5">Silakan sesuaikan kata kunci atau ubah pilihan filter Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($reports->hasPages())
                <div class="px-4 sm:px-6 py-4" style="border-top: 1px solid var(--neu-border); background: var(--neu-surface-2);">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dynamic-component>
