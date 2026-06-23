<?php
require_once '../db_config.php';


// ==========================================
// OPERASI 1: DELETE USER REKOD
// ==========================================
if (isset($_GET['delete_id'])) {
    $del_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $delete_query = "DELETE FROM User WHERE UserID='$del_id'";
    
    if ($conn->query($delete_query) === TRUE) {
        echo "<script>alert('Rekod pengguna berjaya dipadam!'); window.location.href='user_management.php';</script>";
    }
    exit();
}

// ==========================================
// OPERASI 2: TOGGLE STATUS (ACTIVE / INACTIVE)
// ==========================================
if (isset($_GET['toggle_id']) && isset($_GET['current_status'])) {
    $user_id = mysqli_real_escape_string($conn, $_GET['toggle_id']);
    $current = mysqli_real_escape_string($conn, $_GET['current_status']);
    
    $new_status = ($current == 'Active') ? 'Inactive' : 'Active';
    
    $update_status = "UPDATE User SET Status='$new_status' WHERE UserID='$user_id'";
    if ($conn->query($update_status) === TRUE) {
        echo "<script>window.location.href='user_management.php';</script>";
    }
    exit();
}

// ==========================================
// DATA EXTRACTION ENGINE
// ==========================================
$query = "SELECT UserID, FullName, Username, Email, Status FROM User ORDER BY UserID DESC"; 
$result = $conn->query($query);
$total_users = $result ? $result->num_rows : 0;