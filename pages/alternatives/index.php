<?php
$base_url = '../../';
require_once '../../auth/check_login.php';
checkAccess(['admin']);

$pageTitle = 'Data Alternatif';

// Ambil data alternatif
$query = "SELECT * FROM alternatives ORDER BY alt_id";
$result = $conn->query($query);

include '../../layouts/header.php';
include '../../layouts/navbar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-pin-map"></i> Kelola Alternatif</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../../dashboard/admin.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Alternatif</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header bg-success text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-pin-map"></i> Daftar Alternatif Wisata</h5>
                <a href="add.php" class="btn btn-light btn-sm">
                    <i class="bi bi-plus-circle"></i> Tambah Alternatif
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Wisata</th>
                            <th>Deskripsi</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= $row['alt_name'] ?></strong></td>
                                    <td><?= $row['description'] ?? '-' ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['alt_id'] ?>" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="delete.php?id=<?= $row['alt_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus alternatif ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data alternatif</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>
