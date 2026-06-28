<?php
require_once __DIR__ . '/../../config/config.php';
$pageTitle = 'Layanan Home Care';

$layananList = [
  [
    'icon' => 'personal_injury',
    'title' => 'Perawatan Luka Kronis',
    'desc'  => 'Perawatan luka post-operasi, luka diabetik, luka tekan (decubitus) dengan teknik steril modern.',
    'color' => 'bg-primary-fixed',
    'iconBg'=> 'bg-primary-container',
  ],
  [
    'icon' => 'monitor_heart',
    'title' => 'Monitoring Penyakit Kronis',
    'desc'  => 'Pemantauan tekanan darah, gula darah, kolesterol, dan fungsi vital lainnya secara berkala oleh perawat terlatih.',
    'color' => 'bg-secondary-container',
    'iconBg'=> 'bg-secondary',
  ],
  [
    'icon' => 'elderly',
    'title' => 'Perawatan Lansia',
    'desc'  => 'Layanan home care komprehensif untuk lansia mulai dari bantuan aktivitas harian, pemberian obat, hingga fisioterapi dasar.',
    'color' => 'bg-tertiary-fixed',
    'iconBg'=> 'bg-tertiary-container',
  ],
  [
    'icon' => 'vaccines',
    'title' => 'Terapi Obat & Infus',
    'desc'  => 'Pemberian obat injeksi, terapi infus di rumah, dan manajemen obat-obatan rutin oleh tenaga apoteker klinis.',
    'color' => 'bg-error-container',
    'iconBg'=> 'bg-error',
  ],
  [
    'icon' => 'nutrition',
    'title' => 'Konsultasi Gizi',
    'desc'  => 'Rekomendasi menu sehat bagi pasien diabetes, hipertensi, jantung, dan ginjal yang disesuaikan dengan kondisi.',
    'color' => 'bg-primary-fixed',
    'iconBg'=> 'bg-primary',
  ],
  [
    'icon' => 'rehab',
    'title' => 'Fisioterapi Rumahan',
    'desc'  => 'Latihan gerak dan pemulihan fungsi motorik untuk pasien pasca-stroke, pasca-operasi sendi, atau cedera olahraga.',
    'color' => 'bg-tertiary-fixed',
    'iconBg'=> 'bg-tertiary',
  ],
];

$keunggulan = [
  'Sertifikat Terstandar'  => 'Semua tenaga medis memiliki STR aktif dan pengalaman klinis minimal 3 tahun.',
  'Respon Cepat 2x24 Jam'  => 'Kunjungan pertama dijadwalkan dalam 2 x 24 jam setelah pendaftaran diverifikasi.',
  'Laporan Digital'        => 'Ringkasan hasil monitoring dikirim langsung ke aplikasi atau WhatsApp keluarga pasien.',
  'Biaya Transparan'       => 'Tidak ada biaya tersembunyi. Rincian layanan dan biaya disampaikan sebelum konfirmasi awal.',
  'Emergency Siap 24 Jam'  => 'Layanan darurat telemedicine dan rujukan ke RS rekanan tersedia 24 jam non-stop.',
  'Garansi Kepuasan'       => 'Tidak puas dengan pelayanan? Kami berikan konsultasi gratis dokter spesialis sebagai kompensasi.',
];

require_once __DIR__ . '/../../components/layouts/head.php';
?>
<?php require_once __DIR__ . '/../../components/partials/navbar_publik.php'; ?>

<main class="flex-grow">
  <!-- Hero -->
  <section class="relative py-24 px-margin-mobile md:px-margin-desktop text-center overflow-hidden bg-surface-container-low" style="background:#faf9fc">
    <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#001229 0.5px, transparent 0.5px); background-size: 20px 20px;"></div>
    <div class="max-w-3xl mx-auto relative z-10">
      <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-fixed text-primary text-label-sm mb-6">Layanan Medis Profesional di Rumah Anda</span>
      <h1 class="font-headline-lg text-headline-lg md:text-[44px] text-primary mb-6 leading-tight">Rawat Orang Tersayang <br>Tanpa Harus ke Rumah Sakit</h1>
      <p class="text-body-lg text-on-surface-variant mb-10 max-w-2xl mx-auto">SIMONIK menghadirkan tenaga medis profesional langsung ke rumah Anda dengan protokol keselamatan tinggi dan sentuhan hangat keluarga.</p>
      <a href="cari.php" class="inline-flex items-center gap-2 bg-primary text-white px-8 py-4 rounded-xl text-label-md font-label-md shadow-lg shadow-primary/20 hover:bg-opacity-90 transition-all no-underline">Mulai Konsultasi Sekarang</a>
    </div>
  </section>

  <!-- Layanan Cards -->
  <section class="py-20 px-margin-mobile md:px-margin-desktop bg-white">
    <div class="max-w-container-max mx-auto">
      <div class="text-center mb-14">
        <p class="text-label-sm text-secondary uppercase tracking-widest mb-2">Yang Kami Sediakan</p>
        <h2 class="font-headline-lg text-headline-lg text-primary">Layanan Unggulan Home Care</h2>
        <p class="text-on-surface-variant mt-3">Dari perawatan luka hingga fisioterapi, semua bisa dilakukan di rumah.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($layananList as $l): ?>
        <div class="group bg-surface-container-low border border-outline-variant rounded-2xl p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
          <div class="w-14 h-14 rounded-xl <?php echo $l['iconBg']; ?> flex items-center justify-center mb-5 text-white">
            <span class="material-symbols-outlined text-[28px]"><?php echo $l['icon']; ?></span>
          </div>
          <h3 class="font-label-lg text-label-lg text-primary mb-2"><?php echo $l['title']; ?></h3>
          <p class="text-body-md text-on-surface-variant leading-relaxed"><?php echo $l['desc']; ?></p>
          <div class="mt-4 h-0.5 bg-surface-variant rounded-full overflow-hidden">
            <div class="h-full w-0 group-hover:w-full bg-secondary transition-all duration-500 rounded-full"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Keunggulan -->
  <section class="py-20 px-margin-mobile md:px-margin-desktop bg-surface-container-low" style="background:#f5f7fa">
    <div class="max-w-container-max mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div>
        <p class="text-label-sm text-secondary uppercase tracking-widest mb-2">Kenapa Memilih Kami</p>
        <h2 class="font-headline-lg text-headline-lg text-primary mb-6">Standar Klinis di Setiap Kunjungan</h2>
        <div class="space-y-5">
          <?php foreach ($keunggulan as $title => $desc): ?>
          <div class="flex gap-4">
            <span class="material-symbols-outlined text-secondary mt-0.5">verified</span>
            <div>
              <p class="font-label-md text-label-md text-primary"><?php echo $title; ?></p>
              <p class="text-body-md text-on-surface-variant"><?php echo $desc; ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="relative">
        <div class="aspect-[4/3] rounded-2xl bg-gradient-to-br from-primary to-secondary p-8 flex flex-col justify-end text-white shadow-2xl overflow-hidden">
          <div class="absolute -top-8 -right-8 w-48 h-48 bg-white/10 rounded-full"></div>
          <div class="absolute -bottom-8 -left-8 w-64 h-64 bg-white/5 rounded-full"></div>
          <div class="relative z-10">
            <span class="material-symbols-outlined text-[56px] mb-4">medical_services</span>
            <p class="font-headline-md text-headline-md mb-1">+2.500</p>
            <p class="text-body-md">Kunjungan berhasil dilakukan</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="py-20 px-margin-mobile md:px-margin-desktop bg-primary">
    <div class="max-w-container-max mx-auto text-center">
      <h2 class="font-headline-lg text-headline-lg text-on-primary mb-4">Siap Mendapatkan Layanan Home Care?</h2>
      <p class="text-body-lg text-on-primary/80 mb-8 max-w-xl mx-auto">Cukup klik tombol di bawah, tim kami akan menghubungi Anda dalam 2 jam untuk menyesuaikan jadwal kunjungan.</p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="cari.php" class="inline-flex items-center gap-2 bg-on-primary text-primary px-8 py-4 rounded-xl text-label-md font-label-md hover:bg-surface-container-lowest transition-all no-underline">Cari Data Pasien</a>
        <a href="jadwal.php" class="inline-flex items-center gap-2 border border-on-primary text-on-primary px-8 py-4 rounded-xl text-label-md font-label-md hover:bg-white/10 transition-all no-underline">Info Jadwal Kunjungan</a>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
