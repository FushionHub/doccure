-- Test Users for Authentication Testing
-- Password for all users: admin123
-- Hash: $2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmcKk.I6K

-- Admin User
INSERT INTO users (first_name, last_name, email, password_hash, role, is_verified, created_at)
VALUES ('Admin', 'User', 'admin@doccure.com', 
        '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmcKk.I6K', 
        'admin', 1, NOW())
ON DUPLICATE KEY UPDATE password_hash = '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmcKk.I6K';

-- Doctor User
INSERT INTO users (first_name, last_name, email, password_hash, role, is_verified, created_at)
VALUES ('Dr. John', 'Smith', 'doctor@doccure.com', 
        '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmcKk.I6K', 
        'doctor', 1, NOW())
ON DUPLICATE KEY UPDATE password_hash = '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmcKk.I6K';

-- Patient User
INSERT INTO users (first_name, last_name, email, password_hash, role, is_verified, created_at)
VALUES ('Jane', 'Doe', 'patient@doccure.com', 
        '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmcKk.I6K', 
        'patient', 1, NOW())
ON DUPLICATE KEY UPDATE password_hash = '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmcKk.I6K';

-- Hospital User
INSERT INTO users (first_name, last_name, email, password_hash, role, is_verified, created_at)
VALUES ('City', 'Hospital', 'hospital@doccure.com', 
        '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmcKk.I6K', 
        'hospital', 1, NOW())
ON DUPLICATE KEY UPDATE password_hash = '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmcKk.I6K';

-- Pharmacy User
INSERT INTO users (first_name, last_name, email, password_hash, role, is_verified, created_at)
VALUES ('MedPlus', 'Pharmacy', 'pharmacy@doccure.com', 
        '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmcKk.I6K', 
        'pharmacy', 1, NOW())
ON DUPLICATE KEY UPDATE password_hash = '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5OfmcKk.I6K';

-- Create admin_users entry for admin
INSERT INTO admin_users (user_id, is_super_admin, created_at)
SELECT id, 1, NOW() FROM users WHERE email = 'admin@doccure.com'
ON DUPLICATE KEY UPDATE is_super_admin = 1;

-- Create doctor profile for doctor user
INSERT INTO doctors (user_id, specialty_id, fees_min, fees_max, created_at)
SELECT id, 1, 50, 200, NOW() FROM users WHERE email = 'doctor@doccure.com'
ON DUPLICATE KEY UPDATE specialty_id = 1;

SELECT 'Test users created successfully!' as status;
SELECT 'Login credentials:' as info;
SELECT 'Email: admin@doccure.com, Password: admin123, Role: Admin' as admin;
SELECT 'Email: doctor@doccure.com, Password: admin123, Role: Doctor' as doctor;
SELECT 'Email: patient@doccure.com, Password: admin123, Role: Patient' as patient;
