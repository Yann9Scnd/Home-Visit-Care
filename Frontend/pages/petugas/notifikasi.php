<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('petugas');

$res = apiGet('/notifications', ['page' => $_GET['page'] ?? 1]);
$data = $res['body']['data'] ?? [];
$notifs = $data['data'] ?? [];
$unreadCount = $res['body']['unread_count'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_action'])) {
    validateCsrf();
    if ($_POST['_action'] === 'mark_read' && isset($_POST['id'])) {
        apiPost("/notifications/{$_POST['id']}/read", []);
    } elseif ($_POST['_action'] === 'mark_all_read') {
        apiPost('/notifications/read-all', []);
    }
    header('Location: ' . BASE_URL . '/pages/petugas/notifikasi.php');
    exit;
}

$pageTitle = 'Notifikasi';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_petugas.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">Notifikasi</h2>
      <form method="POST" class="inline">
        <?php echo csrfField(); ?>
        <input type="hidden" name="_action" value="mark_all_read">
        <button type="submit" class="px-4 py-2 border border-outline-variant rounded-lg text-label-sm cursor-pointer hover:bg-surface-container-low transition-all"
          <?php echo $unreadCount === 0 ? 'disabled' : ''; ?>>
          Tandai Semua Dibaca
        </button>
      </form>
    </header>

    <div class="p-margin-desktop flex-1 max-w-3xl mx-auto w-full space-y-3">
      <?php if (empty($notifs)): ?>
        <div class="text-center py-12 text-on-surface-variant">
          <span class="material-symbols-outlined text-4xl mb-2">notifications_off</span>
          <p class="font-label-md">Tidak ada notifikasi.</p>
        </div>
      <?php else: ?>
        <?php foreach ($notifs as $n): ?>
          <div class="p-4 rounded-lg border <?php echo $n['is_read'] ? 'bg-white border-outline-variant' : 'bg-primary-fixed border-primary'; ?> flex items-start justify-between gap-4">
            <div class="flex items-start gap-3">
              <span class="material-symbols-outlined <?php echo $n['is_read'] ? 'text-on-surface-variant' : 'text-primary'; ?>">
                <?php echo $n['is_read'] ? 'notifications' : 'notifications_active'; ?>
              </span>
              <div>
                <p class="font-label-md"><?php echo htmlspecialchars($n['message']); ?></p>
                <p class="text-label-sm text-on-surface-variant mt-1"><?php echo date('d M Y H:i', strtotime($n['created_at'])); ?></p>
              </div>
            </div>
            <?php if (!$n['is_read']): ?>
              <form method="POST" class="inline">
                <?php echo csrfField(); ?>
                <input type="hidden" name="_action" value="mark_read">
                <input type="hidden" name="id" value="<?php echo $n['id']; ?>">
                <button type="submit" class="text-label-sm text-secondary hover:underline cursor-pointer bg-transparent border-none">Tandai dibaca</button>
              </form>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>
