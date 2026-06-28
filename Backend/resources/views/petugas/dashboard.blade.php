@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
  <div class="bg-white rounded-xl border border-outline-variant p-6">
    <div class="p-3 bg-primary-fixed rounded-lg w-fit mb-4"><span class="material-symbols-outlined text-primary">today</span></div>
    <p class="text-label-sm text-outline uppercase">Kunjungan Hari Ini</p>
    <p class="font-headline-lg text-headline-lg text-primary mt-1">{{ $kunjunganHari }}</p>
  </div>
  <div class="bg-white rounded-xl border border-outline-variant p-6">
    <div class="p-3 bg-secondary-container rounded-lg w-fit mb-4"><span class="material-symbols-outlined text-secondary">group</span></div>
    <p class="text-label-sm text-outline uppercase">Pasien Ditangani</p>
    <p class="font-headline-lg text-headline-lg text-primary mt-1">{{ $pasienDitangani }}</p>
  </div>
  <div class="bg-white rounded-xl border border-outline-variant p-6">
    <div class="p-3 bg-tertiary-fixed rounded-lg w-fit mb-4"><span class="material-symbols-outlined text-on-tertiary-container">event</span></div>
    <p class="text-label-sm text-outline uppercase">Jadwal Tersisa</p>
    <p class="font-headline-lg text-headline-lg text-primary mt-1">{{ $jadwalTersisa }}</p>
  </div>
</div>

@if ($nextVisit)
  <div class="mt-gutter bg-secondary-container rounded-xl p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
    <div class="flex items-center gap-4">
      <span class="material-symbols-outlined text-[40px] text-secondary shrink-0">event_upcoming</span>
      <div>
        <p class="font-label-md text-primary font-semibold">Kunjungan Berikutnya</p>
        <p class="text-body-md text-primary">{{ $nextVisit->pasien->nama_pasien ?? '-' }} — {{ $nextVisit->jam_mulai }} WIB</p>
      </div>
    </div>
    <a href="{{ route('petugas.jadwal') }}" class="text-on-secondary-container font-label-md no-underline hover:underline shrink-0">Lihat Semua</a>
  </div>
@endif

<div class="mt-gutter bg-white rounded-xl border border-outline-variant overflow-hidden">
  <div class="px-6 py-4 border-b border-outline-variant">
    <h4 class="font-label-md text-label-md text-primary font-semibold">Monitoring Terbaru</h4>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left">
      <thead><tr class="bg-surface-container-low">
        <th class="px-6 py-3 font-label-sm text-outline uppercase">Pasien</th>
        <th class="px-6 py-3 font-label-sm text-outline uppercase">TD</th>
        <th class="px-6 py-3 font-label-sm text-outline uppercase">Tanggal</th>
        <th class="px-6 py-3 font-label-sm text-outline uppercase">Status</th>
      </tr></thead>
      <tbody class="divide-y divide-outline-variant">
        @forelse ($monList as $m)
          <tr class="hover:bg-surface-container-low">
            <td class="px-6 py-4 font-label-md text-primary">{{ $m->pasien->nama_pasien ?? '-' }}</td>
            <td class="px-6 py-4 font-label-md text-primary">{{ $m->tekanan_darah }}</td>
            <td class="px-6 py-4 text-on-surface-variant">{{ \Carbon\Carbon::parse($m->tanggal_monitoring)->format('d M Y') }}</td>
            <td class="px-6 py-4">
              @php $badge = $m->statusBadge(); @endphp
              <span class="px-3 py-1 {{ $badge['class'] }} text-label-sm rounded-full">{{ $badge['label'] }}</span>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="px-6 py-8 text-center text-on-surface-variant">Belum ada monitoring.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
