@extends('layouts.admin')

@section('title', 'Laporan')
@section('header-title', 'Laporan Monitoring')

@section('header-actions')
<div class="flex flex-wrap items-center gap-2">
  <input type="month" name="bulan" value="{{ date('Y-m') }}"
         class="bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2"
         onchange="window.location='{{ route('admin.laporan') }}?bulan='+this.value">
  <a href="{{ route('admin.laporan') }}?export=pdf&status={{ request('status') }}" target="_blank"
     class="flex items-center gap-2 bg-secondary text-white px-4 py-2.5 rounded-lg font-label-md hover:opacity-90 transition-all no-underline">
    <span class="material-symbols-outlined">picture_as_pdf</span> <span class="hidden sm:inline">Export PDF</span>
  </a>
  <button class="flex items-center gap-2 border border-outline-variant text-on-surface-variant px-4 py-2.5 rounded-lg font-label-md hover:bg-surface-container-low transition-all" onclick="window.print()">
    <span class="material-symbols-outlined">print</span> <span class="hidden sm:inline">Cetak</span>
  </button>
</div>
@endsection

@section('content')
<div class="space-y-6">
  <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter">
    <div class="bg-white rounded-xl border border-outline-variant p-6">
      <p class="text-label-sm text-outline uppercase">Total Kunjungan</p>
      <p class="font-headline-lg text-headline-lg text-primary mt-1">{{ $total }}</p>
    </div>
    <div class="bg-white rounded-xl border border-outline-variant p-6 border-l-4 border-l-secondary">
      <p class="text-label-sm text-outline uppercase">Stabil</p>
      <p class="font-headline-lg text-headline-lg text-secondary mt-1">{{ $stabilCount }}</p>
      <p class="text-label-sm text-outline">{{ $total ? round($stabilCount / $total * 100) : 0 }}%</p>
    </div>
    <div class="bg-white rounded-xl border border-outline-variant p-6 border-l-4 border-l-tertiary-container">
      <p class="text-label-sm text-outline uppercase">Perlu Kontrol</p>
      <p class="font-headline-lg text-headline-lg text-on-tertiary-container mt-1">{{ $kontrolCount }}</p>
      <p class="text-label-sm text-outline">{{ $total ? round($kontrolCount / $total * 100) : 0 }}%</p>
    </div>
    <div class="bg-white rounded-xl border border-outline-variant p-6 border-l-4 border-l-error">
      <p class="text-label-sm text-outline uppercase">Perlu Rujukan</p>
      <p class="font-headline-lg text-headline-lg text-error mt-1">{{ $rujukanCount }}</p>
      <p class="text-label-sm text-outline">{{ $total ? round($rujukanCount / $total * 100) : 0 }}%</p>
    </div>
  </div>

  <div class="bg-white rounded-xl border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-surface-container-low border-b border-outline-variant">
            <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Pasien</th>
            <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Petugas</th>
            <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Tanggal</th>
            <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">TD</th>
            <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Suhu</th>
            <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse ($monitoringList as $m)
            <tr class="hover:bg-surface-container-low transition-colors">
              <td class="px-6 py-4 font-label-md text-primary">{{ optional($m->pasien)->nama_pasien ?? '-' }}</td>
              <td class="px-6 py-4 text-on-surface-variant">{{ optional($m->petugas)->name ?? '-' }}</td>
              <td class="px-6 py-4 text-on-surface">{{ \Carbon\Carbon::parse($m->tanggal_monitoring)->format('d M Y') }}</td>
              <td class="px-6 py-4 font-label-md text-primary">{{ $m->tekanan_darah }}</td>
              <td class="px-6 py-4">{{ $m->suhu_tubuh }} °C</td>
              <td class="px-6 py-4">
                @php $badge = $m->statusBadge(); @endphp
                <span class="px-3 py-1 {{ $badge['class'] }} text-label-sm rounded-full">{{ $badge['label'] }}</span>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="px-6 py-12 text-center text-on-surface-variant">Belum ada data monitoring.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
