<?php
// Get user from session
$is_logged_in = is_logged_in();
$user_name = $_SESSION['user_name'] ?? 'User';
$user_role = $_SESSION['user_role'] ?? 'patient';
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
      <a href="<?= APP_URL ?>/index" class="navbar-brand logo">
        <img src="<?= asset('assets/img/logo.png') ?>" class="img-fluid" alt="Logo" />
      </a>
    </div>
    <div class="main-menu-wrapper">
      <div class="menu-header">
        <a href="<?= APP_URL ?>/index" class="menu-logo">
          <img src="<?= asset('assets/img/logo.png') ?>" class="img-fluid" alt="Logo" />
        </a>
        <a id="menu_close" class="menu-close" href="javascript:void(0);">
          <i class="fas fa-times"></i>
        </a>
      </div>
      <ul class="main-nav">
        <li class="active">
          <a href="<?= APP_URL ?>/index">Home</a>
        </li>
        
        <!-- AI Features -->
        <li class="has-submenu">
          <a href="#">AI Features <i class="fas fa-chevron-down"></i></a>
          <ul class="submenu">
            <li><a href="<?= APP_URL ?>/ai/xray"><i class="fas fa-x-ray"></i> X-Ray Analysis</a></li>
            <li><a href="<?= APP_URL ?>/ai/thermal"><i class="fas fa-thermometer-half"></i> Thermal Imaging</a></li>
            <li><a href="<?= APP_URL ?>/pregnancy"><i class="fas fa-baby"></i> Pregnancy Care</a></li>
            <li><a href="<?= APP_URL ?>/digital-doctor"><i class="fas fa-user-md"></i> Digital Doctor</a></li>
          </ul>
        </li>
        
        <!-- Doctors -->
        <li class="has-submenu">
          <a href="#">Doctors <i class="fas fa-chevron-down"></i></a>
          <ul class="submenu">
            <li><a href="<?= APP_URL ?>/search">Find Doctors</a></li>
            <?php if ($is_logged_in && $user_role === 'doctor'): ?>
            <li><a href="<?= APP_URL ?>/doctor/dashboard">Doctor Dashboard</a></li>
            <li><a href="<?= APP_URL ?>/appointments">My Appointments</a></li>
            <li><a href="<?= APP_URL ?>/my-patients">My Patients</a></li>
            <li><a href="<?= APP_URL ?>/schedule-timings">Schedule</a></li>
            <li><a href="<?= APP_URL ?>/doctor-profile-settings">Profile Settings</a></li>
            <?php else: ?>
            <li><a href="<?= APP_URL ?>/doctor-register">Register as Doctor</a></li>
            <?php endif; ?>
          </ul>
        </li>
        
        <!-- Patients -->
        <li class="has-submenu">
          <a href="#">Patients <i class="fas fa-chevron-down"></i></a>
          <ul class="submenu">
            <li><a href="<?= APP_URL ?>/search">Search Doctor</a></li>
            <li><a href="<?= APP_URL ?>/booking">Book Appointment</a></li>
            <?php if ($is_logged_in && $user_role === 'patient'): ?>
            <li><a href="<?= APP_URL ?>/patient/dashboard">Patient Dashboard</a></li>
            <li><a href="<?= APP_URL ?>/appointments">My Appointments</a></li>
            <li><a href="<?= APP_URL ?>/favourites">Favourites</a></li>
            <li><a href="<?= APP_URL ?>/profile-settings">Profile Settings</a></li>
            <?php endif; ?>
          </ul>
        </li>
        
        <!-- Pharmacy -->
        <li class="has-submenu">
          <a href="#">Pharmacy <i class="fas fa-chevron-down"></i></a>
          <ul class="submenu">
            <li><a href="<?= APP_URL ?>/pharmacy">Browse Products</a></li>
            <li><a href="<?= APP_URL ?>/cart">Shopping Cart</a></li>
            <li><a href="<?= APP_URL ?>/wishlist">Wishlist</a></li>
            <li><a href="<?= APP_URL ?>/orders">My Orders</a></li>
          </ul>
        </li>
        
        <!-- Developer -->
        <?php if ($is_logged_in): ?>
        <li class="has-submenu">
          <a href="#">Developer <i class="fas fa-chevron-down"></i></a>
          <ul class="submenu">
            <li><a href="<?= APP_URL ?>/developer/console"><i class="fas fa-code"></i> API Console</a></li>
            <li><a href="<?= APP_URL ?>/developer/docs"><i class="fas fa-book"></i> Documentation</a></li>
            <li><a href="<?= APP_URL ?>/api/v1?endpoint=info"><i class="fas fa-info-circle"></i> API Info</a></li>
          </ul>
        </li>
        <?php endif; ?>
        
        <!-- Admin -->
        <?php if ($is_logged_in && $user_role === 'admin'): ?>
        <li>
          <a href="<?= APP_URL ?>/admin/dashboard" target="_blank"><i class="fas fa-user-shield"></i> Admin</a>
        </li>
        <?php endif; ?>
        
        <!-- User Menu -->
        <?php if ($is_logged_in): ?>
          <li class="nav-item dropdown has-arrow logged-item">
            <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
              <span class="user-img">
                <img class="rounded-circle" src="<?= asset('assets/img/patients/patient.jpg') ?>" width="31" alt="<?= esc($user_name) ?>">
              </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
              <div class="user-header">
                <div class="avatar avatar-sm">
                  <img src="<?= asset('assets/img/patients/patient.jpg') ?>" alt="User Image" class="avatar-img rounded-circle">
                </div>
                <div class="user-text">
                  <h6><?= esc($user_name) ?></h6>
                  <p class="text-muted mb-0"><?= esc(ucfirst($user_role)) ?></p>
                </div>
              </div>
              <?php if ($user_role === 'doctor'): ?>
              <a class="dropdown-item" href="<?= APP_URL ?>/doctor/dashboard">Dashboard</a>
              <?php elseif ($user_role === 'admin'): ?>
              <a class="dropdown-item" href="<?= APP_URL ?>/admin/dashboard">Admin Dashboard</a>
              <?php else: ?>
              <a class="dropdown-item" href="<?= APP_URL ?>/patient/dashboard">Dashboard</a>
              <?php endif; ?>
              <a class="dropdown-item" href="<?= APP_URL ?>/profile-settings">Profile Settings</a>
              <a class="dropdown-item" href="<?= APP_URL ?>/change-password">Change Password</a>
              <a class="dropdown-item" href="<?= APP_URL ?>/logout">Logout</a>
            </div>
          </li>
        <?php else: ?>
          <li class="login-link">
            <a href="<?= APP_URL ?>/login">Login / Signup</a>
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
      <?php if (!$is_logged_in): ?>
        <li class="nav-item">
          <a class="nav-link header-login" href="<?= APP_URL ?>/login">login / Signup</a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
</header>
<!-- /Header -->