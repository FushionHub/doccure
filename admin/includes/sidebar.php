<?php
// Admin Sidebar Include
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="menu-title"> 
                    <span>Main</span>
                </li>
                <li class="<?= $current_page == 'dashboard' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/dashboard.php"><i class="fe fe-home"></i> <span>Dashboard</span></a>
                </li>
                <li class="<?= $current_page == 'appointment-list' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/appointment-list.php"><i class="fe fe-layout"></i> <span>Appointments</span></a>
                </li>
                <li class="<?= $current_page == 'specialities' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/specialities.php"><i class="fe fe-users"></i> <span>Specialities</span></a>
                </li>
                <li class="<?= $current_page == 'doctor-list' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/doctor-list.php"><i class="fe fe-user-plus"></i> <span>Doctors</span></a>
                </li>
                <li class="<?= $current_page == 'patient-list' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/patient-list.php"><i class="fe fe-user"></i> <span>Patients</span></a>
                </li>
                <li class="<?= $current_page == 'pregnancy-list' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/pregnancy-list.php"><i class="fe fe-heart"></i> <span>Pregnancy Tracking</span></a>
                </li>
                <li class="<?= $current_page == 'reviews' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/reviews.php"><i class="fe fe-star-o"></i> <span>Reviews</span></a>
                </li>
                <li class="<?= $current_page == 'transactions-list' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/transactions-list.php"><i class="fe fe-activity"></i> <span>Transactions</span></a>
                </li>
                <li class="<?= $current_page == 'blog-list' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/blog-list.php"><i class="fe fe-file-text"></i> <span>Blog Posts</span></a>
                </li>
                <li class="<?= $current_page == 'settings' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/settings.php"><i class="fe fe-vector"></i> <span>Settings</span></a>
                </li>
                
                <li class="menu-title"> 
                    <span>Communication</span>
                </li>
                <li class="<?= $current_page == 'send-email' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/send-email.php"><i class="fe fe-mail"></i> <span>Send Email</span></a>
                </li>
                <li class="<?= $current_page == 'chat' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/chat.php"><i class="fe fe-message-square"></i> <span>Chat</span></a>
                </li>
                <li class="<?= $current_page == 'email-templates' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/email-templates.php"><i class="fe fe-file-text"></i> <span>Email Templates</span></a>
                </li>
                
                <li class="menu-title"> 
                    <span>Content Management</span>
                </li>
                <li class="<?= $current_page == 'cms-pages' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/cms-pages.php"><i class="fe fe-file"></i> <span>Pages</span></a>
                </li>
                <li class="<?= $current_page == 'cms-widgets' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/cms-widgets.php"><i class="fe fe-layout"></i> <span>Widgets</span></a>
                </li>
                
                <li class="menu-title"> 
                    <span>Reports</span>
                </li>
                <li class="<?= $current_page == 'invoice-report' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/invoice-report.php"><i class="fe fe-document"></i> <span>Invoice Reports</span></a>
                </li>
                <li class="<?= $current_page == 'activity-log' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/activity-log.php"><i class="fe fe-list"></i> <span>Activity Log</span></a>
                </li>
                <li class="<?= $current_page == 'error-log' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/error-log.php"><i class="fe fe-alert-circle"></i> <span>Error Log</span></a>
                </li>
                
                <li class="menu-title"> 
                    <span>Automation & AI</span>
                </li>
                <li class="<?= $current_page == 'automated-tasks' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/automated-tasks.php"><i class="fe fe-clock"></i> <span>Automated Tasks</span></a>
                </li>
                <li class="<?= $current_page == 'ai-settings' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/ai-settings.php"><i class="fe fe-cpu"></i> <span>AI Settings</span></a>
                </li>
                <li class="<?= $current_page == 'ai-chat-history' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/ai-chat-history.php"><i class="fe fe-message-circle"></i> <span>AI Chat History</span></a>
                </li>
                
                <li class="menu-title"> 
                    <span>System</span>
                </li>
                <li class="<?= $current_page == 'users' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/users.php"><i class="fe fe-users"></i> <span>User Management</span></a>
                </li>
                <li class="<?= $current_page == 'notifications' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/notifications.php"><i class="fe fe-bell"></i> <span>Notifications</span></a>
                </li>
                <li class="<?= $current_page == 'backup' ? 'active' : '' ?>"> 
                    <a href="<?= APP_URL ?>/admin/backup.php"><i class="fe fe-database"></i> <span>Database Backup</span></a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- /Sidebar -->
