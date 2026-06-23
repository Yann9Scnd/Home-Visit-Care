<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('admin');

$page = $_GET['page'] ?? 1;
$perPage = $_GET['per_page'] ?? 50;
$res = apiGet('/activity-logs', ['page' => $page, 'per_page' => $perPage]);
$data = $res['body']['data'] ?? [];
$logs = $data['data'] ?? [];
$pagination = $data;

$pageTitle = 'Activity Logs';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_admin.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">Activity Logs</h2>
      <div class="flex items-center gap-4">
        <span class="text-label-sm text-on-surface-variant">Menampilkan <?php echo count($logs); ?> record</span>
        <a href="<?php echo $_SERVER['REQUEST_URI']; ?>" class="text-secondary font-label-sm no-underline hover:underline">Refresh</a>
      </div>
    </header>

    <div class="p-margin-desktop flex-1">
      <div class="bg-white rounded-xl border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-surface-container-low border-b border-outline-variant">
                <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Waktu</th>
                <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Aksi</th>
                <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">Deskripsi</th>
                <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase">User</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
              <?php if (empty($logs)): ?>
                <tr><td colspan="4" class="px-6 py-12 text-center text-on-surface-variant">Belum ada activity log.</td></tr>
              <?php else: ?>
                <?php foreach ($logs as $log): ?>
                <tr class="hover:bg-surface-container-low transition-colors">
                  <td class="px-6 py-4 text-label-sm text-on-surface-variant whitespace-nowrap">
                    <?php echo date('d M Y H:i', strtotime($log['created_at'])); ?>
                  </td>
                  <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-label-sm
                      <?php echo match($log['action']) {
                        'created' => 'bg-primary-fixed text-primary',
                        'updated' => 'bg-secondary-fixed text-secondary',
                        'deleted' => 'bg-error-container text-error',
                        default   => 'bg-surface-container-low text-on-surface-variant',
                      }; ?>">
                      <?php echo $log['action']; ?>
                    </span>
                  </td>
                  <td class="px-6 py-4 font-label-md text-primary max-w-md truncate">
                    <?php echo htmlspecialchars($log['description']); ?>
                  </td>
                  <td class="px-6 py-4 font-label-sm text-on-surface-variant">
                    <?php echo htmlspecialchars($log['user']['name'] ?? ($log['user_name'] ?? '-')); ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>
