<?php
require_once 'controller/manage_info_controller.php';
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPRS - Pengurusan Info Kesihatan</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/style.css">            
    <link rel="stylesheet" href="css/manage_info.css">      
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
                    </div>
                    <div class="nav-profile-text">
                        <span class="font-weight-bold mb-2">Admin DPRS</span>
                        <span class="text-secondary text-small">System Manager</span>
                    </div>
                </li>
                <li class="nav-item"><a class="nav-link" href="dashboard.php"><span class="menu-title">Dashboard</span><i class="fa-solid fa-house menu-icon"></i></a></li>
                <li class="nav-item"><a class="nav-link" href="user_management.php"><span class="menu-title">User Management</span><i class="fa-solid fa-users menu-icon"></i></a></li>
                <li class="nav-item"><a class="nav-link" href="feedback.php"><span class="menu-title">Feedback</span><i class="fa-solid fa-comment menu-icon"></i></a></li>
                <li class="nav-item active"><a class="nav-link" href="manage_info.php"><span class="menu-title">Health Info</span><i class="fa-solid fa-coffee menu-icon"></i></a></li>
                <li class="nav-item"><a class="nav-link" href="../logout.php"><span class="menu-title text-danger" style="font-weight: 500;">Log Out</span> <i class="fa-solid fa-power-off text-danger menu-icon"></i></a></li>
            </ul>
        </nav>

        <div class="main-panel">
            <nav class="navbar">
                <div class="navbar-menu-wrapper">
                    <button class="navbar-toggler" type="button" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button>
                </div>
            </nav>

            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title">
                        <span class="page-title-icon bg-gradient-primary text-white me-2"><i class="fa-solid fa-circle-info"></i></span> 
                        Health Information Management
                    </h3>
                </div>

                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <nav class="card info-management-card">
                            <div class="card-body">
                                <h4 class="card-title mb-2"><i class="fa-solid fa-pen-to-square text-info me-2"></i> update user dashboard</h4>
                                <p class="text-muted mb-4 info-timestamp-text">text will be updated on: <strong><?php echo $last_update; ?></strong></p>
                                
                                <form action="manage_info.php" method="POST">
                                    <div class="form-group mb-4">
                                        <textarea name="health_info" class="info-textarea" rows="6" required><?php echo htmlspecialchars($current_info, ENT_QUOTES, 'UTF-8'); ?></textarea>
                                    </div>
                                    <button type="submit" name="update_info_btn" class="btn text-white btn-save-gradient">
                                        <i class="fa-solid fa-floppy-disk me-2"></i> Save Changes
                                    </button>
                                </form>
                            </div>
                        </nav>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>