<?php

require_once 'controller/study_controller.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPRS - Patient Portal Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/style.css"> 
    <link rel="stylesheet" href="css/study.css"> 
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
                
                <li class="nav-item">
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
                <li class="nav-item active">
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
                        <span class="page-title-icon bg-gradient-primary text-white me-2"><i class="fa-solid fa-book"></i></span> 
                        Study Center-Know Your Diabetes Better
                    </h3>
                </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex align-items-center mb-3">
                    <div>
                        <h4 class="title-header mb-4">Diabetes Symptoms</h4>
                        <small class="text-muted">Blurry Vision</small>
                    </div>
                </div>
                    
                <div class="media-wrapper">
                    <iframe src="https://www.youtube.com/embed/D-8gViuAwRE?si=3pwRlpcNHDmSBuLg" 
                            title="Diabetes Symptoms" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                </div>
                
                <div class="mt-3 card-info-text">
                    <p class="m-0 text-muted">
                        <i class="fa-solid fa-circle-info me-1"></i> 
                       This video explains how diabetes can affect your vision, causing blurriness due to high blood sugar levels damaging the blood vessels in the retina. Learn about symptoms, prevention, and management tips to protect your eyesight.
                </div>
            </div>
        </div>

                <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex align-items-center mb-3">
                    <div>
                        <h4 class="title-header mb-4">Diabetes Symptoms</h4>
                        <small class="text-muted">Slow Healing Sores</small>
                    </div>
                </div>
                    
                <div class="media-wrapper">
                    <iframe src="https://www.youtube.com/embed/nAjcc5VUWc8?si=y2ollTzQ5lyUlZzt" 
                            title="Diabetes Symptoms" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                </div>
                
                <div class="mt-3 card-info-text">
                    <p class="m-0 text-muted">
                        <i class="fa-solid fa-circle-info me-1"></i> 
                        This video explains how diabetes can affect wound healing, leading to slow-healing sores. Learn about the underlying causes and management strategies.
                    </p>
                </div>
            </div>
        </div>

                <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex align-items-center mb-3">
                    <div>
                        <h4 class="title-header mb-4">Diabetes Symptoms</h4>
                        <small class="text-muted">Excessive Thirst</small>
                    </div>
                </div>
                    
                <div class="media-wrapper">
                    <iframe src="https://www.youtube.com/embed/eeWFRgcr3Xw?si=iB8FPFqntlqf0bPm" 
                            title="Diabetes Symptoms" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                </div>
                
                <div class="mt-3 card-info-text">
                    <p class="m-0 text-muted">
                        <i class="fa-solid fa-circle-info me-1"></i> 
                        This video explains how diabetes can cause excessive thirst, a common early symptom. Learn about the underlying mechanisms and how to manage this condition.
                    </p>
                </div>
            </div>
        </div>

                <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex align-items-center mb-3">
                    <div>
                        <h4 class="title-header mb-4">Diabetes Symptoms</h4>
                        <small class="text-muted">Unexplained Weight Loss</small>
                    </div>
                </div>
                    
                <div class="media-wrapper">
                    <iframe src="https://www.youtube.com/embed/uxX-YQ6GiAs?si=ErK6fwyBQnHpEkki" 
                            title="Diabetes Symptoms" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                </div>
                
                <div class="mt-3 card-info-text">
                    <p class="m-0 text-muted">
                        <i class="fa-solid fa-circle-info me-1"></i> 
                        This video explains how diabetes can lead to unexplained weight loss. Learn about the underlying causes and management strategies.
                    </p>
                </div>
            </div>
        </div>

                <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex align-items-center mb-3">
                    <div>
                        <h4 class="title-header mb-4">Diabetes Symptoms</h4>
                        <small class="text-muted">Constant Fatigue</small>
                    </div>
                </div>
                    
                <div class="media-wrapper">
                    <iframe src="https://www.youtube.com/embed/pQMYB0fwDM8?si=55y_BdQPjwgLcGKn" 
                            title="Diabetes Symptoms" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                </div>
                
                <div class="mt-3 card-info-text">
                    <p class="m-0 text-muted">
                        <i class="fa-solid fa-circle-info me-1"></i> 
                        This video explains how diabetes can cause constant fatigue. Learn about the underlying causes and management strategies.
                    </p>
                </div>
            </div>
        </div>

                <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex align-items-center mb-3">
                    <div>
                        <h4 class="title-header mb-4">Diabetes Symptoms</h4>
                        <small class="text-muted">Frequent Urination</small>
                    </div>
                </div>
                    
                <div class="media-wrapper">
                    <iframe src="https://www.youtube.com/embed/7mCN_UeWtzI?si=xgGTG457bG6IoL83" 
                            title="Diabetes Symptoms" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                </div>
                
                <div class="mt-3 card-info-text">
                    <p class="m-0 text-muted">
                        <i class="fa-solid fa-circle-info me-1"></i> 
                        This video explains how frequent urination can be an early symptom of diabetes, often accompanied by constant fatigue and excessive thirst.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex align-items-center mb-3">
                    <div>
                        <h4 class="title-header mb-4">Interactive Dataset Dashboard</h4>
                        <small class="text-muted">Dataset used to train the machine learning being visualize using PowerBI</small>
                    </div>
                </div>
                
                <div class="media-wrapper">
                    <iframe src="https://app.powerbi.com/view?r=eyJrIjoiZTY0N2E5MmMtYjI4Ni00ZjY3LWIyNjUtYTQ4NzlkNThlYjFkIiwidCI6ImVjMTdiZjZmLTFmZTItNGVmZi1hNzU5LTQ5NjQ0OWU5OWE1YiIsImMiOjEwfQ%3D%3D" 
                            title="Power BI Diabetes Analytics"
                            allowFullScreen="true">
                    </iframe>
                </div>
                
                <div class="mt-3 card-info-text">
                    <p class="m-0 text-muted">
                        <i class="fa-solid fa-chart-line me-1"></i> 
                        Phase <strong>PowerBI visualization</strong>. Explore interactive dashboards analyzing diabetes-related data, including trends, risk factors, and insights to better understand the condition and its impact on health.
                    </p>
                </div>
            </div>
        </div>

    </div>
    
</div>

</body>
</html>