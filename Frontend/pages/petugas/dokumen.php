<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('petugas');

$pasienId = $_GET['pasien_id'] ?? null;
if (!$pasienId) {
    header('Location: ' . BASE_URL . '/pages/petugas/pasien.php');
    exit;
}

$pasienRes = apiGet("/pasien/{$pasienId}");
$pasien = $pasienRes['body']['data'] ?? null;
if (!$pasien) {
    header('Location: ' . BASE_URL . '/pages/petugas/pasien.php');
    exit;
}

$dokumenList = apiGet("/dokumen/pasien/{$pasienId}");
$dokumen = $dokumenList['body']['data'] ?? [];

$message = '';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $file = $_FILES['file'] ?? null;
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Pilih file untuk diupload.';
    } else {
        $apiResult = apiUpload("/dokumen/pasien/{$pasienId}", 'file', $file, [
            'tipe_dokumen' => $_POST['tipe_dokumen'] ?? 'foto',
            'keterangan'   => $_POST['keterangan'] ?? '',
        ]);
        if ($apiResult['status'] === 201) {
            $message = 'Dokumen berhasil diupload.';
            $dokumen = apiGet("/dokumen/pasien/{$pasienId}")['body']['data'] ?? [];
        } else {
            $errors[] = $apiResult['body']['message'] ?? 'Gagal upload dokumen.';
        }
    }
}

$pageTitle = 'Dokumen';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_petugas.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">Dokumen Pasien</h2>
      <a href="<?php echo BASE_URL; ?>/pages/petugas/pasien_detail.php?id=<?php echo $pasienId; ?>"
         class="text-secondary font-label-md no-underline hover:underline">
        &larr; Kembali
      </a>
    </header>

    <div class="p-margin-desktop flex-1 max-w-2xl mx-auto w-full space-y-6">
      <div class="bg-white rounded-xl border border-outline-variant p-6">
        <h4 class="font-label-md font-semibold mb-2"><?php echo htmlspecialchars($pasien['nama_lengkap'] ?? $pasien['nama'] ?? 'Pasien'); ?></h4>
        <p class="text-label-sm text-on-surface-variant">
          Kode: <?php echo htmlspecialchars($pasien['kode_pasien'] ?? $pasien['kode'] ?? '-'); ?>
        </p>
      </div>

      <?php if ($message): ?>
        <div class="p-4 rounded-lg bg-secondary-container text-on-secondary-container font-label-md">
          <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>
      <?php if (!empty($errors)): ?>
        <div class="p-4 rounded-lg bg-error-container text-on-error-container font-label-md">
          <?php foreach ($errors as $e): ?><div><?php echo htmlspecialchars($e); ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="bg-white rounded-xl border border-outline-variant p-6">
        <h4 class="font-label-md text-label-md text-primary font-semibold mb-5">Upload Dokumen Baru</h4>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
          <?php echo csrfField(); ?>
          <div>
            <label class="block font-label-sm text-on-surface-variant mb-1">File (max 5MB)</label>
            <input type="file" name="file"
                   class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary outline-none"
                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" required>
          </div>
          <div>
            <label class="block font-label-sm text-on-surface-variant mb-1">Tipe Dokumen</label>
            <select name="tipe_dokumen"
                    class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary outline-none">
              <option value="foto">Foto</option>
              <option value="resep">Resep</option>
              <option value="surat_rujukan">Surat Rujukan</option>
              <option value="hasil_lab">Hasil Lab</option>
              <option value="lainnya">Lainnya</option>
            </select>
          </div>
          <div>
            <label class="block font-label-sm text-on-surface-variant mb-1">Keterangan (opsional)</label>
            <textarea name="keterangan" rows="2"
                      class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary outline-none"></textarea>
          </div>
          <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg font-label-md hover:opacity-90 transition-all">Upload</button>
        </form>
      </div>

      <div class="bg-white rounded-xl border border-outline-variant p-6">
        <h4 class="font-label-md text-label-md text-primary font-semibold mb-5">Dokumen Tersimpan (<?php echo count($dokumen); ?>)</h4>
        <?php if (empty($dokumen)): ?>
          <p class="text-on-surface-variant">Belum ada dokumen.</p>
        <?php else: ?>
          <div class="space-y-3">
            <?php foreach ($dokumen as $d): ?>
              <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low border border-outline-variant">
                <div class="flex items-center gap-3">
                  <span class="material-symbols-outlined text-primary">description</span>
                  <div>
                    <p class="font-label-md"><?php echo htmlspecialchars($d['nama_file']); ?></p>
                    <p class="text-label-sm text-on-surface-variant">
                      <?php echo htmlspecialchars($d['tipe_dokumen']); ?>
                      <?php if ($d['ukuran_file']): ?>
                        &middot; <?php echo round($d['ukuran_file'] / 1024, 1); ?> KB
                      <?php endif; ?>
                    </p>
                  </div>
                </div>
                <div class="flex gap-2">
                  <a href="<?php echo htmlspecialchars(BASE_URL . '/../../backend/public/storage/' . str_replace('public/', '', $d['path'])); ?>"
                     target="_blank"
                     class="px-3 py-1 rounded-lg border border-outline-variant text-label-sm no-underline hover:bg-surface-container-low transition-all">Lihat</a>
                  <form method="POST" action="<?php echo BASE_URL; ?>/pages/petugas/dokumen_hapus.php"
                        onsubmit="return confirm('Hapus dokumen ini?');" class="inline">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="dokumen_id" value="<?php echo $d['id']; ?>">
                    <input type="hidden" name="pasien_id" value="<?php echo $pasienId; ?>">
                    <button type="submit" class="px-3 py-1 rounded-lg border border-error text-error text-label-sm hover:bg-error-container transition-all cursor-pointer">Hapus</button>
                  </form>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>
