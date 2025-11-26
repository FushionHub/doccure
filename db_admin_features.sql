-- Additional Tables for Admin Communication & CMS Features

-- Email Templates
CREATE TABLE IF NOT EXISTS email_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    template_name VARCHAR(100) UNIQUE NOT NULL,
    subject VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    variables JSON,
    category ENUM('system', 'marketing', 'notification', 'custom') DEFAULT 'custom',
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Email Queue
CREATE TABLE IF NOT EXISTS email_queue (
    id INT AUTO_INCREMENT PRIMARY KEY,
    recipient_email VARCHAR(255) NOT NULL,
    recipient_name VARCHAR(255),
    subject VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    template_id INT,
    status ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
    sent_at TIMESTAMP NULL,
    error_message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (template_id) REFERENCES email_templates(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);

-- Admin Chat Messages
CREATE TABLE IF NOT EXISTS admin_chat_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    recipient_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT 0,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (recipient_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_admin_recipient (admin_id, recipient_id),
    INDEX idx_created_at (created_at)
);

-- CMS Pages
CREATE TABLE IF NOT EXISTS cms_pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_slug VARCHAR(100) UNIQUE NOT NULL,
    page_title VARCHAR(255) NOT NULL,
    page_content LONGTEXT,
    meta_description TEXT,
    meta_keywords TEXT,
    is_published BOOLEAN DEFAULT 0,
    author_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_slug (page_slug),
    INDEX idx_published (is_published)
);

-- CMS Widgets
CREATE TABLE IF NOT EXISTS cms_widgets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    widget_name VARCHAR(100) NOT NULL,
    widget_type ENUM('text', 'html', 'image', 'slider', 'testimonial', 'stats') NOT NULL,
    widget_content TEXT,
    widget_position VARCHAR(50),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_position (widget_position),
    INDEX idx_order (display_order)
);

-- Automated Tasks
CREATE TABLE IF NOT EXISTS automated_tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_name VARCHAR(100) NOT NULL,
    task_type ENUM('email', 'notification', 'backup', 'cleanup', 'report', 'ai_blog') NOT NULL,
    task_schedule VARCHAR(50) NOT NULL,
    task_config JSON,
    is_active BOOLEAN DEFAULT 1,
    last_run TIMESTAMP NULL,
    next_run TIMESTAMP NULL,
    run_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_active (is_active),
    INDEX idx_next_run (next_run)
);

-- Broadcast Messages
CREATE TABLE IF NOT EXISTS broadcast_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    recipient_type ENUM('all', 'doctors', 'patients', 'hospitals', 'pharmacy', 'specific') NOT NULL,
    specific_users JSON,
    message_type ENUM('email', 'notification', 'sms') NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('draft', 'scheduled', 'sent') DEFAULT 'draft',
    scheduled_at TIMESTAMP NULL,
    sent_at TIMESTAMP NULL,
    recipients_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_scheduled (scheduled_at)
);

-- AI Chat History
CREATE TABLE IF NOT EXISTS ai_chat_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    session_id VARCHAR(100),
    message TEXT NOT NULL,
    response TEXT NOT NULL,
    ai_model VARCHAR(50),
    context_type ENUM('general', 'medical', 'pregnancy', 'mental_health') DEFAULT 'general',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_session (user_id, session_id),
    INDEX idx_created_at (created_at)
);

-- AI Configuration
CREATE TABLE IF NOT EXISTS ai_configuration (
    id INT AUTO_INCREMENT PRIMARY KEY,
    config_key VARCHAR(100) UNIQUE NOT NULL,
    config_value TEXT,
    config_type ENUM('api_key', 'model', 'prompt', 'setting') NOT NULL,
    description TEXT,
    is_active BOOLEAN DEFAULT 1,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Default Email Templates
INSERT IGNORE INTO email_templates (template_name, subject, body, variables, category) VALUES
('welcome_email', 'Welcome to Doccure!', 
 'Hello {{name}},\n\nWelcome to Doccure! We are excited to have you on board.\n\nBest regards,\nDoccure Team', 
 '["name"]', 'system'),

('appointment_reminder', 'Appointment Reminder', 
 'Hello {{patient_name}},\n\nThis is a reminder for your appointment with Dr. {{doctor_name}} on {{date}} at {{time}}.\n\nPlease arrive 10 minutes early.\n\nBest regards,\nDoccure Team', 
 '["patient_name", "doctor_name", "date", "time"]', 'notification'),

('pregnancy_weekly_tip', 'Your Weekly Pregnancy Tip - Week {{week}}', 
 'Hello {{name}},\n\nCongratulations on reaching week {{week}} of your pregnancy!\n\n{{tip}}\n\nStay healthy!\nDoccure Team', 
 '["name", "week", "tip"]', 'notification'),

('doctor_verification', 'Your Account Has Been Verified', 
 'Hello Dr. {{name}},\n\nYour account has been verified! You can now start accepting patients.\n\nBest regards,\nDoccure Team', 
 '["name"]', 'system');

-- Insert Default Automated Tasks
INSERT IGNORE INTO automated_tasks (task_name, task_type, task_schedule, task_config, is_active) VALUES
('Daily Appointment Reminders', 'email', 'daily 08:00', 
 '{"template": "appointment_reminder", "hours_before": 24}', 1),

('Weekly Pregnancy Tips', 'email', 'weekly monday 09:00', 
 '{"template": "pregnancy_weekly_tip"}', 1),

('Daily Database Backup', 'backup', 'daily 02:00', 
 '{"retention_days": 30}', 1),

('Monthly Cleanup', 'cleanup', 'monthly 1st 03:00', 
 '{"delete_old_logs": true, "days": 90}', 1),

('AI Blog Generation', 'ai_blog', 'daily 10:00', 
 '{"topics": ["health", "wellness", "pregnancy"], "count": 1}', 1);

-- Insert Default AI Configuration
INSERT IGNORE INTO ai_configuration (config_key, config_value, config_type, description, is_active) VALUES
('openai_api_key', '', 'api_key', 'OpenAI API Key', 0),
('gemini_api_key', '', 'api_key', 'Google Gemini API Key', 1),
('default_ai_model', 'gemini-pro', 'model', 'Default AI Model', 1),
('max_tokens', '2000', 'setting', 'Maximum tokens per request', 1),
('temperature', '0.7', 'setting', 'AI response temperature', 1),
('enable_ai_chat', '1', 'setting', 'Enable AI chat feature', 1),
('enable_ai_diagnosis', '1', 'setting', 'Enable AI diagnosis', 1),
('enable_pregnancy_ai', '1', 'setting', 'Enable pregnancy AI assistant', 1);

-- Create Indexes for Performance
CREATE INDEX idx_email_queue_status ON email_queue(status, created_at);
CREATE INDEX idx_broadcast_recipient_type ON broadcast_messages(recipient_type, status);
CREATE INDEX idx_ai_chat_context ON ai_chat_history(context_type, created_at);

-- Migration Complete
SELECT 'Admin communication and CMS tables created successfully!' as status;
