<?php
// Memanggil pengawal pemprosesan data maklum balas (SQL Logics)
require_once 'controller/feedback_controller.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPRS - Inbound User Feedbacks</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/style.css">      
    <link rel="stylesheet" href="css/feedback.css">  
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
                <li class="nav-item"><a class="nav-link" href="dashboard.php"><span class="menu-title">Dashboard</span><i class="fa-solid fa-house menu-icon"></i></a></li>
                <li class="nav-item"><a class="nav-link" href="user_management.php"><span class="menu-title">User Management</span><i class="fa-solid fa-users menu-icon"></i></a></li>
                <li class="nav-item active"><a class="nav-link" href="feedback.php"><span class="menu-title">Feedback</span><i class="fa-solid fa-comment menu-icon"></i></a></li>
                <li class="nav-item"><a class="nav-link" href="manage_info.php"><span class="menu-title">Health Info</span><i class="fa-solid fa-coffee menu-icon"></i></a></li>
                  <li class="nav-item"><a class="nav-link" href="../logout.php"><span class="menu-title text-danger" style="font-weight: 500;">Log Out</span><i class="fa-solid fa-power-off text-danger menu-icon"></i>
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
                        <span class="page-title-icon bg-gradient-primary text-white me-2"><i class="fa-solid fa-comment"></i></span> 
                        User Feedbacks
                        <span class="volume-badge">
                            Total Volume: <?php echo $total_feedback; ?>
                        </span>
                    </h3>
                </div>

                <div class="row">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card feedback-card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Feedback Inbox</h4>
                                
                                <div class="table-responsive">
                                    <table class="table table-hover feedback-table">
                                        <thead>
                                            <tr>
                                                <th>Date & Time</th>
                                                <th>User</th>
                                                <th>Message / Question</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($result && $result->num_rows > 0) {
                                                while($row = $result->fetch_assoc()) {
                                                    $formatted_date = date('d M Y, h:i A', strtotime($row['SentAt']));
                                                    $user_name = $row['FullName'] ? htmlspecialchars($row['FullName'], ENT_QUOTES, 'UTF-8') : "<i class='text-muted'>User Account Purged</i>";
                                                    
                                                    $short_msg = strlen($row['Message']) > 40 ? substr($row['Message'], 0, 40) . "..." : $row['Message'];
                                                    $full_msg = htmlspecialchars(addslashes($row['Message']), ENT_QUOTES, 'UTF-8'); 
                                                    $js_safe_name = strip_tags($user_name);
                                                    ?>
                                                    <tr>
                                                        <td class="text-muted date-column"><?php echo $formatted_date; ?></td>
                                                        <td class="username-column"><?php echo $user_name; ?></td>
                                                        <td class="text-muted"><?php echo htmlspecialchars($short_msg, ENT_QUOTES, 'UTF-8'); ?></td>
                                                        <td class="text-center"><span class="badge-received">Received</span></td>
                                                        <td class="text-center">
                                                            <a href="#" 
                                                               onclick="openMessageModal('<?php echo $js_safe_name; ?>', '<?php echo $formatted_date; ?>', '<?php echo $full_msg; ?>')" 
                                                               class="btn btn-sm text-info btn-view-action" 
                                                               title="Read Full Content">
                                                                <i class="fa-solid fa-eye me-1"></i> View
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            } else {
                                                ?>
                                                <tr>
                                                    <td colspan="5" class="empty-state-row">
                                                        <i class="fa-solid fa-inbox"></i>
                                                        Inbound repository clear. No active records submitted.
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

    <div id="messageModal" class="custom-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h5><i class="fa-solid fa-envelope-open-text text-info me-2"></i> Message Analytics Record</h5>
                <span class="close-modal" onclick="closeMessageModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="modal-sender-wrapper">
                    <p><strong class="text-primary">Sender Profile:</strong> <span id="modalSender"></span></p>
                    <p class="modal-timestamp"><i class="fa-regular fa-clock"></i> <span id="modalDate"></span></p>
                </div>
                <div>
                    <strong class="modal-message-title">Message Descriptors:</strong>
                    <div id="modalText" class="modal-message-bubble"></div>
                </div>
                <div class="modal-footer-actions">
                    <button onclick="closeMessageModal()" class="btn-dismiss-modal">Dismiss</button>
                </div>
            </div>
        </div>
    </div>

    <script src="js/feedback.js"></script>
</body>
</html>