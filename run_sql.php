<?php
require_once 'config.php';
$pdo = getPDO();
$sql = file_get_contents('db_schedules.sql');
try {
    $pdo->exec($sql);
    echo "SQL executed successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
