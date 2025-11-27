<?php
// Enable error display for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "Testing basic PHP...\n";

try {
    require_once __DIR__ . '/config.php';
    echo "✓ config.php loaded successfully\n";
    
    echo "Testing database connection...\n";
    $pdo = getPDO();
    echo "✓ Database connection successful\n";
    
    echo "Testing queries...\n";
    $stmt = $pdo->query("SELECT COUNT(*) FROM doctors");
    $count = $stmt->fetchColumn();
    echo "✓ Found $count doctors\n";
    
    echo "\n✅ All tests passed!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "\nStack trace:\n";
    echo $e->getTraceAsString();
}
