<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

requireLogin('petugas');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf();
    $dokumenId = $_POST['dokumen_id'] ?? null;
    $pasienId  = $_POST['pasien_id'] ?? null;
    if ($dokumenId) {
        apiDelete("/dokumen/{$dokumenId}");
    }
    header('Location: ' . BASE_URL . '/pages/petugas/dokumen.php?pasien_id=' . urlencode($pasienId));
    exit;
}

header('Location: ' . BASE_URL . '/pages/petugas/pasien.php');
exit;
