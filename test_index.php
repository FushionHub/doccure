<?php
// Test index-2.php execution
ini_set('display_errors', 1);
error_reporting(E_ALL);

ob_start();
try {
    include 'index-2.php';
    $output = ob_get_clean();
    echo "✅ index-2.php executed successfully!\n";
    echo "Output length: " . strlen($output) . " bytes\n";
    echo "First 500 characters:\n";
    echo substr($output, 0, 500);
} catch (Exception $e) {
    ob_end_clean();
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
