<?php
// config/database.php

function getPDO(): PDO
{
    $host = '127.0.0.1';
    $db = 'doccure';
    $user = 'root';
    $pass = '';
    $charset = 'utf8mb4';

    $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
        // In production you should log this and show a friendly message
        throw new RuntimeException('Database connection failed: ' . $e->getMessage());
    }
}

?>