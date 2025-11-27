<?php
// Main index file for Doccure - Debug Version
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!-- Debug: Starting index.php -->\n";

try {
    require_once __DIR__ . '/config.php';
    echo "<!-- Debug: config.php loaded -->\n";
    
    // Simple routing based on query parameter
    $page = $_GET['page'] ?? 'home';
    
    // Sanitize page name
    $page = preg_replace('/[^a-zA-Z0-9_-]/', '', $page);
    
    echo "<!-- Debug: Page requested: $page -->\n";
    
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
        echo "<!-- Debug: Including {$validPages[$page]} -->\n";
        include __DIR__ . '/' . $validPages[$page];
    } elseif (file_exists(__DIR__ . '/' . $page . '.php')) {
        echo "<!-- Debug: Including $page.php -->\n";
        include __DIR__ . '/' . $page . '.php';
    } else {
        // Default to home
        if (file_exists(__DIR__ . '/index-2.php')) {
            echo "<!-- Debug: Including index-2.php (default) -->\n";
            include __DIR__ . '/index-2.php';
        } else {
            echo "Welcome to Doccure - Page not found";
        }
    }
} catch (Exception $e) {
    echo "<!-- Debug: Exception caught -->\n";
    echo "<!-- Error: " . $e->getMessage() . " -->\n";
    echo "<!-- File: " . $e->getFile() . ":" . $e->getLine() . " -->\n";
    
    http_response_code(500);
    echo "<h1>Error</h1>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}