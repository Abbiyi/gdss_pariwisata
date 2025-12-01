<?php
require_once '../../auth/check_login.php';
checkAccess(['admin']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Cek apakah user ada
$query = "SELECT * FROM users WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    setAlert('error', 'User tidak ditemukan!');
    redirect('index.php');
}

$user = $result->fetch_assoc();

// Cek apakah user adalah admin
if ($user['role'] == 'admin') {
    setAlert('error', 'User admin tidak dapat dihapus!');
    redirect('index.php');
}

// Hapus user
$query = "DELETE FROM users WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    setAlert('success', 'User berhasil dihapus!');
} else {
    setAlert('error', 'Gagal menghapus user!');
}

redirect('index.php');
?>
