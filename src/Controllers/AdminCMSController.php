<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class AdminCMSController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        // Middleware check would go here
        // if ($_SESSION['role'] !== 'admin') { header('Location: /login'); exit; }
    }

    public function dashboard()
    {
        // CMS Dashboard logic
        $this->render('admin/cms_dashboard');
    }

    public function manageUsers()
    {
        // User management
        $stmt = $this->db->query("SELECT * FROM users ORDER BY created_at DESC");
        $users = $stmt->fetchAll();
        $this->render('admin/users', ['users' => $users]);
    }
}
