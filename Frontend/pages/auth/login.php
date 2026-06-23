<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

if (isLoggedIn()) {
    $role = currentUser()['role'] ?? 'petugas';
    header('Location: ' . BASE_URL . '/pages/' . $role . '/dashboard.php');
    exit;
}

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $errors[] = 'Email dan password wajib diisi.';
    } else {
        $result = apiPost('/login', ['email' => $email, 'password' => $password], false);

        if ($result['status'] === 200 && isset($result['body']['token'])) {
            session_regenerate_id(true);
            saveSession($result['body']['token'], $result['body']['user']);
            $role = $result['body']['user']['role'];
            header('Location: ' . BASE_URL . '/pages/' . $role . '/dashboard.php');
            exit;
        } else {
            $errors[] = $result['body']['message'] ?? 'Email atau password salah.';
        }
    }
}

$pageTitle = 'Login Petugas';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<main class="flex w-full min-h-screen flex-col md:flex-row overflow-hidden">
  <!-- Left: Hero -->
  <section class="relative hidden md:flex md:w-1/2 lg:w-3/5 items-center justify-center p-12 overflow-hidden bg-primary-container">
    <div class="absolute inset-0 z-0">
      <div class="absolute inset-0 bg-gradient-to-r from-primary-container/90 via-primary-container/70 to-transparent z-10"></div>
    </div>
    <div class="relative z-10 max-w-xl text-on-primary">
      <div class="mb-8 inline-flex items-center gap-3 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full border border-white/20">
        <span class="material-symbols-outlined text-secondary-fixed" style="font-variation-settings: 'FILL' 1;">medical_services</span>
        <span class="font-label-md text-label-md tracking-wider">CAREVISIT MONITOR v<?php echo APP_VERSION; ?></span>
      </div>
      <h1 class="font-headline-lg text-headline-lg mb-6 leading-tight">Sistem Monitoring Kunjungan Medis Terpadu &amp; Terpercaya.</h1>
      <p class="font-body-lg text-body-lg text-on-primary-container mb-12 opacity-90 leading-relaxed">Akses dashboard administrasi untuk mengelola jadwal petugas, rekam medis pasien, dan laporan kunjungan secara real-time.</p>
      <div class="grid grid-cols-2 gap-8 pt-8 border-t border-white/10">
        <div>
          <p class="font-headline-md text-headline-md text-secondary-fixed mb-1">500+</p>
          <p class="font-label-sm text-label-sm text-on-primary-container opacity-80">Kunjungan/Hari</p>
        </div>
        <div>
          <p class="font-headline-md text-headline-md text-secondary-fixed mb-1">99.9%</p>
          <p class="font-label-sm text-label-sm text-on-primary-container opacity-80">Data Akurasi</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Right: Login Form -->
  <section class="flex-1 bg-surface-container-lowest flex items-center justify-center p-margin-mobile md:p-margin-desktop">
    <div class="w-full max-w-md">
      <div class="md:hidden flex items-center gap-3 mb-10">
        <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-on-primary">
          <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">monitor_heart</span>
        </div>
        <div>
          <h2 class="font-headline-md text-headline-md text-primary leading-none">CareVisit</h2>
          <p class="font-label-sm text-label-sm text-on-surface-variant">Monitor Administration</p>
        </div>
      </div>

      <div class="mb-10">
        <h2 class="font-headline-lg text-headline-lg text-primary mb-2">Selamat Datang</h2>
        <p class="font-body-md text-body-md text-on-surface-variant">Silakan masuk ke akun <span class="font-medium text-primary">Admin Panel</span> Anda.</p>
      </div>

      <?php if (! empty($errors)): ?>
        <div class="mb-6 p-4 rounded-lg bg-error-container text-on-error-container font-label-md">
          <?php foreach ($errors as $e): ?>
            <div><?php echo htmlspecialchars($e); ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="" class="space-y-6">
        <?php echo csrfField(); ?>
        <div class="space-y-2">
          <label class="font-label-md text-label-md text-on-surface block" for="email">Alamat Email</label>
          <div class="relative">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">mail</span>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"
                   class="w-full pl-12 pr-4 py-3.5 bg-surface-container rounded-lg border border-outline-variant text-on-surface font-body-md placeholder:text-on-surface-variant/50 focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary transition-all"
                   placeholder="nama@carevisit.com" required>
          </div>
        </div>

        <div class="space-y-2">
          <div class="flex justify-between items-center">
            <label class="font-label-md text-label-md text-on-surface block" for="password">Kata Sandi</label>
            <a href="forgot_password.php" class="font-label-sm text-label-sm text-secondary no-underline hover:underline">Lupa Sandi?</a>
          </div>
          <div class="relative">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">lock</span>
            <input type="password" id="password" name="password"
                   class="w-full pl-12 pr-12 py-3.5 bg-surface-container rounded-lg border border-outline-variant text-on-surface font-body-md placeholder:text-on-surface-variant/50 focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary transition-all"
                   placeholder="••••••••" required>
            <button type="button" class="absolute right-4 top-1/2 -translate-y-1/2 text-outline hover:text-primary transition-colors" id="togglePassword">
              <span class="material-symbols-outlined">visibility</span>
            </button>
          </div>
        </div>

        <div class="flex items-center">
          <label class="flex items-center cursor-pointer">
            <input type="checkbox" class="w-5 h-5 rounded border-outline-variant text-secondary focus:ring-secondary/20 transition-all cursor-pointer">
            <span class="ml-3 font-label-md text-label-md text-on-surface-variant">Ingat saya di perangkat ini</span>
          </label>
        </div>

        <button type="submit"
                class="w-full py-4 bg-primary text-on-primary font-label-md text-label-md rounded-lg shadow-sm hover:bg-primary-container active:scale-[0.98] transition-all flex items-center justify-center gap-2">
          <span>Masuk Sekarang</span>
          <span class="material-symbols-outlined">login</span>
        </button>
      </form>

      <div class="mt-12 pt-8 border-t border-surface-container-high">
        <div class="flex items-center gap-2 text-on-surface-variant mb-4">
          <span class="material-symbols-outlined text-secondary">verified_user</span>
          <p class="font-label-sm text-label-sm">Enkripsi Data Standar Medis</p>
        </div>
        <div class="flex justify-between items-center text-on-surface-variant">
          <p class="font-label-sm text-label-sm">© <?php echo date('Y'); ?> CareVisit Monitor</p>
          <div class="flex gap-4">
            <a href="#" class="font-label-sm text-label-sm text-on-surface-variant no-underline hover:text-primary transition-colors">Bantuan</a>
            <a href="#" class="font-label-sm text-label-sm text-on-surface-variant no-underline hover:text-primary transition-colors">Privasi</a>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
document.getElementById('togglePassword')?.addEventListener('click', function() {
    const p = document.getElementById('password');
    const icon = this.querySelector('.material-symbols-outlined');
    if (p.type === 'password') {
        p.type = 'text';
        icon.textContent = 'visibility_off';
    } else {
        p.type = 'password';
        icon.textContent = 'visibility';
    }
});
</script>

<?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
