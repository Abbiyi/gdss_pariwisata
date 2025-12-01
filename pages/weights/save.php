<?php
require_once '../../auth/check_login.php';
checkAccess(['dm1', 'dm2', 'dm3']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $weights = $_POST['weight'];
    
    foreach ($weights as $criteria_id => $weight_value) {
        // Cek apakah sudah ada data
        $query = "SELECT weight_id FROM weights WHERE user_id = ? AND criteria_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ii', $_SESSION['user_id'], $criteria_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update
            $query = "UPDATE weights SET weight_value = ? WHERE user_id = ? AND criteria_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('dii', $weight_value, $_SESSION['user_id'], $criteria_id);
        } else {
            // Insert
            $query = "INSERT INTO weights (user_id, criteria_id, weight_value) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('iid', $_SESSION['user_id'], $criteria_id, $weight_value);
        }
        
        $stmt->execute();
    }
    
    setAlert('success', 'Bobot kriteria berhasil disimpan!');
    redirect('form.php');
} else {
    redirect('form.php');
}
?>
