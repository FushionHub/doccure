<?php
// nav is included on most pages; ensure bootstrap is loaded and user available
require_once __DIR__ . '/../src/Bootstrap.php';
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
      <a href="index-2" class="navbar-brand logo">
        <img src="assets/img/logo.png" class="img-fluid" alt="Logo" />
      </a>
    </div>
    <div class="main-menu-wrapper">
      <div class="menu-header">
        <a href="index-2" class="menu-logo">
          <img src="assets/img/logo.png" class="img-fluid" alt="Logo" />
        </a>
        <a id="menu_close" class="menu-close" href="javascript:void(0);">
          <i class="fas fa-times"></i>
        </a>
      </div>
      <ul class="main-nav">
        <li class="active">
          <a href="index">Home</a>
        </li>
        <li class="has-submenu">
          <a href="#">Doctors <i class="fas fa-chevron-down"></i></a>
          <ul class="submenu">
            <li><a href="doctor-dashboard">Doctor Dashboard</a></li>
            <li><a href="appointments">Appointments</a></li>
            <li><a href="schedule-timings">Schedule Timing</a></li>
            <li><a href="my-patients">Patients List</a></li>
            <li><a href="patient-profile">Patients Profile</a></li>
            <li><a href="chat-doctor">Chat</a></li>
            <li><a href="invoices">Invoices</a></li>
            <li>
              <a href="doctor-profile-settings">Profile Settings</a>
            </li>
            <li><a href="reviews">Reviews</a></li>
            <li><a href="doctor-register">Doctor Register</a></li>
          </ul>
        </li>
        <li class="has-submenu">
          <a href="#">Patients <i class="fas fa-chevron-down"></i></a>
          <ul class="submenu">
            <li><a href="search">Search Doctor</a></li>
            <li><a href="doctor-profile">Doctor Profile</a></li>
            <li><a href="booking">Booking</a></li>
            <li><a href="checkout">Checkout</a></li>
            <li><a href="booking-success">Booking Success</a></li>
            <li>
              <a href="patient-dashboard">Patient Dashboard</a>
            </li>
            <li><a href="favourites">Favourites</a></li>
            <li><a href="chat">Chat</a></li>
            <li><a href="profile-settings">Profile Settings</a></li>
            <li><a href="change-password">Change Password</a></li>
          </ul>
        </li>
        <li class="has-submenu">
          <a href="#">Pages <i class="fas fa-chevron-down"></i></a>
          <ul class="submenu">
            <li><a href="voice-call">Voice Call</a></li>
            <li><a href="video-call">Video Call</a></li>
            <li><a href="search">Search Doctors</a></li>
            <li><a href="calendar">Calendar</a></li>
            <li><a href="components">Components</a></li>
            <li class="has-submenu">
              <a href="invoices">Invoices</a>
              <ul class="submenu">
                <li><a href="invoices">Invoices</a></li>
                <li><a href="invoice-view">Invoice View</a></li>
              </ul>
            </li>
            <li><a href="blank-page">Starter Page</a></li>
            <li><a href="login">Login</a></li>
            <li><a href="register">Register</a></li>
            <li><a href="forgot-password">Forgot Password</a></li>
          </ul>
        </li>
        <li>
          <a href="admin/index" target="_blank">Admin</a>
        </li>
        <?php if ($user): ?>
          <li class="nav-item dropdown has-arrow logged-item">
            <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
              <span class="user-img">
                <img class="rounded-circle" src="assets/img/patients/patient.jpg" width="31"
                  alt="<?php echo esc($user['name'] ?? 'User'); ?>">
              </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
              <div class="user-header">
                <div class="avatar avatar-sm">
                  <img src="assets/img/patients/patient.jpg" alt="User Image" class="avatar-img rounded-circle">
                </div>
                <div class="user-text">
                  <h6><?php echo esc($user['name'] ?? 'User'); ?></h6>
                  <p class="text-muted mb-0"><?php echo esc(ucfirst($user['role'] ?? 'patient')); ?></p>
                </div>
              </div>
              <a class="dropdown-item" href="patient-dashboard.php">Dashboard</a>
              <a class="dropdown-item" href="profile-settings.php">Profile Settings</a>
              <a class="dropdown-item" href="logout.php">Logout</a>
            </div>
          </li>
        <?php else: ?>
          <li class="login-link">
            <a href="login.php">Login / Signup</a>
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
          <a class="nav-link header-login" href="login.php">login / Signup</a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
</header>
<!-- /Header -->