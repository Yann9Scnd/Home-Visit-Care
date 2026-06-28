# SIMONIK — Sistem Monitoring Kunjungan Medis Home Care

## Deskripsi Singkat

**SIMONIK** (Sistem Monitoring Kunjungan Kesehatan) adalah aplikasi web berbasis dua modul yang dirancang untuk membantu tenaga medis dan administrator dalam mengelola kunjungan *home care* secara efisien dan terstruktur. Sistem ini memungkinkan pencatatan data pasien, penjadwalan kunjungan, monitoring kesehatan real-time (tekanan darah, suhu, keluhan), tindak lanjut medis (kontrol ulang / rujukan), serta konsultasi online oleh masyarakat umum.

Aplikasi ini dikembangkan sebagai proyek **Ujian Akhir Semester (UAS) Pemrograman Web** Program Studi S1 Informatika, **ITSK dr. Soepraoen Malang** — Kelompok 10.

---

## Anggota Kelompok

| No | Nama | NIM | Peran |
|----|------|-----|-------|
| 1 | Muhammad Mardiansyah | 241030044 | Project Manager, Backend Developer & Frontend Developer (Laravel API, Auth, Monitoring, PHP Native, Integrasi API) |
| 2 | Dewi Nafiatul Khusnaini | 24102041 | UI/UX Designer, Frontend Developer & Pembuat Laporan (Dashboard View, Monitoring View, CSS Design System) |
| 3 | Muhamad Septiyan | 24102036 | Backend Developer (CRUD Pasien, Jadwal, Petugas, Seeder, Database) |
| 4 | Almyra Febriana Feriza | 24102054 | UI/UX Designer, Frontend Developer & Pembuat Laporan (Tampilan Panel Admin, Petugas, Dark Mode) |

---

## Fitur Aplikasi

### Panel Admin (Backend — Laravel Blade)
- ✅ **Login & Autentikasi** — Login terpisah untuk Admin dan Petugas
- ✅ **CRUD Pasien** — Tambah, edit, hapus, dan lihat detail data pasien lengkap dengan koordinat GPS
- ✅ **CRUD Petugas** — Manajemen akun petugas kesehatan
- ✅ **CRUD Dokter** — Data dokter untuk referral dan tindak lanjut
- ✅ **CRUD Monitoring** — Pencatatan hasil kunjungan (tekanan darah, suhu, keluhan, status)
- ✅ **CRUD Jadwal Kunjungan** — Penjadwalan kunjungan home care
- ✅ **Tindak Lanjut** — Manajemen kontrol ulang dan rujukan
- ✅ **Konsultasi Online** — Menerima dan merespons konsultasi dari masyarakat
- ✅ **Laporan** — Rekapitulasi data monitoring dengan filter status
- ✅ **Peta Pasien** — Visualisasi lokasi pasien pada peta interaktif (Leaflet.js)
- ✅ **Log Aktivitas** — Riwayat seluruh aksi di sistem (audit trail)
- ✅ **Dark Mode** — Antarmuka mendukung tema gelap

### Panel Petugas
- ✅ Dashboard statistik kunjungan pribadi
- ✅ Input dan edit data monitoring
- ✅ Riwayat kunjungan semua pasien
- ✅ Jadwal kunjungan personal
- ✅ Upload dokumen pasien
- ✅ Tindak lanjut medis
- ✅ Manajemen notifikasi

### Frontend Publik (PHP Native)
- ✅ Halaman landing page SIMONIK
- ✅ Cari status pasien berdasarkan kode/NIK
- ✅ Registrasi mandiri pasien
- ✅ Konsultasi online
- ✅ Tampilan responsif (mobile-friendly)
- ✅ Informasi layanan dan jadwal dokter

### REST API
- ✅ Autentikasi token (Laravel Sanctum)
- ✅ Endpoint CRUD untuk Pasien, Monitoring, Jadwal, Petugas, Dokumen
- ✅ Endpoint publik untuk statistik, cari pasien, konsultasi
- ✅ Validasi input di semua endpoint
- ✅ Rate limiting untuk mencegah penyalahgunaan

---

## Teknologi

### Backend
- **Laravel 11** (PHP Framework)
- **PHP 8.3**
- **Laravel Sanctum** (API Authentication)
- **MySQL** (Database)
- **Eloquent ORM** (Query Builder)
- **Laravel Blade** (Server-side Templating)

### Frontend
- **PHP Native** (Halaman publik & panel pencarian)
- **HTML5 / CSS3** (Struktur & gaya)
- **Vanilla CSS + Custom Design System** (Material Design 3 terinspirasi)
- **JavaScript (Vanilla)** (Interaktivitas & AJAX)
- **Leaflet.js** (Peta interaktif)
- **Chart.js** (Grafik dashboard)
- **Google Fonts — Inter** (Tipografi)
- **Material Symbols** (Ikon)

### Infrastruktur
- **Shared Hosting Rumahweb** (cPanel)
- **Domain:** `yanndev.my.id`
- **REST API** (JSON)

---

## Cara Instalasi

### Prasyarat
- PHP >= 8.2
- Composer
- MySQL / MariaDB
- Node.js (opsional, untuk asset build)

### Langkah-langkah

**1. Clone repository**
```bash
git clone https://github.com/Yann9Scnd/Home-Visit-Care.git
cd Home-Visit-Care
```

**2. Install dependensi Backend**
```bash
cd Backend
composer install
```

**3. Konfigurasi environment**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Atur database di file `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=carevisit_monitor
DB_USERNAME=root
DB_PASSWORD=
```

**5. Jalankan migrasi dan seeder**
```bash
php artisan migrate --seed
```

**6. Jalankan server lokal**
```bash
php artisan serve
```

Backend akan berjalan di `http://localhost:8000`

**7. Jalankan Frontend (PHP Native)**

Letakkan folder `Frontend` di dalam direktori web server Anda (XAMPP `htdocs`, Laragon `www`, dsb.) atau jalankan dengan PHP built-in server:
```bash
cd ../Frontend
php -S localhost:8080
```

Frontend akan berjalan di `http://localhost:8080`

---

## Akun Demo

### Admin
| Field | Value |
|-------|-------|
| Email | `admin@carevisit.test` |
| Password | `password` |

### Petugas
| Field | Value |
|-------|-------|
| Email (Petugas 1) | `petugas1@carevisit.test` |
| Email (Petugas 2) | `petugas2@carevisit.test` |
| Password | `password` |

---

## Link Deploy

| Modul | URL |
|-------|-----|
| 🌐 **Frontend Publik** | https://simonik.yanndev.my.id |
| 🔐 **Backend / Panel Admin** | https://adminsimonik.yanndev.my.id |

---

## Endpoint API

### Public (Tanpa Autentikasi)

| Method | Endpoint | Keterangan |
|--------|----------|------------|
| `POST` | `/api/login` | Login admin/petugas |
| `POST` | `/api/forgot-password` | Kirim email reset password |
| `POST` | `/api/reset-password` | Reset password |
| `GET` | `/api/public/stats` | Statistik publik aplikasi |
| `POST` | `/api/pasien/register` | Registrasi mandiri pasien baru |
| `GET` | `/api/pasien/search?q=...` | Cari pasien berdasarkan kode/NIK |
| `GET` | `/api/pasien/{kode}/monitoring` | Riwayat monitoring pasien publik |
| `POST` | `/api/konsultasi` | Kirim konsultasi online |

### Protected (Butuh Token Sanctum)

| Method | Endpoint | Keterangan | Akses |
|--------|----------|------------|-------|
| `POST` | `/api/logout` | Logout | Semua |
| `GET` | `/api/profile` | Lihat profil sendiri | Semua |
| `PUT` | `/api/profile` | Update profil | Semua |
| `POST` | `/api/change-password` | Ganti password | Semua |
| `GET` | `/api/dashboard` | Statistik dashboard admin | Semua |
| `GET` | `/api/dashboard/petugas` | Statistik dashboard petugas | Semua |
| `GET` | `/api/pasien` | Daftar semua pasien | Semua |
| `GET` | `/api/pasien/{id}` | Detail pasien | Semua |
| `POST` | `/api/pasien` | Tambah pasien | Admin |
| `PUT` | `/api/pasien/{id}` | Update pasien | Admin |
| `DELETE` | `/api/pasien/{id}` | Hapus pasien | Admin |
| `GET` | `/api/petugas` | Daftar petugas | Admin |
| `POST` | `/api/petugas` | Tambah petugas | Admin |
| `PUT` | `/api/petugas/{id}` | Update petugas | Admin |
| `DELETE` | `/api/petugas/{id}` | Hapus petugas | Admin |
| `GET` | `/api/jadwal` | Daftar jadwal kunjungan | Admin |
| `POST` | `/api/jadwal` | Tambah jadwal | Admin |
| `PUT` | `/api/jadwal/{id}` | Update jadwal | Admin |
| `DELETE` | `/api/jadwal/{id}` | Hapus jadwal | Admin |
| `GET` | `/api/monitoring` | Daftar monitoring | Semua |
| `POST` | `/api/monitoring` | Tambah data monitoring | Semua |
| `GET` | `/api/monitoring/{id}` | Detail monitoring | Semua |
| `PUT` | `/api/monitoring/{id}` | Update monitoring | Semua |
| `DELETE` | `/api/monitoring/{id}` | Hapus monitoring | Semua |
| `GET` | `/api/monitoring/status/{status}` | Filter monitoring by status | Semua |
| `GET` | `/api/laporan/monitoring` | Laporan monitoring | Admin |
| `GET` | `/api/laporan/status-pasien` | Laporan status pasien | Admin |
| `GET` | `/api/dokumen/pasien/{id}` | Daftar dokumen pasien | Semua |
| `POST` | `/api/dokumen/pasien/{id}` | Upload dokumen | Semua |
| `DELETE` | `/api/dokumen/{id}` | Hapus dokumen | Semua |
| `GET` | `/api/export/monitoring-pdf` | Export PDF monitoring | Admin |
| `GET` | `/api/export/pasien-pdf` | Export PDF pasien | Admin |
| `GET` | `/api/notifications` | Daftar notifikasi | Semua |
| `POST` | `/api/notifications/{id}/read` | Tandai notifikasi dibaca | Semua |
| `POST` | `/api/notifications/read-all` | Tandai semua dibaca | Semua |
| `GET` | `/api/activity-logs` | Log aktivitas sistem | Admin |
| `GET` | `/api/konsultasi` | Daftar konsultasi | Admin |
| `GET` | `/api/konsultasi/{id}` | Detail konsultasi | Admin |
| `PATCH` | `/api/konsultasi/{id}` | Update status konsultasi | Admin |

---

## AI Usage Log

Selama pengembangan proyek ini, tim menggunakan bantuan **AI (Antigravity AI)** untuk mempercepat proses pengembangan pada area berikut:

| Area | Penggunaan AI | Diverifikasi Oleh |
|------|---------------|-------------------|
| Pembuatan struktur route Laravel | Drafting awal `web.php` dan `api.php` | Dewi Nafiatul K. |
| Perbaikan validasi kategori pasien | Mendeteksi ketidakkonsistenan `in:` rule |Muhammad Mardiansyah |
| Perbaikan duplikasi kode pasien | Mengganti logika `count()+1` ke `max()` | Muhamad Septiyan |
| Perbaikan `.htaccess` server hosting | Konfigurasi rewrite rule cPanel | Dewi Nafiatul K. |
| Logika pencarian koordinat pasien | Penyempurnaan Nominatim + GPS fallback | Muhammad Mardiansyah |
| Debugging 500 error deployment | Analisis log dan `.env` production | Dewi Nafiatul K. |


> ⚠️ **Pernyataan Tim:** Semua output yang dihasilkan AI telah ditinjau, dipahami, diuji, dan diverifikasi secara manual oleh anggota tim yang bertanggung jawab sebelum diimplementasikan ke dalam kode sumber.

---

## Pembagian Tugas

### Muhammad Mardiansyah — 241030044 (Project Manager, Backend & Frontend Developer)
- **Project Manager:** Memimpin perencanaan, pembagian tugas, dan koordinasi tim
- Inisialisasi proyek Laravel dan konfigurasi awal
- Desain arsitektur database (ERD dan migrasi)
- Implementasi sistem autentikasi (login, logout, role middleware, Sanctum)
- Pengembangan modul Monitoring (CRUD + tindak lanjut)
- Pengembangan modul Konsultasi online
- Pengembangan seluruh Frontend PHP Native (halaman publik, cari pasien, registrasi)
- Integrasi Frontend PHP Native dengan REST API Backend
- Deployment aplikasi ke hosting cPanel (Rumahweb)
- Perbaikan bug server (.htaccess, env, migrasi, routing)
- Konfigurasi `config.php` dan manajemen base URL Frontend

### Dewi Nafiatul Khusnaini — 24102041 (UI/UX Designer, Frontend Developer & Pembuat Laporan)
- Desain sistem visual (design token, warna, tipografi Material Design 3)
- Implementasi CSS custom (`simonik.css`) termasuk dark mode
- Blade view admin: Dashboard, Pasien, Monitoring, Jadwal, Dokter
- Blade view petugas: Dashboard, Riwayat, Profil, Tindak Lanjut
- Komponen sidebar, navbar, dan layout responsif
- **Pembuat Laporan Proyek** (Dokumen Spesifikasi, Laporan UAS)

### Muhamad Septiyan — 24102036 (Backend Developer)
- CRUD Pasien (model, controller, validasi)
- CRUD Jadwal Kunjungan
- CRUD Petugas dan manajemen akun
- Database seeder (data awal admin, petugas, pasien dummy)
- Implementasi API endpoint dengan Laravel Sanctum
- Perbaikan logika kode pasien otomatis dan validasi duplikasi

### Almyra Febriana Feriza — 24102054 (UI/UX Designer, Frontend Developer & Pembuat Laporan)
- Desain antarmuka panel admin dan petugas
- Blade view: Laporan, Log Aktivitas, Konsultasi, Peta Pasien
- Implementasi peta pasien interaktif (Leaflet.js)
- Implementasi grafik statistik (Chart.js)
- Pengujian tampilan dark mode dan responsivitas mobile
- **Pembuat Laporan Proyek** (Dokumen Spesifikasi, Laporan UAS)
