<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('petugas');

$user = currentUser();
$name  = $user['name']  ?? '';
$email = $user['email'] ?? '';

$message = '';
$errors  = [];

// Fetch latest profile from API
$resProfile = apiGet('/profile');
$profileData = $resProfile['body']['data'] ?? $user;
$name  = $profileData['name']  ?? $name;
$email = $profileData['email'] ?? $email;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_action'])) {
    validateCsrf();
    if ($_POST['_action'] === 'update_profile') {
        $data = [
            'name'  => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
        ];
        $result = apiPut('/profile', $data);
        if ($result['status'] === 200) {
            $message = 'Profil berhasil diperbarui.';
            $_SESSION['user']['name'] = $data['name'];
            $name = $data['name'];
        } else {
            $errors[] = $result['body']['message'] ?? 'Gagal memperbarui profil.';
        }
    } elseif ($_POST['_action'] === 'change_password') {
        $data = [
            'current_password' => $_POST['current_password'] ?? '',
            'new_password' => $_POST['new_password'] ?? '',
            'new_password_confirmation' => $_POST['new_password_confirmation'] ?? '',
        ];
        $result = apiPost('/change-password', $data);
        if ($result['status'] === 200) {
            $message = 'Password berhasil diubah.';
        } else {
            $errors[] = $result['body']['message'] ?? 'Gagal mengubah password.';
        }
    }
}

$pageTitle = 'Profile';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_petugas.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">Profile Saya</h2>
    </header>

    <div class="p-margin-desktop flex-1 max-w-2xl mx-auto w-full space-y-6">
      <?php if ($message): ?>
        <div class="p-4 rounded-lg bg-secondary-container text-on-secondary-container font-label-md flex items-center gap-2">
          <span class="material-symbols-outlined">check_circle</span>
          <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>
      <?php if (!empty($errors)): ?>
        <div class="p-4 rounded-lg bg-error-container text-on-error-container font-label-md">
          <?php foreach ($errors as $e): ?><div><?php echo htmlspecialchars($e); ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- Avatar Card -->
      <div class="bg-white rounded-xl border border-outline-variant p-8 text-center">
        <div class="w-24 h-24 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-3xl mx-auto mb-4">
          <?php echo strtoupper(substr($name, 0, 2)); ?>
        </div>
        <h3 class="font-headline-md text-headline-md text-primary"><?php echo htmlspecialchars($name); ?></h3>
        <p class="text-label-md text-outline">Petugas Medis</p>
      </div>

      <!-- Edit Profil -->
      <div class="bg-white rounded-xl border border-outline-variant p-6">
        <h4 class="font-label-md text-label-md text-primary font-semibold mb-5">Edit Profil</h4>
        <form method="POST" class="space-y-4">
          <?php echo csrfField(); ?>
          <input type="hidden" name="_action" value="update_profile">
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>"
                   class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none" required>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>"
                   class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none" required>
          </div>
          <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg font-label-md hover:opacity-90 transition-all">Simpan Perubahan</button>
        </form>
      </div>

      <!-- Ganti Password -->
      <div class="bg-white rounded-xl border border-outline-variant p-6">
        <h4 class="font-label-md text-label-md text-primary font-semibold mb-5">Ganti Password</h4>
        <form method="POST" class="space-y-4">
          <?php echo csrfField(); ?>
          <input type="hidden" name="_action" value="change_password">
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Password Saat Ini</label>
            <input type="password" name="current_password"
                   class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none" required>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Password Baru</label>
            <input type="password" name="new_password" minlength="8"
                   class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none" required>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Konfirmasi Password Baru</label>
            <input type="password" name="new_password_confirmation" minlength="8"
                   class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none" required>
          </div>
          <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg font-label-md hover:opacity-90 transition-all">Ubah Password</button>
        </form>
      </div>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>
