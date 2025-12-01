<?php
require_once '../../auth/check_login.php';
checkAccess(['dm1', 'dm2', 'dm3']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $scores = $_POST['score'];
    
    foreach ($scores as $alt_id => $criteria_scores) {
        foreach ($criteria_scores as $criteria_id => $score_value) {
            // Cek apakah sudah ada data
            $query = "SELECT score_id FROM scores WHERE user_id = ? AND alt_id = ? AND criteria_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('iii', $_SESSION['user_id'], $alt_id, $criteria_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                // Update
                $query = "UPDATE scores SET score_value = ? WHERE user_id = ? AND alt_id = ? AND criteria_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param('diii', $score_value, $_SESSION['user_id'], $alt_id, $criteria_id);
            } else {
                // Insert
                $query = "INSERT INTO scores (user_id, alt_id, criteria_id, score_value) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($query);
                $stmt->bind_param('iiid', $_SESSION['user_id'], $alt_id, $criteria_id, $score_value);
            }
            
            $stmt->execute();
        }
    }
    
    // Update status DM bahwa sudah selesai penilaian
    $dm_role = $_SESSION['role'];
    updateDMStatus($conn, $dm_role, 1);
    
    setAlert('success', 'Penilaian berhasil disimpan! Status Anda sudah diupdate menjadi Selesai.');
    redirect('form.php');
} else {
    redirect('form.php');
}
?>
