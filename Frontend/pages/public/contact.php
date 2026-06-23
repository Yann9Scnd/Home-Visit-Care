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
      <p class="text-body-md text-on-surface-variant mb-8">Jika Anda memiliki pertanyaan atau membutuhkan bantuan, silakan hubungi kami melalui saluran berikut:</p>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-outline-variant text-center">
          <span class="material-symbols-outlined text-primary text-3xl mb-3">email</span>
          <h3 class="font-label-md text-label-md text-primary mb-2">Email</h3>
          <p class="text-body-md text-on-surface-variant">support@carevisit.id</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-outline-variant text-center">
          <span class="material-symbols-outlined text-primary text-3xl mb-3">call</span>
          <h3 class="font-label-md text-label-md text-primary mb-2">Telepon</h3>
          <p class="text-body-md text-on-surface-variant">(021) 1234-5678</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-outline-variant text-center">
          <span class="material-symbols-outlined text-primary text-3xl mb-3">location_on</span>
          <h3 class="font-label-md text-label-md text-primary mb-2">Alamat</h3>
          <p class="text-body-md text-on-surface-variant">Jl. Medika No. 10, Jakarta</p>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
