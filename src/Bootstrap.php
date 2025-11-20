<?php
// Lightweight bootstrap for the refactor scaffold
// - starts session
// - loads core helpers and services

// start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// set basic error reporting in development
if (!defined('APP_ENV')) {
    define('APP_ENV', getenv('APP_ENV') ?: 'development');
}
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

// simple autoload for src classes (no composer)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (strpos($class, $prefix) !== 0)
        return;
    $relative = substr($class, strlen($prefix));
    $path = __DIR__ . '/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($path))
        require_once $path;
});

// Ensure DB config is available (using existing config)
if (file_exists(__DIR__ . '/../config/database.php')) {
    require_once __DIR__ . '/../config/database.php';
}

// load our simple classes so they are available
foreach (['DB.php', 'AuthService.php', 'Router.php'] as $f) {
    $p = __DIR__ . '/' . $f;
    if (file_exists($p))
        require_once $p;
}

// helper esc
if (!function_exists('esc')) {
    function esc($v)
    {
        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    }
}

// helper to redirect
if (!function_exists('redirect')) {
    function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }
}

?>