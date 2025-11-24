<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class ServicePricingController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $role = $_SESSION['role'] ?? null;

        if (!in_array($role, ['doctor', 'hospital', 'pharmacy'])) {
            header('Location: /');
            exit;
        }

        $stmt = $this->db->prepare("SELECT * FROM service_pricing WHERE provider_id = :uid");
        $stmt->execute(['uid' => $userId]);
        $services = $stmt->fetchAll();

        $this->render('pricing/index', ['services' => $services]);
    }

    public function add()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $role = $_SESSION['role'] ?? null;
        
        $serviceName = $_POST['service_name'] ?? '';
        $description = $_POST['description'] ?? '';
        $priceUsd = $_POST['price_usd'] ?? 0;
        $priceNgn = $_POST['price_ngn'] ?? 0;
        $duration = $_POST['duration_minutes'] ?? null;

        if (!$userId || !$serviceName) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        $stmt = $this->db->prepare("
            INSERT INTO service_pricing (provider_id, provider_type, service_name, description, price_usd, price_ngn, duration_minutes, created_at) 
            VALUES (:uid, :type, :name, :desc, :usd, :ngn, :dur, NOW())
        ");
        $stmt->execute([
            'uid' => $userId,
            'type' => $role,
            'name' => $serviceName,
            'desc' => $description,
            'usd' => $priceUsd,
            'ngn' => $priceNgn,
            'dur' => $duration
        ]);

        $this->json(['status' => 'success', 'service_id' => $this->db->lastInsertId()]);
    }

    public function update()
    {
        $serviceId = $_POST['service_id'] ?? null;
        $priceUsd = $_POST['price_usd'] ?? null;
        $priceNgn = $_POST['price_ngn'] ?? null;

        $stmt = $this->db->prepare("UPDATE service_pricing SET price_usd = :usd, price_ngn = :ngn WHERE id = :id");
        $stmt->execute(['usd' => $priceUsd, 'ngn' => $priceNgn, 'id' => $serviceId]);

        $this->json(['status' => 'success']);
    }
}
