<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('petugas');

$userId = currentUser()['id'] ?? 0;

$res = apiGet('/monitoring', ['per_page' => 50]);
$monitoringList = $res['body']['data']['data'] ?? [];

if (empty($monitoringList)) {
    $monitoringList = [
        ['pasien'=>['nama_pasien'=>'Tn. Ahmad Subarjo'],'petugas'=>['name'=>'Ns. Maya Sari'],'tanggal_monitoring'=>date('Y-m-d'),'tekanan_darah'=>'120/80','suhu_tubuh'=>'36.5','keluhan'=>'Pusing ringan','status'=>'stabil'],
        ['pasien'=>['nama_pasien'=>'Ny. Siti Rahmawati'],'petugas'=>['name'=>'Ns. Maya Sari'],'tanggal_monitoring'=>date('Y-m-d', strtotime('-1 day')),'tekanan_darah'=>'145/95','suhu_tubuh'=>'37.0','keluhan'=>'Sesak napas','status'=>'perlu_kontrol'],
    ];
}

$pageTitle = 'Riwayat Monitoring';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_petugas.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">Riwayat Monitoring</h2>
      <input type="text" class="w-64 pl-10 pr-4 py-2 border border-outline rounded-lg text-label-md focus:ring-2 focus:ring-secondary outline-none" placeholder="Cari riwayat...">
    </header>

    <div class="p-margin-desktop flex-1">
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
            </tr></thead>
            <tbody class="divide-y divide-outline-variant">
              <?php foreach ($monitoringList as $m): $s = statusLabel($m['status'] ?? 'stabil'); ?>
              <tr class="hover:bg-surface-container-low transition-colors group">
                <td class="px-6 py-4">
                  <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-xs">
                      <?php echo strtoupper(substr($m['pasien']['nama_pasien'] ?? 'XX', 0, 2)); ?>
                    </div>
                    <span class="font-label-md text-primary"><?php echo htmlspecialchars($m['pasien']['nama_pasien'] ?? '-'); ?></span>
                  </div>
                </td>
                <td class="px-6 py-4 text-on-surface"><?php echo date('d M Y', strtotime($m['tanggal_monitoring'])); ?></td>
                <td class="px-6 py-4 font-label-md text-primary"><?php echo htmlspecialchars($m['tekanan_darah'] ?? '-'); ?></td>
                <td class="px-6 py-4"><?php echo htmlspecialchars($m['suhu_tubuh'] ?? '-'); ?> °C</td>
                <td class="px-6 py-4 text-on-surface-variant max-w-[180px] truncate"><?php echo htmlspecialchars($m['keluhan'] ?? '-'); ?></td>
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
