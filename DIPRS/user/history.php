<?php
require_once 'controller/history_controller.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPRS - Result History</title>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/style.css"> 
    <link rel="stylesheet" href="css/history.css"> 
</head>
<body>
    <div class="container-scroller">
        
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-brand-wrapper">
                <h2 class="brand-logo"><i><img src="../img/logo.jpg" alt="Logo"></i></h2>
            </div>
            <ul class="nav">
                <li class="nav-profile">
                    <div class="nav-profile-image">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($short_name); ?>&background=0072ff&color=fff" alt="profile" class="sidebar-profile-image">
                    </div>
                    <div class="nav-profile-text">
                        <span class="sidebar-profile-name mb-2" title="<?php echo htmlspecialchars($full_name); ?>"><?php echo htmlspecialchars($short_name); ?></span>
                        <span class="text-secondary text-small">User</span>
                    </div>
                </li>
                <li class="nav-item"><a class="nav-link" href="dashboard.php"><span class="menu-title">Home Dashboard</span><i class="fa-solid fa-house menu-icon"></i></a></li>
                <li class="nav-item"><a class="nav-link" href="predict.php"><span class="menu-title">Diabetes Test</span><i class="fa-solid fa-stethoscope menu-icon"></i></a></li>
                <li class="nav-item active"><a class="nav-link" href="history.php"><span class="menu-title">Result History</span><i class="fa-solid fa-clock-rotate-left menu-icon"></i></a></li>
                <li class="nav-item"><a class="nav-link" href="feedback.php"><span class="menu-title">Send Feedbacks</span><i class="fa-solid fa-paper-plane menu-icon"></i></a></li>
                <li class="nav-item"><a class="nav-link" href="study_center.php"><span class="menu-title">Study Center</span><i class="fa-solid fa-book menu-icon"></i></a></li>
                <li class="nav-item"><a class="nav-link" href="../logout.php"><span class="menu-title text-danger" style="font-weight: 500;">Log Out</span><i class="fa-solid fa-power-off text-danger menu-icon"></i></a></li>
            </ul>
        </nav>

        <div class="main-panel">
        <div class="container-fluid page-body-wrapper">
            <nav class="navbar">
                <div class="navbar-menu-wrapper">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($short_name); ?>&background=0072ff&color=fff" alt="profile" class="navbar-profile-avatar">
                    <span class="nav-profile-name">@<?php echo htmlspecialchars($user_data['Username']); ?></span>
                </div>
            </nav>

            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title">
                        <span class="page-title-icon bg-gradient-primary text-white me-2"><i class="fa-solid fa-clock-rotate-left"></i></span> 
                        History of Diabetes Risk Prediction Results
                    </h3>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4 grid-margin stretch-card mb-3 mb-md-0">
                        <div class="card stat-card bg-gradient-total">
                            <div class="d-flex justify-content-between align-items-center">
                                <div><h6>Total Tests</h6><h3><?php echo $total_tests; ?></h3></div>
                                <i class="fa-solid fa-file-waveform" style="font-size: 2.5rem; opacity: 0.5;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 grid-margin stretch-card mb-3 mb-md-0">
                        <div class="card stat-card bg-gradient-high">
                            <div class="d-flex justify-content-between align-items-center">
                                <div><h6>High Risk Counts</h6><h3><?php echo $total_high; ?></h3></div>
                                <i class="fa-solid fa-triangle-exclamation" style="font-size: 2.5rem; opacity: 0.5;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 grid-margin stretch-card mb-3 mb-md-0">
                        <div class="card stat-card bg-gradient-low">
                            <div class="d-flex justify-content-between align-items-center">
                                <div><h6>Low Risk Counts</h6><h3><?php echo $total_low; ?></h3></div>
                                <i class="fa-solid fa-shield-heart" style="font-size: 2.5rem; opacity: 0.5;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card" style="box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-radius: 10px;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h4 class="card-title mb-0">Detailed History</h4>
                                    <button onclick="window.print()" class="btn btn-sm text-dark" style="background: #f8f9fa; border: 1px solid #ddd; padding: 8px 15px; border-radius: 5px;">
                                        <i class="fa-solid fa-print me-1"></i> Print PDF Report
                                    </button>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table" style="width: 100%; border-collapse: separate; border-spacing: 0 8px;">
                                        <thead>
                                            <tr>
                                                <th style="width: 12%;">Test ID</th>
                                                <th style="width: 23%;">Date & Time</th>
                                                <th style="width: 25%;">Risk Level (Click to View Inputs)</th>
                                                <th style="width: 40%;">Action / Lifestyle Advice</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($result_history->num_rows > 0) {
                                                $count = $total_tests; 
                                                while($row = $result_history->fetch_assoc()) {
                                                    $date = (!empty($row['TarikhFormat'])) ? $row['TarikhFormat'] : "-";
                                                    $risk = $row['RiskResult'];
                                                    
                                                    // Map attributes safely into parameters
                                                    $gender_text = ($row['Gender'] == 1) ? 'Male' : 'Female';
                                                    $smk_text = ($row['smoking'] == 1) ? 'Yes' : 'No';
                                                    $alc_text = ($row['Alcohol'] == 1) ? 'Yes' : 'No';
                                                    $fam_text = ($row['FamilyHistory'] == 1) ? 'Yes' : 'No';
                                                    
                                                    // Blood Pressure Status Map
                                                    $bp_text = 'Normal';
                                                    if($row['BloodPressure'] == 1) $bp_text = 'High Blood Pressure';
                                                    if($row['BloodPressure'] == 2) $bp_text = 'Unknown / No Checkup';

                                                    // Cholesterol Status Map
                                                    $ch_text = 'Normal';
                                                    if($row['Cholesterol'] == 1) $ch_text = 'High Cholesterol';
                                                    if($row['Cholesterol'] == 2) $ch_text = 'Unknown / No Checkup';
                                                    
                                                    if ($risk == 'High Risk' || $risk == 'High') {
                                                        $badge = "<span class='badge-high view-details-btn' style='cursor:pointer;' ";
                                                        $row_class = "row-high-risk";
                                                        $advice = "Reduce intake of sugary foods, increase physical activity to at least 30 minutes daily, and consider undergoing further medical examinations.";
                                                    } else {
                                                        $badge = "<span class='badge-low view-details-btn' style='cursor:pointer;' ";
                                                        $row_class = "row-low-risk";
                                                        $advice = "Congratulations! Keep up the good work with your active lifestyle and maintain a balanced diet.";
                                                    }
                                                    
                                                    // Inject all metrics securely as HTML5 dataset array references
                                                    $badge .= "data-id='#" . str_pad($count, 4, '0', STR_PAD_LEFT) . "' ";
                                                    $badge .= "data-risk='".htmlspecialchars($risk)."' ";
                                                    $badge .= "data-age='{$row['Age']}' ";
                                                    $badge .= "data-gender='{$gender_text}' ";
                                                    $badge .= "data-height='{$row['Height']} cm' ";
                                                    $badge .= "data-weight='{$row['weight']} kg' ";
                                                    $badge .= "data-steps='{$row['DailyStep']} steps' ";
                                                    $badge .= "data-sleep='{$row['SleepHour']} hours' ";
                                                    $badge .= "data-water='{$row['WaterIntake']} L' ";
                                                    $badge .= "data-calories='{$row['Calories']} Kcal' ";
                                                    $badge .= "data-hr='{$row['RestingHR']} BPM' ";
                                                    $badge .= "data-smoking='{$smk_text}' ";
                                                    $badge .= "data-alcohol='{$alc_text}' ";
                                                    $badge .= "data-family='{$fam_text}' ";
                                                    $badge .= "data-bp='{$bp_text}' ";
                                                    $badge .= "data-cholesterol='{$ch_text}'>";
                                                    
                                                    $badge .= ($risk == 'High Risk' || $risk == 'High') ? "<i class='fa-solid fa-triangle-exclamation me-1'></i> High Risk</span>" : "<i class='fa-solid fa-shield-check me-1'></i> Low Risk</span>";
                                                    
                                                    echo "<tr class='$row_class'>";
                                                    echo "<td class='text-muted font-weight-bold'>#" . str_pad($count, 4, '0', STR_PAD_LEFT) . "</td>";
                                                    echo "<td style='font-size: 0.9rem;'><strong>" . $date . "</strong></td>";
                                                    echo "<td>" . $badge . "</td>";
                                                    echo "<td><p class='advice-text'>" . $advice . "</p></td>";
                                                    echo "</tr>";
                                                    
                                                    $count--;
                                                }
                                            } else {
                                                echo "<tr><td colspan='4' style='text-align: center; padding: 40px; color: #9c9fa6;'><i class='fa-solid fa-file-medical' style='font-size: 2.5rem; margin-bottom: 15px; display: block;'></i> you have no prediction records.</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="detailsModal" class="history-custom-modal">
        <div class="history-modal-content">
            <div class="history-modal-header">
                <h5><i class="fa-solid fa-file-medical-chart me-2"></i> Patient Lifestyle Inputs <span id="modalTestId" style="color: #0072ff;"></span></h5>
                <span class="history-close-modal">&times;</span>
            </div>
            <div class="history-modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="info-table">
                            <tr><td><i class="fa-solid fa-cake-candles icon-blue"></i> Age</td><td id="m-age"></td></tr>
                            <tr><td><i class="fa-solid fa-venus-mars icon-blue"></i> Gender</td><td id="m-gender"></td></tr>
                            <tr><td><i class="fa-solid fa-ruler-vertical icon-blue"></i> Height</td><td id="m-height"></td></tr>
                            <tr><td><i class="fa-solid fa-weight-scale icon-blue"></i> Weight</td><td id="m-weight"></td></tr>
                            <tr><td><i class="fa-solid fa-shoe-prints icon-blue"></i> Daily Steps</td><td id="m-steps"></td></tr>
                            <tr><td><i class="fa-solid fa-bed icon-blue"></i> Sleep Duration</td><td id="m-sleep"></td></tr>
                            <tr><td><i class="fa-solid fa-glass-water icon-blue"></i> Water Intake</td><td id="m-water"></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="info-table">
                            <tr><td><i class="fa-solid fa-utensils icon-blue"></i> Calories</td><td id="m-calories"></td></tr>
                            <tr><td><i class="fa-solid fa-heart-pulse icon-blue"></i> Resting Heart Rate</td><td id="m-hr"></td></tr>
                            <tr><td><i class="fa-solid fa-smoking icon-blue"></i> Smoking Habitation</td><td id="m-smoking"></td></tr>
                            <tr><td><i class="fa-solid fa-wine-glass icon-blue"></i> Alcohol Consumption</td><td id="m-alcohol"></td></tr>
                            <tr><td><i class="fa-solid fa-dna icon-blue"></i> Family History</td><td id="m-family"></td></tr>
                            <tr><td><i class="fa-solid fa-droplet icon-blue"></i> Blood Pressure</td><td id="m-bp"></td></tr>
                            <tr><td><i class="fa-solid fa-prescription-bottle icon-blue"></i> Cholesterol Status</td><td id="m-cholesterol"></td></tr>
                        </table>
                    </div>
                </div>
                <div class="modal-risk-footer mt-4 text-center">
                    <h5>Result Diagnosed: <span id="modalRiskBadge"></span></h5>
                </div>
            </div>
        </div>
    </div>

    <script src="js/history_details.js"></script>
</body>
</html>