<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('admin');

$type = $_GET['type'] ?? 'monitoring';
$status = $_GET['status'] ?? '';

$endpoint = '';
if ($type === 'monitoring') {
    $endpoint = '/export/monitoring-pdf';
    if ($status) {
        $endpoint .= '?status=' . urlencode($status);
    }
} elseif ($type === 'pasien') {
    $endpoint = '/export/pasien-pdf';
} else {
    die('Tipe ekspor tidak valid');
}

$url = API_BASE_URL . $endpoint;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$headers = [
    'Accept: application/pdf',
];

if (isset($_SESSION['token'])) {
    $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
}

curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
$statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

if (curl_errno($ch)) {
    $error_msg = curl_error($ch);
    curl_close($ch);
    die('Kesalahan koneksi ke server backend: ' . htmlspecialchars($error_msg));
}

curl_close($ch);

if ($statusCode === 200 && strpos($contentType, 'application/pdf') !== false) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="laporan-' . $type . '-' . date('Ymd') . '.pdf"');
    header('Content-Length: ' . strlen($response));
    echo $response;
    exit;
} else {
    $errorJson = json_decode($response, true);
    $errorMsg = $errorJson['message'] ?? $errorJson['error'] ?? 'Gagal mengunduh file PDF.';
    
    http_response_code($statusCode);
    echo "<h3>Error $statusCode: Gagal Export PDF</h3>";
    echo "<p>" . htmlspecialchars($errorMsg) . "</p>";
    echo '<p><a href="javascript:history.back()">Kembali</a></p>';
    exit;
}
