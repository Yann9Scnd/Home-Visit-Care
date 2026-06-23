<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('admin');

$message = '';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_action'])) {
    validateCsrf();
    if ($_POST['_action'] === 'store') {
        $data = [
            'nama_pasien'       => trim($_POST['nama_pasien'] ?? ''),
            'nik_dummy'         => trim($_POST['nik_dummy'] ?? ''),
            'tanggal_lahir'     => $_POST['tanggal_lahir'] ?? '',
            'jenis_kelamin'     => $_POST['jenis_kelamin'] ?? '',
            'alamat'            => trim($_POST['alamat'] ?? ''),
            'nomor_hp_keluarga' => trim($_POST['nomor_hp_keluarga'] ?? ''),
            'kategori_pasien'   => $_POST['kategori_pasien'] ?? '',
        ];
        $result = apiPost('/pasien', $data);
        if ($result['status'] === 201) {
            $message = 'Pasien berhasil ditambahkan.';
        } else {
            $errors = $result['body']['errors'] ?? [$result['body']['message'] ?? 'Terjadi kesalahan.'];
        }
    } elseif ($_POST['_action'] === 'delete') {
        $id     = (int)($_POST['id'] ?? 0);
        $result = apiDelete('/pasien/' . $id);
        $message = $result['status'] === 200 ? 'Pasien dihapus.' : 'Gagal menghapus.';
    }
}

$page       = (int)($_GET['page'] ?? 1);
$search     = trim($_GET['search'] ?? '');
$params     = ['page' => $page];
if ($search !== '') {
    $params['search'] = $search;
}
$resPasien  = apiGet('/pasien', $params);
$pasienList = $resPasien['body']['data']['data'] ?? [];
$pagination = $resPasien['body']['data'] ?? [];

$pageTitle = 'Daftar Pasien';
require_once __DIR__ . '/../../components/layouts/head.php';
?>

<div class="d-flex">
  <?php require_once __DIR__ . '/../../components/partials/sidebar_admin.php'; ?>

  <main class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="h-16 px-margin-desktop flex items-center justify-between bg-white border-b border-outline-variant sticky top-0 z-30">
      <h2 class="font-headline-md text-headline-md text-primary font-bold">Daftar Pasien Binaan</h2>
      <div class="flex items-center gap-4">
        <form method="GET" action="" class="relative">
          <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                 class="w-64 pl-10 pr-4 py-2 border border-outline rounded-lg text-label-md focus:ring-2 focus:ring-secondary focus:border-secondary transition-all outline-none"
                 placeholder="Cari nama, kode, atau NIK..."
                 onkeyup="if(event.key==='Enter') this.form.submit()">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
          <?php if ($search !== ''): ?>
          <a href="?page=1" class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-error transition-colors">
            <span class="material-symbols-outlined">close</span>
          </a>
          <?php endif; ?>
        </form>
        <button onclick="toggleModal('patientModal')"
                class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-lg font-label-md hover:opacity-90 transition-all shadow-sm">
          <span class="material-symbols-outlined">add</span>
          Tambah Pasien
        </button>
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

      <div class="bg-white rounded-xl shadow-[0_4px_12px_rgba(15,39,68,0.05)] border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-surface-container-low border-b border-outline-variant">
                <th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kode Pasien</th>
                <th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Pasien</th>
                <th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kategori</th>
                <th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nomor Keluarga</th>
                <th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Status Terakhir</th>
                <th class="px-6 py-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
              <?php if (empty($pasienList)): ?>
                <?php
                $dummy = [
                  ['kode' => 'PAS-001', 'initials' => 'AB', 'nama' => 'Agus Budiman',   'nik' => '3271041205820001', 'kategori' => 'lansia',      'hp' => '0812-3456-7890', 'status' => 'stabil'],
                  ['kode' => 'PAS-002', 'initials' => 'SK', 'nama' => 'Siti Khodijah',  'nik' => '3271041205750004', 'kategori' => 'hipertensi',   'hp' => '0813-9922-1144', 'status' => 'perlu_kontrol'],
                  ['kode' => 'PAS-003', 'initials' => 'RK', 'nama' => 'Rahmat Kurnia',  'nik' => '3271041205900008', 'kategori' => 'diabetes',     'hp' => '0856-4433-2211', 'status' => 'stabil'],
                ];
                foreach ($dummy as $row):
                  $s    = statusLabel($row['status']);
                  $dot  = ($row['status'] === 'stabil') ? 'bg-secondary' : 'bg-on-tertiary-container';
                ?>
                <tr class="hover:bg-primary/5 transition-colors group">
                  <td class="px-6 py-4 font-label-md text-primary"><?php echo $row['kode']; ?></td>
                  <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container font-bold text-xs"><?php echo $row['initials']; ?></div>
                      <div>
                        <p class="font-label-md text-on-surface"><?php echo $row['nama']; ?></p>
                        <p class="text-xs text-on-surface-variant"><?php echo $row['nik']; ?></p>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4"><span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant text-xs font-label-sm"><?php echo kategoriLabel($row['kategori']); ?></span></td>
                  <td class="px-6 py-4 font-body-md text-on-surface-variant"><?php echo $row['hp']; ?></td>
                  <td class="px-6 py-4">
                    <span class="flex items-center gap-1.5 <?php echo $s['class'] === 'bg-secondary text-white' ? 'text-secondary' : 'text-on-tertiary-container'; ?> font-label-sm">
                      <span class="w-2 h-2 rounded-full <?php echo $dot; ?>"></span>
                      <?php echo $s['label']; ?>
                    </span>
                  </td>
                  <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                      <a href="<?php echo BASE_URL . '/pages/admin/pasien_detail.php?id=' . $row['kode']; ?>"
                         class="p-2 text-on-surface-variant hover:text-primary hover:bg-primary-fixed/30 rounded-lg transition-all">
                        <span class="material-symbols-outlined">edit</span>
                      </a>
                      <form method="POST" class="inline" onsubmit="return confirm('Hapus pasien ini?')">
                        <?php echo csrfField(); ?>
                        <input type="hidden" name="_action" value="delete">
                        <input type="hidden" name="id" value="0">
                        <button type="submit" class="p-2 text-on-surface-variant hover:text-error hover:bg-error-container/30 rounded-lg transition-all">
                          <span class="material-symbols-outlined">delete</span>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <?php foreach ($pasienList as $pasien):
                  $initials = strtoupper(substr($pasien['nama_pasien'], 0, 2));
                ?>
                <tr class="hover:bg-primary/5 transition-colors group">
                  <td class="px-6 py-4 font-label-md text-primary"><?php echo htmlspecialchars($pasien['kode_pasien']); ?></td>
                  <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container font-bold text-xs"><?php echo $initials; ?></div>
                      <div>
                        <p class="font-label-md text-on-surface"><?php echo htmlspecialchars($pasien['nama_pasien']); ?></p>
                        <p class="text-xs text-on-surface-variant"><?php echo htmlspecialchars($pasien['nik_dummy']); ?></p>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4"><span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant text-xs font-label-sm"><?php echo kategoriLabel($pasien['kategori_pasien']); ?></span></td>
                  <td class="px-6 py-4 font-body-md text-on-surface-variant"><?php echo htmlspecialchars($pasien['nomor_hp_keluarga']); ?></td>
                  <td class="px-6 py-4"><span class="flex items-center gap-1.5 text-secondary font-label-sm"><span class="w-2 h-2 rounded-full bg-secondary"></span> Stabil</span></td>
                  <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                      <a href="<?php echo BASE_URL . '/pages/admin/pasien_detail.php?id=' . $pasien['id']; ?>"
                         class="p-2 text-on-surface-variant hover:text-primary hover:bg-primary-fixed/30 rounded-lg transition-all">
                        <span class="material-symbols-outlined">edit</span>
                      </a>
                      <form method="POST" class="inline" onsubmit="return confirm('Hapus pasien ini?')">
                        <?php echo csrfField(); ?>
                        <input type="hidden" name="_action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $pasien['id']; ?>">
                        <button type="submit" class="p-2 text-on-surface-variant hover:text-error hover:bg-error-container/30 rounded-lg transition-all">
                          <span class="material-symbols-outlined">delete</span>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        <div class="px-6 py-4 bg-surface-container-low flex items-center justify-between border-t border-outline-variant">
          <p class="text-label-sm text-on-surface-variant">Menampilkan <?php echo count($pasienList) ?: 3; ?> dari <?php echo $pagination['total'] ?? 128; ?> Pasien</p>
          <div class="flex gap-2">
            <?php $searchParam = $search ? '&search=' . urlencode($search) : ''; ?>
            <a href="?page=<?php echo max(1, $page - 1) . $searchParam; ?>" class="p-2 rounded hover:bg-surface-container-high transition-colors"><span class="material-symbols-outlined">chevron_left</span></a>
            <?php for ($i = 1; $i <= max(3, $pagination['last_page'] ?? 3); $i++): ?>
              <a href="?page=<?php echo $i . $searchParam; ?>" class="p-2 rounded <?php echo $i === $page ? 'bg-primary text-white' : 'hover:bg-surface-container-high'; ?> transition-colors text-label-sm px-4"><?php echo $i; ?></a>
            <?php endfor; ?>
            <a href="?page=<?php echo ($page + 1) . $searchParam; ?>" class="p-2 rounded hover:bg-surface-container-high transition-colors"><span class="material-symbols-outlined">chevron_right</span></a>
          </div>
        </div>
      </div>
    </div>

    <?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
  </main>
</div>

<!-- Modal Tambah Pasien -->
<div class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" id="patientModal">
  <div class="absolute inset-0 bg-primary-container/40 backdrop-blur-sm" onclick="toggleModal('patientModal')"></div>
  <div class="relative bg-white w-full max-w-2xl rounded-xl shadow-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container flex justify-between items-center">
      <h3 class="font-headline-md text-headline-md text-primary font-bold">Data Profil Pasien</h3>
      <button class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-all" onclick="toggleModal('patientModal')">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <form method="POST" action="" class="p-6 overflow-y-auto max-h-[768px]">
      <?php echo csrfField(); ?>
      <input type="hidden" name="_action" value="store">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-4">
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Kode Pasien</label>
            <input type="text" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md text-on-surface-variant cursor-not-allowed px-4 py-2" value="Auto Generate" disabled>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Nama Lengkap <span class="text-error">*</span></label>
            <input type="text" name="nama_pasien" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Masukkan nama pasien" required>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">NIK <span class="text-error">*</span></label>
            <input type="text" name="nik_dummy" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="16 digit NIK" maxlength="16" required>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tgl Lahir</label>
              <input type="date" name="tanggal_lahir" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
            </div>
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
              </select>
            </div>
          </div>
        </div>
        <div class="space-y-4">
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Kategori Pasien <span class="text-error">*</span></label>
            <select name="kategori_pasien" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
              <option value="lansia">Lansia</option>
              <option value="hipertensi">Hipertensi</option>
              <option value="diabetes">Diabetes</option>
              <option value="pasca_rawat">Pasca Rawat</option>
              <option value="lainnya">Lainnya</option>
            </select>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">HP Keluarga / Darurat <span class="text-error">*</span></label>
            <input type="tel" name="nomor_hp_keluarga" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="08xxxxxxxxx" required>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Alamat Lengkap</label>
            <div class="space-y-2">
                <select id="provinsi" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
                    <option value="" disabled selected>Pilih Provinsi</option>
                </select>
                <select id="kota" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" disabled required>
                    <option value="" disabled selected>Pilih Kota/Kab</option>
                </select>
                <select id="kecamatan" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" disabled required>
                    <option value="" disabled selected>Pilih Kecamatan</option>
                </select>
                <input type="text" id="jalan" class="w-full border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Nama Jalan, RT/RW, No. Rumah" required>
            </div>
            <input type="hidden" name="alamat" id="alamat_lengkap">
          </div>
        </div>
      </div>
      <div class="mt-8 flex justify-end gap-3 pt-6 border-t border-outline-variant">
        <button type="button" class="px-6 py-2.5 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container transition-all" onclick="toggleModal('patientModal')">Batal</button>
        <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg font-label-md hover:shadow-lg hover:bg-primary/90 transition-all flex items-center gap-2">
          <span class="material-symbols-outlined">save</span> Simpan Data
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

document.addEventListener('DOMContentLoaded', function() {
    const provSelect = document.getElementById('provinsi');
    if (!provSelect) return;
    
    const kotaSelect = document.getElementById('kota');
    const kecSelect = document.getElementById('kecamatan');
    const jalanInput = document.getElementById('jalan');
    const alamatHidden = document.getElementById('alamat_lengkap');

    // Fetch Provinsi
    fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
        .then(res => res.json())
        .then(data => {
            data.forEach(prov => {
                let option = document.createElement('option');
                option.value = prov.id;
                option.text = prov.name;
                option.dataset.name = prov.name;
                provSelect.add(option);
            });
        });

    provSelect.addEventListener('change', function() {
        kotaSelect.innerHTML = '<option value="" disabled selected>Pilih Kota/Kab</option>';
        kecSelect.innerHTML = '<option value="" disabled selected>Pilih Kecamatan</option>';
        kotaSelect.disabled = false;
        kecSelect.disabled = true;
        updateAlamat();

        fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${this.value}.json`)
            .then(res => res.json())
            .then(data => {
                data.forEach(kota => {
                    let option = document.createElement('option');
                    option.value = kota.id;
                    option.text = kota.name;
                    option.dataset.name = kota.name;
                    kotaSelect.add(option);
                });
            });
    });

    kotaSelect.addEventListener('change', function() {
        kecSelect.innerHTML = '<option value="" disabled selected>Pilih Kecamatan</option>';
        kecSelect.disabled = false;
        updateAlamat();

        fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${this.value}.json`)
            .then(res => res.json())
            .then(data => {
                data.forEach(kec => {
                    let option = document.createElement('option');
                    option.value = kec.id;
                    option.text = kec.name;
                    option.dataset.name = kec.name;
                    kecSelect.add(option);
                });
            });
    });

    kecSelect.addEventListener('change', updateAlamat);
    jalanInput.addEventListener('input', updateAlamat);

    function updateAlamat() {
        const provName = provSelect.options[provSelect.selectedIndex]?.dataset?.name || '';
        const kotaName = kotaSelect.options[kotaSelect.selectedIndex]?.dataset?.name || '';
        const kecName = kecSelect.options[kecSelect.selectedIndex]?.dataset?.name || '';
        const jalan = jalanInput.value.trim();

        let fullAlamat = jalan;
        if (kecName) fullAlamat += `, Kec. ${kecName}`;
        if (kotaName) fullAlamat += `, ${kotaName}`;
        if (provName) fullAlamat += `, Provinsi ${provName}`;

        alamatHidden.value = fullAlamat;
    }
});
</script>
