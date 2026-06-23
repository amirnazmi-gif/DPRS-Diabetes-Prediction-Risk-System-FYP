<?php
session_start();

$current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1; 

require_once '../db_config.php';
// ==========================================
// FUNGSI: SIMPAN MAKLUM BALAS KE DATABASE
// ==========================================
if (isset($_POST['submit_feedback'])) {
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    // Guna fungsi NOW() SQL untuk simpan tarikh & masa semasa ke dalam column SentAt
    $insert_query = "INSERT INTO feedback (UserID, Message, SentAt) VALUES ('$current_user_id', '$message', NOW())";
    
    if ($conn->query($insert_query) === TRUE) {
        echo "<script>alert('Thank you! Your feedback has been received.'); window.location.href='feedback.php';</script>";
    } else {
        echo "<script>alert('Error submitting feedback: " . $conn->error . "');</script>";
    }
}

// AMBIL DATA PESAKIT (Untuk Sidebar & Navbar)
$query_user = "SELECT FullName, Username FROM user WHERE UserID = '$current_user_id'";
$result_user = $conn->query($query_user);
$user_data = ($result_user->num_rows > 0) ? $result_user->fetch_assoc() : ['FullName' => 'Pengguna', 'Username' => 'user'];

$full_name = $user_data['FullName'];
$name_parts = explode(' ', $full_name);
$short_name = $name_parts[0] . (isset($name_parts[1]) && strlen($name_parts[1]) > 2 ? ' ' . $name_parts[1] : '');

// AMBIL SEJARAH MAKLUM BALAS PESAKIT INI
$query_history = "SELECT Message, SentAt FROM feedback WHERE UserID = '$current_user_id' ORDER BY SentAt DESC";
$result_history = $conn->query($query_history);
