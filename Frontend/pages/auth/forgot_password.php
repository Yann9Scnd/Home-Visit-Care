<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

$message = '';
$errors  = [];
$email   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $email = trim($_POST['email'] ?? '');
    if (empty($email)) {
        $errors[] = 'Email wajib diisi.';
    } else {
        $result = apiPost('/forgot-password', ['email' => $email], false);
        if ($result['status'] === 200) {
            $message = 'Link reset password telah dikirim. Silakan cek email Anda.';
            $resetToken = $result['body']['reset_token'] ?? '';
        } else {
            $errors[] = $result['body']['message'] ?? 'Email tidak ditemukan.';
        }
    }
}

$pageTitle = 'Lupa Password';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<main class="flex items-center justify-center min-h-screen bg-surface px-4">
  <div class="w-full max-w-md">
    <div class="bg-white rounded-xl shadow-lg border border-outline-variant p-8">
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-primary-fixed rounded-full flex items-center justify-center mx-auto mb-4">
          <span class="material-symbols-outlined text-primary text-3xl">lock_reset</span>
        </div>
        <h1 class="font-headline-md text-headline-md text-primary mb-2">Lupa Password</h1>
        <p class="text-on-surface-variant">Masukkan email terdaftar Anda untuk menerima link reset password.</p>
      </div>

      <?php if ($message): ?>
        <div class="mb-6 p-4 rounded-lg bg-secondary-container text-on-secondary-container font-label-md">
          <?php echo htmlspecialchars($message); ?>
          <?php if (isset($resetToken)): ?>
            <div class="mt-2 p-2 bg-white/20 rounded text-xs break-all">Token: <?php echo htmlspecialchars($resetToken); ?></div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="mb-6 p-4 rounded-lg bg-error-container text-on-error-container font-label-md">
          <?php foreach ($errors as $e): ?>
            <div><?php echo htmlspecialchars($e); ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="" class="space-y-5">
        <?php echo csrfField(); ?>
        <div>
          <label class="block font-label-md text-label-md text-on-surface mb-2" for="email">Alamat Email</label>
          <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"
                 class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary outline-none"
                 placeholder="nama@carevisit.com" required>
        </div>
        <button type="submit"
                class="w-full py-3 bg-primary text-on-primary font-label-md rounded-lg hover:opacity-90 transition-all">
          Kirim Link Reset
        </button>
      </form>

      <div class="mt-6 text-center">
        <a href="login.php" class="text-secondary font-label-md no-underline hover:underline">
          <span class="material-symbols-outlined align-middle text-sm">arrow_back</span>
          Kembali ke Login
        </a>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
