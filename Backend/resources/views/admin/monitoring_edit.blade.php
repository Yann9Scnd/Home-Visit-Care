@extends('layouts.admin')

@section('title', 'Edit Monitoring')
@section('header-title', 'Edit Hasil Monitoring Kesehatan')

@section('header-actions')
<div class="flex items-center gap-4">
  <p class="text-on-surface-variant font-body-md text-sm lg:text-base">Perbarui data rekam medis kunjungan harian.</p>
</div>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.monitoring-update', $monitoring->id) }}" class="grid grid-cols-12 gap-gutter" id="monitoring-form">
  @csrf
  <div class="col-span-12 lg:col-span-4 space-y-gutter">
    <div class="bg-white rounded-xl p-6 shadow-[0_4px_12px_rgba(15,39,68,0.05)] border border-outline-variant">
      <h3 class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined">assignment_ind</span> Informasi Dasar
      </h3>
      <div class="space-y-5">
        <div>
          <label class="block font-label-md text-label-md mb-2 text-on-surface">Pasien</label>
          <select name="pasien_id" class="w-full rounded-lg border-outline bg-surface px-4 py-3 font-body-md focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" required>
            @foreach ($pasienList as $p)
              <option value="{{ $p->id }}" {{ $p->id == $monitoring->pasien_id ? 'selected' : '' }}>{{ $p->nama_pasien }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block font-label-md text-label-md mb-2 text-on-surface">Petugas Pemeriksa</label>
          <select name="petugas_id" class="w-full rounded-lg border-outline bg-surface px-4 py-3 font-body-md focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" required>
            @foreach ($petugasList as $pt)
              <option value="{{ $pt->id }}" {{ $pt->id == $monitoring->petugas_id ? 'selected' : '' }}>{{ $pt->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block font-label-md text-label-md mb-2 text-on-surface">Tanggal Monitoring</label>
          <input type="date" name="tanggal_monitoring" class="w-full rounded-lg border-outline bg-surface px-4 py-3 font-body-md focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" value="{{ $monitoring->tanggal_monitoring ? $monitoring->tanggal_monitoring->format('Y-m-d') : '' }}" required>
        </div>
      </div>
    </div>
  </div>

  <div class="col-span-12 lg:col-span-8 space-y-gutter">
    <div class="bg-white rounded-xl p-6 shadow-[0_4px_12px_rgba(15,39,68,0.05)] border border-outline-variant">
      <h3 class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-6 flex items-center gap-2">
        <span class="material-symbols-outlined">vitals</span> Metrik Kesehatan Utama
      </h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-2">
          <div class="flex justify-between items-center">
            <label class="font-label-md text-label-md text-on-surface">Tekanan Darah (mmHg)</label>
            <span class="text-xs text-on-surface-variant">Normal: 120/80</span>
          </div>
          <div class="relative flex items-center">
            <input type="text" name="tekanan_darah" class="w-full rounded-lg border-outline bg-surface-container-low px-4 py-4 font-headline-md text-headline-md focus:bg-white focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" placeholder="120/80" value="{{ $monitoring->tekanan_darah }}" required>
            <div class="absolute right-4 text-on-surface-variant"><span class="material-symbols-outlined">speed</span></div>
          </div>
        </div>
        <div class="space-y-2">
          <div class="flex justify-between items-center">
            <label class="font-label-md text-label-md text-on-surface">Suhu Tubuh (°C)</label>
            <span class="text-xs text-on-surface-variant">Normal: 36.5 - 37.5</span>
          </div>
          <div class="relative flex items-center">
            <input type="number" name="suhu_tubuh" class="w-full rounded-lg border-outline bg-surface-container-low px-4 py-4 font-headline-md text-headline-md focus:bg-white focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" placeholder="36.5" min="35" max="42" step="0.1" value="{{ $monitoring->suhu_tubuh }}" required>
            <div class="absolute right-4 text-on-surface-variant"><span class="material-symbols-outlined">thermostat</span></div>
          </div>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-[0_4px_12px_rgba(15,39,68,0.05)] border border-outline-variant">
      <h3 class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined">description</span> Observasi &amp; Catatan
      </h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-4">
          <div>
            <label class="block font-label-md text-label-md mb-2 text-on-surface">Keluhan Utama</label>
            <textarea name="keluhan" class="w-full rounded-lg border-outline bg-surface px-4 py-3 font-body-md focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" placeholder="Deskripsikan keluhan pasien jika ada..." rows="3">{{ $monitoring->keluhan }}</textarea>
          </div>
          <div>
            <label class="block font-label-md text-label-md mb-2 text-on-surface">Catatan Petugas</label>
            <textarea name="catatan_petugas" class="w-full rounded-lg border-outline bg-surface px-4 py-3 font-body-md focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" placeholder="Catatan teknis selama pemeriksaan..." rows="3">{{ $monitoring->catatan_petugas }}</textarea>
          </div>
        </div>
        <div>
          <label class="block font-label-md text-label-md mb-2 text-on-surface">Rekomendasi Tindakan</label>
          <textarea name="rekomendasi" class="w-full rounded-lg border-outline bg-surface px-4 py-3 font-body-md border-2 border-dashed border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" placeholder="Tuliskan rekomendasi obat atau gaya hidup..." rows="8">{{ $monitoring->rekomendasi }}</textarea>
        </div>
      </div>
    </div>
  </div>

  <div class="col-span-12">
    <div class="bg-white rounded-xl p-8 shadow-[0_8px_24px_rgba(15,39,68,0.08)] border border-outline-variant flex flex-col md:flex-row items-center justify-between gap-8">
      <div class="max-w-md">
        <h3 class="font-headline-md text-headline-md text-primary mb-2">Kesimpulan Status Kesehatan</h3>
        <p class="text-on-surface-variant">Tentukan status akhir kunjungan ini untuk proses follow-up sistem selanjutnya.</p>
      </div>
      <div class="flex flex-wrap gap-3 justify-center">
        @php
          $statusOptions = [
            ['value' => 'stabil', 'icon' => 'check_circle', 'cls' => 'text-secondary', 'title' => 'Stabil', 'sub' => 'Pasien kondisi baik'],
            ['value' => 'perlu_kontrol', 'icon' => 'warning', 'cls' => 'text-on-tertiary-container', 'title' => 'Perlu Kontrol', 'sub' => 'Pemeriksaan ulang'],
            ['value' => 'perlu_rujukan', 'icon' => 'emergency_home', 'cls' => 'text-error', 'title' => 'Perlu Rujukan', 'sub' => 'Segera kirim ke RS'],
          ];
        @endphp
        @foreach ($statusOptions as $so)
        <label class="cursor-pointer group flex-1 min-w-[140px] max-w-full">
          <input type="radio" name="status" value="{{ $so['value'] }}" class="hidden peer" {{ $monitoring->status === $so['value'] ? 'checked' : '' }}>
          <div class="px-4 py-3 rounded-xl border-2 border-outline-variant flex items-center gap-3 peer-checked:border-secondary peer-checked:bg-secondary-container transition-all group-hover:border-secondary/50">
            <span class="material-symbols-outlined {{ $so['cls'] }}">{{ $so['icon'] }}</span>
            <div>
              <p class="font-bold text-on-surface text-sm">{{ $so['title'] }}</p>
              <p class="text-[10px] text-on-surface-variant">{{ $so['sub'] }}</p>
            </div>
          </div>
        </label>
        @endforeach
      </div>
    </div>

    {{-- Follow-up: Kontrol --}}
    <div id="follow-up-kontrol" class="{{ $monitoring->status === 'perlu_kontrol' ? '' : 'hidden' }} mt-4 bg-white rounded-xl p-6 border border-outline-variant">
      <h4 class="font-label-md text-label-md text-primary font-semibold mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined">event</span> Jadwalkan Kontrol Ulang
      </h4>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Dokter Tujuan <span class="text-error">*</span></label>
          <select name="follow_up_dokter_id" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" {{ $monitoring->status === 'perlu_kontrol' ? 'required' : '' }}>
            <option value="">Pilih dokter</option>
            @foreach ($dokterList as $d)
              <option value="{{ $d->id }}" {{ $d->id == $monitoring->follow_up_dokter_id ? 'selected' : '' }}>{{ $d->nama_dokter }} {{ $d->spesialisasi ? '(' . $d->spesialisasi . ')' : '' }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tanggal Kontrol <span class="text-error">*</span></label>
          <input type="date" name="follow_up_tanggal" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" value="{{ $monitoring->follow_up_tanggal ? $monitoring->follow_up_tanggal->format('Y-m-d') : '' }}" {{ $monitoring->status === 'perlu_kontrol' ? 'required' : '' }}>
        </div>
      </div>
    </div>

    {{-- Follow-up: Rujukan --}}
    <div id="follow-up-rujukan" class="{{ $monitoring->status === 'perlu_rujukan' ? '' : 'hidden' }} mt-4 bg-white rounded-xl p-6 border border-outline-variant">
      <h4 class="font-label-md text-label-md text-primary font-semibold mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined">local_hospital</span> Rujukan Pasien
      </h4>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">RS / Faskes Tujuan <span class="text-error">*</span></label>
          <input type="text" name="follow_up_rs_tujuan" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Nama rumah sakit atau faskes" value="{{ $monitoring->follow_up_rs_tujuan }}" {{ $monitoring->status === 'perlu_rujukan' ? 'required' : '' }}>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Alasan Rujukan <span class="text-error">*</span></label>
          <textarea name="follow_up_alasan_rujukan" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2 resize-none" rows="2" placeholder="Jelaskan alasan rujukan..." {{ $monitoring->status === 'perlu_rujukan' ? 'required' : '' }}>{{ $monitoring->follow_up_alasan_rujukan }}</textarea>
        </div>
      </div>
    </div>
  </div>

  <div class="col-span-12 flex justify-end gap-4 mt-4">
    <a href="{{ route('admin.pasien-detail', $monitoring->pasien_id) }}"
       class="px-8 py-3 rounded-lg border border-outline text-on-surface-variant font-label-md text-label-md no-underline hover:bg-surface-container-high transition-all">Batalkan Edit</a>
    <button type="submit" class="px-10 py-3 rounded-lg bg-primary text-white font-label-md text-label-md hover:bg-opacity-90 shadow-lg shadow-primary/20 transition-all flex items-center gap-2">
      <span class="material-symbols-outlined">save</span> Simpan Perubahan
    </button>
  </div>
</form>

<script>
document.getElementById('monitoring-form')?.addEventListener('submit', function() {
    const btn = this.querySelector('button[type="submit"]');
    btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> Menyimpan...';
    btn.disabled = true;
});

document.querySelectorAll('input[name="status"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        document.getElementById('follow-up-kontrol').classList.toggle('hidden', this.value !== 'perlu_kontrol');
        document.getElementById('follow-up-rujukan').classList.toggle('hidden', this.value !== 'perlu_rujukan');

        var kontrolInputs = document.querySelectorAll('#follow-up-kontrol input, #follow-up-kontrol select');
        var rujukanInputs = document.querySelectorAll('#follow-up-rujukan input, #follow-up-rujukan textarea');
        kontrolInputs.forEach(function(el) { el.required = (this.value === 'perlu_kontrol'); }.bind(this));
        rujukanInputs.forEach(function(el) { el.required = (this.value === 'perlu_rujukan'); }.bind(this));
    });
});
</script>
@endsection
