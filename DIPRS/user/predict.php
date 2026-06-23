<?php
require_once '../user/controller/predict_controller.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPRS - Diabetes Risk Prediction</title>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/style.css"> 
    <link rel="stylesheet" href="css/predict.css"> 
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
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($short_name); ?>&background=0072ff&color=fff" alt="profile" class="sidebar-profile-image">
                    </div>
                    <div class="nav-profile-text">
                        <span class="sidebar-profile-name mb-2" title="<?php echo htmlspecialchars($full_name); ?>">
                            <?php echo htmlspecialchars($short_name); ?>
                        </span>
                        <span class="text-secondary text-small">User</span>
                    </div>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">
                        <span class="menu-title">Home Dashboard</span>
                        <i class="fa-solid fa-house menu-icon"></i>
                    </a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="predict.php">
                        <span class="menu-title">Diabetes Test</span>
                        <i class="fa-solid fa-stethoscope menu-icon"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="history.php">
                        <span class="menu-title">Result History</span>
                        <i class="fa-solid fa-clock-rotate-left menu-icon"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="feedback.php">
                        <span class="menu-title">Send Feedbacks</span>
                        <i class="fa-solid fa-paper-plane menu-icon"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="study_center.php">
                        <span class="menu-title">Study Center</span>
                        <i class="fa-solid fa-book menu-icon"></i>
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
                        <span class="page-title-icon bg-gradient-primary text-white me-2"><i class="fa-solid fa-stethoscope"></i></span> 
                        Diabetes Risk Prediction Test
                    </h3>
                </div>

                <div class="row">
                    <div class="col-12 col-xl-11 grid-margin stretch-card mx-auto">
                        <div class="card card-predict-wrapper">
                            <div class="card-body card-predict-body">
                                
                                <?php if ($error_msg != ""): ?>
                                    <div class="alert alert-danger alert-container-danger">
                                        <i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo $error_msg; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($prediction_success): ?>
                                    <?php 
                                        $card_class = ($final_risk == 'High Risk') ? 'result-card-high' : 'result-card-low';
                                        $icon_class = ($final_risk == 'High Risk') ? 'fa-triangle-exclamation' : 'fa-shield-check';
                                    ?>
                                    <div class="<?php echo $card_class; ?>">
                                        <h4 class="mb-2">Prediction Result:</h4>
                                        <h1 class="mb-0 font-weight-bold"><i class="fa-solid <?php echo $icon_class; ?> me-2"></i> <?php echo $final_risk; ?></h1>
                                        <p class="mt-2 mb-0 font-weight-medium text-dark">Your Diabetes Risk percentage is: <?php echo $probability; ?>%</p>
                                        <p class="mt-3 mb-0 text-dark">This evaluation has been recorded into your operational Risk History tracking repository.</p>
                                    </div>
                                <?php else: ?>
                                    <h4 class="card-title text-center mb-2">Lifestyle Assessment Form</h4>
                                    <p class="text-muted text-center mb-5">Our advanced ensemble framework analyzes the physical and behavioral attributes mapped below to execute real-time diabetes risk diagnostics.</p>
                                <?php endif; ?>
                                
                                <form action="predict.php" method="POST">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Age (Years)</label>
                                            <div class="input-wrapper-relative">
                                                <input type="number" name="age" class="form-control" placeholder="Example: 25" required min="1" max="120">
                                                <i class="fa-solid fa-calendar-days input-icon"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Gender</label>
                                            <div class="input-wrapper-relative">
                                                <select name="gender" class="form-select" required>
                                                    <option value="" disabled selected>Select Gender</option>
                                                    <option value="1">Male</option>
                                                    <option value="0">Female</option>
                                                </select>
                                                <i class="fa-solid fa-venus-mars input-icon"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Weight (kg)</label>
                                            <div class="input-wrapper-relative">
                                                <input type="number" step="0.1" name="weight" class="form-control" placeholder="Example: 65.5" required min="1">
                                                <i class="fa-solid fa-weight-hanging input-icon"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Height (cm)</label>
                                            <div class="input-wrapper-relative">
                                                <input type="number" name="height" class="form-control" placeholder="Example: 165" required min="1">
                                                <i class="fa-solid fa-ruler-vertical input-icon"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Daily Physical Activity (Steps Count)</label>
                                            <div class="input-wrapper-relative">
                                                <input type="number" name="daily_steps" class="form-control" placeholder="Example: 8000" required min="0">
                                                <i class="fa-solid fa-shoe-prints input-icon"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Sleep Duration (Hours per day)</label>
                                            <div class="input-wrapper-relative">
                                                <input type="number" step="0.5" name="sleep_hours" class="form-control" placeholder="Example: 7.5" required min="0" max="24">
                                                <i class="fa-solid fa-bed input-icon"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Hydration Tracking (Water Intake in Liters)</label>
                                            <div class="input-wrapper-relative">
                                                <input type="number" step="0.1" name="water_intake_l" class="form-control" placeholder="Example: 2.5" required min="0">
                                                <i class="fa-solid fa-glass-water input-icon"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Dietary Log (Calories Consumed Kcal)</label>
                                            <div class="input-wrapper-relative">
                                                <input type="number" name="calories_consumed" class="form-control" placeholder="Example: 2200" required min="0">
                                                <i class="fa-solid fa-utensils input-icon"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Resting Heart Rate (BPM)</label>
                                            <div class="input-wrapper-relative">
                                                <input type="number" name="resting_hr" class="form-control" placeholder="Example: 72" required min="30" max="200">
                                                <i class="fa-solid fa-heart-pulse input-icon"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Smoking Habitation</label>
                                            <div class="input-wrapper-relative">
                                                <select name="smoker" class="form-select" required>
                                                    <option value="" disabled selected>Select</option>
                                                    <option value="1">Yes (Active Smoker)</option>
                                                    <option value="0">No (Non-Smoker)</option>
                                                </select>
                                                <i class="fa-solid fa-smoking input-icon"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Alcohol Consumption</label>
                                            <div class="input-wrapper-relative">
                                                <select name="alcohol" class="form-select" required>
                                                    <option value="" disabled selected>Select</option>
                                                    <option value="1">Yes (Consumes Alcohol)</option>
                                                    <option value="0">No (Abstinent)</option>
                                                </select>
                                                <i class="fa-solid fa-wine-glass input-icon"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Family Genetic History (Diabetes)</label>
                                            <div class="input-wrapper-relative">
                                                <select name="family_history" class="form-select" required>
                                                    <option value="" disabled selected>Select</option>
                                                    <option value="1">Yes (Family History Exists)</option>
                                                    <option value="0">No (No Genetic History)</option>
                                                </select>
                                                <i class="fa-solid fa-users input-icon"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Hypertension Status (High Blood Pressure)</label>
                                            <div class="input-wrapper-relative">
                                                <select name="high_blood_pressure" class="form-select" required>
                                                    <option value="" disabled selected>Select Status</option>
                                                    <option value="0">Normal (Healthy Range)</option>
                                                    <option value="1">High (Diagnosed Hypertension)</option>
                                                    <option value="2">Unknown (Never Checked / Unsure)</option>
                                                </select>
                                                <i class="fa-solid fa-heart-circle-exclamation input-icon"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Hypercholesterolemia Status (High Cholesterol)</label>
                                            <div class="input-wrapper-relative">
                                                <select name="high_cholesterol" class="form-select" required>
                                                    <option value="" disabled selected>Select Status</option>
                                                    <option value="0">Normal (Healthy Range)</option>
                                                    <option value="1">High (Diagnosed High Cholesterol)</option>
                                                    <option value="2">Unknown (Never Checked / Unsure)</option>
                                                </select>
                                                <i class="fa-solid fa-droplet input-icon"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-center mt-4">
                                        <button type="submit" name="submit_predict" class="btn-predict">
                                            <i class="fa-solid fa-brain"></i> 
                                            <span>Analyze Risk Structure</span>
                                        </button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="../user/js/script.js"></script>
</body>
</html>