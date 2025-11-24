<?php
require_once __DIR__ . '/src/Bootstrap.php';
use App\AuthService;
use App\DB;

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $first_name = trim($_POST['first_name'] ?? '');
  $last_name = trim($_POST['last_name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($first_name === '')
    $errors[] = 'First name is required.';
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
    $errors[] = 'A valid email is required.';
  if (strlen($password) < 6)
    $errors[] = 'Password must be at least 6 characters.';

  // simple uniqueness check
  if (empty($errors)) {
    $pdo = DB::get();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $stmt->bindValue(':email', $email);
    $stmt->execute();
    if ($stmt->fetch()) {
      $errors[] = 'Email is already registered.';
    }
  }

  if (empty($errors)) {
    $id = AuthService::register([
      'role' => 'patient',
      'first_name' => $first_name,
      'last_name' => $last_name,
      'email' => $email,
      'password' => $password,
      'phone' => $phone,
    ]);

    if ($id) {
      // fetch user and log them in
      $stmt = DB::get()->prepare('SELECT id, email, role, first_name, last_name FROM users WHERE id = :id LIMIT 1');
      $stmt->bindValue(':id', $id, PDO::PARAM_INT);
      $stmt->execute();
      $user = $stmt->fetch();
      if ($user) {
        $_SESSION['user'] = [
          'id' => $user['id'],
          'email' => $user['email'],
          'role' => $user['role'],
          'name' => trim($user['first_name'] . ' ' . $user['last_name'])
        ];
        redirect('patient-dashboard.php');
      }
    } else {
      $errors[] = 'Registration failed. Please try again.';
    }
  }
}

?>
<?php include "includes/header.php"; ?>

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
            <!-- Register Content -->
            <div class="account-content">
              <div class="row align-items-center justify-content-center">
                <div class="col-md-7 col-lg-6 login-left">
                  <img src="assets/img/login-banner.png" class="img-fluid" alt="Doccure Register" />
                </div>
                <div class="col-md-12 col-lg-6 login-right">
                  <div class="login-header">
                    <h3>
                      Patient Register
                      <a href="doctor-register.html">Are you a Doctor?</a>
                    </h3>
                  </div>

                  <!-- Register Form -->
                  <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                      <ul class="mb-0">
                        <?php foreach ($errors as $e): ?>
                          <li><?php echo esc($e); ?></li>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                  <?php endif; ?>

                  <form method="post" action="">
                    <div class="form-group form-focus">
                      <input name="first_name" type="text" value="<?php echo esc($_POST['first_name'] ?? ''); ?>"
                        class="form-control floating" />
                      <label class="focus-label">First Name</label>
                    </div>
                    <div class="form-group form-focus">
                      <input name="last_name" type="text" value="<?php echo esc($_POST['last_name'] ?? ''); ?>"
                        class="form-control floating" />
                      <label class="focus-label">Last Name</label>
                    </div>
                    <div class="form-group form-focus">
                      <input name="email" type="email" value="<?php echo esc($_POST['email'] ?? ''); ?>"
                        class="form-control floating" />
                      <label class="focus-label">Email</label>
                    </div>
                    <div class="form-group form-focus">
                      <input name="phone" type="text" value="<?php echo esc($_POST['phone'] ?? ''); ?>"
                        class="form-control floating" />
                      <label class="focus-label">Mobile Number</label>
                    </div>
                    <div class="form-group form-focus">
                      <input name="password" type="password" class="form-control floating" />
                      <label class="focus-label">Create Password</label>
                    </div>
                    <div class="text-right">
                      <a class="forgot-link" href="login.php">Already have an account?</a>
                    </div>
                    <button class="btn btn-primary btn-block btn-lg login-btn" type="submit">Signup</button>
                    <div class="login-or">
                      <span class="or-line"></span>
                      <span class="span-or">or</span>
                    </div>
                    <div class="row form-row social-login">
                      <div class="col-6">
                        <a href="#" class="btn btn-linkedin-square btn-block"><i class="fab fa-linkedin-square-f mr-1"></i> Login</a>
                      </div>
                      <div class="col-6">
                        <a href="#" class="btn btn-google btn-block"><i class="fab fa-google mr-1"></i> Login</a>
                      </div>
                    </div>
                  </form>
                  <!-- /Register Form -->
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

<!-- doccure/register.html  30 Nov 2019 04:12:20 GMT -->

</html>