<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('admin');

$message = '';
$errors  = [];
$filterStatus = $_GET['status'] ?? 'terjadwal';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_action'])) {
    validateCsrf();
    if ($_POST['_action'] === 'store') {
        $data = [
            'pasien_id'          => (int)($_POST['pasien_id'] ?? 0),
            'petugas_id'         => (int)($_POST['petugas_id'] ?? 0),
            'tanggal_kunjungan'  => $_POST['tanggal_kunjungan'] ?? '',
            'jam_mulai'          => $_POST['jam_mulai'] ?? '',
            'jam_selesai'        => $_POST['jam_selesai'] ?? '',
            'jenis_kunjungan'    => $_POST['jenis_kunjungan'] ?? '',
            'catatan'            => trim($_POST['catatan'] ?? ''),
        ];
        $result = apiPost('/jadwal', $data);
        if ($result['status'] === 201) {
            $message = 'Jadwal berhasil ditambahkan.';
        } else {
            $errors = $result['body']['errors'] ?? [$result['body']['message'] ?? 'Gagal.'];
        }
    } elseif ($_POST['_action'] === 'update_status') {
        $id     = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $result = apiPut('/jadwal/' . $id, ['status_jadwal' => $status]);
        $message = $result['status'] === 200 ? 'Status jadwal diupdate.' : 'Gagal update.';
    }
}

$res = apiGet('/jadwal', ['status' => $filterStatus]);
$jadwalList = $res['body']['data']['data'] ?? [];

$pasienList  = apiGet('/pasien')['body']['data']['data'] ?? [];
$petugasList = apiGet('/petugas')['body']['data'] ?? [];

if (empty($jadwalList)) {
    $jadwalList = [
        ['id'=>1,'pasien'=>['nama_pasien'=>'Tn. Ahmad Subarjo'],'petugas'=>['name'=>'Ns. Maya Sari'],'tanggal_kunjungan'=>date('Y-m-d'),'jam_mulai'=>'08:00','jam_selesai'=>'10:00','jenis_kunjungan'=>'Perawatan Luka','status_jadwal'=>'terjadwal'],
    ];
}
if (empty($pasienList)) {
    $pasienList = [['id'=>1,'nama_pasien'=>'Tn. Ahmad Subarjo'],['id'=>2,'nama_pasien'=>'Ny. Siti Rahmawati']];
}
if (empty($petugasList)) {
    $petugasList = [['id'=>1,'name'=>'dr. Bambang Irawan'],['id'=>2,'name'=>'Ns. Maya Sari']];
}

$pageTitle = 'Kelola Jadwal';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_admin.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">Jadwal Kunjungan</h2>
      <button onclick="toggleModal('jadwalModal')"
              class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-lg font-label-md hover:opacity-90 transition-all shadow-sm">
        <span class="material-symbols-outlined">add</span> Buat Jadwal
      </button>
    </header>

    <div class="p-margin-desktop flex-1 space-y-6">
      <?php if ($message): ?>
        <div class="p-4 rounded-lg bg-secondary-container text-on-secondary-container font-label-md flex items-center gap-2">
          <span class="material-symbols-outlined">check_circle</span>
          <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>
      <?php if (! empty($errors)): ?>
        <div class="p-4 rounded-lg bg-error-container text-on-error-container font-label-md">
          <?php foreach ($errors as $e): ?><div><?php echo htmlspecialchars(is_array($e) ? implode(', ', $e) : $e); ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- Filter tabs -->
      <div class="flex gap-3">
        <?php foreach (['terjadwal'=>'Terjadwal','selesai'=>'Selesai','ditunda'=>'Ditunda'] as $k => $v): ?>
          <a href="?status=<?php echo $k; ?>" class="px-5 py-2 rounded-lg font-label-md <?php echo $filterStatus === $k ? 'bg-primary text-white' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high'; ?> transition-all no-underline"><?php echo $v; ?></a>
        <?php endforeach; ?>
      </div>

      <div class="space-y-4">
        <?php foreach ($jadwalList as $j): ?>
        <div class="bg-white border border-outline-variant rounded-xl p-6 shadow-[0_4px_12px_rgba(15,39,68,0.05)] flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary">
              <span class="material-symbols-outlined">event</span>
            </div>
            <div>
              <p class="font-label-md text-primary font-semibold"><?php echo date('l, d M Y', strtotime($j['tanggal_kunjungan'])); ?></p>
              <p class="text-label-sm text-outline"><?php echo $j['jam_mulai']; ?> – <?php echo $j['jam_selesai']; ?> WIB</p>
            </div>
          </div>
          <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4 ml-0 md:ml-6">
            <div>
              <p class="text-label-sm text-outline">Pasien</p>
              <p class="font-label-md text-primary"><?php echo htmlspecialchars($j['pasien']['nama_pasien'] ?? '-'); ?></p>
            </div>
            <div>
              <p class="text-label-sm text-outline">Petugas</p>
              <p class="font-label-md text-primary"><?php echo htmlspecialchars($j['petugas']['name'] ?? '-'); ?></p>
            </div>
            <div>
              <p class="text-label-sm text-outline">Jenis</p>
              <p class="font-label-md text-primary"><?php echo htmlspecialchars($j['jenis_kunjungan'] ?? '-'); ?></p>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant text-label-sm"><?php echo ucfirst($j['status_jadwal'] ?? 'terjadwal'); ?></span>
            <?php if (($j['status_jadwal'] ?? 'terjadwal') === 'terjadwal'): ?>
            <form method="POST" class="inline">
              <?php echo csrfField(); ?>
              <input type="hidden" name="_action" value="update_status">
              <input type="hidden" name="id" value="<?php echo $j['id']; ?>">
              <input type="hidden" name="status" value="selesai">
              <button type="submit" class="px-3 py-1 rounded-lg bg-secondary text-white text-label-sm hover:opacity-90 transition-all">Selesai</button>
            </form>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>

<!-- Modal Buat Jadwal -->
<div class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" id="jadwalModal">
  <div class="absolute inset-0 bg-primary-container/40 backdrop-blur-sm" onclick="toggleModal('jadwalModal')"></div>
  <div class="relative bg-white w-full max-w-xl rounded-xl shadow-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container flex justify-between items-center">
      <h3 class="font-headline-md text-headline-md text-primary font-bold">Buat Jadwal Kunjungan</h3>
      <button class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-all" onclick="toggleModal('jadwalModal')">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <form method="POST" action="" class="p-6 space-y-5">
      <?php echo csrfField(); ?>
      <input type="hidden" name="_action" value="store">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Pasien <span class="text-error">*</span></label>
          <select name="pasien_id" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
            <option value="" disabled selected>Pilih pasien</option>
            <?php foreach ($pasienList as $p): ?>
              <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nama_pasien']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Petugas <span class="text-error">*</span></label>
          <select name="petugas_id" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
            <option value="" disabled selected>Pilih petugas</option>
            <?php foreach ($petugasList as $pt): ?>
              <option value="<?php echo $pt['id']; ?>"><?php echo htmlspecialchars($pt['name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tanggal <span class="text-error">*</span></label>
          <input type="date" name="tanggal_kunjungan" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Jenis Kunjungan <span class="text-error">*</span></label>
          <select name="jenis_kunjungan" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
            <option value="Perawatan Luka">Perawatan Luka</option>
            <option value="Monitoring Kesehatan">Monitoring Kesehatan</option>
            <option value="Fisioterapi">Fisioterapi</option>
            <option value="Konsultasi Gizi">Konsultasi Gizi</option>
            <option value="Terapi Obat">Terapi Obat</option>
          </select>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Jam Mulai <span class="text-error">*</span></label>
          <input type="time" name="jam_mulai" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" value="08:00" required>
        </div>
        <div>
          <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Jam Selesai <span class="text-error">*</span></label>
          <input type="time" name="jam_selesai" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" value="10:00" required>
        </div>
      </div>
      <div>
        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Catatan</label>
        <textarea name="catatan" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2 resize-none" rows="2" placeholder="Catatan opsional..."></textarea>
      </div>
      <div class="flex justify-end gap-3 pt-6 border-t border-outline-variant">
        <button type="button" class="px-6 py-2.5 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container transition-all" onclick="toggleModal('jadwalModal')">Batal</button>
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
