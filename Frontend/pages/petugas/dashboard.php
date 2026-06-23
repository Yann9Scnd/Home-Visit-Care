<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('petugas');

$userId = currentUser()['id'] ?? 0;

$resMon  = apiGet('/monitoring', ['per_page' => 10]);
$monList = $resMon['body']['data']['data'] ?? [];

$resStats = apiGet('/dashboard/petugas');
$statsData = $resStats['body']['data'] ?? [];

$kunjunganHari  = $statsData['kunjungan_hari_ini'] ?? 0;
$pasienDitangani = $statsData['pasien_ditangani'] ?? 0;
$jadwalTersisa  = $statsData['jadwal_tersisa'] ?? 0;
$nextVisitData  = $statsData['next_visit'] ?? null;

$pageTitle = 'Dashboard Petugas';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_petugas.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">Dashboard</h2>
      <div class="flex items-center gap-3 pl-4 border-l border-outline-variant">
        <span class="text-label-sm text-outline"><?php echo date('l, d M Y'); ?></span>
      </div>
    </header>

    <div class="p-margin-desktop flex-1 space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
        <div class="bg-white rounded-xl border border-outline-variant p-6">
          <div class="p-3 bg-primary-fixed rounded-lg w-fit mb-4"><span class="material-symbols-outlined text-primary">today</span></div>
          <p class="text-label-sm text-outline uppercase">Kunjungan Hari Ini</p>
          <p class="font-headline-lg text-headline-lg text-primary mt-1"><?php echo $kunjunganHari; ?></p>
        </div>
        <div class="bg-white rounded-xl border border-outline-variant p-6">
          <div class="p-3 bg-secondary-container rounded-lg w-fit mb-4"><span class="material-symbols-outlined text-secondary">group</span></div>
          <p class="text-label-sm text-outline uppercase">Pasien Ditangani</p>
          <p class="font-headline-lg text-headline-lg text-primary mt-1"><?php echo $pasienDitangani; ?></p>
        </div>
        <div class="bg-white rounded-xl border border-outline-variant p-6">
          <div class="p-3 bg-tertiary-fixed rounded-lg w-fit mb-4"><span class="material-symbols-outlined text-on-tertiary-container">event</span></div>
          <p class="text-label-sm text-outline uppercase">Jadwal Tersisa</p>
          <p class="font-headline-lg text-headline-lg text-primary mt-1"><?php echo $jadwalTersisa; ?></p>
        </div>
      </div>

      <?php if ($nextVisitData): ?>
      <div class="bg-secondary-container rounded-xl p-6 flex items-center justify-between">
        <div class="flex items-center gap-4">
          <span class="material-symbols-outlined text-[40px] text-secondary">event_upcoming</span>
          <div>
            <p class="font-label-md text-primary font-semibold">Kunjungan Berikutnya</p>
            <p class="text-body-md text-primary"><?php echo htmlspecialchars($nextVisitData['pasien']['nama_pasien'] ?? '-'); ?> — <?php echo $nextVisitData['jam_mulai'] ?? '-'; ?> WIB</p>
          </div>
        </div>
        <a href="jadwal.php" class="text-on-secondary-container font-label-md no-underline hover:underline">Lihat All</a>
      </div>
      <?php endif; ?>

      <div class="bg-white rounded-xl border border-outline-variant overflow-hidden">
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
              <?php if (empty($monList)): ?>
                <?php foreach ([['nama'=>'Tn. Ahmad','td'=>'120/80','tgl'=>date('Y-m-d'),'status'=>'stabil'], ['nama'=>'Ny. Siti','td'=>'145/95','tgl'=>date('Y-m-d'),'status'=>'perlu_kontrol']] as $m): $s=statusLabel($m['status']); ?>
                <tr class="hover:bg-surface-container-low">
                  <td class="px-6 py-4 font-label-md text-primary"><?php echo $m['nama']; ?></td>
                  <td class="px-6 py-4 font-label-md text-primary"><?php echo $m['td']; ?></td>
                  <td class="px-6 py-4 text-on-surface-variant"><?php echo date('d M Y', strtotime($m['tgl'])); ?></td>
                  <td class="px-6 py-4"><span class="px-3 py-1 <?php echo $s['class']; ?> text-label-sm rounded-full"><?php echo $s['label']; ?></span></td>
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <?php foreach ($monList as $m): $s=statusLabel($m['status']); ?>
                <tr class="hover:bg-surface-container-low">
                  <td class="px-6 py-4 font-label-md text-primary"><?php echo htmlspecialchars($m['pasien']['nama_pasien'] ?? '-'); ?></td>
                  <td class="px-6 py-4 font-label-md text-primary"><?php echo htmlspecialchars($m['tekanan_darah']); ?></td>
                  <td class="px-6 py-4 text-on-surface-variant"><?php echo date('d M Y', strtotime($m['tanggal_monitoring'])); ?></td>
                  <td class="px-6 py-4"><span class="px-3 py-1 <?php echo $s['class']; ?> text-label-sm rounded-full"><?php echo $s['label']; ?></span></td>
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
