@extends('layouts.petugas')

@section('title', 'My Patients')

@section('content')
@if (session('success'))
  <div class="bg-success-container text-success px-4 py-3 rounded-lg font-label-sm mb-6">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
  @forelse ($pasienList as $p)
    <div class="bg-white rounded-xl border border-outline-variant p-6 hover:shadow-lg transition-all group">
      <div class="flex items-center gap-4 mb-4">
        <div class="w-12 h-12 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold">
          {{ strtoupper(substr($p->nama_pasien, 0, 2)) }}
        </div>
        <div class="flex-1">
          <p class="font-label-md text-label-md text-primary font-semibold">{{ $p->nama_pasien }}</p>
          <p class="text-label-sm text-outline">{{ $p->kode_pasien }}</p>
        </div>
      </div>
      <div class="space-y-2">
        <div class="flex justify-between"><span class="text-label-sm text-outline">Kategori</span><span class="font-label-sm">{{ ucfirst(str_replace('_', ' ', $p->kategori_pasien)) }}</span></div>
        <div class="flex justify-between"><span class="text-label-sm text-outline">HP Keluarga</span><span class="font-label-sm">{{ $p->nomor_hp_keluarga }}</span></div>
      </div>
      <div class="mt-4 pt-4 border-t border-outline-variant flex gap-2">
        <a href="{{ route('petugas.monitoring', ['pasien_id' => $p->id]) }}" class="flex-1 text-center px-3 py-2 bg-primary text-white rounded-lg text-label-sm no-underline hover:opacity-90 transition-all">Monitoring</a>
        <a href="{{ route('petugas.dokumen', $p->id) }}" class="flex-1 text-center px-3 py-2 border border-outline-variant text-primary rounded-lg text-label-sm no-underline hover:bg-surface-container-low transition-all">Dokumen</a>
        <div class="relative">
          <button onclick="toggleCardMenu({{ $p->id }})" class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all cursor-pointer border-none bg-transparent">
            <span class="material-symbols-outlined">more_vert</span>
          </button>
          <div id="cardMenu{{ $p->id }}" class="hidden absolute right-0 top-full mt-1 bg-white border border-outline-variant rounded-xl shadow-lg z-10 min-w-[140px] overflow-hidden">
            <button onclick="openEditModal({{ $p->id }})" class="flex items-center gap-2 w-full px-4 py-2.5 text-left text-label-md text-on-surface hover:bg-surface-container-low transition-all cursor-pointer border-none bg-transparent">
              <span class="material-symbols-outlined text-[18px]">edit</span> Edit
            </button>
            <form method="POST" action="{{ route('petugas.pasien-delete') }}" onsubmit="return confirm('Hapus pasien {{ $p->nama_pasien }}?')">
              @csrf
              <input type="hidden" name="id" value="{{ $p->id }}">
              <button type="submit" class="flex items-center gap-2 w-full px-4 py-2.5 text-left text-label-md text-error hover:bg-error-container/20 transition-all cursor-pointer border-none bg-transparent">
                <span class="material-symbols-outlined text-[18px]">delete</span> Hapus
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="col-span-3 text-center py-12 text-on-surface-variant">Belum ada pasien.</div>
  @endforelse
</div>

{{-- Modal Edit --}}
<div id="editModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
  <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="tutupEditModal()"></div>
  <div class="relative bg-white w-full max-w-2xl rounded-xl shadow-2xl overflow-hidden max-h-[90vh] overflow-y-auto">
    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container flex justify-between items-center sticky top-0 bg-white z-10">
      <h3 class="font-headline-md text-headline-md text-primary font-bold">Edit Pasien</h3>
      <button class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-all cursor-pointer border-none bg-transparent" onclick="tutupEditModal()">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <form id="editForm" method="POST" action="{{ route('petugas.pasien-update') }}" class="p-6">
      @csrf
      <input type="hidden" name="id" id="edit_id">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-4">
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Nama Lengkap</label>
            <input type="text" name="nama_pasien" id="edit_nama" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">NIK</label>
            <input type="text" name="nik_dummy" id="edit_nik" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" maxlength="16" required>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tgl Lahir</label>
              <input type="date" name="tanggal_lahir" id="edit_tgl" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
            </div>
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Jenis Kelamin</label>
              <select name="jenis_kelamin" id="edit_jk" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
              </select>
            </div>
          </div>
        </div>
        <div class="space-y-4">
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Kategori Pasien</label>
            <select name="kategori_pasien" id="edit_kategori" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
              @foreach (['lansia'=>'Lansia','hipertensi'=>'Hipertensi','diabetes'=>'Diabetes','post_stroke'=>'Post Stroke','hamil'=>'Ibu Hamil','anak'=>'Anak','bayi'=>'Bayi','pasca_rawat'=>'Pasca Rawat','lainnya'=>'Lainnya'] as $val => $label)
                <option value="{{ $val }}">{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">HP Keluarga</label>
            <input type="tel" name="nomor_hp_keluarga" id="edit_hp" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Alamat</label>
            <textarea name="alamat" id="edit_alamat" rows="3" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required></textarea>
          </div>
          <div class="grid grid-cols-2 gap-2">
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Latitude</label>
              <input type="text" name="latitude" id="edit_lat" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Opsional">
            </div>
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Longitude</label>
              <input type="text" name="longitude" id="edit_lng" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Opsional">
            </div>
          </div>
        </div>
      </div>
      <div class="mt-8 flex justify-end gap-3 pt-6 border-t border-outline-variant">
        <button type="button" class="px-6 py-2.5 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container transition-all cursor-pointer border-none bg-transparent" onclick="tutupEditModal()">Batal</button>
        <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg font-label-md hover:shadow-lg hover:bg-primary/90 transition-all flex items-center gap-2 cursor-pointer border-none">
          <span class="material-symbols-outlined">save</span> Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleCardMenu(id) {
  var menu = document.getElementById('cardMenu' + id);
  menu.classList.toggle('hidden');
}

document.addEventListener('click', function (e) {
  document.querySelectorAll('[id^="cardMenu"]').forEach(function (el) {
    if (!el.closest('.relative')) {
      el.classList.add('hidden');
    }
  });
});

var pasienData = @json($pasienList);

function openEditModal(id) {
  var p = pasienData.find(function (x) { return x.id === id; });
  if (!p) return;

  document.getElementById('edit_id').value = p.id;
  document.getElementById('edit_nama').value = p.nama_pasien;
  document.getElementById('edit_nik').value = p.nik_dummy;
  document.getElementById('edit_tgl').value = p.tanggal_lahir;
  document.getElementById('edit_jk').value = p.jenis_kelamin;
  document.getElementById('edit_kategori').value = p.kategori_pasien;
  document.getElementById('edit_hp').value = p.nomor_hp_keluarga;
  document.getElementById('edit_alamat').value = p.alamat || '';
  document.getElementById('edit_lat').value = p.latitude || '';
  document.getElementById('edit_lng').value = p.longitude || '';

  document.getElementById('editModal').classList.remove('hidden');
  document.body.style.overflow = 'hidden';
}

function tutupEditModal() {
  document.getElementById('editModal').classList.add('hidden');
  document.body.style.overflow = 'auto';
}
</script>
@endsection
