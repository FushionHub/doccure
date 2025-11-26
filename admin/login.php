<?php
// Admin Login
require_once __DIR__ . '/../config.php';

// Redirect if already logged in as admin
if (is_logged_in() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
    redirect(APP_URL . '/admin/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } else {
        // Get user from database
        $sql = "SELECT id, first_name, last_name, email, password_hash, role, is_verified 
                FROM users WHERE email = ? AND role = 'admin'";
        $result = db_query($sql, [$email], 's');
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password_hash'])) {
                // Check if verified
                if (!$user['is_verified']) {
                    $error = 'Your account is not verified. Please contact support.';
                } else {
                    // Set session
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                    
                    // Update last login
                    $update_sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
                    db_query($update_sql, [$user['id']], 'i');
                    
                    // Log activity
                    $log_sql = "INSERT INTO activity_log (user_id, action, ip_address) VALUES (?, 'admin_login', ?)";
                    db_insert($log_sql, [$user['id'], $_SERVER['REMOTE_ADDR'] ?? 'unknown'], 'is');
                    
                    redirect(APP_URL . '/admin/dashboard.php');
                }
            } else {
                $error = 'Invalid email or password';
                
                // Log failed attempt
                $log_sql = "INSERT INTO activity_log (user_id, action, ip_address) VALUES (NULL, 'failed_admin_login', ?)";
                db_insert($log_sql, [$_SERVER['REMOTE_ADDR'] ?? 'unknown'], 's');
            }
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Admin Login - <?= SITE_NAME ?></title>
    
    <link rel="shortcut icon" type="image/x-icon" href="<?= APP_URL ?>/admin/assets/img/favicon.png">
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/style.css">
</head>
<body>

<div class="main-wrapper login-body">
    <div class="login-wrapper">
        <div class="container">
            <div class="loginbox">
                <div class="login-left">
                    <img class="img-fluid" src="<?= APP_URL ?>/assets/img/logo.png" alt="Logo">
                </div>
                <div class="login-right">
                    <div class="login-right-wrap">
                        <h1>Admin Login</h1>
                        <p class="account-subtitle">Access to admin dashboard</p>
                        
                        <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <?= esc($error) ?>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="form-group">
                                <input class="form-control" type="email" name="email" placeholder="Email" required>
                            </div>
                            <div class="form-group">
                                <input class="form-control" type="password" name="password" placeholder="Password" required>
                            </div>
                            <div class="form-group">
                                <button class="btn btn-primary btn-block" type="submit">Login</button>
                            </div>
                        </form>
                        
                        <div class="text-center forgotpass">
                            <a href="<?= APP_URL ?>/admin/forgot-password.php">Forgot Password?</a>
                        </div>
                        
                        <div class="text-center dont-have">
                            <a href="<?= APP_URL ?>/index.php">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= APP_URL ?>/admin/assets/js/jquery-3.2.1.min.js"></script>
<script src="<?= APP_URL ?>/admin/assets/js/popper.min.js"></script>
<script src="<?= APP_URL ?>/admin/assets/js/bootstrap.min.js"></script>
<script src="<?= APP_URL ?>/admin/assets/js/script.js"></script>

</body>
</html>