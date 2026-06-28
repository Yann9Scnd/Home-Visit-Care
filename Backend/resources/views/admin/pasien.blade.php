@extends('layouts.admin')

@section('title', 'Daftar Pasien')
@section('header-title', 'Daftar Pasien Binaan')

@section('header-actions')
@parent
<div class="flex items-center gap-2 sm:gap-4">
  <form method="GET" action="{{ route('admin.pasien') }}" class="relative flex-1 sm:flex-none">
    <input type="text" name="search" value="{{ request('search') }}"
           class="w-full sm:w-64 pl-10 pr-4 py-2 border border-outline rounded-lg text-label-md focus:ring-2 focus:ring-secondary focus:border-secondary transition-all outline-none"
           placeholder="Cari pasien...">
    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
    @if (request('search'))
      <a href="{{ route('admin.pasien') }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-error transition-colors no-underline">
        <span class="material-symbols-outlined">close</span>
      </a>
    @endif
  </form>
  <button onclick="toggleModal('patientModal')"
          class="shrink-0 flex items-center gap-2 bg-primary text-white px-4 sm:px-5 py-2.5 rounded-lg font-label-md hover:opacity-90 transition-all shadow-sm">
    <span class="material-symbols-outlined">add</span>
    <span class="hidden sm:inline">Tambah Pasien</span>
  </button>
</div>
@endsection

@section('content')
<div class="bg-white rounded-xl shadow-[0_4px_12px_rgba(15,39,68,0.05)] border border-outline-variant overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-surface-container-low border-b border-outline-variant">
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase tracking-wider">Kode Pasien</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase tracking-wider">Nama Pasien</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase tracking-wider">Kategori</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase tracking-wider">Nomor Keluarga</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase tracking-wider">Status Terakhir</th>
          <th class="px-6 py-4 font-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-outline-variant">
        @forelse ($pasienList as $pasien)
          @php $initials = strtoupper(substr($pasien->nama_pasien, 0, 2)); @endphp
          <tr class="hover:bg-primary/5 transition-colors group">
            <td class="px-6 py-4 font-label-md text-primary">{{ $pasien->kode_pasien }}</td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container font-bold text-xs">{{ $initials }}</div>
                <div>
                  <p class="font-label-md text-on-surface">{{ $pasien->nama_pasien }}</p>
                  <p class="text-xs text-on-surface-variant">{{ $pasien->nik_dummy }}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4"><span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant text-xs font-label-sm">{{ ucfirst($pasien->kategori_pasien) }}</span></td>
            <td class="px-6 py-4 font-body-md text-on-surface-variant">{{ $pasien->nomor_hp_keluarga }}</td>
            <td class="px-6 py-4"><span class="flex items-center gap-1.5 text-secondary font-label-sm"><span class="w-2 h-2 rounded-full bg-secondary"></span> Stabil</span></td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <a href="{{ route('admin.pasien-detail', $pasien->id) }}"
                   class="p-2 text-on-surface-variant hover:text-primary hover:bg-primary-fixed/30 rounded-lg transition-all">
                  <span class="material-symbols-outlined">edit</span>
                </a>
                <form method="POST" class="inline" onsubmit="return confirm('Hapus pasien ini?')">
                  @csrf
                  <input type="hidden" name="_action" value="delete">
                  <input type="hidden" name="id" value="{{ $pasien->id }}">
                  <button type="submit" class="p-2 text-on-surface-variant hover:text-error hover:bg-error-container/30 rounded-lg transition-all">
                    <span class="material-symbols-outlined">delete</span>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="px-6 py-12 text-center text-on-surface-variant">Belum ada data pasien.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="px-6 py-4 bg-surface-container-low flex items-center justify-between border-t border-outline-variant">
    <p class="text-label-sm text-on-surface-variant">Menampilkan {{ $pasienList->count() }} dari {{ $pasienList->total() }} Pasien</p>
    <div class="flex gap-2">
      {{ $pasienList->links() }}
    </div>
  </div>
</div>

<!-- Modal Tambah Pasien -->
<div class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" id="patientModal">
  <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="toggleModal('patientModal')"></div>
  <div class="relative bg-white w-full max-w-2xl rounded-xl shadow-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container flex justify-between items-center">
      <h3 class="font-headline-md text-headline-md text-primary font-bold">Data Profil Pasien</h3>
      <button class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-all" onclick="toggleModal('patientModal')">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.pasien') }}" class="p-6 overflow-y-auto max-h-[768px]">
      @csrf
      <input type="hidden" name="_action" value="store">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-4">
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Kode Pasien</label>
              <input type="text" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md text-on-surface-variant cursor-not-allowed px-4 py-2" value="Otomatis" disabled>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Nama Lengkap <span class="text-error">*</span></label>
            <input type="text" name="nama_pasien" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Masukkan nama pasien" required>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">NIK <span class="text-error">*</span></label>
            <input type="text" name="nik_dummy" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="16 digit NIK" maxlength="16" required>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tgl Lahir</label>
              <input type="date" name="tanggal_lahir" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
            </div>
            <div>
              <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
              </select>
            </div>
          </div>
        </div>
        <div class="space-y-4">
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Kategori Pasien <span class="text-error">*</span></label>
            <select name="kategori_pasien" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" required>
              <option value="lansia">Lansia</option>
              <option value="hipertensi">Hipertensi</option>
              <option value="diabetes">Diabetes</option>
              <option value="post_stroke">Pasca Stroke</option>
              <option value="hamil">Ibu Hamil</option>
              <option value="anak">Anak</option>
              <option value="bayi">Bayi</option>
              <option value="pasca_rawat">Pasca Rawat</option>
              <option value="lainnya">Lainnya</option>
            </select>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">HP Keluarga / Darurat <span class="text-error">*</span></label>
            <input type="tel" name="nomor_hp_keluarga" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="08xxxxxxxxx" required>
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Alamat Lengkap</label>
            <div class="space-y-2">
                <select id="provinsi" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2">
                    <option value="" disabled selected>Pilih Provinsi</option>
                </select>
                <select id="kota" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" disabled>
                    <option value="" disabled selected>Pilih Kota/Kab</option>
                </select>
                <select id="kecamatan" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" disabled>
                    <option value="" disabled selected>Pilih Kecamatan</option>
                </select>
                <input type="text" id="jalan" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Nama Jalan, RT/RW, No. Rumah">
            </div>
            <input type="hidden" name="alamat" id="alamat_lengkap">
          </div>
          <div>
            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Koordinat Lokasi</label>
            <div class="grid grid-cols-2 gap-2">
              <div>
                <input type="text" name="latitude" id="latitude" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Latitude" readonly>
              </div>
              <div>
                <input type="text" name="longitude" id="longitude" class="w-full bg-surface-container border-outline-variant rounded-lg text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary outline-none px-4 py-2" placeholder="Longitude" readonly>
              </div>
            </div>
            <button type="button" id="cariKoordinatBtn" class="mt-2 px-4 py-1.5 bg-secondary text-white rounded-lg font-label-sm text-label-sm hover:bg-secondary/90 transition-all inline-flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[18px]">my_location</span> Cari Koordinat
            </button>
            <p id="koordinatStatus" class="text-label-sm text-on-surface-variant mt-1 hidden"></p>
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

document.addEventListener('DOMContentLoaded', function () {
    const cariBtn = document.getElementById('cariKoordinatBtn');
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const statusEl = document.getElementById('koordinatStatus');
    const alamatHidden = document.getElementById('alamat_lengkap');

    if (!cariBtn) return;

    // Fungsi bantu: ubah HURUF BESAR jadi Title Case
    function toTitleCase(str) {
        return str.toLowerCase().replace(/(?:^|\s|\.)\S/g, function(c) { return c.toUpperCase(); });
    }

    // Fungsi pencarian Nominatim
    function searchNominatim(query) {
        const q = encodeURIComponent(query);
        return fetch('https://nominatim.openstreetmap.org/search?q=' + q + '&format=json&limit=1&countrycodes=id')
            .then(function(res) { return res.json(); });
    }

    cariBtn.addEventListener('click', function () {
        // Ambil komponen alamat individual
        const provSelect = document.getElementById('provinsi');
        const kotaSelect = document.getElementById('kota');
        const kecSelect = document.getElementById('kecamatan');
        const jalanInput = document.getElementById('jalan');

        const provName = provSelect?.options[provSelect.selectedIndex]?.dataset?.name || '';
        const kotaName = kotaSelect?.options[kotaSelect.selectedIndex]?.dataset?.name || '';
        const kecName = kecSelect?.options[kecSelect.selectedIndex]?.dataset?.name || '';
        const jalan = jalanInput?.value?.trim() || '';

        if (!kotaName && !provName) {
            statusEl.textContent = 'Pilih minimal Provinsi dan Kota terlebih dahulu.';
            statusEl.className = 'text-label-sm text-error mt-1';
            statusEl.classList.remove('hidden');
            return;
        }

        statusEl.textContent = 'Mencari koordinat...';
        statusEl.className = 'text-label-sm text-secondary mt-1';
        statusEl.classList.remove('hidden');
        cariBtn.disabled = true;

        // Buat beberapa varian pencarian (dari detail ke umum)
        var queries = [];
        if (jalan && kecName && kotaName) {
            queries.push(toTitleCase(jalan) + ', ' + toTitleCase(kecName) + ', ' + toTitleCase(kotaName) + ', Indonesia');
        }
        if (kecName && kotaName) {
            queries.push(toTitleCase(kecName) + ', ' + toTitleCase(kotaName) + ', Indonesia');
        }
        if (kotaName) {
            queries.push(toTitleCase(kotaName) + ', ' + toTitleCase(provName) + ', Indonesia');
        }
        if (provName) {
            queries.push(toTitleCase(provName) + ', Indonesia');
        }

        // Coba satu per satu sampai ketemu
        function trySearch(index) {
            if (index >= queries.length) {
                // Semua gagal, coba GPS browser sebagai fallback terakhir
                if (navigator.geolocation) {
                    statusEl.textContent = 'Nominatim gagal. Menggunakan GPS perangkat...';
                    navigator.geolocation.getCurrentPosition(
                        function(pos) {
                            latInput.value = pos.coords.latitude.toFixed(7);
                            lngInput.value = pos.coords.longitude.toFixed(7);
                            latInput.readOnly = false;
                            lngInput.readOnly = false;
                            statusEl.textContent = 'Koordinat dari GPS perangkat (sesuaikan jika perlu).';
                            statusEl.className = 'text-label-sm text-warning mt-1';
                            cariBtn.disabled = false;
                        },
                        function() {
                            statusEl.textContent = 'Koordinat tidak ditemukan. Isi manual atau perbaiki alamat.';
                            statusEl.className = 'text-label-sm text-error mt-1';
                            cariBtn.disabled = false;
                        }
                    );
                } else {
                    statusEl.textContent = 'Koordinat tidak ditemukan. Isi latitude/longitude secara manual.';
                    statusEl.className = 'text-label-sm text-error mt-1';
                    cariBtn.disabled = false;
                }
                return;
            }

            searchNominatim(queries[index]).then(function(data) {
                if (data.length > 0) {
                    var loc = data[0];
                    latInput.value = parseFloat(loc.lat).toFixed(7);
                    lngInput.value = parseFloat(loc.lon).toFixed(7);
                    latInput.readOnly = false;
                    lngInput.readOnly = false;
                    statusEl.textContent = 'Koordinat ditemukan!';
                    statusEl.className = 'text-label-sm text-success mt-1';
                    cariBtn.disabled = false;
                } else {
                    trySearch(index + 1);
                }
            }).catch(function() {
                trySearch(index + 1);
            });
        }

        trySearch(0);
    });
});
</script>
@endsection
