<x-dynamic-component :component="'layouts.app'" title="Riwayat Pemeriksaan" subtitle="Daftar seluruh laporan praktikum mahasiswa yang telah diunggah dan dievaluasi">
    <div class="space-y-6">
        <!-- Status Tab Summary Pills -->
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('history.index') }}"
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ empty($filters['status']) ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/20' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                <span>Semua Dokumen</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ empty($filters['status']) ? 'bg-indigo-700 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $counts['all'] }}</span>
            </a>

            <a href="{{ route('history.index', array_merge(request()->query(), ['status' => 'completed'])) }}"
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ ($filters['status'] ?? '') === 'completed' ? 'bg-emerald-600 text-white shadow-sm shadow-emerald-600/20' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ ($filters['status'] ?? '') === 'completed' ? 'bg-white' : 'bg-emerald-500' }}"></span>
                <span>Selesai</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ ($filters['status'] ?? '') === 'completed' ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $counts['completed'] }}</span>
            </a>

            <a href="{{ route('history.index', array_merge(request()->query(), ['status' => 'processing'])) }}"
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ in_array($filters['status'] ?? '', ['processing', 'pending'], true) ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/20' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ in_array($filters['status'] ?? '', ['processing', 'pending'], true) ? 'bg-white' : 'bg-blue-500' }}"></span>
                <span>Diproses / Antrean</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ in_array($filters['status'] ?? '', ['processing', 'pending'], true) ? 'bg-blue-700 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $counts['processing'] }}</span>
            </a>

            <a href="{{ route('history.index', array_merge(request()->query(), ['status' => 'failed'])) }}"
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ ($filters['status'] ?? '') === 'failed' ? 'bg-rose-600 text-white shadow-sm shadow-rose-600/20' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ ($filters['status'] ?? '') === 'failed' ? 'bg-white' : 'bg-rose-500' }}"></span>
                <span>Gagal</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ ($filters['status'] ?? '') === 'failed' ? 'bg-rose-700 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $counts['failed'] }}</span>
            </a>
        </div>

        <!-- Filter & Search Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs" x-data="{ expanded: {{ (!empty($filters['date_from']) || !empty($filters['date_to']) || !empty($filters['category'])) ? 'true' : 'false' }} }">
            <form action="{{ route('history.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <!-- Search Input -->
                    <div class="sm:col-span-6 lg:col-span-5 relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                            placeholder="Cari mahasiswa, NIM, mata kuliah, topik, atau nama file..."
                            class="w-full pl-9 pr-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition">
                    </div>

                    <!-- Status Filter -->
                    <div class="sm:col-span-3 lg:col-span-3">
                        <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition">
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
                        <select name="category" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition">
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
                            class="w-full inline-flex justify-center items-center gap-1.5 px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-xs transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            <span>Filter</span>
                        </button>

                        <button type="button" @click="expanded = !expanded"
                            class="p-2 border border-slate-200 text-slate-500 hover:text-slate-800 rounded-xl hover:bg-slate-100 transition"
                            title="Rentang Tanggal">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Date Range Accordion -->
                <div x-show="expanded" x-cloak class="pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs items-center">
                    <div>
                        <label class="block text-slate-500 font-semibold mb-1">Dari Tanggal:</label>
                        <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}"
                            class="w-full px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-indigo-600 transition">
                    </div>
                    <div>
                        <label class="block text-slate-500 font-semibold mb-1">Sampai Tanggal:</label>
                        <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}"
                            class="w-full px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-indigo-600 transition">
                    </div>
                    <div class="sm:col-span-2 flex items-end justify-end gap-2 pt-4">
                        <a href="{{ route('history.index') }}" class="px-3 py-1.5 text-xs text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition">
                            Reset Filter
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Reports Data Table -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
            <!-- Mobile Card List -->
            <div class="md:hidden divide-y divide-slate-100 text-xs">
                @forelse ($reports as $report)
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-bold text-slate-900 truncate">{{ $report->student_name ?? 'Mahasiswa' }}</div>
                                <div class="text-[11px] text-slate-400 font-mono">{{ $report->nim ?? '-' }}</div>
                            </div>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold border shrink-0 {{ $report->status_badge['bg'] }} {{ $report->status_badge['text'] }} {{ $report->status_badge['border'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $report->status_badge['dot'] }}"></span>
                                {{ $report->status_label }}
                            </span>
                        </div>

                        <div class="text-[11px] text-indigo-600 flex items-start gap-1.5 min-w-0">
                            <svg class="w-3.5 h-3.5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <span class="break-all">{{ $report->original_name }}</span>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-600">
                            <div class="min-w-0">
                                <span class="font-semibold text-slate-800">{{ $report->course ?? 'Umum' }}</span>
                                <span class="text-slate-400"> &bull; {{ Str::limit($report->topic ?? '-', 28) }}</span>
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $report->created_at->translatedFormat('d M Y, H:i') }} WIB &bull; {{ $report->page_count }} Hal</div>
                            </div>
                            @if ($report->evaluation)
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <span class="font-extrabold text-sm text-slate-900">{{ $report->evaluation->final_score }}</span>
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $report->evaluation->category_badge['bg'] }} {{ $report->evaluation->category_badge['text'] }}">
                                        {{ $report->evaluation->category }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            <a href="{{ route('reports.show', $report) }}"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition">
                                <span>Lihat Hasil</span>
                            </a>

                            @if ($report->evaluation)
                                <a href="{{ route('evaluations.export', $report) }}"
                                    class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                                    <span>Unduh PDF</span>
                                </a>
                            @endif

                            @if ($isAdmin)
                                <form action="{{ route('reports.destroy', $report) }}" method="POST" class="inline" onsubmit="return confirm('Hapus dokumen ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl border border-slate-200 transition" title="Hapus Laporan">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-12 px-4 text-center text-slate-400 text-xs">
                        <p class="font-semibold text-slate-700">Tidak ada laporan yang sesuai dengan kriteria filter.</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Silakan sesuaikan kata kunci atau ubah pilihan filter Anda.</p>
                    </div>
                @endforelse
            </div>

            <!-- Desktop & Tablet Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 text-slate-500 font-semibold border-b border-slate-200">
                            <th class="py-3.5 px-4">Praktikan & Berkas PDF</th>
                            <th class="py-3.5 px-4">Mata Kuliah & Modul</th>
                            <th class="py-3.5 px-4 text-center">Nilai Akhir</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            <th class="py-3.5 px-4">Waktu Pemeriksaan</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($reports as $report)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900">{{ $report->student_name ?? 'Mahasiswa' }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono">{{ $report->nim ?? '-' }}</div>
                                    <div class="text-[11px] text-indigo-600 truncate max-w-xs flex items-center gap-1 mt-0.5">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <span class="truncate">{{ $report->original_name }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-800">{{ $report->course ?? 'Umum' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ Str::limit($report->topic ?? '-', 30) }}</div>
                                    <span class="text-[10px] text-slate-400">{{ $report->page_count }} Halaman</span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if ($report->evaluation)
                                        <div class="font-extrabold text-sm text-slate-900">{{ $report->evaluation->final_score }}</div>
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $report->evaluation->category_badge['bg'] }} {{ $report->evaluation->category_badge['text'] }}">
                                            {{ $report->evaluation->category }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 font-mono">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold border {{ $report->status_badge['bg'] }} {{ $report->status_badge['text'] }} {{ $report->status_badge['border'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $report->status_badge['dot'] }}"></span>
                                        {{ $report->status_label }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-slate-500">
                                    <div>{{ $report->created_at->translatedFormat('d M Y') }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $report->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Lihat Detail -->
                                        <a href="{{ route('reports.show', $report) }}"
                                            class="p-1.5 text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-lg transition" title="Lihat Hasil Evaluasi">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <!-- Unduh PDF Hasil Penilaian -->
                                        @if ($report->evaluation)
                                            <a href="{{ route('evaluations.export', $report) }}"
                                                class="p-1.5 text-slate-500 hover:text-indigo-600 hover:bg-slate-100 rounded-lg transition" title="Unduh Lembar PDF Penilaian">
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
                                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Laporan">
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
                                <td colspan="6" class="py-12 text-center text-slate-400 text-xs">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-10 h-10 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="font-semibold text-slate-700">Tidak ada laporan yang sesuai dengan kriteria filter.</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">Silakan sesuaikan kata kunci atau ubah pilihan filter Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($reports->hasPages())
                <div class="px-4 sm:px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dynamic-component>
