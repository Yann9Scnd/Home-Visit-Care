<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Jadwal;
use App\Models\Konsultasi;
use App\Models\Monitoring;
use App\Models\Pasien;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\DokumenPasien;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPasien = Pasien::count();
        $monitoringHariIni = Monitoring::whereDate('tanggal_monitoring', today())->count();
        $perluKontrol = Monitoring::where('status', 'perlu_kontrol')
            ->whereDate('tanggal_monitoring', today())->count();
        $perluRujukan = Monitoring::where('status', 'perlu_rujukan')
            ->whereDate('tanggal_monitoring', today())->count();
        $monitoringBulanIni = Monitoring::whereMonth('tanggal_monitoring', date('m'))
            ->whereYear('tanggal_monitoring', date('Y'))->count();
        $totalStabil = Monitoring::where('status', 'stabil')
            ->whereDate('tanggal_monitoring', today())->count();

        $topPetugas = User::where('role', 'petugas')
            ->withCount(['monitorings as monitoring_count' => function ($q) {
                $q->whereMonth('tanggal_monitoring', date('m'))
                  ->whereYear('tanggal_monitoring', date('Y'));
            }])
            ->orderByDesc('monitoring_count')->limit(5)->get(['id', 'name']);

        $kategoriDistribution = Pasien::select('kategori_pasien', DB::raw('count(*) as total'))
            ->groupBy('kategori_pasien')->get();

        $monthlyData = Monitoring::selectRaw("DATE_FORMAT(tanggal_monitoring, '%Y-%m') as bulan, count(*) as total")
            ->whereYear('tanggal_monitoring', date('Y'))
            ->groupBy('bulan')->orderBy('bulan')->get();

        $recentMon = Monitoring::with('pasien', 'petugas')
            ->latest('tanggal_monitoring')
            ->take(10)->get();

        return view('admin.dashboard', compact(
            'totalPasien', 'monitoringHariIni', 'perluKontrol', 'perluRujukan',
            'monitoringBulanIni', 'totalStabil', 'topPetugas',
            'kategoriDistribution', 'monthlyData', 'recentMon'
        ));
    }

    public function pasien(Request $request)
    {
        $query = Pasien::query();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qr) use ($q) {
                $qr->where('nama_pasien', 'like', "%{$q}%")
                    ->orWhere('kode_pasien', 'like', "%{$q}%")
                    ->orWhere('nik_dummy', 'like', "%{$q}%");
            });
        }

        $pasienList = $query->orderBy('created_at', 'desc')->paginate(15);

        if ($request->isMethod('post')) {
            if ($request->_action === 'store') {
                $validated = $request->validate([
                    'nama_pasien' => 'required|string|max:100',
                    'nik_dummy' => 'required|string|size:16|unique:pasiens,nik_dummy',
                    'tanggal_lahir' => 'required|date',
                    'jenis_kelamin' => 'required|in:L,P',
                    'alamat' => 'required|string',
                    'latitude' => 'nullable|numeric|between:-90,90',
                    'longitude' => 'nullable|numeric|between:-180,180',
                    'nomor_hp_keluarga' => 'required|string|max:20',
                    'kategori_pasien' => 'required|in:lansia,hipertensi,diabetes,post_stroke,hamil,anak,bayi,pasca_rawat,lainnya',
                ]);
                $year = date('Y');
                $prefix = 'PAS-' . $year . '-';
                $last = Pasien::where('kode_pasien', 'like', $prefix . '%')
                    ->orderByRaw('CAST(SUBSTRING(kode_pasien, ' . (strlen($prefix) + 1) . ') AS UNSIGNED) DESC')
                    ->value('kode_pasien');
                $lastNum = $last ? (int) substr($last, strlen($prefix)) : 0;
                $validated['kode_pasien'] = $prefix . str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
                Pasien::create($validated);
                ActivityLog::log('created', 'Pasien', 0, 'Pasien ' . $validated['nama_pasien'] . ' ditambahkan', null, $validated);
                return redirect()->route('admin.pasien')->with('success', 'Pasien berhasil ditambahkan.');
            } elseif ($request->_action === 'delete') {
                $pasien = Pasien::findOrFail($request->id);
                $pasien->delete();
                ActivityLog::log('deleted', 'Pasien', $request->id, 'Pasien ' . $pasien->nama_pasien . ' dihapus', null, null);
                return redirect()->route('admin.pasien')->with('success', 'Pasien dihapus.');
            }
        }

        return view('admin.pasien', compact('pasienList'));
    }

    public function pasienDetail($id)
    {
        $pasien = Pasien::with('monitorings.petugas')->findOrFail($id);
        $jadwal = Jadwal::with('dokter')->where('pasien_id', $id)->where('status_jadwal', 'terjadwal')->first();
        return view('admin.pasien_detail', compact('pasien', 'jadwal'));
    }

    public function monitoring(Request $request)
    {
        $pasienList = Pasien::orderBy('nama_pasien')->get();
        $petugasList = User::where('role', 'petugas')->orderBy('name')->get();
        $dokterList = Dokter::orderBy('nama_dokter')->get();

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'pasien_id' => 'required|exists:pasiens,id',
                'petugas_id' => 'required|exists:users,id',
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

            $validated['follow_up_type'] = in_array($validated['status'], ['perlu_kontrol', 'perlu_rujukan']) ? $validated['status'] : null;
            if ($validated['follow_up_type'] === 'perlu_kontrol') {
                $validated['follow_up_status'] = 'terjadwal';
            }

            $monitoring = Monitoring::create($validated);

            if ($validated['follow_up_type'] === 'perlu_kontrol') {
                $jadwal = Jadwal::create([
                    'pasien_id' => $validated['pasien_id'],
                    'petugas_id' => $validated['petugas_id'],
                    'dokter_id' => $validated['follow_up_dokter_id'] ?? null,
                    'monitoring_id' => $monitoring->id,
                    'tanggal_kunjungan' => $validated['follow_up_tanggal'],
                    'jam_mulai' => '08:00',
                    'jam_selesai' => '09:00',
                    'jenis_kunjungan' => 'Kontrol Ulang',
                    'status_jadwal' => 'terjadwal',
                    'catatan' => 'Jadwal kontrol dari monitoring #' . $monitoring->id,
                ]);
                ActivityLog::log('created', 'Monitoring', $monitoring->id,
                    'Monitoring + jadwal kontrol dibuat untuk ' . $monitoring->pasien->nama_pasien, null, $validated);
            } elseif ($validated['follow_up_type'] === 'perlu_rujukan') {
                ActivityLog::log('created', 'Monitoring', $monitoring->id,
                    'Monitoring + rujukan dibuat untuk ' . $monitoring->pasien->nama_pasien, null, $validated);
            } else {
                ActivityLog::log('created', 'Monitoring', $monitoring->id,
                    'Monitoring baru ditambahkan', null, $validated);
            }

            return redirect()->route('admin.monitoring')->with('success', 'Hasil monitoring berhasil disimpan.');
        }

        return view('admin.monitoring', compact('pasienList', 'petugasList', 'dokterList'));
    }

    public function petugas(Request $request)
    {
        $petugasList = User::where('role', 'petugas')->orderBy('name')->get();

        if ($request->isMethod('post')) {
            if ($request->_action === 'store') {
                $validated = $request->validate([
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users,email',
                    'password' => 'required|string|min:8',
                ]);
                $validated['password'] = bcrypt($validated['password']);
                $validated['role'] = 'petugas';
                User::create($validated);
                ActivityLog::log('created', 'User', 0, 'Petugas ' . $validated['name'] . ' ditambahkan', null, $validated);
                return redirect()->route('admin.petugas')->with('success', 'Petugas berhasil ditambahkan.');
            } elseif ($request->_action === 'delete') {
                $user = User::findOrFail($request->id);
                $user->delete();
                ActivityLog::log('deleted', 'User', $request->id, 'Petugas ' . $user->name . ' dihapus', null, null);
                return redirect()->route('admin.petugas')->with('success', 'Petugas dihapus.');
            }
        }

        return view('admin.petugas', compact('petugasList'));
    }

    public function jadwal(Request $request)
    {
        $filterStatus = $request->status ?? 'terjadwal';
        $jadwalList = Jadwal::with('pasien', 'petugas', 'dokter')
            ->where('status_jadwal', $filterStatus)
            ->orderBy('tanggal_kunjungan')->get();
        $pasienList = Pasien::orderBy('nama_pasien')->get();
        $petugasList = User::where('role', 'petugas')->orderBy('name')->get();
        $dokterList = Dokter::orderBy('nama_dokter')->get();

        if ($request->isMethod('post')) {
            if ($request->_action === 'store') {
                $validated = $request->validate([
                    'pasien_id' => 'required|exists:pasiens,id',
                    'petugas_id' => 'required|exists:users,id',
                    'dokter_id' => 'nullable|exists:dokters,id',
                    'tanggal_kunjungan' => 'required|date',
                    'jam_mulai' => 'required',
                    'jam_selesai' => 'required',
                    'jenis_kunjungan' => 'required|string|max:100',
                    'catatan' => 'nullable|string',
                ]);
                $validated['status_jadwal'] = 'terjadwal';
                Jadwal::create($validated);
                ActivityLog::log('created', 'Jadwal', 0, 'Jadwal kunjungan baru dibuat', null, $validated);
                return redirect()->route('admin.jadwal')->with('success', 'Jadwal berhasil ditambahkan.');
            } elseif ($request->_action === 'update_status') {
                $jadwal = Jadwal::findOrFail($request->id);
                $jadwal->update(['status_jadwal' => $request->status]);
                ActivityLog::log('updated', 'Jadwal', $request->id, 'Status jadwal diupdate', null, null);
                return redirect()->route('admin.jadwal')->with('success', 'Status jadwal diupdate.');
            }
        }

        return view('admin.jadwal', compact('jadwalList', 'filterStatus', 'pasienList', 'petugasList', 'dokterList'));
    }

    public function laporan(Request $request)
    {
        $filterStatus = $request->status ?? '';
        $query = Monitoring::with('pasien', 'petugas');

        if ($filterStatus) {
            $query->where('status', $filterStatus);
        }

        $monitoringList = $query->latest('tanggal_monitoring')->get();
        $stabilCount = $monitoringList->where('status', 'stabil')->count();
        $kontrolCount = $monitoringList->where('status', 'perlu_kontrol')->count();
        $rujukanCount = $monitoringList->where('status', 'perlu_rujukan')->count();
        $total = $monitoringList->count();

        return view('admin.laporan', compact('monitoringList', 'stabilCount', 'kontrolCount', 'rujukanCount', 'total', 'filterStatus'));
    }

    public function activityLogs(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->latest()
            ->paginate($request->per_page ?? 50);
        return view('admin.activity_logs', compact('logs'));
    }

    public function konsultasi(Request $request)
    {
        $konsultasi = Konsultasi::with('pasien')
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->latest()
            ->paginate(20);

        $filterStatus = $request->status ?? '';
        $countBaru = Konsultasi::where('status', 'baru')->count();

        return view('admin.konsultasi', compact('konsultasi', 'filterStatus', 'countBaru'));
    }

    public function konsultasiDetail($id)
    {
        $konsultasi = Konsultasi::with('pasien')->findOrFail($id);

        if ($konsultasi->status === 'baru') {
            $konsultasi->update(['status' => 'dibaca']);
        }

        return view('admin.konsultasi_show', compact('konsultasi'));
    }

    public function konsultasiStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:baru,dibaca,ditindaklanjuti']);
        $konsultasi = Konsultasi::findOrFail($id);
        $konsultasi->update(['status' => $request->status]);

        ActivityLog::log('updated', 'Konsultasi', $konsultasi->id,
            'Status konsultasi #' . $konsultasi->id . ' -> ' . $request->status, null, null);

        return redirect()->route('admin.konsultasi-detail', $id)
            ->with('success', 'Status konsultasi diperbarui.');
    }

    public function tindakLanjut()
    {
        $followUps = Monitoring::with('pasien', 'petugas', 'followUpDokter', 'jadwal')
            ->whereIn('status', ['perlu_kontrol', 'perlu_rujukan'])
            ->where(function ($q) {
                $q->whereNull('follow_up_status')
                  ->orWhere('follow_up_status', '!=', 'selesai');
            })
            ->latest('tanggal_monitoring')
            ->paginate(20);

        return view('admin.tindak_lanjut', compact('followUps'));
    }

    public function tindakLanjutStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:monitorings,id',
            'follow_up_status' => 'required|in:selesai,batal',
        ]);

        $monitoring = Monitoring::with('jadwal')->findOrFail($request->id);
        $monitoring->update([
            'follow_up_status' => $request->follow_up_status,
            'follow_up_selesai_at' => $request->follow_up_status === 'selesai' ? now() : null,
        ]);

        if ($monitoring->jadwal && $request->follow_up_status === 'selesai') {
            $monitoring->jadwal->update(['status_jadwal' => 'selesai']);
        }

        ActivityLog::log('updated', 'Monitoring', $monitoring->id,
            'Follow-up monitoring #' . $monitoring->id . ' -> ' . $request->follow_up_status, null, $request->all());

        return redirect()->route('admin.tindak-lanjut')->with('success', 'Status tindak lanjut diperbarui.');
    }

    public function petaPasien()
    {
        $pasienList = Pasien::whereNotNull('latitude')->whereNotNull('longitude')
            ->orderBy('nama_pasien')
            ->get(['id', 'kode_pasien', 'nama_pasien', 'alamat', 'latitude', 'longitude', 'kategori_pasien']);
        return view('admin.peta_pasien', compact('pasienList'));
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
        ActivityLog::log('updated', 'Pasien', $pasien->id, 'Pasien ' . $pasien->nama_pasien . ' diperbarui', null, $validated);
        return redirect()->route('admin.pasien-detail', $pasien->id)->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function monitoringEdit($id)
    {
        $monitoring = Monitoring::findOrFail($id);
        $pasienList = Pasien::orderBy('nama_pasien')->get();
        $petugasList = User::where('role', 'petugas')->orderBy('name')->get();
        $dokterList = Dokter::orderBy('nama_dokter')->get();

        return view('admin.monitoring_edit', compact('monitoring', 'pasienList', 'petugasList', 'dokterList'));
    }

    public function monitoringUpdate(Request $request, $id)
    {
        $monitoring = Monitoring::findOrFail($id);
        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'petugas_id' => 'required|exists:users,id',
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

        $oldData = $monitoring->toArray();
        $monitoring->update($validated);

        // Manage associated Jadwal
        if ($validated['follow_up_type'] === 'perlu_kontrol') {
            $jadwalData = [
                'pasien_id' => $validated['pasien_id'],
                'petugas_id' => $validated['petugas_id'],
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

        ActivityLog::log('updated', 'Monitoring', $monitoring->id,
            'Monitoring #' . $monitoring->id . ' diperbarui untuk ' . $monitoring->pasien->nama_pasien, $oldData, $validated);

        return redirect()->route('admin.pasien-detail', $monitoring->pasien_id)->with('success', 'Data monitoring berhasil diperbarui.');
    }

    public function monitoringDelete(Request $request)
    {
        $monitoring = Monitoring::findOrFail($request->id);
        $pasienId = $monitoring->pasien_id;
        $monitoring->delete();
        ActivityLog::log('deleted', 'Monitoring', $request->id, 'Monitoring #' . $request->id . ' dihapus', null, null);
        return redirect()->route('admin.pasien-detail', $pasienId)->with('success', 'Data monitoring berhasil dihapus.');
    }

    public function dokter(Request $request)
    {
        $dokterList = Dokter::orderBy('nama_dokter')->get();

        if ($request->isMethod('post')) {
            if ($request->_action === 'store') {
                $validated = $request->validate([
                    'nama_dokter' => 'required|string|max:150',
                    'sip' => 'nullable|string|max:50',
                    'spesialisasi' => 'nullable|string|max:100',
                    'nomor_hp' => 'nullable|string|max:20',
                    'alamat' => 'nullable|string',
                ]);
                Dokter::create($validated);
                ActivityLog::log('created', 'Dokter', 0, 'Dokter ' . $validated['nama_dokter'] . ' ditambahkan', null, $validated);
                return redirect()->route('admin.dokter')->with('success', 'Dokter berhasil ditambahkan.');
            } elseif ($request->_action === 'update') {
                $dokter = Dokter::findOrFail($request->id);
                $validated = $request->validate([
                    'nama_dokter' => 'required|string|max:150',
                    'sip' => 'nullable|string|max:50',
                    'spesialisasi' => 'nullable|string|max:100',
                    'nomor_hp' => 'nullable|string|max:20',
                    'alamat' => 'nullable|string',
                ]);
                $dokter->update($validated);
                ActivityLog::log('updated', 'Dokter', $dokter->id, 'Dokter ' . $dokter->nama_dokter . ' diperbarui', null, $validated);
                return redirect()->route('admin.dokter')->with('success', 'Dokter berhasil diperbarui.');
            } elseif ($request->_action === 'delete') {
                $dokter = Dokter::findOrFail($request->id);
                $dokter->delete();
                ActivityLog::log('deleted', 'Dokter', $request->id, 'Dokter ' . $dokter->nama_dokter . ' dihapus', null, null);
                return redirect()->route('admin.dokter')->with('success', 'Dokter berhasil dihapus.');
            }
        }

        return view('admin.dokter', compact('dokterList'));
    }

    public function profile(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($request->isMethod('post')) {
            if ($request->_action === 'update_profile') {
                $validated = $request->validate([
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users,email,' . $user->id,
                    'nip' => 'nullable|string|max:50',
                    'phone_number' => 'nullable|string|max:20',
                ]);
                $user->update($validated);
                return redirect()->route('admin.profile')->with('success', 'Profil berhasil diperbarui.');
            } elseif ($request->_action === 'change_password') {
                $validated = $request->validate([
                    'current_password' => 'required|string',
                    'new_password' => 'required|string|min:8|confirmed',
                ]);
                if (!\Illuminate\Support\Facades\Hash::check($validated['current_password'], $user->password)) {
                    return back()->withErrors(['current_password' => 'Password saat ini tidak cocok.']);
                }
                $user->update(['password' => bcrypt($validated['new_password'])]);
                return redirect()->route('admin.profile')->with('success', 'Password berhasil diubah.');
            }
        }

        $pasienBinaan = Pasien::count();
        $totalKunjungan = Monitoring::count();

        return view('admin.profile', compact('user', 'pasienBinaan', 'totalKunjungan'));
    }
}
