<x-layouts.app :title="'Pengaturan Sistem - LAPRAK Checker'">
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pengaturan Sistem</h1>
                <p class="text-sm text-slate-500 mt-1">Konfigurasi parameter aplikasi, model Google Gemini AI, dan batasan pemrosesan berkas.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Sistem Aktif
                </span>
            </div>
        </div>

        <form action="{{ route('settings.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Card 1: Konfigurasi Google Gemini AI -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-xs space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Integrasi Google Gemini AI</h2>
                        <p class="text-xs text-slate-500">Konfigurasi model AI multimodal untuk membaca, menganalisis, dan mengevaluasi laporan praktikum PDF.</p>
                    </div>
                </div>

                <!-- Model Selection -->
                <div>
                    <label for="gemini_model" class="block text-xs font-semibold text-slate-700 mb-1.5">Model Gemini AI <span class="text-rose-500">*</span></label>
                    <select name="gemini_model" id="gemini_model" required
                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border {{ $errors->has('gemini_model') ? 'border-rose-400' : 'border-slate-200' }} rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                        @foreach($availableModels as $modelKey => $modelDescription)
                            <option value="{{ $modelKey }}" {{ old('gemini_model', $settings['gemini_model']) === $modelKey ? 'selected' : '' }}>
                                {{ $modelDescription }}
                            </option>
                        @endforeach
                    </select>
                    @error('gemini_model')
                        <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- API Key -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="gemini_api_key" class="block text-xs font-semibold text-slate-700">Google Gemini API Key</label>
                        <span class="text-[11px] font-mono text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                            Saat ini: {{ $settings['masked_api_key'] }}
                        </span>
                    </div>
                    <div class="relative">
                        <input type="password" name="gemini_api_key" id="gemini_api_key"
                            placeholder="Masukkan API Key baru atau biarkan kosong untuk mempertahankan kunci aktif..."
                            class="w-full px-3.5 py-2.5 text-sm font-mono bg-slate-50 border {{ $errors->has('gemini_api_key') ? 'border-rose-400' : 'border-slate-200' }} rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                    </div>
                    <p class="text-xs text-slate-500 mt-1.5">
                        Kunci API disimpan dengan aman di file lingkungan (.env) server dan tidak pernah diekspos ke sisi klien. Kosongkan input ini jika tidak ingin mengubah kunci saat ini.
                    </p>
                    @error('gemini_api_key')
                        <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Endpoint & Timeout -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="gemini_base_url" class="block text-xs font-semibold text-slate-700 mb-1.5">Gemini Base URL <span class="text-rose-500">*</span></label>
                        <input type="url" name="gemini_base_url" id="gemini_base_url" value="{{ old('gemini_base_url', $settings['gemini_base_url']) }}" required
                            class="w-full px-3.5 py-2.5 text-sm font-mono bg-slate-50 border {{ $errors->has('gemini_base_url') ? 'border-rose-400' : 'border-slate-200' }} rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                        @error('gemini_base_url')
                            <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gemini_timeout" class="block text-xs font-semibold text-slate-700 mb-1.5">Request Timeout (Detik) <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input type="number" name="gemini_timeout" id="gemini_timeout" value="{{ old('gemini_timeout', $settings['gemini_timeout']) }}" min="10" max="300" required
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border {{ $errors->has('gemini_timeout') ? 'border-rose-400' : 'border-slate-200' }} rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs text-slate-400">detik</div>
                        </div>
                        @error('gemini_timeout')
                            <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Card 2: Pengaturan Aplikasi & Berkas -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-xs space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Pengaturan Aplikasi & Batasan Berkas</h2>
                        <p class="text-xs text-slate-500">Sesuaikan nama brand sistem dan batas kapasitas pengunggahan dokumen PDF praktikum.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- App Name -->
                    <div>
                        <label for="app_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Aplikasi <span class="text-rose-500">*</span></label>
                        <input type="text" name="app_name" id="app_name" value="{{ old('app_name', $settings['app_name']) }}" required
                            class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border {{ $errors->has('app_name') ? 'border-rose-400' : 'border-slate-200' }} rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                        @error('app_name')
                            <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Max Upload Size -->
                    <div>
                        <label for="max_upload_size_mb" class="block text-xs font-semibold text-slate-700 mb-1.5">Batas Ukuran Upload PDF <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input type="number" name="max_upload_size_mb" id="max_upload_size_mb" value="{{ old('max_upload_size_mb', $settings['max_upload_size_mb']) }}" min="1" max="100" required
                                class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border {{ $errors->has('max_upload_size_mb') ? 'border-rose-400' : 'border-slate-200' }} rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition">
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs text-slate-400 font-semibold">MB</div>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Default sistem adalah 15 MB sesuai batas unggahan wajar laporan PDF.</p>
                        @error('max_upload_size_mb')
                            <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button Card -->
            <div class="flex items-center justify-end">
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-xs hover:shadow transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </form>

        <!-- Card 3: Informasi Lingkungan Server & Runtime -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-xs space-y-4">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Informasi Lingkungan Sistem (Server Diagnostics)</h2>
                    <p class="text-xs text-slate-500">Status platform runtime dan dependensi backend saat ini.</p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/60">
                    <span class="text-slate-400 block font-medium">PHP Version</span>
                    <span class="text-slate-800 font-bold text-sm font-mono mt-0.5 block">{{ $systemInfo['php_version'] }}</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/60">
                    <span class="text-slate-400 block font-medium">Laravel Framework</span>
                    <span class="text-slate-800 font-bold text-sm font-mono mt-0.5 block">{{ $systemInfo['laravel_version'] }}</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/60">
                    <span class="text-slate-400 block font-medium">Environment</span>
                    <span class="text-slate-800 font-bold text-sm uppercase mt-0.5 block">{{ $systemInfo['environment'] }}</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/60">
                    <span class="text-slate-400 block font-medium">Database Connection</span>
                    <span class="text-slate-800 font-bold text-sm uppercase mt-0.5 block">{{ $systemInfo['database_connection'] }}</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/60">
                    <span class="text-slate-400 block font-medium">Queue Driver</span>
                    <span class="text-slate-800 font-bold text-sm uppercase mt-0.5 block">{{ $systemInfo['queue_connection'] }}</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/60">
                    <span class="text-slate-400 block font-medium">Storage Disk</span>
                    <span class="text-slate-800 font-bold text-sm uppercase mt-0.5 block">{{ $systemInfo['storage_disk'] }}</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/60 col-span-2">
                    <span class="text-slate-400 block font-medium">Server Waktu Lokal</span>
                    <span class="text-slate-800 font-bold text-sm mt-0.5 block">{{ $systemInfo['server_time'] }}</span>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
