@extends('layouts.admin')

@section('title', 'Kelola Jadwal')
@section('header-title', 'Jadwal Kunjungan')

@section('header-actions')
<button onclick="toggleModal('jadwalModal')"
        class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-lg font-label-md hover:opacity-90 transition-all shadow-sm">
  <span class="material-symbols-outlined">add</span> Buat Jadwal
</button>
@endsection

@section('content')
<div class="space-y-6">
  <div class="flex flex-wrap gap-3">
    @foreach (['terjadwal' => 'Terjadwal', 'selesai' => 'Selesai', 'ditunda' => 'Ditunda'] as $k => $v)
      <a href="{{ route('admin.jadwal', ['status' => $k]) }}" class="px-5 py-2 rounded-lg font-label-md {{ $filterStatus === $k ? 'bg-primary text-white' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high' }} transition-all no-underline">{{ $v }}</a>
    @endforeach
  </div>

  <div class="space-y-4">
    @forelse ($jadwalList as $j)
      <div class="bg-white border border-outline-variant rounded-xl p-6 shadow-[0_4px_12px_rgba(15,39,68,0.05)] flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary">
            <span class="material-symbols-outlined">event</span>
          </div>
          <div>
            <p class="font-label-md text-primary font-semibold">{{ \Carbon\Carbon::parse($j->tanggal_kunjungan)->format('l, d M Y') }}</p>
            <p class="text-label-sm text-outline">{{ $j->jam_mulai }} – {{ $j->jam_selesai }} WIB</p>
          </div>
        </div>
        <div class="flex-1 grid grid-cols-1 md:grid-cols-4 gap-4 ml-0 md:ml-6">
          <div>
            <p class="text-label-sm text-outline">Pasien</p>
            <p class="font-label-md text-primary">{{ $j->pasien->nama_pasien ?? '-' }}</p>
          </div>
          <div>
            <p class="text-label-sm text-outline">Petugas</p>
            <p class="font-label-md text-primary">{{ $j->petugas->name ?? '-' }}</p>
          </div>
          <div>
            <p class="text-label-sm text-outline">Dokter</p>
            <p class="font-label-md text-primary">{{ $j->dokter->nama_dokter ?? '-' }}</p>
          </div>
          <div>
            <p class="text-label-sm text-outline">Jenis</p>
            <p class="font-label-md text-primary">{{ $j->jenis_kunjungan }}</p>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant text-label-sm">{{ ucfirst($j->status_jadwal) }}</span>
          @if ($j->status_jadwal === 'terjadwal')
            <form method="POST" class="inline">
              @csrf
              <input type="hidden" name="_action" value="update_status">
              <input type="hidden" name="id" value="{{ $j->id }}">
              <input type="hidden" name="status" value="selesai">
              <button type="submit" class="px-3 py-1 rounded-lg bg-secondary text-white text-label-sm hover:opacity-90 transition-all">Selesai</button>
            </form>
          @endif
        </div>
      </div>
    @empty
      <div class="text-center py-12 text-on-surface-variant">Tidak ada jadwal dengan status ini.</div>
    @endforelse
  </div>
</div>

<!-- Modal Buat Jadwal -->
<div class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" id="jadwalModal">
  <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="toggleModal('jadwalModal')"></div>
  <div class="relative bg-white w-full max-w-xl rounded-xl shadow-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container flex justify-between items-center">
      <h3 class="font-headline-md text-headline-md text-primary font-bold">Buat Jadwal Kunjungan</h3>
      <button class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-all" onclick="toggleModal('jadwalModal')">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.jadwal') }}" class="p-6 space-y-5">
      @csrf
      <input type="hidden" name="_action" value="store">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Pasien <span class="text-error">*</span></label>
          <select name="pasien_id" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
            <option value="" disabled selected>Pilih pasien</option>
            @foreach ($pasienList as $p)
              <option value="{{ $p->id }}">{{ $p->nama_pasien }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Petugas <span class="text-error">*</span></label>
          <select name="petugas_id" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
            <option value="" disabled selected>Pilih petugas</option>
            @foreach ($petugasList as $pt)
              <option value="{{ $pt->id }}">{{ $pt->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Dokter</label>
          <select name="dokter_id" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
            <option value="" selected>Tidak ada dokter</option>
            @foreach ($dokterList as $d)
              <option value="{{ $d->id }}">{{ $d->nama_dokter }} {{ $d->spesialisasi ? '(' . $d->spesialisasi . ')' : '' }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tanggal <span class="text-error">*</span></label>
          <input type="date" name="tanggal_kunjungan" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" value="{{ date('Y-m-d') }}" required>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Jenis Kunjungan <span class="text-error">*</span></label>
          <select name="jenis_kunjungan" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
            <option value="Perawatan Luka">Perawatan Luka</option>
            <option value="Monitoring Kesehatan">Monitoring Kesehatan</option>
            <option value="Fisioterapi">Fisioterapi</option>
            <option value="Konsultasi Gizi">Konsultasi Gizi</option>
            <option value="Terapi Obat">Terapi Obat</option>
          </select>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Jam Mulai <span class="text-error">*</span></label>
          <input type="time" name="jam_mulai" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" value="08:00" required>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Jam Selesai <span class="text-error">*</span></label>
          <input type="time" name="jam_selesai" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" value="10:00" required>
        </div>
      </div>
      <div>
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Catatan</label>
        <textarea name="catatan" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2 resize-none" rows="2" placeholder="Catatan opsional..."></textarea>
      </div>
      <div class="flex justify-end gap-3 pt-6 border-t border-outline-variant">
        <button type="button" class="px-6 py-2.5 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container transition-all" onclick="toggleModal('jadwalModal')">Batal</button>
        <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg font-label-md hover:shadow-lg hover:bg-primary/90 transition-all flex items-center gap-2">
          <span class="material-symbols-outlined">save</span> Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleModal(id) {
    const modal = document.getElementById(id);
    if (modal.classList.contains('hidden')) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    } else {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}
</script>
@endsection
