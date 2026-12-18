<x-dynamic-component :component="'layouts.app'" title="Pengaturan Akun & Profil">
    <div class="max-w-4xl mx-auto space-y-8">
        <div>
            <h1 class="text-2xl font-bold t-ink tracking-tight">Pengaturan Akun</h1>
            <p class="text-sm t-muted mt-1">Perbarui data profil pribadi dan kelola kata sandi akun Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Sidebar Informasi Akun -->
            <div class="md:col-span-1">
                <div class="neu-card p-6 text-center">
                    <div class="w-20 h-20 mx-auto rounded-full flex items-center justify-center text-white text-2xl font-bold" style="background: linear-gradient(135deg, var(--neu-brand-bright), var(--neu-brand-deep));">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <h2 class="mt-4 font-bold t-ink">{{ $user->name }}</h2>
                    <p class="text-xs t-muted">{{ $user->email }}</p>

                    <div class="mt-4 pt-4 flex justify-center" style="border-top: 1px solid var(--neu-border)">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-brand-soft t-brand">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--neu-brand)]"></span>
                            {{ $user->role_label }}
                        </span>
                    </div>

                    <p class="text-[11px] t-faint mt-4">
                        Bergabung sejak {{ $user->created_at->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>

            <!-- Formulir Pembaruan Profil & Password -->
            <div class="md:col-span-2 space-y-6">
                <!-- Form Update Profil -->
                <div class="neu-card p-6">
                    <h3 class="text-base font-bold t-ink">Informasi Pribadi</h3>
                    <p class="text-xs t-muted mt-0.5">Perbarui nama dan alamat email login akun Anda.</p>

                    <form action="{{ route('profile.update') }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="name" class="block text-xs font-semibold uppercase tracking-wider t-muted mb-1">
                                Nama Lengkap
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                class="neu-field px-3.5 py-2.5 text-sm {{ $errors->has('name') ? 'neu-field-error' : '' }}">
                            @error('name')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold uppercase tracking-wider t-muted mb-1">
                                Alamat Email
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="neu-field px-3.5 py-2.5 text-sm {{ $errors->has('email') ? 'neu-field-error' : '' }}">
                            @error('email')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit"
                                class="neu-btn-primary px-5 py-2.5 text-xs">
                                Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Form Update Password -->
                <div class="neu-card p-6">
                    <h3 class="text-base font-bold t-ink">Ubah Kata Sandi</h3>
                    <p class="text-xs t-muted mt-0.5">Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.</p>

                    <form action="{{ route('profile.password') }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider t-muted mb-1">
                                Kata Sandi Saat Ini
                            </label>
                            <input type="password" id="current_password" name="current_password" required
                                class="neu-field px-3.5 py-2.5 text-sm {{ $errors->has('current_password') ? 'neu-field-error' : '' }}">
                            @error('current_password')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider t-muted mb-1">
                                Kata Sandi Baru
                            </label>
                            <input type="password" id="password" name="password" required
                                class="neu-field px-3.5 py-2.5 text-sm {{ $errors->has('password') ? 'neu-field-error' : '' }}"
                                placeholder="Minimal 8 karakter">
                            @error('password')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider t-muted mb-1">
                                Konfirmasi Kata Sandi Baru
                            </label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                class="neu-field px-3.5 py-2.5 text-sm {{ $errors->has('password_confirmation') ? 'neu-field-error' : '' }}">
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit"
                                class="neu-btn-primary px-5 py-2.5 text-xs">
                                Perbarui Kata Sandi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-dynamic-component>
