<?php
namespace App;

// Simple DB wrapper that uses existing config/database.php -> getPDO()
require_once __DIR__ . '/../config/database.php';

class DB
{
    /**
     * Return a shared PDO instance
     * @return \PDO
     */
    public static function get(): \PDO
    {
        static $pdo = null;
        if ($pdo === null) {
            $pdo = getPDO();
        }
        return $pdo;
    }
}
