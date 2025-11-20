<?php
namespace App;

require_once __DIR__ . '/DB.php';

class AuthService
{
    /**
     * Attempt to authenticate a user by email + password
     * Returns user array on success, null on failure
     * @param string $email
     * @param string $password
     * @return array|null
     */
    public static function login(string $email, string $password): ?array
    {
        $pdo = DB::get();
        $sql = 'SELECT id, email, password_hash, role, first_name, last_name FROM users WHERE email = :email LIMIT 1';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch();
        if (!$user)
            return null;

        if (password_verify($password, $user['password_hash'])) {
            // remove password_hash before returning
            unset($user['password_hash']);
            return $user;
        }
        return null;
    }

    /**
     * Register a new user (basic)
     * Returns inserted user id on success, null on failure
     */
    public static function register(array $data): ?int
    {
        $pdo = DB::get();
        $sql = 'INSERT INTO users (role, first_name, last_name, email, password_hash, phone, is_verified, created_at) VALUES (:role, :first_name, :last_name, :email, :password_hash, :phone, :is_verified, NOW())';
        $stmt = $pdo->prepare($sql);
        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt->bindValue(':role', $data['role'] ?? 'patient');
        $stmt->bindValue(':first_name', $data['first_name'] ?? '');
        $stmt->bindValue(':last_name', $data['last_name'] ?? '');
        $stmt->bindValue(':email', $data['email']);
        $stmt->bindValue(':password_hash', $passwordHash);
        $stmt->bindValue(':phone', $data['phone'] ?? null);
        $stmt->bindValue(':is_verified', 0, \PDO::PARAM_INT);

        if ($stmt->execute()) {
            return (int) $pdo->lastInsertId();
        }
        return null;
    }
}
