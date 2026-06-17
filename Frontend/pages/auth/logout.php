<?php
/**
 * pages/auth/logout.php
 * Konversi dari: resources/views/auth/logout (action route)
 * API: POST /api/logout
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/api.php';

if (isLoggedIn()) {
    // Beritahu backend untuk menghapus token
    apiPost('/logout', []);
}

destroySession();

header('Location: ' . BASE_URL . '/pages/auth/login.php');
exit;
