<x-layouts.app :title="'Edit Pengguna - LAPRAK Checker'">
    <div class="max-w-2xl mx-auto space-y-6">
        <!-- Breadcrumb & Title -->
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold t-faint mb-2">
                <a href="{{ route('users.index') }}" class="hover:text-[var(--neu-brand)] transition">Pengguna</a>
                <span>/</span>
                <span class="t-muted">Edit Pengguna</span>
            </div>
            <h1 class="text-2xl font-bold t-ink tracking-tight">Edit Akun Pengguna</h1>
            <p class="text-sm t-muted mt-1">Perbarui profil, peranan, atau atur ulang kata sandi pengguna {{ $user->name }}.</p>
        </div>

        <!-- Form Card -->
        <div class="neu-card p-6 sm:p-8">
            <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-semibold t-muted mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                        placeholder="Contoh: Dr. Budi Santoso, M.Kom"
                        class="neu-field px-3.5 py-2.5 text-sm {{ $errors->has('name') ? 'neu-field-error' : '' }}">
                    @error('name')
                        <p class="text-xs text-rose-500 mt-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Alamat Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold t-muted mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                        placeholder="Contoh: budi.santoso@universitas.ac.id"
                        class="neu-field px-3.5 py-2.5 text-sm {{ $errors->has('email') ? 'neu-field-error' : '' }}">
                    @error('email')
                        <p class="text-xs text-rose-500 mt-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Peran (Role) -->
                <div>
                    <label for="role" class="block text-xs font-semibold t-muted mb-1.5">Peran / Hak Akses <span class="text-rose-500">*</span></label>
                    <select name="role" id="role" required
                        class="neu-field px-3.5 py-2.5 text-sm {{ $errors->has('role') ? 'neu-field-error' : '' }}">
                        @foreach($roles as $key => $label)
                            <option value="{{ $key }}" {{ old('role', $user->role) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('role')
                        <p class="text-xs text-rose-500 mt-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Ubah Password (Opsional) -->
                <hr class="neu-divider">
                <div class="pt-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider t-faint mb-3">Ubah Kata Sandi (Opsional)</h3>
                    <p class="text-xs t-muted mb-4">Biarkan formulir kata sandi di bawah kosong jika Anda tidak bermaksud mengubah kata sandi pengguna.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-semibold t-muted mb-1.5">Kata Sandi Baru</label>
                            <input type="password" name="password" id="password"
                                placeholder="Kosongkan jika tidak diubah"
                                class="neu-field px-3.5 py-2.5 text-sm {{ $errors->has('password') ? 'neu-field-error' : '' }}">
                            @error('password')
                                <p class="text-xs text-rose-500 mt-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold t-muted mb-1.5">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                placeholder="Ulangi kata sandi baru"
                                class="neu-field px-3.5 py-2.5 text-sm">
                        </div>
                    </div>
                </div>

                <!-- Submit / Back -->
                <hr class="neu-divider">
                <div class="pt-4 flex items-center justify-end gap-3">
                    <a href="{{ route('users.index') }}" class="neu-btn px-4 py-2.5 text-sm">
                        Batal
                    </a>
                    <button type="submit" class="neu-btn-primary px-5 py-2.5 text-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
