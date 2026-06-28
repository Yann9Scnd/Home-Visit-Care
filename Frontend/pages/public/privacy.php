<?php
require_once __DIR__ . '/../../config/config.php';
$pageTitle = 'Kebijakan Privasi';
require_once __DIR__ . '/../../components/layouts/head.php';
require_once __DIR__ . '/../../components/partials/navbar_publik.php';
?>
<main class="flex-grow">
  <section class="py-16 px-margin-desktop">
    <div class="max-w-3xl mx-auto">
      <h1 class="font-headline-lg text-headline-lg text-primary mb-6">Kebijakan Privasi</h1>
      <div class="prose prose-sm max-w-none text-on-surface-variant space-y-4">
        <p>Kami menghargai privasi Anda. Kebijakan ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi pribadi Anda.</p>
        <h3 class="text-primary font-label-md mt-6">Data yang Dikumpulkan</h3>
        <p>Kami hanya mengumpulkan data yang Anda berikan secara sukarela, seperti nama, email, nomor telepon, dan informasi kesehatan yang relevan untuk keperluan monitoring.</p>
        <h3 class="text-primary font-label-md mt-6">Penggunaan Data</h3>
        <p>Data digunakan semata-mata untuk keperluan monitoring kesehatan pasien dan administrasi kunjungan home care. Data tidak akan dijual atau dibagikan kepada pihak ketiga tanpa persetujuan Anda.</p>
        <h3 class="text-primary font-label-md mt-6">Keamanan Data</h3>
        <p>Kami menerapkan langkah-langkah keamanan teknis dan organisasional yang sesuai untuk melindungi data pribadi Anda dari akses tidak sah, perubahan, pengungkapan, atau perusakan.</p>
        <h3 class="text-primary font-label-md mt-6">Tujuan Akademik</h3>
        <p>Aplikasi SIMONIK dikembangkan sebagai proyek <strong>Ujian Akhir Semester (UAS) Pemrograman Web</strong> Program Studi S1 Informatika, <strong>ITSK dr. Soepraoen Malang</strong> oleh <strong>Kelompok 10</strong>.</p>
        <ul class="list-disc list-inside space-y-1">
          <li>Dewi Nafiatul Khusnaini — 24102041</li>
          <li>Muhamad Septiyan — 24102036</li>
          <li>Muhammad Mardiansyah — 24102031</li>
          <li>Almyra Febriana Feriza — 24102054</li>
        </ul>
        <h3 class="text-primary font-label-md mt-6">Penyangkalan</h3>
        <p>Seluruh data pada aplikasi ini merupakan data dummy/simulasi untuk kebutuhan akademik. Aplikasi <strong>tidak</strong> memberikan diagnosis medis, saran pengobatan, atau rekomendasi medis spesifik.</p>
      </div>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
