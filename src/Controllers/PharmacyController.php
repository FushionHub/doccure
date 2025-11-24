<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class PharmacyController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $this->render('pharmacy/index', ['products' => $products]);
    }

    public function cart()
    {
        $this->render('pharmacy/cart');
    }

    public function addToCart()
    {
        // Simple session-based cart
        $id = $_POST['product_id'];
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]++;
        } else {
            $_SESSION['cart'][$id] = 1;
        }
        
        header('Location: /pharmacy');
    }
}
