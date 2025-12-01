<?php
require_once '../../auth/check_login.php';
checkAccess(['admin']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Cek apakah alternatif ada
$query = "SELECT * FROM alternatives WHERE alt_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    setAlert('error', 'Alternatif tidak ditemukan!');
    redirect('index.php');
}

// Hapus alternatif
$query = "DELETE FROM alternatives WHERE alt_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    setAlert('success', 'Alternatif berhasil dihapus!');
} else {
    setAlert('error', 'Gagal menghapus alternatif!');
}

redirect('index.php');
?>
