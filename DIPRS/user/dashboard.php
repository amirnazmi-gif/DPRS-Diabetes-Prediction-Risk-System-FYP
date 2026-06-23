<?php

require_once 'controller/dashboard_controller.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPRS - User Portal Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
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
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($short_name); ?>&background=0072ff&color=fff" alt="profile" class="sidebar-profile-image">
                        <span class="login-status online"></span>
                    </div>
                    <div class="nav-profile-text">
                        <span class="sidebar-profile-name mb-2" title="<?php echo htmlspecialchars($full_name); ?>">
                            <?php echo htmlspecialchars($short_name); ?>
                        </span>
                        <span class="text-secondary text-small">User</span>
                    </div>
                </li>
                
                <li class="nav-item active">
                    <a class="nav-link" href="dashboard.php">
                        <span class="menu-title">Home Dashboard</span>
                        <i class="fa-solid fa-house menu-icon"></i>
                    </a>
                </li>
                <li class="nav-item">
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
            <nav class="navbar">
                <div class="navbar-menu-wrapper">
                                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($short_name); ?>&background=0072ff&color=fff" alt="profile" class="navbar-profile-avatar">
                                <span class="nav-profile-name">@<?php echo htmlspecialchars($user_data['Username']); ?></span>
                </div>
            </nav>

            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title">
                        <span class="page-title-icon bg-gradient-primary text-white me-2"><i class="fa-solid fa-home"></i></span> 
                        Welcome, <?php echo htmlspecialchars($name_parts[0]); ?>!
                    </h3>
                </div>

                <div class="row row-flex-wrapper">
                    <div class="col-md-6 stretch-card">
                        <div class="card <?php echo $risk_color_class; ?> text-white card-equal-height">
                            <div class="card-body card-risk-display">
                                <h4 class="font-weight-normal mb-3">Latest Risk Status <i class="fa-solid <?php echo $risk_icon; ?> float-right" style="opacity: 0.8; font-size: 2rem;"></i></h4>
                                <h2><?php echo $latest_risk; ?></h2>
                                <p>Based on your latest diagnostic assessment evaluation profile</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 stretch-card">
                        <div class="card bg-white card-equal-height card-action-gateway">
                            <div class="card-body d-flex flex-column justify-content-center align-items-start card-action-gateway-body">
                                <h4 class="card-title text-dark mb-3">Want to analyze your health parameters today?</h4>
                                <p class="text-muted mb-4">Input your non-invasive daily behavioral log configurations to allow our integrated predictive framework to resolve metrics promptly.</p>
                                <button class="btn btn-diprs-primary mt-auto">
                                    <a href="predict.php">   
                                        <i class="fa-solid fa-play me-2"></i> Start Risk Diagnostics Test
                                    </a>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4 row-advisory-wrapper">
                    <div class="col-12 stretch-card">
                        <div class="card card-equal-height">
                            <div class="card-body card-advisory-body">
                                <h4 class="card-title mb-3"><i class="fa-solid fa-lightbulb text-warning me-2"></i> Health Advisory Insights Today</h4>
                                <p class="text-muted mb-0">
                                    <?php echo nl2br(htmlspecialchars($health_info_text)); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="../admin/js/script.js"></script>
</body>
</html>

<?php

$conn->close();
?>