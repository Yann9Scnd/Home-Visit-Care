<?php
require_once __DIR__ . '/../config/config.php';

$pageTitle = 'Akses Ditolak';
require_once __DIR__ . '/../components/layouts/head.php';
?>

<main class="flex-grow flex items-center justify-center px-margin-mobile">
  <div class="max-w-md text-center py-20">
    <div class="w-24 h-24 rounded-full bg-error-container flex items-center justify-center mx-auto mb-8">
      <span class="material-symbols-outlined text-[48px] text-error">block</span>
    </div>
    <h1 class="font-headline-lg text-headline-lg text-primary mb-3">403 — Akses Ditolak</h1>
    <p class="text-body-md text-on-surface-variant mb-8">Anda tidak memiliki izin untuk mengakses halaman ini. Silakan hubungi administrator jika Anda yakin ini adalah kesalahan.</p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="<?php echo BASE_URL; ?>/pages/auth/login.php" class="inline-flex items-center gap-2 bg-primary text-white px-8 py-3 rounded-xl font-label-md no-underline hover:opacity-90 transition-all">
        <span class="material-symbols-outlined">login</span> Kembali ke Login
      </a>
      <a href="<?php echo BASE_URL; ?>/index.php" class="inline-flex items-center gap-2 border border-outline-variant text-on-surface-variant px-8 py-3 rounded-xl font-label-md no-underline hover:bg-surface-container-low transition-all">
        <span class="material-symbols-outlined">home</span> Beranda
      </a>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../components/partials/footer.php'; ?>
