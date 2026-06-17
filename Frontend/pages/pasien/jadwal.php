<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

$res   = apiGet('/jadwal', ['status' => 'terjadwal'], false);
$jadwalList = $res['body']['data']['data'] ?? [];

if (empty($jadwalList)) {
    $jadwalList = [
        [
            'id' => 1,
            'tanggal_kunjungan' => date('Y-m-d'),
            'jam_mulai'  => '08:00',
            'jam_selesai'=> '10:00',
            'status_jadwal' => 'terjadwal',
            'pasien' => ['nama_pasien' => 'Tn. Ahmad Subarjo', 'alamat' => 'Jl. Merdeka No. 10, Jakarta'],
            'petugas' => ['name' => 'dr. Bambang Irawan'],
            'jenis_kunjungan' => 'Perawatan Luka',
        ],
    ];
}

$pageTitle = 'Jadwal Kunjungan';
require_once __DIR__ . '/../../components/layouts/head.php';
?>
<?php require_once __DIR__ . '/../../components/partials/navbar_publik.php'; ?>

<main class="flex-grow">
  <section class="relative py-24 px-margin-mobile md:px-margin-desktop overflow-hidden" style="background: linear-gradient(135deg, #faf9fc 0%, #f0f4fa 100%);">
    <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#001229 0.5px, transparent 0.5px); background-size: 20px 20px;"></div>
    <div class="max-w-5xl mx-auto relative z-10">
      <div class="text-center mb-14">
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-secondary-container text-on-secondary-container text-label-sm mb-4">
          <span class="material-symbols-outlined">event</span> Jadwal Terupdate
        </span>
        <h1 class="font-headline-lg text-headline-lg md:text-[40px] text-primary mb-4">Jadwal Kunjungan Petugas</h1>
        <p class="text-body-md text-on-surface-variant max-w-xl mx-auto">Pantau jadwal kunjungan tenaga medis ke rumah pasien secara real-time. Data diperbarui setiap ada perubahan dari pihak admin.</p>
      </div>

      <?php if (count($jadwalList) > 0): ?>
      <div class="space-y-6">
        <?php foreach ($jadwalList as $j): ?>
        <div class="bg-white border border-outline-variant rounded-2xl p-6 md:p-8 shadow-[0_4px_12px_rgba(15,39,68,0.05)] hover:shadow-xl transition-all duration-300">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
            <div class="flex items-center gap-4">
              <div class="w-14 h-14 rounded-xl bg-primary-fixed flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-[30px]">event</span>
              </div>
              <div>
                <p class="text-headline-md font-headline-md text-primary"><?php echo date('l, d M Y', strtotime($j['tanggal_kunjungan'])); ?></p>
                <p class="text-label-sm text-outline"><?php echo $j['jam_mulai']; ?> – <?php echo $j['jam_selesai']; ?> WIB</p>
              </div>
            </div>
            <span class="px-5 py-2 rounded-full bg-secondary-container text-on-secondary-container text-label-sm font-bold self-start">
              Terjadwal
            </span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-outline">patient_list</span>
              <div>
                <p class="text-label-sm text-outline">Pasien</p>
                <p class="text-body-md font-medium text-primary"><?php echo htmlspecialchars($j['pasien']['nama_pasien'] ?? '-'); ?></p>
              </div>
            </div>
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-outline">travel_explore</span>
              <div>
                <p class="text-label-sm text-outline">Alamat</p>
                <p class="text-body-md text-primary truncate max-w-[240px]" title="<?php echo htmlspecialchars($j['pasien']['alamat'] ?? ''); ?>">
                  <?php echo htmlspecialchars($j['pasien']['alamat'] ?? '-'); ?>
                </p>
              </div>
            </div>
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-outline">stethoscope</span>
              <div>
                <p class="text-label-sm text-outline">Jenis Kunjungan</p>
                <p class="text-body-md font-medium text-primary"><?php echo htmlspecialchars($j['jenis_kunjungan'] ?? '-'); ?></p>
              </div>
            </div>
          </div>

          <div class="mt-5 pt-5 border-t border-surface-variant flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-full bg-secondary-container flex items-center justify-center text-secondary">
                <span class="material-symbols-outlined">badge</span>
              </div>
              <span class="text-body-md text-primary"><?php echo htmlspecialchars($j['petugas']['name'] ?? '-'); ?></span>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
      <div class="text-center py-20">
        <span class="material-symbols-outlined text-[72px] text-outline/30">calendar_month</span>
        <p class="font-headline-md text-headline-md text-on-surface-variant mt-4">Belum Ada Jadwal Kunjungan</p>
        <p class="text-body-md text-on-surface-variant">Saat ini belum ada jadwal kunjungan yang dipublikasikan. Silakan cek kembali nanti.</p>
      </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
