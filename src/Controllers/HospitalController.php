<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class HospitalController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function register()
    {
        $this->render('hospital/register');
    }

    public function store()
    {
        $name = $_POST['name'] ?? '';
        $address = $_POST['address'] ?? '';
        $city = $_POST['city'] ?? '';
        $license = $_POST['license_number'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Create user account
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO users (first_name, email, password_hash, role, created_at) VALUES (:name, :email, :pass, 'hospital', NOW())");
        $stmt->execute(['name' => $name, 'email' => $email, 'pass' => $hashedPassword]);
        $userId = $this->db->lastInsertId();

        // Create hospital record
        $stmt = $this->db->prepare("INSERT INTO hospitals (user_id, name, address, city, license_number, created_at) VALUES (:uid, :name, :addr, :city, :lic, NOW())");
        $stmt->execute(['uid' => $userId, 'name' => $name, 'addr' => $address, 'city' => $city, 'lic' => $license]);

        header('Location: /hospital/dashboard');
    }

    public function dashboard()
    {
        $this->render('hospital/dashboard');
    }
}
