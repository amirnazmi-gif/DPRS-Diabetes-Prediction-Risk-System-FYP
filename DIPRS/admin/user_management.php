<?php
// Memanggil pengawal pemprosesan logik pengguna (Modular Controller Pipeline)
require_once 'controller/user_management_controller.php';
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPRS - Pengurusan Pengguna</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/style.css">            
    <link rel="stylesheet" href="css/user_management.css">  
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
                <li class="nav-item active"><a class="nav-link" href="user_management.php"><span class="menu-title">User Management</span><i class="fa-solid fa-users menu-icon"></i></a></li>
                <li class="nav-item"><a class="nav-link" href="feedback.php"><span class="menu-title">Feedback</span><i class="fa-solid fa-comment menu-icon"></i></a></li>
                <li class="nav-item"><a class="nav-link" href="manage_info.php"><span class="menu-title">Health Info</span><i class="fa-solid fa-coffee menu-icon"></i></a></li>
                <li class="nav-item"><a class="nav-link" href="../logout.php"><span class="menu-title text-danger" style="font-weight: 500;">Log Out</span> <i class="fa-solid fa-power-off text-danger menu-icon"></i></a></li>
            </ul>
        </nav>

        <div class="main-panel">
            <nav class="navbar">
                <div class="navbar-menu-wrapper">
                    <button class="navbar-toggler" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button>
                    <ul class="navbar-nav navbar-nav-right">
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="profileDropdown">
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
                        <span class="page-title-icon bg-gradient-primary text-white me-2"><i class="fa-solid fa-users"></i></span> 
                        User Management
                        <span class="user-count-badge">Total: <?php echo $total_users; ?></span>
                    </h3>
                </div>

                <div class="row">
                    <div class="col-lg-12 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-4">
                                    <div class="search-container">
                                        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Cari nama atau username...">
                                    </div>
                                    <button onclick="window.print()" class="btn-print-report" title="Cetak Laporan">
                                        <i class="fa-solid fa-print"></i>
                                    </button>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-hover user-management-table" id="userTable">
                                        <thead>
                                            <tr>
                                                <th>User ID</th>
                                                <th>Full Name</th>
                                                <th>Username</th>
                                                <th>Email</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($result && $result->num_rows > 0) {
                                                while($row = $result->fetch_assoc()) {
                                                    $status = $row['Status'] ?? 'Active';
                                                    $badge_class = ($status == 'Active') ? 'badge-active' : 'badge-inactive';
                                                    $toggle_icon = ($status == 'Active') ? 'fa-toggle-on text-success' : 'fa-toggle-off text-secondary';
                                                    ?>
                                                    <tr>
                                                        <td>#<?php echo $row['UserID']; ?></td>
                                                        <td><?php echo htmlspecialchars($row['FullName'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                        <td>@<?php echo htmlspecialchars($row['Username'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                        <td><?php echo htmlspecialchars($row['Email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                        <td class="text-center">
                                                            <span class="<?php echo $badge_class; ?>"><?php echo $status; ?></span>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="action-button-hub">
                                                                <a href="user_management.php?toggle_id=<?php echo $row['UserID']; ?>&current_status=<?php echo $status; ?>" class="toggle-link" title="Tukar Status">
                                                                    <i class="fa-solid <?php echo $toggle_icon; ?>"></i>
                                                                </a>
                                                                <a href="user_management.php?delete_id=<?php echo $row['UserID']; ?>" onclick="return confirm('Padam user ini?');" class="text-danger" title="Padam Pengguna">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            } else {
                                                ?>
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted" style="padding: 30px;">
                                                        <i class="fa-solid fa-users-slash" style="font-size: 2rem; display:block; margin-bottom:10px;"></i>
                                                        Tiada rekod pengguna berdaftar ditemui dalam pangkalan data.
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

    <script src="js/user_management.js"></script>
</body>
</html>