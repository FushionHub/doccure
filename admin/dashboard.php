<?php
// Admin Dashboard - Main Entry Point
require_once __DIR__ . '/../config.php';

// Require admin authentication
require_admin();

// Get dashboard statistics
$stats = [];

// Total Doctors
$result = db_query("SELECT COUNT(*) as count FROM users WHERE role = 'doctor'");
$stats['total_doctors'] = $result ? $result->fetch_assoc()['count'] : 0;

// Total Patients
$result = db_query("SELECT COUNT(*) as count FROM users WHERE role = 'patient'");
$stats['total_patients'] = $result ? $result->fetch_assoc()['count'] : 0;

// Total Appointments
$result = db_query("SELECT COUNT(*) as count FROM appointments");
$stats['total_appointments'] = $result ? $result->fetch_assoc()['count'] : 0;

// Pending Appointments
$result = db_query("SELECT COUNT(*) as count FROM appointments WHERE status = 'pending'");
$stats['pending_appointments'] = $result ? $result->fetch_assoc()['count'] : 0;

// Today's Appointments
$result = db_query("SELECT COUNT(*) as count FROM appointments WHERE DATE(scheduled_at) = CURDATE()");
$stats['today_appointments'] = $result ? $result->fetch_assoc()['count'] : 0;

// Total Revenue
$result = db_query("SELECT SUM(total_amount) as revenue FROM orders WHERE status = 'paid'");
$stats['total_revenue'] = $result ? ($result->fetch_assoc()['revenue'] ?? 0) : 0;

// Recent Doctors (Top 5)
$recent_doctors = [];
$sql = "SELECT u.id, u.first_name, u.last_name, u.profile_image, d.specialty_id, d.rating_avg, d.rating_count
        FROM users u
        LEFT JOIN doctors d ON u.id = d.user_id
        WHERE u.role = 'doctor'
        ORDER BY u.created_at DESC
        LIMIT 5";
$result = db_query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recent_doctors[] = $row;
    }
}

// Recent Patients (Top 5)
$recent_patients = [];
$sql = "SELECT u.id, u.first_name, u.last_name, u.phone, u.profile_image, u.created_at
        FROM users u
        WHERE u.role = 'patient'
        ORDER BY u.created_at DESC
        LIMIT 5";
$result = db_query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recent_patients[] = $row;
    }
}

// Recent Appointments (Top 5)
$recent_appointments = [];
$sql = "SELECT a.id, a.scheduled_at, a.status,
        d.first_name as doctor_first, d.last_name as doctor_last,
        p.first_name as patient_first, p.last_name as patient_last
        FROM appointments a
        JOIN users d ON a.doctor_id = d.id
        JOIN users p ON a.patient_id = p.id
        ORDER BY a.created_at DESC
        LIMIT 5";
$result = db_query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recent_appointments[] = $row;
    }
}

// Get current admin user
$admin_user = [];
if (isset($_SESSION['user_id'])) {
    $sql = "SELECT first_name, last_name, email, profile_image FROM users WHERE id = ?";
    $result = db_query($sql, [$_SESSION['user_id']], 'i');
    if ($result) {
        $admin_user = $result->fetch_assoc();
    }
}

$page_title = "Admin Dashboard";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title><?= esc($page_title) ?> - <?= SITE_NAME ?></title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="<?= APP_URL ?>/admin/assets/img/favicon.png">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/bootstrap.min.css">
    
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/font-awesome.min.css">
    
    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/feathericon.min.css">
    
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/plugins/morris/morris.css">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/style.css">
</head>
<body>

<!-- Main Wrapper -->
<div class="main-wrapper">

    <?php include __DIR__ . '/includes/header.php'; ?>
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    
    <!-- Page Wrapper -->
    <div class="page-wrapper">
    
        <div class="content container-fluid">
        
            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col-sm-12">
                        <h3 class="page-title">Welcome <?= esc($admin_user['first_name'] ?? 'Admin') ?>!</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            <!-- Stats Row -->
            <div class="row">
                <div class="col-xl-3 col-sm-6 col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="dash-widget-header">
                                <span class="dash-widget-icon text-primary border-primary">
                                    <i class="fe fe-users"></i>
                                </span>
                                <div class="dash-count">
                                    <h3><?= number_format($stats['total_doctors']) ?></h3>
                                </div>
                            </div>
                            <div class="dash-widget-info">
                                <h6 class="text-muted">Doctors</h6>
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-primary w-50"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-sm-6 col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="dash-widget-header">
                                <span class="dash-widget-icon text-success">
                                    <i class="fe fe-credit-card"></i>
                                </span>
                                <div class="dash-count">
                                    <h3><?= number_format($stats['total_patients']) ?></h3>
                                </div>
                            </div>
                            <div class="dash-widget-info">
                                <h6 class="text-muted">Patients</h6>
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-success w-50"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-sm-6 col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="dash-widget-header">
                                <span class="dash-widget-icon text-danger border-danger">
                                    <i class="fe fe-money"></i>
                                </span>
                                <div class="dash-count">
                                    <h3><?= number_format($stats['total_appointments']) ?></h3>
                                </div>
                            </div>
                            <div class="dash-widget-info">
                                <h6 class="text-muted">Appointments</h6>
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-danger w-50"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-sm-6 col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="dash-widget-header">
                                <span class="dash-widget-icon text-warning border-warning">
                                    <i class="fe fe-folder"></i>
                                </span>
                                <div class="dash-count">
                                    <h3>$<?= number_format($stats['total_revenue'], 2) ?></h3>
                                </div>
                            </div>
                            <div class="dash-widget-info">
                                <h6 class="text-muted">Revenue</h6>
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-warning w-50"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Stats Row -->

            <!-- Tables Row -->
            <div class="row">
                <div class="col-md-6 d-flex">
                    <!-- Recent Doctors -->
                    <div class="card card-table flex-fill">
                        <div class="card-header">
                            <h4 class="card-title">Recent Doctors</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-center mb-0">
                                    <thead>
                                        <tr>
                                            <th>Doctor Name</th>
                                            <th>Specialty</th>
                                            <th>Rating</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_doctors as $doctor): ?>
                                        <tr>
                                            <td>
                                                <h2 class="table-avatar">
                                                    <a href="doctor-profile.php?id=<?= $doctor['id'] ?>" class="avatar avatar-sm mr-2">
                                                        <img class="avatar-img rounded-circle" src="<?= APP_URL ?>/assets/img/doctors/doctor-thumb-01.jpg" alt="Doctor">
                                                    </a>
                                                    <a href="doctor-profile.php?id=<?= $doctor['id'] ?>">
                                                        <?= esc($doctor['first_name'] . ' ' . $doctor['last_name']) ?>
                                                    </a>
                                                </h2>
                                            </td>
                                            <td><?= esc($doctor['specialty_id'] ?? 'General') ?></td>
                                            <td>
                                                <?php 
                                                $rating = $doctor['rating_avg'] ?? 0;
                                                for ($i = 0; $i < 5; $i++): 
                                                    if ($i < floor($rating)):
                                                ?>
                                                    <i class="fe fe-star text-warning"></i>
                                                <?php else: ?>
                                                    <i class="fe fe-star-o text-secondary"></i>
                                                <?php endif; endfor; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- /Recent Doctors -->
                </div>
                
                <div class="col-md-6 d-flex">
                    <!-- Recent Patients -->
                    <div class="card card-table flex-fill">
                        <div class="card-header">
                            <h4 class="card-title">Recent Patients</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-center mb-0">
                                    <thead>
                                        <tr>
                                            <th>Patient Name</th>
                                            <th>Phone</th>
                                            <th>Joined</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_patients as $patient): ?>
                                        <tr>
                                            <td>
                                                <h2 class="table-avatar">
                                                    <a href="patient-profile.php?id=<?= $patient['id'] ?>" class="avatar avatar-sm mr-2">
                                                        <img class="avatar-img rounded-circle" src="<?= APP_URL ?>/assets/img/patients/patient1.jpg" alt="Patient">
                                                    </a>
                                                    <a href="patient-profile.php?id=<?= $patient['id'] ?>">
                                                        <?= esc($patient['first_name'] . ' ' . $patient['last_name']) ?>
                                                    </a>
                                                </h2>
                                            </td>
                                            <td><?= esc($patient['phone'] ?? 'N/A') ?></td>
                                            <td><?= date('d M Y', strtotime($patient['created_at'])) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- /Recent Patients -->
                </div>
            </div>
            <!-- /Tables Row -->
            
            <!-- Appointments Table -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-table">
                        <div class="card-header">
                            <h4 class="card-title">Recent Appointments</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-center mb-0">
                                    <thead>
                                        <tr>
                                            <th>Doctor Name</th>
                                            <th>Patient Name</th>
                                            <th>Appointment Time</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_appointments as $apt): ?>
                                        <tr>
                                            <td><?= esc($apt['doctor_first'] . ' ' . $apt['doctor_last']) ?></td>
                                            <td><?= esc($apt['patient_first'] . ' ' . $apt['patient_last']) ?></td>
                                            <td><?= date('d M Y h:i A', strtotime($apt['scheduled_at'])) ?></td>
                                            <td>
                                                <span class="badge badge-<?= $apt['status'] == 'confirmed' ? 'success' : ($apt['status'] == 'pending' ? 'warning' : 'secondary') ?>">
                                                    <?= ucfirst($apt['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Appointments Table -->
            
        </div>            
    </div>
    <!-- /Page Wrapper -->

</div>
<!-- /Main Wrapper -->

<!-- jQuery -->
<script src="<?= APP_URL ?>/admin/assets/js/jquery-3.2.1.min.js"></script>

<!-- Bootstrap Core JS -->
<script src="<?= APP_URL ?>/admin/assets/js/popper.min.js"></script>
<script src="<?= APP_URL ?>/admin/assets/js/bootstrap.min.js"></script>

<!-- Slimscroll JS -->
<script src="<?= APP_URL ?>/admin/assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>

<!-- Custom JS -->
<script src="<?= APP_URL ?>/admin/assets/js/script.js"></script>

</body>
</html>
