<?php
use App\Services\AuthService;

// Ensure session is started if not already
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if logged in
if (!empty($_SESSION['user_id'])) {
    $role = $_SESSION['role'] ?? 'patient';
    if ($role === 'doctor') {
        header('Location: /doctor-dashboard');
        exit;
    }
    if ($role === 'admin') {
        header('Location: /admin/index');
        exit;
    }
    header('Location: /patient-dashboard');
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if ($email === '' || $password === '') {
        $error = 'Please enter email and password.';
    } else {
        $auth = new AuthService();
        if ($auth->login($email, $password)) {
            // Redirect based on role
            $role = $_SESSION['role'] ?? 'patient';
            if ($role === 'doctor') {
                header('Location: /doctor-dashboard');
                exit;
            }
            if ($role === 'admin') {
                header('Location: /admin/index');
                exit;
            }
            header('Location: /patient-dashboard');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

include "includes/header.php";
?>

<body class="account-page">
  <!-- Main Wrapper -->
  <div class="main-wrapper">
    <!-- Header -->
    <?php include "includes/nav.php"; ?>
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
                  <img src="assets/img/login-banner.png" class="img-fluid" alt="Doccure Login" />
                </div>
                <div class="col-md-12 col-lg-6 login-right">
                  <div class="login-header">
                    <h3>Login <span>Doccure</span></h3>
                  </div>
                  <form method="post" action="">
                    <?php if ($error): ?>
                      <div class="alert alert-danger"><?= esc($error) ?></div>
                    <?php endif; ?>
                    <div class="form-group form-focus">
                      <input name="email" type="email" class="form-control floating"
                        value="<?= esc($_POST['email'] ?? '') ?>" />
                      <label class="focus-label">Email</label>
                    </div>
                    <div class="form-group form-focus">
                      <input name="password" type="password" class="form-control floating" />
                      <label class="focus-label">Password</label>
                    </div>
                    <div class="text-right">
                      <a class="forgot-link" href="forgot-password.html">Forgot Password ?</a>
                    </div>
                    <button class="btn btn-primary btn-block btn-lg login-btn" type="submit">Login</button>
                    <div class="login-or">
                      <span class="or-line"></span>
                      <span class="span-or">or</span>
                    </div>
                    <div class="row form-row social-login">
                      <div class="col-4">
                        <a href="#" class="btn btn-google btn-block"><i class="fab fa-google mr-1"></i> Google</a>
                      </div>
                      <div class="col-4">
                        <a href="#" class="btn btn-linkedin btn-block" style="background:#0077b5; color:white;"><i class="fab fa-linkedin-in mr-1"></i> LinkedIn</a>
                      </div>
                      <div class="col-4">
                        <a href="#" class="btn btn-dark btn-block"><i class="fab fa-apple mr-1"></i> Apple</a>
                      </div>
                    </div>
                    <div class="text-center dont-have">
                      Don’t have an account?
                      <a href="register.html">Register</a>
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
    <?php include "includes/footer.php"; ?>
    <!-- /Footer -->
  </div>
  <!-- /Main Wrapper -->

  <!-- jQuery -->
  <script src="assets/js/jquery.min.js"></script>

  <!-- Bootstrap Core JS -->
  <script src="assets/js/popper.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>

  <!-- Custom JS -->
  <script src="assets/js/script.js"></script>
</body>

<!-- doccure/login.html  30 Nov 2019 04:12:20 GMT -->

</html>