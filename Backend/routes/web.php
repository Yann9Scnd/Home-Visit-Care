<?php

use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\PetugasController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Admin & Petugas Blade Pages
|--------------------------------------------------------------------------
| Subdomain: admin.simonik.id / petugas.simonik.id
| Session-based auth (Laravel default)
*/

// ── Auth Routes ──────────────────────────────────────────────
Route::name('auth.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot-password');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink']);

    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('reset-password');
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

// ── Authenticated Routes ─────────────────────────────────────
Route::middleware('auth')->group(function () {

    // ── Redirect / to dashboard based on role ──
    Route::get('/', function () {
        $user = auth()->user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('petugas.dashboard');
    });

    // ── Admin Routes ─────────────────────────────────────────
    Route::middleware('role.web:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/pasien', [AdminController::class, 'pasien'])->name('pasien');
        Route::post('/pasien', [AdminController::class, 'pasien']);
        Route::post('/pasien/update', [AdminController::class, 'pasienUpdate'])->name('pasien-update');
        Route::get('/pasien/{id}', [AdminController::class, 'pasienDetail'])->name('pasien-detail');

        Route::get('/monitoring', [AdminController::class, 'monitoring'])->name('monitoring');
        Route::post('/monitoring', [AdminController::class, 'monitoring']);
        Route::get('/monitoring/{id}/edit', [AdminController::class, 'monitoringEdit'])->name('monitoring-edit');
        Route::post('/monitoring/{id}/update', [AdminController::class, 'monitoringUpdate'])->name('monitoring-update');
        Route::post('/monitoring/delete', [AdminController::class, 'monitoringDelete'])->name('monitoring-delete');

        Route::get('/petugas', [AdminController::class, 'petugas'])->name('petugas');
        Route::post('/petugas', [AdminController::class, 'petugas']);

        Route::get('/jadwal', [AdminController::class, 'jadwal'])->name('jadwal');
        Route::post('/jadwal', [AdminController::class, 'jadwal']);

        Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');

        Route::get('/activity-logs', [AdminController::class, 'activityLogs'])->name('activity-logs');

        Route::get('/konsultasi', [AdminController::class, 'konsultasi'])->name('konsultasi');
        Route::get('/konsultasi/{id}', [AdminController::class, 'konsultasiDetail'])->name('konsultasi-detail');
        Route::post('/konsultasi/{id}/status', [AdminController::class, 'konsultasiStatus'])->name('konsultasi-status');

        Route::get('/dokter', [AdminController::class, 'dokter'])->name('dokter');
        Route::post('/dokter', [AdminController::class, 'dokter']);

        Route::get('/tindak-lanjut', [AdminController::class, 'tindakLanjut'])->name('tindak-lanjut');
        Route::post('/tindak-lanjut/status', [AdminController::class, 'tindakLanjutStatus'])->name('tindak-lanjut-status');

        Route::get('/peta-pasien', [AdminController::class, 'petaPasien'])->name('peta-pasien');
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::post('/profile', [AdminController::class, 'profile']);
    });

    // ── Petugas Routes ───────────────────────────────────────
    Route::middleware('role.web:petugas')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');

        Route::get('/pasien', [PetugasController::class, 'pasien'])->name('pasien');
        Route::post('/pasien/update', [PetugasController::class, 'pasienUpdate'])->name('pasien-update');
        Route::post('/pasien/delete', [PetugasController::class, 'pasienDelete'])->name('pasien-delete');

        Route::get('/monitoring', [PetugasController::class, 'monitoring'])->name('monitoring');
        Route::post('/monitoring', [PetugasController::class, 'monitoring']);
        Route::get('/monitoring/{id}/edit', [PetugasController::class, 'monitoringEdit'])->name('monitoring-edit');
        Route::post('/monitoring/{id}/update', [PetugasController::class, 'monitoringUpdate'])->name('monitoring-update');

        Route::get('/riwayat', [PetugasController::class, 'riwayat'])->name('riwayat');
        Route::post('/monitoring/delete', [PetugasController::class, 'monitoringDelete'])->name('monitoring-delete');

        Route::get('/jadwal', [PetugasController::class, 'jadwal'])->name('jadwal');

        Route::get('/notifikasi', [PetugasController::class, 'notifikasi'])->name('notifikasi');
        Route::post('/notifikasi', [PetugasController::class, 'notifikasi']);

        Route::get('/profile', [PetugasController::class, 'profile'])->name('profile');
        Route::post('/profile', [PetugasController::class, 'profile']);

        Route::get('/dokumen/{pasienId}', [PetugasController::class, 'dokumen'])->name('dokumen');
        Route::post('/dokumen/{pasienId}', [PetugasController::class, 'dokumen']);
        Route::post('/dokumen/hapus', [PetugasController::class, 'dokumenHapus'])->name('dokumen.hapus');

        Route::get('/tindak-lanjut', [PetugasController::class, 'tindakLanjut'])->name('tindak-lanjut');
        Route::post('/tindak-lanjut/status', [PetugasController::class, 'tindakLanjutStatus'])->name('tindak-lanjut-status');

        Route::get('/peta-pasien', [PetugasController::class, 'petaPasien'])->name('peta-pasien');
    });
});
