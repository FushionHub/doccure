<?php
// User Registration Page
require_once __DIR__ . '/config.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect(APP_URL . '/index.php');
}

$error = '';
$success = '';

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize_input($_POST['first_name'] ?? '');
    $last_name = sanitize_input($_POST['last_name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = sanitize_input($_POST['role'] ?? 'patient');
    
    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = 'All fields are required';
    } elseif (!validate_email($email)) {
        $error = 'Please enter a valid email address';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        // Check if email already exists
        $check_sql = "SELECT id FROM users WHERE email = ?";
        $check_result = db_query($check_sql, [$email], 's');
        
        if ($check_result && $check_result->num_rows > 0) {
            $error = 'Email address already registered';
        } else {
            // Hash password
            $password_hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            
            // Insert user
            $insert_sql = "INSERT INTO users (first_name, last_name, email, password_hash, role, is_verified, created_at) 
                          VALUES (?, ?, ?, ?, ?, 1, NOW())";
            $user_id = db_insert($insert_sql, [
                $first_name,
                $last_name,
                $email,
                $password_hash,
                $role
            ], 'sssss');
            
            if ($user_id) {
                // Log activity
                $log_sql = "INSERT INTO activity_log (user_id, action, ip_address) VALUES (?, 'user_registration', ?)";
                db_insert($log_sql, [$user_id, $_SERVER['REMOTE_ADDR'] ?? 'unknown'], 'is');
                
                // Auto login
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_role'] = $role;
                $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                $_SESSION['user_email'] = $email;
                
                // Redirect based on role
                if ($role === 'doctor') {
                    redirect(APP_URL . '/doctor-dashboard.php');
                } else {
                    redirect(APP_URL . '/patient-dashboard.php');
                }
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

$page_title = "Register";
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
                    
                        <!-- Register Content -->
                        <div class="account-content">
                            <div class="row align-items-center justify-content-center">
                                <div class="col-md-7 col-lg-6 login-left">
                                    <img src="<?= asset('assets/img/login-banner.png') ?>" class="img-fluid" alt="Register">
                                </div>
                                <div class="col-md-12 col-lg-6 login-right">
                                    <div class="login-header">
                                        <h3>Register <span>Doccure</span></h3>
                                    </div>
                                    
                                    <?php if ($error): ?>
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <?= esc($error) ?>
                                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <form method="POST" action="">
                                        <div class="form-group form-focus">
                                            <input type="text" name="first_name" class="form-control floating" 
                                                   value="<?= esc($_POST['first_name'] ?? '') ?>" required>
                                            <label class="focus-label">First Name</label>
                                        </div>
                                        <div class="form-group form-focus">
                                            <input type="text" name="last_name" class="form-control floating" 
                                                   value="<?= esc($_POST['last_name'] ?? '') ?>" required>
                                            <label class="focus-label">Last Name</label>
                                        </div>
                                        <div class="form-group form-focus">
                                            <input type="email" name="email" class="form-control floating" 
                                                   value="<?= esc($_POST['email'] ?? '') ?>" required>
                                            <label class="focus-label">Email</label>
                                        </div>
                                        <div class="form-group form-focus">
                                            <input type="password" name="password" class="form-control floating" required>
                                            <label class="focus-label">Password</label>
                                        </div>
                                        <div class="form-group form-focus">
                                            <input type="password" name="confirm_password" class="form-control floating" required>
                                            <label class="focus-label">Confirm Password</label>
                                        </div>
                                        <div class="form-group">
                                            <label>Register as:</label>
                                            <select name="role" class="form-control">
                                                <option value="patient" <?= ($_POST['role'] ?? 'patient') === 'patient' ? 'selected' : '' ?>>Patient</option>
                                                <option value="doctor" <?= ($_POST['role'] ?? '') === 'doctor' ? 'selected' : '' ?>>Doctor</option>
                                            </select>
                                        </div>
                                        <div class="text-right">
                                            <a class="forgot-link" href="<?= APP_URL ?>/login.php">Already have an account?</a>
                                        </div>
                                        <button class="btn btn-primary btn-block btn-lg login-btn" type="submit">Register</button>
                                        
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
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- /Register Content -->
                        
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
    
</body>
</html>