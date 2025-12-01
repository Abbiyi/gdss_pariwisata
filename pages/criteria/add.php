<?php
$base_url = '../../';
require_once '../../auth/check_login.php';
checkAccess(['admin']);

$pageTitle = 'Tambah Kriteria';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = clean($conn, $_POST['code']);
    $name = clean($conn, $_POST['name']);
    $attribute = clean($conn, $_POST['attribute']);
    
    $query = "INSERT INTO criteria (code, name, attribute) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $code, $name, $attribute);
    
    if ($stmt->execute()) {
        setAlert('success', 'Kriteria berhasil ditambahkan!');
        redirect('index.php');
    } else {
        setAlert('error', 'Gagal menambahkan kriteria!');
    }
}

include '../../layouts/header.php';
include '../../layouts/navbar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-plus-circle"></i> Tambah Kriteria</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../../dashboard/admin.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Kriteria</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Form Tambah Kriteria</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="code" class="form-label">Kode Kriteria <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="code" name="code" required placeholder="Contoh: C1">
                            <div class="form-text">Masukkan kode kriteria (contoh: C1, C2, C3, dst.)</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Kriteria <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required placeholder="Contoh: Jumlah Pengunjung">
                        </div>
                        
                        <div class="mb-3">
                            <label for="attribute" class="form-label">Atribut <span class="text-danger">*</span></label>
                            <select class="form-select" id="attribute" name="attribute" required>
                                <option value="">-- Pilih Atribut --</option>
                                <option value="benefit">Benefit (Semakin besar semakin baik)</option>
                                <option value="cost">Cost (Semakin kecil semakin baik)</option>
                            </select>
                            <div class="form-text">Pilih jenis atribut kriteria</div>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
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
