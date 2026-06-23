<?php
session_start();

// Phase 1: Security Access Control Validation
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
$current_user_id = $_SESSION['user_id']; 

require_once '../db_config.php';

// Phase 2: Patient Profile Data Ingestion
$query_user = "SELECT FullName, Username FROM user WHERE UserID = '$current_user_id'";
$result_user = $conn->query($query_user);
$user_data = ($result_user->num_rows > 0) ? $result_user->fetch_assoc() : ['FullName' => 'Pengguna', 'Username' => 'user'];

// Dynamic string processing to create optimized sidebar display name
$full_name = $user_data['FullName'];
$name_parts = explode(' ', $full_name);
$short_name = $name_parts[0]; 
if (isset($name_parts[1]) && strlen($name_parts[1]) > 2) {
    $short_name .= ' ' . $name_parts[1]; 
}