<?php
require_once 'config.php';
$pdo = getPDO();
$stmt = $pdo->query("SHOW CREATE TABLE doctors");
print_r($stmt->fetch(PDO::FETCH_ASSOC));
?>
