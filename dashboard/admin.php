<?php
$base_url = '../';
require_once '../auth/check_login.php';
checkAccess(['admin']);

$pageTitle = 'Dashboard - Administrator';

// Ambil statistik
$query_criteria = "SELECT COUNT(*) as total FROM criteria";
$total_criteria = $conn->query($query_criteria)->fetch_assoc()['total'];

$query_alternatives = "SELECT COUNT(*) as total FROM alternatives";
$total_alternatives = $conn->query($query_alternatives)->fetch_assoc()['total'];

$query_users = "SELECT COUNT(*) as total FROM users WHERE role != 'admin'";
$total_users = $conn->query($query_users)->fetch_assoc()['total'];

// Cek status penilaian
$dm1_status = getDMStatus($conn, 'dm1');
$dm2_status = getDMStatus($conn, 'dm2');
$dm3_status = getDMStatus($conn, 'dm3');
$all_done = checkAllDMDone($conn);

include '../layouts/header.php';
include '../layouts/navbar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-speedometer2"></i> Dashboard Administrator</h2>
            <p class="text-muted">Selamat datang, <?= $_SESSION['name'] ?></p>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total Kriteria</h6>
                            <h2 class="mb-0"><?= $total_criteria ?></h2>
                        </div>
                        <i class="bi bi-list-check" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total Alternatif</h6>
                            <h2 class="mb-0"><?= $total_alternatives ?></h2>
                        </div>
                        <i class="bi bi-pin-map" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total Users</h6>
                            <h2 class="mb-0"><?= $total_users ?></h2>
                        </div>
                        <i class="bi bi-people" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> Status Penilaian Decision Maker</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Decision Maker</th>
                                <th>Jabatan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Decision Maker 1</td>
                                <td>Kepala Dinas Pariwisata</td>
                                <td>
                                    <?php if ($dm1_status): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Selesai</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning"><i class="bi bi-clock"></i> Belum Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td>Decision Maker 2</td>
                                <td>Manager Dinas Pariwisata</td>
                                <td>
                                    <?php if ($dm2_status): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Selesai</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning"><i class="bi bi-clock"></i> Belum Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td>Decision Maker 3</td>
                                <td>Petugas Dinas Pariwisata</td>
                                <td>
                                    <?php if ($dm3_status): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Selesai</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning"><i class="bi bi-clock"></i> Belum Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <?php if ($all_done): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill"></i> Semua Decision Maker telah menyelesaikan penilaian. Silakan lihat hasil konsensus di menu <a href="../pages/borda/result.php">Konsensus (Borda)</a>.
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle-fill"></i> Menunggu semua Decision Maker menyelesaikan penilaian untuk melakukan konsensus.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-list-task"></i> Menu Manajemen</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="../pages/criteria/index.php" class="btn btn-lg btn-outline-primary w-100">
                                <i class="bi bi-list-check"></i><br>Kelola Kriteria
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="../pages/alternatives/index.php" class="btn btn-lg btn-outline-success w-100">
                                <i class="bi bi-pin-map"></i><br>Kelola Alternatif
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="../pages/users/index.php" class="btn btn-lg btn-outline-warning w-100">
                                <i class="bi bi-people"></i><br>Kelola Users
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="../pages/borda/result.php" class="btn btn-lg btn-outline-info w-100">
                                <i class="bi bi-trophy"></i><br>Hasil Konsensus
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>
