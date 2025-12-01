<?php
$base_url = '../../';
require_once '../../auth/check_login.php';
checkAccess(['admin']);

$pageTitle = 'Tambah User';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = clean($conn, $_POST['name']);
    $username = clean($conn, $_POST['username']);
    $password = clean($conn, $_POST['password']);
    $role = clean($conn, $_POST['role']);
    $status = isset($_POST['status']) ? 1 : 0;
    
    // Cek apakah username sudah ada
    $query = "SELECT user_id FROM users WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        setAlert('error', 'Username sudah digunakan!');
    } else {
        $query = "INSERT INTO users (name, username, password, role, status) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ssssi', $name, $username, $password, $role, $status);
        
        if ($stmt->execute()) {
            setAlert('success', 'User berhasil ditambahkan!');
            redirect('index.php');
        } else {
            setAlert('error', 'Gagal menambahkan user!');
        }
    }
}

include '../../layouts/header.php';
include '../../layouts/navbar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-plus-circle"></i> Tambah User</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../../dashboard/admin.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Users</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Form Tambah User</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="dm1">Kepala Dinas Pariwisata</option>
                                <option value="dm2">Manager Dinas Pariwisata</option>
                                <option value="dm3">Petugas Dinas Pariwisata</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="status" name="status" checked>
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
                                <i class="bi bi-save"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>
