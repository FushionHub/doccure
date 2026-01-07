<?php
// User Login Page
require_once __DIR__ . '/config.php';

// Redirect if already logged in
if (is_logged_in()) {
    $role = $_SESSION['user_role'] ?? 'patient';
    if ($role === 'admin') {
        redirect(APP_URL . '/admin/dashboard.php');
    } elseif ($role === 'doctor') {
        redirect(APP_URL . '/doctor-dashboard.php');
    } else {
        redirect(APP_URL . '/patient-dashboard.php');
    }
}

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } elseif (!validate_email($email)) {
        $error = 'Please enter a valid email address';
    } else {
        // Get user from database
        $sql = "SELECT id, first_name, last_name, email, password_hash, role, is_verified 
                FROM users WHERE email = ?";
        $result = db_query($sql, [$email], 's');
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password_hash'])) {
                // Check if account is verified
                if (!$user['is_verified']) {
                    $error = 'Your account is not verified. Please contact support.';
                } else {
                    // Set session variables
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                    $_SESSION['user_email'] = $user['email'];
                    
                    // Update last login
                    $update_sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
                    db_query($update_sql, [$user['id']], 'i');
                    
                    // Log activity
                    $log_sql = "INSERT INTO activity_log (user_id, action, ip_address) VALUES (?, 'user_login', ?)";
                    db_insert($log_sql, [$user['id'], $_SERVER['REMOTE_ADDR'] ?? 'unknown'], 'is');
                    
                    // Redirect based on role
                    if ($user['role'] === 'admin') {
                        redirect(APP_URL . '/admin/dashboard.php');
                    } elseif ($user['role'] === 'doctor') {
                        redirect(APP_URL . '/doctor-dashboard.php');
                    } else {
                        redirect(APP_URL . '/patient-dashboard.php');
                    }
                }
            } else {
                $error = 'Invalid email or password';
                
                // Log failed attempt
                $log_sql = "INSERT INTO activity_log (user_id, action, ip_address) VALUES (NULL, 'failed_login', ?)";
                db_insert($log_sql, [$_SERVER['REMOTE_ADDR'] ?? 'unknown'], 's');
            }
        } else {
            $error = 'Invalid email or password';
        }
    }
}

$page_title = "Login";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title><?= esc($page_title) ?> - <?= SITE_NAME ?></title>
    
    <!-- Favicon -->
    <link rel="icon" href="<?= asset('assets/img/favicon.png') ?>">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= asset('assets/css/bootstrap.min.css') ?>">
    
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="<?= asset('assets/plugins/fontawesome/css/fontawesome.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/plugins/fontawesome/css/all.min.css') ?>">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body class="account-page">

    <!-- Main Wrapper -->
    <div class="main-wrapper">
    
        <!-- Header -->
        <?php include __DIR__ . '/includes/nav.php'; ?>
        <!-- /Header -->
        
        <!-- Page Content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                    
                        <!-- Login Tab Content -->
                        <div class="account-content">
                            <div class="row align-items-center justify-content-center">
                                <div class="col-md-7 col-lg-6 login-left">
                                    <img src="<?= asset('assets/img/login-banner.png') ?>" class="img-fluid" alt="Doccure Login">
                                </div>
                                <div class="col-md-12 col-lg-6 login-right">
                                    <div class="login-header">
                                        <h3>Login <span>Doccure</span></h3>
                                    </div>
                                    
                                    <?php if ($error): ?>
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <?= esc($error) ?>
                                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($success): ?>
                                    <div class="alert alert-success alert-dismissible fade show">
                                        <?= esc($success) ?>
                                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <form method="POST" action="">
                                        <div class="form-group form-focus">
                                            <input type="email" name="email" class="form-control floating" 
                                                   value="<?= esc($_POST['email'] ?? '') ?>" required>
                                            <label class="focus-label">Email</label>
                                        </div>
                                        <div class="form-group form-focus">
                                            <input type="password" name="password" class="form-control floating" id="password-input" required style="padding-right: 40px;">
                                            <label class="focus-label">Password</label>
                                            <button type="button" class="btn-toggle-password" aria-label="Show password" onclick="togglePassword('password-input', this)" style="position: absolute; right: 10px; top: 12px; background: none; border: none; cursor: pointer; color: #666; z-index: 10;">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="text-right">
                                            <a class="forgot-link" href="<?= APP_URL ?>/forgot-password.php">Forgot Password?</a>
                                        </div>
                                        <button class="btn btn-primary btn-block btn-lg login-btn" type="submit">Login</button>
                                        
                                        <div class="login-or">
                                            <span class="or-line"></span>
                                            <span class="span-or">or</span>
                                        </div>
                                        
                                        <div class="row form-row social-login">
                                            <div class="col-4">
                                                <a href="<?= APP_URL ?>/oauth.php?provider=google" class="btn btn-google btn-block">
                                                    <i class="fab fa-google mr-1"></i> Google
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="<?= APP_URL ?>/oauth.php?provider=linkedin" class="btn btn-linkedin btn-block" style="background:#0077b5; color:white;">
                                                    <i class="fab fa-linkedin-in mr-1"></i> LinkedIn
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="<?= APP_URL ?>/oauth.php?provider=apple" class="btn btn-dark btn-block">
                                                    <i class="fab fa-apple mr-1"></i> Apple
                                                </a>
                                            </div>
                                        </div>
                                        
                                        <div class="text-center dont-have">
                                            Don't have an account? <a href="<?= APP_URL ?>/register.php">Register</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- /Login Tab Content -->
                        
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Content -->
        
        <!-- Footer -->
        <?php include __DIR__ . '/includes/footer.php'; ?>
        <!-- /Footer -->
        
    </div>
    <!-- /Main Wrapper -->
    
    <!-- jQuery -->
    <script src="<?= asset('assets/js/jquery-3.2.1.min.js') ?>"></script>
    
    <!-- Bootstrap Core JS -->
    <script src="<?= asset('assets/js/popper.min.js') ?>"></script>
    <script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>
    
    <!-- Custom JS -->
    <script src="<?= asset('assets/js/script.js') ?>"></script>
    <script src="<?= asset('assets/js/palette.js') ?>"></script>
    
</body>
</html>