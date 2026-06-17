<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Monitoring;
use App\Models\Pasien;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function monitoringPasien(Request $request)
    {
        $query = Monitoring::with(['pasien', 'petugas']);

        if ($request->filled('pasien_id')) {
            $query->where('pasien_id', $request->pasien_id);
        }

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal_monitoring', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_monitoring', '<=', $request->tanggal_akhir);
        }

        $data = $query->orderBy('tanggal_monitoring', 'desc')->paginate(20);

        return response()->json([
            'status' => 'success',
            'data'   => $data,
        ], 200);
    }

    public function statusPasien()
    {
        $pasien = Pasien::withCount([
            'monitorings as status_terakhir' => function ($q) {
                $q->select('status')
                  ->orderBy('tanggal_monitoring', 'desc')
                  ->limit(1);
            },
        ])->get();

        $data = $pasien->map(function ($p) {
            return [
                'id'             => $p->id,
                'kode_pasien'    => $p->kode_pasien,
                'nama_pasien'    => $p->nama_pasien,
                'kategori'       => $p->kategori_pasien,
                'status_terakhir' => $p->statusTerakhir(),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data'   => $data,
        ], 200);
    }
}
