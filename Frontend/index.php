<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/services/api.php';

$pageTitle = 'Beranda';

// Fetch live stats from API
$publicStats = apiGet('/public/stats', [], false);
$statsData = $publicStats['body']['data'] ?? [];
$totalPasien    = number_format($statsData['total_pasien'] ?? 0);
$monitoringBln  = number_format($statsData['monitoring_bulan_ini'] ?? 0);
$persenStabil   = $statsData['persentase_stabil'] ?? 0;
$perluKontrol   = number_format($statsData['pasien_perlu_kontrol'] ?? 0);

require_once __DIR__ . '/components/layouts/head.php';
?>

<!-- TopNavBar -->
<?php require_once __DIR__ . '/components/partials/navbar_publik.php'; ?>

<main class="flex-grow">
  <!-- Hero Section -->
  <section class="relative overflow-hidden bg-surface-container-low min-h-[500px] md:min-h-[600px] flex items-center pt-24 pb-16 md:py-0">
    <div class="absolute inset-0 z-0">
      <div class="absolute inset-0 overflow-hidden">
        <img id="bg-img-1" src="<?php echo BASE_URL; ?>/assets/image/image-welcome/image.jpg" class="absolute inset-0 w-full h-full object-cover object-center transition-opacity duration-1000 opacity-100" alt="Home Care">
        <img id="bg-img-2" class="absolute inset-0 w-full h-full object-cover object-center transition-opacity duration-1000 opacity-0" alt="Home Care">
      </div>
      <div class="absolute inset-0 bg-gradient-to-r from-surface-container-low via-surface-container-low/80 to-transparent z-10"></div>
      <div class="absolute inset-0 bg-primary-container/5"></div>
    </div>
    <div class="container mx-auto px-4 md:px-margin-desktop relative z-20 max-w-container-max">
      <div class="max-w-2xl">
        <h1 class="text-3xl md:text-display-lg font-semibold text-primary mb-6 leading-tight">Monitoring Pasien Home Care Secara Terintegrasi</h1>
        <p class="text-base md:text-body-lg text-on-surface-variant mb-10 max-w-xl">
          Sistem monitoring pasien binaan untuk membantu petugas kesehatan dan keluarga memantau riwayat kunjungan serta tindak lanjut secara terstruktur.
        </p>
        <div class="flex flex-col sm:flex-row gap-4">
          <a href="<?php echo BASE_URL; ?>/pages/pasien/cari.php"
             class="bg-primary text-on-primary px-6 py-3.5 rounded-lg font-medium text-sm flex items-center justify-center gap-2 no-underline hover:opacity-90 transition-all w-full sm:w-auto">
            <span class="material-symbols-outlined">search</span>
            Cari Data Pasien
          </a>
          <a href="<?php echo BASE_URL; ?>/pages/public/konsultasi.php"
             class="bg-secondary text-on-secondary px-6 py-3.5 rounded-lg font-medium text-sm flex items-center justify-center gap-2 no-underline hover:opacity-90 transition-all w-full sm:w-auto">
            <span class="material-symbols-outlined">forum</span>
            Konsultasi Kesehatan
          </a>
          <a href="<?php echo BASE_URL; ?>/pages/pasien/layanan.php"
             class="border-2 border-primary text-primary px-6 py-3.5 rounded-lg font-medium text-sm flex items-center justify-center gap-2 no-underline hover:bg-primary hover:text-on-primary transition-all w-full sm:w-auto">
            Informasi Layanan
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Statistik Section -->
  <section class="py-12 relative z-30 px-margin-desktop">
    <div class="max-w-container-max mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $stats = [
          ['icon' => 'group',             'bg' => 'bg-primary-fixed',     'iconColor' => 'text-primary',     'label' => 'Jumlah Pasien Binaan',  'value' => $totalPasien],
          ['icon' => 'calendar_today',    'bg' => 'bg-secondary-fixed',   'iconColor' => 'text-secondary',   'label' => 'Monitoring Bulan Ini',  'value' => $monitoringBln],
          ['icon' => 'check_circle',      'bg' => 'bg-tertiary-fixed',    'iconColor' => 'text-tertiary',    'label' => 'Pasien Stabil',         'value' => $persenStabil . '%'],
          ['icon' => 'priority_high',     'bg' => 'bg-error-container',   'iconColor' => 'text-error',       'label' => 'Pasien Perlu Kontrol',  'value' => $perluKontrol],
        ];
        foreach ($stats as $s):
        ?>
          <div class="bg-surface-container-lowest p-6 rounded-xl shadow-[0_4px_12px_rgba(15,39,68,0.05)] border border-outline-variant flex items-center gap-4 hover:translate-y-[-2px] transition-transform">
            <div class="w-12 h-12 rounded-lg <?php echo $s['bg']; ?> flex items-center justify-center <?php echo $s['iconColor']; ?>">
              <span class="material-symbols-outlined"><?php echo $s['icon']; ?></span>
            </div>
            <div>
              <p class="font-label-sm text-label-sm text-on-surface-variant"><?php echo $s['label']; ?></p>
              <h3 class="font-headline-md text-headline-md text-primary"><?php echo $s['value']; ?></h3>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Layanan Section -->
  <section class="py-24 bg-surface px-margin-desktop">
    <div class="max-w-container-max mx-auto">
      <div class="text-center mb-16">
        <h2 class="font-headline-lg text-headline-lg text-primary mb-4">Layanan Home Care Terpadu</h2>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mx-auto">Solusi pemantauan kesehatan profesional untuk berbagai kebutuhan kondisi medis langsung dari rumah Anda.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
        <?php
        $services = [
          ['icon' => 'elderly',          'title' => 'Monitoring Lansia',     'desc' => 'Perawatan dan monitoring kesehatan harian bagi usia lanjut.'],
          ['icon' => 'blood_pressure',   'title' => 'Hipertensi',            'desc' => 'Pemantauan tekanan darah dan manajemen gaya hidup rutin.'],
          ['icon' => 'glucose',          'title' => 'Diabetes',              'desc' => 'Kontrol kadar gula darah dan kepatuhan pengobatan mandiri.'],
          ['icon' => 'home_health',      'title' => 'Pasca Rawat',           'desc' => 'Pemulihan optimal setelah perawatan di rumah sakit.'],
          ['icon' => 'medical_services', 'title' => 'Kunjungan Home Care',   'desc' => 'Layanan kunjungan terjadwal oleh tenaga medis profesional.'],
        ];
        foreach ($services as $svc):
        ?>
          <div class="group bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant hover:border-secondary transition-all text-center">
            <div class="mb-6 inline-flex w-16 h-16 rounded-full bg-surface-container-high items-center justify-center text-primary group-hover:bg-secondary group-hover:text-on-secondary transition-colors">
              <span class="material-symbols-outlined text-3xl"><?php echo $svc['icon']; ?></span>
            </div>
            <h4 class="font-label-md text-label-md text-primary mb-2"><?php echo $svc['title']; ?></h4>
            <p class="font-label-sm text-label-sm text-on-surface-variant"><?php echo $svc['desc']; ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Keunggulan Section -->
  <section class="py-24 bg-primary-container text-on-primary-container px-margin-desktop">
    <div class="max-w-container-max mx-auto">
      <div class="flex flex-col lg:flex-row gap-16 items-center">
        <div class="flex-1">
          <h2 class="font-headline-lg text-headline-lg mb-8 text-on-primary">Mengapa Menggunakan SIMONIK?</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
            <?php
            $features = [
              ['icon' => 'database',        'title' => 'Data Terpusat',      'desc' => 'Semua informasi klinis pasien tersimpan dalam satu sistem yang aman dan rapi.'],
              ['icon' => 'history',         'title' => 'Riwayat Lengkap',    'desc' => 'Pantau perkembangan kondisi pasien dari waktu ke waktu secara komprehensif.'],
              ['icon' => 'event_available', 'title' => 'Jadwal Teratur',     'desc' => 'Manajemen jadwal kunjungan petugas kesehatan menjadi lebih efisien.'],
              ['icon' => 'devices',         'title' => 'Akses Mudah',        'desc' => 'Platform yang responsif, dapat diakses kapan saja dari perangkat apa saja.'],
            ];
            foreach ($features as $f):
            ?>
              <div class="flex gap-4">
                <div class="shrink-0 w-10 h-10 rounded-lg bg-secondary/20 flex items-center justify-center text-secondary-fixed">
                  <span class="material-symbols-outlined"><?php echo $f['icon']; ?></span>
                </div>
                <div>
                  <h4 class="font-label-md text-label-md mb-2 text-on-primary"><?php echo $f['title']; ?></h4>
                  <p class="font-body-md text-body-md opacity-70"><?php echo $f['desc']; ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="flex-1 w-full">
          <div class="rounded-3xl overflow-hidden shadow-2xl border-4 border-white/10 aspect-video bg-primary-container/50 flex items-center justify-center">
            <span class="material-symbols-outlined text-[80px] text-secondary-fixed/40">monitor_heart</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="py-24 bg-surface px-margin-desktop">
    <div class="max-w-4xl mx-auto bg-surface-container-high rounded-[32px] p-12 text-center shadow-[0_4px_12px_rgba(15,39,68,0.05)] border border-outline-variant">
      <h2 class="font-headline-lg text-headline-lg text-primary mb-6">Siap Memulai Monitoring Pasien?</h2>
      <p class="font-body-lg text-body-lg text-on-surface-variant mb-10">Bergabunglah dengan ratusan fasilitas kesehatan yang telah meningkatkan kualitas layanan home care mereka melalui sistem kami.</p>
      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="<?php echo BASE_URL; ?>/pages/pasien/cari.php"
           class="bg-primary text-on-primary px-10 py-4 rounded-full font-label-md text-label-md no-underline hover:scale-105 transition-all">Cari Data Pasien</a>
        <a href="<?php echo BASE_URL; ?>/pages/pasien/cari.php"
           class="bg-surface text-primary border border-primary px-10 py-4 rounded-full font-label-md text-label-md no-underline hover:bg-primary/5 transition-all">Cek Jadwal Pasien</a>
      </div>
    </div>
  </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const images = [
    "<?php echo BASE_URL; ?>/assets/image/image-welcome/image.jpg",
    "<?php echo BASE_URL; ?>/assets/image/image-welcome/image copy.jpg",
    "<?php echo BASE_URL; ?>/assets/image/image-welcome/image copy 2.jpg",
    "<?php echo BASE_URL; ?>/assets/image/image-welcome/image copy 3.jpg",
    "<?php echo BASE_URL; ?>/assets/image/image-welcome/image copy 4.jpg",
    "<?php echo BASE_URL; ?>/assets/image/image-welcome/image copy 5.jpg",
    "<?php echo BASE_URL; ?>/assets/image/image-welcome/image copy 6.jpg"
  ];
  
  let currentIdx = 0;
  const img1 = document.getElementById('bg-img-1');
  const img2 = document.getElementById('bg-img-2');
  
  let activeImg = img1;
  let inactiveImg = img2;
  
  function preloadImage(url, callback) {
    const img = new Image();
    img.src = url;
    img.onload = callback;
  }
  
  setInterval(() => {
    currentIdx = (currentIdx + 1) % images.length;
    const nextImageUrl = images[currentIdx];
    
    preloadImage(nextImageUrl, () => {
      inactiveImg.src = nextImageUrl;
      
      // Fade in the inactive/next image, and fade out the active one
      inactiveImg.classList.remove('opacity-0');
      inactiveImg.classList.add('opacity-100');
      activeImg.classList.remove('opacity-100');
      activeImg.classList.add('opacity-0');
      
      // Swap references
      const temp = activeImg;
      activeImg = inactiveImg;
      inactiveImg = temp;
    });
  }, 5000);
});
</script>

<?php require_once __DIR__ . '/components/partials/footer.php'; ?>
