<?php
require_once __DIR__ . '/../../config/config.php';
$pageTitle = 'Tentang';
require_once __DIR__ . '/../../components/layouts/head.php';
require_once __DIR__ . '/../../components/partials/navbar_publik.php';
?>
<main class="flex-grow">
  <section class="py-16 px-margin-desktop">
    <div class="max-w-3xl mx-auto">
      <h1 class="font-headline-lg text-headline-lg text-primary mb-6">Tentang CareVisit Monitor</h1>
      <p class="text-body-md text-on-surface-variant mb-8">
        CareVisit Monitor adalah sistem monitoring pasien binaan dan kunjungan home care yang dikembangkan untuk membantu petugas kesehatan dalam melakukan pemantauan pasien secara terstruktur dan terdokumentasi dengan baik.
      </p>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-outline-variant">
          <span class="material-symbols-outlined text-primary text-3xl mb-3">visibility</span>
          <h3 class="font-label-md text-label-md text-primary mb-2">Visi</h3>
          <p class="text-body-md text-on-surface-variant">Menjadi platform monitoring home care terdepan yang mendukung kemandirian pasien dan profesionalisme tenaga kesehatan.</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-outline-variant">
          <span class="material-symbols-outlined text-primary text-3xl mb-3">flag</span>
          <h3 class="font-label-md text-label-md text-primary mb-2">Misi</h3>
          <p class="text-body-md text-on-surface-variant">Menyediakan sistem pencatatan dan monitoring yang akurat, mudah digunakan, dan dapat diakses oleh seluruh pemangku kepentingan.</p>
        </div>
      </div>
      <div class="bg-surface-container-low p-6 rounded-xl border border-outline-variant">
        <p class="font-label-sm text-label-sm text-on-surface-variant italic">
          Seluruh data pada aplikasi ini merupakan data dummy/simulasi untuk kebutuhan akademik. Aplikasi ini tidak memberikan diagnosis medis, saran pengobatan, atau rekomendasi medis spesifik.
        </p>
      </div>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
