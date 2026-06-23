<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DokumenPasien;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function index($pasienId)
    {
        $dokumen = DokumenPasien::where('pasien_id', $pasienId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $dokumen,
        ]);
    }

    public function store(Request $request, $pasienId)
    {
        $request->validate([
            'file'       => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'tipe_dokumen' => 'sometimes|string|max:50',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $file = $request->file('file');
        $path = $file->store('dokumen/pasien/' . $pasienId, 'public');

        $dokumen = DokumenPasien::create([
            'pasien_id'   => $pasienId,
            'uploaded_by' => $request->user()->id,
            'nama_file'   => $file->getClientOriginalName(),
            'path'        => $path,
            'tipe_dokumen' => $request->input('tipe_dokumen', 'foto'),
            'mime_type'   => $file->getMimeType(),
            'ukuran_file' => $file->getSize(),
            'keterangan'  => $request->input('keterangan'),
        ]);

        ActivityLog::log('upload_dokumen', "Upload {$dokumen->tipe_dokumen}: {$dokumen->nama_file} untuk pasien #{$pasienId}");

        return response()->json([
            'status' => 'success',
            'message' => 'Dokumen berhasil diupload.',
            'data'   => $dokumen,
        ], 201);
    }

    public function destroy(Request $request, $id)
    {
        $dokumen = DokumenPasien::findOrFail($id);

        Storage::disk('public')->delete($dokumen->path);
        $dokumen->delete();

        ActivityLog::log('hapus_dokumen', "Hapus dokumen: {$dokumen->nama_file}");

        return response()->json([
            'status'  => 'success',
            'message' => 'Dokumen berhasil dihapus.',
        ]);
    }
}
