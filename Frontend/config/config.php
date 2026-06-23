<?php
/**
 * config/config.php
 * Konfigurasi global aplikasi CareVisit Monitor - Frontend PHP Native
 */

// ── URL Backend API ───────────────────────────────────────────
define('API_BASE_URL', getenv('API_BASE_URL') ?: 'http://localhost:8000/api');   // Ganti sesuai server backend Laravel atau atur di Environment Variables

// ── URL Base Frontend ─────────────────────────────────────────
if (!defined('BASE_URL')) {
    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
    define('BASE_URL', $protocol . $host);
}

// ── CSRF Protection ──────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['_csrf_token'])) {
    $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Generate CSRF hidden field.
 */
function csrfField(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . $_SESSION['_csrf_token'] . '">';
}

/**
 * Validate CSRF token from POST request.
 */
function validateCsrf(): void
{
    $token = $_POST['_csrf_token'] ?? '';
    if ($token !== ($_SESSION['_csrf_token'] ?? '')) {
        http_response_code(419);
        die('CSRF token tidak valid. Silakan muat ulang halaman.');
    }
}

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
