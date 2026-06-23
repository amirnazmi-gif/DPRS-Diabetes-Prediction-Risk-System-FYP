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

// Phase 3: Fetch Historical Diagnostic Analytics (Latest Entry)
$query_history = "SELECT RiskResult FROM resulthistory WHERE UserID = '$current_user_id' ORDER BY HistoryID DESC LIMIT 1"; 
$result_history = $conn->query($query_history);

// Default runtime interface configurations for baseline users
$latest_risk = "No test taken yet";
$risk_color_class = "bg-gradient-info"; 
$risk_icon = "fa-clipboard-question";

if ($result_history->num_rows > 0) {
    $row = $result_history->fetch_assoc();
    $latest_risk = $row['RiskResult'];
    
    // Deterministic conditional UI layout branch mapping based on prediction results
    if ($latest_risk == 'High Risk' || $latest_risk == 'High') {
        $risk_color_class = "bg-gradient-danger"; 
        $risk_icon = "fa-triangle-exclamation";
    } else {
        $risk_color_class = "bg-gradient-success"; 
        $risk_icon = "fa-shield-heart";
    }
}

// Phase 4: Educational Micro-Content Management Service
$query_info = "SELECT info_text FROM health_info WHERE id = 1";
$result_info = $conn->query($query_info);
$health_info_text = ($result_info->num_rows > 0) ? $result_info->fetch_assoc()['info_text'] : "No clinical advisory insights updated for deployment today.";
