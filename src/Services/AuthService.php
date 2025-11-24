<?php

namespace App\Services;

use App\Core\Database;
use PDO;

class AuthService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function login($email, $password)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
        return false;
    }

    public function socialLogin($provider, $code)
    {
        $providers = [
            'google' => [
                'token_url' => 'https://oauth2.googleapis.com/token',
                'user_url' => 'https://www.googleapis.com/oauth2/v2/userinfo',
                'client_id' => $_ENV['GOOGLE_CLIENT_ID'] ?? '',
                'client_secret' => $_ENV['GOOGLE_CLIENT_SECRET'] ?? ''
            ],
            'linkedin' => [
                'token_url' => 'https://www.linkedin.com/oauth/v2/accessToken',
                'user_url' => 'https://api.linkedin.com/v2/me',
                'email_url' => 'https://api.linkedin.com/v2/emailAddress?q=members&projection=(elements*(handle~))',
                'client_id' => $_ENV['LINKEDIN_CLIENT_ID'] ?? '',
                'client_secret' => $_ENV['LINKEDIN_CLIENT_SECRET'] ?? ''
            ],
            'apple' => [
                'token_url' => 'https://appleid.apple.com/auth/token',
                'user_url' => 'https://appleid.apple.com/auth/userinfo',
                'client_id' => $_ENV['APPLE_CLIENT_ID'] ?? '',
                'client_secret' => $_ENV['APPLE_CLIENT_SECRET'] ?? ''
            ],
            'microsoft' => [
                'token_url' => 'https://login.microsoftonline.com/' . ($_ENV['MICROSOFT_TENANT_ID'] ?? 'common') . '/oauth2/v2.0/token',
                'user_url' => 'https://graph.microsoft.com/v1.0/me',
                'client_id' => $_ENV['MICROSOFT_CLIENT_ID'] ?? '',
                'client_secret' => $_ENV['MICROSOFT_CLIENT_SECRET'] ?? ''
            ],
            'github' => [
                'token_url' => 'https://github.com/login/oauth/access_token',
                'user_url' => 'https://api.github.com/user',
                'client_id' => $_ENV['GITHUB_CLIENT_ID'] ?? '',
                'client_secret' => $_ENV['GITHUB_CLIENT_SECRET'] ?? ''
            ]
        ];

        if (!isset($providers[$provider])) {
            return false;
        }

        $config = $providers[$provider];

        // Exchange code for access token
        $tokenData = $this->getAccessToken($config, $code);
        
        if (!$tokenData) {
            return false;
        }

        // Get user info
        $userInfo = $this->getUserInfo($config, $tokenData['access_token'], $provider);

        if (!$userInfo) {
            return false;
        }

        // Create or update user
        return $this->createOrUpdateSocialUser($userInfo, $provider);
    }

    private function getAccessToken($config, $code)
    {
        // Mock OAuth token exchange - in production, use actual HTTP request with cURL
        // Example:
        // $ch = curl_init($config['token_url']);
        // curl_setopt($ch, CURLOPT_POST, true);
        // curl_setopt($ch, CURLOPT_POSTFIELDS, [
        //     'client_id' => $config['client_id'],
        //     'client_secret' => $config['client_secret'],
        //     'code' => $code,
        //     'grant_type' => 'authorization_code'
        // ]);
        // $response = curl_exec($ch);
        
        return ['access_token' => 'mock_access_token_' . time()];
    }

    private function getUserInfo($config, $token, $provider)
    {
        // Mock user info - in production, use actual API call
        // Example:
        // $ch = curl_init($config['user_url']);
        // curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
        // $response = curl_exec($ch);
        
        $mockUsers = [
            'google' => ['email' => 'user@gmail.com', 'name' => 'Google User', 'id' => 'google_123'],
            'linkedin' => ['email' => 'user@linkedin.com', 'name' => 'LinkedIn User', 'id' => 'linkedin_123'],
            'apple' => ['email' => 'user@icloud.com', 'name' => 'Apple User', 'id' => 'apple_123'],
            'microsoft' => ['email' => 'user@outlook.com', 'name' => 'Microsoft User', 'id' => 'microsoft_123'],
            'github' => ['email' => 'user@github.com', 'name' => 'GitHub User', 'id' => 'github_123']
        ];

        return $mockUsers[$provider] ?? null;
    }

    private function createOrUpdateSocialUser($userInfo, $provider)
    {
        $email = $userInfo['email'];
        $name = $userInfo['name'];
        $socialId = $userInfo['id'];

        // Check if user exists
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user) {
            // Update social ID
            $column = $provider . '_id';
            $stmt = $this->db->prepare("UPDATE users SET $column = :sid WHERE id = :id");
            $stmt->execute(['sid' => $socialId, 'id' => $user['id']]);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            return $user;
        } else {
            // Create new user
            $nameParts = explode(' ', $name, 2);
            $firstName = $nameParts[0];
            $lastName = $nameParts[1] ?? '';

            $column = $provider . '_id';
            $stmt = $this->db->prepare("
                INSERT INTO users (first_name, last_name, email, $column, role, created_at) 
                VALUES (:fname, :lname, :email, :sid, 'patient', NOW())
            ");
            $stmt->execute([
                'fname' => $firstName,
                'lname' => $lastName,
                'email' => $email,
                'sid' => $socialId
            ]);

            $userId = $this->db->lastInsertId();
            
            $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->execute(['id' => $userId]);
            $user = $stmt->fetch();
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            return $user;
        }
    }
}
