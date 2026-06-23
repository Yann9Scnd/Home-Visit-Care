<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('admin');

$filterMonth = $_GET['bulan'] ?? date('Y-m');
$filterStatus = $_GET['status'] ?? '';

$resMon = apiGet('/monitoring', ['per_page' => 200]);
$allData = $resMon['body']['data']['data'] ?? [];

$dummy = [
    ['pasien'=>'Tn. Ahmad Subarjo','petugas'=>'Ns. Maya Sari','tgl'=>'2026-06-01','td'=>'120/80','suhu'=>36.5,'status'=>'stabil'],
    ['pasien'=>'Ny. Siti Rahmawati','petugas'=>'dr. Bambang','tgl'=>'2026-06-02','td'=>'145/95','suhu'=>37.0,'status'=>'perlu_kontrol'],
    ['pasien'=>'An. Kevin Pratama','petugas'=>'Ns. Maya Sari','tgl'=>'2026-06-03','td'=>'110/70','suhu'=>36.8,'status'=>'stabil'],
    ['pasien'=>'Tn. Ahmad Subarjo','petugas'=>'dr. Fitri','tgl'=>'2026-06-05','td'=>'130/85','suhu'=>36.6,'status'=>'stabil'],
    ['pasien'=>'Ny. Siti Rahmawati','petugas'=>'Ns. Maya Sari','tgl'=>'2026-06-07','td'=>'155/100','suhu'=>37.2,'status'=>'perlu_rujukan'],
];
$monitoringList = !empty($allData) ? $allData : $dummy;

if ($filterStatus) {
    $monitoringList = array_filter($monitoringList, fn($m) => ($m['status'] ?? '') === $filterStatus);
}

$stabilCount = count(array_filter($monitoringList, fn($m) => ($m['status'] ?? '') === 'stabil'));
$kontrolCount = count(array_filter($monitoringList, fn($m) => ($m['status'] ?? '') === 'perlu_kontrol'));
$rujukanCount = count(array_filter($monitoringList, fn($m) => ($m['status'] ?? '') === 'perlu_rujukan'));
$total = count($monitoringList);

$pageTitle = 'Laporan';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_admin.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">Laporan Monitoring</h2>
      <div class="flex items-center gap-4">
        <input type="month" name="bulan" value="<?php echo $filterMonth; ?>"
               class="border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2"
               onchange="window.location='?bulan='+this.value">
        <a href="<?php echo BASE_URL; ?>/pages/admin/export_pdf.php?type=monitoring&status=<?php echo urlencode($filterStatus); ?>" target="_blank"
           class="flex items-center gap-2 bg-secondary text-white px-5 py-2.5 rounded-lg font-label-md hover:opacity-90 transition-all no-underline">
          <span class="material-symbols-outlined">picture_as_pdf</span> Export PDF
        </a>
        <button class="flex items-center gap-2 border border-outline-variant text-on-surface-variant px-5 py-2.5 rounded-lg font-label-md hover:bg-surface-container-low transition-all" onclick="window.print()">
          <span class="material-symbols-outlined">print</span> Cetak
        </button>
      </div>
    </header>

    <div class="p-margin-desktop flex-1 space-y-6">
      <!-- Summary cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter">
        <div class="bg-white rounded-xl border border-outline-variant p-6">
          <p class="text-label-sm text-outline uppercase">Total Kunjungan</p>
          <p class="font-headline-lg text-headline-lg text-primary mt-1"><?php echo $total; ?></p>
        </div>
        <div class="bg-white rounded-xl border border-outline-variant p-6 border-l-4 border-l-secondary">
          <p class="text-label-sm text-outline uppercase">Stabil</p>
          <p class="font-headline-lg text-headline-lg text-secondary mt-1"><?php echo $stabilCount; ?></p>
          <p class="text-label-sm text-outline"><?php echo $total ? round($stabilCount/$total*100) : 0; ?>%</p>
        </div>
        <div class="bg-white rounded-xl border border-outline-variant p-6 border-l-4 border-l-tertiary-container">
          <p class="text-label-sm text-outline uppercase">Perlu Kontrol</p>
          <p class="font-headline-lg text-headline-lg text-on-tertiary-container mt-1"><?php echo $kontrolCount; ?></p>
          <p class="text-label-sm text-outline"><?php echo $total ? round($kontrolCount/$total*100) : 0; ?>%</p>
        </div>
        <div class="bg-white rounded-xl border border-outline-variant p-6 border-l-4 border-l-error">
          <p class="text-label-sm text-outline uppercase">Perlu Rujukan</p>
          <p class="font-headline-lg text-headline-lg text-error mt-1"><?php echo $rujukanCount; ?></p>
          <p class="text-label-sm text-outline"><?php echo $total ? round($rujukanCount/$total*100) : 0; ?>%</p>
        </div>
      </div>

      <!-- Table -->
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
              <?php foreach ($monitoringList as $m): ?>
              <?php $s = statusLabel($m['status'] ?? 'stabil'); ?>
              <tr class="hover:bg-surface-container-low transition-colors">
                <td class="px-6 py-4 font-label-md text-primary"><?php echo htmlspecialchars(is_array($m['pasien'] ?? null) ? ($m['pasien']['nama_pasien'] ?? '-') : ($m['pasien'] ?? '-')); ?></td>
                <td class="px-6 py-4 text-on-surface-variant"><?php echo htmlspecialchars(is_array($m['petugas'] ?? null) ? ($m['petugas']['name'] ?? '-') : ($m['petugas'] ?? '-')); ?></td>
                <td class="px-6 py-4 text-on-surface"><?php echo date('d M Y', strtotime($m['tgl'] ?? $m['tanggal_monitoring'])); ?></td>
                <td class="px-6 py-4 font-label-md text-primary"><?php echo htmlspecialchars($m['td'] ?? $m['tekanan_darah'] ?? '-'); ?></td>
                <td class="px-6 py-4"><?php echo ($m['suhu'] ?? $m['suhu_tubuh'] ?? '-'); ?> °C</td>
                <td class="px-6 py-4"><span class="px-3 py-1 <?php echo $s['class']; ?> text-label-sm rounded-full"><?php echo $s['label']; ?></span></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>
