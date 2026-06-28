<?php
require_once __DIR__ . '/../../config/config.php';
$pageTitle = 'Kontak';
require_once __DIR__ . '/../../components/layouts/head.php';
require_once __DIR__ . '/../../components/partials/navbar_publik.php';
?>
<main class="flex-grow">
  <section class="py-16 px-margin-desktop">
    <div class="max-w-3xl mx-auto">
      <h1 class="font-headline-lg text-headline-lg text-primary mb-6">Hubungi Kami</h1>
      <p class="text-body-md text-on-surface-variant mb-8">
        Aplikasi SIMONIK dikembangkan oleh <strong>Kelompok 10</strong> — Program Studi S1 Informatika, <strong>ITSK dr. Soepraoen Malang</strong>. Silakan hubungi kami melalui saluran berikut:
      </p>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-outline-variant">
          <span class="material-symbols-outlined text-primary text-3xl mb-3">location_on</span>
          <h3 class="font-label-md text-label-md text-primary mb-2">Kampus</h3>
          <p class="text-body-md text-on-surface-variant">ITSK dr. Soepraoen Malang</p>
          <p class="text-body-md text-on-surface-variant">Jl. Majapahit No. 1, Kiduldalem, Kec. Klojen</p>
          <p class="text-body-md text-on-surface-variant">Kota Malang, Jawa Timur</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-outline-variant">
          <span class="material-symbols-outlined text-primary text-3xl mb-3">group</span>
          <h3 class="font-label-md text-label-md text-primary mb-2">Pengembang</h3>
          <p class="text-body-md text-on-surface-variant"><strong>Dewi Nafiatul Khusnaini</strong> — 24102041</p>
          <p class="text-body-md text-on-surface-variant"><strong>Muhamad Septiyan</strong> — 24102036</p>
          <p class="text-body-md text-on-surface-variant"><strong>Muhammad Mardiansyah</strong> — 24102031</p>
          <p class="text-body-md text-on-surface-variant"><strong>Almyra Febriana Feriza</strong> — 24102054</p>
        </div>
      </div>
      <div class="bg-surface-container-low p-6 rounded-xl border border-outline-variant">
        <p class="font-label-sm text-label-sm text-on-surface-variant italic">
          Aplikasi ini merupakan proyek Ujian Akhir Semester (UAS) Pemrograman Web S1 Informatika ITSK dr. Soepraoen Malang. Seluruh data yang ditampilkan adalah data dummy/simulasi untuk keperluan akademik.
        </p>
      </div>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
