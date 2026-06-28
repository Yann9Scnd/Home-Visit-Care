<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

$query   = trim($_GET['q'] ?? '');
$found   = null;
$riwayat = [];
$errMsg  = '';
$jadwalBerikut = null;

if ($query !== '') {
    $res = apiGet('/pasien/search', ['q' => $query], false);

    if ($res['status'] === 200 && isset($res['body']['data'])) {
        $found = $res['body']['data'];
        $monRes  = apiGet('/pasien/' . urlencode($found['kode_pasien']) . '/monitoring', [], false);
        $riwayat = $monRes['body']['data'] ?? [];
    } else {
        $errMsg = $res['body']['message'] ?? 'Pasien tidak ditemukan.';
    }
}

if ($found) {
    $jadwalRes     = apiGet('/jadwal', ['pasien_id' => $found['id'] ?? 0, 'status' => 'terjadwal'], false);
    $jadwalBerikut = $jadwalRes['body']['data']['data'][0] ?? null;
}

$pageTitle = 'Cari Pasien';

// Helper: nama hari dalam bahasa Indonesia
function namaHariIndonesia(string $tanggal): string {
    $hariEn = date('l', strtotime($tanggal));
    $map = [
        'Monday'    => 'Senin',
        'Tuesday'   => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday'  => 'Kamis',
        'Friday'    => 'Jumat',
        'Saturday'  => 'Sabtu',
        'Sunday'    => 'Minggu',
    ];
    $hariId = $map[$hariEn] ?? $hariEn;
    return $hariId . ', ' . date('d M Y', strtotime($tanggal));
}

require_once __DIR__ . '/../../components/layouts/head.php';
?>

<?php require_once __DIR__ . '/../../components/partials/navbar_publik.php'; ?>

<main class="flex-grow">
  <!-- Hero Search -->
  <section class="relative py-20 px-margin-mobile md:px-margin-desktop overflow-hidden bg-surface-container-low" style="background:#faf9fc">
    <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#001229 0.5px, transparent 0.5px); background-size: 20px 20px;"></div>
    <div class="max-w-4xl mx-auto relative z-10 text-center">
      <h1 class="font-headline-lg text-headline-lg md:text-[40px] text-primary mb-4">Pencarian Riwayat Monitoring</h1>
      <p class="font-body-md text-body-md text-on-surface-variant mb-12 max-w-2xl mx-auto">Masukkan Kode Pasien atau NIK untuk melihat status kesehatan terbaru dan jadwal kunjungan petugas medis ke rumah Anda.</p>

      <form method="GET" action="" class="bg-white/70 backdrop-blur-md p-2 rounded-2xl shadow-lg flex flex-col md:flex-row gap-2 max-w-2xl mx-auto border border-outline-variant/80">
        <div class="flex-grow relative">
          <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
          <input type="text" name="q" value="<?php echo htmlspecialchars($query); ?>"
                 class="w-full pl-12 pr-4 py-4 bg-transparent border-none focus:ring-0 font-body-md text-primary placeholder:text-outline outline-none"
                 placeholder="Kode Pasien atau NIK Dummy">
        </div>
        <button type="submit" class="bg-primary text-on-primary px-8 py-4 rounded-xl font-label-md text-label-md hover:bg-primary-container transition-all flex items-center justify-center gap-2">
          <span>Cari Data</span>
          <span class="material-symbols-outlined">arrow_forward</span>
        </button>
      </form>
      <p class="mt-4 text-label-sm font-label-sm text-outline">Contoh: PSN-2024-001 atau 3201XXXXXXXXXXXX</p>
    </div>
  </section>

  <?php if ($errMsg): ?>
    <section class="py-4 px-margin-desktop">
      <div class="max-w-4xl mx-auto">
        <div class="p-4 rounded-lg bg-warning-container bg-tertiary-fixed text-on-tertiary-fixed flex items-center gap-2">
          <span class="material-symbols-outlined">search_off</span>
          <?php echo htmlspecialchars($errMsg); ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if ($query === '' && ! $found): ?>
    <section class="py-12 flex flex-col items-center justify-center text-center opacity-40">
      <span class="material-symbols-outlined text-[80px] mb-4 text-outline">person_search</span>
      <p class="font-body-md text-body-md text-on-surface-variant">Masukkan kode untuk melihat rincian riwayat pasien</p>
    </section>
  <?php endif; ?>

  <?php if ($found): ?>
  <section class="py-12 px-margin-mobile md:px-margin-desktop bg-surface-container-lowest">
    <div class="max-w-container-max mx-auto">
      <div class="flex items-center justify-between mb-8">
        <h2 class="font-headline-md text-headline-md text-primary flex items-center gap-3">
          <span class="material-symbols-outlined text-secondary">verified_user</span>
          Hasil Pencarian
        </h2>
        <button class="text-secondary font-label-md text-label-md flex items-center gap-1 no-underline hover:underline" onclick="window.print()">
          <span class="material-symbols-outlined">print</span> Cetak Laporan
        </button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
        <!-- Profil Pasien -->
        <div class="md:col-span-4 bg-white border border-outline-variant rounded-xl p-6 shadow-[0_4px_12px_rgba(15,39,68,0.05)]">
          <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-xl">
              <?php echo strtoupper(substr($found['nama_pasien'], 0, 2)); ?>
            </div>
            <div>
              <p class="text-label-sm text-outline uppercase tracking-wider">Kode Pasien</p>
              <p class="text-headline-md font-headline-md text-primary"><?php echo htmlspecialchars($found['kode_pasien']); ?></p>
            </div>
          </div>
          <?php
          $fields = [
            ['Nama Lengkap', $found['nama_pasien']],
            ['Kategori',     kategoriLabel($found['kategori_pasien'])],
            ['Jenis Kelamin',jenisKelaminLabel($found['jenis_kelamin'])],
            ['Tgl Lahir',    date('d M Y', strtotime($found['tanggal_lahir']))],
          ];
          foreach ($fields as [$label, $value]):
          ?>
            <div class="flex justify-between items-center py-2 border-b border-surface-variant">
              <span class="text-on-surface-variant text-label-md"><?php echo $label; ?></span>
              <span class="text-primary font-medium text-label-md text-right"><?php echo htmlspecialchars($value); ?></span>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Status & Metrics -->
        <div class="md:col-span-4 space-y-gutter">
          <?php
          $latestMon = is_array($riwayat) ? ($riwayat['monitoring'][0] ?? null) : null;
          $status    = $latestMon['status'] ?? 'stabil';
          $s         = statusLabel($status);
          ?>
          <div class="bg-white border border-outline-variant rounded-xl p-6 shadow-[0_4px_12px_rgba(15,39,68,0.05)]">
            <h3 class="text-label-sm text-outline uppercase tracking-wider mb-4">Status Terakhir</h3>
            <div class="flex items-center justify-between">
              <span class="px-4 py-2 rounded-full <?php echo $s['class']; ?> text-label-md font-bold flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-white/70"></span>
                <?php echo $s['label']; ?>
              </span>
              <span class="text-outline text-label-sm">Diperbarui: baru saja</span>
            </div>
            <?php if ($latestMon): ?>
            <div class="mt-6 p-4 bg-surface-container-low rounded-lg">
              <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-secondary">monitor_heart</span>
                <div>
                  <p class="text-label-sm text-on-surface-variant">Tekanan Darah</p>
                  <p class="text-headline-md text-primary"><?php echo htmlspecialchars($latestMon['tekanan_darah']); ?> <span class="text-body-md font-normal text-outline">mmHg</span></p>
                </div>
              </div>
            </div>
            <?php endif; ?>
          </div>

          <?php if ($status === 'perlu_rujukan'): ?>
          <div class="bg-error-container rounded-xl p-6 shadow-lg relative overflow-hidden border-2 border-error">
            <div class="absolute -right-4 -bottom-4 opacity-10">
              <span class="material-symbols-outlined text-[120px] text-error" style="font-variation-settings: 'FILL' 1;">warning</span>
            </div>
            <div class="flex items-center gap-3 mb-3">
              <span class="material-symbols-outlined text-error text-3xl">emergency</span>
              <h3 class="font-headline-md text-headline-md text-error font-bold">Perlu Rujukan</h3>
            </div>
            <p class="text-on-error-container font-body-md text-body-md mb-2 leading-relaxed">Kondisi Anda memerlukan penanganan lebih lanjut. Silakan segera menghubungi petugas atau datang ke fasilitas kesehatan terdekat.</p>
            <?php if ($jadwalBerikut && !empty($jadwalBerikut['dokter']['nama_dokter'])): ?>
              <p class="text-on-error-container font-label-md mt-2">Dokter rujukan: <strong><?php echo htmlspecialchars($jadwalBerikut['dokter']['nama_dokter']); ?></strong></p>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <div class="bg-primary-container rounded-xl p-6 shadow-lg relative overflow-hidden">
          <div class="absolute -right-4 -bottom-4 opacity-10">
            <span class="material-symbols-outlined text-[120px]" style="font-variation-settings: 'FILL' 1;">medical_information</span>
          </div>
          <h3 class="font-headline-md text-headline-md mb-2 text-on-primary">Saran Dokter</h3>
          <p class="text-on-primary-container font-body-md text-body-md mb-4 leading-relaxed"><?php echo htmlspecialchars($latestMon['rekomendasi'] ?? 'Jaga pola makan rendah garam dan pastikan istirahat cukup 7-8 jam per hari.'); ?></p>
        </div>
        </div>

        <!-- Jadwal Berikutnya -->
        <div class="md:col-span-4 bg-white border border-outline-variant rounded-xl p-6 shadow-[0_4px_12px_rgba(15,39,68,0.05)] flex flex-col">
          <h3 class="text-label-sm text-outline uppercase tracking-wider mb-6">Jadwal Kunjungan Berikutnya</h3>
          <?php if ($jadwalBerikut): ?>
            <div class="flex-grow flex flex-col justify-center items-center text-center p-8 border-2 border-dashed border-surface-variant rounded-2xl mb-6">
              <div class="w-16 h-16 rounded-2xl bg-secondary-container text-on-secondary-container flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-[32px]">event_upcoming</span>
              </div>
              <p class="text-headline-md text-primary mb-1"><?php echo namaHariIndonesia($jadwalBerikut['tanggal_kunjungan']); ?></p>
              <p class="text-on-surface-variant font-label-md"><?php echo $jadwalBerikut['jam_mulai']; ?> – <?php echo $jadwalBerikut['jam_selesai']; ?> WIB</p>
            </div>
            <div class="space-y-3">
              <div class="flex items-center gap-4 bg-surface-container-low p-4 rounded-xl">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center">
                  <span class="material-symbols-outlined text-primary">medical_services</span>
                </div>
                <div class="text-left">
                  <p class="text-label-sm text-outline">Petugas Terjadwal</p>
                  <p class="text-body-md font-medium text-primary"><?php echo htmlspecialchars($jadwalBerikut['petugas']['name'] ?? '-'); ?></p>
                </div>
              </div>
              <?php if (!empty($jadwalBerikut['dokter']['nama_dokter'])): ?>
              <div class="flex items-center gap-4 bg-surface-container-low p-4 rounded-xl">
                <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center">
                  <span class="material-symbols-outlined text-secondary">stethoscope</span>
                </div>
                <div class="text-left">
                  <p class="text-label-sm text-outline">Dokter Penanggung Jawab</p>
                  <p class="text-body-md font-medium text-primary"><?php echo htmlspecialchars($jadwalBerikut['dokter']['nama_dokter']); ?></p>
                </div>
              </div>
              <?php endif; ?>
            </div>
          <?php else: ?>
            <div class="flex-grow flex flex-col items-center justify-center text-center p-8 border-2 border-dashed border-surface-variant rounded-2xl text-muted">
              <span class="material-symbols-outlined mb-2 text-[40px] opacity-40">event_busy</span>
              <small class="text-on-surface-variant">Belum ada jadwal terjadwal.</small>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
