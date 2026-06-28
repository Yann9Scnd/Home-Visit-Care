@extends('layouts.admin')

@section('title', 'Detail Konsultasi')
@section('header-title', 'Detail Konsultasi')

@section('header-actions')
<div class="flex items-center gap-4">
  <a href="{{ route('admin.konsultasi') }}" class="text-on-surface-variant hover:text-primary transition-all no-underline flex items-center gap-1">
    <span class="material-symbols-outlined">arrow_back</span>
    <span class="font-label-md">Kembali</span>
  </a>
</div>
@endsection

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
  <div class="bg-white rounded-xl border border-outline-variant p-8 shadow-[0_4px_12px_rgba(15,39,68,0.05)]">
    <div class="flex items-start gap-4 mb-6">
      <div class="w-16 h-16 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-xl">
        {{ strtoupper(substr($konsultasi->pasien->nama_pasien, 0, 2)) }}
      </div>
      <div class="flex-1">
        <h3 class="font-headline-md text-headline-md text-primary">{{ $konsultasi->pasien->nama_pasien }}</h3>
        <p class="text-label-sm text-outline">{{ $konsultasi->pasien->kode_pasien }}</p>
        <div class="flex flex-wrap gap-2 mt-2">
          <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant text-label-sm">{{ $konsultasi->pasien->kategori_pasien }}</span>
          @php
            $statusMap = ['baru' => ['label' => 'Baru', 'class' => 'bg-error text-white'], 'dibaca' => ['label' => 'Dibaca', 'class' => 'bg-warning text-dark'], 'ditindaklanjuti' => ['label' => 'Ditindaklanjuti', 'class' => 'bg-secondary text-white']];
          @endphp
          <span class="px-3 py-1 rounded-full text-label-sm {{ $statusMap[$konsultasi->status]['class'] }}">{{ $statusMap[$konsultasi->status]['label'] }}</span>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8 p-4 bg-surface-container-low rounded-lg">
      <div>
        <p class="text-label-sm text-outline">NIK</p>
        <p class="font-label-md text-primary">{{ $konsultasi->pasien->nik_dummy }}</p>
      </div>
      <div>
        <p class="text-label-sm text-outline">HP Keluarga</p>
        <p class="font-label-md text-primary">{{ $konsultasi->pasien->nomor_hp_keluarga }}</p>
      </div>
      <div>
        <p class="text-label-sm text-outline">Tanggal Konsultasi</p>
        <p class="font-label-md text-primary">{{ $konsultasi->created_at->format('d M Y H:i') }}</p>
      </div>
      <div>
        <p class="text-label-sm text-outline">Alamat</p>
        <p class="font-label-md text-primary">{{ $konsultasi->pasien->alamat ?? '-' }}</p>
      </div>
    </div>

    <div class="mb-8">
      <h4 class="font-label-md text-label-md text-primary font-semibold mb-3 flex items-center gap-2">
        <span class="material-symbols-outlined">forum</span> Pesan Konsultasi
      </h4>
      <div class="p-4 bg-primary-fixed/20 rounded-lg border border-outline-variant">
        <p class="text-body-md text-on-surface leading-relaxed">{{ $konsultasi->pesan }}</p>
      </div>
    </div>

    <div class="flex items-center justify-between pt-6 border-t border-outline-variant">
      <div class="flex items-center gap-2 text-on-surface-variant">
        <span class="material-symbols-outlined text-sm">schedule</span>
        <span class="text-label-sm">Dikirim {{ $konsultasi->created_at->diffForHumans() }}</span>
      </div>
      <div class="flex items-center gap-3">
        @if ($konsultasi->status !== 'ditindaklanjuti')
          <form method="POST" action="{{ route('admin.konsultasi-status', $konsultasi->id) }}">
            @csrf
            <input type="hidden" name="status" value="ditindaklanjuti">
            <button type="submit" class="flex items-center gap-2 bg-secondary text-white px-5 py-2.5 rounded-lg font-label-md hover:opacity-90 transition-all">
              <span class="material-symbols-outlined">check_circle</span> Tandai Selesai
            </button>
          </form>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
