@extends('layouts.admin')

@section('title', 'Kelola Petugas')
@section('header-title', 'Kelola Petugas Medis')

@section('header-actions')
<button onclick="toggleModal('petugasModal')"
        class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-lg font-label-md hover:opacity-90 transition-all shadow-sm">
  <span class="material-symbols-outlined">add</span>
  Tambah Petugas
</button>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
  @forelse ($petugasList as $pt)
    <div class="bg-white rounded-xl border border-outline-variant p-6 shadow-[0_4px_12px_rgba(15,39,68,0.05)] hover:shadow-lg transition-all group relative">
      <div class="flex items-center gap-4 mb-4">
        <div class="w-14 h-14 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-xl">
          {{ strtoupper(substr($pt->name, 0, 2)) }}
        </div>
        <div class="flex-1">
          <p class="font-label-md text-label-md text-primary font-semibold">{{ $pt->name }}</p>
          <p class="text-label-sm text-outline">{{ $pt->email }}</p>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant text-label-sm">{{ ucfirst($pt->role) }}</span>
      </div>
      <form method="POST" class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity" onsubmit="return confirm('Hapus petugas {{ $pt->name }}?')">
        @csrf
        <input type="hidden" name="_action" value="delete">
        <input type="hidden" name="id" value="{{ $pt->id }}">
        <button type="submit" class="p-2 text-on-surface-variant hover:text-error hover:bg-error-container/30 rounded-lg transition-all">
          <span class="material-symbols-outlined">delete</span>
        </button>
      </form>
    </div>
  @empty
    <div class="col-span-3 text-center py-12 text-on-surface-variant">Belum ada petugas.</div>
  @endforelse
</div>

<!-- Modal Tambah Petugas -->
<div class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" id="petugasModal">
  <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="toggleModal('petugasModal')"></div>
  <div class="relative bg-white w-full max-w-md rounded-xl shadow-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container flex justify-between items-center">
      <h3 class="font-headline-md text-headline-md text-primary font-bold">Tambah Petugas Medis</h3>
      <button class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-all" onclick="toggleModal('petugasModal')">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.petugas') }}" class="p-6 space-y-5">
      @csrf
      <input type="hidden" name="_action" value="store">
      <div>
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Nama Lengkap <span class="text-error">*</span></label>
        <input type="text" name="name" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Nama petugas" required>
      </div>
      <div>
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Email <span class="text-error">*</span></label>
        <input type="email" name="email" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="email@simonik.id" required>
      </div>
      <div>
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Password Awal <span class="text-error">*</span></label>
        <input type="password" name="password" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Min. 8 karakter" minlength="8" required>
      </div>
      <div class="mt-8 flex justify-end gap-3 pt-6 border-t border-outline-variant">
        <button type="button" class="px-6 py-2.5 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container transition-all" onclick="toggleModal('petugasModal')">Batal</button>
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
