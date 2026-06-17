<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('petugas');

$user = currentUser();
$name  = $user['name']  ?? 'Ns. Maya Sari';
$email = $user['email'] ?? 'maya@carevisit.id';

$pageTitle = 'Profile';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_petugas.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">Profile</h2>
    </header>

    <div class="p-margin-desktop flex-1 max-w-2xl mx-auto w-full space-y-6">
      <div class="bg-white rounded-xl border border-outline-variant p-8 text-center">
        <div class="w-24 h-24 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-3xl mx-auto mb-4">
          <?php echo strtoupper(substr($name, 0, 2)); ?>
        </div>
        <h3 class="font-headline-md text-headline-md text-primary"><?php echo htmlspecialchars($name); ?></h3>
        <p class="text-label-md text-outline">Petugas Medis</p>
      </div>

      <div class="bg-white rounded-xl border border-outline-variant p-6">
        <h4 class="font-label-md text-label-md text-primary font-semibold mb-5">Informasi Akun</h4>
        <div class="space-y-4">
          <div class="flex justify-between items-center py-3 border-b border-outline-variant">
            <span class="text-on-surface-variant">Nama</span>
            <span class="font-label-md text-primary"><?php echo htmlspecialchars($name); ?></span>
          </div>
          <div class="flex justify-between items-center py-3 border-b border-outline-variant">
            <span class="text-on-surface-variant">Email</span>
            <span class="font-label-md text-primary"><?php echo htmlspecialchars($email); ?></span>
          </div>
          <div class="flex justify-between items-center py-3 border-b border-outline-variant">
            <span class="text-on-surface-variant">Role</span>
            <span class="px-3 py-1 rounded-full bg-primary-fixed text-primary text-label-sm">Petugas</span>
          </div>
          <div class="flex justify-between items-center py-3">
            <span class="text-on-surface-variant">Terdaftar Sejak</span>
            <span class="font-label-md text-primary"><?php echo date('d M Y'); ?></span>
          </div>
        </div>
      </div>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>
