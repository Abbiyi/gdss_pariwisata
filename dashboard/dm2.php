<?php
$base_url = '../';
require_once '../auth/check_login.php';
checkAccess(['dm2']);

$pageTitle = 'Dashboard - Manager Dinas Pariwisata';

// Ambil statistik
$query_criteria = "SELECT COUNT(*) as total FROM criteria";
$total_criteria = $conn->query($query_criteria)->fetch_assoc()['total'];

$query_alternatives = "SELECT COUNT(*) as total FROM alternatives";
$total_alternatives = $conn->query($query_alternatives)->fetch_assoc()['total'];

$query_weights = "SELECT COUNT(*) as total FROM weights WHERE user_id = ?";
$stmt = $conn->prepare($query_weights);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$total_weights = $stmt->get_result()->fetch_assoc()['total'];

$query_scores = "SELECT COUNT(*) as total FROM scores WHERE user_id = ?";
$stmt = $conn->prepare($query_scores);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$total_scores = $stmt->get_result()->fetch_assoc()['total'];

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
            <h2><i class="bi bi-speedometer2"></i> Dashboard Manager Dinas Pariwisata</h2>
            <p class="text-muted">Selamat datang, <?= $_SESSION['name'] ?></p>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-3">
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
        
        <div class="col-md-3">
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
        
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Bobot Terisi</h6>
                            <h2 class="mb-0"><?= $total_weights ?> / <?= $total_criteria ?></h2>
                        </div>
                        <i class="bi bi-sliders" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Penilaian Terisi</h6>
                            <h2 class="mb-0"><?= $total_scores ?> / <?= ($total_alternatives * $total_criteria) ?></h2>
                        </div>
                        <i class="bi bi-star" style="font-size: 3rem; opacity: 0.5;"></i>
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
                    <h5 class="mb-0"><i class="bi bi-list-task"></i> Menu Utama</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="../pages/weights/form.php" class="btn btn-lg btn-outline-primary w-100">
                                <i class="bi bi-sliders"></i><br>Isi Bobot Kriteria
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="../pages/scores/form.php" class="btn btn-lg btn-outline-success w-100">
                                <i class="bi bi-star"></i><br>Isi Penilaian Alternatif
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="../pages/topsis/result.php" class="btn btn-lg btn-outline-info w-100">
                                <i class="bi bi-graph-up"></i><br>Lihat Hasil TOPSIS
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>
