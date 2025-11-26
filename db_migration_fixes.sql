-- Database Migration - Bug Fixes and Enhancements
-- Run this after importing db.sql

-- Add Missing Indexes for Performance
ALTER TABLE appointments ADD INDEX IF NOT EXISTS idx_patient_id (patient_id);
ALTER TABLE appointments ADD INDEX IF NOT EXISTS idx_doctor_id (doctor_id);
ALTER TABLE appointments ADD INDEX IF NOT EXISTS idx_scheduled_at (scheduled_at);
ALTER TABLE appointments ADD INDEX IF NOT EXISTS idx_status (status);

ALTER TABLE chat_messages ADD INDEX IF NOT EXISTS idx_sender_receiver (sender_id, receiver_id);
ALTER TABLE chat_messages ADD INDEX IF NOT EXISTS idx_created_at (created_at);

ALTER TABLE orders ADD INDEX IF NOT EXISTS idx_patient_status (patient_id, status);
ALTER TABLE orders ADD INDEX IF NOT EXISTS idx_created_at (created_at);

ALTER TABLE user_devices ADD INDEX IF NOT EXISTS idx_user_active (user_id, is_active);
ALTER TABLE user_devices ADD INDEX IF NOT EXISTS idx_device_id (device_id);

ALTER TABLE blog_posts ADD INDEX IF NOT EXISTS idx_status (status);
ALTER TABLE blog_posts ADD INDEX IF NOT EXISTS idx_slug (slug);

ALTER TABLE products ADD INDEX IF NOT EXISTS idx_pharmacy_id (pharmacy_id);
ALTER TABLE products ADD INDEX IF NOT EXISTS idx_name (name);

-- Add Missing Foreign Keys
ALTER TABLE appointments 
  ADD CONSTRAINT IF NOT EXISTS fk_app_patient FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
  ADD CONSTRAINT IF NOT EXISTS fk_app_doctor FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE CASCADE;

ALTER TABLE blog_posts 
  ADD CONSTRAINT IF NOT EXISTS fk_blog_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL;

ALTER TABLE admin_logs
  ADD CONSTRAINT IF NOT EXISTS fk_admin_user FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL;

-- Add Pregnancy Tracking Table
CREATE TABLE IF NOT EXISTS pregnancy_tracking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    current_week INT CHECK (current_week BETWEEN 1 AND 42),
    due_date DATE,
    last_period_date DATE,
    notes TEXT,
    risk_level ENUM('low', 'medium', 'high') DEFAULT 'low',
    doctor_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_user_pregnancy (user_id)
);

-- Add Pregnancy Appointments
CREATE TABLE IF NOT EXISTS pregnancy_appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pregnancy_id INT NOT NULL,
    appointment_date DATETIME NOT NULL,
    appointment_type ENUM('checkup', 'ultrasound', 'test', 'consultation') DEFAULT 'checkup',
    notes TEXT,
    completed BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pregnancy_id) REFERENCES pregnancy_tracking(id) ON DELETE CASCADE,
    INDEX idx_pregnancy_date (pregnancy_id, appointment_date)
);

-- Add Pregnancy Health Records
CREATE TABLE IF NOT EXISTS pregnancy_health_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pregnancy_id INT NOT NULL,
    record_date DATE NOT NULL,
    weight_kg DECIMAL(5,2),
    blood_pressure VARCHAR(20),
    glucose_level DECIMAL(5,2),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pregnancy_id) REFERENCES pregnancy_tracking(id) ON DELETE CASCADE,
    INDEX idx_pregnancy_record_date (pregnancy_id, record_date)
);

-- Add Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    permissions JSON,
    last_login TIMESTAMP NULL,
    is_super_admin BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_admin_user (user_id)
);

-- Add System Settings Table
CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Default System Settings
INSERT IGNORE INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
('site_name', 'Doccure', 'string', 'Website name'),
('site_email', 'admin@doccure.com', 'string', 'Admin email address'),
('maintenance_mode', '0', 'boolean', 'Enable maintenance mode'),
('max_upload_size', '10485760', 'number', 'Maximum file upload size in bytes'),
('session_timeout', '1800', 'number', 'Session timeout in seconds'),
('enable_registration', '1', 'boolean', 'Allow new user registration'),
('enable_pregnancy_tracking', '1', 'boolean', 'Enable pregnancy tracking feature');

-- Add Activity Log Table
CREATE TABLE IF NOT EXISTS activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255) NOT NULL,
    entity_type VARCHAR(100),
    entity_id INT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_action (user_id, action),
    INDEX idx_created_at (created_at)
);

-- Add Error Log Table
CREATE TABLE IF NOT EXISTS error_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    error_type VARCHAR(100),
    error_message TEXT,
    file_path VARCHAR(255),
    line_number INT,
    stack_trace TEXT,
    user_id INT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_error_type (error_type),
    INDEX idx_created_at (created_at)
);

-- Update Users Table - Add Missing Columns
ALTER TABLE users 
  ADD COLUMN IF NOT EXISTS two_factor_enabled BOOLEAN DEFAULT 0,
  ADD COLUMN IF NOT EXISTS email_verified_at TIMESTAMP NULL,
  ADD COLUMN IF NOT EXISTS last_login TIMESTAMP NULL,
  ADD COLUMN IF NOT EXISTS failed_login_attempts INT DEFAULT 0,
  ADD COLUMN IF NOT EXISTS locked_until TIMESTAMP NULL;

-- Add Notifications Table
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    notification_type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
    is_read BOOLEAN DEFAULT 0,
    action_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_read (user_id, is_read),
    INDEX idx_created_at (created_at)
);

-- Add File Uploads Table
CREATE TABLE IF NOT EXISTS file_uploads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(100),
    file_size INT,
    entity_type VARCHAR(100),
    entity_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_entity (user_id, entity_type, entity_id)
);

-- Update Appointments Table - Add Reminder Sent Flag
ALTER TABLE appointments 
  ADD COLUMN IF NOT EXISTS reminder_sent BOOLEAN DEFAULT 0,
  ADD COLUMN IF NOT EXISTS cancelled_at TIMESTAMP NULL,
  ADD COLUMN IF NOT EXISTS cancellation_reason TEXT;

-- Create View for Active Pregnancies
CREATE OR REPLACE VIEW active_pregnancies AS
SELECT 
    pt.*,
    u.first_name,
    u.last_name,
    u.email,
    u.phone,
    TIMESTAMPDIFF(WEEK, pt.last_period_date, CURDATE()) as calculated_week,
    DATEDIFF(pt.due_date, CURDATE()) as days_until_due
FROM pregnancy_tracking pt
JOIN users u ON pt.user_id = u.id
WHERE pt.due_date >= CURDATE()
ORDER BY pt.due_date ASC;

-- Create View for Admin Dashboard Stats
CREATE OR REPLACE VIEW admin_dashboard_stats AS
SELECT 
    (SELECT COUNT(*) FROM users WHERE role = 'doctor') as total_doctors,
    (SELECT COUNT(*) FROM users WHERE role = 'patient') as total_patients,
    (SELECT COUNT(*) FROM appointments WHERE status = 'pending') as pending_appointments,
    (SELECT COUNT(*) FROM appointments WHERE DATE(scheduled_at) = CURDATE()) as today_appointments,
    (SELECT SUM(total_amount) FROM orders WHERE status = 'paid') as total_revenue,
    (SELECT COUNT(*) FROM pregnancy_tracking WHERE due_date >= CURDATE()) as active_pregnancies;

-- Add Triggers for Updated_at
DELIMITER $$

CREATE TRIGGER IF NOT EXISTS users_updated_at 
BEFORE UPDATE ON users
FOR EACH ROW
BEGIN
    SET NEW.updated_at = CURRENT_TIMESTAMP;
END$$

CREATE TRIGGER IF NOT EXISTS pregnancy_tracking_updated_at 
BEFORE UPDATE ON pregnancy_tracking
FOR EACH ROW
BEGIN
    SET NEW.updated_at = CURRENT_TIMESTAMP;
END$$

DELIMITER ;

-- Optimize Tables
OPTIMIZE TABLE users;
OPTIMIZE TABLE appointments;
OPTIMIZE TABLE chat_messages;
OPTIMIZE TABLE orders;
OPTIMIZE TABLE products;

-- Migration Complete
SELECT 'Database migration completed successfully!' as status;
