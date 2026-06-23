<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Monitoring;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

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

        $monitoringBulanIni = Monitoring::whereMonth('tanggal_monitoring', date('m'))
            ->whereYear('tanggal_monitoring', date('Y'))
            ->count();

        $totalStabil = Monitoring::where('status', 'stabil')
            ->whereDate('tanggal_monitoring', today())
            ->count();

        $topPetugas = User::where('role', 'petugas')
            ->withCount(['monitorings as monitoring_count' => function ($q) {
                $q->whereMonth('tanggal_monitoring', date('m'))
                  ->whereYear('tanggal_monitoring', date('Y'));
            }])
            ->orderByDesc('monitoring_count')
            ->limit(5)
            ->get(['id', 'name']);

        $kategoriDistribution = Pasien::select('kategori_pasien', DB::raw('count(*) as total'))
            ->groupBy('kategori_pasien')
            ->get();

        $dateFn = App::environment('testing')
            ? "strftime('%%Y-%%m', tanggal_monitoring)"
            : "DATE_FORMAT(tanggal_monitoring, '%Y-%m')";
        $monthlyData = Monitoring::selectRaw("{$dateFn} as bulan, count(*) as total")
            ->whereYear('tanggal_monitoring', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_pasien' => $totalPasien,
                'monitoring_hari_ini' => $monitoringHariIni,
                'monitoring_bulan_ini' => $monitoringBulanIni,
                'pasien_stabil' => $totalStabil,
                'pasien_perlu_kontrol' => $perluKontrol,
                'pasien_perlu_rujukan' => $perluRujukan,
                'top_petugas' => $topPetugas,
                'kategori_distribution' => $kategoriDistribution,
                'monthly_data' => $monthlyData,
            ],
        ], 200);
    }

    /**
     * Public stats for landing page (no auth required)
     */
    public function publicStats()
    {
        $totalPasien = Pasien::count();
        $monitoringBulanIni = Monitoring::whereMonth('tanggal_monitoring', date('m'))
            ->whereYear('tanggal_monitoring', date('Y'))
            ->count();
        $totalMonitoring = Monitoring::count();
        $stabilCount = Monitoring::where('status', 'stabil')->count();
        $total = Monitoring::count();
        $stabilPercent = $total > 0 ? round(($stabilCount / $total) * 100) : 0;
        $perluKontrolCount = Monitoring::where('status', 'perlu_kontrol')->count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_pasien' => $totalPasien,
                'monitoring_bulan_ini' => $monitoringBulanIni,
                'persentase_stabil' => $stabilPercent,
                'pasien_perlu_kontrol' => $perluKontrolCount,
            ],
        ], 200);
    }

    /**
     * Petugas-specific dashboard stats
     */
    public function petugasStats()
    {
        $userId = request()->user()->id;

        $kunjunganHariIni = Jadwal::where('petugas_id', $userId)
            ->whereDate('tanggal_kunjungan', today())
            ->count();

        $pasienDitangani = Monitoring::where('petugas_id', $userId)
            ->distinct('pasien_id')
            ->count('pasien_id');

        $jadwalTersisa = Jadwal::where('petugas_id', $userId)
            ->where('status', 'terjadwal')
            ->whereDate('tanggal_kunjungan', '>=', today())
            ->count();

        $nextVisit = Jadwal::with('pasien')
            ->where('petugas_id', $userId)
            ->where('status', 'terjadwal')
            ->whereDate('tanggal_kunjungan', '>=', today())
            ->orderBy('tanggal_kunjungan', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->first();

        return response()->json([
            'status' => 'success',
            'data' => [
                'kunjungan_hari_ini' => $kunjunganHariIni,
                'pasien_ditangani' => $pasienDitangani,
                'jadwal_tersisa' => $jadwalTersisa,
                'next_visit' => $nextVisit,
            ],
        ], 200);
    }
}
