<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Services\PaymentService;

class DoctorPlanController extends Controller
{
    private $db;
    private $paymentService;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->paymentService = new PaymentService();
    }

    public function index()
    {
        $stmt = $this->db->query("SELECT * FROM plans");
        $plans = $stmt->fetchAll();
        $this->render('doctor/plans', ['plans' => $plans]);
    }

    public function subscribe()
    {
        // Mock subscription flow
        $planId = $_POST['plan_id'] ?? null;
        $gateway = $_POST['gateway'] ?? 'paystack';
        
        if (!$planId) {
            header('Location: /doctor/plans');
            exit;
        }

        // Get plan details
        $stmt = $this->db->prepare("SELECT * FROM plans WHERE id = :id");
        $stmt->execute(['id' => $planId]);
        $plan = $stmt->fetch();

        // Initialize Payment
        $amount = $gateway === 'paystack' ? $plan['price_ngn'] : $plan['price_usd'];
        $currency = $gateway === 'paystack' ? 'NGN' : 'USD';
        
        $payment = $this->paymentService->initializePayment('doctor@example.com', $amount, $currency, $gateway);

        if ($payment['status']) {
            // Redirect to payment gateway
            $url = $payment['authorization_url'] ?? $payment['link'];
            header("Location: $url");
            exit;
        } else {
            echo "Payment initialization failed.";
        }
    }
}
