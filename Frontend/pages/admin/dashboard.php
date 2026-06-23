<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('admin');

$resDashboard = apiGet('/dashboard');
$dashData     = $resDashboard['body']['data'] ?? [];
$resMon       = apiGet('/monitoring');

$totalPasien    = $dashData['total_pasien'] ?? 1284;
$perluKontrol   = $dashData['pasien_perlu_kontrol'] ?? 18;
$perluRujukan   = $dashData['pasien_perlu_rujukan'] ?? 5;
$monitoringHari = $dashData['monitoring_hari_ini'] ?? 42;
$monitoringBulan = $dashData['monitoring_bulan_ini'] ?? 0;
$pasienStabil   = $dashData['pasien_stabil'] ?? 0;
$topPetugas     = $dashData['top_petugas'] ?? [];
$kategoriDist   = $dashData['kategori_distribution'] ?? [];
$monthlyData    = $dashData['monthly_data'] ?? [];
$recentList     = $resMon['body']['data']['data'] ?? [];

$pageTitle = 'Dashboard';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_admin.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <!-- Header -->
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-surface-container-lowest shadow-sm sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary">Dashboard CareVisit Monitor</h2>
      <div class="flex items-center gap-4">
        <div class="relative">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
          <input type="text" class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-full text-label-md font-label-md focus:ring-2 focus:ring-secondary w-64 transition-all" placeholder="Cari data pasien...">
        </div>
        <div class="flex items-center gap-3 pl-4 border-l border-outline-variant">
          <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold">
            <?php echo strtoupper(substr(currentUser()['name'] ?? 'A', 0, 2)); ?>
          </div>
          <div class="flex flex-col">
            <span class="font-label-md text-label-md text-primary"><?php echo htmlspecialchars(currentUser()['name'] ?? 'Dr. Sarah Wijaya'); ?></span>
            <span class="text-[10px] uppercase font-bold text-secondary tracking-wider">Administrator</span>
          </div>
        </div>
      </div>
    </header>

    <!-- Content -->
    <div class="p-8 max-w-container-max w-full mx-auto space-y-8">
      <!-- Stat Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $stats = [
          ['icon' => 'groups',             'bg' => 'bg-primary-fixed',     'color' => 'text-primary',     'badge' => 'Total',  'badgeClass' => 'text-secondary', 'label' => 'Total Pasien',          'value' => number_format($totalPasien)],
          ['icon' => 'monitor_heart',      'bg' => 'bg-secondary-fixed',   'color' => 'text-secondary',   'badge' => 'Live',   'badgeClass' => 'text-secondary', 'label' => 'Monitoring Hari Ini',   'value' => $monitoringHari],
          ['icon' => 'calendar_month',     'bg' => 'bg-tertiary-fixed',    'color' => 'text-tertiary',    'badge' => 'Bulan',  'badgeClass' => 'text-on-surface-variant', 'label' => 'Monitoring Bulan Ini', 'value' => $monitoringBulan],
          ['icon' => 'assignment_late',    'bg' => 'bg-error-container',   'color' => 'text-error',       'badge' => 'Kontrol','badgeClass' => 'text-error',     'label' => 'Perlu Kontrol',        'value' => $perluKontrol],
        ];
        foreach ($stats as $s):
        ?>
          <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant hover:shadow-[0_10px_25px_-5px_rgba(15,39,68,0.1)] hover:translate-y-[-2px] transition-all">
            <div class="flex items-center justify-between mb-4">
              <div class="p-3 <?php echo $s['bg']; ?> rounded-lg <?php echo $s['color']; ?>">
                <span class="material-symbols-outlined"><?php echo $s['icon']; ?></span>
              </div>
              <span class="font-bold text-label-sm <?php echo $s['badgeClass']; ?>"><?php echo $s['badge']; ?></span>
            </div>
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest"><?php echo $s['label']; ?></p>
            <h3 class="font-headline-lg text-headline-lg text-primary mt-1"><?php echo $s['value']; ?></h3>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Charts Row -->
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
              <span class="font-label-md text-primary"><?php echo $pasienStabil; ?></span>
            </div>
            <div class="flex items-center justify-between">
              <span class="flex items-center gap-2 font-label-md text-on-surface-variant"><span class="w-3 h-3 rounded-full bg-secondary"></span> Perlu Kontrol</span>
              <span class="font-label-md text-primary"><?php echo $perluKontrol; ?></span>
            </div>
            <div class="flex items-center justify-between">
              <span class="flex items-center gap-2 font-label-md text-on-surface-variant"><span class="w-3 h-3 rounded-full bg-error"></span> Perlu Rujukan</span>
              <span class="font-label-md text-primary"><?php echo $perluRujukan; ?></span>
            </div>
          </div>
        </div>
      </div>

      <!-- Top Petugas & Kategori -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant">
          <h4 class="font-headline-md text-[20px] text-primary mb-6">Top Petugas Bulan Ini</h4>
          <?php if (empty($topPetugas)): ?>
            <p class="text-on-surface-variant">Belum ada data.</p>
          <?php else: ?>
            <div class="space-y-4">
              <?php $rank = 1; ?>
              <?php foreach ($topPetugas as $p): ?>
                <div class="flex items-center gap-3">
                  <span class="w-6 text-center font-bold text-label-md <?php echo $rank <= 3 ? 'text-secondary' : 'text-on-surface-variant'; ?>">#<?php echo $rank++; ?></span>
                  <div class="w-9 h-9 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-xs">
                    <?php echo strtoupper(substr($p['name'], 0, 2)); ?>
                  </div>
                  <div class="flex-1">
                    <p class="font-label-md text-primary"><?php echo htmlspecialchars($p['name']); ?></p>
                    <p class="text-label-sm text-on-surface-variant"><?php echo $p['monitoring_count']; ?> monitoring</p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
        <div class="lg:col-span-2 bg-surface-container-lowest p-6 rounded-xl border border-outline-variant">
          <h4 class="font-headline-md text-[20px] text-primary mb-6">Distribusi Kategori Pasien</h4>
          <?php if (empty($kategoriDist)): ?>
            <p class="text-on-surface-variant">Belum ada data.</p>
          <?php else: ?>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
              <?php foreach ($kategoriDist as $k): ?>
                <div class="p-4 rounded-lg bg-surface-container-low text-center">
                  <p class="font-headline-md text-headline-md text-primary font-bold"><?php echo $k['total']; ?></p>
                  <p class="text-label-sm text-on-surface-variant mt-1"><?php echo htmlspecialchars(ucfirst($k['kategori_pasien'])); ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Table -->
      <div class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
        <div class="p-6 border-b border-outline-variant flex items-center justify-between">
          <h4 class="font-headline-md text-[20px] text-primary">Monitoring Terbaru</h4>
          <a href="<?php echo BASE_URL; ?>/pages/admin/monitoring.php" class="text-secondary font-label-md no-underline hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left">
            <thead>
              <tr class="bg-surface-container-low">
                <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Pasien</th>
                <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Vitals</th>
                <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Waktu Kunjungan</th>
                <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Petugas</th>
                <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Status</th>
                <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase text-center">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
              <?php if (empty($recentList)): ?>
                <?php
                $dummy = [
                  ['initials'=>'BP','name'=>'Budi Prakoso','id'=>'#PV-8821','td'=>'120/80','hr'=>'78 bpm','time'=>'Hari ini, 09:15','officer'=>'Ns. Amalia','status'=>'stabil'],
                  ['initials'=>'SL','name'=>'Siti Lestari','id'=>'#PV-9201','td'=>'145/95','hr'=>'82 bpm','time'=>'Hari ini, 08:30','officer'=>'Dr. Hendra','status'=>'perlu_kontrol'],
                  ['initials'=>'AG','name'=>'Agus Gunawan','id'=>'#PV-7110','td'=>'160/100','hr'=>'95 bpm','time'=>'Kemarin, 16:45','officer'=>'Ns. Dedi','status'=>'perlu_rujukan'],
                ];
                foreach ($dummy as $row):
                  $s = statusLabel($row['status']);
                ?>
                <tr class="hover:bg-surface-container-low transition-colors">
                  <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center font-bold text-primary text-xs"><?php echo $row['initials']; ?></div>
                      <div>
                        <p class="font-label-md text-primary"><?php echo $row['name']; ?></p>
                        <p class="text-[12px] text-on-surface-variant"><?php echo $row['id']; ?></p>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4">
                    <div class="flex gap-4">
                      <div><p class="text-[10px] text-on-surface-variant uppercase font-bold">TD</p><p class="font-label-md text-primary"><?php echo $row['td']; ?></p></div>
                      <div><p class="text-[10px] text-on-surface-variant uppercase font-bold">HR</p><p class="font-label-md text-primary"><?php echo $row['hr']; ?></p></div>
                    </div>
                  </td>
                  <td class="px-6 py-4 text-on-surface font-body-md"><?php echo $row['time']; ?></td>
                  <td class="px-6 py-4 font-label-md text-on-surface-variant"><?php echo $row['officer']; ?></td>
                  <td class="px-6 py-4">
                    <span class="px-3 py-1 <?php echo $s['class']; ?> text-[11px] font-bold rounded-full"><?php echo strtoupper($s['label']); ?></span>
                  </td>
                  <td class="px-6 py-4 text-center">
                    <button class="material-symbols-outlined text-on-surface-variant hover:text-primary">more_vert</button>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <?php foreach ($recentList as $m):
                  $s   = statusLabel($m['status']);
                  $nm  = strtoupper(substr($m['pasien']['nama_pasien'] ?? 'XX', 0, 2));
                ?>
                <tr class="hover:bg-surface-container-low transition-colors">
                  <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center font-bold text-primary text-xs"><?php echo $nm; ?></div>
                      <div>
                        <p class="font-label-md text-primary"><?php echo htmlspecialchars($m['pasien']['nama_pasien'] ?? '-'); ?></p>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4"><p class="font-label-md text-primary"><?php echo htmlspecialchars($m['tekanan_darah']); ?></p></td>
                  <td class="px-6 py-4 text-on-surface font-body-md"><?php echo date('d M Y', strtotime($m['tanggal_monitoring'])); ?></td>
                  <td class="px-6 py-4 font-label-md text-on-surface-variant"><?php echo htmlspecialchars($m['petugas']['name'] ?? '-'); ?></td>
                  <td class="px-6 py-4"><span class="px-3 py-1 <?php echo $s['class']; ?> text-[11px] font-bold rounded-full"><?php echo strtoupper($s['label']); ?></span></td>
                  <td class="px-6 py-4 text-center"><button class="material-symbols-outlined text-on-surface-variant hover:text-primary">more_vert</button></td>
                </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Build monthly labels & data from PHP
var monthLabels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Des'];
var monthData = new Array(12).fill(0);
<?php foreach ($monthlyData as $md): ?>
  var parts = '<?php echo $md['bulan']; ?>'.split('-');
  var idx = parseInt(parts[1]) - 1;
  monthData[idx] = <?php echo $md['total']; ?>;
<?php endforeach; ?>

new Chart(document.getElementById('monthlyChart'), {
    type: 'line',
    data: {
        labels: monthLabels,
        datasets: [{
            label: 'Jumlah Kunjungan',
            data: monthData,
            borderColor: '#006d3d',
            backgroundColor: 'rgba(0,109,61,.1)',
            fill: true, tension: .4, pointRadius: 4, pointBackgroundColor: '#006d3d'
        }]
    },
    options: { responsive:true, maintainAspectRatio:false, plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true, grid:{ color:'#e3e2e5' } }, x:{ grid:{ display:false } } } }
});

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Stabil','Perlu Kontrol','Perlu Rujukan'],
        datasets: [{ data:[<?php echo $pasienStabil; ?>,<?php echo $perluKontrol; ?>,<?php echo $perluRujukan; ?>], backgroundColor:['#001229','#006d3d','#ba1a1a'], borderWidth:0, hoverOffset:10 }]
    },
    options: { responsive:true, maintainAspectRatio:false, cutout:'70%', plugins:{ legend:{ display:false } } }
});
</script>
