<?php
$base_url = '../../';
require_once '../../auth/check_login.php';
require_once '../../helpers/topsis.php';
checkAccess(['dm1', 'dm2', 'dm3', 'admin']);

$pageTitle = 'Hasil TOPSIS';

// Hitung TOPSIS untuk user saat ini (jika bukan admin)
if ($_SESSION['role'] != 'admin') {
    $results = calculateTOPSIS($conn, $_SESSION['user_id']);
} else {
    // Admin bisa lihat hasil TOPSIS dari DM1
    $results = getTOPSISResults($conn);
}

include '../../layouts/header.php';
include '../../layouts/navbar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-graph-up"></i> Hasil Perhitungan TOPSIS</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../../dashboard/<?= $_SESSION['role'] ?>.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Hasil TOPSIS</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header bg-info text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-graph-up"></i> Peringkat Alternatif (Metode TOPSIS)</h5>
                <?php if ($_SESSION['role'] != 'admin'): ?>
                    <a href="process.php" class="btn btn-light btn-sm">
                        <i class="bi bi-calculator"></i> Hitung Ulang
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <?php if (!empty($results)): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle-fill"></i> 
                    Hasil perhitungan TOPSIS berdasarkan bobot dan penilaian yang telah Anda berikan.
                    <?php if ($_SESSION['role'] != 'admin'): ?>
                        <br>Untuk melihat hasil konsensus dari semua Decision Maker, silakan lihat menu <a href="../borda/result.php">Konsensus (Borda)</a>.
                    <?php endif; ?>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th width="80">Rank</th>
                                <th>Nama Wisata</th>
                                <th width="150">D+ (Jarak Ideal+)</th>
                                <th width="150">D- (Jarak Ideal-)</th>
                                <th width="150">Nilai Preferensi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $result): ?>
                                <tr>
                                    <td class="text-center">
                                        <span class="badge bg-primary fs-5"><?= $result['rank_number'] ?></span>
                                    </td>
                                    <td>
                                        <strong><?= isset($result['alt_name']) ? $result['alt_name'] : 'N/A' ?></strong>
                                    </td>
                                    <td><?= number_format($result['d_plus'], 6) ?></td>
                                    <td><?= number_format($result['d_minus'], 6) ?></td>
                                    <td>
                                        <strong><?= number_format($result['preference_value'], 6) ?></strong>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <h5>Top 3 Alternatif Terbaik:</h5>
                        <ol class="list-group list-group-numbered">
                            <?php for ($i = 0; $i < min(3, count($results)); $i++): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-start">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold"><?= isset($results[$i]['alt_name']) ? $results[$i]['alt_name'] : 'N/A' ?></div>
                                        Nilai Preferensi: <?= number_format($results[$i]['preference_value'], 6) ?>
                                    </div>
                                    <?php if ($i == 0): ?>
                                        <span class="badge bg-warning rounded-pill">🏆 Best</span>
                                    <?php endif; ?>
                                </li>
                            <?php endfor; ?>
                        </ol>
                    </div>
                    <div class="col-md-6">
                        <h5>Keterangan:</h5>
                        <ul>
                            <li><strong>D+</strong>: Jarak terhadap solusi ideal positif (semakin kecil semakin baik)</li>
                            <li><strong>D-</strong>: Jarak terhadap solusi ideal negatif (semakin besar semakin baik)</li>
                            <li><strong>Nilai Preferensi</strong>: Nilai akhir TOPSIS (semakin besar semakin baik)</li>
                            <li><strong>Rank</strong>: Peringkat berdasarkan nilai preferensi tertinggi</li>
                        </ul>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i> 
                    Belum ada hasil perhitungan TOPSIS. Pastikan Anda sudah mengisi semua bobot kriteria dan penilaian alternatif.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>
