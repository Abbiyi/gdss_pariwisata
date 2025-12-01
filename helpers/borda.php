<?php
// Borda Count Method Implementation

function calculateBorda($conn) {
    // 1. Ambil semua hasil ranking TOPSIS dari setiap DM
    $allRankings = [];
    
    // DM1 (user_id = 1)
    $dm1Rankings = getTOPSISResultsForUser($conn, 1);
    // DM2 (user_id = 2)
    $dm2Rankings = getTOPSISResultsForUser($conn, 2);
    // DM3 (user_id = 3)
    $dm3Rankings = getTOPSISResultsForUser($conn, 3);
    
    // 2. Hitung Borda Score
    // Borda score = (n - rank + 1), dimana n = jumlah alternatif
    $alternatives = [];
    $query = "SELECT alt_id, alt_name FROM alternatives ORDER BY alt_id";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        $alternatives[$row['alt_id']] = $row['alt_name'];
    }
    
    $n = count($alternatives);
    $bordaScores = [];
    
    // Inisialisasi borda score
    foreach ($alternatives as $alt_id => $alt_name) {
        $bordaScores[$alt_id] = 0;
    }
    
    // Tambahkan score dari DM1
    foreach ($dm1Rankings as $ranking) {
        $bordaScores[$ranking['alt_id']] += ($n - $ranking['rank_number'] + 1);
    }
    
    // Tambahkan score dari DM2
    foreach ($dm2Rankings as $ranking) {
        $bordaScores[$ranking['alt_id']] += ($n - $ranking['rank_number'] + 1);
    }
    
    // Tambahkan score dari DM3
    foreach ($dm3Rankings as $ranking) {
        $bordaScores[$ranking['alt_id']] += ($n - $ranking['rank_number'] + 1);
    }
    
    // 3. Urutkan berdasarkan borda score
    arsort($bordaScores);
    
    // 4. Berikan ranking
    $rank = 1;
    $results = [];
    foreach ($bordaScores as $alt_id => $score) {
        $results[] = [
            'alt_id' => $alt_id,
            'alt_name' => $alternatives[$alt_id],
            'borda_score' => $score,
            'rank_number' => $rank++
        ];
    }
    
    return $results;
}

// Fungsi untuk mendapatkan hasil TOPSIS untuk user tertentu
function getTOPSISResultsForUser($conn, $user_id) {
    $results = calculateTOPSIS($conn, $user_id);
    return $results ? $results : [];
}

// Fungsi untuk menyimpan hasil Borda ke database
function saveBordaResults($conn) {
    $results = calculateBorda($conn);
    
    if (empty($results)) {
        return false;
    }
    
    // Simpan hasil ke tabel borda_results
    foreach ($results as $result) {
        // Cek apakah sudah ada data untuk alternatif ini
        $query = "SELECT borda_id FROM borda_results WHERE alt_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $result['alt_id']);
        $stmt->execute();
        $checkResult = $stmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            // Update
            $query = "UPDATE borda_results SET borda_score = ?, rank_number = ?, computed_at = NOW() WHERE alt_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('iii', 
                $result['borda_score'], 
                $result['rank_number'],
                $result['alt_id']
            );
        } else {
            // Insert
            $query = "INSERT INTO borda_results (alt_id, borda_score, rank_number) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('iii', 
                $result['alt_id'],
                $result['borda_score'], 
                $result['rank_number']
            );
        }
        
        $stmt->execute();
    }
    
    return true;
}

// Fungsi untuk mendapatkan hasil Borda dari database
function getBordaResults($conn) {
    $query = "SELECT br.*, a.alt_name 
              FROM borda_results br
              JOIN alternatives a ON br.alt_id = a.alt_id
              ORDER BY br.rank_number ASC";
    
    $result = $conn->query($query);
    $results = [];
    
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
    
    return $results;
}
?>
