<?php
$base_url = '../../';
require_once '../../auth/check_login.php';
checkAccess(['admin']);

$pageTitle = 'Tambah Alternatif';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $alt_name = clean($conn, $_POST['alt_name']);
    $description = clean($conn, $_POST['description']);
    
    $query = "INSERT INTO alternatives (alt_name, description) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $alt_name, $description);
    
    if ($stmt->execute()) {
        setAlert('success', 'Alternatif berhasil ditambahkan!');
        redirect('index.php');
    } else {
        setAlert('error', 'Gagal menambahkan alternatif!');
    }
}

include '../../layouts/header.php';
include '../../layouts/navbar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-plus-circle"></i> Tambah Alternatif</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../../dashboard/admin.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Alternatif</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Form Tambah Alternatif</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="alt_name" class="form-label">Nama Wisata <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="alt_name" name="alt_name" required placeholder="Contoh: Kampung Ulos Huta Raja">
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" rows="4" placeholder="Deskripsi singkat tentang tempat wisata (opsional)"></textarea>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-success">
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
