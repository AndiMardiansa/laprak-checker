<x-dynamic-component :component="'layouts.auth'" title="Masuk ke Sistem">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <!-- Logo -->
        <div class="flex justify-center">
            <div class="neu-logo-tile w-24 h-24">
                <svg class="w-14 h-14" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="logoDocAuth" x1="16" y1="8" x2="48" y2="56" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#1d4ed8" />
                            <stop offset="0.55" stop-color="#2563eb" />
                            <stop offset="1" stop-color="#7db4ff" />
                        </linearGradient>
                    </defs>
                    <path fill="url(#logoDocAuth)" d="M20 6h16l12 12v36a6 6 0 0 1-6 6H20a6 6 0 0 1-6-6V12a6 6 0 0 1 6-6Z" />
                    <path fill="#dbe7fd" d="M36 6l12 12h-6a6 6 0 0 1-6-6V6Z" />
                    <rect x="20" y="24" width="16" height="3.5" rx="1.75" fill="#dbe7fd" />
                    <rect x="20" y="32" width="22" height="3.5" rx="1.75" fill="#dbe7fd" opacity="0.8" />
                    <rect x="20" y="40" width="12" height="3.5" rx="1.75" fill="#dbe7fd" opacity="0.6" />
                    <circle cx="45" cy="45" r="11.5" fill="#1d4ed8" stroke="#ffffff" stroke-width="3" />
                    <path d="M39.5 45l4 4 8-8" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
        </div>

        <h1 class="mt-7 text-center text-3xl font-extrabold tracking-tight t-ink">
            Selamat Datang Kembali
        </h1>
        <p class="mt-2 text-center text-sm t-muted" style="letter-spacing: 0.22em;">
            Masuk untuk melanjutkan
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="neu-card py-8 px-6 sm:px-10" x-data="{
            email: '{{ old('email', '') }}',
            password: '',
            showPass: false
        }">
            <!-- Session Status / Notification -->
            @if (session('status'))
                <div class="mb-5 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 p-4 text-sm text-emerald-800 dark:text-emerald-200 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Error Alerts -->
            @if ($errors->any())
                <div class="mb-5 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 p-4 text-sm text-rose-800 dark:text-rose-200">
                    <div class="flex items-center gap-2 font-semibold">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>Gagal Masuk</span>
                    </div>
                    <ul class="mt-2 list-disc list-inside text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="space-y-5" action="{{ route('login') }}" method="POST">
                @csrf

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-semibold t-ink mb-1.5">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none t-faint">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input id="email" name="email" type="email" autocomplete="email" required
                            x-model="email"
                            class="neu-input block w-full pl-12 pr-4 py-3.5 text-sm"
                            placeholder="nama@kampus.ac.id">
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-semibold t-ink mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none t-faint">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input id="password" name="password" :type="showPass ? 'text' : 'password'" autocomplete="current-password" required
                            x-model="password"
                            class="neu-input block w-full pl-12 pr-12 py-3.5 text-sm"
                            placeholder="••••••••">
                        <button type="button" @click="showPass = !showPass" class="neu-eye absolute inset-y-0 right-0 pr-4 flex items-center t-faint focus:outline-none" aria-label="Tampilkan atau sembunyikan kata sandi">
                            <svg x-show="!showPass" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="showPass" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" value="1"
                        class="neu-check h-5 w-5 rounded-md">
                    <label for="remember" class="ml-2.5 block text-sm t-muted">
                        Ingat sesi saya
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="pt-1">
                    <button type="submit"
                        class="neu-btn-primary w-full py-4 px-6 text-base">
                        <span>Masuk ke Dashboard</span>
                        <span class="ml-auto flex items-center justify-center w-9 h-9 rounded-full bg-white/25">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Footer Notice -->
        <p class="mt-7 text-center text-xs t-faint">
            &copy; {{ date('Y') }} LAPRAK Checker &middot; Sistem evaluasi otomatis laporan praktikum berbasis Gemini AI
        </p>
    </div>
</x-dynamic-component>
