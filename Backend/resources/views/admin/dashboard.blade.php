@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header-title', 'Dashboard SIMONIK')

@section('content')
<div class="max-w-container-max w-full mx-auto space-y-8">
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    @php
      $stats = [
        ['icon' => 'groups', 'bg' => 'bg-primary-fixed', 'color' => 'text-primary', 'badge' => 'Total', 'badgeClass' => 'text-secondary', 'label' => 'Total Pasien', 'value' => number_format($totalPasien)],
        ['icon' => 'monitor_heart', 'bg' => 'bg-secondary-fixed', 'color' => 'text-secondary', 'badge' => 'Hari Ini', 'badgeClass' => 'text-secondary', 'label' => 'Monitoring Hari Ini', 'value' => $monitoringHariIni],
        ['icon' => 'calendar_month', 'bg' => 'bg-tertiary-fixed', 'color' => 'text-tertiary', 'badge' => 'Bulan', 'badgeClass' => 'text-on-surface-variant', 'label' => 'Monitoring Bulan Ini', 'value' => $monitoringBulanIni],
        ['icon' => 'assignment_late', 'bg' => 'bg-error-container', 'color' => 'text-error', 'badge' => 'Kontrol', 'badgeClass' => 'text-error', 'label' => 'Perlu Kontrol', 'value' => $perluKontrol],
      ];
    @endphp
    @foreach ($stats as $s)
      <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant hover:shadow-[0_10px_25px_-5px_rgba(15,39,68,0.1)] hover:translate-y-[-2px] transition-all">
        <div class="flex items-center justify-between mb-4">
          <div class="p-3 {{ $s['bg'] }} rounded-lg {{ $s['color'] }}">
            <span class="material-symbols-outlined">{{ $s['icon'] }}</span>
          </div>
          <span class="font-bold text-label-sm {{ $s['badgeClass'] }}">{{ $s['badge'] }}</span>
        </div>
        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">{{ $s['label'] }}</p>
        <h3 class="font-headline-lg text-headline-lg text-primary mt-1">{{ $s['value'] }}</h3>
      </div>
    @endforeach
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-surface-container-lowest p-6 rounded-xl border border-outline-variant">
      <div class="flex items-center justify-between mb-6">
        <h4 class="font-headline-md text-[20px] text-primary">Monitoring Bulanan</h4>
      </div>
      <div class="h-64">
        <canvas id="monthlyChart"></canvas>
      </div>
    </div>
    <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant">
      <h4 class="font-headline-md text-[20px] text-primary mb-6">Status Pasien</h4>
      <div class="h-64 flex items-center justify-center">
        <canvas id="statusChart"></canvas>
      </div>
      <div class="mt-4 space-y-2">
        <div class="flex items-center justify-between">
          <span class="flex items-center gap-2 font-label-md text-on-surface-variant"><span class="w-3 h-3 rounded-full bg-primary"></span> Stabil</span>
          <span class="font-label-md text-primary">{{ $totalStabil }}</span>
        </div>
        <div class="flex items-center justify-between">
          <span class="flex items-center gap-2 font-label-md text-on-surface-variant"><span class="w-3 h-3 rounded-full bg-secondary"></span> Perlu Kontrol</span>
          <span class="font-label-md text-primary">{{ $perluKontrol }}</span>
        </div>
        <div class="flex items-center justify-between">
          <span class="flex items-center gap-2 font-label-md text-on-surface-variant"><span class="w-3 h-3 rounded-full bg-error"></span> Perlu Rujukan</span>
          <span class="font-label-md text-primary">{{ $perluRujukan }}</span>
        </div>
      </div>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant">
      <h4 class="font-headline-md text-[20px] text-primary mb-6">Top Petugas Bulan Ini</h4>
      @if ($topPetugas->isEmpty())
        <p class="text-on-surface-variant">Belum ada data.</p>
      @else
        <div class="space-y-4">
          @foreach ($topPetugas as $i => $p)
            <div class="flex items-center gap-3">
              <span class="w-6 text-center font-bold text-label-md {{ $i < 3 ? 'text-secondary' : 'text-on-surface-variant' }}">#{{ $i + 1 }}</span>
              <div class="w-9 h-9 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-xs">
                {{ strtoupper(substr($p->name, 0, 2)) }}
              </div>
              <div class="flex-1">
                <p class="font-label-md text-primary">{{ $p->name }}</p>
                <p class="text-label-sm text-on-surface-variant">{{ $p->monitoring_count }} monitoring</p>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
    <div class="lg:col-span-2 bg-surface-container-lowest p-6 rounded-xl border border-outline-variant">
      <h4 class="font-headline-md text-[20px] text-primary mb-6">Distribusi Kategori Pasien</h4>
      @if ($kategoriDistribution->isEmpty())
        <p class="text-on-surface-variant">Belum ada data.</p>
      @else
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          @foreach ($kategoriDistribution as $k)
            <div class="p-4 rounded-lg bg-surface-container-low text-center">
              <p class="font-headline-md text-headline-md text-primary font-bold">{{ $k->total }}</p>
              <p class="text-label-sm text-on-surface-variant mt-1">{{ ucfirst($k->kategori_pasien) }}</p>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>

  <div class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
    <div class="p-6 border-b border-outline-variant flex items-center justify-between">
      <h4 class="font-headline-md text-[20px] text-primary">Monitoring Terbaru</h4>
      <a href="{{ route('admin.monitoring') }}" class="text-secondary font-label-md no-underline hover:underline">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left">
        <thead>
          <tr class="bg-surface-container-low">
            <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Pasien</th>
            <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Vital</th>
            <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Waktu Kunjungan</th>
            <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Petugas</th>
            <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse ($recentMon as $m)
            <tr class="hover:bg-surface-container-low transition-colors">
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center font-bold text-primary text-xs">{{ strtoupper(substr($m->pasien->nama_pasien ?? 'XX', 0, 2)) }}</div>
                  <div>
                    <p class="font-label-md text-primary">{{ $m->pasien->nama_pasien ?? '-' }}</p>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="flex gap-4">
                  <div><p class="text-[10px] text-on-surface-variant uppercase font-bold">TD</p><p class="font-label-md text-primary">{{ $m->tekanan_darah }}</p></div>
                  <div><p class="text-[10px] text-on-surface-variant uppercase font-bold">Suhu</p><p class="font-label-md text-primary">{{ $m->suhu_tubuh }}°C</p></div>
                </div>
              </td>
              <td class="px-6 py-4 text-on-surface font-body-md">{{ \Carbon\Carbon::parse($m->tanggal_monitoring)->format('d M Y') }}</td>
              <td class="px-6 py-4 font-label-md text-on-surface-variant">{{ $m->petugas->name ?? '-' }}</td>
              <td class="px-6 py-4">
                @php $badge = $m->statusBadge(); @endphp
                <span class="px-3 py-1 {{ $badge['class'] }} text-[11px] font-bold rounded-full">{{ $badge['label'] }}</span>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="px-6 py-8 text-center text-on-surface-variant">Belum ada data monitoring.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var isDark = document.documentElement.classList.contains('dark');
var chartText = isDark ? '#c6c5d0' : '#44474d';
var chartGrid = isDark ? '#323036' : '#e3e2e5';

var monthLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
var monthData = new Array(12).fill(0);
@foreach ($monthlyData as $md)
  @php $parts = explode('-', $md->bulan); @endphp
  monthData[{{ (int)$parts[1] - 1 }}] = {{ $md->total }};
@endforeach

new Chart(document.getElementById('monthlyChart'), {
    type: 'line',
    data: {
        labels: monthLabels,
        datasets: [{
            label: 'Jumlah Kunjungan',
            data: monthData,
            borderColor: '#7ed99e',
            backgroundColor: isDark ? 'rgba(126,217,158,.15)' : 'rgba(0,109,61,.1)',
            fill: true, tension: .4, pointRadius: 4, pointBackgroundColor: '#7ed99e'
        }]
    },
    options: { responsive:true, maintainAspectRatio:false, plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true, ticks:{ color:chartText }, grid:{ color:chartGrid } }, x:{ ticks:{ color:chartText }, grid:{ display:false } } } }
});

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Stabil','Perlu Kontrol','Perlu Rujukan'],
        datasets: [{ data:[{{ $totalStabil }},{{ $perluKontrol }},{{ $perluRujukan }}], backgroundColor:['#7ed99e','#d99c1a','#ffb4ab'], borderWidth:0, hoverOffset:10 }]
    },
    options: { responsive:true, maintainAspectRatio:false, cutout:'70%', plugins:{ legend:{ display:false } } }
});
</script>
@endsection
