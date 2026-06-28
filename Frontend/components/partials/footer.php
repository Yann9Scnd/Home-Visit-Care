<footer class="bg-surface-container-lowest border-t border-outline-variant">
  <div class="w-full py-8 px-margin-desktop max-w-container-max mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-center gap-6">
      <div class="flex flex-col items-center md:items-start">
        <span class="font-headline-md text-headline-md font-bold text-primary"><?php echo APP_NAME; ?></span>
        <p class="text-on-surface-variant font-body-md text-body-md">© <?php echo date('Y'); ?> Kelompok 10 — S1 Informatika ITSK dr. Soepraoen Malang</p>
        <p class="text-on-surface-variant font-body-sm text-body-sm">Jl. Majapahit No. 1, Kiduldalem, Kec. Klojen, Kota Malang</p>
      </div>
      <div class="flex gap-6">
        <a href="<?php echo BASE_URL; ?>/pages/public/about.php" class="text-on-surface-variant font-label-sm text-label-sm no-underline hover:text-secondary transition-colors">Tentang</a>
        <a href="<?php echo BASE_URL; ?>/pages/public/contact.php" class="text-on-surface-variant font-label-sm text-label-sm no-underline hover:text-secondary transition-colors">Kontak</a>
        <a href="<?php echo BASE_URL; ?>/pages/public/privacy.php" class="text-on-surface-variant font-label-sm text-label-sm no-underline hover:text-secondary transition-colors">Privasi</a>
      </div>
    </div>
  </div>
</footer>
<script>
function updateThemeToggles(isDark) {
    document.querySelectorAll('.theme-toggle').forEach(function(btn) {
        var icon = btn.querySelector('.theme-toggle-icon');
        var label = btn.querySelector('.theme-toggle-label');
        if (icon) icon.textContent = isDark ? 'light_mode' : 'dark_mode';
        if (label) label.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
    });
}

function toggleDarkMode() {
    var html = document.documentElement;
    html.classList.toggle('dark');
    var isDark = html.classList.contains('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    updateThemeToggles(isDark);
}

document.addEventListener('DOMContentLoaded', function() {
    var isDark = document.documentElement.classList.contains('dark');
    updateThemeToggles(isDark);
});
</script>
</body>
</html>
