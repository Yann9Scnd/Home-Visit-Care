<header class="bg-surface border-b border-outline-variant shadow-sm sticky top-0 z-50">
  <div class="flex justify-between items-center w-full px-margin-desktop h-16 max-w-container-max mx-auto">
    <a href="<?php echo BASE_URL; ?>/index.php" class="font-headline-lg text-headline-lg font-bold text-primary no-underline">
      CareVisit Monitor
    </a>
    <nav class="hidden md:flex gap-8 items-center h-full">
      <?php
      $currentFile = basename($_SERVER['PHP_SELF']);
      $navItems = [
        ['href' => '/index.php',                 'label' => 'Beranda',           'file' => 'index.php'],
        ['href' => '/pages/pasien/layanan.php',  'label' => 'Informasi Layanan', 'file' => 'layanan.php'],
        ['href' => '/pages/pasien/jadwal.php',   'label' => 'Jadwal Kunjungan',  'file' => 'jadwal.php'],
        ['href' => '/pages/pasien/cari.php',     'label' => 'Cari Pasien',       'file' => 'cari.php'],
      ];
      foreach ($navItems as $item):
        $active = ($currentFile === $item['file']);
      ?>
        <a href="<?php echo BASE_URL . $item['href']; ?>"
           class="font-label-md text-label-md no-underline <?php echo $active ? 'text-secondary border-b-2 border-secondary pb-1' : 'text-on-surface-variant hover:text-secondary transition-colors'; ?>">
          <?php echo $item['label']; ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="flex items-center gap-4">
      <div class="relative hidden lg:block">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
        <input type="text" class="pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg focus:outline-none focus:border-secondary text-label-md" placeholder="Cari...">
      </div>
      <a href="<?php echo BASE_URL; ?>/pages/auth/login.php"
         class="bg-primary text-on-primary px-6 py-2.5 rounded-lg font-label-md text-label-md no-underline hover:opacity-90 active:scale-95 transition-all">
        Login Petugas
      </a>
    </div>
  </div>
</header>
