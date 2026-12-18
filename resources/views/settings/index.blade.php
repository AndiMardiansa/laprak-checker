<x-layouts.app :title="'Pengaturan Sistem - LAPRAK Checker'">
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold t-ink tracking-tight">Pengaturan Sistem</h1>
                <p class="text-sm t-muted mt-1">Konfigurasi parameter aplikasi, model Google Gemini AI, dan batasan pemrosesan berkas.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="neu-pill">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Sistem Aktif
                </span>
            </div>
        </div>

        <form action="{{ route('settings.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Card 1: Konfigurasi Google Gemini AI -->
            <div class="neu-card p-6 sm:p-7 space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b" style="border-color: var(--neu-border)">
                    <div class="neu-icon-tile w-10 h-10 t-brand shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold t-ink">Integrasi Google Gemini AI</h2>
                        <p class="text-xs t-muted">Konfigurasi model AI multimodal untuk membaca, menganalisis, dan mengevaluasi laporan praktikum PDF.</p>
                    </div>
                </div>

                <!-- Model Selection -->
                <div>
                    <label for="gemini_model" class="block text-xs font-semibold t-muted mb-1.5">Model Gemini AI <span class="text-rose-500">*</span></label>
                    <select name="gemini_model" id="gemini_model" required
                        class="neu-field px-3.5 py-2.5 text-sm {{ $errors->has('gemini_model') ? 'neu-field-error' : '' }}">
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
                        <label for="gemini_api_key" class="block text-xs font-semibold t-muted">Google Gemini API Key</label>
                        <span class="neu-inset text-[11px] font-mono t-muted px-2 py-0.5">
                            Saat ini: {{ $settings['masked_api_key'] }}
                        </span>
                    </div>
                    <div class="relative">
                        <input type="password" name="gemini_api_key" id="gemini_api_key"
                            placeholder="Masukkan API Key baru atau biarkan kosong untuk mempertahankan kunci aktif..."
                            class="neu-field px-3.5 py-2.5 text-sm font-mono {{ $errors->has('gemini_api_key') ? 'neu-field-error' : '' }}">
                    </div>
                    <p class="text-xs t-muted mt-1.5">
                        Kunci API disimpan dengan aman di file lingkungan (.env) server dan tidak pernah diekspos ke sisi klien. Kosongkan input ini jika tidak ingin mengubah kunci saat ini.
                    </p>
                    @error('gemini_api_key')
                        <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Endpoint & Timeout -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="gemini_base_url" class="block text-xs font-semibold t-muted mb-1.5">Gemini Base URL <span class="text-rose-500">*</span></label>
                        <input type="url" name="gemini_base_url" id="gemini_base_url" value="{{ old('gemini_base_url', $settings['gemini_base_url']) }}" required
                            class="neu-field px-3.5 py-2.5 text-sm font-mono {{ $errors->has('gemini_base_url') ? 'neu-field-error' : '' }}">
                        @error('gemini_base_url')
                            <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gemini_timeout" class="block text-xs font-semibold t-muted mb-1.5">Request Timeout (Detik) <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input type="number" name="gemini_timeout" id="gemini_timeout" value="{{ old('gemini_timeout', $settings['gemini_timeout']) }}" min="10" max="300" required
                                class="neu-field px-3.5 py-2.5 text-sm {{ $errors->has('gemini_timeout') ? 'neu-field-error' : '' }}">
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs t-faint">detik</div>
                        </div>
                        @error('gemini_timeout')
                            <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Card 2: Pengaturan Aplikasi & Berkas -->
            <div class="neu-card p-6 sm:p-7 space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b" style="border-color: var(--neu-border)">
                    <div class="neu-icon-tile w-10 h-10 t-brand shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold t-ink">Pengaturan Aplikasi & Batasan Berkas</h2>
                        <p class="text-xs t-muted">Sesuaikan nama brand sistem dan batas kapasitas pengunggahan dokumen PDF praktikum.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- App Name -->
                    <div>
                        <label for="app_name" class="block text-xs font-semibold t-muted mb-1.5">Nama Aplikasi <span class="text-rose-500">*</span></label>
                        <input type="text" name="app_name" id="app_name" value="{{ old('app_name', $settings['app_name']) }}" required
                            class="neu-field px-3.5 py-2.5 text-sm {{ $errors->has('app_name') ? 'neu-field-error' : '' }}">
                        @error('app_name')
                            <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Max Upload Size -->
                    <div>
                        <label for="max_upload_size_mb" class="block text-xs font-semibold t-muted mb-1.5">Batas Ukuran Upload PDF <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input type="number" name="max_upload_size_mb" id="max_upload_size_mb" value="{{ old('max_upload_size_mb', $settings['max_upload_size_mb']) }}" min="1" max="100" required
                                class="neu-field px-3.5 py-2.5 text-sm {{ $errors->has('max_upload_size_mb') ? 'neu-field-error' : '' }}">
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs t-faint font-semibold">MB</div>
                        </div>
                        <p class="text-[11px] t-muted mt-1">Default sistem adalah 15 MB sesuai batas unggahan wajar laporan PDF.</p>
                        @error('max_upload_size_mb')
                            <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button Card -->
            <div class="flex items-center justify-end">
                <button type="submit" class="neu-btn-primary px-6 py-2.5 text-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </form>

        <!-- Card 3: Informasi Lingkungan Server & Runtime -->
        <div class="neu-card p-6 sm:p-7 space-y-4">
            <div class="flex items-center gap-3 pb-3 border-b" style="border-color: var(--neu-border)">
                <div class="neu-icon-tile w-9 h-9 t-brand shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold t-ink">Informasi Lingkungan Sistem (Server Diagnostics)</h2>
                    <p class="text-xs t-muted">Status platform runtime dan dependensi backend saat ini.</p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                <div class="neu-inset p-3">
                    <span class="t-muted block font-medium">PHP Version</span>
                    <span class="t-ink font-bold text-sm font-mono mt-0.5 block">{{ $systemInfo['php_version'] }}</span>
                </div>
                <div class="neu-inset p-3">
                    <span class="t-muted block font-medium">Laravel Framework</span>
                    <span class="t-ink font-bold text-sm font-mono mt-0.5 block">{{ $systemInfo['laravel_version'] }}</span>
                </div>
                <div class="neu-inset p-3">
                    <span class="t-muted block font-medium">Environment</span>
                    <span class="t-ink font-bold text-sm uppercase mt-0.5 block">{{ $systemInfo['environment'] }}</span>
                </div>
                <div class="neu-inset p-3">
                    <span class="t-muted block font-medium">Database Connection</span>
                    <span class="t-ink font-bold text-sm uppercase mt-0.5 block">{{ $systemInfo['database_connection'] }}</span>
                </div>
                <div class="neu-inset p-3">
                    <span class="t-muted block font-medium">Queue Driver</span>
                    <span class="t-ink font-bold text-sm uppercase mt-0.5 block">{{ $systemInfo['queue_connection'] }}</span>
                </div>
                <div class="neu-inset p-3">
                    <span class="t-muted block font-medium">Storage Disk</span>
                    <span class="t-ink font-bold text-sm uppercase mt-0.5 block">{{ $systemInfo['storage_disk'] }}</span>
                </div>
                <div class="neu-inset p-3 col-span-2">
                    <span class="t-muted block font-medium">Server Waktu Lokal</span>
                    <span class="t-ink font-bold text-sm mt-0.5 block">{{ $systemInfo['server_time'] }}</span>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
