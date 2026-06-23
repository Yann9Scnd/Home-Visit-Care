<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Monitoring;
use App\Models\Pasien;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function monitoringPDF()
    {
        $status = request()->query('status');
        $query = Monitoring::with(['pasien', 'petugas'])
            ->orderBy('tanggal_monitoring', 'desc');

        if ($status && in_array($status, ['stabil', 'perlu_kontrol', 'perlu_rujukan'])) {
            $query->where('status', $status);
        }

        $monitoring = $query->get();

        $pdf = Pdf::loadView('exports.monitoring', [
            'monitoring' => $monitoring,
            'date' => now()->format('d/m/Y H:i'),
        ]);

        return $pdf->download('laporan-monitoring-' . date('Ymd') . '.pdf');
    }

    public function pasienPDF()
    {
        $pasien = Pasien::with('monitorings')->orderBy('nama_pasien')->get();

        $pdf = Pdf::loadView('exports.pasien', [
            'pasien' => $pasien,
            'date' => now()->format('d/m/Y H:i'),
        ]);

        return $pdf->download('laporan-pasien-' . date('Ymd') . '.pdf');
    }
}
