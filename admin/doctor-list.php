<?php
// Admin - Doctor List
require_once __DIR__ . '/../config.php';
require_admin();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        $doctor_id = isset($_POST['doctor_id']) ? (int)$_POST['doctor_id'] : 0;
        
        if ($action === 'delete' && $doctor_id > 0) {
            // Delete doctor
            $sql = "DELETE FROM users WHERE id = ? AND role = 'doctor'";
            if (db_query($sql, [$doctor_id], 'i')) {
                $_SESSION['success_message'] = 'Doctor deleted successfully';
            } else {
                $_SESSION['error_message'] = 'Failed to delete doctor';
            }
            redirect(APP_URL . '/admin/doctor-list.php');
        }
        
        if ($action === 'toggle_status' && $doctor_id > 0) {
            // Toggle doctor status
            $sql = "UPDATE users SET is_verified = NOT is_verified WHERE id = ? AND role = 'doctor'";
            if (db_query($sql, [$doctor_id], 'i')) {
                $_SESSION['success_message'] = 'Doctor status updated';
            }
            redirect(APP_URL . '/admin/doctor-list.php');
        }
    }
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Search
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$where_clause = "WHERE u.role = 'doctor'";
$params = [];
$types = '';

if ($search) {
    $where_clause .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
    $search_param = "%$search%";
    $params = [$search_param, $search_param, $search_param];
    $types = 'sss';
}

// Get total count
$count_sql = "SELECT COUNT(*) as total FROM users u $where_clause";
$count_result = db_query($count_sql, $params, $types);
$total_records = $count_result ? $count_result->fetch_assoc()['total'] : 0;
$total_pages = ceil($total_records / $per_page);

// Get doctors
$sql = "SELECT u.id, u.first_name, u.last_name, u.email, u.phone, u.profile_image, u.is_verified, u.created_at,
        d.specialty_id, d.fees_min, d.fees_max, d.rating_avg, d.rating_count
        FROM users u
        LEFT JOIN doctors d ON u.id = d.user_id
        $where_clause
        ORDER BY u.created_at DESC
        LIMIT ? OFFSET ?";

$params[] = $per_page;
$params[] = $offset;
$types .= 'ii';

$result = db_query($sql, $params, $types);
$doctors = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }
}

$page_title = "Doctor List";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title><?= esc($page_title) ?> - <?= SITE_NAME ?></title>
    
    <link rel="shortcut icon" type="image/x-icon" href="<?= APP_URL ?>/admin/assets/img/favicon.png">
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/feathericon.min.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/style.css">
</head>
<body>

<div class="main-wrapper">
    <?php include __DIR__ . '/includes/header.php'; ?>
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    
    <div class="page-wrapper">
        <div class="content container-fluid">
        
            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col-sm-7 col-auto">
                        <h3 class="page-title">Doctors</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/admin/dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Doctors</li>
                        </ul>
                    </div>
                    <div class="col-sm-5 col">
                        <a href="<?= APP_URL ?>/admin/doctor-add.php" class="btn btn-primary float-right mt-2">Add Doctor</a>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->
            
            <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= esc($_SESSION['success_message']) ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
            <?php unset($_SESSION['success_message']); endif; ?>
            
            <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= esc($_SESSION['error_message']) ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
            <?php unset($_SESSION['error_message']); endif; ?>
            
            <!-- Search -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <form method="GET" action="">
                                <div class="row">
                                    <div class="col-md-10">
                                        <input type="text" name="search" class="form-control" placeholder="Search by name or email..." value="<?= esc($search) ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary btn-block">Search</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Search -->
            
            <!-- Doctors Table -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-center mb-0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Doctor Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Specialty</th>
                                            <th>Fees</th>
                                            <th>Rating</th>
                                            <th>Status</th>
                                            <th>Joined</th>
                                            <th class="text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($doctors)): ?>
                                        <tr>
                                            <td colspan="10" class="text-center">No doctors found</td>
                                        </tr>
                                        <?php else: ?>
                                        <?php foreach ($doctors as $doctor): ?>
                                        <tr>
                                            <td><?= $doctor['id'] ?></td>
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
                                            <td><?= esc($doctor['email']) ?></td>
                                            <td><?= esc($doctor['phone'] ?? 'N/A') ?></td>
                                            <td><?= esc($doctor['specialty_id'] ?? 'General') ?></td>
                                            <td>$<?= number_format($doctor['fees_min'] ?? 0) ?> - $<?= number_format($doctor['fees_max'] ?? 0) ?></td>
                                            <td>
                                                <?php 
                                                $rating = $doctor['rating_avg'] ?? 0;
                                                for ($i = 0; $i < 5; $i++): 
                                                    echo $i < floor($rating) ? '<i class="fe fe-star text-warning"></i>' : '<i class="fe fe-star-o text-secondary"></i>';
                                                endfor;
                                                ?>
                                                <span class="ml-1">(<?= $doctor['rating_count'] ?? 0 ?>)</span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?= $doctor['is_verified'] ? 'success' : 'warning' ?>">
                                                    <?= $doctor['is_verified'] ? 'Verified' : 'Pending' ?>
                                                </span>
                                            </td>
                                            <td><?= date('d M Y', strtotime($doctor['created_at'])) ?></td>
                                            <td class="text-right">
                                                <div class="actions">
                                                    <a class="btn btn-sm bg-success-light" href="doctor-edit.php?id=<?= $doctor['id'] ?>">
                                                        <i class="fe fe-pencil"></i> Edit
                                                    </a>
                                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="doctor_id" value="<?= $doctor['id'] ?>">
                                                        <button type="submit" class="btn btn-sm bg-danger-light">
                                                            <i class="fe fe-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Doctors Table -->
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div class="row">
                <div class="col-sm-12">
                    <nav>
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>">Previous</a>
                            </li>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?>"><?= $i ?></a>
                            </li>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>">Next</a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            </div>
            <?php endif; ?>
            <!-- /Pagination -->
            
        </div>            
    </div>
</div>

<script src="<?= APP_URL ?>/admin/assets/js/jquery-3.2.1.min.js"></script>
<script src="<?= APP_URL ?>/admin/assets/js/popper.min.js"></script>
<script src="<?= APP_URL ?>/admin/assets/js/bootstrap.min.js"></script>
<script src="<?= APP_URL ?>/admin/assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
<script src="<?= APP_URL ?>/admin/assets/js/script.js"></script>

</body>
</html>