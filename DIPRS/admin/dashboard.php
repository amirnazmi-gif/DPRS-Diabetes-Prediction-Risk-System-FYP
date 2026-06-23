<?php
require_once 'controller/dashboard_controller.php';
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPRS - Admin Dashboard</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
    
    <link rel="stylesheet" href="css/style.css">        
    <link rel="stylesheet" href="css/dashboard.css">    
</head>
<body>
    <div class="container-scroller">
        
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-brand-wrapper">
                <h2 class="brand-logo">
                    <i><img src="../img/logo.jpg" alt="Logo"></i>
                </h2>
            </div>
            <ul class="nav">
                <li class="nav-profile">
                    <div class="nav-profile-image">
                        <img src="https://ui-avatars.com/api/?name=Admin+DPRS&background=0072ff&color=fff" alt="profile">
                        <span class="login-status online"></span>
                    </div>
                    <div class="nav-profile-text">
                        <span class="font-weight-bold mb-2">Admin DPRS</span>
                        <span class="text-secondary text-small">System Manager</span>
                    </div>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="dashboard.php">
                        <span class="menu-title">Dashboard</span>
                        <i class="fa-solid fa-house menu-icon"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="user_management.php">
                        <span class="menu-title">User Management</span>
                        <i class="fa-solid fa-users menu-icon"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="feedback.php">
                        <span class="menu-title">Feedback</span>
                        <i class="fa-solid fa-comment menu-icon"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="manage_info.php">
                        <span class="menu-title">Health Info</span>
                        <i class="fa-solid fa-coffee menu-icon"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../logout.php">
                        <span class="menu-title text-danger" style="font-weight: 500;">Log Out</span>
                        <i class="fa-solid fa-power-off text-danger menu-icon"></i>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="main-panel">
            <nav class="navbar">
                <div class="navbar-menu-wrapper">
                    <button class="navbar-toggler" type="button" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button>
                    <ul class="navbar-nav navbar-nav-right">
                        <li class="nav-item nav-profile dropdown">
                            <a class="nav-link" href="#">
                                <img src="https://ui-avatars.com/api/?name=Admin+DPRS&background=0072ff&color=fff" alt="profile" style="width: 35px; border-radius: 50%;">
                                <span class="nav-profile-name">Admin DPRS</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class="fa-solid fa-house"></i>
                        </span> Main Dashboard
                    </h3>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4 grid-margin stretch-card mb-3 mb-md-0">
                        <div class="card stat-card bg-gradient-total">
                            <div class="d-flex justify-content-between align-items-center">
                                <div><h4>Total User</h4><h3><?php echo $total_user; ?></h3></div>
                                <i class="fa-solid fa-users" style="font-size: 2.5rem; opacity: 0.5;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 grid-margin stretch-card mb-3 mb-md-0">
                        <div class="card stat-card bg-gradient-high">
                            <div class="d-flex justify-content-between align-items-center">
                                <div><h4>High Risk Counts</h4><h3><?php echo $total_high; ?></h3></div>
                                <i class="fa-solid fa-triangle-exclamation" style="font-size: 2.5rem; opacity: 0.5;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 grid-margin stretch-card mb-3 mb-md-0">
                        <div class="card stat-card bg-gradient-low">
                            <div class="d-flex justify-content-between align-items-center">
                                <div><h4>Low Risk Counts</h4><h3><?php echo $total_low; ?></h3></div>
                                <i class="fa-solid fa-shield-heart" style="font-size: 2.5rem; opacity: 0.5;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card chart-grid-card">
                            <div class="card-body">
                                <h4 class="chart-title-header mb-4">
                                    <i class="fa-solid fa-chart-bar text-primary me-2"></i> Chart 1: Relation of Age Group vs Risk Level Distribution
                                </h4>
                                <div class="chart-container-box-large">
                                    <canvas id="ageRiskChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card chart-grid-card">
                            <div class="card-body">
                                <h4 class="chart-title-header mb-4">
                                    <i class="fa-solid fa-chart-pie text-danger me-2"></i> Chart 2: Risk Level Composition Ratio
                                </h4>
                                <div class="chart-container-box-large">
                                    <canvas id="riskRatioChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card chart-grid-card">
                            <div class="card-body">
                                <h4 class="chart-title-header mb-4">
                                    <i class="fa-solid fa-heart-pulse text-danger me-2"></i> Chart 3: Relation of Blood Pressure vs Diabetes Risk
                                </h4>
                                <div class="chart-container-box-normal">
                                    <canvas id="bpRiskChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card chart-grid-card">
                            <div class="card-body">
                                <h4 class="chart-title-header mb-4">
                                    <i class="fa-solid fa-droplet text-primary me-2"></i> Chart 4: Relation of Cholesterol Level vs Diabetes Risk
                                </h4>
                                <div class="chart-container-box-normal">
                                    <canvas id="cholRiskChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card chart-grid-card">
                            <div class="card-body">
                                <h4 class="chart-title-header mb-4">
                                    <i class="fa-solid fa-bed text-info me-2"></i> Chart 5: Impact of Sleep Duration on Diabetes Risk
                                </h4>
                                <div class="chart-container-box-normal">
                                    <canvas id="sleepHoursChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card chart-grid-card">
                            <div class="card-body">
                                <h4 class="chart-title-header mb-4">
                                    <i class="fa-solid fa-chart-line text-warning me-2"></i> Chart 6: Case Chronology of Imputation Growth in Screening Cases
                                </h4>
                                <div class="chart-container-box-normal">
                                    <canvas id="caseChronologyChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 grid-margin">
                        <div class="card dashboard-table-card">
                            <div class="card-body">
                                <h4 class="chart-title-header mb-4">
                                    <i class="fa-solid fa-table text-success me-2"></i> Table 1: Raw Dataset & Ensemble Model Imputation Results (18 Attributes)
                                </h4>
                                <div class="mb-3 text-right">
                                    <a href="controller/export_csv.php" class="btn btn-success">
                                            <i class="fa-solid fa-file-csv me-1"></i> Export Dataset to CSV
                                             </a>
                                </div>
                                <div class="table-responsive-excel">
                                    <table class="table dashboard-data-table">
                                        <thead>
                                            <tr>
                                                <th>History ID</th>
                                                <th>Patient ID</th>
                                                <th>Age</th>
                                                <th>Gender</th>
                                                <th>Height (cm)</th>
                                                <th>Weight (kg)</th>
                                                <th>Daily Steps</th>
                                                <th>Sleep (Hours)</th>
                                                <th>Water (L)</th>
                                                <th>Calories</th>
                                                <th>Smoking</th>
                                                <th>Alcohol</th>
                                                <th>Family Hist.</th>
                                                <th>Blood Press.</th>
                                                <th>Cholesterol</th>
                                                <th>Resting HR</th>
                                                <th class="text-center">Ensemble Result</th>
                                                <th>Evaluated At</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($history_result && $history_result->num_rows > 0) {
                                                while($row = $history_result->fetch_assoc()) {
                                                    
                                                    $hist_id   = "#" . $row['HistoryID'];
                                                    $pat_id    = "P-" . htmlspecialchars($row['UserID'], ENT_QUOTES, 'UTF-8');
                                                    $age       = htmlspecialchars($row['Age'], ENT_QUOTES, 'UTF-8');
                                                    
                                                  
                                                    $gender    = ($row['Gender'] == 1) ? 'Male' : 'Female';
                                                    $height    = htmlspecialchars($row['Height'], ENT_QUOTES, 'UTF-8');
                                                    $weight    = htmlspecialchars($row['weight'], ENT_QUOTES, 'UTF-8');
                                                    
                                                    
                                                    $steps     = number_format($row['DailyStep']);
                                                    $sleep     = htmlspecialchars($row['SleepHour'], ENT_QUOTES, 'UTF-8');
                                                    $water     = htmlspecialchars($row['WaterIntake'], ENT_QUOTES, 'UTF-8');
                                                    $calories  = number_format($row['Calories']);
                                                    
                            
                                                    $smoking   = ($row['smoking'] == 1) ? 'Yes' : 'No';
                                                    $alcohol   = ($row['Alcohol'] == 1) ? 'Yes' : 'No';
                                                    $family    = ($row['FamilyHistory'] == 1) ? 'Yes' : 'No';
                                                    
                                                    
                                                    $bp        = htmlspecialchars($row['BloodPressure'], ENT_QUOTES, 'UTF-8');
                                                    $chol      = htmlspecialchars($row['Cholesterol'], ENT_QUOTES, 'UTF-8');
                                                    $restinghr = htmlspecialchars($row['RestingHR'], ENT_QUOTES, 'UTF-8') . " bpm";
                                                    
                                                   
                                                    $risk_result = $row['RiskResult'];
                                                    if ($risk_result == 'High Risk' || $risk_result == 'High') {
                                                        $badge_class = 'badge-risk-high';
                                                        $display_text = 'High Risk';
                                                    } else {
                                                        $badge_class = 'badge-risk-low';
                                                        $display_text = 'Low Risk';
                                                    }
                                                    
                                                    $timestamp = date('Y-m-d H:i:s', strtotime($row['SentAt']));
                                                    ?>
                                                    <tr>
                                                        <td><strong><?php echo $hist_id; ?></strong></td>
                                                        <td><?php echo $pat_id; ?></td>
                                                        <td><?php echo $age; ?></td>
                                                        <td><?php echo $gender; ?></td>
                                                        <td><?php echo $height; ?></td>
                                                        <td><?php echo $weight; ?></td>
                                                        <td><?php echo $steps; ?></td>
                                                        <td><?php echo $sleep; ?></td>
                                                        <td><?php echo $water; ?></td>
                                                        <td><?php echo $calories; ?></td>
                                                        <td><?php echo $smoking; ?></td>
                                                        <td><?php echo $alcohol; ?></td>
                                                        <td><?php echo $family; ?></td>
                                                        <td><?php echo $bp; ?></td>
                                                        <td><?php echo $chol; ?></td>
                                                        <td><?php echo $restinghr; ?></td>
                                                        <td class="text-center">
                                                            <span class="<?php echo $badge_class; ?>"><?php echo $display_text; ?></span>
                                                        </td>
                                                        <td><?php echo $timestamp; ?></td>
                                                    </tr>
                                                    <?php
                                                }
                                            } else {
                                                ?>
                                                <tr>
                                                    <td colspan="18" class="text-center text-muted" style="padding: 25px;">
                                                        <i class="fa-solid fa-folder-open d-block mb-2" style="font-size: 1.8rem;"></i>
                                                        No database entries logged inside ResultHistory repository.
                                                    </td>
                                                </tr>
                                                <?php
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

    <script>
        const riskRatioRawData = <?php echo json_encode($risk_ratio_data); ?>;
        const ageHighRawData = <?php echo json_encode($age_high_data); ?>;
        const ageLowRawData = <?php echo json_encode($age_low_data); ?>;
        const bpHighRawData = <?php echo json_encode($bp_high_risk); ?>;
        const bpLowRawData = <?php echo json_encode($bp_low_risk); ?>;
        const cholHighRawData = <?php echo json_encode($chol_high_risk); ?>;
        const cholLowRawData = <?php echo json_encode($chol_low_risk); ?>;
        const sleepHighRawData = <?php echo json_encode($sleep_high); ?>;
        const sleepLowRawData = <?php echo json_encode($sleep_low); ?>;
        const chronologyLabels = <?php echo json_encode($months_labels); ?>;
        const chronologyRawData = <?php echo json_encode($monthly_cases); ?>;
    </script>
    
    <script src="js/dashboard.js"></script>
</body>
</html>