<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('petugas');

$userId = currentUser()['id'] ?? 0;

$res = apiGet('/pasien', ['petugas_id' => $userId]);
$pasienList = $res['body']['data']['data'] ?? [];

if (empty($pasienList)) {
    $pasienList = [
        ['id'=>1,'kode_pasien'=>'PAS-001','nama_pasien'=>'Tn. Ahmad Subarjo','kategori_pasien'=>'hipertensi','nik_dummy'=>'3271041205820001','nomor_hp_keluarga'=>'0812-3456-7890'],
        ['id'=>2,'kode_pasien'=>'PAS-002','nama_pasien'=>'Ny. Siti Rahmawati','kategori_pasien'=>'lansia','nik_dummy'=>'3271041205750004','nomor_hp_keluarga'=>'0813-9922-1144'],
        ['id'=>3,'kode_pasien'=>'PAS-003','nama_pasien'=>'An. Kevin Pratama','kategori_pasien'=>'diabetes','nik_dummy'=>'3271041205900008','nomor_hp_keluarga'=>'0856-4433-2211'],
    ];
}

$pageTitle = 'My Patients';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_petugas.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">My Patients</h2>
      <div class="relative">
        <input type="text" class="w-64 pl-10 pr-4 py-2 border border-outline rounded-lg text-label-md focus:ring-2 focus:ring-secondary focus:border-secondary transition-all outline-none" placeholder="Cari pasien...">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
      </div>
    </header>

    <div class="p-margin-desktop flex-1">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
        <?php foreach ($pasienList as $p): ?>
        <div class="bg-white rounded-xl border border-outline-variant p-6 hover:shadow-lg transition-all group">
          <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold">
              <?php echo strtoupper(substr($p['nama_pasien'], 0, 2)); ?>
            </div>
            <div class="flex-1">
              <p class="font-label-md text-label-md text-primary font-semibold"><?php echo htmlspecialchars($p['nama_pasien']); ?></p>
              <p class="text-label-sm text-outline"><?php echo htmlspecialchars($p['kode_pasien']); ?></p>
            </div>
          </div>
          <div class="space-y-2">
            <div class="flex justify-between"><span class="text-label-sm text-outline">Kategori</span><span class="font-label-sm"><?php echo kategoriLabel($p['kategori_pasien']); ?></span></div>
            <div class="flex justify-between"><span class="text-label-sm text-outline">HP Keluarga</span><span class="font-label-sm"><?php echo htmlspecialchars($p['nomor_hp_keluarga']); ?></span></div>
          </div>
          <div class="mt-4 pt-4 border-t border-outline-variant flex gap-2">
            <a href="monitoring.php?pasien_id=<?php echo $p['id']; ?>" class="flex-1 text-center px-3 py-2 bg-primary text-white rounded-lg text-label-sm no-underline hover:opacity-90 transition-all">Monitoring</a>
            <a href="dokumen.php?pasien_id=<?php echo $p['id']; ?>" class="flex-1 text-center px-3 py-2 border border-outline-variant text-primary rounded-lg text-label-sm no-underline hover:bg-surface-container-low transition-all">Dokumen</a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>
