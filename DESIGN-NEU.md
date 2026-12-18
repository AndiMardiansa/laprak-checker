# LAPRAK Checker — Neumorphic Redesign (soft blue)

Status: **Putaran 2 sudah di-push ke GitHub (commit `2fc0a31`), deploy ke InfinityFree
MENUNGGU upload zip `laprak-checker-neu-deploy2.zip` (14 file).** Putaran 1 (commit
`6696bb8`) sudah live di InfinityFree.

Preview untuk Anca: lihat artifact space `preview-redesign-laprak-checker` (login + dashboard + pilih logo).

## Gaya (dari foto referensi Anca)

- Neumorphism biru-putih lembut: latar `#E9EEF9`, permukaan `#EDF1FB`, bayangan
  outset/inset biru-abu lembut, tanpa border keras.
- Satu font: Plus Jakarta Sans (sudah dipakai aplikasi).
- Satu biru utama: `#2563eb` → `#1d4ed8` (gradien tombol biru-ke-biru, BUKAN ungu-ke-biru).
  Indigo lama (`#4f46e5`) diganti biru di semua halaman.
- Bentuk: input + tombol = pil (rounded penuh), kartu = rounded 24px, ikon = tile lembut.
- Logo baru: dokumen laporan + lencana centang gradien biru dalam tile neumorphic —
  inline SVG, dipakai di login dan sidebar. Nama tetap "LAPRAK.Checker". (Revisi
  18 Des 2026: menggantikan logo api/flame. Tiga konsep logo ada di bawah; yang
  aktif saat ini adalah Konsep A. Untuk ganti konsep, tukar blok `<svg>` logo di
  `resources/views/auth/login.blade.php` dan `resources/views/layouts/app.blade.php`
  dengan varian di bawah — jaga `id` gradien tetap unik per file.)
- Mode gelap: tombol bulan seperti di foto (pojok kanan login, topbar di dalam aplikasi),
  tersimpan di localStorage, diterapkan sebelum halaman digambar.
- Copy tetap Bahasa Indonesia, semua route/fungsi/Alpine/Chart.js tidak diubah.
  Tidak ada perubahan backend sama sekali (murni Blade + CSS).

## Sistem desain

Semua token ada di `resources/css/app.css` (`:root` + `.dark`), lalu dipakai lewat kelas
komponen: `.neu-card`, `.neu-card-sm`, `.neu-inset`, `.neu-inset-pill`, `.neu-input`,
`.neu-field`, `.neu-btn-primary` (tombol gradien biru), `.neu-btn`, `.neu-icon-btn`,
`.neu-nav-item` / `.neu-nav-item-active`, `.neu-pill` / `.neu-pill-active`,
`.neu-icon-tile`, `.neu-logo-tile`, `.neu-divider`, `.neu-divide`, `.neu-drop-active`,
`.neu-check`, `.neu-eye`, `.t-ink`, `.t-muted`, `.t-faint`, `.t-brand`, `.bg-brand-soft`.
Kelas badge/status dinamis dari backend (`status_badge`, `category_badge`,
`progress_bar_color`) sengaja TIDAK diubah.

## File yang diubah (working copy `~/workspace/laprak-checker-redesign/`, HEAD 9f1ee08)

- `resources/css/app.css` — token + semua kelas `.neu-*` + dark mode + focus/reduced-motion.
- `resources/views/layouts/auth.blade.php` — latar blob lembut + tombol mode gelap.
- `resources/views/auth/login.blade.php` — login neumorphic penuh (lihat preview).
- `resources/views/layouts/app.blade.php` — sidebar/topbar neumorphic + tombol mode gelap.
- `resources/views/dashboard/index.blade.php` — hero, kartu KPI, grafik, tabel, aktivitas.
- `resources/views/history/index.blade.php` — pil status, filter, tabel.
- `resources/views/evaluations/show.blade.php` — kartu nilai gradien biru, rubrik, rekomendasi.
- `resources/views/reports/create.blade.php` — panel info, dropzone inset, rubrik.

Tidak diubah: `welcome.blade.php` (halaman default Laravel, aplikasi redirect ke /login),
semua controller/route/model/JS.

## Putaran 2 — sidebar + semua halaman (18 Des 2026)

**Kenapa sidebar sempat ketinggalan (dua layout):** aplikasi ini punya DUA layout
app/auth — `resources/views/layouts/*` (dipakai `@extends`, ternyata TIDAK dipakai
halaman mana pun) dan `resources/views/components/layouts/*` (dipakai semua halaman
lewat `<x-dynamic-component :component="'layouts.app'">` / `<x-layouts.app>`).
Putaran 1 hanya merombak `layouts/*`, jadi sidebar/topbar live tetap desain lama.
Putaran 2 merombak `components/layouts/*` dengan skin yang sama (struktur dipertahankan:
slot title/subtitle, route menu, `@if(auth()->user()->isAdmin())`, drawer mobile Alpine),
plus semua halaman yang belum tersentuh.

File tambahan yang diubah (putaran 2):
- `resources/views/components/layouts/app.blade.php` — sidebar/topbar neumorphic
  (logo A, nav `.neu-nav-item`, tombol mode gelap, kartu profil inset). Struktur asli
  dipertahankan: slot `$title`/`$subtitle`, semua route menu, kondisional admin,
  drawer mobile (link drawer users/settings tetap `route()` langsung, bukan `Route::has`).
- `resources/views/components/layouts/auth.blade.php` — dipakai semua halaman auth
  (`login.blade.php` via `<x-dynamic-component>`): blob lembut + tombol mode gelap,
  sama seperti `layouts/auth.blade.php`.
- `resources/views/users/index.blade.php` — filter + tabel neumorphic, pil peran
  (admin biru brand, dosen biru, asisten emerald).
- `resources/views/users/create.blade.php`, `resources/views/users/edit.blade.php` —
  form neumorphic (`.neu-field`, error `.neu-field-error`), tombol pil.
- `resources/views/settings/index.blade.php` — kartu Gemini, aplikasi, diagnostik
  server neumorphic.
- `resources/views/profile/edit.blade.php` — kartu akun + form profil/password neumorphic.
- `resources/views/evaluations/pdf.blade.php` — template PDF (dompdf, TIDAK pakai
  class neu/shadow): hanya aksen indigo diganti biru brand (`#1e1b4b→#172554`,
  `#312e81→#1e40af`, `#4338ca→#2563eb`, `#3730a3→#1d4ed8`, `#f5f3ff→#eff6ff`,
  `#e0e7ff→#dbeafe`, `#c7d2fe→#bfdbfe`), struktur tidak berubah.
- `resources/css/app.css` — tambahan kecil: `.neu-field-error` (outline rose untuk
  input yang gagal validasi; `border-rose-400` tidak bisa tampil di `.neu-field`
  yang tanpa border).

Setelah putaran 2, TIDAK ada lagi halaman yang memakai desain lama — kecuali
`welcome.blade.php` (tidak dipakai aplikasi). `resources/views/layouts/*` tetap ada
dan sudah neumorphic juga (tidak dipakai halaman mana pun, tapi konsisten).

## Yang sengaja TIDAK ada

- **Tidak ada link "Lupa password?" di login.** Aplikasi TIDAK punya fitur lupa
  password (tidak ada route-nya; diverifikasi 18 Des 2026). Menambah link mati akan
  jadi dead link. Kalau Anca mau fitur itu, perlu dibangun dulu di backend
  (route + mail reset password Laravel) — keputusan terpisah.
- Tidak ada tombol sosial (Google/Discord/Facebook) seperti di foto — aplikasinya
  tidak punya login sosial; yang di foto itu gaya gaming, tidak berlaku di sini.

## Deploy (kalau Anca setuju, BELUM dilakukan)

1. `npm run build` (Vite meng-compile `app.css` baru + Tailwind).
2. Commit + push ke `AndiMardiansa/laprak-checker` (main).
3. Upload hasil build ke InfinityFree (`public/build` + file Blade yang diubah),
   atau git pull kalau nanti ada deploy via repo.
4. Cek di HP: login, dashboard, unggah, detail evaluasi, mode gelap.

## Catatan verifikasi

- Struktur Blade dicek: semua `@if/@endif`, `@foreach/@endforeach`,
  `@forelse/@empty/@endforelse` seimbang; tidak ada lagi class `indigo` / kartu
  `bg-white` / `border-slate-200` di halaman yang diubah.
- TIDAK dijalankan: tidak ada `php artisan`, `npm run build`, atau test server
  (clone gagal execution-risk check di VM ini) — jadi tampilan akhir di Laravel
  tetap perlu dicek setelah build + deploy.

## Logo — tiga konsep (revisi 18 Des 2026, ganti flame)

Semua konsep: inline SVG `viewBox="0 0 64 64"`, gradien biru yang sama
(`#1d4ed8 → #2563eb → #7db4ff`), tile neumorphic `.neu-logo-tile`, terbaca di
ukuran besar (login, `w-14 h-14`) dan kecil (sidebar, `w-7 h-7`), terang + gelap.

### Konsep A — Dokumen + centang ✅ AKTIF di working copy
Laporan praktikum yang sudah terverifikasi. Paling bermakna untuk report checker.
```html
<svg viewBox="0 0 64 64" fill="none" aria-hidden="true">
    <defs>
        <linearGradient id="logoDoc" x1="16" y1="8" x2="48" y2="56" gradientUnits="userSpaceOnUse">
            <stop stop-color="#1d4ed8" />
            <stop offset="0.55" stop-color="#2563eb" />
            <stop offset="1" stop-color="#7db4ff" />
        </linearGradient>
    </defs>
    <path fill="url(#logoDoc)" d="M20 6h16l12 12v36a6 6 0 0 1-6 6H20a6 6 0 0 1-6-6V12a6 6 0 0 1 6-6Z" />
    <path fill="#dbe7fd" d="M36 6l12 12h-6a6 6 0 0 1-6-6V6Z" />
    <rect x="20" y="24" width="16" height="3.5" rx="1.75" fill="#dbe7fd" />
    <rect x="20" y="32" width="22" height="3.5" rx="1.75" fill="#dbe7fd" opacity="0.8" />
    <rect x="20" y="40" width="12" height="3.5" rx="1.75" fill="#dbe7fd" opacity="0.6" />
    <circle cx="45" cy="45" r="11.5" fill="#1d4ed8" stroke="#ffffff" stroke-width="3" />
    <path d="M39.5 45l4 4 8-8" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" />
</svg>
```

### Konsep B — Centang + swoosh
Evaluasi AI yang cepat dan tegas. Centang tebal dengan sapuan mengalir di bawahnya.
```html
<svg viewBox="0 0 64 64" fill="none" aria-hidden="true">
    <defs>
        <linearGradient id="logoCheck" x1="12" y1="50" x2="52" y2="14" gradientUnits="userSpaceOnUse">
            <stop stop-color="#1d4ed8" />
            <stop offset="0.55" stop-color="#2563eb" />
            <stop offset="1" stop-color="#7db4ff" />
        </linearGradient>
    </defs>
    <path d="M11 47c12 9 28 9 42-4" stroke="url(#logoCheck)" stroke-width="6" stroke-linecap="round" opacity="0.4" />
    <path d="M14 32l10 10 26-28" stroke="url(#logoCheck)" stroke-width="8.5" stroke-linecap="round" stroke-linejoin="round" />
    <circle cx="53" cy="43" r="3" fill="#2563eb" />
</svg>
```

### Konsep C — Monogram "L" + lencana centang
Huruf L (LAPRAK) yang tebal dengan lencana centang di sudutnya. Paling ringkas dan
paling kuat di ukuran kecil.
```html
<svg viewBox="0 0 64 64" fill="none" aria-hidden="true">
    <defs>
        <linearGradient id="logoL" x1="18" y1="10" x2="46" y2="54" gradientUnits="userSpaceOnUse">
            <stop stop-color="#1d4ed8" />
            <stop offset="0.55" stop-color="#2563eb" />
            <stop offset="1" stop-color="#7db4ff" />
        </linearGradient>
    </defs>
    <path fill="url(#logoL)" d="M20 10h11v31h17v11H20V10Z" />
    <circle cx="46" cy="44" r="10" fill="#1d4ed8" stroke="#ffffff" stroke-width="3" />
    <path d="M41 44l3.5 3.5 7-7" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
</svg>
```

## Putaran 3 — Perbaikan overflow nama file di mobile (18 Des 2026)

Bug (laporan Anca, screenshot iPhone, halaman Unggah Laporan): nama file panjang
tanpa spasi (mis. `Pert10_060_A_Mardiansa_SData_Selasa_10.00-11.30_Devina.pdf`)
meluber ke kanan keluar dari kartu dropzone di layar 390px.

Penyebab: kartu file terpilih di `resources/views/reports/create.blade.php` memakai
`flex flex-col sm:flex-row items-center`; di mobile (arah kolom) `flex-1`/`min-w-0`
tidak membatasi lebar sumbu silang (horizontal), jadi wadah nama file mengembang
selebar isi (nama file utuh) dan `truncate` pada `<p>` tidak bisa memotong karena
induknya sendiri selebar teks.

Perbaikan (`resources/views/reports/create.blade.php`, hanya class tampilan):
- Kartu file terpilih: tambah `min-w-0 overflow-hidden`.
- Wadah teks: tambah `w-full max-w-full overflow-hidden` (tetap `flex-1 min-w-0`).
- Nama file: `truncate` → `break-all line-clamp-2` (nama panjang pecah baris,
  maksimal 2 baris, tetap di dalam kartu).
- Tombol hapus (trash): tambah `shrink-0`.

Pemeriksaan tempat lain: nama file di Riwayat (`break-all`, induk `min-w-0`),
detail evaluasi (`break-all` pada `h2` blok), dashboard (`truncate` di dalam
`min-w-0` pada baris flex), dan tabel pengguna (`truncate` di dalam `min-w-0`)
sudah terkungkung dengan benar — tidak diubah.
