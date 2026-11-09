<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - LAPRAK Checker
|--------------------------------------------------------------------------
*/

// Redirect root ke dashboard atau login
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Guest Routes (Autentikasi)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Utama Analitik & Evaluasi
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Riwayat Pemeriksaan Laporan Praktikum
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');

    // Manajemen dan Pengunggahan Laporan Praktikum PDF
    Route::get('/reports/upload', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports/upload', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{report}', [EvaluationController::class, 'show'])->name('reports.show');
    Route::match(['get', 'post'], '/reports/{report}/analyze', [EvaluationController::class, 'analyze'])->name('evaluations.analyze');
    Route::get('/reports/{report}/download', [ReportController::class, 'download'])->name('reports.download');
    Route::get('/reports/{report}/export-pdf', [EvaluationController::class, 'exportPdf'])->name('evaluations.export');
    Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');

    // Profile & Password Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Admin Restricted Routes: Manajemen Pengguna & Pengaturan Sistem
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/settings-test', function () {
                return response()->json(['message' => 'Akses Admin Berhasil Diberikan']);
            })->name('settings.test');
        });
    });
});
