<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $query = Jadwal::with(['pasien', 'petugas', 'dokter']);

        if ($request->has('pasien_id')) {
            $query->where('pasien_id', $request->pasien_id);
        }

        if ($request->has('status')) {
            $query->where('status_jadwal', $request->status);
        }

        $schedules = $query->orderBy('tanggal_kunjungan', 'asc')->paginate(10);

        return response()->json([
            'status' => 'success',
            'data' => $schedules
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'petugas_id' => 'required|exists:users,id',
            'dokter_id' => 'nullable|exists:dokters,id',
            'tanggal_kunjungan' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'status' => 'sometimes|required|in:terjadwal,selesai,ditunda',
            'catatan' => 'nullable|string',
        ]);

        if (isset($validated['status'])) {
            $validated['status_jadwal'] = $validated['status'];
            unset($validated['status']);
        }

        $schedule = Jadwal::create($validated);

        ActivityLog::log('created', 'Jadwal', $schedule->id, 'Jadwal kunjungan pasien #' . $validated['pasien_id'] . ' dibuat', null, $validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Jadwal kunjungan berhasil dibuat.',
            'data' => $schedule->load(['pasien', 'petugas', 'dokter'])
        ], 201);
    }

    public function show($id)
    {
        $schedule = Jadwal::with(['pasien', 'petugas', 'dokter'])->find($id);

        if (!$schedule) {
            return response()->json([
                'status' => 'error',
                'message' => 'Jadwal kunjungan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $schedule
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $schedule = Jadwal::find($id);

        if (!$schedule) {
            return response()->json([
                'status' => 'error',
                'message' => 'Jadwal kunjungan tidak ditemukan.'
            ], 404);
        }

        $validated = $request->validate([
            'pasien_id' => 'sometimes|required|exists:pasiens,id',
            'petugas_id' => 'sometimes|required|exists:users,id',
            'dokter_id' => 'nullable|exists:dokters,id',
            'tanggal_kunjungan' => 'sometimes|required|date',
            'jam_mulai' => 'sometimes|required|date_format:H:i',
            'jam_selesai' => 'sometimes|required|date_format:H:i|after:jam_mulai',
            'status' => 'sometimes|required|in:terjadwal,selesai,ditunda',
            'catatan' => 'nullable|string',
        ]);

        if (isset($validated['status'])) {
            $validated['status_jadwal'] = $validated['status'];
            unset($validated['status']);
        }

        $old = $schedule->toArray();
        $schedule->update($validated);

        ActivityLog::log('updated', 'Jadwal', $schedule->id, 'Jadwal kunjungan #' . $schedule->id . ' diperbarui', $old, $validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Jadwal kunjungan berhasil diperbarui.',
            'data' => $schedule->load(['pasien', 'petugas', 'dokter'])
        ], 200);
    }

    public function destroy($id)
    {
        $schedule = Jadwal::find($id);

        if (!$schedule) {
            return response()->json([
                'status' => 'error',
                'message' => 'Jadwal kunjungan tidak ditemukan.'
            ], 404);
        }

        $old = $schedule->toArray();
        $schedule->delete();

        ActivityLog::log('deleted', 'Jadwal', $old['id'], 'Jadwal kunjungan #' . $old['id'] . ' dihapus', $old, null);

        return response()->json([
            'status' => 'success',
            'message' => 'Jadwal kunjungan berhasil dihapus.'
        ], 200);
    }
}
