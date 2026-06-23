<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

$message = '';
$errors  = [];
$email   = $_GET['email'] ?? '';
$token   = $_GET['token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $email    = trim($_POST['email'] ?? '');
    $token    = trim($_POST['token'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirmation = $_POST['password_confirmation'] ?? '';

    if (empty($email) || empty($token) || empty($password)) {
        $errors[] = 'Semua field wajib diisi.';
    } elseif ($password !== $password_confirmation) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password minimal 8 karakter.';
    } else {
        $result = apiPost('/reset-password', [
            'email' => $email,
            'token' => $token,
            'password' => $password,
            'password_confirmation' => $password_confirmation,
        ], false);

        if ($result['status'] === 200) {
            $message = 'Password berhasil direset. Silakan login.';
        } else {
            $errors[] = $result['body']['message'] ?? 'Token tidak valid atau sudah kedaluwarsa.';
        }
    }
}

$pageTitle = 'Reset Password';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<main class="flex items-center justify-center min-h-screen bg-surface px-4">
  <div class="w-full max-w-md">
    <div class="bg-white rounded-xl shadow-lg border border-outline-variant p-8">
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-primary-fixed rounded-full flex items-center justify-center mx-auto mb-4">
          <span class="material-symbols-outlined text-primary text-3xl">password</span>
        </div>
        <h1 class="font-headline-md text-headline-md text-primary mb-2">Reset Password</h1>
        <p class="text-on-surface-variant">Buat password baru untuk akun Anda.</p>
      </div>

      <?php if ($message): ?>
        <div class="mb-6 p-4 rounded-lg bg-secondary-container text-on-secondary-container font-label-md">
          <?php echo htmlspecialchars($message); ?>
        </div>
        <div class="text-center mt-4">
          <a href="login.php" class="bg-primary text-white px-6 py-2 rounded-lg font-label-md no-underline hover:opacity-90 transition-all inline-block">Login Sekarang</a>
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="mb-6 p-4 rounded-lg bg-error-container text-on-error-container font-label-md">
          <?php foreach ($errors as $e): ?>
            <div><?php echo htmlspecialchars($e); ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!$message): ?>
      <form method="POST" action="" class="space-y-5">
        <?php echo csrfField(); ?>
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <div>
          <label class="block font-label-md text-label-md text-on-surface mb-2" for="password">Password Baru</label>
          <input type="password" id="password" name="password"
                 class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary outline-none"
                 placeholder="Min. 8 karakter" minlength="8" required>
        </div>
        <div>
          <label class="block font-label-md text-label-md text-on-surface mb-2" for="password_confirmation">Konfirmasi Password</label>
          <input type="password" id="password_confirmation" name="password_confirmation"
                 class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary outline-none"
                 placeholder="Ulangi password" minlength="8" required>
        </div>
        <button type="submit"
                class="w-full py-3 bg-primary text-on-primary font-label-md rounded-lg hover:opacity-90 transition-all">
          Reset Password
        </button>
      </form>

      <div class="mt-6 text-center">
        <a href="login.php" class="text-secondary font-label-md no-underline hover:underline">
          <span class="material-symbols-outlined align-middle text-sm">arrow_back</span>
          Kembali ke Login
        </a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
