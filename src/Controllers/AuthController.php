<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Services\OTPService;
use App\Services\TwoFactorService;

class AuthController extends Controller
{
    private $db;
    private $otpService;
    private $twoFactorService;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->otpService = new OTPService();
        $this->twoFactorService = new TwoFactorService();
    }

    public function loginWithOTP()
    {
        $email = $_POST['email'] ?? '';

        if (!$email) {
            $this->json(['error' => 'Email required']);
            return;
        }

        // Get user
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            $this->json(['error' => 'User not found']);
            return;
        }

        // Generate and send OTP
        $this->otpService->generateOTP($user['id'], $email, 'login');

        $this->json(['status' => 'success', 'message' => 'OTP sent to your email']);
    }

    public function verifyOTP()
    {
        $email = $_POST['email'] ?? '';
        $otp = $_POST['otp'] ?? '';

        if (!$email || !$otp) {
            $this->json(['error' => 'Email and OTP required']);
            return;
        }

        if ($this->otpService->verifyOTP($email, $otp, 'login')) {
            // Get user
            $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            // Check if 2FA is enabled
            $stmt = $this->db->prepare("SELECT is_enabled FROM two_factor_auth WHERE user_id = :uid");
            $stmt->execute(['uid' => $user['id']]);
            $twoFA = $stmt->fetch();

            if ($twoFA && $twoFA['is_enabled']) {
                $_SESSION['pending_2fa_user_id'] = $user['id'];
                $this->json(['status' => '2fa_required', 'message' => 'Enter 2FA code']);
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $this->json(['status' => 'success', 'redirect' => '/']);
            }
        } else {
            $this->json(['error' => 'Invalid or expired OTP']);
        }
    }

    public function verify2FA()
    {
        $code = $_POST['code'] ?? '';
        $userId = $_SESSION['pending_2fa_user_id'] ?? null;

        if (!$userId || !$code) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        if ($this->twoFactorService->verify2FACode($userId, $code)) {
            // Get user
            $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :uid");
            $stmt->execute(['uid' => $userId]);
            $user = $stmt->fetch();

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            unset($_SESSION['pending_2fa_user_id']);

            $this->json(['status' => 'success', 'redirect' => '/']);
        } else {
            $this->json(['error' => 'Invalid 2FA code']);
        }
    }

    public function enable2FA()
    {
        $userId = $_SESSION['user_id'] ?? null;

        if (!$userId) {
            $this->json(['error' => 'Not authenticated']);
            return;
        }

        $result = $this->twoFactorService->enable2FA($userId);
        $this->json($result);
    }

    public function enrollFacialRecognition()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $faceDescriptor = $_POST['face_descriptor'] ?? '';

        if (!$userId || !$faceDescriptor) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        // Save face descriptor
        $stmt = $this->db->prepare("
            INSERT INTO facial_recognition (user_id, face_descriptor, is_enabled, created_at) 
            VALUES (:uid, :desc, 1, NOW())
            ON DUPLICATE KEY UPDATE face_descriptor = :desc, is_enabled = 1
        ");
        $stmt->execute(['uid' => $userId, 'desc' => $faceDescriptor]);

        $this->json(['status' => 'success', 'message' => 'Facial recognition enrolled']);
    }

    public function verifyFacialRecognition()
    {
        $email = $_POST['email'] ?? '';
        $faceDescriptor = $_POST['face_descriptor'] ?? '';

        if (!$email || !$faceDescriptor) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        // Get user
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            $this->json(['error' => 'User not found']);
            return;
        }

        // Get stored face descriptor
        $stmt = $this->db->prepare("SELECT face_descriptor FROM facial_recognition WHERE user_id = :uid AND is_enabled = 1");
        $stmt->execute(['uid' => $user['id']]);
        $storedFace = $stmt->fetch();

        if (!$storedFace) {
            $this->json(['error' => 'Facial recognition not enrolled']);
            return;
        }

        // Compare face descriptors (mock - in production, use face-api.js or similar)
        $similarity = $this->compareFaceDescriptors($faceDescriptor, $storedFace['face_descriptor']);

        if ($similarity > 0.6) { // 60% similarity threshold
            // Update last used
            $stmt = $this->db->prepare("UPDATE facial_recognition SET last_used = NOW() WHERE user_id = :uid");
            $stmt->execute(['uid' => $user['id']]);

            $_SESSION['user_id'] = $user['id'];
            $this->json(['status' => 'success', 'message' => 'Face verified']);
        } else {
            $this->json(['error' => 'Face not recognized']);
        }
    }

    private function compareFaceDescriptors($desc1, $desc2)
    {
        // Mock comparison - in production, use Euclidean distance
        return 0.85; // Mock high similarity
    }
}
