<?php
$base_url = '../../';
require_once '../../auth/check_login.php';
checkAccess(['admin']);

$pageTitle = 'Data Kriteria';

// Ambil data kriteria
$query = "SELECT * FROM criteria ORDER BY criteria_id";
$result = $conn->query($query);

include '../../layouts/header.php';
include '../../layouts/navbar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-list-check"></i> Kelola Kriteria</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../../dashboard/admin.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Kriteria</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-list-check"></i> Daftar Kriteria</h5>
                <a href="add.php" class="btn btn-light btn-sm">
                    <i class="bi bi-plus-circle"></i> Tambah Kriteria
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th width="50">No</th>
                            <th width="100">Kode</th>
                            <th>Nama Kriteria</th>
                            <th width="150">Atribut</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= $row['code'] ?></strong></td>
                                    <td><?= $row['name'] ?></td>
                                    <td>
                                        <?php if ($row['attribute'] == 'benefit'): ?>
                                            <span class="badge bg-success">Benefit</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Cost</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['criteria_id'] ?>" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="delete.php?id=<?= $row['criteria_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus kriteria ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data kriteria</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>
