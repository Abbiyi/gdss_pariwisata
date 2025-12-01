<?php
$base_url = '../../';
require_once '../../auth/check_login.php';
checkAccess(['admin']);

$pageTitle = 'Edit Kriteria';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data kriteria
$query = "SELECT * FROM criteria WHERE criteria_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    setAlert('error', 'Kriteria tidak ditemukan!');
    redirect('index.php');
}

$criteria = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = clean($conn, $_POST['code']);
    $name = clean($conn, $_POST['name']);
    $attribute = clean($conn, $_POST['attribute']);
    
    $query = "UPDATE criteria SET code = ?, name = ?, attribute = ? WHERE criteria_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sssi', $code, $name, $attribute, $id);
    
    if ($stmt->execute()) {
        setAlert('success', 'Kriteria berhasil diupdate!');
        redirect('index.php');
    } else {
        setAlert('error', 'Gagal mengupdate kriteria!');
    }
}

include '../../layouts/header.php';
include '../../layouts/navbar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-pencil"></i> Edit Kriteria</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../../dashboard/admin.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Kriteria</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-pencil"></i> Form Edit Kriteria</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="code" class="form-label">Kode Kriteria <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="code" name="code" required value="<?= $criteria['code'] ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Kriteria <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required value="<?= $criteria['name'] ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="attribute" class="form-label">Atribut <span class="text-danger">*</span></label>
                            <select class="form-select" id="attribute" name="attribute" required>
                                <option value="benefit" <?= $criteria['attribute'] == 'benefit' ? 'selected' : '' ?>>Benefit (Semakin besar semakin baik)</option>
                                <option value="cost" <?= $criteria['attribute'] == 'cost' ? 'selected' : '' ?>>Cost (Semakin kecil semakin baik)</option>
                            </select>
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
