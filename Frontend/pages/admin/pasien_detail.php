<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('admin');

$id          = (int)($_GET['id'] ?? 0);
$pasien      = null;
$monitoring  = [];
$jadwal      = null;

if ($id) {
    $res = apiGet('/pasien/' . $id);
    if ($res['status'] === 200) {
        $pasien = $res['body']['data'];
    }
    $monRes = apiGet('/pasien/' . $id . '/monitoring');
    $monitoring = $monRes['body']['data'] ?? [];

    $jadRes = apiGet('/jadwal', ['pasien_id' => $id, 'status' => 'terjadwal']);
    $jadwal = $jadRes['body']['data']['data'][0] ?? null;
}

if (!$pasien) {
    $pasien = [
        'id' => $id,
        'kode_pasien'   => 'PAS-00' . $id,
        'nama_pasien'   => 'Tn. Ahmad Subarjo',
        'nik_dummy'     => '3271041205820001',
        'tanggal_lahir' => '1982-05-12',
        'jenis_kelamin' => 'L',
        'alamat'        => 'Jl. Merdeka No. 10, Jakarta',
        'nomor_hp_keluarga' => '0812-3456-7890',
        'kategori_pasien'   => 'hipertensi',
    ];
}

$pageTitle = 'Detail Pasien';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_admin.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <div class="flex items-center gap-4">
        <a href="<?php echo BASE_URL; ?>/pages/admin/pasien.php" class="text-on-surface-variant hover:text-primary transition-all no-underline">
          <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <h2 class="font-headline-md text-headline-md text-primary font-bold">Detail Pasien</h2>
      </div>
      <button onclick="window.print()" class="flex items-center gap-2 border border-outline-variant px-4 py-2 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-low transition-all">
        <span class="material-symbols-outlined">print</span> Cetak
      </button>
    </header>

    <div class="p-margin-desktop flex-1 space-y-6">
      <!-- Profile Card -->
      <div class="bg-white rounded-xl border border-outline-variant p-8 shadow-[0_4px_12px_rgba(15,39,68,0.05)]">
        <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
          <div class="w-20 h-20 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-2xl">
            <?php echo strtoupper(substr($pasien['nama_pasien'], 0, 2)); ?>
          </div>
          <div class="flex-1 text-center md:text-left">
            <h3 class="font-headline-md text-headline-md text-primary"><?php echo htmlspecialchars($pasien['nama_pasien']); ?></h3>
            <p class="text-label-md text-outline"><?php echo htmlspecialchars($pasien['kode_pasien']); ?></p>
            <div class="flex flex-wrap gap-3 mt-4 justify-center md:justify-start">
              <span class="px-4 py-2 rounded-full bg-surface-container text-on-surface-variant text-label-sm"><?php echo kategoriLabel($pasien['kategori_pasien']); ?></span>
              <span class="px-4 py-2 rounded-full bg-surface-container text-on-surface-variant text-label-sm"><?php echo jenisKelaminLabel($pasien['jenis_kelamin']); ?></span>
            </div>
          </div>
          <div class="text-left space-y-2">
            <div><span class="text-label-sm text-outline">NIK</span><p class="font-label-md text-primary"><?php echo htmlspecialchars($pasien['nik_dummy']); ?></p></div>
            <div><span class="text-label-sm text-outline">Tgl Lahir</span><p class="font-label-md text-primary"><?php echo date('d M Y', strtotime($pasien['tanggal_lahir'])); ?></p></div>
            <div><span class="text-label-sm text-outline">HP Keluarga</span><p class="font-label-md text-primary"><?php echo htmlspecialchars($pasien['nomor_hp_keluarga']); ?></p></div>
          </div>
        </div>
        <div class="mt-6 pt-6 border-t border-outline-variant">
          <p class="text-label-sm text-outline">Alamat</p>
          <p class="font-body-md text-primary"><?php echo htmlspecialchars($pasien['alamat'] ?? '-'); ?></p>
        </div>
      </div>

      <!-- Jadwal Berikutnya -->
      <div class="bg-white rounded-xl border border-outline-variant p-6">
        <h4 class="font-label-md text-label-md text-primary font-semibold mb-4 flex items-center gap-2">
          <span class="material-symbols-outlined">event</span> Jadwal Kunjungan Berikutnya
        </h4>
        <?php if ($jadwal): ?>
          <div class="flex items-center gap-4 p-4 bg-secondary-container rounded-lg">
            <span class="material-symbols-outlined text-secondary">event_upcoming</span>
            <div>
              <p class="font-label-md text-primary"><?php echo date('l, d M Y', strtotime($jadwal['tanggal_kunjungan'])); ?></p>
              <p class="text-label-sm text-outline"><?php echo $jadwal['jam_mulai']; ?> – <?php echo $jadwal['jam_selesai']; ?> WIB</p>
            </div>
          </div>
        <?php else: ?>
          <p class="text-on-surface-variant text-body-md">Belum ada jadwal kunjungan.</p>
        <?php endif; ?>
      </div>

      <!-- Riwayat Monitoring -->
      <div class="bg-white rounded-xl border border-outline-variant overflow-hidden">
        <div class="px-6 py-4 border-b border-outline-variant bg-surface-container-low">
          <h4 class="font-label-md text-label-md text-primary font-semibold">Riwayat Monitoring</h4>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-surface-container-low border-b border-outline-variant">
                <th class="px-6 py-3 font-label-sm text-outline uppercase">Tanggal</th>
                <th class="px-6 py-3 font-label-sm text-outline uppercase">Petugas</th>
                <th class="px-6 py-3 font-label-sm text-outline uppercase">TD</th>
                <th class="px-6 py-3 font-label-sm text-outline uppercase">Suhu</th>
                <th class="px-6 py-3 font-label-sm text-outline uppercase">Keluhan</th>
                <th class="px-6 py-3 font-label-sm text-outline uppercase">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
              <?php if (!empty($monitoring) && is_array($monitoring)): ?>
                <?php foreach ($monitoring as $m): ?>
                <?php $s = statusLabel($m['status'] ?? 'stabil'); ?>
                <tr class="hover:bg-surface-container-low">
                  <td class="px-6 py-4 font-label-md text-primary"><?php echo date('d M Y', strtotime($m['tanggal_monitoring'])); ?></td>
                  <td class="px-6 py-4 text-on-surface-variant"><?php echo htmlspecialchars($m['petugas']['name'] ?? '-'); ?></td>
                  <td class="px-6 py-4 font-label-md text-primary"><?php echo htmlspecialchars($m['tekanan_darah'] ?? '-'); ?></td>
                  <td class="px-6 py-4"><?php echo htmlspecialchars($m['suhu_tubuh'] ?? '-'); ?> °C</td>
                  <td class="px-6 py-4 text-on-surface-variant max-w-[200px] truncate"><?php echo htmlspecialchars($m['keluhan'] ?? '-'); ?></td>
                  <td class="px-6 py-4"><span class="px-3 py-1 <?php echo $s['class']; ?> text-label-sm rounded-full"><?php echo $s['label']; ?></span></td>
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="6" class="px-6 py-8 text-center text-on-surface-variant">Belum ada data monitoring.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>
