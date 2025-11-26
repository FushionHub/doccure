<?php
// Admin Header Include
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!-- Header -->
<div class="header">

    <!-- Logo -->
    <div class="header-left">
        <a href="<?= APP_URL ?>/admin/dashboard.php" class="logo">
            <img src="<?= APP_URL ?>/assets/img/logo.png" alt="Logo">
        </a>
        <a href="<?= APP_URL ?>/admin/dashboard.php" class="logo logo-small">
            <img src="<?= APP_URL ?>/assets/img/logo-small.png" alt="Logo" width="30" height="30">
        </a>
    </div>
    <!-- /Logo -->
    
    <a href="javascript:void(0);" id="toggle_btn">
        <i class="fe fe-text-align-left"></i>
    </a>
    
    <div class="top-nav-search">
        <form action="<?= APP_URL ?>/admin/search.php" method="GET">
            <input type="text" name="q" class="form-control" placeholder="Search here">
            <button class="btn" type="submit"><i class="fa fa-search"></i></button>
        </form>
    </div>
    
    <!-- Mobile Menu Toggle -->
    <a class="mobile_btn" id="mobile_btn">
        <i class="fa fa-bars"></i>
    </a>
    <!-- /Mobile Menu Toggle -->
    
    <!-- Header Right Menu -->
    <ul class="nav user-menu">

        <!-- Notifications -->
        <li class="nav-item dropdown noti-dropdown">
            <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                <i class="fe fe-bell"></i> 
                <?php
                // Get notification count
                $notif_sql = "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0";
                $notif_result = db_query($notif_sql, [$_SESSION['user_id']], 'i');
                $notif_count = $notif_result ? $notif_result->fetch_assoc()['count'] : 0;
                if ($notif_count > 0):
                ?>
                <span class="badge badge-pill"><?= $notif_count ?></span>
                <?php endif; ?>
            </a>
            <div class="dropdown-menu notifications">
                <div class="topnav-dropdown-header">
                    <span class="notification-title">Notifications</span>
                    <a href="javascript:void(0)" class="clear-noti"> Clear All </a>
                </div>
                <div class="noti-content">
                    <ul class="notification-list">
                        <?php
                        // Get recent notifications
                        $notif_sql = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
                        $notif_result = db_query($notif_sql, [$_SESSION['user_id']], 'i');
                        if ($notif_result && $notif_result->num_rows > 0):
                            while ($notif = $notif_result->fetch_assoc()):
                        ?>
                        <li class="notification-message">
                            <a href="<?= $notif['action_url'] ?? '#' ?>">
                                <div class="media">
                                    <div class="media-body">
                                        <p class="noti-details"><span class="noti-title"><?= esc($notif['title']) ?></span></p>
                                        <p class="noti-time"><span class="notification-time"><?= time_elapsed_string($notif['created_at']) ?></span></p>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <li class="notification-message">
                            <p class="text-center text-muted">No notifications</p>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="topnav-dropdown-footer">
                    <a href="<?= APP_URL ?>/admin/notifications.php">View all Notifications</a>
                </div>
            </div>
        </li>
        <!-- /Notifications -->
        
        <!-- User Menu -->
        <li class="nav-item dropdown has-arrow">
            <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                <span class="user-img">
                    <img class="rounded-circle" src="<?= APP_URL ?>/assets/img/profiles/avatar-01.jpg" width="31" alt="<?= esc($admin_user['first_name'] ?? 'Admin') ?>">
                </span>
            </a>
            <div class="dropdown-menu">
                <div class="user-header">
                    <div class="avatar avatar-sm">
                        <img src="<?= APP_URL ?>/assets/img/profiles/avatar-01.jpg" alt="User Image" class="avatar-img rounded-circle">
                    </div>
                    <div class="user-text">
                        <h6><?= esc($admin_user['first_name'] ?? 'Admin') ?> <?= esc($admin_user['last_name'] ?? '') ?></h6>
                        <p class="text-muted mb-0">Administrator</p>
                    </div>
                </div>
                <a class="dropdown-item" href="<?= APP_URL ?>/admin/profile.php">My Profile</a>
                <a class="dropdown-item" href="<?= APP_URL ?>/admin/settings.php">Settings</a>
                <a class="dropdown-item" href="<?= APP_URL ?>/admin/logout.php">Logout</a>
            </div>
        </li>
        <!-- /User Menu -->
        
    </ul>
    <!-- /Header Right Menu -->
    
</div>
<!-- /Header -->

<?php
// Helper function for time elapsed
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
?>
