@extends('layouts.petugas')

@section('title', 'Dokumen')

@section('header-actions')
<a href="{{ route('petugas.pasien') }}" class="text-secondary font-label-md no-underline hover:underline">
  &larr; Kembali
</a>
@endsection

@section('content')
<div class="max-w-2xl mx-auto w-full space-y-6">
  <div class="bg-white rounded-xl border border-outline-variant p-6">
    <h4 class="font-label-md font-semibold mb-2">{{ $pasien->nama_pasien }}</h4>
    <p class="text-label-sm text-on-surface-variant">Kode: {{ $pasien->kode_pasien }}</p>
  </div>

  <div class="bg-white rounded-xl border border-outline-variant p-6">
    <h4 class="font-label-md text-label-md text-primary font-semibold mb-5">Upload Dokumen Baru</h4>
    <form method="POST" enctype="multipart/form-data" action="{{ route('petugas.dokumen', $pasienId) }}" class="space-y-4">
      @csrf
      <div>
        <label class="block font-label-sm text-on-surface-variant mb-1">File (max 5MB)</label>
        <input type="file" name="file"
               class="w-full bg-surface-container border-outline-variant rounded-lg px-4 py-2 focus:border-secondary outline-none"
               accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" required>
      </div>
      <div>
        <label class="block font-label-sm text-on-surface-variant mb-1">Tipe Dokumen</label>
        <select name="tipe_dokumen"
                class="w-full bg-surface-container border-outline-variant rounded-lg px-4 py-2 focus:border-secondary outline-none">
          <option value="foto">Foto</option>
          <option value="resep">Resep</option>
          <option value="surat_rujukan">Surat Rujukan</option>
          <option value="hasil_lab">Hasil Lab</option>
          <option value="lainnya">Lainnya</option>
        </select>
      </div>
      <div>
        <label class="block font-label-sm text-on-surface-variant mb-1">Keterangan (opsional)</label>
        <textarea name="keterangan" rows="2"
                  class="w-full bg-surface-container border-outline-variant rounded-lg px-4 py-2 focus:border-secondary outline-none"></textarea>
      </div>
      <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg font-label-md hover:opacity-90 transition-all">Upload</button>
    </form>
  </div>

  <div class="bg-white rounded-xl border border-outline-variant p-6">
    <h4 class="font-label-md text-label-md text-primary font-semibold mb-5">Dokumen Tersimpan ({{ $dokumen->count() }})</h4>
    @if ($dokumen->isEmpty())
      <p class="text-on-surface-variant">Belum ada dokumen.</p>
    @else
      <div class="space-y-3">
        @foreach ($dokumen as $d)
          <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low border border-outline-variant">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-primary">description</span>
              <div>
                <p class="font-label-md">{{ $d->nama_file }}</p>
                <p class="text-label-sm text-on-surface-variant">
                  {{ $d->tipe_dokumen }}
                  @if ($d->ukuran_file)
                    &middot; {{ round($d->ukuran_file / 1024, 1) }} KB
                  @endif
                </p>
              </div>
            </div>
            <div class="flex gap-2">
              @php $url = $d->path ? asset('storage/' . str_replace('public/', '', $d->path)) : '#'; @endphp
              <a href="{{ $url }}" target="_blank"
                 class="px-3 py-1 rounded-lg border border-outline-variant text-label-sm no-underline hover:bg-surface-container-low transition-all">Lihat</a>
              <form method="POST" action="{{ route('petugas.dokumen.hapus') }}"
                    onsubmit="return confirm('Hapus dokumen ini?');" class="inline">
                @csrf
                <input type="hidden" name="dokumen_id" value="{{ $d->id }}">
                <input type="hidden" name="pasien_id" value="{{ $pasienId }}">
                <button type="submit" class="px-3 py-1 rounded-lg border border-error text-error text-label-sm hover:bg-error-container transition-all cursor-pointer">Hapus</button>
              </form>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</div>
@endsection
