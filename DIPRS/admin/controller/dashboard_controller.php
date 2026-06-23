<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Sila log masuk terlebih dahulu!'); window.location.href='../login.php';</script>";
    exit(); // Stop baca kod kat bawah terus!
}

 if ($_SESSION['role'] != 'admin') {
     header("Location: ../login.php");
     exit();
}

require_once '../db_config.php';


$total_user = 0;
$user_query = "SELECT COUNT(*) as total FROM User";
$user_result = $conn->query($user_query);
if ($user_result) {
    $user_row = $user_result->fetch_assoc();
    $total_user = $user_row['total'];
}

$total_high = 0;
$high_query = "SELECT COUNT(*) as total FROM ResultHistory WHERE RiskResult = 'High Risk' OR RiskResult = 'High'";
$high_result = $conn->query($high_query);
if ($high_result) {
    $high_row = $high_result->fetch_assoc();
    $total_high = $high_row['total'];
}

$total_low = 0;
$low_query = "SELECT COUNT(*) as total FROM ResultHistory WHERE RiskResult = 'Low Risk' OR RiskResult = 'Low'";
$low_result = $conn->query($low_query);
if ($low_result) {
    $low_row = $low_result->fetch_assoc();
    $total_low = $low_row['total'];
}


// ==========================================
//chart data preparation for dashboard visualizations
// ==========================================


$age_groups = ['18-29', '30-49', '50-64', '65+'];
$age_high_data = [0, 0, 0, 0];
$age_low_data = [0, 0, 0, 0];

$age_query = "SELECT Age, RiskResult FROM ResultHistory";
$age_result = $conn->query($age_query);
if ($age_result) {
    while ($row = $age_result->fetch_assoc()) {
        $age = intval($row['Age']);
        $risk = $row['RiskResult'];
        
        
        if ($age >= 18 && $age <= 29) { $idx = 0; }
        elseif ($age >= 30 && $age <= 49) { $idx = 1; }
        elseif ($age >= 50 && $age <= 64) { $idx = 2; }
        elseif ($age >= 65) { $idx = 3; }
        else { continue; }
        
        if ($risk == 'High Risk' || $risk == 'High') { $age_high_data[$idx]++; }
        else { $age_low_data[$idx]++; }
    }
}


$risk_ratio_data = [$total_high, $total_low];

$bp_categories = ['Normal', 'High (Tinggi)'];
$bp_high_risk = [0, 0];
$bp_low_risk = [0, 0];

// ===================================================================================
// chart data preparation for Blood Pressure vs Diabetes Risk Correlation (Data Understanding Phase)
// ===================================================================================
$bp_categories = ['Normal', 'High BP'];
$bp_high_risk = [0, 0]; 
$bp_low_risk = [0, 0];

$bp_query = "SELECT BloodPressure, RiskResult FROM ResultHistory";
$bp_result = $conn->query($bp_query);
if ($bp_result) {
    while ($row = $bp_result->fetch_assoc()) {
        $bp = $row['BloodPressure'];
        $risk = $row['RiskResult'];
        
       
        $idx = ($bp == 1) ? 1 : 0;
        
        if ($risk == 'High Risk' || $risk == 'High') { 
            $bp_high_risk[$idx]++; 
        } else { 
            $bp_low_risk[$idx]++; 
        }
    }
}

// ===================================================================================
// chart data preparation for Cholesterol vs Diabetes Risk Correlation (Data Understanding Phase)
// ===================================================================================
$chol_categories = ['Normal', 'High Cholesterol'];
$chol_high_risk = [0, 0]; // Isytihar kat atas siap-siap
$chol_low_risk = [0, 0];

$chol_query = "SELECT Cholesterol, RiskResult FROM ResultHistory";
$chol_result = $conn->query($chol_query);
if ($chol_result) {
    while ($row = $chol_result->fetch_assoc()) {
        $chol = $row['Cholesterol'];
        $risk = $row['RiskResult'];
        
        $idx = ($chol == 1) ? 1 : 0;
        
        if ($risk == 'High Risk' || $risk == 'High') { 
            $chol_high_risk[$idx]++; 
        } else { 
            $chol_low_risk[$idx]++; 
        }
    }
}

$sleep_labels = ['<6 Jam', '6-8 Jam', '>8 Jam'];
$sleep_high = [0, 0, 0];
$sleep_low = [0, 0, 0];
$sleep_query = "SELECT SleepHour, RiskResult FROM ResultHistory";
$sleep_result = $conn->query($sleep_query);
if ($sleep_result) {
    while ($row = $sleep_result->fetch_assoc()) {
        $hours = intval($row['SleepHour']);
        $risk = $row['RiskResult'];
        
        if ($hours < 6) { $idx = 0; }
        elseif ($hours >= 6 && $hours <= 8) { $idx = 1; }
        else { $idx = 2; }
        
        if ($risk == 'High Risk' || $risk == 'High') { $sleep_high[$idx]++; }
        else { $sleep_low[$idx]++; }
    }
}

$months_labels = [];
$monthly_cases = [];
$chronology_query = "SELECT DATE_FORMAT(SentAt, '%b %Y') as MonthYear, COUNT(*) as total 
                     FROM ResultHistory 
                     GROUP BY MonthYear 
                     ORDER BY MIN(SentAt) ASC LIMIT 6";
$chronology_result = $conn->query($chronology_query);
if ($chronology_result) {
    while ($row = $chronology_result->fetch_assoc()) {
        $months_labels[] = $row['MonthYear'];
        $monthly_cases[] = $row['total'];
    }
}

if(empty($months_labels)) {
    $months_labels = [date('b Y')];
    $monthly_cases = [0];
}

// ==========================================
// data retrieval for recent history table on dashboard
// ==========================================

$history_query = "SELECT HistoryID, UserID, Age, Gender, Height, weight, DailyStep, SleepHour, 
                         WaterIntake, Calories, smoking, Alcohol, FamilyHistory, BloodPressure, 
                         Cholesterol, RestingHR, RiskResult, SentAt 
                  FROM ResultHistory 
                  ORDER BY SentAt DESC 
                  LIMIT 5";

$history_result = $conn->query($history_query);


$conn->close();