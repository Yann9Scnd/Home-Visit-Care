<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    /**
     * Display a listing of petugas (users with role 'petugas').
     */
    public function index()
    {
        $petugas = User::where('role', 'petugas')->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => 'success',
            'data' => $petugas
        ], 200);
    }

    /**
     * Store a newly created petugas.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'petugas';

        $petugas = User::create($validated);

        ActivityLog::log('created', 'Petugas', $petugas->id, 'Petugas ' . $petugas->name . ' ditambahkan', null, ['name' => $petugas->name, 'email' => $petugas->email]);

        return response()->json([
            'status' => 'success',
            'message' => 'Petugas berhasil ditambahkan.',
            'data' => $petugas
        ], 201);
    }

    /**
     * Display the specified petugas.
     */
    public function show($id)
    {
        $petugas = User::where('role', 'petugas')->find($id);

        if (! $petugas) {
            return response()->json([
                'status' => 'error',
                'message' => 'Petugas tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $petugas
        ], 200);
    }

    /**
     * Update the specified petugas.
     */
    public function update(Request $request, $id)
    {
        $petugas = User::where('role', 'petugas')->find($id);

        if (! $petugas) {
            return response()->json([
                'status' => 'error',
                'message' => 'Petugas tidak ditemukan.'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'password' => 'sometimes|nullable|string|min:6',
        ]);

        if (isset($validated['password']) && ! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['role'] = 'petugas';

        $old = $petugas->toArray();
        $petugas->update($validated);

        ActivityLog::log('updated', 'Petugas', $petugas->id, 'Petugas ' . $petugas->name . ' diperbarui', $old, ['name' => $petugas->name, 'email' => $petugas->email]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data petugas berhasil diperbarui.',
            'data' => $petugas
        ], 200);
    }

    /**
     * Remove the specified petugas.
     */
    public function destroy($id)
    {
        $petugas = User::where('role', 'petugas')->find($id);

        if (! $petugas) {
            return response()->json([
                'status' => 'error',
                'message' => 'Petugas tidak ditemukan.'
            ], 404);
        }

        $old = $petugas->toArray();
        $petugas->delete();

        ActivityLog::log('deleted', 'Petugas', $old['id'], 'Petugas ' . $old['name'] . ' dihapus', $old, null);

        return response()->json([
            'status' => 'success',
            'message' => 'Petugas berhasil dihapus.'
        ], 200);
    }
}
