<?php

namespace App\Services;

use App\Core\Database;

class TwoFactorService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function generateSecret()
    {
        // Generate random secret for TOTP
        return base64_encode(random_bytes(32));
    }

    public function enable2FA($userId)
    {
        $secret = $this->generateSecret();
        $backupCodes = $this->generateBackupCodes();

        $stmt = $this->db->prepare("
            INSERT INTO two_factor_auth (user_id, secret_key, is_enabled, backup_codes, created_at) 
            VALUES (:uid, :secret, 1, :codes, NOW())
            ON DUPLICATE KEY UPDATE secret_key = :secret, is_enabled = 1, backup_codes = :codes
        ");
        $stmt->execute([
            'uid' => $userId,
            'secret' => $secret,
            'codes' => json_encode($backupCodes)
        ]);

        return [
            'secret' => $secret,
            'backup_codes' => $backupCodes,
            'qr_code_url' => $this->generateQRCodeURL($userId, $secret)
        ];
    }

    public function disable2FA($userId)
    {
        $stmt = $this->db->prepare("UPDATE two_factor_auth SET is_enabled = 0 WHERE user_id = :uid");
        $stmt->execute(['uid' => $userId]);
    }

    public function verify2FACode($userId, $code)
    {
        // Get user's secret
        $stmt = $this->db->prepare("SELECT secret_key, backup_codes FROM two_factor_auth WHERE user_id = :uid AND is_enabled = 1");
        $stmt->execute(['uid' => $userId]);
        $auth = $stmt->fetch();

        if (!$auth) {
            return false;
        }

        // Verify TOTP code (mock - in production, use library like OTPHP)
        $validCode = $this->generateTOTP($auth['secret_key']);
        
        if ($code === $validCode) {
            return true;
        }

        // Check backup codes
        $backupCodes = json_decode($auth['backup_codes'], true);
        if (in_array($code, $backupCodes)) {
            // Remove used backup code
            $backupCodes = array_diff($backupCodes, [$code]);
            $stmt = $this->db->prepare("UPDATE two_factor_auth SET backup_codes = :codes WHERE user_id = :uid");
            $stmt->execute(['codes' => json_encode(array_values($backupCodes)), 'uid' => $userId]);
            return true;
        }

        return false;
    }

    private function generateBackupCodes($count = 10)
    {
        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            $codes[] = strtoupper(substr(md5(random_bytes(16)), 0, 8));
        }
        return $codes;
    }

    private function generateTOTP($secret)
    {
        // Mock TOTP generation - in production, use proper TOTP library
        $timeSlice = floor(time() / 30);
        return str_pad(substr(md5($secret . $timeSlice), 0, 6), 6, '0', STR_PAD_LEFT);
    }

    private function generateQRCodeURL($userId, $secret)
    {
        // Generate QR code URL for authenticator apps
        $issuer = "Doccure";
        $label = "user_$userId";
        $otpauth = "otpauth://totp/$issuer:$label?secret=$secret&issuer=$issuer";
        return "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($otpauth);
    }
}
