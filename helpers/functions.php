<?php
// Fungsi untuk mengecek apakah user sudah login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fungsi untuk mengecek role user
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

// Fungsi untuk redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Fungsi untuk menampilkan alert
function setAlert($type, $message) {
    $_SESSION['alert'] = [
        'type' => $type,
        'message' => $message
    ];
}

// Fungsi untuk menampilkan alert
function showAlert() {
    if (isset($_SESSION['alert'])) {
        $type = $_SESSION['alert']['type'];
        $message = $_SESSION['alert']['message'];
        
        $alertClass = '';
        if ($type == 'success') {
            $alertClass = 'alert-success';
        } elseif ($type == 'error') {
            $alertClass = 'alert-danger';
        } elseif ($type == 'warning') {
            $alertClass = 'alert-warning';
        } else {
            $alertClass = 'alert-info';
        }
        
        echo '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">
                ' . $message . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
        
        unset($_SESSION['alert']);
    }
}

// Fungsi untuk format tanggal
function formatDate($date) {
    return date('d-m-Y H:i:s', strtotime($date));
}

// Fungsi untuk mendapatkan nama role
function getRoleName($role) {
    $roles = [
        'dm1' => 'Kepala Dinas Pariwisata',
        'dm2' => 'Manager Dinas Pariwisata',
        'dm3' => 'Petugas Dinas Pariwisata',
        'admin' => 'Administrator'
    ];
    return isset($roles[$role]) ? $roles[$role] : $role;
}

// Fungsi untuk mengecek apakah semua DM sudah selesai penilaian
function checkAllDMDone($conn) {
    $query = "SELECT dm1_done, dm2_done, dm3_done FROM settings WHERE id = 1";
    $result = $conn->query($query);
    if ($result && $row = $result->fetch_assoc()) {
        return ($row['dm1_done'] == 1 && $row['dm2_done'] == 1 && $row['dm3_done'] == 1);
    }
    return false;
}

// Fungsi untuk mengupdate status DM
function updateDMStatus($conn, $dm, $status) {
    $dm_field = $dm . '_done';
    $query = "UPDATE settings SET $dm_field = ? WHERE id = 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $status);
    return $stmt->execute();
}

// Fungsi untuk mendapatkan status DM
function getDMStatus($conn, $dm) {
    $dm_field = $dm . '_done';
    $query = "SELECT $dm_field FROM settings WHERE id = 1";
    $result = $conn->query($query);
    if ($result && $row = $result->fetch_assoc()) {
        return $row[$dm_field];
    }
    return 0;
}

// Fungsi untuk reset semua status DM
function resetAllDMStatus($conn) {
    $query = "UPDATE settings SET dm1_done = 0, dm2_done = 0, dm3_done = 0 WHERE id = 1";
    return $conn->query($query);
}

// Fungsi untuk pagination
function paginate($totalRows, $perPage, $currentPage) {
    $totalPages = ceil($totalRows / $perPage);
    $offset = ($currentPage - 1) * $perPage;
    
    return [
        'totalPages' => $totalPages,
        'currentPage' => $currentPage,
        'offset' => $offset,
        'perPage' => $perPage
    ];
}
?>
