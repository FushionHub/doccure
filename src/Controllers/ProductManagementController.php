<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class ProductManagementController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index()
    {
        $userId = $_SESSION['user_id'] ?? null;
        
        $stmt = $this->db->prepare("SELECT * FROM products WHERE pharmacy_id = :uid");
        $stmt->execute(['uid' => $userId]);
        $products = $stmt->fetchAll();

        $this->render('products/manage', ['products' => $products]);
    }

    public function add()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $stock = $_POST['stock'] ?? 0;
        $requiresPrescription = $_POST['requires_prescription'] ?? 0;

        if (!$userId || !$name) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        $stmt = $this->db->prepare("
            INSERT INTO products (pharmacy_id, name, description, price, stock, requires_prescription, created_at) 
            VALUES (:uid, :name, :desc, :price, :stock, :rx, NOW())
        ");
        $stmt->execute([
            'uid' => $userId,
            'name' => $name,
            'desc' => $description,
            'price' => $price,
            'stock' => $stock,
            'rx' => $requiresPrescription
        ]);

        $productId = $this->db->lastInsertId();

        // Handle image upload
        if (isset($_FILES['image'])) {
            $this->uploadProductImage($productId, $_FILES['image']);
        }

        $this->json(['status' => 'success', 'product_id' => $productId]);
    }

    public function uploadImage()
    {
        $productId = $_POST['product_id'] ?? null;
        
        if (!$productId || !isset($_FILES['image'])) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        $imageUrl = $this->uploadProductImage($productId, $_FILES['image']);
        $this->json(['status' => 'success', 'image_url' => $imageUrl]);
    }

    private function uploadProductImage($productId, $file)
    {
        $uploadDir = dirname(__DIR__, 2) . '/public/assets/img/products/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = uniqid('product_') . '_' . basename($file['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $imageUrl = '/assets/img/products/' . $fileName;
            
            // Save to database
            $stmt = $this->db->prepare("INSERT INTO product_images (product_id, image_url, created_at) VALUES (:pid, :url, NOW())");
            $stmt->execute(['pid' => $productId, 'url' => $imageUrl]);

            return $imageUrl;
        }

        return null;
    }
}
