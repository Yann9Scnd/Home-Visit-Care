<header class="bg-surface border-b border-outline-variant shadow-sm sticky top-0 z-50">
  <div class="flex justify-between items-center w-full px-4 md:px-margin-desktop h-16 max-w-container-max mx-auto">
    <a href="<?php echo BASE_URL; ?>/index.php" class="flex items-center gap-2 no-underline whitespace-nowrap">
      <img src="<?php echo BASE_URL; ?>/assets/image/logo/logo.jpeg" alt="SIMONIK" class="h-8 w-8 rounded-lg object-cover">
      <span class="text-lg md:text-2xl font-bold text-primary">SIMONIK</span>
    </a>
    <nav class="hidden xl:flex gap-4 xl:gap-8 items-center h-full">
      <?php
      $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
      $currentFile = basename($currentPath);
      $navItems = [
        ['href' => '/index.php',                          'label' => 'Beranda',           'file' => 'index.php'],
        ['href' => '/pages/public/about.php',             'label' => 'Tentang',           'file' => 'about.php'],
        ['href' => '/pages/pasien/layanan.php',           'label' => 'Layanan',           'file' => 'layanan.php'],
        ['href' => '/pages/pasien/jadwal.php',            'label' => 'Jadwal Kunjungan',  'file' => 'jadwal.php'],
        ['href' => '/pages/pasien/cari.php',              'label' => 'Cari Pasien',       'file' => 'cari.php'],
        ['href' => '/pages/public/konsultasi.php',        'label' => 'Konsultasi',        'file' => 'konsultasi.php'],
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
    <div class="flex items-center gap-2 md:gap-4">
      <button onclick="toggleMobileMenu()"
              class="xl:hidden p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low transition-all cursor-pointer border border-outline-variant"
              aria-label="Menu">
        <span class="material-symbols-outlined" id="menuIcon">menu</span>
      </button>
      <button onclick="toggleDarkMode()"
              class="p-1.5 md:p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low transition-all cursor-pointer border border-outline-variant theme-toggle"
              title="Ganti Tema Gelap/Terang">
        <span class="material-symbols-outlined theme-toggle-icon">dark_mode</span>
      </button>
    </div>
  </div>

  <!-- Mobile Menu Overlay -->
  <div class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 hidden xl:hidden" id="mobileOverlay" onclick="toggleMobileMenu()"></div>
  <div class="fixed top-0 left-0 h-full w-72 bg-surface z-50 shadow-2xl border-r border-outline-variant transform -translate-x-full transition-transform duration-300 xl:hidden" id="mobileMenu">
    <div class="flex items-center justify-between px-6 h-16 border-b border-outline-variant">
      <span class="text-lg font-bold text-primary">Menu</span>
      <button onclick="toggleMobileMenu()" class="p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low transition-all">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <nav class="p-4 space-y-1">
      <?php foreach ($navItems as $item):
        $active = ($currentFile === $item['file']);
      ?>
        <a href="<?php echo BASE_URL . $item['href']; ?>"
           class="flex items-center gap-3 px-4 py-3 rounded-lg no-underline <?php echo $active ? 'bg-secondary-container text-on-secondary-container font-label-md' : 'text-on-surface-variant hover:bg-surface-container-high font-label-md transition-all'; ?>">
          <?php
          $icons = [
            'index.php'    => 'home',
            'about.php'    => 'info',
            'layanan.php'  => 'medical_services',
            'jadwal.php'   => 'event',
            'cari.php'     => 'search',
            'konsultasi.php' => 'forum',
          ];
          $icon = $icons[$item['file']] ?? 'circle';
          ?>
          <span class="material-symbols-outlined"><?php echo $icon; ?></span>
          <?php echo $item['label']; ?>
        </a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>

<script>
function toggleMobileMenu() {
    var menu = document.getElementById('mobileMenu');
    var overlay = document.getElementById('mobileOverlay');
    var icon = document.getElementById('menuIcon');
    var isOpen = !menu.classList.contains('-translate-x-full');
    menu.classList.toggle('-translate-x-full', isOpen);
    overlay.classList.toggle('hidden', isOpen);
    document.body.style.overflow = isOpen ? '' : 'hidden';
    if (icon) icon.textContent = isOpen ? 'menu' : 'close';
}
</script>
