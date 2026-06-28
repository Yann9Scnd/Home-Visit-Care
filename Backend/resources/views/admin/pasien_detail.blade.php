@extends('layouts.admin')

@section('title', 'Detail Pasien')
@section('header-title', 'Detail Pasien')

@section('header-actions')
<div class="flex items-center gap-4">
  <a href="{{ route('admin.pasien') }}" class="text-on-surface-variant hover:text-primary transition-all no-underline flex items-center gap-1">
    <span class="material-symbols-outlined">arrow_back</span>
  </a>
  <button onclick="toggleEdit()" class="flex items-center gap-2 border border-outline-variant px-4 py-2 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined">edit</span> <span class="hidden sm:inline">Edit</span>
  </button>
  <button onclick="window.print()" class="flex items-center gap-2 border border-outline-variant px-4 py-2 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-low transition-all">
    <span class="material-symbols-outlined">print</span> <span class="hidden sm:inline">Cetak</span>
  </button>
</div>
@endsection

@section('content')
<div class="space-y-6">
  {{-- Notifikasi sukses --}}
  @if (session('success'))
    <div class="bg-success-container text-success px-4 py-3 rounded-lg font-label-sm">{{ session('success') }}</div>
  @endif

  {{-- View Mode --}}
  <div id="viewMode" class="bg-white rounded-xl border border-outline-variant p-8 shadow-[0_4px_12px_rgba(15,39,68,0.05)]">
    <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
      <div class="w-20 h-20 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-2xl">
        {{ strtoupper(substr($pasien->nama_pasien, 0, 2)) }}
      </div>
      <div class="flex-1 text-center md:text-left">
        <h3 class="font-headline-md text-headline-md text-primary">{{ $pasien->nama_pasien }}</h3>
        <p class="text-label-md text-outline">{{ $pasien->kode_pasien }}</p>
        <div class="flex flex-wrap gap-3 mt-4 justify-center md:justify-start">
          <span class="px-4 py-2 rounded-full bg-surface-container text-on-surface-variant text-label-sm">{{ ucfirst(str_replace('_', ' ', $pasien->kategori_pasien)) }}</span>
          <span class="px-4 py-2 rounded-full bg-surface-container text-on-surface-variant text-label-sm">{{ $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
        </div>
      </div>
      <div class="text-left space-y-2">
        <div><span class="text-label-sm text-outline">NIK</span><p class="font-label-md text-primary">{{ $pasien->nik_dummy }}</p></div>
        <div><span class="text-label-sm text-outline">Tgl Lahir</span><p class="font-label-md text-primary">{{ $pasien->tanggal_lahir ? $pasien->tanggal_lahir->format('d M Y') : '-' }}</p></div>
        <div><span class="text-label-sm text-outline">HP Keluarga</span><p class="font-label-md text-primary">{{ $pasien->nomor_hp_keluarga }}</p></div>
      </div>
    </div>
    <div class="mt-6 pt-6 border-t border-outline-variant">
      <p class="text-label-sm text-outline">Alamat</p>
      <p class="font-body-md text-primary">{{ $pasien->alamat ?? '-' }}</p>
      @if ($pasien->punyaKoordinat())
        <div class="flex items-center gap-3 mt-2">
          <span class="text-label-sm text-outline">Koordinat: {{ $pasien->latitude }}, {{ $pasien->longitude }}</span>
          <a href="https://www.google.com/maps?q={{ $pasien->latitude }},{{ $pasien->longitude }}" target="_blank" class="text-secondary hover:text-secondary/80 text-label-sm no-underline flex items-center gap-1">
            <span class="material-symbols-outlined text-[16px]">open_in_new</span> Buka di Google Maps
          </a>
        </div>
      @endif
    </div>
  </div>

  {{-- Edit Mode --}}
  <div id="editMode" class="hidden bg-white rounded-xl border border-outline-variant p-8">
    <h3 class="font-headline-md text-headline-md text-primary mb-6">Edit Data Pasien</h3>
    <form method="POST" action="{{ route('admin.pasien-update') }}">
      @csrf
      <input type="hidden" name="id" value="{{ $pasien->id }}">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-4">
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Nama Lengkap</label>
            <input type="text" name="nama_pasien" value="{{ $pasien->nama_pasien }}" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">NIK</label>
            <input type="text" name="nik_dummy" value="{{ $pasien->nik_dummy }}" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" maxlength="16" required>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tgl Lahir</label>
              <input type="date" name="tanggal_lahir" value="{{ $pasien->tanggal_lahir->format('Y-m-d') }}" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
            </div>
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
                <option value="L" {{ $pasien->jenis_kelamin === 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ $pasien->jenis_kelamin === 'P' ? 'selected' : '' }}>Perempuan</option>
              </select>
            </div>
          </div>
        </div>
        <div class="space-y-4">
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Kategori Pasien</label>
            <select name="kategori_pasien" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
              @foreach (['lansia'=>'Lansia','hipertensi'=>'Hipertensi','diabetes'=>'Diabetes','post_stroke'=>'Post Stroke','hamil'=>'Ibu Hamil','anak'=>'Anak','bayi'=>'Bayi','pasca_rawat'=>'Pasca Rawat','lainnya'=>'Lainnya'] as $val => $label)
                <option value="{{ $val }}" {{ $pasien->kategori_pasien === $val ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">HP Keluarga</label>
            <input type="tel" name="nomor_hp_keluarga" value="{{ $pasien->nomor_hp_keluarga }}" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Alamat</label>
            <textarea name="alamat" rows="3" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>{{ $pasien->alamat }}</textarea>
          </div>
          <div class="grid grid-cols-2 gap-2">
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Latitude</label>
              <input type="text" name="latitude" value="{{ $pasien->latitude }}" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Opsional">
            </div>
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Longitude</label>
              <input type="text" name="longitude" value="{{ $pasien->longitude }}" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Opsional">
            </div>
          </div>
        </div>
      </div>
      <div class="mt-8 flex justify-end gap-3 pt-6 border-t border-outline-variant">
        <button type="button" onclick="toggleEdit()" class="px-6 py-2.5 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container transition-all">Batal</button>
        <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg font-label-md hover:shadow-lg hover:bg-primary/90 transition-all flex items-center gap-2">
          <span class="material-symbols-outlined">save</span> Simpan
        </button>
      </div>
    </form>
  </div>

  {{-- Jadwal Kunjungan --}}
  <div class="bg-white rounded-xl border border-outline-variant p-6">
    <h4 class="font-label-md text-label-md text-primary font-semibold mb-4 flex items-center gap-2">
      <span class="material-symbols-outlined">event</span> Jadwal Kunjungan Berikutnya
    </h4>
    @if ($jadwal)
      <div class="flex items-center gap-4 p-4 bg-secondary-container rounded-lg">
        <span class="material-symbols-outlined text-secondary">event_upcoming</span>
        <div>
          <p class="font-label-md text-primary">{{ \Carbon\Carbon::parse($jadwal->tanggal_kunjungan)->format('l, d M Y') }}</p>
          <p class="text-label-sm text-outline">{{ $jadwal->jam_mulai }} – {{ $jadwal->jam_selesai }} WIB</p>
          @if ($jadwal->dokter)
            <p class="text-label-sm text-outline mt-1">Dokter: {{ $jadwal->dokter->nama_dokter }}</p>
          @endif
        </div>
      </div>
    @else
      <p class="text-on-surface-variant text-body-md">Belum ada jadwal kunjungan.</p>
    @endif
  </div>

  {{-- Riwayat Monitoring --}}
  <div class="bg-white rounded-xl border border-outline-variant overflow-hidden">
    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container-low">
      <h4 class="font-label-md text-label-md text-primary font-semibold">Riwayat Monitoring</h4>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-surface-container-low border-b border-outline-variant">
            <th class="px-6 py-3 font-label-sm text-outline uppercase">Tanggal</th>
            <th class="px-6 py-3 font-label-sm text-outline uppercase">Petugas</th>
            <th class="px-6 py-3 font-label-sm text-outline uppercase">TD</th>
            <th class="px-6 py-3 font-label-sm text-outline uppercase">Suhu</th>
            <th class="px-6 py-3 font-label-sm text-outline uppercase">Keluhan</th>
            <th class="px-6 py-3 font-label-sm text-outline uppercase">Status</th>
            <th class="px-6 py-3 font-label-sm text-outline uppercase">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse ($pasien->monitorings as $m)
            <tr class="hover:bg-surface-container-low">
              <td class="px-6 py-4 font-label-md text-primary">{{ \Carbon\Carbon::parse($m->tanggal_monitoring)->format('d M Y') }}</td>
              <td class="px-6 py-4 text-on-surface-variant">{{ $m->petugas->name ?? '-' }}</td>
              <td class="px-6 py-4 font-label-md text-primary">{{ $m->tekanan_darah }}</td>
              <td class="px-6 py-4">{{ $m->suhu_tubuh }} °C</td>
              <td class="px-6 py-4 text-on-surface-variant max-w-[200px] truncate">{{ $m->keluhan ?? '-' }}</td>
              <td class="px-6 py-4">
                @php $badge = $m->statusBadge(); @endphp
                <span class="px-3 py-1 {{ $badge['class'] }} text-label-sm rounded-full">{{ $badge['label'] }}</span>
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                  <a href="{{ route('admin.monitoring-edit', $m->id) }}" class="p-1.5 text-secondary hover:bg-secondary-container/30 rounded-lg transition-all no-underline flex items-center">
                    <span class="material-symbols-outlined text-[20px]">edit</span>
                  </a>
                  <form method="POST" action="{{ route('admin.monitoring-delete') }}" onsubmit="return confirm('Hapus data monitoring ini?')">
                    @csrf
                    <input type="hidden" name="id" value="{{ $m->id }}">
                    <button type="submit" class="p-1.5 text-error hover:bg-error-container/30 rounded-lg transition-all cursor-pointer border-none bg-transparent flex items-center">
                      <span class="material-symbols-outlined text-[20px]">delete</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="px-6 py-8 text-center text-on-surface-variant">Belum ada data monitoring.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function toggleEdit() {
  document.getElementById('viewMode').classList.toggle('hidden');
  document.getElementById('editMode').classList.toggle('hidden');
}
</script>
@endsection
