@extends('layouts.admin')

@section('title', 'Kelola Dokter')
@section('header-title', 'Dokter')

@section('header-actions')
<button onclick="toggleModal('dokterModal')"
        class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-lg font-label-md hover:opacity-90 transition-all shadow-sm">
  <span class="material-symbols-outlined">add</span> Tambah Dokter
</button>
@endsection

@section('content')
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-surface-container-low border-b border-outline-variant">
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Nama Dokter</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">SIP</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Spesialisasi</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">No. HP</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-outline-variant">
        @forelse ($dokterList as $d)
          <tr class="hover:bg-primary/5 transition-colors">
            <td class="px-6 py-4 font-label-md text-primary">{{ $d->nama_dokter }}</td>
            <td class="px-6 py-4 text-on-surface-variant">{{ $d->sip ?? '-' }}</td>
            <td class="px-6 py-4">
              <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant text-label-sm">{{ $d->spesialisasi ?? '-' }}</span>
            </td>
            <td class="px-6 py-4 text-on-surface-variant">{{ $d->nomor_hp ?? '-' }}</td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2">
                <button onclick="editDokter({{ $d->id }}, '{{ addslashes($d->nama_dokter) }}', '{{ addslashes($d->sip ?? '') }}', '{{ addslashes($d->spesialisasi ?? '') }}', '{{ addslashes($d->nomor_hp ?? '') }}', '{{ addslashes($d->alamat ?? '') }}')"
                        class="p-2 text-secondary hover:bg-secondary-container rounded-lg transition-all">
                  <span class="material-symbols-outlined">edit</span>
                </button>
                <form method="POST" class="inline" onsubmit="return confirm('Hapus dokter {{ $d->nama_dokter }}?')">
                  @csrf
                  <input type="hidden" name="_action" value="delete">
                  <input type="hidden" name="id" value="{{ $d->id }}">
                  <button type="submit" class="p-2 text-error hover:bg-error-container/20 rounded-lg transition-all">
                    <span class="material-symbols-outlined">delete</span>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="px-6 py-12 text-center text-on-surface-variant">Belum ada data dokter.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah/Edit Dokter -->
<div class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" id="dokterModal">
  <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="toggleModal('dokterModal')"></div>
  <div class="relative bg-white w-full max-w-lg rounded-xl shadow-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container flex justify-between items-center">
      <h3 class="font-headline-md text-headline-md text-primary font-bold" id="dokterModalTitle">Tambah Dokter</h3>
      <button class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-all" onclick="toggleModal('dokterModal')">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.dokter') }}" class="p-6 space-y-5">
      @csrf
      <input type="hidden" name="_action" id="dokterAction" value="store">
      <input type="hidden" name="id" id="dokterId" value="">
      <div>
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Nama Dokter <span class="text-error">*</span></label>
        <input type="text" name="nama_dokter" id="dokterNama" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
      </div>
      <div>
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">SIP (Surat Izin Praktik)</label>
        <input type="text" name="sip" id="dokterSip" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
      </div>
      <div>
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Spesialisasi</label>
        <input type="text" name="spesialisasi" id="dokterSpesialisasi" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Contoh: Sp.PD, Sp.A, Sp.S">
      </div>
      <div>
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">No. HP</label>
        <input type="tel" name="nomor_hp" id="dokterHp" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
      </div>
      <div>
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Alamat</label>
        <textarea name="alamat" id="dokterAlamat" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2 resize-none" rows="2"></textarea>
      </div>
      <div class="flex justify-end gap-3 pt-6 border-t border-outline-variant">
        <button type="button" class="px-6 py-2.5 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container transition-all" onclick="toggleModal('dokterModal')">Batal</button>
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

function editDokter(id, nama, sip, spesialisasi, hp, alamat) {
    document.getElementById('dokterAction').value = 'update';
    document.getElementById('dokterId').value = id;
    document.getElementById('dokterNama').value = nama;
    document.getElementById('dokterSip').value = sip;
    document.getElementById('dokterSpesialisasi').value = spesialisasi;
    document.getElementById('dokterHp').value = hp;
    document.getElementById('dokterAlamat').value = alamat;
    document.getElementById('dokterModalTitle').textContent = 'Edit Dokter';
    toggleModal('dokterModal');
}
</script>
@endsection
