
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPRS - Login</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>DPRS</h2>
                <p>Sign in to your account</p>
            </div>
            
            <?php
            // Kalau ada mesej ralat dari process_login.php
            if (isset($_SESSION['error_msg'])) {
                echo '<div style="background-color: #ffe4e6; color: #e11d48; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 0.9rem;">';
                echo $_SESSION['error_msg'];
                echo '</div>';
                // Padam mesej lepas dipaparkan supaya tak lekat
                unset($_SESSION['error_msg']);
            }
            // Kalau ada mesej berjaya (contoh: lepas register)
            if (isset($_SESSION['success_msg'])) {
                echo '<div style="background-color: #d1fae5; color: #059669; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 0.9rem;">';
                echo $_SESSION['success_msg'];
                echo '</div>';
                unset($_SESSION['success_msg']);
            }
            ?>
            
            <form class="login-form" id="loginForm" action="process_login.php" method="POST">
                
                <div class="form-group">
                    <div class="input-wrapper">
                        <select name="role" id="role" required style="width: 100%; background: transparent; color: white; border: none; outline: none; padding: 10px 0;">
                            <option value="user" style="color: black;">Patient / User</option>
                            <option value="admin" style="color: black;">Administrator</option>
                        </select>
                        <span class="focus-border"></span>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" id="username" name="username" required>
                        <label for="username">Username</label>
                        <span class="focus-border"></span>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper password-wrapper">
                        <input type="password" id="password" name="password" required>
                        <label for="password">Password</label>
                        <button type="button" class="password-toggle" id="passwordToggle">
                            <span class="eye-icon"></span>
                        </button>
                        <span class="focus-border"></span>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-wrapper">
                        <input type="checkbox" id="remember" name="remember">
                        <span class="checkbox-label">
                    </label>
                </div>

                <button type="submit" name="login_btn" class="login-btn btn">
                    <span class="btn-text">Sign In</span>
                </button>
            </form>

            <div class="signup-link">
                <p>Don't have an account? <a href="register.php">Sign up</a></p> </div>
        </div>
    </div>

    <script src="js/login.js"></script>
</body>
</html>