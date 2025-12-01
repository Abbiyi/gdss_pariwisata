<?php
require_once '../../auth/check_login.php';
require_once '../../helpers/topsis.php';
checkAccess(['dm1', 'dm2', 'dm3']);

// Proses perhitungan TOPSIS
$success = saveTOPSISResults($conn, $_SESSION['user_id']);

if ($success) {
    setAlert('success', 'Perhitungan TOPSIS berhasil dilakukan!');
} else {
    setAlert('error', 'Gagal melakukan perhitungan TOPSIS! Pastikan semua bobot dan penilaian sudah diisi.');
}

redirect('result.php');
?>
