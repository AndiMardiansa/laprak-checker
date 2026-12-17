<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard' }} — {{ config('laprak.app_name', 'LAPRAK Checker') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        // Terapkan tema tersimpan sebelum halaman digambar (hindari kedip).
        try {
            if (localStorage.getItem('laprak-theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    </script>

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        [x-cloak] { display: none !important; }
    </style>

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full neu-page antialiased overflow-x-hidden" x-data="{ mobileSidebarOpen: false }">
    <div class="min-h-full flex">
        <!-- Desktop Sidebar -->
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 z-30" style="background: var(--neu-page);">
            <!-- Sidebar Header / Logo -->
            <div class="h-20 flex items-center px-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="neu-logo-tile w-11 h-11 rounded-2xl">
                        <svg class="w-7 h-7" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="logoDocSide" x1="16" y1="8" x2="48" y2="56" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#1d4ed8" />
                                    <stop offset="0.55" stop-color="#2563eb" />
                                    <stop offset="1" stop-color="#7db4ff" />
                                </linearGradient>
                            </defs>
                            <path fill="url(#logoDocSide)" d="M20 6h16l12 12v36a6 6 0 0 1-6 6H20a6 6 0 0 1-6-6V12a6 6 0 0 1 6-6Z" />
                            <path fill="#dbe7fd" d="M36 6l12 12h-6a6 6 0 0 1-6-6V6Z" />
                            <rect x="20" y="24" width="16" height="3.5" rx="1.75" fill="#dbe7fd" />
                            <rect x="20" y="32" width="22" height="3.5" rx="1.75" fill="#dbe7fd" opacity="0.8" />
                            <rect x="20" y="40" width="12" height="3.5" rx="1.75" fill="#dbe7fd" opacity="0.6" />
                            <circle cx="45" cy="45" r="11.5" fill="#1d4ed8" stroke="#ffffff" stroke-width="3" />
                            <path d="M39.5 45l4 4 8-8" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-base font-extrabold tracking-tight t-ink leading-tight">
                            LAPRAK<span class="t-brand">.</span>Checker
                        </div>
                        <div class="text-[11px] font-semibold t-faint">AI Evaluation</div>
                    </div>
                </a>
            </div>

            <!-- Navigation Menu -->
            <div class="flex-1 flex flex-col justify-between overflow-y-auto px-4 py-4">
                <nav class="space-y-1.5">
                    <div class="px-3 mb-2 text-xs font-bold t-faint">Menu Utama</div>

                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}"
                        class="neu-nav-item {{ request()->routeIs('dashboard') ? 'neu-nav-item-active' : '' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- Unggah Laporan PDF -->
                    <a href="{{ Route::has('reports.create') ? route('reports.create') : '#' }}"
                        class="neu-nav-item {{ request()->routeIs('reports.create') ? 'neu-nav-item-active' : '' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        <span>Unggah PDF</span>
                    </a>

                    <!-- Riwayat Pemeriksaan -->
                    <a href="{{ Route::has('history.index') ? route('history.index') : (Route::has('reports.index') ? route('reports.index') : '#') }}"
                        class="neu-nav-item {{ request()->routeIs('history.*') || request()->routeIs('reports.index') ? 'neu-nav-item-active' : '' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Riwayat Pemeriksaan</span>
                    </a>

                    @if(auth()->user()->isAdmin())
                        <div class="pt-4 px-3 mb-2 text-xs font-bold t-faint">Administrasi</div>

                        <!-- Manajemen Pengguna -->
                        <a href="{{ Route::has('users.index') ? route('users.index') : '#' }}"
                            class="neu-nav-item {{ request()->routeIs('users.*') ? 'neu-nav-item-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>Kelola Pengguna</span>
                        </a>

                        <!-- Pengaturan Aplikasi -->
                        <a href="{{ Route::has('settings.index') ? route('settings.index') : '#' }}"
                            class="neu-nav-item {{ request()->routeIs('settings.*') ? 'neu-nav-item-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Pengaturan</span>
                        </a>
                    @endif
                </nav>

                <!-- Bottom User Profile Card -->
                <div class="pt-4">
                    <div class="neu-inset p-3 flex items-center justify-between">
                        <div class="flex items-center gap-2.5 overflow-hidden">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-bold text-white shrink-0" style="background: linear-gradient(135deg, var(--neu-brand-bright), var(--neu-brand-deep));">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                            <div class="truncate">
                                <div class="text-xs font-bold t-ink truncate">{{ auth()->user()->name }}</div>
                                <div class="text-[11px] t-muted truncate">{{ auth()->user()->role_label }}</div>
                            </div>
                        </div>

                        <a href="{{ route('profile.edit') }}" class="neu-icon-btn rounded-xl p-2 shrink-0" title="Edit Profil">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Mobile Drawer Sidebar -->
        <div x-show="mobileSidebarOpen" x-cloak class="lg:hidden fixed inset-0 z-50 flex">
            <div x-show="mobileSidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                @click="mobileSidebarOpen = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

            <div x-show="mobileSidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                class="relative flex-1 flex flex-col max-w-xs w-full neu-page">
                <div class="h-20 flex items-center justify-between px-6">
                    <span class="font-extrabold text-base t-ink">LAPRAK<span class="t-brand">.</span>Checker</span>
                    <button @click="mobileSidebarOpen = false" class="neu-icon-btn p-2" aria-label="Tutup menu">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="flex-1 flex flex-col justify-between overflow-y-auto px-4 py-4">
                    <div class="space-y-1.5">
                        <a href="{{ route('dashboard') }}" class="neu-nav-item {{ request()->routeIs('dashboard') ? 'neu-nav-item-active' : '' }}">Dashboard</a>
                        <a href="{{ Route::has('reports.create') ? route('reports.create') : '#' }}" class="neu-nav-item {{ request()->routeIs('reports.create') ? 'neu-nav-item-active' : '' }}">Unggah PDF</a>
                        <a href="{{ Route::has('history.index') ? route('history.index') : (Route::has('reports.index') ? route('reports.index') : '#') }}" class="neu-nav-item {{ request()->routeIs('history.*') || request()->routeIs('reports.index') ? 'neu-nav-item-active' : '' }}">Riwayat Pemeriksaan</a>
                        @if(auth()->user()->isAdmin())
                            <div class="pt-3 px-3 pb-1 text-xs font-bold t-faint">Administrasi</div>
                            <a href="{{ Route::has('users.index') ? route('users.index') : '#' }}" class="neu-nav-item {{ request()->routeIs('users.*') ? 'neu-nav-item-active' : '' }}">Kelola Pengguna</a>
                            <a href="{{ Route::has('settings.index') ? route('settings.index') : '#' }}" class="neu-nav-item {{ request()->routeIs('settings.*') ? 'neu-nav-item-active' : '' }}">Pengaturan</a>
                        @endif
                    </div>

                    <div class="pt-4 mt-4">
                        <a href="{{ route('profile.edit') }}" class="neu-inset flex items-center gap-2.5 p-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-bold text-white shrink-0" style="background: linear-gradient(135deg, var(--neu-brand-bright), var(--neu-brand-deep));">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs font-bold t-ink truncate">{{ auth()->user()->name }}</div>
                                <div class="text-[11px] t-muted truncate">{{ auth()->user()->role_label }} &bull; Edit Profil</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Wrapper -->
        <div class="lg:pl-64 flex flex-col flex-1 min-w-0">
            <!-- Topbar Header -->
            <header class="sticky top-0 z-20 neu-page" style="box-shadow: 0 8px 20px var(--neu-shadow-dark-soft);">
                <div class="h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-2">
                    <!-- Left: Mobile Menu Trigger & Breadcrumbs -->
                    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                        <button type="button" @click="mobileSidebarOpen = true" class="lg:hidden neu-icon-btn p-2 -ml-1 shrink-0" aria-label="Buka menu">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <div class="min-w-0">
                            <h1 class="text-sm sm:text-lg font-bold t-ink tracking-tight truncate">{{ $title ?? 'Dashboard' }}</h1>
                            <p class="hidden sm:block text-xs t-muted truncate">{{ $subtitle ?? 'Sistem Evaluasi Otomatis Laporan Praktikum' }}</p>
                        </div>
                    </div>

                    <!-- Right: Theme Toggle, Quick Action, User -->
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        <button type="button" onclick="toggleLaprakTheme()" class="neu-icon-btn w-10 h-10" aria-label="Ganti mode gelap atau terang">
                            <svg class="w-5 h-5 dark:hidden" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                            </svg>
                            <svg class="w-5 h-5 hidden dark:block" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <a href="{{ Route::has('reports.create') ? route('reports.create') : '#' }}"
                            class="neu-btn-primary px-3.5 sm:px-4 py-2.5 text-xs whitespace-nowrap">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            <span class="hidden sm:inline">Unggah Laporan</span>
                            <span class="sm:hidden">Unggah</span>
                        </a>

                        <!-- User Profile -->
                        <div class="flex items-center gap-2">
                            <div class="text-right hidden md:block">
                                <span class="block text-xs font-bold t-ink leading-tight">{{ auth()->user()->name }}</span>
                                <span class="text-[11px] font-semibold t-muted inline-flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    {{ auth()->user()->role_label }}
                                </span>
                            </div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="neu-icon-btn p-2.5 text-rose-500 hover:text-rose-600" title="Keluar">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Container -->
            <main class="flex-1 py-8 px-4 sm:px-6 lg:px-8 max-w-7xl w-full mx-auto">
                <!-- Flash Status Alert -->
                @if (session('status'))
                    <div class="neu-card-sm mb-6 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 p-4 text-sm text-emerald-800 dark:text-emerald-200 flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="neu-card-sm mb-6 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 p-4 text-sm text-rose-800 dark:text-rose-200">
                        <div class="font-bold flex items-center gap-2">
                            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <span>Terjadi beberapa kesalahan:</span>
                        </div>
                        <ul class="mt-2 list-disc list-inside text-xs space-y-1">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        function toggleLaprakTheme() {
            var root = document.documentElement;
            var dark = root.classList.toggle('dark');
            try {
                localStorage.setItem('laprak-theme', dark ? 'dark' : 'light');
            } catch (e) {}
        }
    </script>
</body>
</html>
