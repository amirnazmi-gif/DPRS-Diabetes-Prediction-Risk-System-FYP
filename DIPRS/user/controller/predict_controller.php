<?php
session_start();

// Ensure user authentication before accessing the assessment framework
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$current_user_id = $_SESSION['user_id']; 
require_once '../db_config.php';

// Initialize core application state variables
$prediction_success = false;
$final_risk = "";
$error_msg = "";
$probability = 0.0;

// Execute prediction pipeline upon form submission
if (isset($_POST['submit_predict'])) {
    
    // Phase 1: Anthropometric Data Processing (BMI Calculation)
    $weight_kg = floatval($_POST['weight']);
    $height_cm = floatval($_POST['height']);
    $height_m = $height_cm / 100; 
    
    // Mitigate division by zero logical exception
    if ($height_m > 0) {
        $calculated_bmi = $weight_kg / ($height_m * $height_m);
    } else {
        $calculated_bmi = 0;
    }
    $final_bmi = round($calculated_bmi, 1);

    /**
     * Phase 2: Payload Construction for Machine Learning Integration
     * Array mapped with all features combining primary lifestyle and non-invasive clinical proxies
     */
    $data_to_send = array(
        'gender'              => intval($_POST['gender']),
        'age'                 => intval($_POST['age']),
        'bmi'                 => $final_bmi,
        'sleep_hours'         => floatval($_POST['sleep_hours']),
        'daily_steps'         => intval($_POST['daily_steps']),
        'water_intake_l'      => floatval($_POST['water_intake_l']),
        'resting_hr'          => intval($_POST['resting_hr']),
        'calories_consumed'   => intval($_POST['calories_consumed']),
        'smoker'              => intval($_POST['smoker']),
        'alcohol'             => intval($_POST['alcohol']),
        'family_history'      => intval($_POST['family_history']),
        'high_blood_pressure' => intval($_POST['high_blood_pressure']), // Mapping: 0=Normal, 1=High, 2=Unknown
        'high_cholesterol'    => intval($_POST['high_cholesterol'])     // Mapping: 0=Normal, 1=High, 2=Unknown
    );

    // Serialize data into standardized JSON payload
    $payload = json_encode($data_to_send);

    // Phase 3: Synchronous Microservice Communication via PHP cURL
    $ch = curl_init('http://localhost:5000/predict');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

    $result = curl_exec($ch);
    
    // Exception handling for network connectivity and microservice down-times
    if(curl_errno($ch)){
        $error_msg = "Microservice Connection Failed. Please ensure the Python Web API is actively listening on Port 5000 (Command: python app.py).";
    } else {
        $response = json_decode($result, true);
        
        // Phase 4: API Response Validation and Database Transaction
        if (isset($response['status']) && $response['status'] == 'success') {
            $final_risk = $response['risk_level'];
            $probability = $response['probability'];
            $prediction_success = true;
            
            // ==========================================================================
            // PREPARED STATEMENT INSERT SYSTEM (SECURE & SINCRONIZED WITH NEW TABLE)
            // ==========================================================================
            // SentAt dikecualikan kerana database auto-generate current_timestamp()
            $sql_insert = "INSERT INTO `resulthistory` (
                `UserID`, `Age`, `Gender`, `Height`, `weight`, 
                `DailyStep`, `SleepHour`, `WaterIntake`, `Calories`, 
                `smoking`, `Alcohol`, `FamilyHistory`, `BloodPressure`, 
                `Cholesterol`, `RestingHR`, `RiskResult`
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $conn->prepare($sql_insert);
            
            if ($stmt) {
                // 'iiidddddiiiiiiis' -> Pemetaan jenis data (i = int, d = double/float, s = string)
                $stmt->bind_param(
                    "iiidddddiiiiiiis", 
                    $current_user_id,
                    $data_to_send['age'],
                    $data_to_send['gender'],
                    $height_cm,
                    $weight_kg,
                    $data_to_send['daily_steps'],
                    $data_to_send['sleep_hours'],
                    $data_to_send['water_intake_l'],
                    $data_to_send['calories_consumed'],
                    $data_to_send['smoker'],
                    $data_to_send['alcohol'],
                    $data_to_send['family_history'],
                    $data_to_send['high_blood_pressure'],
                    $data_to_send['high_cholesterol'],
                    $data_to_send['resting_hr'],
                    $final_risk
                );
                
                if (!$stmt->execute()) {
                    $error_msg = "Database Write Failure: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $error_msg = "SQL Generation Exception: " . $conn->error;
            }
            
        } else {
            $error_msg = "AI Engine Core Exception: " . (isset($response['message']) ? $response['message'] : "Unspecified runtime error.");
        }
    }
    curl_close($ch);
}

// Fetch authenticated patient context details for interface rendering
$query_user = "SELECT FullName, Username FROM user WHERE UserID = '$current_user_id'";
$result_user = $conn->query($query_user);
$user_data = ($result_user->num_rows > 0) ? $result_user->fetch_assoc() : ['FullName' => 'Pengguna', 'Username' => 'user'];

$full_name = $user_data['FullName'];
$name_parts = explode(' ', $full_name);
$short_name = $name_parts[0] . (isset($name_parts[1]) && strlen($name_parts[1]) > 2 ? ' ' . $name_parts[1] : '');
?>