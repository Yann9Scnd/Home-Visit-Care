<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Monitoring;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        echo "Seluruh data pada aplikasi ini merupakan data dummy/simulasi untuk kebutuhan akademik.\n";

        User::create([
            'name' => 'Admin',
            'email' => 'admin@carevisit.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas Satu',
            'email' => 'petugas1@carevisit.test',
            'password' => bcrypt('password'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'Petugas Dua',
            'email' => 'petugas2@carevisit.test',
            'password' => bcrypt('password'),
            'role' => 'petugas',
        ]);

        Pasien::create([
            'kode_pasien' => 'PAS-2026-001',
            'nama_pasien' => 'Siti Rahmawati',
            'nik_dummy' => '3201015207890001',
            'tanggal_lahir' => '1955-07-15',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Merdeka No. 10, Jakarta',
            'nomor_hp_keluarga' => '081234567890',
            'kategori_pasien' => 'lansia',
        ]);

        Pasien::create([
            'kode_pasien' => 'PAS-2026-002',
            'nama_pasien' => 'Ahmad Hidayat',
            'nik_dummy' => '3201011205900002',
            'tanggal_lahir' => '1960-03-22',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Sudirman No. 25, Bandung',
            'nomor_hp_keluarga' => '081298765432',
            'kategori_pasien' => 'hipertensi',
        ]);

        Pasien::create([
            'kode_pasien' => 'PAS-2026-003',
            'nama_pasien' => 'Maya Dewi',
            'nik_dummy' => '3201016508930003',
            'tanggal_lahir' => '1970-11-30',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Diponegoro No. 5, Surabaya',
            'nomor_hp_keluarga' => '081355512345',
            'kategori_pasien' => 'diabetes',
        ]);

        // Sample monitoring data
        Monitoring::create([
            'pasien_id' => 1,
            'petugas_id' => 2,
            'tanggal_monitoring' => now()->subDays(2),
            'tekanan_darah' => '130/85',
            'suhu_tubuh' => 36.5,
            'keluhan' => 'Sering pusing saat bangun tidur',
            'catatan_petugas' => 'Pasien dalam kondisi stabil, dianjurkan minum obat rutin',
            'rekomendasi' => 'Stabil',
            'status' => 'stabil',
        ]);

        Monitoring::create([
            'pasien_id' => 2,
            'petugas_id' => 2,
            'tanggal_monitoring' => now()->subDays(1),
            'tekanan_darah' => '150/95',
            'suhu_tubuh' => 36.8,
            'keluhan' => 'Tekanan darah masih tinggi',
            'catatan_petugas' => 'Perlu evaluasi dosis obat',
            'rekomendasi' => 'Perlu Kontrol',
            'status' => 'perlu_kontrol',
        ]);

        Monitoring::create([
            'pasien_id' => 3,
            'petugas_id' => 3,
            'tanggal_monitoring' => now(),
            'tekanan_darah' => '110/70',
            'suhu_tubuh' => 37.0,
            'keluhan' => 'Luka di kaki mulai membengkak',
            'catatan_petugas' => 'Kondisi luka perlu penanganan lebih lanjut',
            'rekomendasi' => 'Perlu Rujukan',
            'status' => 'perlu_rujukan',
        ]);

        // Sample jadwal data
        Jadwal::create([
            'pasien_id' => 1,
            'petugas_id' => 2,
            'tanggal_kunjungan' => now()->addDays(3),
            'jam_mulai' => '09:00',
            'jam_selesai' => '10:00',
            'jenis_kunjungan' => 'Kunjungan Rutin',
            'status_jadwal' => 'terjadwal',
            'catatan' => 'Kunjungan rutin mingguan',
        ]);

        Jadwal::create([
            'pasien_id' => 2,
            'petugas_id' => 3,
            'tanggal_kunjungan' => now()->addDays(5),
            'jam_mulai' => '14:00',
            'jam_selesai' => '15:00',
            'jenis_kunjungan' => 'Kontrol Rutin',
            'status_jadwal' => 'terjadwal',
            'catatan' => 'Evaluasi tekanan darah',
        ]);
    }
}
