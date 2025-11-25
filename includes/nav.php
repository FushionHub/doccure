<?php
// Get user from session
$user = $_SESSION['user'] ?? null;
?>
<!-- Header -->
<header class="header">
  <nav class="navbar navbar-expand-lg header-nav">
    <div class="navbar-header">
      <a id="mobile_btn" href="javascript:void(0);">
        <span class="bar-icon">
          <span></span>
          <span></span>
          <span></span>
        </span>
      </a>
      <a href="<?= APP_URL ?>/index.php" class="navbar-brand logo">
        <img src="<?= APP_URL ?>/assets/img/logo.png" class="img-fluid" alt="Logo" />
      </a>
    </div>
    <div class="main-menu-wrapper">
      <div class="menu-header">
        <a href="<?= APP_URL ?>/index.php" class="menu-logo">
          <img src="<?= APP_URL ?>/assets/img/logo.png" class="img-fluid" alt="Logo" />
        </a>
        <a id="menu_close" class="menu-close" href="javascript:void(0);">
          <i class="fas fa-times"></i>
        </a>
      </div>
      <ul class="main-nav">
        <li class="active">
          <a href="<?= APP_URL ?>/index.php">Home</a>
        </li>
        <li>
          <a href="<?= APP_URL ?>/pregnancy.php">Pregnancy Care</a>
        </li>
        <li class="has-submenu">
          <a href="#">Doctors <i class="fas fa-chevron-down"></i></a>
          <ul class="submenu">
            <li><a href="<?= APP_URL ?>/doctor-dashboard.php">Doctor Dashboard</a></li>
            <li><a href="<?= APP_URL ?>/appointments.php">Appointments</a></li>
            <li><a href="<?= APP_URL ?>/schedule-timings.php">Schedule Timing</a></li>
            <li><a href="<?= APP_URL ?>/my-patients.php">Patients List</a></li>
            <li><a href="<?= APP_URL ?>/patient-profile.php">Patients Profile</a></li>
            <li><a href="<?= APP_URL ?>/chat-doctor.php">Chat</a></li>
            <li><a href="<?= APP_URL ?>/invoices.php">Invoices</a></li>
            <li><a href="<?= APP_URL ?>/doctor-profile-settings.php">Profile Settings</a></li>
            <li><a href="<?= APP_URL ?>/reviews.php">Reviews</a></li>
            <li><a href="<?= APP_URL ?>/doctor-register.php">Doctor Register</a></li>
          </ul>
        </li>
        <li class="has-submenu">
          <a href="#">Patients <i class="fas fa-chevron-down"></i></a>
          <ul class="submenu">
            <li><a href="<?= APP_URL ?>/search.php">Search Doctor</a></li>
            <li><a href="<?= APP_URL ?>/doctor-profile.php">Doctor Profile</a></li>
            <li><a href="<?= APP_URL ?>/booking.php">Booking</a></li>
            <li><a href="<?= APP_URL ?>/checkout.php">Checkout</a></li>
            <li><a href="<?= APP_URL ?>/booking-success.php">Booking Success</a></li>
            <li><a href="<?= APP_URL ?>/patient-dashboard.php">Patient Dashboard</a></li>
            <li><a href="<?= APP_URL ?>/favourites.php">Favourites</a></li>
            <li><a href="<?= APP_URL ?>/chat.php">Chat</a></li>
            <li><a href="<?= APP_URL ?>/profile-settings.php">Profile Settings</a></li>
            <li><a href="<?= APP_URL ?>/change-password.php">Change Password</a></li>
          </ul>
        </li>
        <li class="has-submenu">
          <a href="#">Pages <i class="fas fa-chevron-down"></i></a>
          <ul class="submenu">
            <li><a href="<?= APP_URL ?>/voice-call.php">Voice Call</a></li>
            <li><a href="<?= APP_URL ?>/video-call.php">Video Call</a></li>
            <li><a href="<?= APP_URL ?>/search.php">Search Doctors</a></li>
            <li><a href="<?= APP_URL ?>/calendar.php">Calendar</a></li>
            <li><a href="<?= APP_URL ?>/components.php">Components</a></li>
            <li class="has-submenu">
              <a href="<?= APP_URL ?>/invoices.php">Invoices</a>
              <ul class="submenu">
                <li><a href="<?= APP_URL ?>/invoices.php">Invoices</a></li>
                <li><a href="<?= APP_URL ?>/invoice-view.php">Invoice View</a></li>
              </ul>
            </li>
            <li><a href="<?= APP_URL ?>/blank-page.php">Starter Page</a></li>
            <li><a href="<?= APP_URL ?>/login.php">Login</a></li>
            <li><a href="<?= APP_URL ?>/register.php">Register</a></li>
            <li><a href="<?= APP_URL ?>/forgot-password.php">Forgot Password</a></li>
          </ul>
        </li>
        <li>
          <a href="<?= APP_URL ?>/admin/index.php" target="_blank">Admin</a>
        </li>
        <?php if ($user): ?>
          <li class="nav-item dropdown has-arrow logged-item">
            <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
              <span class="user-img">
                <img class="rounded-circle" src="<?= APP_URL ?>/assets/img/patients/patient.jpg" width="31"
                  alt="<?php echo esc($user['name'] ?? 'User'); ?>">
              </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
              <div class="user-header">
                <div class="avatar avatar-sm">
                  <img src="<?= APP_URL ?>/assets/img/patients/patient.jpg" alt="User Image" class="avatar-img rounded-circle">
                </div>
                <div class="user-text">
                  <h6><?php echo esc($user['name'] ?? 'User'); ?></h6>
                  <p class="text-muted mb-0"><?php echo esc(ucfirst($user['role'] ?? 'patient')); ?></p>
                </div>
              </div>
              <a class="dropdown-item" href="<?= APP_URL ?>/patient-dashboard.php">Dashboard</a>
              <a class="dropdown-item" href="<?= APP_URL ?>/profile-settings.php">Profile Settings</a>
              <a class="dropdown-item" href="<?= APP_URL ?>/logout.php">Logout</a>
            </div>
          </li>
        <?php else: ?>
          <li class="login-link">
            <a href="<?= APP_URL ?>/login.php">Login / Signup</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
    <ul class="nav header-navbar-rht">
      <li class="nav-item contact-item">
        <div class="header-contact-img">
          <i class="far fa-hospital"></i>
        </div>
        <div class="header-contact-detail">
          <p class="contact-header">Contact</p>
          <p class="contact-info-header">+1 315 369 5943</p>
        </div>
      </li>
      <?php if (!$user): ?>
        <li class="nav-item">
          <a class="nav-link header-login" href="<?= APP_URL ?>/login.php">login / Signup</a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
</header>
<!-- /Header -->