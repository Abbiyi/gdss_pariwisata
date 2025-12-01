<?php
$base_url = '../../';
require_once '../../auth/check_login.php';
checkAccess(['admin']);

$pageTitle = 'Edit Alternatif';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data alternatif
$query = "SELECT * FROM alternatives WHERE alt_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    setAlert('error', 'Alternatif tidak ditemukan!');
    redirect('index.php');
}

$alternative = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $alt_name = clean($conn, $_POST['alt_name']);
    $description = clean($conn, $_POST['description']);
    
    $query = "UPDATE alternatives SET alt_name = ?, description = ? WHERE alt_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssi', $alt_name, $description, $id);
    
    if ($stmt->execute()) {
        setAlert('success', 'Alternatif berhasil diupdate!');
        redirect('index.php');
    } else {
        setAlert('error', 'Gagal mengupdate alternatif!');
    }
}

include '../../layouts/header.php';
include '../../layouts/navbar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-pencil"></i> Edit Alternatif</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../../dashboard/admin.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Alternatif</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-pencil"></i> Form Edit Alternatif</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="alt_name" class="form-label">Nama Wisata <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="alt_name" name="alt_name" required value="<?= $alternative['alt_name'] ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" rows="4"><?= $alternative['description'] ?></textarea>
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
