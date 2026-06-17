# PROJECT_GUIDE.md

# CareVisit Monitor

## Sistem Monitoring Pasien Binaan dan Kunjungan Home Care

---

# 1. PROJECT OVERVIEW

Nama Aplikasi:

CareVisit Monitor

Jenis Aplikasi:

Sistem Monitoring Pasien Binaan dan Kunjungan Home Care

Tujuan:

Membantu petugas kesehatan melakukan monitoring pasien binaan, mencatat hasil kunjungan home care, menyimpan riwayat monitoring kesehatan, dan memungkinkan pasien/keluarga melihat riwayat monitoring melalui frontend.

---

# 2. STUDI KASUS

Pasien lansia, pasien pasca rawat, atau pasien dengan penyakit kronis tertentu membutuhkan pemantauan berkala.

Aplikasi ini digunakan untuk:

* Mengelola data pasien binaan
* Mencatat monitoring kesehatan
* Menampilkan riwayat monitoring
* Menampilkan jadwal kunjungan
* Membantu keluarga pasien memantau kondisi pasien

PENTING:

Aplikasi ini hanya digunakan sebagai sistem administrasi monitoring.

Aplikasi TIDAK BOLEH:

* Memberikan diagnosis medis
* Memberikan saran pengobatan
* Memberikan rekomendasi medis spesifik

Rekomendasi hanya boleh berupa:

* Stabil
* Perlu Kontrol
* Perlu Rujukan

---

# 3. ARSITEKTUR WAJIB

Project HARUS menggunakan arsitektur berikut:

Frontend:

* PHP Native
* HTML5
* CSS3
* Bootstrap 5
* JavaScript

Backend:

* Laravel
* REST API

Database:

* MySQL atau MariaDB

Frontend dan Backend WAJIB dipisahkan.

---

# 4. TEKNOLOGI YANG DIGUNAKAN

## FRONTEND

Wajib:

* PHP Native
* HTML
* CSS
* Bootstrap 5
* JavaScript
* Fetch API

Dilarang:

* Laravel Blade
* Vue JS
* React JS
* Next JS
* Inertia
* Livewire

Frontend hanya boleh mengakses data melalui API Laravel.

Frontend TIDAK BOLEH mengakses database secara langsung.

---

## BACKEND

Wajib:

* Laravel
* REST API
* Eloquent ORM
* Middleware
* Validation
* Authentication

Backend tidak digunakan untuk menampilkan halaman frontend.

Controller Laravel harus mengembalikan JSON Response.

Contoh:

Benar:

return response()->json($data);

Salah:

return view('dashboard');

---

# 5. ROLE DAN HAK AKSES

Terdapat 3 role:

## ADMIN

Hak Akses:

* Login
* Dashboard
* CRUD Pasien
* CRUD Petugas
* CRUD Monitoring
* Kelola Jadwal
* Laporan Monitoring

---

## PETUGAS KESEHATAN

Hak Akses:

* Login
* Dashboard Petugas
* Melihat daftar pasien
* Input monitoring kesehatan
* Melihat riwayat monitoring
* Melihat jadwal kunjungan

---

## PASIEN / KELUARGA

Tidak perlu login.

Hak Akses:

* Cari pasien menggunakan kode pasien
* Cari pasien menggunakan NIK dummy
* Melihat riwayat monitoring
* Melihat jadwal kunjungan
* Cetak ringkasan monitoring

---

# 6. ENTITAS DATABASE

## TABEL PASIEN

Field:

* id
* kode_pasien
* nama_pasien
* nik_dummy
* tanggal_lahir
* jenis_kelamin
* alamat
* nomor_hp_keluarga
* kategori_pasien
* created_at
* updated_at

Kategori:

* lansia
* hipertensi
* diabetes
* pasca_rawat
* lainnya

---

## TABEL MONITORING

Field:

* id
* pasien_id
* petugas_id
* tanggal_monitoring
* tekanan_darah
* suhu_tubuh
* keluhan
* catatan_petugas
* rekomendasi
* status
* created_at
* updated_at

Status:

* stabil
* perlu_kontrol
* perlu_rujukan

---

## TABEL USERS

Field:

* id
* name
* email
* password
* role
* created_at
* updated_at

Role:

* admin
* petugas

---

## TABEL JADWAL_KUNJUNGAN

Field:

* id
* pasien_id
* petugas_id
* tanggal_kunjungan
* status
* catatan
* created_at
* updated_at

---

# 7. FITUR WAJIB BACKEND

Backend Laravel wajib memiliki:

## Authentication

* Login
* Logout

## Dashboard

Menampilkan:

* Total pasien
* Monitoring hari ini
* Pasien perlu kontrol
* Pasien perlu rujukan

## CRUD Pasien

* Create
* Read
* Update
* Delete

## CRUD Monitoring

* Create
* Read
* Update
* Delete

## CRUD Petugas

* Create
* Read
* Update
* Delete

## Jadwal Kunjungan

* Create
* Read
* Update
* Delete

## Laporan

* Monitoring pasien
* Status pasien

---

# 8. VALIDASI WAJIB

Tekanan Darah:

Format:

120/80

Gunakan regex validation.

---

Suhu Tubuh:

Minimal:

35

Maksimal:

42

---

Tanggal Monitoring:

Required.

Tidak boleh kosong.

---

# 9. API WAJIB

## AUTH

POST /api/login

POST /api/logout

GET /api/profile

---

## PASIEN

GET /api/pasien

GET /api/pasien/{id}

POST /api/pasien

PUT /api/pasien/{id}

DELETE /api/pasien/{id}

GET /api/pasien/search

GET /api/pasien/{kode_pasien}/monitoring

---

## MONITORING

GET /api/monitoring

GET /api/monitoring/{id}

POST /api/monitoring

PUT /api/monitoring/{id}

DELETE /api/monitoring/{id}

GET /api/monitoring/status/{status}

---

## PETUGAS

GET /api/petugas

POST /api/petugas

PUT /api/petugas/{id}

DELETE /api/petugas/{id}

---

## JADWAL

GET /api/jadwal

POST /api/jadwal

PUT /api/jadwal/{id}

DELETE /api/jadwal/{id}

---

# 10. FITUR WAJIB FRONTEND

## Landing Page

Menampilkan:

* Informasi layanan home care
* Statistik sederhana
* Tombol pencarian pasien

---

## Pencarian Pasien

Input:

* Kode pasien
  atau
* NIK dummy

Frontend mengambil data dari API Laravel.

---

## Riwayat Monitoring

Menampilkan:

* Tanggal monitoring
* Tekanan darah
* Suhu tubuh
* Keluhan
* Catatan petugas
* Rekomendasi
* Status

---

## Jadwal Kunjungan

Menampilkan:

* Tanggal
* Jam
* Petugas
* Status kunjungan

---

## Cetak Ringkasan Monitoring

Menyediakan halaman cetak sederhana.

---

# 11. DESAIN UI

Tema:

Modern Healthcare Dashboard

Warna Utama:

Navy:
#0F2744

Medical Green:
#2E8B57

Background:
#F8FAFC

White:
#FFFFFF

---

Status:

Stabil:
Hijau

Perlu Kontrol:
Kuning

Perlu Rujukan:
Merah

---

Gunakan:

* Bootstrap 5
* Bootstrap Icons
* Card Layout
* Responsive Design
* Clean UI
* Professional Healthcare Style

Hindari:

* Emoji
* Desain kartun
* Efek berlebihan
* Tampilan futuristik neon

---

# 12. STRUKTUR PROJECT

## Backend

/backend

app/

routes/

database/

app/Models

app/Http/Controllers/Api

---

## Frontend

/frontend

index.php

/pages

/components

/assets

/assets/css

/assets/js

/services

/config

---

# 13. DATA DUMMY

Seluruh data pasien WAJIB menggunakan data simulasi.

Jangan menggunakan data pasien asli.

Tambahkan disclaimer:

"Seluruh data pada aplikasi ini merupakan data dummy/simulasi untuk kebutuhan akademik."

---

# 14. TUJUAN AI AGENT

AI Agent harus:

* Mengikuti seluruh spesifikasi di dokumen ini.
* Tidak mengubah arsitektur yang telah ditentukan.
* Tidak mengganti frontend menjadi framework JavaScript.
* Tidak menggunakan Blade untuk frontend.
* Tidak mengakses database dari frontend.
* Menggunakan REST API Laravel sebagai sumber data.
* Mempertahankan pemisahan Frontend dan Backend.
* Menghasilkan kode yang rapi, scalable, dan mudah dipresentasikan saat demo UAS.
