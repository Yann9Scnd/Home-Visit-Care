<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('petugas');

$userId = currentUser()['id'] ?? 0;

$res = apiGet('/jadwal', ['petugas_id' => $userId]);
$jadwalList = $res['body']['data']['data'] ?? [];

if (empty($jadwalList)) {
    $jadwalList = [
        ['id'=>1,'tanggal_kunjungan'=>date('Y-m-d'),'jam_mulai'=>'08:00','jam_selesai'=>'10:00','status_jadwal'=>'terjadwal','jenis_kunjungan'=>'Perawatan Luka','pasien'=>['nama_pasien'=>'Tn. Ahmad Subarjo','alamat'=>'Jl. Merdeka No. 10']],
        ['id'=>2,'tanggal_kunjungan'=>date('Y-m-d'),'jam_mulai'=>'13:00','jam_selesai'=>'15:00','status_jadwal'=>'terjadwal','jenis_kunjungan'=>'Monitoring','pasien'=>['nama_pasien'=>'Ny. Siti Rahmawati','alamat'=>'Jl. Gatot Subroto No. 22']],
        ['id'=>3,'tanggal_kunjungan'=>date('Y-m-d', strtotime('+1 day')),'jam_mulai'=>'09:00','jam_selesai'=>'11:00','status_jadwal'=>'terjadwal','jenis_kunjungan'=>'Fisioterapi','pasien'=>['nama_pasien'=>'An. Kevin Pratama','alamat'=>'Jl. Sudirman No. 5']],
    ];
}

$pageTitle = 'Visit Schedule';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_petugas.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">Visit Schedule</h2>
      <span class="text-label-sm text-outline"><?php echo count($jadwalList); ?> kunjungan</span>
    </header>

    <div class="p-margin-desktop flex-1 space-y-4">
      <?php foreach ($jadwalList as $j): ?>
      <div class="bg-white rounded-xl border border-outline-variant p-6 hover:shadow-lg transition-all">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary">
              <span class="material-symbols-outlined">event</span>
            </div>
            <div>
              <p class="font-label-md text-primary font-semibold"><?php echo date('l, d M Y', strtotime($j['tanggal_kunjungan'])); ?></p>
              <p class="text-label-sm text-outline"><?php echo $j['jam_mulai']; ?> – <?php echo $j['jam_selesai']; ?> WIB</p>
            </div>
          </div>
          <div class="flex flex-col md:flex-row items-start md:items-center gap-4 md:gap-8">
            <div>
              <p class="text-label-sm text-outline">Pasien</p>
              <p class="font-label-md text-primary"><?php echo htmlspecialchars($j['pasien']['nama_pasien'] ?? '-'); ?></p>
            </div>
            <div>
              <p class="text-label-sm text-outline">Alamat</p>
              <p class="font-label-md text-primary"><?php echo htmlspecialchars($j['pasien']['alamat'] ?? '-'); ?></p>
            </div>
            <div>
              <p class="text-label-sm text-outline">Jenis</p>
              <p class="font-label-md text-primary"><?php echo htmlspecialchars($j['jenis_kunjungan'] ?? '-'); ?></p>
            </div>
            <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-label-sm whitespace-nowrap"><?php echo ucfirst($j['status_jadwal'] ?? 'terjadwal'); ?></span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>
