-- Site settings table
CREATE TABLE IF NOT EXISTS site_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('text', 'email', 'phone', 'textarea', 'boolean') DEFAULT 'text',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default settings
INSERT INTO site_settings (setting_key, setting_value, setting_type) VALUES
('site_name', 'CourierPro', 'text'),
('site_tagline', 'Professional Courier & Freight Management', 'text'),
('contact_email', 'info@courierpro.com', 'email'),
('contact_phone', '+1 (555) 123-4567', 'phone'),
('support_email', 'support@courierpro.com', 'email'),
('company_address', '123 Business Ave, Suite 100, City, State 12345', 'textarea'),
('meta_description', 'Professional courier and shipping management system with real-time tracking', 'textarea'),
('meta_keywords', 'courier, shipping, tracking, delivery, freight', 'text'),
('facebook_url', '', 'text'),
('twitter_url', '', 'text'),
('linkedin_url', '', 'text')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);