@extends('layouts.admin')

@section('title', 'Konsultasi Masuk')
@section('header-title', 'Konsultasi Masuk')

@section('header-actions')
<div class="flex flex-wrap gap-2">
  <a href="{{ route('admin.konsultasi') }}" class="px-4 py-2 rounded-lg font-label-md {{ !$filterStatus ? 'bg-primary text-white' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high' }} transition-all no-underline">Semua</a>
  <a href="{{ route('admin.konsultasi', ['status' => 'baru']) }}" class="px-4 py-2 rounded-lg font-label-md {{ $filterStatus === 'baru' ? 'bg-primary text-white' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high' }} transition-all no-underline relative">Baru @if ($countBaru > 0)<span class="absolute -top-1 -right-1 w-5 h-5 bg-error text-white text-[10px] rounded-full flex items-center justify-center font-bold">{{ $countBaru }}</span>@endif</a>
  <a href="{{ route('admin.konsultasi', ['status' => 'dibaca']) }}" class="px-4 py-2 rounded-lg font-label-md {{ $filterStatus === 'dibaca' ? 'bg-primary text-white' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high' }} transition-all no-underline">Dibaca</a>
  <a href="{{ route('admin.konsultasi', ['status' => 'ditindaklanjuti']) }}" class="px-4 py-2 rounded-lg font-label-md {{ $filterStatus === 'ditindaklanjuti' ? 'bg-primary text-white' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high' }} transition-all no-underline">Ditindaklanjuti</a>
</div>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-outline-variant overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-surface-container-low border-b border-outline-variant">
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Tanggal</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Pasien</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Kontak</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Pesan</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Status</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-outline-variant">
        @forelse ($konsultasi as $k)
          <tr class="hover:bg-primary/5 transition-colors {{ $k->status === 'baru' ? 'bg-primary/5' : '' }}">
            <td class="px-6 py-4 text-label-sm text-on-surface-variant whitespace-nowrap">{{ $k->created_at->format('d M Y H:i') }}</td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container font-bold text-xs">{{ strtoupper(substr($k->pasien->nama_pasien, 0, 2)) }}</div>
                <div>
                  <p class="font-label-md text-on-surface">{{ $k->pasien->nama_pasien }}</p>
                  <p class="text-xs text-on-surface-variant">{{ $k->pasien->kode_pasien }}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 text-label-sm text-on-surface-variant">{{ $k->pasien->nomor_hp_keluarga }}</td>
            <td class="px-6 py-4 max-w-xs">
              <p class="text-body-md text-on-surface truncate">{{ $k->pesan }}</p>
            </td>
            <td class="px-6 py-4">
              @php
                $statusMap = ['baru' => ['label' => 'Baru', 'class' => 'bg-error text-white'], 'dibaca' => ['label' => 'Dibaca', 'class' => 'bg-warning text-dark'], 'ditindaklanjuti' => ['label' => 'Ditindaklanjuti', 'class' => 'bg-secondary text-white']];
              @endphp
              <span class="px-3 py-1 rounded-full text-label-sm {{ $statusMap[$k->status]['class'] }}">{{ $statusMap[$k->status]['label'] }}</span>
            </td>
            <td class="px-6 py-4 text-right">
              <a href="{{ route('admin.konsultasi-detail', $k->id) }}" class="inline-flex items-center gap-1 text-secondary font-label-md no-underline hover:underline">
                <span>Detail</span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
              </a>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="px-6 py-12 text-center text-on-surface-variant">Belum ada konsultasi masuk.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($konsultasi->hasPages())
    <div class="px-6 py-4 bg-surface-container-low border-t border-outline-variant">
      {{ $konsultasi->links() }}
    </div>
  @endif
</div>
@endsection
