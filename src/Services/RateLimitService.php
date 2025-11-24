<?php

namespace App\Services;

use App\Core\Database;

class RateLimitService
{
    private $db;
    private $limits = [
        'ai_query' => ['max' => 50, 'window' => 60], // 50 per hour
        'video_call' => ['max' => 10, 'window' => 60], // 10 per hour
        'api_request' => ['max' => 100, 'window' => 60], // 100 per hour
        'chat_message' => ['max' => 200, 'window' => 60], // 200 per hour
    ];

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function checkLimit($userId, $feature, $deviceId = null)
    {
        if (!isset($this->limits[$feature])) {
            return true; // No limit defined
        }

        $limit = $this->limits[$feature];
        $windowStart = date('Y-m-d H:i:s', strtotime("-{$limit['window']} minutes"));

        // Get current count
        $stmt = $this->db->prepare("
            SELECT request_count FROM rate_limits 
            WHERE user_id = :uid AND feature = :feat AND window_start >= :window
        ");
        $stmt->execute(['uid' => $userId, 'feat' => $feature, 'window' => $windowStart]);
        $result = $stmt->fetch();

        if ($result && $result['request_count'] >= $limit['max']) {
            return false; // Rate limit exceeded
        }

        // Increment or create
        if ($result) {
            $stmt = $this->db->prepare("
                UPDATE rate_limits SET request_count = request_count + 1 
                WHERE user_id = :uid AND feature = :feat AND window_start >= :window
            ");
            $stmt->execute(['uid' => $userId, 'feat' => $feature, 'window' => $windowStart]);
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO rate_limits (user_id, device_id, feature, request_count, window_start) 
                VALUES (:uid, :did, :feat, 1, NOW())
            ");
            $stmt->execute(['uid' => $userId, 'did' => $deviceId, 'feat' => $feature]);
        }

        return true;
    }

    public function getRemainingRequests($userId, $feature)
    {
        if (!isset($this->limits[$feature])) {
            return -1; // Unlimited
        }

        $limit = $this->limits[$feature];
        $windowStart = date('Y-m-d H:i:s', strtotime("-{$limit['window']} minutes"));

        $stmt = $this->db->prepare("
            SELECT request_count FROM rate_limits 
            WHERE user_id = :uid AND feature = :feat AND window_start >= :window
        ");
        $stmt->execute(['uid' => $userId, 'feat' => $feature, 'window' => $windowStart]);
        $result = $stmt->fetch();

        $used = $result ? $result['request_count'] : 0;
        return max(0, $limit['max'] - $used);
    }
}
