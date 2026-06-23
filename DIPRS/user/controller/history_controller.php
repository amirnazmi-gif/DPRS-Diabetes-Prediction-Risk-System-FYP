<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1; 
require_once '../db_config.php';

// 1. DATA PETIKAN IDENTITI PESAKIT
$query_user = "SELECT FullName, Username FROM user WHERE UserID = '$current_user_id'";
$result_user = $conn->query($query_user);
$user_data = ($result_user->num_rows > 0) ? $result_user->fetch_assoc() : ['FullName' => 'Pengguna', 'Username' => 'user'];

$full_name = $user_data['FullName'];
$name_parts = explode(' ', $full_name);
$short_name = $name_parts[0] . (isset($name_parts[1]) && strlen($name_parts[1]) > 2 ? ' ' . $name_parts[1] : '');

// 2. AGREGASI STATISTIK ANALYTIKS KAD MINI
$query_stats = "SELECT RiskResult, COUNT(*) as total FROM resulthistory WHERE UserID = '$current_user_id' GROUP BY RiskResult";
$result_stats = $conn->query($query_stats);

$total_tests = 0;
$total_high = 0;
$total_low = 0;

while($row_stat = $result_stats->fetch_assoc()) {
    $total_tests += $row_stat['total'];
    if ($row_stat['RiskResult'] == 'High Risk' || $row_stat['RiskResult'] == 'High') {
        $total_high += $row_stat['total'];
    } else {
        $total_low += $row_stat['total'];
    }
}

// 3. AMBIL SEJARAH KEPUTUSAN LENGKAP BESERTA FORMAT TARIKH
$query_history = "SELECT *, DATE_FORMAT(SentAt, '%d %b %Y, %h:%i %p') as TarikhFormat FROM resulthistory WHERE UserID = '$current_user_id' ORDER BY SentAt DESC";
$result_history = $conn->query($query_history);
?>