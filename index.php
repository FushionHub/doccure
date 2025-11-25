<?php
// Main index file for Doccure
require_once __DIR__ . '/config.php';

// Simple routing based on query parameter
$page = $_GET['page'] ?? 'home';

// Sanitize page name
$page = preg_replace('/[^a-zA-Z0-9_-]/', '', $page);

// Map of valid pages
$validPages = [
    'home' => 'index-2.php',
    'pregnancy' => 'pregnancy.php',
    'login' => 'login.php',
    'register' => 'register.php',
    'doctor-dashboard' => 'doctor-dashboard.php',
    'patient-dashboard' => 'patient-dashboard.php',
    'search' => 'search.php',
    'booking' => 'booking.php',
    'chat' => 'chat.php',
    'pharmacy' => 'pharmacy.php',
    'blog' => 'blog.php',
];

// Check if page exists
if (isset($validPages[$page]) && file_exists(__DIR__ . '/' . $validPages[$page])) {
    include __DIR__ . '/' . $validPages[$page];
} elseif (file_exists(__DIR__ . '/' . $page . '.php')) {
    include __DIR__ . '/' . $page . '.php';
} else {
    // Default to home
    if (file_exists(__DIR__ . '/index-2.php')) {
        include __DIR__ . '/index-2.php';
    } else {
        echo "Welcome to Doccure - Page not found";
    }
}