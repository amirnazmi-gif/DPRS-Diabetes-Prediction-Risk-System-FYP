<?php
// Hubungkan ke fail konfigurasi database utama kau
require_once '../db_config.php';

// 1. Dapatkan jumlah keseluruhan rekod maklum balas
$total_feedback = 0;
$count_query = "SELECT COUNT(*) as total FROM Feedback";
$count_result = $conn->query($count_query);

if ($count_result) {
    $count_row = $count_result->fetch_assoc();
    $total_feedback = $count_row['total'];
}

// 2. Ambil senarai maklum balas berserta profil nama pengguna
// Menggunakan LEFT JOIN untuk mengelakkan ralat jika akaun pengguna dipadam
$query = "SELECT f.SentAt, f.Message, u.FullName 
          FROM Feedback f 
          LEFT JOIN User u ON f.UserID = u.UserID 
          ORDER BY f.SentAt DESC";

$result = $conn->query($query);