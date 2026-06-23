<?php
require_once 'controller/feedback_controller.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPRS - Send Patient Feedbacks</title>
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
                <li class="nav-item active">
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
                        <span class="page-title-icon bg-gradient-primary text-white me-2"><i class="fa-solid fa-paper-plane"></i></span> 
                        Share your experience with us!
                    </h3>
                </div>

                <div class="row">
                    
                    <div class="col-md-5 grid-margin stretch-card">
                        <div class="card card-feedback-wrapper">
                            <div class="card-body">
                                <h4 class="card-title mb-4"><i class="fa-solid fa-pen-to-square text-info me-2"></i> Write Your Message</h4>
                                <p class="text-muted card-feedback-desc">Any suggestions, complaints, or technical issues can be directed directly to the system administrator.</p>

                                <form action="feedback.php" method="POST">
                                    <div class="form-group form-group-block">
                                        <textarea name="message" class="form-control textarea-custom" rows="6" placeholder="Type your feedback here..." required></textarea>
                                    </div>
                                    <button type="submit" name="submit_feedback" class="btn text-white btn-diprs-primary btn-disp-block btn-diprs-submit">
                                        <i class="fa-solid fa-paper-plane me-2"></i> Send Feedback
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-7 grid-margin stretch-card">
                        <div class="card card-feedback-wrapper">
                            <div class="card-body">
                                <h4 class="card-title mb-4"><i class="fa-solid fa-clock-rotate-left text-warning me-2"></i> Feedback History</h4>
                                
                                <div class="table-responsive table-scroll-container">
                                    <table class="table table-hover table-feedback-history">
                                        <thead>
                                            <tr>
                                                <th class="col-date">Date & Time</th>
                                                <th class="col-msg">Sent Message</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($result_history->num_rows > 0) {
                                                while($row = $result_history->fetch_assoc()) {
                                                    // Parse system timestamps into standardized visual reporting configurations
                                                    $formatted_date = date('d M Y, h:i A', strtotime($row['SentAt']));
                                                    echo "<tr>";
                                                    echo "<td class='text-muted date-render'>" . $formatted_date . "</td>";
                                                    echo "<td>" . nl2br(htmlspecialchars($row['Message'])) . "</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='2' style='text-align: center; padding: 30px; color: #9c9fa6;'><i class='fa-regular fa-comment-dots' style='font-size: 2rem; margin-bottom: 10px; display: block;'></i>No feedback history found.</td></tr>";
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

    <script src="../user/js/script.js"></script>
</body>
</html>

<?php
// Terminate system transaction pipeline gracefully
$conn->close();
?>