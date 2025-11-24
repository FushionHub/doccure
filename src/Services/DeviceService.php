<?php

namespace App\Services;

use App\Core\Database;

class DeviceService
{
    private $db;
    const MAX_DEVICES = 5;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function registerDevice($userId, $deviceName = null)
    {
        $deviceId = $this->generateDeviceId();
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $deviceType = $this->detectDeviceType($userAgent);

        // Check if device already exists
        $stmt = $this->db->prepare("SELECT id FROM user_devices WHERE device_id = :did");
        $stmt->execute(['did' => $deviceId]);
        if ($stmt->fetch()) {
            $this->updateDeviceActivity($deviceId);
            return $deviceId;
        }

        // Check device limit
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM user_devices WHERE user_id = :uid AND is_active = 1");
        $stmt->execute(['uid' => $userId]);
        $result = $stmt->fetch();

        if ($result['count'] >= self::MAX_DEVICES) {
            // Deactivate oldest device
            $stmt = $this->db->prepare("
                UPDATE user_devices SET is_active = 0 
                WHERE user_id = :uid AND is_active = 1 
                ORDER BY last_active ASC LIMIT 1
            ");
            $stmt->execute(['uid' => $userId]);
        }

        // Register new device
        $stmt = $this->db->prepare("
            INSERT INTO user_devices (user_id, device_name, device_type, device_id, ip_address, user_agent, created_at) 
            VALUES (:uid, :name, :type, :did, :ip, :ua, NOW())
        ");
        $stmt->execute([
            'uid' => $userId,
            'name' => $deviceName ?: $deviceType,
            'type' => $deviceType,
            'did' => $deviceId,
            'ip' => $ip,
            'ua' => $userAgent
        ]);

        return $deviceId;
    }

    public function getUserDevices($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM user_devices WHERE user_id = :uid ORDER BY last_active DESC");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function deactivateDevice($userId, $deviceId)
    {
        $stmt = $this->db->prepare("UPDATE user_devices SET is_active = 0 WHERE user_id = :uid AND device_id = :did");
        $stmt->execute(['uid' => $userId, 'did' => $deviceId]);
        return true;
    }

    private function updateDeviceActivity($deviceId)
    {
        $stmt = $this->db->prepare("UPDATE user_devices SET last_active = NOW() WHERE device_id = :did");
        $stmt->execute(['did' => $deviceId]);
    }

    private function generateDeviceId()
    {
        // Generate unique device ID based on browser fingerprint
        $fingerprint = $_SERVER['HTTP_USER_AGENT'] . $_SERVER['REMOTE_ADDR'];
        return hash('sha256', $fingerprint . time());
    }

    private function detectDeviceType($userAgent)
    {
        if (preg_match('/mobile/i', $userAgent)) {
            return 'Mobile';
        } elseif (preg_match('/tablet/i', $userAgent)) {
            return 'Tablet';
        } else {
            return 'Desktop';
        }
    }
}
