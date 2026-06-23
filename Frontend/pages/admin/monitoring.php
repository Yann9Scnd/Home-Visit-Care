<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('admin');

$message = '';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $data = [
        'pasien_id'          => (int)($_POST['pasien_id'] ?? 0),
        'petugas_id'         => (int)($_POST['petugas_id'] ?? 0),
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

$pasienList  = apiGet('/pasien')['body']['data']['data']  ?? [];
$petugasList = apiGet('/petugas')['body']['data']          ?? [];

if (empty($pasienList)) {
    $pasienList = [
        ['id' => 1, 'nama_pasien' => 'Tn. Ahmad Subarjo', 'tanggal_lahir' => '1958-01-01'],
        ['id' => 2, 'nama_pasien' => 'Ny. Siti Rahmawati', 'tanggal_lahir' => '1952-01-01'],
        ['id' => 3, 'nama_pasien' => 'An. Kevin Pratama',  'tanggal_lahir' => '2012-01-01'],
    ];
}
if (empty($petugasList)) {
    $petugasList = [
        ['id' => 1, 'name' => 'dr. Bambang Irawan'],
        ['id' => 2, 'name' => 'Ns. Maya Sari'],
        ['id' => 3, 'name' => 'dr. Fitri Handayani'],
    ];
}

$pageTitle = 'Input Monitoring';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_admin.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-surface-container-lowest shadow-sm sticky top-0 z-30">
      <div>
        <h2 class="font-headline-md text-headline-md text-primary">Input Hasil Monitoring Kesehatan</h2>
        <p class="text-on-surface-variant font-body-md">Lengkapi data rekam medis kunjungan pasien harian secara akurat.</p>
      </div>
      <div class="flex items-center gap-4">
        <div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center border border-outline-variant">
          <span class="material-symbols-outlined text-primary">person</span>
        </div>
      </div>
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

      <form method="POST" action="" class="grid grid-cols-12 gap-gutter" id="monitoring-form">
        <?php echo csrfField(); ?>
        <!-- Column 1: Patient & Staff Info -->
        <div class="col-span-12 lg:col-span-4 space-y-gutter">
          <div class="bg-white rounded-xl p-6 shadow-[0_4px_12px_rgba(15,39,68,0.05)] border border-outline-variant">
            <h3 class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-4 flex items-center gap-2">
              <span class="material-symbols-outlined">assignment_ind</span>
              Informasi Dasar
            </h3>
            <div class="space-y-5">
              <div>
                <label class="block font-label-md text-label-md mb-2 text-on-surface">Pilih Pasien</label>
                <select name="pasien_id" class="w-full rounded-lg border-outline bg-surface px-4 py-3 font-body-md focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" required>
                  <option value="" disabled selected>Cari nama pasien...</option>
                  <?php foreach ($pasienList as $p): ?>
                    <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nama_pasien']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div>
                <label class="block font-label-md text-label-md mb-2 text-on-surface">Petugas Pemeriksa</label>
                <select name="petugas_id" class="w-full rounded-lg border-outline bg-surface px-4 py-3 font-body-md focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" required>
                  <?php foreach ($petugasList as $pt): ?>
                    <option value="<?php echo $pt['id']; ?>"><?php echo htmlspecialchars($pt['name']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div>
                <label class="block font-label-md text-label-md mb-2 text-on-surface">Tanggal Monitoring</label>
                <input type="date" name="tanggal_monitoring" class="w-full rounded-lg border-outline bg-surface px-4 py-3 font-body-md focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" value="<?php echo date('Y-m-d'); ?>" required>
              </div>
            </div>
          </div>
        </div>

        <!-- Column 2: Health Metrics -->
        <div class="col-span-12 lg:col-span-8 space-y-gutter">
          <div class="bg-white rounded-xl p-6 shadow-[0_4px_12px_rgba(15,39,68,0.05)] border border-outline-variant">
            <h3 class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-6 flex items-center gap-2">
              <span class="material-symbols-outlined">vitals</span>
              Metrik Kesehatan Utama
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="space-y-2">
                <div class="flex justify-between items-center">
                  <label class="font-label-md text-label-md text-on-surface">Tekanan Darah (mmHg)</label>
                  <span class="text-xs text-on-surface-variant">Normal: 120/80</span>
                </div>
                <div class="relative flex items-center">
                  <input type="text" name="tekanan_darah" class="w-full rounded-lg border-outline bg-surface-container-low px-4 py-4 font-headline-md text-headline-md focus:bg-white focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" placeholder="120/80" value="120/80" required>
                  <div class="absolute right-4 text-on-surface-variant">
                    <span class="material-symbols-outlined">speed</span>
                  </div>
                </div>
              </div>
              <div class="space-y-2">
                <div class="flex justify-between items-center">
                  <label class="font-label-md text-label-md text-on-surface">Suhu Tubuh (°C)</label>
                  <span class="text-xs text-on-surface-variant">Normal: 36.5 - 37.5</span>
                </div>
                <div class="relative flex items-center">
                  <input type="number" name="suhu_tubuh" class="w-full rounded-lg border-outline bg-surface-container-low px-4 py-4 font-headline-md text-headline-md focus:bg-white focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" placeholder="36.5" min="35" max="42" step="0.1" value="36.5" required>
                  <div class="absolute right-4 text-on-surface-variant">
                    <span class="material-symbols-outlined">thermostat</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Observations -->
          <div class="bg-white rounded-xl p-6 shadow-[0_4px_12px_rgba(15,39,68,0.05)] border border-outline-variant">
            <h3 class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-4 flex items-center gap-2">
              <span class="material-symbols-outlined">description</span>
              Observasi &amp; Catatan
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="space-y-4">
                <div>
                  <label class="block font-label-md text-label-md mb-2 text-on-surface">Keluhan Utama</label>
                  <textarea name="keluhan" class="w-full rounded-lg border-outline bg-surface px-4 py-3 font-body-md focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" placeholder="Deskripsikan keluhan pasien jika ada..." rows="3"></textarea>
                </div>
                <div>
                  <label class="block font-label-md text-label-md mb-2 text-on-surface">Catatan Petugas</label>
                  <textarea name="catatan_petugas" class="w-full rounded-lg border-outline bg-surface px-4 py-3 font-body-md focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" placeholder="Catatan teknis selama pemeriksaan..." rows="3"></textarea>
                </div>
              </div>
              <div>
                <label class="block font-label-md text-label-md mb-2 text-on-surface">Rekomendasi Tindakan</label>
                <textarea name="rekomendasi" class="w-full rounded-lg border-outline bg-surface px-4 py-3 font-body-md border-2 border-dashed border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary transition-all outline-none" placeholder="Tuliskan rekomendasi obat atau gaya hidup..." rows="8"></textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- Status Section -->
        <div class="col-span-12">
          <div class="bg-white rounded-xl p-8 shadow-[0_8px_24px_rgba(15,39,68,0.08)] border border-outline-variant flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="max-w-md">
              <h3 class="font-headline-md text-headline-md text-primary mb-2">Kesimpulan Status Kesehatan</h3>
              <p class="text-on-surface-variant">Tentukan status akhir kunjungan ini untuk proses follow-up sistem selanjutnya.</p>
            </div>
            <div class="flex flex-wrap gap-4 justify-center">
              <?php
              $statusOptions = [
                ['value' => 'stabil',        'icon' => 'check_circle',   'cls' => 'text-secondary',     'title' => 'Stabil',        'sub' => 'Pasien kondisi baik'],
                ['value' => 'perlu_kontrol', 'icon' => 'warning',        'cls' => 'text-on-tertiary-container', 'title' => 'Perlu Kontrol', 'sub' => 'Pemeriksaan ulang rutin'],
                ['value' => 'perlu_rujukan', 'icon' => 'emergency_home', 'cls' => 'text-error',         'title' => 'Perlu Rujukan', 'sub' => 'Segera kirim ke RS'],
              ];
              ?>
              <label class="cursor-pointer group">
                <input type="radio" name="status" value="stabil" class="hidden peer" checked>
                <div class="px-6 py-4 rounded-xl border-2 border-outline-variant flex items-center gap-3 peer-checked:border-secondary peer-checked:bg-secondary-container transition-all group-hover:border-secondary/50">
                  <span class="material-symbols-outlined text-secondary">check_circle</span>
                  <div>
                    <p class="font-bold text-on-surface">Stabil</p>
                    <p class="text-xs text-on-surface-variant">Pasien kondisi baik</p>
                  </div>
                </div>
              </label>
              <label class="cursor-pointer group">
                <input type="radio" name="status" value="perlu_kontrol" class="hidden peer">
                <div class="px-6 py-4 rounded-xl border-2 border-outline-variant flex items-center gap-3 peer-checked:border-tertiary-container peer-checked:bg-tertiary-fixed transition-all group-hover:border-tertiary/50">
                  <span class="material-symbols-outlined text-on-tertiary-container">warning</span>
                  <div>
                    <p class="font-bold text-on-surface">Perlu Kontrol</p>
                    <p class="text-xs text-on-surface-variant">Pemeriksaan ulang rutin</p>
                  </div>
                </div>
              </label>
              <label class="cursor-pointer group">
                <input type="radio" name="status" value="perlu_rujukan" class="hidden peer">
                <div class="px-6 py-4 rounded-xl border-2 border-outline-variant flex items-center gap-3 peer-checked:border-error-container peer-checked:bg-error-container transition-all group-hover:border-error/50">
                  <span class="material-symbols-outlined text-error">emergency_home</span>
                  <div>
                    <p class="font-bold text-on-surface">Perlu Rujukan</p>
                    <p class="text-xs text-on-surface-variant">Segera kirim ke RS</p>
                  </div>
                </div>
              </label>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="col-span-12 flex justify-end gap-4 mt-4">
          <a href="<?php echo BASE_URL; ?>/pages/admin/dashboard.php"
             class="px-8 py-3 rounded-lg border border-outline text-on-surface-variant font-label-md text-label-md no-underline hover:bg-surface-container-high transition-all">Batalkan Input</a>
          <button type="submit" class="px-10 py-3 rounded-lg bg-primary text-white font-label-md text-label-md hover:bg-opacity-90 shadow-lg shadow-primary/20 transition-all flex items-center gap-2">
            <span class="material-symbols-outlined">save</span> Simpan Hasil Monitoring
          </button>
        </div>
      </form>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>

<script>
document.getElementById('monitoring-form')?.addEventListener('submit', function() {
    const btn = this.querySelector('button[type="submit"]');
    btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> Menyimpan...';
    btn.disabled = true;
});
</script>
