<?php
$base_url = '../../';
require_once '../../auth/check_login.php';
checkAccess(['admin']);

$pageTitle = 'Edit User';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data user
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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = clean($conn, $_POST['name']);
    $username = clean($conn, $_POST['username']);
    $role = clean($conn, $_POST['role']);
    $status = isset($_POST['status']) ? 1 : 0;
    
    // Cek apakah username sudah digunakan user lain
    $query = "SELECT user_id FROM users WHERE username = ? AND user_id != ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $username, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        setAlert('error', 'Username sudah digunakan!');
    } else {
        // Update password jika diisi
        if (!empty($_POST['password'])) {
            $password = clean($conn, $_POST['password']);
            $query = "UPDATE users SET name = ?, username = ?, password = ?, role = ?, status = ? WHERE user_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('ssssii', $name, $username, $password, $role, $status, $id);
        } else {
            $query = "UPDATE users SET name = ?, username = ?, role = ?, status = ? WHERE user_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('sssii', $name, $username, $role, $status, $id);
        }
        
        if ($stmt->execute()) {
            setAlert('success', 'User berhasil diupdate!');
            redirect('index.php');
        } else {
            setAlert('error', 'Gagal mengupdate user!');
        }
    }
}

include '../../layouts/header.php';
include '../../layouts/navbar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-pencil"></i> Edit User</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../../dashboard/admin.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Users</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-pencil"></i> Form Edit User</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required value="<?= $user['name'] ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="username" name="username" required value="<?= $user['username'] ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password">
                            <div class="form-text">Kosongkan jika tidak ingin mengubah password</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="dm1" <?= $user['role'] == 'dm1' ? 'selected' : '' ?>>Kepala Dinas Pariwisata</option>
                                <option value="dm2" <?= $user['role'] == 'dm2' ? 'selected' : '' ?>>Manager Dinas Pariwisata</option>
                                <option value="dm3" <?= $user['role'] == 'dm3' ? 'selected' : '' ?>>Petugas Dinas Pariwisata</option>
                                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Administrator</option>
                            </select>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="status" name="status" <?= $user['status'] == 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="status">
                                Aktif
                            </label>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>
