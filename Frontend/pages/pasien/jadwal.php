<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

$stats = apiGet('/public/stats', [], false);
$data  = $stats['body']['data'] ?? [];

$pageTitle = 'Jadwal Kunjungan';
require_once __DIR__ . '/../../components/layouts/head.php';
?>
<?php require_once __DIR__ . '/../../components/partials/navbar_publik.php'; ?>

<main class="flex-grow">
  <section class="relative py-24 px-margin-mobile md:px-margin-desktop overflow-hidden bg-surface-container-low" style="background: linear-gradient(135deg, #faf9fc 0%, #f0f4fa 100%);">
    <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#001229 0.5px, transparent 0.5px); background-size: 20px 20px;"></div>
    <div class="max-w-4xl mx-auto relative z-10">
      <div class="text-center mb-14">
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-secondary-container text-on-secondary-container text-label-sm mb-4">
          <span class="material-symbols-outlined">event_note</span> Layanan Home Care
        </span>
        <h1 class="font-headline-lg text-headline-lg md:text-[40px] text-primary mb-4">Jadwal Kunjungan Petugas</h1>
        <p class="text-body-md text-on-surface-variant max-w-2xl mx-auto">Kunjungan rumah oleh tenaga medis profesional sesuai jadwal yang telah ditentukan oleh admin. Setiap pasien mendapatkan jadwal khusus berdasarkan kondisi dan kebutuhan masing-masing.</p>
      </div>

      <!-- Info Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
        <div class="bg-white border border-outline-variant rounded-2xl p-8 text-center shadow-[0_4px_12px_rgba(15,39,68,0.05)]">
          <div class="w-14 h-14 rounded-2xl bg-primary-fixed flex items-center justify-center text-primary mx-auto mb-4">
            <span class="material-symbols-outlined text-3xl">access_time</span>
          </div>
          <h3 class="font-label-md text-label-md text-primary font-semibold mb-2">Jam Kunjungan</h3>
          <p class="text-body-md text-on-surface-variant">Senin – Sabtu<br>08:00 – 16:00 WIB</p>
        </div>
        <div class="bg-white border border-outline-variant rounded-2xl p-8 text-center shadow-[0_4px_12px_rgba(15,39,68,0.05)]">
          <div class="w-14 h-14 rounded-2xl bg-secondary-fixed flex items-center justify-center text-secondary mx-auto mb-4">
            <span class="material-symbols-outlined text-3xl">stethoscope</span>
          </div>
          <h3 class="font-label-md text-label-md text-primary font-semibold mb-2">Jenis Layanan</h3>
          <p class="text-body-md text-on-surface-variant">Monitoring Kesehatan, Perawatan Luka, Fisioterapi, Konsultasi Gizi, Terapi Obat</p>
        </div>
        <div class="bg-white border border-outline-variant rounded-2xl p-8 text-center shadow-[0_4px_12px_rgba(15,39,68,0.05)]">
          <div class="w-14 h-14 rounded-2xl bg-tertiary-fixed flex items-center justify-center text-tertiary mx-auto mb-4">
            <span class="material-symbols-outlined text-3xl">badge</span>
          </div>
          <h3 class="font-label-md text-label-md text-primary font-semibold mb-2">Tenaga Medis</h3>
          <p class="text-body-md text-on-surface-variant">Perawat terlatih dan dokter penanggung jawab berpengalaman</p>
        </div>
      </div>

      <!-- Cek Jadwal Pribadi -->
      <div class="bg-white border border-outline-variant rounded-2xl p-10 shadow-[0_4px_12px_rgba(15,39,68,0.05)] text-center">
        <div class="w-20 h-20 rounded-full bg-secondary-container flex items-center justify-center text-secondary mx-auto mb-6">
          <span class="material-symbols-outlined text-4xl">patient_list</span>
        </div>
        <h2 class="font-headline-md text-headline-md text-primary mb-4">Cek Jadwal Kunjungan Anda</h2>
        <p class="text-body-md text-on-surface-variant max-w-lg mx-auto mb-8">
          Pasien dapat melihat jadwal kunjungan pribadi, riwayat monitoring, dan informasi dokter penanggung jawab dengan memasukkan Kode Pasien atau NIK.
        </p>
        <a href="<?php echo BASE_URL; ?>/pages/pasien/cari.php"
           class="inline-flex items-center gap-3 bg-primary text-on-primary px-8 py-4 rounded-2xl font-label-md text-label-md no-underline hover:opacity-90 transition-all shadow-lg">
          <span class="material-symbols-outlined">search</span>
          Cari Data Pasien
          <span class="material-symbols-outlined">arrow_forward</span>
        </a>
        <p class="text-label-sm text-outline mt-4">Belum punya Kode Pasien? <a href="<?php echo BASE_URL; ?>/pages/public/konsultasi.php" class="text-secondary no-underline hover:underline">Daftar konsultasi</a></p>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
