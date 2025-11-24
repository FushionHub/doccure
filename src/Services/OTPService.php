<?php

namespace App\Services;

use App\Core\Database;

class OTPService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function generateOTP($userId, $email, $purpose = 'login')
    {
        // Generate 6-digit OTP
        $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        // Save to database
        $stmt = $this->db->prepare("
            INSERT INTO otp_codes (user_id, email, otp_code, purpose, expires_at, created_at) 
            VALUES (:uid, :email, :otp, :purpose, :exp, NOW())
        ");
        $stmt->execute([
            'uid' => $userId,
            'email' => $email,
            'otp' => $otp,
            'purpose' => $purpose,
            'exp' => $expiresAt
        ]);

        // Send email
        $this->sendOTPEmail($email, $otp, $purpose);

        return $otp; // In production, don't return OTP
    }

    public function verifyOTP($email, $otp, $purpose = 'login')
    {
        $stmt = $this->db->prepare("
            SELECT * FROM otp_codes 
            WHERE email = :email AND otp_code = :otp AND purpose = :purpose 
            AND is_used = 0 AND expires_at > NOW()
            ORDER BY created_at DESC LIMIT 1
        ");
        $stmt->execute(['email' => $email, 'otp' => $otp, 'purpose' => $purpose]);
        $otpRecord = $stmt->fetch();

        if (!$otpRecord) {
            return false;
        }

        // Mark as used
        $stmt = $this->db->prepare("UPDATE otp_codes SET is_used = 1 WHERE id = :id");
        $stmt->execute(['id' => $otpRecord['id']]);

        return true;
    }

    private function sendOTPEmail($email, $otp, $purpose)
    {
        $subject = "Your Doccure OTP Code";
        $message = "
        <html>
        <head>
            <style>
                .otp-box { 
                    background: #09e5ab; 
                    color: white; 
                    padding: 20px; 
                    font-size: 32px; 
                    font-weight: bold; 
                    text-align: center; 
                    border-radius: 10px;
                    letter-spacing: 5px;
                }
            </style>
        </head>
        <body>
            <h2>Your OTP Code</h2>
            <p>Use this code to complete your $purpose:</p>
            <div class='otp-box'>$otp</div>
            <p>This code expires in 10 minutes.</p>
            <p>If you didn't request this, please ignore this email.</p>
        </body>
        </html>";

        $headers = "From: Doccure Security <security@doccure.com>\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

        mail($email, $subject, $message, $headers);
    }
}
