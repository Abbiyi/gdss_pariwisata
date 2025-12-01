<?php
$base_url = '../../';
require_once '../../auth/check_login.php';
checkAccess(['dm1', 'dm2', 'dm3']);

$pageTitle = 'Isi Bobot Kriteria';

// Ambil data kriteria
$query = "SELECT * FROM criteria ORDER BY criteria_id";
$result_criteria = $conn->query($query);

// Ambil data bobot yang sudah diisi
$query = "SELECT criteria_id, weight_value FROM weights WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result_weights = $stmt->get_result();

$existing_weights = [];
while ($row = $result_weights->fetch_assoc()) {
    $existing_weights[$row['criteria_id']] = $row['weight_value'];
}

include '../../layouts/header.php';
include '../../layouts/navbar.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-sliders"></i> Isi Bobot Kriteria</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../../dashboard/<?= $_SESSION['role'] ?>.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Bobot Kriteria</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-sliders"></i> Form Penilaian Bobot Kriteria</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill"></i> 
                <strong>Petunjuk:</strong> Berikan nilai bobot untuk setiap kriteria dengan skala 1-5.<br>
                <strong>Keterangan:</strong> 1 = Sangat Tidak Penting, 2 = Tidak Penting, 3 = Cukup Penting, 4 = Penting, 5 = Sangat Penting
            </div>
            
            <form method="POST" action="save.php">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th width="50">No</th>
                                <th width="100">Kode</th>
                                <th>Nama Kriteria</th>
                                <th width="100">Atribut</th>
                                <th width="200">Bobot (1-5)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $result_criteria->data_seek(0);
                            while ($criteria = $result_criteria->fetch_assoc()): 
                                $current_value = isset($existing_weights[$criteria['criteria_id']]) ? $existing_weights[$criteria['criteria_id']] : '';
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= $criteria['code'] ?></strong></td>
                                    <td><?= $criteria['name'] ?></td>
                                    <td>
                                        <?php if ($criteria['attribute'] == 'benefit'): ?>
                                            <span class="badge bg-success">Benefit</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Cost</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <input type="number" 
                                               class="form-control" 
                                               name="weight[<?= $criteria['criteria_id'] ?>]" 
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
                
                <hr>
                
                <div class="d-flex justify-content-between">
                    <a href="../../dashboard/<?= $_SESSION['role'] ?>.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Bobot
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../layouts/footer.php'; ?>
