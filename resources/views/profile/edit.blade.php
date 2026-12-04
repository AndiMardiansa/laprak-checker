<x-dynamic-component :component="'layouts.app'" title="Pengaturan Akun & Profil">
    <div class="max-w-4xl mx-auto space-y-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pengaturan Akun</h1>
            <p class="text-sm text-slate-600 mt-1">Perbarui data profil pribadi dan kelola kata sandi akun Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Sidebar Informasi Akun -->
            <div class="md:col-span-1">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm text-center">
                    <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-tr from-indigo-600 to-indigo-400 flex items-center justify-center text-white text-2xl font-bold shadow-md shadow-indigo-500/20">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <h2 class="mt-4 font-bold text-slate-900">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-500">{{ $user->email }}</p>

                    <div class="mt-4 pt-4 border-t border-slate-100 flex justify-center">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                            {{ $user->role_label }}
                        </span>
                    </div>

                    <p class="text-[11px] text-slate-400 mt-4">
                        Bergabung sejak {{ $user->created_at->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>

            <!-- Formulir Pembaruan Profil & Password -->
            <div class="md:col-span-2 space-y-6">
                <!-- Form Update Profil -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <h3 class="text-base font-bold text-slate-900">Informasi Pribadi</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Perbarui nama dan alamat email login akun Anda.</p>

                    <form action="{{ route('profile.update') }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">
                                Nama Lengkap
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition">
                            @error('name')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">
                                Alamat Email
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition">
                            @error('email')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit"
                                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                                Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Form Update Password -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <h3 class="text-base font-bold text-slate-900">Ubah Kata Sandi</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.</p>

                    <form action="{{ route('profile.password') }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">
                                Kata Sandi Saat Ini
                            </label>
                            <input type="password" id="current_password" name="current_password" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border {{ $errors->has('current_password') ? 'border-rose-400' : 'border-slate-300' }} rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition">
                            @error('current_password')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">
                                Kata Sandi Baru
                            </label>
                            <input type="password" id="password" name="password" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-300' }} rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition"
                                placeholder="Minimal 8 karakter">
                            @error('password')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">
                                Konfirmasi Kata Sandi Baru
                            </label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border {{ $errors->has('password_confirmation') ? 'border-rose-400' : 'border-slate-300' }} rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition">
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit"
                                class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                                Perbarui Kata Sandi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-dynamic-component>
