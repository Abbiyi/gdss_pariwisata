<?php
$base_url = '../../';
require_once '../../auth/check_login.php';
require_once '../../helpers/borda.php';
require_once '../../helpers/topsis.php';
checkAccess(['dm1', 'dm2', 'dm3', 'admin']);

$pageTitle = 'Hasil Konsensus (Borda)';

// Cek apakah semua DM sudah selesai
$all_done = checkAllDMDone($conn);

// Ambil hasil Borda jika sudah ada
$borda_results = getBordaResults($conn);

// Ambil hasil TOPSIS dari setiap DM untuk ditampilkan
$dm1_results = calculateTOPSIS($conn, 1); // DM1
$dm2_results = calculateTOPSIS($conn, 2); // DM2
$dm3_results = calculateTOPSIS($conn, 3); // DM3

include '../../layouts/header.php';
include '../../layouts/navbar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-trophy"></i> Hasil Konsensus Keputusan (Metode Borda)</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../../dashboard/<?= $_SESSION['role'] ?>.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Konsensus (Borda)</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <?php if (!$all_done): ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle-fill"></i> 
            <strong>Perhatian!</strong> Belum semua Decision Maker menyelesaikan penilaian. Proses konsensus hanya dapat dilakukan setelah semua DM menyelesaikan penilaian.
        </div>
    <?php endif; ?>
    
    <!-- Hasil Konsensus Borda -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-trophy"></i> Hasil Konsensus Akhir (Metode Borda)</h5>
                <?php if ($all_done && $_SESSION['role'] == 'dm1'): ?>
                    <a href="process.php" class="btn btn-light btn-sm">
                        <i class="bi bi-calculator"></i> Hitung Konsensus
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <?php if (!empty($borda_results) && $borda_results[0]['borda_score'] > 0): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill"></i> 
                    Hasil konsensus keputusan dari 3 Decision Maker menggunakan Metode Borda (Voting).
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th width="80">Rank</th>
                                <th>Nama Wisata</th>
                                <th width="200">Borda Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($borda_results as $result): ?>
                                <tr>
                                    <td class="text-center">
                                        <?php if ($result['rank_number'] == 1): ?>
                                            <span class="badge bg-warning fs-5">🏆 <?= $result['rank_number'] ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-primary fs-5"><?= $result['rank_number'] ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= $result['alt_name'] ?></strong>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 30px;">
                                            <div class="progress-bar bg-success" 
                                                 role="progressbar" 
                                                 style="width: <?= ($result['borda_score'] / max(array_column($borda_results, 'borda_score'))) * 100 ?>%"
                                                 aria-valuenow="<?= $result['borda_score'] ?>" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="<?= max(array_column($borda_results, 'borda_score')) ?>">
                                                <strong><?= $result['borda_score'] ?> poin</strong>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-warning">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="mb-0">🏆 Rekomendasi Terbaik</h6>
                            </div>
                            <div class="card-body">
                                <h4><?= $borda_results[0]['alt_name'] ?></h4>
                                <p class="mb-0">
                                    <strong>Borda Score:</strong> <?= $borda_results[0]['borda_score'] ?> poin<br>
                                    <strong>Ranking:</strong> #<?= $borda_results[0]['rank_number'] ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-info">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0">ℹ️ Keterangan Metode Borda</h6>
                            </div>
                            <div class="card-body">
                                <p><strong>Metode Borda (Voting)</strong> menghitung konsensus dengan cara:</p>
                                <ol class="mb-0">
                                    <li>Mengambil hasil ranking TOPSIS dari setiap DM</li>
                                    <li>Memberikan poin: (n - rank + 1), dimana n = jumlah alternatif</li>
                                    <li>Menjumlahkan poin dari semua DM</li>
                                    <li>Alternatif dengan poin tertinggi adalah yang terbaik</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle-fill"></i> 
                    Belum ada hasil konsensus. 
                    <?php if ($all_done && $_SESSION['role'] == 'dm1'): ?>
                        Klik tombol "<strong>Hitung Konsensus</strong>" di atas untuk memproses hasil konsensus.
                    <?php elseif ($all_done): ?>
                        Menunggu Kepala Dinas (DM1) untuk melakukan proses konsensus.
                    <?php else: ?>
                        Tunggu hingga semua Decision Maker menyelesaikan penilaian.
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Hasil TOPSIS Per DM -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-people"></i> Hasil Penilaian Setiap Decision Maker (TOPSIS)</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- DM1 -->
                <div class="col-md-4 mb-3">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">Kepala Dinas Pariwisata (DM1)</h6>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($dm1_results)): ?>
                                <ol class="list-group list-group-numbered">
                                    <?php foreach ($dm1_results as $result): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-start">
                                            <div class="ms-2 me-auto">
                                                <div class="fw-bold"><?= isset($result['alt_name']) ? $result['alt_name'] : 'N/A' ?></div>
                                                <small><?= number_format($result['preference_value'], 4) ?></small>
                                            </div>
                                            <span class="badge bg-primary rounded-pill">#<?= $result['rank_number'] ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            <?php else: ?>
                                <p class="text-muted">Belum ada data</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- DM2 -->
                <div class="col-md-4 mb-3">
                    <div class="card border-success">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0">Manager Dinas Pariwisata (DM2)</h6>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($dm2_results)): ?>
                                <ol class="list-group list-group-numbered">
                                    <?php foreach ($dm2_results as $result): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-start">
                                            <div class="ms-2 me-auto">
                                                <div class="fw-bold"><?= isset($result['alt_name']) ? $result['alt_name'] : 'N/A' ?></div>
                                                <small><?= number_format($result['preference_value'], 4) ?></small>
                                            </div>
                                            <span class="badge bg-success rounded-pill">#<?= $result['rank_number'] ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            <?php else: ?>
                                <p class="text-muted">Belum ada data</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- DM3 -->
                <div class="col-md-4 mb-3">
                    <div class="card border-info">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">Petugas Dinas Pariwisata (DM3)</h6>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($dm3_results)): ?>
                                <ol class="list-group list-group-numbered">
                                    <?php foreach ($dm3_results as $result): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-start">
                                            <div class="ms-2 me-auto">
                                                <div class="fw-bold"><?= isset($result['alt_name']) ? $result['alt_name'] : 'N/A' ?></div>
                                                <small><?= number_format($result['preference_value'], 4) ?></small>
                                            </div>
                                            <span class="badge bg-info rounded-pill">#<?= $result['rank_number'] ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            <?php else: ?>
                                <p class="text-muted">Belum ada data</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>
