<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class SubscriptionController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function plans()
    {
        $stmt = $this->db->query("SELECT * FROM feature_plans WHERE is_active = 1");
        $plans = $stmt->fetchAll();
        $this->render('subscription/plans', ['plans' => $plans]);
    }

    public function subscribe()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $planId = $_POST['plan_id'] ?? null;
        $billingCycle = $_POST['billing_cycle'] ?? 'monthly';

        if (!$userId || !$planId) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        // Get plan details
        $stmt = $this->db->prepare("SELECT * FROM feature_plans WHERE id = :id");
        $stmt->execute(['id' => $planId]);
        $plan = $stmt->fetch();

        if (!$plan) {
            $this->json(['error' => 'Plan not found']);
            return;
        }

        // Calculate expiry
        $expiresAt = $billingCycle === 'yearly' 
            ? date('Y-m-d H:i:s', strtotime('+1 year'))
            : date('Y-m-d H:i:s', strtotime('+1 month'));

        // Create subscription
        $stmt = $this->db->prepare("
            INSERT INTO user_subscriptions (user_id, plan_id, billing_cycle, expires_at, created_at) 
            VALUES (:uid, :pid, :cycle, :exp, NOW())
        ");
        $stmt->execute([
            'uid' => $userId,
            'pid' => $planId,
            'cycle' => $billingCycle,
            'exp' => $expiresAt
        ]);

        $this->json(['status' => 'success', 'subscription_id' => $this->db->lastInsertId()]);
    }

    public function mySubscription()
    {
        $userId = $_SESSION['user_id'] ?? null;
        
        $stmt = $this->db->prepare("
            SELECT us.*, fp.name, fp.features 
            FROM user_subscriptions us 
            JOIN feature_plans fp ON us.plan_id = fp.id 
            WHERE us.user_id = :uid AND us.status = 'active'
        ");
        $stmt->execute(['uid' => $userId]);
        $subscription = $stmt->fetch();

        $this->render('subscription/my-subscription', ['subscription' => $subscription]);
    }
}
