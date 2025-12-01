<?php
// TOPSIS Algorithm Implementation

function calculateTOPSIS($conn, $user_id) {
    // 1. Ambil data alternatif
    $alternatives = [];
    $query = "SELECT alt_id, alt_name FROM alternatives ORDER BY alt_id";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        $alternatives[] = $row;
    }
    
    // 2. Ambil data kriteria
    $criteria = [];
    $query = "SELECT criteria_id, code, name, attribute FROM criteria ORDER BY criteria_id";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        $criteria[] = $row;
    }
    
    if (empty($alternatives) || empty($criteria)) {
        return false;
    }
    
    // 3. Ambil data bobot dari user
    $weights = [];
    $query = "SELECT criteria_id, weight_value FROM weights WHERE user_id = ? ORDER BY criteria_id";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $weights[$row['criteria_id']] = $row['weight_value'];
    }
    
    // 4. Ambil data skor dari user
    $scores = [];
    $query = "SELECT alt_id, criteria_id, score_value FROM scores WHERE user_id = ? ORDER BY alt_id, criteria_id";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $scores[$row['alt_id']][$row['criteria_id']] = $row['score_value'];
    }

    
    // 5. Normalisasi Matriks
    $normalized = [];
    foreach ($criteria as $c) {
        $sumSquare = 0;
        foreach ($alternatives as $a) {
            $value = isset($scores[$a['alt_id']][$c['criteria_id']]) ? $scores[$a['alt_id']][$c['criteria_id']] : 0;
            $sumSquare += pow($value, 2);
        }
        $sqrtSum = sqrt($sumSquare);
        
        foreach ($alternatives as $a) {
            $value = isset($scores[$a['alt_id']][$c['criteria_id']]) ? $scores[$a['alt_id']][$c['criteria_id']] : 0;
            $normalized[$a['alt_id']][$c['criteria_id']] = $sqrtSum > 0 ? ($value / $sqrtSum) : 0;
        }
    }
    
    // 6. Normalisasi Terbobot
    $weightedNormalized = [];
    foreach ($alternatives as $a) {
        foreach ($criteria as $c) {
            $weight = isset($weights[$c['criteria_id']]) ? $weights[$c['criteria_id']] : 1;
            $weightedNormalized[$a['alt_id']][$c['criteria_id']] = $normalized[$a['alt_id']][$c['criteria_id']] * $weight;
        }
    }
    
    // 7. Solusi Ideal Positif (A+) dan Negatif (A-)
    $idealPositive = [];
    $idealNegative = [];
    
    foreach ($criteria as $c) {
        $values = [];
        foreach ($alternatives as $a) {
            $values[] = $weightedNormalized[$a['alt_id']][$c['criteria_id']];
        }
        
        if ($c['attribute'] == 'benefit') {
            $idealPositive[$c['criteria_id']] = max($values);
            $idealNegative[$c['criteria_id']] = min($values);
        } else { // cost
            $idealPositive[$c['criteria_id']] = min($values);
            $idealNegative[$c['criteria_id']] = max($values);
        }
    }
    
    // 8. Hitung jarak ke solusi ideal
    $distances = [];
    foreach ($alternatives as $a) {
        $dPlus = 0;
        $dMinus = 0;
        
        foreach ($criteria as $c) {
            $value = $weightedNormalized[$a['alt_id']][$c['criteria_id']];
            $dPlus += pow($value - $idealPositive[$c['criteria_id']], 2);
            $dMinus += pow($value - $idealNegative[$c['criteria_id']], 2);
        }
        
        $distances[$a['alt_id']] = [
            'alt_name' => $a['alt_name'],
            'd_plus' => sqrt($dPlus),
            'd_minus' => sqrt($dMinus)
        ];
    }
    
    // 9. Hitung nilai preferensi
    $preferences = [];
    foreach ($alternatives as $a) {
        $dPlus = $distances[$a['alt_id']]['d_plus'];
        $dMinus = $distances[$a['alt_id']]['d_minus'];
        $total = $dPlus + $dMinus;
        
        $preferences[$a['alt_id']] = [
            'alt_name' => $a['alt_name'],
            'd_plus' => $dPlus,
            'd_minus' => $dMinus,
            'preference_value' => $total > 0 ? ($dMinus / $total) : 0
        ];
    }
    
    // 10. Urutkan berdasarkan nilai preferensi
    uasort($preferences, function($a, $b) {
        return $b['preference_value'] <=> $a['preference_value'];
    });
    
    // 11. Berikan ranking
    $rank = 1;
    $results = [];
    foreach ($preferences as $alt_id => $preference) {
        $results[] = [
            'alt_id' => $alt_id,
            'alt_name' => $preference['alt_name'],
            'd_plus' => $preference['d_plus'],
            'd_minus' => $preference['d_minus'],
            'preference_value' => $preference['preference_value'],
            'rank_number' => $rank++
        ];
    }
    
    return $results;
}

// Fungsi untuk menyimpan hasil TOPSIS ke database
function saveTOPSISResults($conn, $user_id) {
    $results = calculateTOPSIS($conn, $user_id);
    
    if ($results === false) {
        return false;
    }
    
    // Simpan hasil ke tabel topsis_results
    foreach ($results as $result) {
        // Cek apakah sudah ada data untuk alternatif ini
        $query = "SELECT result_id FROM topsis_results WHERE alt_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $result['alt_id']);
        $stmt->execute();
        $checkResult = $stmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            // Update
            $query = "UPDATE topsis_results SET d_plus = ?, d_minus = ?, preference_value = ?, rank_number = ?, computed_at = NOW() WHERE alt_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('dddii', 
                $result['d_plus'], 
                $result['d_minus'], 
                $result['preference_value'], 
                $result['rank_number'],
                $result['alt_id']
            );
        } else {
            // Insert
            $query = "INSERT INTO topsis_results (alt_id, d_plus, d_minus, preference_value, rank_number) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('idddi', 
                $result['alt_id'],
                $result['d_plus'], 
                $result['d_minus'], 
                $result['preference_value'], 
                $result['rank_number']
            );
        }
        
        $stmt->execute();
    }
    
    return true;
}

// Fungsi untuk mendapatkan hasil TOPSIS dari database
function getTOPSISResults($conn) {
    $query = "SELECT tr.*, a.alt_name 
              FROM topsis_results tr
              JOIN alternatives a ON tr.alt_id = a.alt_id
              ORDER BY tr.rank_number ASC";
    
    $result = $conn->query($query);
    $results = [];
    
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
    
    return $results;
}
