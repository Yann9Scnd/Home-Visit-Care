<aside class="fixed left-0 top-0 h-full z-40 flex flex-col p-4 bg-surface-container-low border-r border-outline-variant w-64">
  <div class="mb-8 px-2">
    <h1 class="font-headline-md text-headline-md font-bold text-primary">Admin Panel</h1>
    <p class="font-label-md text-label-md text-on-surface-variant opacity-70">CareVisit Monitor</p>
  </div>
  <nav class="flex-1 space-y-1">
    <?php
    $currentPage = basename($_SERVER['PHP_SELF'], '.php');
    $menuItems = [
      ['href' => '/pages/admin/dashboard.php',  'icon' => 'dashboard',        'label' => 'Dashboard',         'page' => 'dashboard'],
      ['href' => '/pages/admin/pasien.php',     'icon' => 'person',           'label' => 'Pasien',             'page' => 'pasien'],
      ['href' => '/pages/admin/monitoring.php', 'icon' => 'monitor_heart',    'label' => 'Monitoring',         'page' => 'monitoring'],
      ['href' => '/pages/admin/petugas.php',    'icon' => 'medical_services', 'label' => 'Petugas',            'page' => 'petugas'],
      ['href' => '/pages/admin/jadwal.php',     'icon' => 'event',            'label' => 'Jadwal Kunjungan',   'page' => 'jadwal'],
      ['href' => '/pages/admin/laporan.php',    'icon' => 'assessment',       'label' => 'Laporan',            'page' => 'laporan'],
      ['href' => '/pages/admin/activity-logs.php', 'icon' => 'history',       'label' => 'Activity Logs',      'page' => 'activity-logs'],
    ];
    foreach ($menuItems as $item):
      $isActive = ($currentPage === $item['page']);
      $cls = $isActive
        ? 'flex items-center gap-3 bg-secondary-container text-on-secondary-container rounded-lg px-4 py-3 font-label-md text-label-md'
        : 'flex items-center gap-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg px-4 py-3 font-label-md text-label-md transition-all';
    ?>
      <a href="<?php echo BASE_URL . $item['href']; ?>" class="<?php echo $cls; ?>">
        <span class="material-symbols-outlined"><?php echo $item['icon']; ?></span>
        <span><?php echo $item['label']; ?></span>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="mt-auto border-t border-outline-variant pt-4 space-y-1">
    <button onclick="toggleDarkMode()"
            class="flex items-center gap-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg px-4 py-3 font-label-md text-label-md transition-all w-full cursor-pointer bg-transparent border-none text-left theme-toggle">
      <span class="material-symbols-outlined theme-toggle-icon">dark_mode</span>
      <span class="theme-toggle-label">Dark Mode</span>
    </button>
    <a href="<?php echo BASE_URL; ?>/pages/auth/logout.php"
       class="flex items-center gap-3 text-error hover:bg-error-container/20 rounded-lg px-4 py-3 font-label-md text-label-md transition-all">
      <span class="material-symbols-outlined">logout</span>
      <span>Logout</span>
    </a>
  </div>
</aside>
