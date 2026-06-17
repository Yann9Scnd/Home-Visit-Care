<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\JadwalController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\MonitoringController;
use App\Http\Controllers\Api\PasienController;
use App\Http\Controllers\Api\PetugasController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::get('/pasien/search', [PasienController::class, 'search']);
Route::get('/pasien/{kode_pasien}/monitoring', [PasienController::class, 'monitoringByKodePasien']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::apiResource('/pasien', PasienController::class)->except(['show']);
    Route::get('/pasien/{pasien}', [PasienController::class, 'show']);

    Route::apiResource('/jadwal', JadwalController::class);

    Route::apiResource('/petugas', PetugasController::class);

    Route::apiResource('/monitoring', MonitoringController::class);
    Route::get('/monitoring/status/{status}', [MonitoringController::class, 'filterByStatus']);

    Route::get('/laporan/monitoring', [LaporanController::class, 'monitoringPasien']);
    Route::get('/laporan/status-pasien', [LaporanController::class, 'statusPasien']);
});
