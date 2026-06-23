<?php

include_once $_SERVER['DOCUMENT_ROOT'] . '/DIPRS/db_config.php'; 

// Set header supaya browser tahu ini adalah fail CSV yang perlu didownload
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=DIPRS_Dataset_Export_' . date('Y-m-d') . '.csv');

// Buka sistem output PHP untuk menulis fail
$output = fopen('php://output', 'w');

// 1. Tulis nama-nama lajur (Header) dalam fail CSV kau (18 Attributes)
fputcsv($output, [
    'History ID', 'User ID', 'Age', 'Gender', 'Height (cm)', 'Weight (kg)', 
    'Daily Steps', 'Sleep Hours', 'Water (L)', 'Calories (Kcal)', 'Smoking', 
    'Alcohol', 'Family History', 'Blood Pressure', 'Cholesterol', 'Resting HR', 
    'Risk Result', 'Sent At'
]);

// 2. Ambil KESEMUA data tanpa LIMIT dari database
$query = "SELECT HistoryID, UserID, Age, Gender, Height, weight, DailyStep, SleepHour, 
                 WaterIntake, Calories, smoking, Alcohol, FamilyHistory, BloodPressure, 
                 Cholesterol, RestingHR, RiskResult, SentAt 
          FROM ResultHistory 
          ORDER BY SentAt DESC";

$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        
        // Pemetaan data mentah (0/1) kepada teks yang mudah dibaca dalam Excel/CSV
        $gender_text = ($row['Gender'] == 1) ? 'Male' : 'Female';
        $smk_text    = ($row['smoking'] == 1) ? 'Yes' : 'No';
        $alc_text    = ($row['Alcohol'] == 1) ? 'Yes' : 'No';
        $fam_text    = ($row['FamilyHistory'] == 1) ? 'Yes' : 'No';
        
        $bp_text = 'Normal';
        if($row['BloodPressure'] == 1) $bp_text = 'High';
        if($row['BloodPressure'] == 2) $bp_text = 'Unknown';
        
        $ch_text = 'Normal';
        if($row['Cholesterol'] == 1) $ch_text = 'High';
        if($row['Cholesterol'] == 2) $ch_text = 'Unknown';

        // Susun semula data sebaris demi sebaris mengikut susunan Header di atas
        fputcsv($output, [
            '#' . $row['HistoryID'],
            $row['UserID'],
            $row['Age'],
            $gender_text,
            $row['Height'],
            $row['weight'],
            $row['DailyStep'],
            $row['SleepHour'],
            $row['WaterIntake'],
            $row['Calories'],
            $smk_text,
            $alc_text,
            $fam_text,
            $bp_text,
            $ch_text,
            $row['RestingHR'],
            $row['RiskResult'],
            $row['SentAt']
        ]);
    }
}

// Tutup fail stream
fclose($output);
exit();
?>