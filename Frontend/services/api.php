<?php
/**
 * services/api.php
 * ─────────────────────────────────────────────────────────────
 * Helper terpusat untuk semua request ke Laravel REST API.
 * Semua halaman PHP Native menggunakan fungsi ini.
 * ─────────────────────────────────────────────────────────────
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Kirim HTTP request ke backend menggunakan cURL.
 *
 * @param  string  $method   GET | POST | PUT | DELETE
 * @param  string  $endpoint Contoh: '/pasien' atau '/monitoring/1'
 * @param  array   $data     Body request (untuk POST/PUT)
 * @param  bool    $auth     Apakah perlu kirim Bearer token?
 * @return array             ['status' => int, 'body' => array]
 */
function apiRequest(string $method, string $endpoint, array $data = [], bool $auth = true): array
{
    $url = API_BASE_URL . $endpoint;

    $headers = [
        'Content-Type: application/json',
        'Accept: application/json',
    ];

    // Ambil token dari session jika perlu auth
    if ($auth && isset($_SESSION['token'])) {
        $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    switch (strtoupper($method)) {
        case 'POST':
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            break;
        case 'PUT':
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            break;
        case 'DELETE':
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
            break;
    }

    $response   = curl_exec($ch);
    $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $body = json_decode($response, true) ?? [];

    return [
        'status' => $statusCode,
        'body'   => $body,
    ];
}

// ── Shorthand helpers ─────────────────────────────────────────

function apiGet(string $endpoint, array $params = [], bool $auth = true): array
{
    $url = $endpoint . (! empty($params) ? '?' . http_build_query($params) : '');
    return apiRequest('GET', $url, [], $auth);
}

function apiPost(string $endpoint, array $data, bool $auth = true): array
{
    return apiRequest('POST', $endpoint, $data, $auth);
}

function apiPut(string $endpoint, array $data): array
{
    return apiRequest('PUT', $endpoint, $data, true);
}

function apiDelete(string $endpoint): array
{
    return apiRequest('DELETE', $endpoint, [], true);
}

function apiUpload(string $endpoint, string $fileField, array $file, array $extraData = []): array
{
    $url = API_BASE_URL . $endpoint;
    $headers = ['Accept: application/json'];
    if (isset($_SESSION['token'])) {
        $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    }

    $postData = $extraData;
    if ($file && isset($file['tmp_name']) && $file['tmp_name'] !== '') {
        $postData[$fileField] = new CURLFile($file['tmp_name'], $file['type'], $file['name']);
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response   = curl_exec($ch);
    $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $body = json_decode($response, true) ?? [];

    return ['status' => $statusCode, 'body' => $body];
}

// ── Auth helpers ──────────────────────────────────────────────

/**
 * Simpan token & data user ke session setelah login.
 */
function saveSession(string $token, array $user): void
{
    $_SESSION['token']     = $token;
    $_SESSION['user']      = $user;
    $_SESSION['logged_in'] = true;
}

/**
 * Hapus session saat logout.
 */
function destroySession(): void
{
    session_destroy();
}

/**
 * Cek apakah user sudah login.
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

/**
 * Ambil data user dari session.
 */
function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Cek role user yang sedang login.
 */
function hasRole(string $role): bool
{
    $user = currentUser();
    return $user && $user['role'] === $role;
}

/**
 * Redirect ke halaman login jika belum login.
 */
function requireLogin(string $requiredRole = ''): void
{
    if (! isLoggedIn()) {
        header('Location: ' . BASE_URL . '/pages/auth/login.php');
        exit;
    }

    if ($requiredRole && ! hasRole($requiredRole)) {
        header('Location: ' . BASE_URL . '/pages/403.php');
        exit;
    }
}
