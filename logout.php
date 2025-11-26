<?php
// User Logout
require_once __DIR__ . '/config.php';

// Log activity before destroying session
if (is_logged_in()) {
    $log_sql = "INSERT INTO activity_log (user_id, action, ip_address) VALUES (?, 'user_logout', ?)";
    db_insert($log_sql, [$_SESSION['user_id'], $_SERVER['REMOTE_ADDR'] ?? 'unknown'], 'is');
}

// Destroy session
session_unset();
session_destroy();

// Redirect to login
redirect(APP_URL . '/login.php');
