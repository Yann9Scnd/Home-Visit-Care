<?php
/**
 * config/config.php
 * Konfigurasi global aplikasi CareVisit Monitor - Frontend PHP Native
 */

// Pastikan session sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── URL Backend API ───────────────────────────────────────────
define('API_BASE_URL', 'http://localhost:8000/api');   // Ganti sesuai server backend Laravel

// ── URL Base Frontend ─────────────────────────────────────────
define('BASE_URL', 'http://localhost:8080');           // URL server frontend ini

// ── App Info ──────────────────────────────────────────────────
define('APP_NAME', 'CareVisit Monitor');
define('APP_VERSION', '2.4');

// ── Label helper ─────────────────────────────────────────────
function statusLabel(string $status): array
{
    return match ($status) {
        'stabil'         => ['label' => 'Stabil',       'class' => 'bg-secondary text-white'],
        'perlu_kontrol'  => ['label' => 'Perlu Kontrol','class' => 'bg-warning text-dark'],
        'perlu_rujukan'  => ['label' => 'Perlu Rujukan','class' => 'bg-danger text-white'],
        'terjadwal'      => ['label' => 'Terjadwal',    'class' => 'bg-success text-white'],
        'selesai'        => ['label' => 'Selesai',      'class' => 'bg-secondary text-white'],
        'ditunda'        => ['label' => 'Ditunda',      'class' => 'bg-danger text-white'],
        default          => ['label' => ucfirst($status), 'class' => 'bg-secondary text-white'],
    };
}

function kategoriLabel(string $k): string
{
    return match ($k) {
        'lansia'      => 'Lansia',
        'hipertensi'  => 'Hipertensi',
        'diabetes'    => 'Diabetes',
        'pasca_rawat' => 'Pasca Rawat',
        default       => 'Lainnya',
    };
}

function jenisKelaminLabel(string $jk): string
{
    return $jk === 'L' ? 'Laki-laki' : 'Perempuan';
}
