<?php
$base_url = '../../';
require_once '../../auth/check_login.php';
checkAccess(['dm1', 'dm2', 'dm3']);

$pageTitle = 'Isi Penilaian Alternatif';

// Ambil data kriteria
$query = "SELECT * FROM criteria ORDER BY criteria_id";
$result_criteria = $conn->query($query);

// Ambil data alternatif
$query = "SELECT * FROM alternatives ORDER BY alt_id";
$result_alternatives = $conn->query($query);

// Ambil data skor yang sudah diisi
$query = "SELECT alt_id, criteria_id, score_value FROM scores WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result_scores = $stmt->get_result();

$existing_scores = [];
while ($row = $result_scores->fetch_assoc()) {
    $existing_scores[$row['alt_id']][$row['criteria_id']] = $row['score_value'];
}

include '../../layouts/header.php';
include '../../layouts/navbar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-star"></i> Isi Penilaian Alternatif</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../../dashboard/<?= $_SESSION['role'] ?>.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Penilaian Alternatif</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-star"></i> Form Penilaian Alternatif Wisata</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill"></i> 
                <strong>Petunjuk:</strong> Berikan nilai untuk setiap alternatif wisata berdasarkan kriteria yang ada dengan skala 1-5.<br>
                <strong>Keterangan:</strong> 1 = Sangat Buruk, 2 = Buruk, 3 = Cukup, 4 = Baik, 5 = Sangat Baik
            </div>
            
            <form method="POST" action="save.php">
                <?php 
                $result_alternatives->data_seek(0);
                while ($alternative = $result_alternatives->fetch_assoc()): 
                ?>
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="bi bi-pin-map-fill"></i> <?= $alternative['alt_name'] ?></h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-secondary">
                                        <tr>
                                            <th width="50">No</th>
                                            <th width="100">Kode</th>
                                            <th>Kriteria</th>
                                            <th width="200">Nilai (1-5)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $no = 1;
                                        $result_criteria->data_seek(0);
                                        while ($criteria = $result_criteria->fetch_assoc()): 
                                            $current_value = isset($existing_scores[$alternative['alt_id']][$criteria['criteria_id']]) 
                                                ? $existing_scores[$alternative['alt_id']][$criteria['criteria_id']] 
                                                : '';
                                        ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><strong><?= $criteria['code'] ?></strong></td>
                                                <td><?= $criteria['name'] ?></td>
                                                <td>
                                                    <input type="number" 
                                                           class="form-control" 
                                                           name="score[<?= $alternative['alt_id'] ?>][<?= $criteria['criteria_id'] ?>]" 
                                                           min="1" 
                                                           max="5" 
                                                           step="1"
                                                           value="<?= $current_value ?>"
                                                           required>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
                
                <hr>
                
                <div class="d-flex justify-content-between">
                    <a href="../../dashboard/<?= $_SESSION['role'] ?>.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan Penilaian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>
