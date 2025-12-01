<?php
require_once '../../auth/check_login.php';
require_once '../../helpers/borda.php';
require_once '../../helpers/topsis.php';
checkAccess(['dm1', 'dm2', 'dm3']);

// Cek apakah semua DM sudah selesai
$all_done = checkAllDMDone($conn);

if (!$all_done) {
    setAlert('warning', 'Belum semua Decision Maker menyelesaikan penilaian!');
    redirect('result.php');
}

// Cek role - hanya DM1 (jabatan tertinggi) yang bisa proses Borda
if ($_SESSION['role'] != 'dm1') {
    setAlert('error', 'Hanya Kepala Dinas (DM1) yang dapat melakukan proses konsensus!');
    redirect('result.php');
}

// Proses perhitungan Borda
$success = saveBordaResults($conn);

if ($success) {
    setAlert('success', 'Perhitungan Konsensus (Borda) berhasil dilakukan!');
} else {
    setAlert('error', 'Gagal melakukan perhitungan Borda!');
}

redirect('result.php');
?>
