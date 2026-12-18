<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Masuk' }} — {{ config('laprak.app_name', 'LAPRAK Checker') }}</title>

    <!-- Fonts -->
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
    </style>

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full neu-page antialiased overflow-x-hidden">
    <div class="relative min-h-full flex flex-col justify-center py-8 sm:py-12 px-4 sm:px-6 lg:px-8 overflow-hidden">
        <!-- Latar blob lembut -->
        <div class="neu-blob w-72 h-72 -top-20 -left-24" aria-hidden="true"></div>
        <div class="neu-blob w-80 h-80 top-1/3 -right-32" aria-hidden="true"></div>
        <div class="neu-blob w-56 h-56 -bottom-16 left-1/4" aria-hidden="true"></div>

        <!-- Saklar mode gelap -->
        <button type="button" onclick="toggleLaprakTheme()" aria-label="Ganti mode gelap atau terang"
            class="neu-icon-btn absolute top-5 right-5 z-10 w-11 h-11">
            <svg class="w-5 h-5 dark:hidden" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
            </svg>
            <svg class="w-5 h-5 hidden dark:block" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
            </svg>
        </button>

        <div class="relative z-10">
            {{ $slot }}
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
