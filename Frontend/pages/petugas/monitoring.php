<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('petugas');

$userId   = currentUser()['id'] ?? 0;
$userName = currentUser()['name'] ?? 'Petugas';
$message  = '';
$errors   = [];

$preselectedPasien = (int)($_GET['pasien_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $data = [
        'pasien_id'          => (int)($_POST['pasien_id'] ?? 0),
        'petugas_id'         => $userId,
        'tanggal_monitoring' => $_POST['tanggal_monitoring'] ?? '',
        'tekanan_darah'      => trim($_POST['tekanan_darah'] ?? ''),
        'suhu_tubuh'         => (float)($_POST['suhu_tubuh'] ?? 0),
        'keluhan'            => trim($_POST['keluhan'] ?? ''),
        'catatan_petugas'    => trim($_POST['catatan_petugas'] ?? ''),
        'rekomendasi'        => trim($_POST['rekomendasi'] ?? ''),
        'status'             => $_POST['status'] ?? 'stabil',
    ];
    $result = apiPost('/monitoring', $data);
    if ($result['status'] === 201) {
        $message = 'Hasil monitoring berhasil disimpan.';
    } else {
        $errors = $result['body']['errors'] ?? [$result['body']['message'] ?? 'Terjadi kesalahan.'];
    }
}

$pasienList = apiGet('/pasien')['body']['data']['data'] ?? [];
if (empty($pasienList)) {
    $pasienList = [['id'=>1,'nama_pasien'=>'Tn. Ahmad Subarjo'],['id'=>2,'nama_pasien'=>'Ny. Siti Rahmawati'],['id'=>3,'nama_pasien'=>'An. Kevin Pratama']];
}

$pageTitle = 'Input Monitoring';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_petugas.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">Input Monitoring</h2>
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

      <form method="POST" action="" class="max-w-2xl mx-auto space-y-6">
        <?php echo csrfField(); ?>
        <div class="bg-white rounded-xl p-6 border border-outline-variant">
          <h3 class="font-label-sm text-outline uppercase tracking-wider mb-5">Data Monitoring</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Pasien <span class="text-error">*</span></label>
              <select name="pasien_id" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
                <option value="" disabled <?php echo !$preselectedPasien ? 'selected' : ''; ?>>Pilih pasien</option>
                <?php foreach ($pasienList as $p): ?>
                  <option value="<?php echo $p['id']; ?>" <?php echo $p['id'] === $preselectedPasien ? 'selected' : ''; ?>><?php echo htmlspecialchars($p['nama_pasien']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tanggal</label>
              <input type="date" name="tanggal_monitoring" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tekanan Darah (mmHg)</label>
              <input type="text" name="tekanan_darah" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="120/80" value="120/80" required>
            </div>
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Suhu Tubuh (°C)</label>
              <input type="number" name="suhu_tubuh" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="36.5" min="35" max="42" step="0.1" value="36.5" required>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl p-6 border border-outline-variant">
          <h3 class="font-label-sm text-outline uppercase tracking-wider mb-5">Catatan & Observasi</h3>
          <div class="space-y-5">
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Keluhan</label>
              <textarea name="keluhan" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2 resize-none" rows="2"></textarea>
            </div>
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Catatan Petugas</label>
              <textarea name="catatan_petugas" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2 resize-none" rows="2"></textarea>
            </div>
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Rekomendasi</label>
              <textarea name="rekomendasi" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2 resize-none" rows="3"></textarea>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl p-6 border border-outline-variant">
          <h3 class="font-label-sm text-outline uppercase tracking-wider mb-5">Status</h3>
          <div class="flex flex-wrap gap-4">
            <?php $statuses = [['stabil','Stabil','check_circle','text-secondary'], ['perlu_kontrol','Perlu Kontrol','warning','text-on-tertiary-container'], ['perlu_rujukan','Perlu Rujukan','emergency_home','text-error']]; ?>
            <?php foreach ($statuses as $i => $sv): ?>
            <label class="cursor-pointer group">
              <input type="radio" name="status" value="<?php echo $sv[0]; ?>" class="hidden peer" <?php echo $i === 0 ? 'checked' : ''; ?>>
              <div class="px-5 py-3 rounded-lg border-2 border-outline-variant flex items-center gap-2 peer-checked:border-secondary peer-checked:bg-secondary-container transition-all">
                <span class="material-symbols-outlined <?php echo $sv[3]; ?>"><?php echo $sv[2]; ?></span>
                <span class="font-label-md text-primary"><?php echo $sv[1]; ?></span>
              </div>
            </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="flex justify-end gap-4">
          <a href="dashboard.php" class="px-8 py-3 rounded-lg border border-outline text-on-surface-variant font-label-md no-underline hover:bg-surface-container-high transition-all">Batal</a>
          <button type="submit" class="px-10 py-3 rounded-lg bg-primary text-white font-label-md hover:opacity-90 transition-all flex items-center gap-2">
            <span class="material-symbols-outlined">save</span> Simpan
          </button>
        </div>
      </form>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>
