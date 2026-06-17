<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Monitoring;
use App\Models\Pasien;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPasien = Pasien::count();
        $monitoringHariIni = Monitoring::whereDate('tanggal_monitoring', today())->count();
        $perluKontrol = Monitoring::where('status', 'perlu_kontrol')
            ->whereDate('tanggal_monitoring', today())
            ->count();
        $perluRujukan = Monitoring::where('status', 'perlu_rujukan')
            ->whereDate('tanggal_monitoring', today())
            ->count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_pasien' => $totalPasien,
                'monitoring_hari_ini' => $monitoringHariIni,
                'pasien_perlu_kontrol' => $perluKontrol,
                'pasien_perlu_rujukan' => $perluRujukan,
            ],
        ], 200);
    }
}
