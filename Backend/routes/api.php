<?php

use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DokumenController;
use App\Http\Controllers\Api\ExportController;
use App\Http\Controllers\Api\JadwalController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\MonitoringController;
use App\Http\Controllers\Api\PasienController;
use App\Http\Controllers\Api\PetugasController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:3,1');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:3,1');
Route::get('/public/stats', [DashboardController::class, 'publicStats']);
Route::post('/pasien/register', [PasienController::class, 'register'])->middleware('throttle:3,1');
Route::get('/pasien/search', [PasienController::class, 'search']);
Route::get('/pasien/{kode_pasien}/monitoring', [PasienController::class, 'monitoringByKodePasien']);
Route::post('/konsultasi', [App\Http\Controllers\Api\KonsultasiController::class, 'store'])->middleware('throttle:3,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/petugas', [DashboardController::class, 'petugasStats']);

    // Pasien: read for all auth, write for admin only
    Route::get('/pasien', [PasienController::class, 'index']);
    Route::get('/pasien/{pasien}', [PasienController::class, 'show']);
    Route::post('/pasien', [PasienController::class, 'store'])->middleware('role:admin');
    Route::put('/pasien/{pasien}', [PasienController::class, 'update'])->middleware('role:admin');
    Route::delete('/pasien/{pasien}', [PasienController::class, 'destroy'])->middleware('role:admin');

    // Petugas: admin only
    Route::apiResource('/petugas', PetugasController::class)->middleware('role:admin');

    // Jadwal: admin only
    Route::apiResource('/jadwal', JadwalController::class)->middleware('role:admin');

    // Monitoring: both admin and petugas
    Route::apiResource('/monitoring', MonitoringController::class);
    Route::get('/monitoring/status/{status}', [MonitoringController::class, 'filterByStatus']);

    // Laporan: admin only
    Route::get('/laporan/monitoring', [LaporanController::class, 'monitoringPasien'])->middleware('role:admin');
    Route::get('/laporan/status-pasien', [LaporanController::class, 'statusPasien'])->middleware('role:admin');

    // Dokumen: admin & petugas
    Route::get('/dokumen/pasien/{pasienId}', [DokumenController::class, 'index']);
    Route::post('/dokumen/pasien/{pasienId}', [DokumenController::class, 'store']);
    Route::delete('/dokumen/{id}', [DokumenController::class, 'destroy']);

    // Export: admin only
    Route::get('/export/monitoring-pdf', [ExportController::class, 'monitoringPDF'])->middleware('role:admin');
    Route::get('/export/pasien-pdf', [ExportController::class, 'pasienPDF'])->middleware('role:admin');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);

    // Activity Log: admin only
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->middleware('role:admin');

    // Konsultasi: admin only
    Route::get('/konsultasi', [App\Http\Controllers\Api\KonsultasiController::class, 'index'])->middleware('role:admin');
    Route::get('/konsultasi/{id}', [App\Http\Controllers\Api\KonsultasiController::class, 'show'])->middleware('role:admin');
    Route::patch('/konsultasi/{id}', [App\Http\Controllers\Api\KonsultasiController::class, 'update'])->middleware('role:admin');
});
