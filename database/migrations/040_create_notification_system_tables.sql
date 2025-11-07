-- Advanced Notification System Tables
-- Migration: 040_create_notification_system_tables.sql

-- Enhanced Notifications Table (extends existing notifications)
CREATE TABLE IF NOT EXISTS advanced_notifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    category VARCHAR(50) DEFAULT 'general',
    priority VARCHAR(20) DEFAULT 'medium', -- 'low', 'medium', 'high', 'urgent'
    type VARCHAR(50) DEFAULT 'info', -- 'info', 'warning', 'error', 'success'
    channels TEXT, -- JSON array of channels
    recipients TEXT, -- JSON array of recipient data
    data TEXT, -- JSON additional data
    is_read BOOLEAN DEFAULT 0,
    is_clicked BOOLEAN DEFAULT 0,
    read_at DATETIME,
    clicked_at DATETIME,
    expires_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Alert Rules Table
CREATE TABLE IF NOT EXISTS alert_rules (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    alert_type VARCHAR(50) NOT NULL, -- 'threshold', 'condition', 'schedule', 'event'
    condition_data TEXT, -- JSON condition configuration
    threshold_value DECIMAL(10,2),
    template_id INTEGER,
    channels TEXT, -- JSON array of notification channels
    is_active BOOLEAN DEFAULT 1,
    last_triggered DATETIME,
    trigger_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (template_id) REFERENCES alert_templates(id) ON DELETE SET NULL
);

-- Alert Templates Table
CREATE TABLE IF NOT EXISTS alert_templates (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    title_template VARCHAR(200) NOT NULL,
    message_template TEXT NOT NULL,
    channels TEXT, -- JSON array of default channels
    priority VARCHAR(20) DEFAULT 'medium',
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Alert History Table
CREATE TABLE IF NOT EXISTS alert_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    rule_id INTEGER NOT NULL,
    alert_type VARCHAR(50) NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    trigger_data TEXT, -- JSON data that triggered the alert
    channels_used TEXT, -- JSON channels that were used
    status VARCHAR(20) DEFAULT 'sent', -- 'sent', 'delivered', 'failed'
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (rule_id) REFERENCES alert_rules(id) ON DELETE CASCADE
);

-- Reminders Table
CREATE TABLE IF NOT EXISTS reminders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    reminder_type VARCHAR(50) DEFAULT 'task', -- 'task', 'appointment', 'deadline', 'payment'
    reminder_datetime DATETIME NOT NULL,
    repeat_type VARCHAR(20) DEFAULT 'none', -- 'none', 'daily', 'weekly', 'monthly', 'yearly'
    repeat_interval INTEGER DEFAULT 1,
    repeat_until DATETIME,
    channels TEXT, -- JSON array of notification channels
    is_active BOOLEAN DEFAULT 1,
    is_completed BOOLEAN DEFAULT 0,
    completed_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Reminder Templates Table
CREATE TABLE IF NOT EXISTS reminder_templates (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    title_template VARCHAR(200) NOT NULL,
    description_template TEXT,
    default_reminder_type VARCHAR(50) DEFAULT 'task',
    default_repeat_type VARCHAR(20) DEFAULT 'none',
    default_channels TEXT, -- JSON array of default channels
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Notification Settings Table
CREATE TABLE IF NOT EXISTS notification_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    email_notifications BOOLEAN DEFAULT 1,
    sms_notifications BOOLEAN DEFAULT 0,
    push_notifications BOOLEAN DEFAULT 1,
    webhook_notifications BOOLEAN DEFAULT 0,
    quiet_hours_start TIME DEFAULT '22:00:00',
    quiet_hours_end TIME DEFAULT '08:00:00',
    timezone VARCHAR(50) DEFAULT 'Europe/Istanbul',
    language VARCHAR(10) DEFAULT 'tr',
    digest_frequency VARCHAR(20) DEFAULT 'daily', -- 'none', 'hourly', 'daily', 'weekly'
    digest_time TIME DEFAULT '09:00:00',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Notification Channel Settings Table
CREATE TABLE IF NOT EXISTS notification_channel_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    channel VARCHAR(50) NOT NULL, -- 'email', 'sms', 'push', 'webhook', 'slack', 'telegram'
    is_enabled BOOLEAN DEFAULT 1,
    configuration TEXT, -- JSON channel-specific configuration
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE(user_id, channel)
);

-- Notification Subscriptions Table
CREATE TABLE IF NOT EXISTS notification_subscriptions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    category VARCHAR(50) NOT NULL, -- 'general', 'order', 'payment', 'shipping', 'support'
    is_subscribed BOOLEAN DEFAULT 1,
    channels TEXT, -- JSON array of subscribed channels for this category
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE(user_id, category)
);

-- Notification Delivery Log Table
CREATE TABLE IF NOT EXISTS notification_delivery_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    notification_id INTEGER NOT NULL,
    channel VARCHAR(50) NOT NULL,
    recipient VARCHAR(255) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending', -- 'pending', 'sent', 'delivered', 'failed'
    delivery_time INTEGER, -- in milliseconds
    error_message TEXT,
    delivered_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (notification_id) REFERENCES advanced_notifications(id) ON DELETE CASCADE
);

-- Notification Templates Table
CREATE TABLE IF NOT EXISTS notification_templates (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    title_template VARCHAR(200) NOT NULL,
    message_template TEXT NOT NULL,
    channels TEXT, -- JSON array of default channels
    priority VARCHAR(20) DEFAULT 'medium',
    variables TEXT, -- JSON array of available variables
    is_active BOOLEAN DEFAULT 1,
    usage_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Notification Analytics Table
CREATE TABLE IF NOT EXISTS notification_analytics (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    date DATE NOT NULL,
    notifications_sent INTEGER DEFAULT 0,
    notifications_delivered INTEGER DEFAULT 0,
    notifications_read INTEGER DEFAULT 0,
    notifications_clicked INTEGER DEFAULT 0,
    avg_delivery_time DECIMAL(8,2) DEFAULT 0.00, -- in seconds
    delivery_rate DECIMAL(5,2) DEFAULT 0.00,
    read_rate DECIMAL(5,2) DEFAULT 0.00,
    click_rate DECIMAL(5,2) DEFAULT 0.00,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Webhook Endpoints Table
CREATE TABLE IF NOT EXISTS webhook_endpoints (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    name VARCHAR(100) NOT NULL,
    url VARCHAR(500) NOT NULL,
    secret_key VARCHAR(255),
    events TEXT, -- JSON array of subscribed events
    is_active BOOLEAN DEFAULT 1,
    last_triggered DATETIME,
    success_count INTEGER DEFAULT 0,
    failure_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Webhook Delivery Log Table
CREATE TABLE IF NOT EXISTS webhook_delivery_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    endpoint_id INTEGER NOT NULL,
    event_type VARCHAR(100) NOT NULL,
    payload TEXT NOT NULL,
    response_code INTEGER,
    response_body TEXT,
    delivery_time INTEGER, -- in milliseconds
    status VARCHAR(20) DEFAULT 'pending', -- 'pending', 'success', 'failed', 'retrying'
    retry_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (endpoint_id) REFERENCES webhook_endpoints(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_advanced_notifications_user_id ON advanced_notifications(user_id);
CREATE INDEX IF NOT EXISTS idx_advanced_notifications_category ON advanced_notifications(category);
CREATE INDEX IF NOT EXISTS idx_advanced_notifications_is_read ON advanced_notifications(is_read);
CREATE INDEX IF NOT EXISTS idx_advanced_notifications_created_at ON advanced_notifications(created_at);

CREATE INDEX IF NOT EXISTS idx_alert_rules_user_id ON alert_rules(user_id);
CREATE INDEX IF NOT EXISTS idx_alert_rules_alert_type ON alert_rules(alert_type);
CREATE INDEX IF NOT EXISTS idx_alert_rules_is_active ON alert_rules(is_active);

CREATE INDEX IF NOT EXISTS idx_alert_history_user_id ON alert_history(user_id);
CREATE INDEX IF NOT EXISTS idx_alert_history_rule_id ON alert_history(rule_id);
CREATE INDEX IF NOT EXISTS idx_alert_history_created_at ON alert_history(created_at);

CREATE INDEX IF NOT EXISTS idx_reminders_user_id ON reminders(user_id);
CREATE INDEX IF NOT EXISTS idx_reminders_reminder_datetime ON reminders(reminder_datetime);
CREATE INDEX IF NOT EXISTS idx_reminders_is_active ON reminders(is_active);

CREATE INDEX IF NOT EXISTS idx_notification_delivery_log_user_id ON notification_delivery_log(user_id);
CREATE INDEX IF NOT EXISTS idx_notification_delivery_log_channel ON notification_delivery_log(channel);
CREATE INDEX IF NOT EXISTS idx_notification_delivery_log_status ON notification_delivery_log(status);

CREATE INDEX IF NOT EXISTS idx_notification_analytics_user_id ON notification_analytics(user_id);
CREATE INDEX IF NOT EXISTS idx_notification_analytics_date ON notification_analytics(date);

CREATE INDEX IF NOT EXISTS idx_webhook_endpoints_user_id ON webhook_endpoints(user_id);
CREATE INDEX IF NOT EXISTS idx_webhook_endpoints_is_active ON webhook_endpoints(is_active);

-- Insert sample data
INSERT OR IGNORE INTO alert_templates (name, category, title_template, message_template, priority) VALUES
('Düşük Stok Uyarısı', 'inventory', 'Düşük Stok Uyarısı - {product_name}', 'Ürün "{product_name}" stok seviyesi kritik seviyeye düştü. Mevcut stok: {current_stock}, Minimum stok: {min_stock}', 'high'),
('Yeni Sipariş', 'order', 'Yeni Sipariş - #{order_number}', 'Yeni sipariş alındı: #{order_number}. Müşteri: {customer_name}, Tutar: {order_total}', 'medium'),
('Ödeme Hatası', 'payment', 'Ödeme Hatası - #{order_number}', 'Sipariş #{order_number} için ödeme işlemi başarısız. Hata: {error_message}', 'urgent'),
('Kargo Güncellemesi', 'shipping', 'Kargo Durumu Güncellendi', 'Sipariş #{order_number} kargo durumu güncellendi: {shipping_status}', 'low'),
('Sistem Bakımı', 'system', 'Sistem Bakım Uyarısı', 'Sistem bakımı {maintenance_date} tarihinde yapılacaktır. Süre: {maintenance_duration}', 'medium');

INSERT OR IGNORE INTO reminder_templates (name, category, title_template, description_template, default_reminder_type) VALUES
('Ödeme Hatırlatması', 'payment', 'Ödeme Hatırlatması', 'Müşteri {customer_name} için ödeme hatırlatması gönderilecek', 'payment'),
('Randevu Hatırlatması', 'appointment', 'Randevu Hatırlatması', 'Veteriner randevusu hatırlatması: {appointment_time}', 'appointment'),
('Stok Kontrolü', 'inventory', 'Stok Kontrolü', 'Haftalık stok kontrolü yapılacak', 'task'),
('Rapor Hazırlama', 'report', 'Rapor Hazırlama', 'Aylık satış raporu hazırlanacak', 'deadline'),
('Sistem Yedekleme', 'system', 'Sistem Yedekleme', 'Haftalık sistem yedekleme işlemi', 'task');

INSERT OR IGNORE INTO notification_templates (name, category, title_template, message_template, variables) VALUES
('Hoş Geldiniz', 'general', 'Hoş geldiniz!', 'Merhaba {customer_name},\n\nPetShop ailesine hoş geldiniz!\n\n{additional_message}', '["customer_name", "additional_message"]'),
('Sipariş Onayı', 'order', 'Siparişiniz Onaylandı - #{order_number}', 'Merhaba {customer_name},\n\nSiparişiniz başarıyla alındı.\n\nSipariş No: {order_number}\nTutar: {order_total}\nTahmini teslimat: {delivery_date}', '["customer_name", "order_number", "order_total", "delivery_date"]'),
('Kargo Güncellemesi', 'shipping', 'Kargo Durumu Güncellendi - #{order_number}', 'Merhaba {customer_name},\n\nSiparişiniz #{order_number} kargo durumu güncellendi.\n\nYeni durum: {shipping_status}\nTakip numarası: {tracking_number}', '["customer_name", "order_number", "shipping_status", "tracking_number"]'),
('Ödeme Hatası', 'payment', 'Ödeme İşlemi Başarısız - #{order_number}', 'Merhaba {customer_name},\n\nSiparişiniz #{order_number} için ödeme işlemi başarısız olmuştur.\n\nHata: {error_message}\n\nLütfen ödeme bilgilerinizi kontrol ederek tekrar deneyiniz.', '["customer_name", "order_number", "error_message"]');
