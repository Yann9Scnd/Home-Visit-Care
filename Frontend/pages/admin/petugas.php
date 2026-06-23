<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('admin');

$message = '';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    if (isset($_POST['_action']) && $_POST['_action'] === 'store') {
        $data = [
            'name'     => trim($_POST['name'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'role'     => 'petugas',
        ];
        $result = apiPost('/register', $data);
        if (in_array($result['status'], [200, 201])) {
            $message = 'Petugas berhasil ditambahkan.';
        } else {
            $errors = $result['body']['errors'] ?? [$result['body']['message'] ?? 'Gagal menambahkan petugas.'];
        }
    } elseif (isset($_POST['_action']) && $_POST['_action'] === 'delete') {
        $id     = (int)($_POST['id'] ?? 0);
        $result = apiDelete('/petugas/' . $id);
        $message = $result['status'] === 200 ? 'Petugas dihapus.' : 'Gagal menghapus.';
    }
}

$resPetugas  = apiGet('/petugas');
$petugasList = $resPetugas['body']['data'] ?? [];

if (empty($petugasList)) {
    $petugasList = [
        ['id' => 1, 'name' => 'dr. Bambang Irawan',  'email' => 'bambang@carevisit.id', 'role' => 'dokter'],
        ['id' => 2, 'name' => 'Ns. Maya Sari',       'email' => 'maya@carevisit.id',    'role' => 'perawat'],
        ['id' => 3, 'name' => 'dr. Fitri Handayani', 'email' => 'fitri@carevisit.id',   'role' => 'dokter'],
    ];
}

$pageTitle = 'Kelola Petugas';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_admin.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">Kelola Petugas Medis</h2>
      <button onclick="toggleModal('petugasModal')"
              class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-lg font-label-md hover:opacity-90 transition-all shadow-sm">
        <span class="material-symbols-outlined">add</span>
        Tambah Petugas
      </button>
    </header>

    <div class="p-margin-desktop flex-1">
      <?php if ($message): ?>
        <div class="mb-4 p-4 rounded-lg bg-secondary-container text-on-secondary-container font-label-md flex items-center gap-2">
          <span class="material-symbols-outlined">check_circle</span>
          <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>
      <?php if (! empty($errors)): ?>
        <div class="mb-4 p-4 rounded-lg bg-error-container text-on-error-container font-label-md">
          <?php foreach ($errors as $e): ?><div><?php echo htmlspecialchars(is_array($e) ? implode(', ', $e) : $e); ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
        <?php foreach ($petugasList as $pt): ?>
        <div class="bg-white rounded-xl border border-outline-variant p-6 shadow-[0_4px_12px_rgba(15,39,68,0.05)] hover:shadow-lg transition-all group relative">
          <div class="flex items-center gap-4 mb-4">
            <div class="w-14 h-14 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-xl">
              <?php echo strtoupper(substr($pt['name'], 0, 2)); ?>
            </div>
            <div class="flex-1">
              <p class="font-label-md text-label-md text-primary font-semibold"><?php echo htmlspecialchars($pt['name']); ?></p>
              <p class="text-label-sm text-outline"><?php echo htmlspecialchars($pt['email']); ?></p>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant text-label-sm"><?php echo ucfirst($pt['role'] ?? 'petugas'); ?></span>
          </div>
          <form method="POST" class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity" onsubmit="return confirm('Hapus petugas <?php echo htmlspecialchars($pt['name']); ?>?')">
            <?php echo csrfField(); ?>
            <input type="hidden" name="_action" value="delete">
            <input type="hidden" name="id" value="<?php echo $pt['id']; ?>">
            <button type="submit" class="p-2 text-on-surface-variant hover:text-error hover:bg-error-container/30 rounded-lg transition-all">
              <span class="material-symbols-outlined">delete</span>
            </button>
          </form>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>

<!-- Modal Tambah Petugas -->
<div class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" id="petugasModal">
  <div class="absolute inset-0 bg-primary-container/40 backdrop-blur-sm" onclick="toggleModal('petugasModal')"></div>
  <div class="relative bg-white w-full max-w-md rounded-xl shadow-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container flex justify-between items-center">
      <h3 class="font-headline-md text-headline-md text-primary font-bold">Tambah Petugas Medis</h3>
      <button class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-all" onclick="toggleModal('petugasModal')">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <form method="POST" action="" class="p-6 space-y-5">
      <?php echo csrfField(); ?>
      <input type="hidden" name="_action" value="store">
      <div>
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Nama Lengkap <span class="text-error">*</span></label>
        <input type="text" name="name" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Nama petugas" required>
      </div>
      <div>
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Email <span class="text-error">*</span></label>
        <input type="email" name="email" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="email@carevisit.id" required>
      </div>
      <div>
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Password Awal <span class="text-error">*</span></label>
        <input type="password" name="password" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Min. 8 karakter" minlength="8" required>
      </div>
      <div class="mt-8 flex justify-end gap-3 pt-6 border-t border-outline-variant">
        <button type="button" class="px-6 py-2.5 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container transition-all" onclick="toggleModal('petugasModal')">Batal</button>
        <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg font-label-md hover:shadow-lg hover:bg-primary/90 transition-all flex items-center gap-2">
          <span class="material-symbols-outlined">save</span> Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleModal(id) {
    const modal = document.getElementById(id);
    if (modal.classList.contains('hidden')) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    } else {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}
</script>
