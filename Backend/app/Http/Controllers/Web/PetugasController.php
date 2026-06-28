<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\DokumenPasien;
use App\Models\Jadwal;
use App\Models\Monitoring;
use App\Models\Notification;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        $kunjunganHari = Jadwal::where('petugas_id', $userId)
            ->whereDate('tanggal_kunjungan', today())->count();

        $pasienDitangani = Monitoring::where('petugas_id', $userId)
            ->distinct('pasien_id')->count('pasien_id');

        $jadwalTersisa = Jadwal::where('petugas_id', $userId)
            ->where('status_jadwal', 'terjadwal')
            ->whereDate('tanggal_kunjungan', '>=', today())->count();

        $nextVisit = Jadwal::with('pasien')
            ->where('petugas_id', $userId)
            ->where('status_jadwal', 'terjadwal')
            ->whereDate('tanggal_kunjungan', '>=', today())
            ->orderBy('tanggal_kunjungan')->orderBy('jam_mulai')->first();

        $monList = Monitoring::with('pasien')
            ->where('petugas_id', $userId)
            ->latest('tanggal_monitoring')->take(10)->get();

        return view('petugas.dashboard', compact(
            'kunjunganHari', 'pasienDitangani', 'jadwalTersisa', 'nextVisit', 'monList'
        ));
    }

    public function pasien()
    {
        $pasienList = Pasien::orderBy('nama_pasien')->get();
        return view('petugas.pasien', compact('pasienList'));
    }

    public function monitoring(Request $request)
    {
        $preselectedPasien = $request->pasien_id;
        $pasienList = Pasien::orderBy('nama_pasien')->get();
        $dokterList = Dokter::orderBy('nama_dokter')->get();

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'pasien_id' => 'required|exists:pasiens,id',
                'tanggal_monitoring' => 'required|date',
                'tekanan_darah' => 'required|string|max:20',
                'suhu_tubuh' => 'required|numeric|between:35,42',
                'keluhan' => 'nullable|string',
                'catatan_petugas' => 'nullable|string',
                'rekomendasi' => 'nullable|string',
                'status' => 'required|in:stabil,perlu_kontrol,perlu_rujukan',
                'follow_up_dokter_id' => 'nullable|exists:dokters,id',
                'follow_up_tanggal' => 'nullable|required_if:status,perlu_kontrol|date',
                'follow_up_rs_tujuan' => 'nullable|required_if:status,perlu_rujukan|string',
                'follow_up_alasan_rujukan' => 'nullable|required_if:status,perlu_rujukan|string',
            ]);
            $validated['petugas_id'] = Auth::id();
            $validated['follow_up_type'] = in_array($validated['status'], ['perlu_kontrol', 'perlu_rujukan']) ? $validated['status'] : null;
            if ($validated['follow_up_type'] === 'perlu_kontrol') {
                $validated['follow_up_status'] = 'terjadwal';
            }

            $monitoring = Monitoring::create($validated);

            if ($validated['follow_up_type'] === 'perlu_kontrol') {
                Jadwal::create([
                    'pasien_id' => $validated['pasien_id'],
                    'petugas_id' => Auth::id(),
                    'dokter_id' => $validated['follow_up_dokter_id'] ?? null,
                    'monitoring_id' => $monitoring->id,
                    'tanggal_kunjungan' => $validated['follow_up_tanggal'],
                    'jam_mulai' => '08:00',
                    'jam_selesai' => '09:00',
                    'jenis_kunjungan' => 'Kontrol Ulang',
                    'status_jadwal' => 'terjadwal',
                    'catatan' => 'Jadwal kontrol dari monitoring #' . $monitoring->id,
                ]);
            }

            return redirect()->route('petugas.monitoring')->with('success', 'Hasil monitoring berhasil disimpan.');
        }

        return view('petugas.monitoring', compact('pasienList', 'preselectedPasien', 'dokterList'));
    }

    public function riwayat()
    {
        $monitoringList = Monitoring::with('pasien', 'petugas')
            ->latest('tanggal_monitoring')->get();
        return view('petugas.riwayat', compact('monitoringList'));
    }

    public function jadwal()
    {
        $jadwalList = Jadwal::with('pasien', 'dokter')
            ->where('petugas_id', Auth::id())
            ->orderBy('tanggal_kunjungan')->get();
        return view('petugas.jadwal', compact('jadwalList'));
    }

    public function notifikasi(Request $request)
    {
        if ($request->isMethod('post')) {
            if ($request->_action === 'mark_read' && $request->id) {
                Notification::where('id', $request->id)->where('user_id', Auth::id())->update(['is_read' => true]);
            } elseif ($request->_action === 'mark_all_read') {
                Notification::where('user_id', Auth::id())->update(['is_read' => true]);
            }
            return redirect()->route('petugas.notifikasi');
        }

        $notifs = Notification::where('user_id', Auth::id())
            ->latest()->paginate(20);
        $unreadCount = Notification::where('user_id', Auth::id())->where('is_read', false)->count();

        return view('petugas.notifikasi', compact('notifs', 'unreadCount'));
    }

    public function profile(Request $request)
    {
        $user = Auth::user();

        if ($request->isMethod('post')) {
            if ($request->_action === 'update_profile') {
                $validated = $request->validate([
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users,email,' . $user->id,
                    'nip' => 'nullable|string|max:50',
                    'phone_number' => 'nullable|string|max:20',
                ]);
                $user->update($validated);
                return redirect()->route('petugas.profile')->with('success', 'Profil berhasil diperbarui.');
            } elseif ($request->_action === 'change_password') {
                $validated = $request->validate([
                    'current_password' => 'required|string',
                    'new_password' => 'required|string|min:8|confirmed',
                ]);
                if (!Hash::check($validated['current_password'], $user->password)) {
                    return back()->withErrors(['current_password' => 'Password saat ini tidak cocok.']);
                }
                $user->update(['password' => bcrypt($validated['new_password'])]);
                return redirect()->route('petugas.profile')->with('success', 'Password berhasil diubah.');
            }
        }

        $pasienBinaan = Monitoring::where('petugas_id', $user->id)->distinct('pasien_id')->count('pasien_id');
        $totalKunjungan = Monitoring::where('petugas_id', $user->id)->count();

        return view('petugas.profile', compact('user', 'pasienBinaan', 'totalKunjungan'));
    }

    public function tindakLanjut()
    {
        $followUps = Monitoring::with('pasien', 'petugas', 'followUpDokter', 'jadwal')
            ->where('petugas_id', Auth::id())
            ->whereIn('status', ['perlu_kontrol', 'perlu_rujukan'])
            ->where(function ($q) {
                $q->whereNull('follow_up_status')
                  ->orWhere('follow_up_status', '!=', 'selesai');
            })
            ->latest('tanggal_monitoring')
            ->paginate(20);

        return view('petugas.tindak_lanjut', compact('followUps'));
    }

    public function tindakLanjutStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:monitorings,id',
            'follow_up_status' => 'required|in:selesai,batal',
        ]);

        $monitoring = Monitoring::with('jadwal')->where('petugas_id', Auth::id())->findOrFail($request->id);
        $monitoring->update([
            'follow_up_status' => $request->follow_up_status,
            'follow_up_selesai_at' => $request->follow_up_status === 'selesai' ? now() : null,
        ]);

        if ($monitoring->jadwal && $request->follow_up_status === 'selesai') {
            $monitoring->jadwal->update(['status_jadwal' => 'selesai']);
        }

        return redirect()->route('petugas.tindak-lanjut')->with('success', 'Status tindak lanjut diperbarui.');
    }

    public function petaPasien()
    {
        $pasienList = Pasien::whereNotNull('latitude')->whereNotNull('longitude')
            ->orderBy('nama_pasien')
            ->get(['id', 'kode_pasien', 'nama_pasien', 'alamat', 'latitude', 'longitude', 'kategori_pasien']);
        return view('petugas.peta_pasien', compact('pasienList'));
    }

    public function pasienUpdate(Request $request)
    {
        $pasien = Pasien::findOrFail($request->id);
        $validated = $request->validate([
            'id' => 'required|exists:pasiens,id',
            'nama_pasien' => 'required|string|max:100',
            'nik_dummy' => 'required|string|size:16|unique:pasiens,nik_dummy,' . $pasien->id,
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'nomor_hp_keluarga' => 'required|string|max:20',
            'kategori_pasien' => 'required|in:lansia,hipertensi,diabetes,post_stroke,hamil,anak,bayi,pasca_rawat,lainnya',
        ]);
        $pasien->update($validated);
        return redirect()->route('petugas.pasien')->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function pasienDelete(Request $request)
    {
        $pasien = Pasien::findOrFail($request->id);
        $pasien->delete();
        return redirect()->route('petugas.pasien')->with('success', 'Pasien berhasil dihapus.');
    }

    public function monitoringEdit($id)
    {
        $monitoring = Monitoring::findOrFail($id);
        $pasienList = Pasien::orderBy('nama_pasien')->get();
        $dokterList = Dokter::orderBy('nama_dokter')->get();

        return view('petugas.monitoring_edit', compact('monitoring', 'pasienList', 'dokterList'));
    }

    public function monitoringUpdate(Request $request, $id)
    {
        $monitoring = Monitoring::findOrFail($id);
        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'tanggal_monitoring' => 'required|date',
            'tekanan_darah' => 'required|string|max:20',
            'suhu_tubuh' => 'required|numeric|between:35,42',
            'keluhan' => 'nullable|string',
            'catatan_petugas' => 'nullable|string',
            'rekomendasi' => 'nullable|string',
            'status' => 'required|in:stabil,perlu_kontrol,perlu_rujukan',
            'follow_up_dokter_id' => 'nullable|exists:dokters,id',
            'follow_up_tanggal' => 'nullable|required_if:status,perlu_kontrol|date',
            'follow_up_rs_tujuan' => 'nullable|required_if:status,perlu_rujukan|string',
            'follow_up_alasan_rujukan' => 'nullable|required_if:status,perlu_rujukan|string',
        ]);

        $validated['petugas_id'] = Auth::id();
        $validated['follow_up_type'] = in_array($validated['status'], ['perlu_kontrol', 'perlu_rujukan']) ? $validated['status'] : null;
        if ($validated['follow_up_type'] === 'perlu_kontrol') {
            $validated['follow_up_status'] = $monitoring->follow_up_status ?? 'terjadwal';
        } else {
            $validated['follow_up_status'] = null;
            $validated['follow_up_dokter_id'] = null;
            $validated['follow_up_tanggal'] = null;
            $validated['follow_up_rs_tujuan'] = null;
            $validated['follow_up_alasan_rujukan'] = null;
        }

        $monitoring->update($validated);

        // Manage associated Jadwal
        if ($validated['follow_up_type'] === 'perlu_kontrol') {
            $jadwalData = [
                'pasien_id' => $validated['pasien_id'],
                'petugas_id' => Auth::id(),
                'dokter_id' => $validated['follow_up_dokter_id'] ?? null,
                'tanggal_kunjungan' => $validated['follow_up_tanggal'],
                'jam_mulai' => '08:00',
                'jam_selesai' => '09:00',
                'jenis_kunjungan' => 'Kontrol Ulang',
                'status_jadwal' => 'terjadwal',
                'catatan' => 'Jadwal kontrol dari monitoring #' . $monitoring->id,
            ];

            if ($monitoring->jadwal) {
                $monitoring->jadwal->update($jadwalData);
            } else {
                Jadwal::create(array_merge($jadwalData, ['monitoring_id' => $monitoring->id]));
            }
        } else {
            // Delete associated Jadwal if exists
            if ($monitoring->jadwal) {
                $monitoring->jadwal->delete();
            }
        }

        return redirect()->route('petugas.riwayat')->with('success', 'Data monitoring berhasil diperbarui.');
    }

    public function monitoringDelete(Request $request)
    {
        $monitoring = Monitoring::findOrFail($request->id);
        $monitoring->delete();
        return redirect()->route('petugas.riwayat')->with('success', 'Data monitoring berhasil dihapus.');
    }

    public function dokumen(Request $request, $pasienId)
    {
        $pasien = Pasien::findOrFail($pasienId);

        if ($request->isMethod('post')) {
            $request->validate([
                'file' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
                'tipe_dokumen' => 'required|string',
                'keterangan' => 'nullable|string',
            ]);

            $file = $request->file('file');
            $path = $file->store('dokumen', 'public');

            DokumenPasien::create([
                'pasien_id' => $pasienId,
                'nama_file' => $file->getClientOriginalName(),
                'path' => $path,
                'tipe_dokumen' => $request->tipe_dokumen,
                'keterangan' => $request->keterangan,
                'ukuran_file' => $file->getSize(),
                'uploaded_by' => Auth::id(),
            ]);

            return redirect()->route('petugas.dokumen', $pasienId)->with('success', 'Dokumen berhasil diupload.');
        }

        $dokumen = DokumenPasien::where('pasien_id', $pasienId)->latest()->get();
        return view('petugas.dokumen', compact('pasien', 'dokumen', 'pasienId'));
    }

    public function dokumenHapus(Request $request)
    {
        if ($request->isMethod('post')) {
            $dokumen = DokumenPasien::findOrFail($request->dokumen_id);
            Storage::disk('public')->delete($dokumen->path);
            $dokumen->delete();
            return redirect()->route('petugas.dokumen', $request->pasien_id)->with('success', 'Dokumen dihapus.');
        }
        return redirect()->route('petugas.pasien');
    }
}
