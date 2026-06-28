@extends('layouts.petugas')

@section('title', 'Riwayat Monitoring')

@section('content')
@if (session('success'))
  <div class="bg-success-container text-success px-4 py-3 rounded-lg font-label-sm mb-6">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-xl border border-outline-variant overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left">
      <thead><tr class="bg-surface-container-low border-b border-outline-variant">
        <th class="px-6 py-4 font-label-sm text-outline uppercase">Pasien</th>
        <th class="px-6 py-4 font-label-sm text-outline uppercase">Tanggal</th>
        <th class="px-6 py-4 font-label-sm text-outline uppercase">TD</th>
        <th class="px-6 py-4 font-label-sm text-outline uppercase">Suhu</th>
        <th class="px-6 py-4 font-label-sm text-outline uppercase">Keluhan</th>
        <th class="px-6 py-4 font-label-sm text-outline uppercase">Status</th>
        <th class="px-6 py-4 font-label-sm text-outline uppercase">Aksi</th>
      </tr></thead>
      <tbody class="divide-y divide-outline-variant">
        @forelse ($monitoringList as $m)
          <tr class="hover:bg-surface-container-low transition-colors group">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-xs">
                  {{ strtoupper(substr($m->pasien->nama_pasien ?? 'XX', 0, 2)) }}
                </div>
                <span class="font-label-md text-primary">{{ $m->pasien->nama_pasien ?? '-' }}</span>
              </div>
            </td>
            <td class="px-6 py-4 text-on-surface">{{ \Carbon\Carbon::parse($m->tanggal_monitoring)->format('d M Y') }}</td>
            <td class="px-6 py-4 font-label-md text-primary">{{ $m->tekanan_darah }}</td>
            <td class="px-6 py-4">{{ $m->suhu_tubuh }} &deg;C</td>
            <td class="px-6 py-4 text-on-surface-variant max-w-[180px] truncate">{{ $m->keluhan ?? '-' }}</td>
            <td class="px-6 py-4">
              @php $badge = $m->statusBadge(); @endphp
              <span class="px-3 py-1 {{ $badge['class'] }} text-label-sm rounded-full">{{ $badge['label'] }}</span>
            </td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-2">
                <a href="{{ route('petugas.monitoring-edit', $m->id) }}" class="p-1.5 text-secondary hover:bg-secondary-container/30 rounded-lg transition-all no-underline flex items-center">
                  <span class="material-symbols-outlined text-[20px]">edit</span>
                </a>
                <form method="POST" action="{{ route('petugas.monitoring-delete') }}" onsubmit="return confirm('Hapus data monitoring {{ $m->pasien->nama_pasien ?? '' }} tanggal {{ \Carbon\Carbon::parse($m->tanggal_monitoring)->format('d M Y') }}?')">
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
          <tr><td colspan="7" class="px-6 py-12 text-center text-on-surface-variant">Belum ada data monitoring.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
