<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Monitoring;
use App\Models\Notification;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    /**
     * Display a listing of monitoring records.
     */
    public function index(Request $request)
    {
        $limit = min((int) $request->query('limit', 10), 100);
        $monitoring = Monitoring::with(['pasien', 'petugas'])
            ->orderBy('tanggal_monitoring', 'desc')
            ->orderBy('id', 'desc')
            ->paginate($limit);

        return response()->json([
            'status' => 'success',
            'data' => $monitoring
        ], 200);
    }

    /**
     * Store a newly created monitoring record in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'petugas_id' => 'required|exists:users,id',
            'tanggal_monitoring' => 'required|date',
            'tekanan_darah' => ['required', 'string', 'regex:/^\d{2,3}\/\d{2,3}$/'],
            'suhu_tubuh' => 'required|numeric|min:35|max:42',
            'keluhan' => 'nullable|string',
            'catatan_petugas' => 'nullable|string',
            'rekomendasi' => 'nullable|string',
            'status' => 'required|in:stabil,perlu_kontrol,perlu_rujukan',
        ]);

        // Replace null with empty string if necessary
        $validated['keluhan'] = $validated['keluhan'] ?? '';
        $validated['catatan_petugas'] = $validated['catatan_petugas'] ?? '';
        $validated['rekomendasi'] = $validated['rekomendasi'] ?? '';

        $monitoring = Monitoring::create($validated);

        ActivityLog::log('created', 'Monitoring', $monitoring->id, 'Monitoring pasien #' . $validated['pasien_id'] . ' ditambahkan', null, $validated);

        // Notify admin petugas
        Notification::send($validated['petugas_id'], 'monitoring_baru', 'Monitoring baru telah dicatat untuk pasien #' . $validated['pasien_id']);

        return response()->json([
            'status' => 'success',
            'message' => 'Hasil monitoring berhasil disimpan.',
            'data' => $monitoring->load(['pasien', 'petugas'])
        ], 201);
    }

    /**
     * Display the specified monitoring record.
     */
    public function show($id)
    {
        $monitoring = Monitoring::with(['pasien', 'petugas'])->find($id);

        if (! $monitoring) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data monitoring tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $monitoring
        ], 200);
    }

    /**
     * Update the specified monitoring record in storage.
     */
    public function update(Request $request, $id)
    {
        $monitoring = Monitoring::find($id);

        if (! $monitoring) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data monitoring tidak ditemukan.'
            ], 404);
        }

        $validated = $request->validate([
            'pasien_id' => 'sometimes|required|exists:pasiens,id',
            'petugas_id' => 'sometimes|required|exists:users,id',
            'tanggal_monitoring' => 'sometimes|required|date',
            'tekanan_darah' => ['sometimes', 'required', 'string', 'regex:/^\d{2,3}\/\d{2,3}$/'],
            'suhu_tubuh' => 'sometimes|required|numeric|min:35|max:42',
            'keluhan' => 'nullable|string',
            'catatan_petugas' => 'nullable|string',
            'rekomendasi' => 'nullable|string',
            'status' => 'sometimes|required|in:stabil,perlu_kontrol,perlu_rujukan',
        ]);

        $old = $monitoring->toArray();
        $monitoring->update($validated);

        ActivityLog::log('updated', 'Monitoring', $monitoring->id, 'Monitoring #' . $monitoring->id . ' diperbarui', $old, $validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data monitoring berhasil diperbarui.',
            'data' => $monitoring->load(['pasien', 'petugas'])
        ], 200);
    }

    /**
     * Remove the specified monitoring record from storage.
     */
    public function destroy($id)
    {
        $monitoring = Monitoring::find($id);

        if (! $monitoring) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data monitoring tidak ditemukan.'
            ], 404);
        }

        $old = $monitoring->toArray();
        $monitoring->delete();

        ActivityLog::log('deleted', 'Monitoring', $old['id'], 'Monitoring #' . $old['id'] . ' dihapus', $old, null);

        return response()->json([
            'status' => 'success',
            'message' => 'Data monitoring berhasil dihapus.'
        ], 200);
    }

    /**
     * Display a listing of monitoring records filtered by status.
     */
    public function filterByStatus(Request $request, $status)
    {
        if (! in_array($status, ['stabil', 'perlu_kontrol', 'perlu_rujukan'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Status tidak valid.'
            ], 400);
        }

        $limit = min((int) $request->query('limit', 10), 100);
        $monitoring = Monitoring::with(['pasien', 'petugas'])
            ->where('status', $status)
            ->orderBy('tanggal_monitoring', 'desc')
            ->orderBy('id', 'desc')
            ->paginate($limit);

        return response()->json([
            'status' => 'success',
            'data' => $monitoring
        ], 200);
    }
}
