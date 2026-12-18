<x-layouts.app :title="'Manajemen Pengguna - LAPRAK Checker'">
    <div class="space-y-6">
        <!-- Header & Action -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold t-ink tracking-tight">Manajemen Pengguna</h1>
                <p class="text-sm t-muted mt-1">Kelola data dosen, asisten praktikum, dan hak akses administrator sistem.</p>
            </div>
            <div>
                <a href="{{ route('users.create') }}" class="neu-btn-primary px-4 py-2.5 text-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Pengguna</span>
                </a>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="neu-card p-5">
            <form action="{{ route('users.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <!-- Search Name / Email -->
                <div class="md:col-span-6">
                    <label for="search" class="block text-xs font-semibold t-muted mb-1.5">Pencarian Pengguna</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none t-faint">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" id="search" value="{{ request('search') }}"
                            placeholder="Cari berdasarkan nama atau alamat email..."
                            class="neu-input pl-10 pr-4 py-2 text-sm">
                    </div>
                </div>

                <!-- Role Filter -->
                <div class="md:col-span-4">
                    <label for="role" class="block text-xs font-semibold t-muted mb-1.5">Filter Peran (Role)</label>
                    <select name="role" id="role" class="neu-field px-3.5 py-2 text-sm">
                        <option value="">Semua Peran</option>
                        @foreach($roles as $key => $label)
                            <option value="{{ $key }}" {{ request('role') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Submit & Reset Buttons -->
                <div class="md:col-span-2 flex items-center gap-2">
                    <button type="submit" class="neu-btn-primary flex-1 px-4 py-2 text-sm">
                        Filter
                    </button>
                    @if(request()->anyFilled(['search', 'role']))
                        <a href="{{ route('users.index') }}" class="neu-icon-btn p-2" title="Reset Filter">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Users Table Card -->
        <div class="neu-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm t-muted">
                    <thead class="neu-table-head text-xs font-semibold uppercase tracking-wider border-b" style="border-color: var(--neu-border)">
                        <tr>
                            <th scope="col" class="py-3.5 px-4 sm:px-6">Pengguna</th>
                            <th scope="col" class="py-3.5 px-4">Peran (Role)</th>
                            <th scope="col" class="py-3.5 px-4 text-center">Laporan Diunggah</th>
                            <th scope="col" class="py-3.5 px-4">Terdaftar Sejak</th>
                            <th scope="col" class="py-3.5 px-4 sm:px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y neu-divide">
                        @forelse($users as $user)
                            <tr class="hover:bg-[var(--neu-input-bg)] transition">
                                <td class="py-4 px-4 sm:px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm shrink-0
                                            {{ $user->isAdmin() ? 'bg-brand-soft t-brand' : ($user->isDosen() ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') }}">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-bold t-ink truncate flex items-center gap-1.5">
                                                <span>{{ $user->name }}</span>
                                                @if(auth()->id() === $user->id)
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-brand-soft t-brand">
                                                        Anda
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="text-xs t-muted truncate">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($user->isAdmin())
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-brand-soft t-brand">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--neu-brand)]"></span>
                                            {{ $user->role_label }}
                                        </span>
                                    @elseif($user->isDosen())
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/60">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                            {{ $user->role_label }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            {{ $user->role_label }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center whitespace-nowrap font-semibold t-muted">
                                    <span class="neu-inset inline-flex items-center justify-center min-w-[28px] h-7 px-2 text-xs font-bold t-muted">
                                        {{ $user->reports_count ?? 0 }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap text-xs t-muted">
                                    {{ $user->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                </td>
                                <td class="py-4 px-4 sm:px-6 whitespace-nowrap text-right text-sm">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('users.edit', $user) }}" class="neu-icon-btn p-1.5" title="Edit Pengguna">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        @if(auth()->id() !== $user->id)
                                            <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="neu-icon-btn p-1.5 hover:text-rose-600" title="Hapus Pengguna">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center t-muted">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 t-faint mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                        <p class="text-sm font-semibold t-ink">Tidak ada pengguna ditemukan</p>
                                        <p class="text-xs t-faint mt-1">Coba sesuaikan kata kunci pencarian atau filter peran yang dipilih.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="p-4 border-t" style="border-color: var(--neu-border)">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
