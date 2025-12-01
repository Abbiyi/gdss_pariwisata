<?php
require_once '../../auth/check_login.php';
checkAccess(['admin']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Cek apakah kriteria ada
$query = "SELECT * FROM criteria WHERE criteria_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    setAlert('error', 'Kriteria tidak ditemukan!');
    redirect('index.php');
}

// Hapus kriteria
$query = "DELETE FROM criteria WHERE criteria_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    setAlert('success', 'Kriteria berhasil dihapus!');
} else {
    setAlert('error', 'Gagal menghapus kriteria!');
}

redirect('index.php');
?>
