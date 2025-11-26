-- Final Database Schema: API, Thermal Imaging, and Developer Features

-- API Keys Table
CREATE TABLE IF NOT EXISTS api_keys (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    api_key VARCHAR(64) UNIQUE NOT NULL,
    app_name VARCHAR(100),
    rate_limit INT DEFAULT 1000,
    is_active BOOLEAN DEFAULT 1,
    last_used TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_api_key (api_key),
    INDEX idx_user (user_id)
);

-- API Requests Log
CREATE TABLE IF NOT EXISTS api_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    api_key_id INT NOT NULL,
    endpoint VARCHAR(255),
    method VARCHAR(10),
    ip_address VARCHAR(45),
    response_code INT,
    response_time INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (api_key_id) REFERENCES api_keys(id) ON DELETE CASCADE,
    INDEX idx_api_key_date (api_key_id, created_at),
    INDEX idx_created_at (created_at)
);

-- AI Thermal Analysis Table
CREATE TABLE IF NOT EXISTS ai_thermal_analysis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    analysis_result JSON,
    temperature_data JSON,
    anomalies_detected INT DEFAULT 0,
    overall_status VARCHAR(50),
    confidence_score DECIMAL(3,2),
    reviewed_by_doctor INT,
    doctor_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewed_by_doctor) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_date (user_id, created_at)
);

-- Developer Applications
CREATE TABLE IF NOT EXISTS developer_apps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    app_name VARCHAR(100) NOT NULL,
    app_description TEXT,
    app_url VARCHAR(255),
    webhook_url VARCHAR(255),
    is_approved BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id)
);

-- Webhooks
CREATE TABLE IF NOT EXISTS webhooks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    app_id INT NOT NULL,
    event_type VARCHAR(50) NOT NULL,
    url VARCHAR(255) NOT NULL,
    secret_key VARCHAR(64),
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (app_id) REFERENCES developer_apps(id) ON DELETE CASCADE,
    INDEX idx_app_event (app_id, event_type)
);

-- Webhook Deliveries
CREATE TABLE IF NOT EXISTS webhook_deliveries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    webhook_id INT NOT NULL,
    payload JSON,
    response_code INT,
    response_body TEXT,
    delivered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (webhook_id) REFERENCES webhooks(id) ON DELETE CASCADE,
    INDEX idx_webhook_date (webhook_id, delivered_at)
);

-- AI Model Configurations
CREATE TABLE IF NOT EXISTS ai_model_configs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    model_name VARCHAR(100) UNIQUE NOT NULL,
    model_type ENUM('xray', 'dental', 'thermal', 'general', 'diagnosis') NOT NULL,
    model_version VARCHAR(20),
    endpoint_url VARCHAR(255),
    api_key VARCHAR(255),
    confidence_threshold DECIMAL(3,2) DEFAULT 0.70,
    is_active BOOLEAN DEFAULT 1,
    config_json JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_type (model_type),
    INDEX idx_active (is_active)
);

-- Insert Default AI Model Configurations
INSERT IGNORE INTO ai_model_configs (model_name, model_type, model_version, confidence_threshold, is_active, config_json) VALUES
('xray_analyzer_v1', 'xray', '1.0.0', 0.85, 1, '{"max_image_size": 10485760, "supported_formats": ["jpg", "png"]}'),
('dental_analyzer_v1', 'dental', '1.0.0', 0.80, 1, '{"max_image_size": 10485760, "supported_formats": ["jpg", "png"]}'),
('thermal_analyzer_v1', 'thermal', '1.0.0', 0.90, 1, '{"max_image_size": 10485760, "temp_range": [35, 42]}'),
('symptom_analyzer_v1', 'diagnosis', '1.0.0', 0.75, 1, '{"max_symptoms": 10}'),
('pregnancy_assistant_v1', 'general', '1.0.0', 0.70, 1, '{"weeks_range": [1, 42]}');

-- Create Indexes for Performance
CREATE INDEX idx_thermal_user ON ai_thermal_analysis(user_id, created_at);
CREATE INDEX idx_api_requests_key_date ON api_requests(api_key_id, created_at);
CREATE INDEX idx_webhooks_active ON webhooks(is_active, event_type);

-- Migration Complete
SELECT 'API, Thermal Imaging, and Developer features database created successfully!' as status;
SELECT 'Total AI Models Configured: 5' as ai_models;
SELECT 'API System: Ready' as api_status;
SELECT 'Developer Console: Ready' as dev_console;
