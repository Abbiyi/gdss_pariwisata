<?php
// File ini digunakan untuk mengecek apakah user sudah login
// Include file ini di setiap halaman yang membutuhkan autentikasi

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/functions.php';

// Cek apakah user sudah login
if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

// Fungsi untuk mengecek akses berdasarkan role
function checkAccess($allowedRoles = []) {
    if (!empty($allowedRoles) && !in_array($_SESSION['role'], $allowedRoles)) {
        setAlert('error', 'Anda tidak memiliki akses ke halaman ini!');
        redirect('../dashboard/' . $_SESSION['role'] . '.php');
    }
}
?>
