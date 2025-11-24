<?php

namespace App\Core;

use PDO;

class DatabaseSetup
{
    public static function run()
    {
        $db = Database::getInstance()->getConnection();

        // Update Users Table for Roles and Social Login
        $sql = "ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'doctor', 'patient', 'pharmacy', 'agent') DEFAULT 'patient';";
        try { $db->exec($sql); } catch (\Exception $e) {}

        $sql = "ALTER TABLE users ADD COLUMN linkedin_id VARCHAR(255) NULL, ADD COLUMN apple_id VARCHAR(255) NULL;";
        try { $db->exec($sql); } catch (\Exception $e) {}

        // Blog Table
        $sql = "CREATE TABLE IF NOT EXISTS blog_posts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL,
            content TEXT,
            author_id INT,
            status ENUM('draft', 'published') DEFAULT 'draft',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        $db->exec($sql);

        // Plans Table
        $sql = "CREATE TABLE IF NOT EXISTS plans (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            price_usd DECIMAL(10, 2) NOT NULL,
            price_ngn DECIMAL(10, 2) NOT NULL,
            duration_days INT NOT NULL,
            features TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $db->exec($sql);

        // Subscriptions Table
        $sql = "CREATE TABLE IF NOT EXISTS subscriptions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            plan_id INT NOT NULL,
            status ENUM('active', 'expired', 'cancelled') DEFAULT 'active',
            start_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            end_date DATETIME NULL DEFAULT NULL,
            payment_gateway ENUM('paystack', 'flutterwave')
        )";
        $db->exec($sql);

        // Seed Plans
        $count = $db->query("SELECT COUNT(*) FROM plans")->fetchColumn();
        if ($count == 0) {
            $sql = "INSERT INTO plans (name, price_usd, price_ngn, duration_days, features) VALUES
                ('Basic Consultation', 10.00, 15000.00, 30, 'Basic AI Chat, 5 Patient Limits'),
                ('Pro Doctor', 50.00, 75000.00, 30, 'Unlimited AI, Video Calls, 50 Patient Limits'),
                ('Enterprise', 100.00, 150000.00, 30, 'Full Access, API Access, Unlimited Patients')";
            $db->exec($sql);
        }
    }
}


// namespace App\Core;

// use PDO;

// class DatabaseSetup
// {
//     public static function run()
//     {
//         $db = Database::getInstance()->getConnection();

//         // Update Users Table for Roles and Social Login
//         $sql = "ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'doctor', 'patient', 'pharmacy', 'agent') DEFAULT 'patient';";
//         try { $db->exec($sql); } catch (\Exception $e) {}

//         $sql = "ALTER TABLE users ADD COLUMN linkedin_id VARCHAR(255) NULL, ADD COLUMN apple_id VARCHAR(255) NULL;";
//         try { $db->exec($sql); } catch (\Exception $e) {}

//         // Blog Table
//         $sql = "CREATE TABLE IF NOT EXISTS blog_posts (
//             id INT AUTO_INCREMENT PRIMARY KEY,
//             title VARCHAR(255) NOT NULL,
//             slug VARCHAR(255) NOT NULL,
//             content TEXT,
//             author_id INT,
//             status ENUM('draft', 'published') DEFAULT 'draft',
//             created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
//             updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
//         )";
//         $db->exec($sql);

//         // Plans Table
//         $sql = "CREATE TABLE IF NOT EXISTS plans (
//             id INT AUTO_INCREMENT PRIMARY KEY,
//             name VARCHAR(100) NOT NULL,
//             price_usd DECIMAL(10, 2) NOT NULL,
//             price_ngn DECIMAL(10, 2) NOT NULL,
//             duration_days INT NOT NULL,
//             features TEXT,
//             created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
//         )";
//         $db->exec($sql);

//         // Subscriptions Table
//         $sql = "CREATE TABLE IF NOT EXISTS subscriptions (
//             id INT AUTO_INCREMENT PRIMARY KEY,
//             user_id INT NOT NULL,
//             plan_id INT NOT NULL,
//             status ENUM('active', 'expired', 'cancelled') DEFAULT 'active',
//             start_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
//             end_date DATETIME NULL DEFAULT NULL,
//             payment_gateway ENUM('paystack', 'flutterwave')
//         )";
//         $db->exec($sql);

//         // Seed Plans
//         $count = $db->query("SELECT COUNT(*) FROM plans")->fetchColumn();
//         if ($count == 0) {
//             $sql = "INSERT INTO plans (name, price_usd, price_ngn, duration_days, features) VALUES
//                 ('Basic Consultation', 10.00, 15000.00, 30, 'Basic AI Chat, 5 Patient Limits'),
//                 ('Pro Doctor', 50.00, 75000.00, 30, 'Unlimited AI, Video Calls, 50 Patient Limits'),
//                 ('Enterprise', 100.00, 150000.00, 30, 'Full Access, API Access, Unlimited Patients')";
//             $db->exec($sql);
//         }
//     }
// }
