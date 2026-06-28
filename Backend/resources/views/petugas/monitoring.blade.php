@extends('layouts.petugas')

@section('title', 'Input Monitoring')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
  <form method="POST" action="{{ route('petugas.monitoring') }}">
    @csrf
    <div class="bg-white rounded-xl p-6 border border-outline-variant">
      <h3 class="font-label-sm text-outline uppercase tracking-wider mb-5">Data Monitoring</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Pasien <span class="text-error">*</span></label>
          <select name="pasien_id" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
            <option value="" disabled {{ !$preselectedPasien ? 'selected' : '' }}>Pilih pasien</option>
            @foreach ($pasienList as $p)
              <option value="{{ $p->id }}" {{ $p->id == $preselectedPasien ? 'selected' : '' }}>{{ $p->nama_pasien }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tanggal</label>
          <input type="date" name="tanggal_monitoring" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" value="{{ date('Y-m-d') }}">
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tekanan Darah (mmHg)</label>
          <input type="text" name="tekanan_darah" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="120/80" value="120/80" required>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Suhu Tubuh (°C)</label>
          <input type="number" name="suhu_tubuh" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="36.5" min="35" max="42" step="0.1" value="36.5" required>
        </div>
      </div>
    </div>

    <div class="mt-5 bg-white rounded-xl p-6 border border-outline-variant">
      <h3 class="font-label-sm text-outline uppercase tracking-wider mb-5">Catatan & Observasi</h3>
      <div class="space-y-5">
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Keluhan</label>
          <textarea name="keluhan" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2 resize-none" rows="2"></textarea>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Catatan Petugas</label>
          <textarea name="catatan_petugas" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2 resize-none" rows="2"></textarea>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Rekomendasi</label>
          <textarea name="rekomendasi" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2 resize-none" rows="3"></textarea>
        </div>
      </div>
    </div>

    <div class="mt-5 bg-white rounded-xl p-6 border border-outline-variant">
      <h3 class="font-label-sm text-outline uppercase tracking-wider mb-5">Status</h3>
      <div class="flex flex-wrap gap-3">
        @php $statuses = [['stabil','Stabil','check_circle','text-secondary'], ['perlu_kontrol','Perlu Kontrol','warning','text-on-tertiary-container'], ['perlu_rujukan','Perlu Rujukan','emergency_home','text-error']]; @endphp
        @foreach ($statuses as $i => $sv)
        <label class="cursor-pointer group flex-1 min-w-[120px]">
          <input type="radio" name="status" value="{{ $sv[0] }}" class="hidden peer" {{ $i === 0 ? 'checked' : '' }}>
          <div class="px-4 py-3 rounded-lg border-2 border-outline-variant flex items-center gap-2 peer-checked:border-secondary peer-checked:bg-secondary-container transition-all">
            <span class="material-symbols-outlined {{ $sv[3] }}">{{ $sv[2] }}</span>
            <span class="font-label-md text-primary text-sm">{{ $sv[1] }}</span>
          </div>
        </label>
        @endforeach
      </div>
    </div>

    {{-- Follow-up: Kontrol --}}
    <div id="follow-up-kontrol" class="hidden mt-4 bg-white rounded-xl p-6 border border-outline-variant">
      <h4 class="font-label-md text-label-md text-primary font-semibold mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined">event</span> Jadwalkan Kontrol Ulang
      </h4>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Dokter Tujuan <span class="text-error">*</span></label>
          <select name="follow_up_dokter_id" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
            <option value="">Pilih dokter</option>
            @foreach ($dokterList as $d)
              <option value="{{ $d->id }}">{{ $d->nama_dokter }} {{ $d->spesialisasi ? '(' . $d->spesialisasi . ')' : '' }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tanggal Kontrol <span class="text-error">*</span></label>
          <input type="date" name="follow_up_tanggal" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
        </div>
      </div>
    </div>

    {{-- Follow-up: Rujukan --}}
    <div id="follow-up-rujukan" class="hidden mt-4 bg-white rounded-xl p-6 border border-outline-variant">
      <h4 class="font-label-md text-label-md text-primary font-semibold mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined">local_hospital</span> Rujukan Pasien
      </h4>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">RS / Faskes Tujuan <span class="text-error">*</span></label>
          <input type="text" name="follow_up_rs_tujuan" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Nama rumah sakit atau faskes">
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Alasan Rujukan <span class="text-error">*</span></label>
          <textarea name="follow_up_alasan_rujukan" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2 resize-none" rows="2" placeholder="Jelaskan alasan rujukan..."></textarea>
        </div>
      </div>
    </div>

    <div class="flex justify-end gap-4 mt-5">
      <a href="{{ route('petugas.dashboard') }}" class="px-8 py-3 rounded-lg border border-outline text-on-surface-variant font-label-md no-underline hover:bg-surface-container-high transition-all">Batal</a>
      <button type="submit" class="px-10 py-3 rounded-lg bg-primary text-white font-label-md hover:opacity-90 transition-all flex items-center gap-2">
        <span class="material-symbols-outlined">save</span> Simpan
      </button>
    </div>
  </form>
</div>

<script>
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
