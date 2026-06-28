<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    /**
     * GET /api/pasien  — list semua pasien (admin / petugas)
     */
    public function index(Request $request)
    {
        $query = Pasien::query();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qry) use ($q) {
                $qry->where('nama_pasien', 'like', "%{$q}%")
                     ->orWhere('kode_pasien', 'like', "%{$q}%")
                     ->orWhere('nik_dummy', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_pasien', $request->kategori);
        }

        $pasien = $query->orderBy('nama_pasien')->paginate(15);

        return response()->json([
            'status' => 'success',
            'data'   => $pasien,
        ], 200);
    }

    /**
     * GET /api/pasien/search?q=kode_atau_nik  — publik (keluarga pasien)
     */
    public function search(Request $request)
    {
        $q = $request->query('q', '');

        if (strlen($q) < 3) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Query minimal 3 karakter.',
            ], 422);
        }

        $pasien = Pasien::where('kode_pasien', $q)
            ->orWhere('nik_dummy', $q)
            ->with(['monitorings' => fn($m) => $m->latest()->limit(1)])
            ->first();

        if (! $pasien) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Pasien tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $pasien,
        ], 200);
    }

    /**
     * POST /api/pasien/register — Public self-registration (no auth).
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_pasien'       => 'required|string|max:200',
            'nik_dummy'         => 'required|string|size:16|unique:pasiens,nik_dummy',
            'nomor_hp_keluarga' => 'required|string|max:20',
            'alamat'            => 'nullable|string',
            'tanggal_lahir'     => 'nullable|date',
            'kategori_pasien'   => 'required|in:lansia,hipertensi,diabetes,post_stroke,hamil,anak,bayi,pasca_rawat,lainnya',
        ]);

        $validated['kode_pasien'] = 'REG-' . strtoupper(substr(uniqid(), -6));
        $pasien = Pasien::create($validated);

        ActivityLog::log('created', 'Pasien', $pasien->id, 'Pasien #' . $pasien->id . ' registrasi mandiri', null, $validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Registrasi berhasil. Kode pasien Anda: ' . $pasien->kode_pasien,
            'data'    => $pasien,
        ], 201);
    }

    /**
     * GET /api/pasien/{id}
     */
    public function show(Pasien $pasien)
    {
        $pasien->load(['monitorings.petugas']);

        return response()->json([
            'status' => 'success',
            'data'   => $pasien,
        ], 200);
    }

    /**
     * POST /api/pasien
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pasien'       => 'required|string|max:100',
            'nik_dummy'         => 'required|string|size:16|unique:pasiens,nik_dummy',
            'tanggal_lahir'     => 'required|date',
            'jenis_kelamin'     => 'required|in:L,P',
            'alamat'            => 'required|string',
            'nomor_hp_keluarga' => 'required|string|max:20',
            'kategori_pasien'   => 'required|in:lansia,hipertensi,diabetes,post_stroke,hamil,anak,bayi,pasca_rawat,lainnya',
        ]);

        // Generate kode_pasien otomatis: PAS-YYYY-XXX
        $year  = date('Y');
        $prefix = 'PAS-' . $year . '-';
        $last = Pasien::where('kode_pasien', 'like', $prefix . '%')
            ->orderByRaw('CAST(SUBSTRING(kode_pasien, ' . (strlen($prefix) + 1) . ') AS UNSIGNED) DESC')
            ->value('kode_pasien');
        $lastNum = $last ? (int) substr($last, strlen($prefix)) : 0;
        $validated['kode_pasien'] = $prefix . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);

        $pasien = Pasien::create($validated);

        ActivityLog::log('created', 'Pasien', $pasien->id, 'Pasien ' . $pasien->nama_pasien . ' ditambahkan', null, $validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Pasien berhasil ditambahkan.',
            'data'    => $pasien,
        ], 201);
    }

    /**
     * PUT /api/pasien/{id}
     */
    public function update(Request $request, Pasien $pasien)
    {
        $validated = $request->validate([
            'nama_pasien'       => 'sometimes|string|max:100',
            'nik_dummy'         => 'sometimes|string|size:16|unique:pasiens,nik_dummy,' . $pasien->id,
            'tanggal_lahir'     => 'sometimes|date',
            'jenis_kelamin'     => 'sometimes|in:L,P',
            'alamat'            => 'sometimes|string',
            'nomor_hp_keluarga' => 'sometimes|string|max:20',
            'kategori_pasien'   => 'sometimes|in:lansia,hipertensi,diabetes,post_stroke,hamil,anak,bayi,pasca_rawat,lainnya',
        ]);

        $old = $pasien->toArray();
        $pasien->update($validated);

        ActivityLog::log('updated', 'Pasien', $pasien->id, 'Pasien ' . $pasien->nama_pasien . ' diperbarui', $old, $validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data pasien diperbarui.',
            'data'    => $pasien,
        ], 200);
    }

    /**
     * GET /api/pasien/{kode_pasien}/monitoring
     */
    public function monitoringByKodePasien($kode_pasien)
    {
        $pasien = Pasien::where('kode_pasien', $kode_pasien)->first();

        if (! $pasien) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Pasien tidak ditemukan.',
            ], 404);
        }

        $monitoring = $pasien->monitorings()
            ->with('petugas')
            ->orderBy('tanggal_monitoring', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'pasien'     => $pasien,
                'monitoring' => $monitoring,
            ],
        ], 200);
    }

    /**
     * DELETE /api/pasien/{id}
     */
    public function destroy(Pasien $pasien)
    {
        $old = $pasien->toArray();
        $pasien->delete();

        ActivityLog::log('deleted', 'Pasien', $old['id'], 'Pasien ' . $old['nama_pasien'] . ' dihapus', $old, null);

        return response()->json([
            'status'  => 'success',
            'message' => 'Pasien dihapus.',
        ], 200);
    }
}
