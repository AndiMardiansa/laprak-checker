<x-dynamic-component :component="'layouts.app'" title="Unggah Laporan Praktikum" subtitle="Unggah berkas PDF laporan praktikum untuk dinilai otomatis oleh Gemini AI">
    <div class="max-w-4xl mx-auto space-y-8" x-data="{
        dragOver: false,
        file: null,
        fileName: '',
        fileSize: '',
        errorMessage: '',
        maxSizeMb: {{ $maxSizeMb }},

        handleDrop(e) {
            this.dragOver = false;
            const droppedFiles = e.dataTransfer.files;
            if (droppedFiles.length > 0) {
                this.validateAndSetFile(droppedFiles[0]);
            }
        },

        handleFileSelect(e) {
            const selectedFiles = e.target.files;
            if (selectedFiles.length > 0) {
                this.validateAndSetFile(selectedFiles[0]);
            }
        },

        validateAndSetFile(fileObj) {
            this.errorMessage = '';
            if (fileObj.type !== 'application/pdf' && !fileObj.name.toLowerCase().endsWith('.pdf')) {
                this.errorMessage = 'Format file tidak valid. Harap pilih dokumen berformat PDF (.pdf).';
                this.file = null;
                return;
            }

            const sizeInMb = fileObj.size / (1024 * 1024);
            if (sizeInMb > this.maxSizeMb) {
                this.errorMessage = `Ukuran file (${sizeInMb.toFixed(2)} MB) melebihi batas maksimal ${this.maxSizeMb} MB.`;
                this.file = null;
                return;
            }

            this.file = fileObj;
            this.fileName = fileObj.name;
            this.fileSize = sizeInMb < 1 ? (fileObj.size / 1024).toFixed(1) + ' KB' : sizeInMb.toFixed(2) + ' MB';
            this.$refs.fileInput.files = this.createFileList(fileObj);
        },

        createFileList(file) {
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            return dataTransfer.files;
        },

        removeFile() {
            this.file = null;
            this.fileName = '';
            this.fileSize = '';
            this.errorMessage = '';
            this.$refs.fileInput.value = '';
        }
    }">
        <!-- Header Info Card -->
        <div class="bg-indigo-900 rounded-3xl p-5 sm:p-8 text-white shadow-md shadow-indigo-950/10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5 sm:gap-6">
            <div class="max-w-xl min-w-0">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-200 border border-indigo-400/30 mb-2">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Pedoman Unggah Dokumen
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Pemeriksaan Laporan Otomatis</h2>
                <p class="text-xs sm:text-sm text-indigo-100/80 mt-1.5 leading-relaxed">
                    Sistem akan memindai teks, tabel, diagram UML, dan cuplikan screenshot hasil praktikum mahasiswa menggunakan 4 kriteria rubrik akademik terstandar.
                </p>
            </div>
            <div class="bg-indigo-800/80 border border-indigo-700/60 rounded-2xl p-4 text-center shrink-0 w-full sm:w-auto">
                <span class="text-xs text-indigo-200 block font-medium">Batas Maksimal Berkas</span>
                <span class="text-2xl font-extrabold text-white mt-0.5 block">{{ $maxSizeMb }} MB</span>
                <span class="text-[10px] text-indigo-300 block">Format khusus *.pdf</span>
            </div>
        </div>

        <!-- Form Upload Card -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-5 sm:p-10">
            <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ submitting: false }" @submit="submitting = true">
                @csrf

                <!-- Custom Client-Side Error Notification -->
                <div x-show="errorMessage" x-cloak class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span x-text="errorMessage"></span>
                </div>

                <!-- Drag & Drop Area -->
                <div>
                    <label class="block text-sm font-bold text-slate-900 mb-2">
                        Pilih Berkas Laporan Praktikum <span class="text-rose-500">*</span>
                    </label>

                    <div
                        @dragover.prevent="dragOver = true"
                        @dragleave.prevent="dragOver = false"
                        @drop.prevent="handleDrop($event)"
                        :class="dragOver ? 'border-indigo-600 bg-indigo-50/60 ring-4 ring-indigo-50' : 'border-slate-300 hover:border-indigo-400 bg-slate-50/50 hover:bg-slate-50'"
                        class="relative border-2 border-dashed rounded-3xl p-8 sm:p-12 text-center transition duration-200 cursor-pointer flex flex-col items-center justify-center">

                        <!-- Hidden File Input -->
                        <input type="file" name="report_file" id="report_file" accept=".pdf,application/pdf"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                            x-ref="fileInput"
                            @change="handleFileSelect($event)" required>

                        <!-- Empty State Icon -->
                        <div x-show="!file" class="flex flex-col items-center">
                            <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4 shadow-xs">
                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-slate-800">Tarik dan letakkan berkas PDF di sini</h3>
                            <p class="text-xs text-slate-500 mt-1">atau <span class="text-indigo-600 font-bold hover:underline">klik untuk memilih dari komputer</span></p>
                            <p class="text-[11px] text-slate-400 mt-3 font-medium">Maksimal {{ $maxSizeMb }} MB &bull; Dokumen digital atau hasil scan PDF</p>
                        </div>

                        <!-- Selected File State -->
                        <div x-show="file" x-cloak class="flex flex-col sm:flex-row items-center gap-4 bg-white p-4 rounded-2xl border border-indigo-200 shadow-sm w-full max-w-lg z-10" @click.stop>
                            <div class="w-12 h-12 rounded-xl bg-indigo-600 text-white flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0 text-left">
                                <p class="text-sm font-bold text-slate-900 truncate" x-text="fileName"></p>
                                <p class="text-xs text-slate-500" x-text="fileSize"></p>
                            </div>
                            <button type="button" @click.stop="removeFile()" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Berkas">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Optional Metadata Accordion / Fields -->
                <div class="border-t border-slate-100 pt-6" x-data="{ showMetadata: false }">
                    <button type="button" @click="showMetadata = !showMetadata" class="flex items-center justify-between w-full text-left text-sm font-bold text-slate-700 hover:text-indigo-600 transition">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Informasi Tambahan (Opsional — Dideteksi Otomatis Jika Kosong)
                        </span>
                        <svg class="w-4 h-4 transform transition-transform duration-200" :class="showMetadata ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="showMetadata" x-cloak class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <label for="student_name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Mahasiswa</label>
                            <input type="text" id="student_name" name="student_name" value="{{ old('student_name') }}"
                                class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition"
                                placeholder="Contoh: Muhammad Farhan">
                        </div>

                        <div>
                            <label for="nim" class="block text-xs font-semibold text-slate-700 mb-1">NIM / NPM</label>
                            <input type="text" id="nim" name="nim" value="{{ old('nim') }}"
                                class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition"
                                placeholder="Contoh: 20210801045">
                        </div>

                        <div>
                            <label for="course" class="block text-xs font-semibold text-slate-700 mb-1">Mata Kuliah</label>
                            <input type="text" id="course" name="course" value="{{ old('course') }}"
                                class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition"
                                placeholder="Contoh: Pemrograman Berorientasi Objek">
                        </div>

                        <div>
                            <label for="topic" class="block text-xs font-semibold text-slate-700 mb-1">Topik / Modul Praktikum</label>
                            <input type="text" id="topic" name="topic" value="{{ old('topic') }}"
                                class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition"
                                placeholder="Contoh: Modul 4 Polimorfisme">
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 border-t border-slate-100">
                    <a href="{{ route('dashboard') }}" class="w-full sm:w-auto text-center px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                        Batal
                    </a>
                    <button type="submit" :disabled="!file || submitting"
                        class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed shadow-md shadow-indigo-600/20 transition">
                        <svg x-show="submitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" style="display: none;">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span x-text="submitting ? 'Mengunggah & Mengekstrak...' : 'Mulai Analisis Laporan'"></span>
                    </button>
                </div>
            </form>
        </div>

        <!-- 4 Criteria Rubric Information Cards -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs">
            <h3 class="text-base font-bold text-slate-900 mb-1">Standar Rubrik Evaluasi LAPRAK</h3>
            <p class="text-xs text-slate-500 mb-6">Aplikasi menilai laporan menggunakan 4 parameter utama dengan rentang skor 0–5 per kriteria:</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div class="flex items-center gap-2 font-bold text-slate-900 mb-1.5">
                        <span class="w-6 h-6 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs">A</span>
                        <span>Kelengkapan Komponen (Maks: 5)</span>
                    </div>
                    <p class="text-slate-600 text-[11px] leading-relaxed">
                        Memeriksa ketersediaan Pre Test, Hasil Praktikum (Implementasi/Screenshot, Analisis; Alat & Bahan serta Langkah Kerja bersifat opsional), dan Post Test.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div class="flex items-center gap-2 font-bold text-slate-900 mb-1.5">
                        <span class="w-6 h-6 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xs">B</span>
                        <span>Kualitas Penulisan Hasil (Maks: 5)</span>
                    </div>
                    <p class="text-slate-600 text-[11px] leading-relaxed">
                        Memeriksa alur urutan penyajian langkah kerja, kesesuaian screenshot program dengan penjelasan, serta keterangan/caption gambar.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div class="flex items-center gap-2 font-bold text-slate-900 mb-1.5">
                        <span class="w-6 h-6 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs">C</span>
                        <span>Ulasan/Refleksi Praktikum (Maks: 5)</span>
                    </div>
                    <p class="text-slate-600 text-[11px] leading-relaxed">
                        Mengevaluasi ulasan pemahaman materi, kendala teknis saat praktikum, solusi pemecahan masalah, dan kesimpulan pembelajaran.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div class="flex items-center gap-2 font-bold text-slate-900 mb-1.5">
                        <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs">D</span>
                        <span>Kerapian Penulisan (Maks: 5)</span>
                    </div>
                    <p class="text-slate-600 text-[11px] leading-relaxed">
                        Konsistensi margin, format font, penomoran halaman, penomoran tabel/gambar, dan kesesuaian format dokumen akademik.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-dynamic-component>
