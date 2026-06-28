<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Konsultasi;
use App\Models\Pasien;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pasien'       => 'required|string|max:200',
            'nik_dummy'         => 'required|string|size:16|unique:pasiens,nik_dummy',
            'nomor_hp_keluarga' => 'required|string|max:20',
            'alamat'            => 'nullable|string',
            'tanggal_lahir'     => 'nullable|date',
            'kategori_pasien'   => 'required|in:lansia,hipertensi,diabetes,post_stroke,hamil,anak,bayi,lainnya',
            'pesan'             => 'required|string|min:10',
        ]);

        $validated['kode_pasien'] = 'REG-' . strtoupper(substr(uniqid(), -6));
        $pasien = Pasien::create($validated);

        $konsultasi = Konsultasi::create([
            'pasien_id' => $pasien->id,
            'pesan'     => $validated['pesan'],
            'status'    => 'baru',
        ]);

        ActivityLog::log('created', 'Konsultasi', $konsultasi->id,
            'Konsultasi baru dari ' . $pasien->nama_pasien, null, [
                'pasien_id' => $pasien->id,
                'pesan'     => $validated['pesan'],
            ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Konsultasi berhasil dikirim. Tim kami akan menghubungi Anda.',
            'data'    => [
                'kode_pasien' => $pasien->kode_pasien,
                'konsultasi'  => $konsultasi,
            ],
        ], 201);
    }

    public function index(Request $request)
    {
        $konsultasi = Konsultasi::with('pasien')
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->latest()
            ->paginate($request->per_page ?? 20);

        return response()->json([
            'status' => 'success',
            'data'   => $konsultasi,
        ]);
    }

    public function show($id)
    {
        $konsultasi = Konsultasi::with('pasien')->findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data'   => $konsultasi,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:baru,dibaca,ditindaklanjuti',
        ]);

        $konsultasi = Konsultasi::findOrFail($id);
        $konsultasi->update($validated);

        ActivityLog::log('updated', 'Konsultasi', $konsultasi->id,
            'Status konsultasi #' . $konsultasi->id . ' -> ' . $validated['status'], null, $validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Status konsultasi diperbarui.',
            'data'   => $konsultasi,
        ]);
    }
}
