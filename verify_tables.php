<?php
require_once 'config.php';

try {
    $pdo = getPDO();
    
    // Check if tables exist
    $tables = ['doctors', 'specialties', 'features', 'users', 'doctor_specialties'];
    
    foreach ($tables as $table) {
        $result = $pdo->query("SHOW TABLES LIKE '$table'")->fetch();
        if ($result) {
            echo "✓ Table '$table' exists\n";
            $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
            echo "  Records: $count\n";
        } else {
            echo "✗ Table '$table' does NOT exist\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
