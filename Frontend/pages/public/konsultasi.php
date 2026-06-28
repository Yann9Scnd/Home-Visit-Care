<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

$message = '';
$errors  = [];
$success = false;
$kodePasien = '';
$registeredNama = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $data = [
        'nama_pasien'       => trim($_POST['nama_pasien'] ?? ''),
        'nik_dummy'         => trim($_POST['nik_dummy'] ?? ''),
        'nomor_hp_keluarga' => trim($_POST['nomor_hp_keluarga'] ?? ''),
        'alamat'            => trim($_POST['alamat'] ?? ''),
        'tanggal_lahir'     => $_POST['tanggal_lahir'] ?? '',
        'kategori_pasien'   => $_POST['kategori_pasien'] ?? '',
        'pesan'             => trim($_POST['pesan'] ?? ''),
    ];

    $result = apiPost('/konsultasi', $data, false);
    if ($result['status'] === 201) {
        $success = true;
        $kodePasien = $result['body']['data']['kode_pasien'] ?? '';
        $registeredNama = $data['nama_pasien'];
        $message = $result['body']['message'] ?? 'Konsultasi berhasil dikirim.';
    } else {
        $bodyErrors = $result['body']['errors'] ?? [];
        if (!empty($bodyErrors)) {
            foreach ($bodyErrors as $field => $errs) {
                foreach ($errs as $e) $errors[] = $e;
            }
        } else {
            $errors[] = $result['body']['message'] ?? 'Gagal mengirim konsultasi. Coba lagi.';
        }
    }
}

$pageTitle = 'Konsultasi - SIMONIK';
require_once __DIR__ . '/../../components/layouts/head.php';
?>
<div class="min-h-screen flex items-center justify-center bg-surface py-12 px-4">
  <div class="w-full max-w-lg bg-white rounded-2xl border border-outline-variant p-8">

    <?php if ($success): ?>
      <div class="text-center py-8">
        <span class="material-symbols-outlined text-6xl text-secondary">check_circle</span>
        <h3 class="font-headline-md text-headline-md text-primary mt-4">Konsultasi Terkirim</h3>
        <p class="text-on-surface-variant mt-2"><?php echo htmlspecialchars($message); ?></p>
        <div class="mt-6 p-4 bg-primary-fixed rounded-lg">
          <p class="font-label-sm text-on-surface-variant">Kode Pasien:</p>
          <p class="font-headline-md text-headline-md text-primary font-bold tracking-wider"><?php echo htmlspecialchars($kodePasien); ?></p>
        </div>
        <p class="text-label-sm text-on-surface-variant mt-4">Gunakan kode ini untuk memantau hasil kunjungan rumah.</p>
        <a href="<?php echo BASE_URL; ?>/index.php" class="inline-block mt-6 bg-primary text-white px-8 py-3 rounded-lg font-label-md no-underline hover:opacity-90 transition-all">Kembali ke Beranda</a>
      </div>
    <?php else: ?>

      <div class="text-center mb-6">
        <span class="material-symbols-outlined text-4xl text-secondary">forum</span>
        <h2 class="font-headline-md text-headline-md text-primary font-bold mt-2">Konsultasi Kesehatan</h2>
        <p class="text-label-sm text-on-surface-variant mt-1">Isi data diri dan pertanyaan Anda, tim medis kami akan menghubungi Anda.</p>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="p-4 rounded-lg bg-error-container text-on-error-container font-label-md mb-4">
          <?php foreach ($errors as $e): ?><div><?php echo htmlspecialchars($e); ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="space-y-4">
        <?php echo csrfField(); ?>

        <div>
          <label class="block font-label-sm text-on-surface-variant mb-1">Nama Lengkap Pasien *</label>
          <input type="text" name="nama_pasien" required
                 class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 outline-none">
        </div>

        <div>
          <label class="block font-label-sm text-on-surface-variant mb-1">NIK (16 digit) *</label>
          <input type="text" name="nik_dummy" required minlength="16" maxlength="16"
                 class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 outline-none">
        </div>

        <div>
          <label class="block font-label-sm text-on-surface-variant mb-1">Tanggal Lahir</label>
          <input type="date" name="tanggal_lahir"
                 class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 outline-none">
        </div>

        <div>
          <label class="block font-label-sm text-on-surface-variant mb-1">Kategori Pasien *</label>
          <select name="kategori_pasien" required
                  class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary outline-none">
            <option value="">Pilih kategori</option>
            <option value="lansia">Lansia</option>
            <option value="hipertensi">Hipertensi</option>
            <option value="diabetes">Diabetes</option>
            <option value="post_stroke">Pasca Stroke</option>
            <option value="hamil">Ibu Hamil</option>
            <option value="anak">Anak</option>
            <option value="bayi">Bayi</option>
            <option value="lainnya">Lainnya</option>
          </select>
        </div>

        <div>
          <label class="block font-label-sm text-on-surface-variant mb-1">Nomor HP Keluarga *</label>
          <input type="tel" name="nomor_hp_keluarga" required
                 class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 outline-none">
        </div>

        <div>
          <label class="block font-label-sm text-on-surface-variant mb-1">Alamat Lengkap</label>
          <div class="space-y-2">
            <select id="provinsi" class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 outline-none">
              <option value="" disabled selected>Pilih Provinsi</option>
            </select>
            <select id="kota" class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 outline-none" disabled>
              <option value="" disabled selected>Pilih Kota/Kab</option>
            </select>
            <select id="kecamatan" class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 outline-none" disabled>
              <option value="" disabled selected>Pilih Kecamatan</option>
            </select>
            <input type="text" id="jalan" class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 outline-none" placeholder="Nama Jalan, RT/RW, No. Rumah">
          </div>
          <input type="hidden" name="alamat" id="alamat_lengkap">
        </div>

        <hr class="border-outline-variant">

        <div>
          <label class="block font-label-sm text-on-surface-variant mb-1">Pesan Konsultasi *</label>
          <textarea name="pesan" required rows="4"
                    class="w-full border-outline-variant rounded-lg px-4 py-2 focus:border-secondary focus:ring-1 outline-none"
                    placeholder="Jelaskan keluhan atau pertanyaan Anda secara singkat..."></textarea>
        </div>

        <button type="submit" class="w-full bg-primary text-white py-3 rounded-lg font-label-md hover:opacity-90 transition-all cursor-pointer">
          Kirim Konsultasi
        </button>
      </form>

      <p class="text-center text-label-sm text-on-surface-variant mt-4">
        <a href="<?php echo BASE_URL; ?>/index.php" class="text-secondary no-underline hover:underline">Kembali ke Beranda</a>
      </p>
    <?php endif; ?>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const provSelect = document.getElementById('provinsi');
    if (!provSelect) return;

    const kotaSelect = document.getElementById('kota');
    const kecSelect = document.getElementById('kecamatan');
    const jalanInput = document.getElementById('jalan');
    const alamatHidden = document.getElementById('alamat_lengkap');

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
<?php require_once __DIR__ . '/../../components/partials/footer.php'; ?>
