-- Customer Relationship Management (CRM) Tables
-- Migration: 039_create_crm_tables.sql

-- Customer Segments Table
CREATE TABLE IF NOT EXISTS customer_segments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    criteria TEXT, -- JSON criteria for segment membership
    color VARCHAR(7) DEFAULT '#3B82F6',
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Enhanced Customers Table (extends existing users)
CREATE TABLE IF NOT EXISTS customers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    segment_id INTEGER,
    total_orders INTEGER DEFAULT 0,
    total_spent DECIMAL(12,2) DEFAULT 0.00,
    last_order_date DATE,
    customer_since DATE DEFAULT CURRENT_DATE,
    notes TEXT,
    tags TEXT,
    is_vip BOOLEAN DEFAULT 0,
    preferred_contact_method VARCHAR(20) DEFAULT 'email',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (segment_id) REFERENCES customer_segments(id) ON DELETE SET NULL,
    UNIQUE(vendor_id, user_id)
);

-- Support Ticket Categories
CREATE TABLE IF NOT EXISTS support_ticket_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    color VARCHAR(7) DEFAULT '#3B82F6',
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Support Tickets Table
CREATE TABLE IF NOT EXISTS support_tickets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    customer_id INTEGER NOT NULL,
    assigned_to INTEGER,
    ticket_number VARCHAR(20) UNIQUE,
    subject VARCHAR(200) NOT NULL,
    category VARCHAR(50) DEFAULT 'general',
    priority VARCHAR(20) DEFAULT 'medium',
    status VARCHAR(20) DEFAULT 'open',
    description TEXT,
    resolution TEXT,
    notes TEXT,
    satisfaction_rating INTEGER, -- 1-5 scale
    satisfaction_feedback TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    closed_at DATETIME,
    first_response_at DATETIME,
    last_response_at DATETIME,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- Support Messages Table
CREATE TABLE IF NOT EXISTS support_messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ticket_id INTEGER NOT NULL,
    sender_type VARCHAR(20) NOT NULL, -- 'customer', 'vendor', 'system'
    sender_id INTEGER,
    message TEXT NOT NULL,
    is_internal BOOLEAN DEFAULT 0,
    is_read BOOLEAN DEFAULT 0,
    read_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES support_tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Support Attachments Table
CREATE TABLE IF NOT EXISTS support_attachments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ticket_id INTEGER NOT NULL,
    message_id INTEGER,
    filename VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INTEGER NOT NULL,
    mime_type VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES support_tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (message_id) REFERENCES support_messages(id) ON DELETE CASCADE
);

-- Customer Feedback Table
CREATE TABLE IF NOT EXISTS customer_feedback (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    customer_id INTEGER NOT NULL,
    order_id INTEGER,
    rating INTEGER NOT NULL, -- 1-5 scale
    category VARCHAR(50) DEFAULT 'general',
    title VARCHAR(200),
    feedback TEXT,
    is_public BOOLEAN DEFAULT 1,
    is_verified BOOLEAN DEFAULT 0,
    response TEXT,
    response_date DATETIME,
    helpful_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL
);

-- Feedback Responses Table
CREATE TABLE IF NOT EXISTS feedback_responses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    feedback_id INTEGER NOT NULL,
    vendor_id INTEGER NOT NULL,
    response TEXT NOT NULL,
    is_public BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (feedback_id) REFERENCES customer_feedback(id) ON DELETE CASCADE,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Live Chat Sessions Table
CREATE TABLE IF NOT EXISTS live_chats (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    customer_id INTEGER NOT NULL,
    session_id VARCHAR(100) UNIQUE,
    status VARCHAR(20) DEFAULT 'active', -- 'active', 'waiting', 'closed', 'transferred'
    assigned_to INTEGER,
    priority VARCHAR(20) DEFAULT 'medium',
    subject VARCHAR(200),
    notes TEXT,
    satisfaction_rating INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    closed_at DATETIME,
    last_activity DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- Chat Messages Table
CREATE TABLE IF NOT EXISTS chat_messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    chat_id INTEGER NOT NULL,
    sender_type VARCHAR(20) NOT NULL, -- 'customer', 'vendor', 'system'
    sender_id INTEGER,
    message TEXT NOT NULL,
    message_type VARCHAR(20) DEFAULT 'text', -- 'text', 'image', 'file', 'system'
    file_path VARCHAR(500),
    is_read BOOLEAN DEFAULT 0,
    read_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (chat_id) REFERENCES live_chats(id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Chat Settings Table
CREATE TABLE IF NOT EXISTS chat_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL UNIQUE,
    auto_greeting BOOLEAN DEFAULT 1,
    business_hours VARCHAR(50) DEFAULT '09:00-18:00',
    timezone VARCHAR(50) DEFAULT 'Europe/Istanbul',
    welcome_message TEXT DEFAULT 'Merhaba! Size nasıl yardımcı olabilirim?',
    offline_message TEXT DEFAULT 'Şu anda çevrimdışıyız. Mesajınızı bırakabilirsiniz.',
    auto_close_inactive BOOLEAN DEFAULT 1,
    inactive_timeout INTEGER DEFAULT 3600, -- seconds
    max_concurrent_chats INTEGER DEFAULT 5,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Quick Replies Table
CREATE TABLE IF NOT EXISTS quick_replies (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) DEFAULT 'general',
    content TEXT NOT NULL,
    shortcut VARCHAR(20),
    usage_count INTEGER DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Ticket Templates Table
CREATE TABLE IF NOT EXISTS ticket_templates (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    subject_template VARCHAR(200),
    description_template TEXT,
    is_active BOOLEAN DEFAULT 1,
    usage_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Email Templates Table
CREATE TABLE IF NOT EXISTS email_templates (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    subject VARCHAR(200),
    body_html TEXT,
    body_text TEXT,
    variables TEXT, -- JSON array of available variables
    is_active BOOLEAN DEFAULT 1,
    usage_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- CRM Automation Rules Table
CREATE TABLE IF NOT EXISTS crm_automation_rules (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    trigger_type VARCHAR(50) NOT NULL, -- 'new_ticket', 'ticket_response', 'customer_signup', 'order_placed', etc.
    conditions TEXT, -- JSON conditions
    actions TEXT, -- JSON actions
    is_active BOOLEAN DEFAULT 1,
    execution_count INTEGER DEFAULT 0,
    last_executed DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Automation Log Table
CREATE TABLE IF NOT EXISTS automation_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    rule_id INTEGER NOT NULL,
    trigger_type VARCHAR(50) NOT NULL,
    trigger_data TEXT, -- JSON data that triggered the rule
    actions_executed TEXT, -- JSON actions that were executed
    status VARCHAR(20) DEFAULT 'success', -- 'success', 'failed', 'partial'
    error_message TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (rule_id) REFERENCES crm_automation_rules(id) ON DELETE CASCADE
);

-- Loyalty Programs Table
CREATE TABLE IF NOT EXISTS loyalty_programs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    type VARCHAR(20) DEFAULT 'points', -- 'points', 'tiers', 'cashback'
    rules TEXT, -- JSON rules for earning points/tiers
    benefits TEXT, -- JSON benefits for each level
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- CRM Analytics Table
CREATE TABLE IF NOT EXISTS crm_analytics (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    date DATE NOT NULL,
    tickets_created INTEGER DEFAULT 0,
    tickets_resolved INTEGER DEFAULT 0,
    avg_response_time DECIMAL(5,2) DEFAULT 0.00, -- in hours
    customer_satisfaction DECIMAL(3,2) DEFAULT 0.00, -- average rating
    active_chats INTEGER DEFAULT 0,
    feedback_received INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_customers_vendor_id ON customers(vendor_id);
CREATE INDEX IF NOT EXISTS idx_customers_user_id ON customers(user_id);
CREATE INDEX IF NOT EXISTS idx_customers_segment_id ON customers(segment_id);

CREATE INDEX IF NOT EXISTS idx_support_tickets_vendor_id ON support_tickets(vendor_id);
CREATE INDEX IF NOT EXISTS idx_support_tickets_customer_id ON support_tickets(customer_id);
CREATE INDEX IF NOT EXISTS idx_support_tickets_status ON support_tickets(status);
CREATE INDEX IF NOT EXISTS idx_support_tickets_priority ON support_tickets(priority);

CREATE INDEX IF NOT EXISTS idx_support_messages_ticket_id ON support_messages(ticket_id);
CREATE INDEX IF NOT EXISTS idx_support_messages_sender_type ON support_messages(sender_type);

CREATE INDEX IF NOT EXISTS idx_customer_feedback_vendor_id ON customer_feedback(vendor_id);
CREATE INDEX IF NOT EXISTS idx_customer_feedback_customer_id ON customer_feedback(customer_id);
CREATE INDEX IF NOT EXISTS idx_customer_feedback_rating ON customer_feedback(rating);

CREATE INDEX IF NOT EXISTS idx_live_chats_vendor_id ON live_chats(vendor_id);
CREATE INDEX IF NOT EXISTS idx_live_chats_customer_id ON live_chats(customer_id);
CREATE INDEX IF NOT EXISTS idx_live_chats_status ON live_chats(status);

CREATE INDEX IF NOT EXISTS idx_chat_messages_chat_id ON chat_messages(chat_id);
CREATE INDEX IF NOT EXISTS idx_chat_messages_sender_type ON chat_messages(sender_type);

CREATE INDEX IF NOT EXISTS idx_crm_automation_rules_vendor_id ON crm_automation_rules(vendor_id);
CREATE INDEX IF NOT EXISTS idx_crm_automation_rules_trigger_type ON crm_automation_rules(trigger_type);

CREATE INDEX IF NOT EXISTS idx_crm_analytics_vendor_id ON crm_analytics(vendor_id);
CREATE INDEX IF NOT EXISTS idx_crm_analytics_date ON crm_analytics(date);

-- Insert sample data
INSERT OR IGNORE INTO customer_segments (vendor_id, name, description, color) VALUES
(1, 'VIP Müşteriler', 'Yüksek harcama yapan müşteriler', '#FFD700'),
(1, 'Sadık Müşteriler', 'Düzenli alışveriş yapan müşteriler', '#10B981'),
(1, 'Yeni Müşteriler', 'Son 30 gün içinde kayıt olan müşteriler', '#3B82F6'),
(1, 'Risk Altındaki Müşteriler', 'Uzun süre alışveriş yapmayan müşteriler', '#EF4444');

INSERT OR IGNORE INTO support_ticket_categories (vendor_id, name, description, color) VALUES
(1, 'Genel', 'Genel destek talepleri', '#6B7280'),
(1, 'Teknik Destek', 'Teknik sorunlar ve hatalar', '#3B82F6'),
(1, 'Faturalama', 'Fatura ve ödeme sorunları', '#10B981'),
(1, 'Kargo', 'Kargo ve teslimat sorunları', '#F59E0B'),
(1, 'Ürün', 'Ürün bilgileri ve öneriler', '#8B5CF6'),
(1, 'Hesap', 'Hesap yönetimi sorunları', '#EF4444');

INSERT OR IGNORE INTO ticket_templates (vendor_id, name, category, subject_template, description_template) VALUES
(1, 'Genel Bilgi Talebi', 'general', 'Genel Bilgi Talebi - {customer_name}', 'Merhaba,\n\n{description}\n\nSaygılarımla,\n{customer_name}'),
(1, 'Teknik Destek', 'technical', 'Teknik Destek - {issue_type}', 'Merhaba,\n\nKarşılaştığım sorun:\n{description}\n\nHata mesajı: {error_message}\n\nTarayıcı: {browser}\nİşletim Sistemi: {os}\n\nSaygılarımla,\n{customer_name}'),
(1, 'Fatura Sorunu', 'billing', 'Fatura Sorunu - {invoice_number}', 'Merhaba,\n\nFatura numarası: {invoice_number}\n\nSorun: {description}\n\nSaygılarımla,\n{customer_name}');

INSERT OR IGNORE INTO email_templates (vendor_id, name, category, subject, body_text) VALUES
(1, 'Hoş Geldiniz', 'welcome', 'Hoş geldiniz!', 'Merhaba {customer_name},\n\nPetShop ailesine hoş geldiniz!\n\n{additional_message}\n\nSaygılarımla,\nPetShop Ekibi'),
(1, 'Sipariş Onayı', 'order', 'Siparişiniz Onaylandı - #{order_number}', 'Merhaba {customer_name},\n\nSiparişiniz başarıyla alındı.\n\nSipariş No: {order_number}\nTutar: {order_total}\n\nTahmini teslimat: {delivery_date}\n\nSaygılarımla,\nPetShop Ekibi'),
(1, 'Ticket Yanıtı', 'support', 'Destek Talebiniz Yanıtlandı - #{ticket_number}', 'Merhaba {customer_name},\n\nDestek talebinize yanıt:\n\n{response}\n\nTicket No: {ticket_number}\n\nSaygılarımla,\nDestek Ekibi');

INSERT OR IGNORE INTO quick_replies (vendor_id, name, category, content, shortcut) VALUES
(1, 'Teşekkürler', 'general', 'Teşekkürler, size yardımcı olabildiğim için mutluyum!', 'ty'),
(1, 'Beklemede', 'general', 'Talebinizi inceleyeceğim ve en kısa sürede geri döneceğim.', 'hold'),
(1, 'Çözüldü', 'general', 'Sorununuz çözülmüştür. Başka bir sorunuz varsa çekinmeden sorun!', 'solved'),
(1, 'Bilgi İste', 'general', 'Bu konuda daha detaylı bilgi verebilir misiniz?', 'info');
