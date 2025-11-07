-- Multi-Platform Support Tables
-- Migration: 043_create_multi_platform_tables.sql

-- Platform Connections Table
CREATE TABLE IF NOT EXISTS platform_connections (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    platform_name VARCHAR(100) NOT NULL, -- 'amazon', 'ebay', 'trendyol', 'hepsiburada'
    platform_type VARCHAR(50) NOT NULL, -- 'marketplace', 'ecommerce', 'social', 'advertising'
    api_key VARCHAR(255) NOT NULL,
    api_secret VARCHAR(255),
    store_id VARCHAR(100),
    access_token TEXT,
    refresh_token TEXT,
    settings TEXT, -- JSON configuration settings
    is_active BOOLEAN DEFAULT 1,
    connected_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    disconnected_at DATETIME,
    last_sync_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Platform Statistics Table
CREATE TABLE IF NOT EXISTS platform_stats (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    connection_id INTEGER NOT NULL,
    total_products INTEGER DEFAULT 0,
    total_orders INTEGER DEFAULT 0,
    total_sales DECIMAL(12,2) DEFAULT 0.00,
    active_listings INTEGER DEFAULT 0,
    pending_orders INTEGER DEFAULT 0,
    last_sync_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (connection_id) REFERENCES platform_connections(id) ON DELETE CASCADE
);

-- Sync History Table
CREATE TABLE IF NOT EXISTS sync_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    connection_id INTEGER NOT NULL,
    sync_type VARCHAR(50) NOT NULL, -- 'full', 'incremental', 'products', 'orders', 'inventory', 'pricing'
    status VARCHAR(20) DEFAULT 'pending', -- 'pending', 'running', 'success', 'failed', 'cancelled'
    items_processed INTEGER DEFAULT 0,
    items_successful INTEGER DEFAULT 0,
    items_failed INTEGER DEFAULT 0,
    sync_duration INTEGER, -- seconds
    message TEXT,
    sync_data TEXT, -- JSON sync details
    started_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (connection_id) REFERENCES platform_connections(id) ON DELETE CASCADE
);

-- Sync Errors Table
CREATE TABLE IF NOT EXISTS sync_errors (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    connection_id INTEGER NOT NULL,
    sync_type VARCHAR(50) NOT NULL,
    error_type VARCHAR(50) NOT NULL, -- 'api_error', 'validation_error', 'timeout', 'network_error'
    error_message TEXT NOT NULL,
    error_data TEXT, -- JSON error details
    item_id VARCHAR(100), -- ID of the item that caused the error
    is_resolved BOOLEAN DEFAULT 0,
    resolved_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (connection_id) REFERENCES platform_connections(id) ON DELETE CASCADE
);

-- Sync Settings Table
CREATE TABLE IF NOT EXISTS sync_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    auto_sync_enabled BOOLEAN DEFAULT 1,
    sync_frequency VARCHAR(20) DEFAULT 'hourly', -- 'manual', 'hourly', 'daily', 'weekly'
    sync_products BOOLEAN DEFAULT 1,
    sync_orders BOOLEAN DEFAULT 1,
    sync_inventory BOOLEAN DEFAULT 1,
    sync_pricing BOOLEAN DEFAULT 1,
    sync_customers BOOLEAN DEFAULT 0,
    conflict_resolution VARCHAR(20) DEFAULT 'manual', -- 'manual', 'platform_wins', 'local_wins'
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Product Mapping Table
CREATE TABLE IF NOT EXISTS product_mapping (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    local_product_id INTEGER NOT NULL,
    platform_id INTEGER NOT NULL,
    platform_product_id VARCHAR(100) NOT NULL,
    platform_sku VARCHAR(100),
    sync_status VARCHAR(20) DEFAULT 'synced', -- 'synced', 'pending', 'failed', 'conflict'
    last_sync_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (platform_id) REFERENCES platform_connections(id) ON DELETE CASCADE
);

-- Order Mapping Table
CREATE TABLE IF NOT EXISTS order_mapping (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    local_order_id INTEGER NOT NULL,
    platform_id INTEGER NOT NULL,
    platform_order_id VARCHAR(100) NOT NULL,
    platform_order_number VARCHAR(100),
    sync_status VARCHAR(20) DEFAULT 'synced',
    order_status VARCHAR(50),
    last_sync_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (platform_id) REFERENCES platform_connections(id) ON DELETE CASCADE
);

-- Inventory Sync Rules Table
CREATE TABLE IF NOT EXISTS inventory_sync_rules (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    platform_id INTEGER NOT NULL,
    rule_type VARCHAR(50) NOT NULL, -- 'auto_sync', 'manual_sync', 'threshold_based'
    source_field VARCHAR(100) NOT NULL, -- 'local_stock', 'local_reserved'
    target_field VARCHAR(100) NOT NULL, -- 'platform_stock', 'platform_available'
    sync_direction VARCHAR(20) DEFAULT 'both', -- 'to_platform', 'from_platform', 'both'
    threshold_value INTEGER DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (platform_id) REFERENCES platform_connections(id) ON DELETE CASCADE
);

-- Pricing Sync Rules Table
CREATE TABLE IF NOT EXISTS pricing_sync_rules (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    platform_id INTEGER NOT NULL,
    rule_type VARCHAR(50) NOT NULL, -- 'fixed_markup', 'percentage_markup', 'dynamic_pricing'
    markup_type VARCHAR(20) DEFAULT 'percentage', -- 'fixed', 'percentage'
    markup_value DECIMAL(8,2) DEFAULT 0.00,
    minimum_price DECIMAL(10,2),
    maximum_price DECIMAL(10,2),
    currency VARCHAR(3) DEFAULT 'TRY',
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (platform_id) REFERENCES platform_connections(id) ON DELETE CASCADE
);

-- Inventory Sync Table
CREATE TABLE IF NOT EXISTS inventory_sync (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    platform_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    local_stock INTEGER DEFAULT 0,
    platform_stock INTEGER DEFAULT 0,
    reserved_stock INTEGER DEFAULT 0,
    last_sync DATETIME DEFAULT CURRENT_TIMESTAMP,
    sync_status VARCHAR(20) DEFAULT 'synced',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (platform_id) REFERENCES platform_connections(id) ON DELETE CASCADE
);

-- Pricing Sync Table
CREATE TABLE IF NOT EXISTS pricing_sync (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    platform_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    local_price DECIMAL(10,2) DEFAULT 0.00,
    platform_price DECIMAL(10,2) DEFAULT 0.00,
    markup_applied DECIMAL(8,2) DEFAULT 0.00,
    last_sync DATETIME DEFAULT CURRENT_TIMESTAMP,
    sync_status VARCHAR(20) DEFAULT 'synced',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (platform_id) REFERENCES platform_connections(id) ON DELETE CASCADE
);

-- Order Sync Table
CREATE TABLE IF NOT EXISTS order_sync (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    platform_id INTEGER NOT NULL,
    order_id INTEGER NOT NULL,
    platform_order_id VARCHAR(100) NOT NULL,
    sync_direction VARCHAR(20) DEFAULT 'from_platform', -- 'to_platform', 'from_platform', 'both'
    last_sync DATETIME DEFAULT CURRENT_TIMESTAMP,
    sync_status VARCHAR(20) DEFAULT 'synced',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (platform_id) REFERENCES platform_connections(id) ON DELETE CASCADE
);

-- Stock Alerts Table
CREATE TABLE IF NOT EXISTS stock_alerts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    platform_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    alert_type VARCHAR(50) NOT NULL, -- 'low_stock', 'out_of_stock', 'overstock'
    current_stock INTEGER DEFAULT 0,
    threshold_stock INTEGER DEFAULT 0,
    message TEXT,
    is_resolved BOOLEAN DEFAULT 0,
    resolved_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (platform_id) REFERENCES platform_connections(id) ON DELETE CASCADE
);

-- Price Alerts Table
CREATE TABLE IF NOT EXISTS price_alerts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    platform_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    alert_type VARCHAR(50) NOT NULL, -- 'price_increase', 'price_decrease', 'competitor_price'
    current_price DECIMAL(10,2) DEFAULT 0.00,
    competitor_price DECIMAL(10,2) DEFAULT 0.00,
    price_difference DECIMAL(8,2) DEFAULT 0.00,
    message TEXT,
    is_resolved BOOLEAN DEFAULT 0,
    resolved_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (platform_id) REFERENCES platform_connections(id) ON DELETE CASCADE
);

-- API Keys Table
CREATE TABLE IF NOT EXISTS api_keys (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    key_name VARCHAR(100) NOT NULL,
    api_key VARCHAR(255) NOT NULL UNIQUE,
    permissions TEXT, -- JSON array of permissions
    usage_limit INTEGER DEFAULT 1000, -- requests per hour
    usage_count INTEGER DEFAULT 0,
    expiry_date DATETIME,
    is_active BOOLEAN DEFAULT 1,
    revoked_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- API Usage Log Table
CREATE TABLE IF NOT EXISTS api_usage_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    platform_id INTEGER,
    api_key_id INTEGER,
    endpoint VARCHAR(200) NOT NULL,
    method VARCHAR(10) NOT NULL,
    request_data TEXT, -- JSON request data
    response_code INTEGER,
    response_data TEXT, -- JSON response data
    response_time INTEGER, -- milliseconds
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (platform_id) REFERENCES platform_connections(id) ON DELETE CASCADE,
    FOREIGN KEY (api_key_id) REFERENCES api_keys(id) ON DELETE CASCADE
);

-- Webhook Endpoints Table
CREATE TABLE IF NOT EXISTS webhook_endpoints (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    platform_id INTEGER,
    endpoint_name VARCHAR(100) NOT NULL,
    webhook_url VARCHAR(500) NOT NULL,
    events TEXT, -- JSON array of subscribed events
    secret_key VARCHAR(255),
    is_active BOOLEAN DEFAULT 1,
    last_triggered DATETIME,
    success_count INTEGER DEFAULT 0,
    failure_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (platform_id) REFERENCES platform_connections(id) ON DELETE CASCADE
);

-- Webhook Delivery Log Table
CREATE TABLE IF NOT EXISTS webhook_delivery_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    endpoint_id INTEGER NOT NULL,
    event_type VARCHAR(100) NOT NULL,
    payload TEXT NOT NULL, -- JSON payload
    response_code INTEGER,
    response_body TEXT,
    delivery_time INTEGER, -- milliseconds
    status VARCHAR(20) DEFAULT 'pending', -- 'pending', 'delivered', 'failed', 'retrying'
    retry_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (endpoint_id) REFERENCES webhook_endpoints(id) ON DELETE CASCADE
);

-- Platform Categories Table
CREATE TABLE IF NOT EXISTS platform_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    display_name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(100),
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_platform_connections_user_id ON platform_connections(user_id);
CREATE INDEX IF NOT EXISTS idx_platform_connections_platform_name ON platform_connections(platform_name);
CREATE INDEX IF NOT EXISTS idx_platform_connections_is_active ON platform_connections(is_active);

CREATE INDEX IF NOT EXISTS idx_sync_history_connection_id ON sync_history(connection_id);
CREATE INDEX IF NOT EXISTS idx_sync_history_sync_type ON sync_history(sync_type);
CREATE INDEX IF NOT EXISTS idx_sync_history_status ON sync_history(status);
CREATE INDEX IF NOT EXISTS idx_sync_history_created_at ON sync_history(created_at);

CREATE INDEX IF NOT EXISTS idx_sync_errors_connection_id ON sync_errors(connection_id);
CREATE INDEX IF NOT EXISTS idx_sync_errors_error_type ON sync_errors(error_type);
CREATE INDEX IF NOT EXISTS idx_sync_errors_is_resolved ON sync_errors(is_resolved);

CREATE INDEX IF NOT EXISTS idx_product_mapping_user_id ON product_mapping(user_id);
CREATE INDEX IF NOT EXISTS idx_product_mapping_platform_id ON product_mapping(platform_id);
CREATE INDEX IF NOT EXISTS idx_product_mapping_local_product_id ON product_mapping(local_product_id);

CREATE INDEX IF NOT EXISTS idx_order_mapping_user_id ON order_mapping(user_id);
CREATE INDEX IF NOT EXISTS idx_order_mapping_platform_id ON order_mapping(platform_id);
CREATE INDEX IF NOT EXISTS idx_order_mapping_local_order_id ON order_mapping(local_order_id);

CREATE INDEX IF NOT EXISTS idx_inventory_sync_user_id ON inventory_sync(user_id);
CREATE INDEX IF NOT EXISTS idx_inventory_sync_platform_id ON inventory_sync(platform_id);
CREATE INDEX IF NOT EXISTS idx_inventory_sync_product_id ON inventory_sync(product_id);

CREATE INDEX IF NOT EXISTS idx_pricing_sync_user_id ON pricing_sync(user_id);
CREATE INDEX IF NOT EXISTS idx_pricing_sync_platform_id ON pricing_sync(platform_id);
CREATE INDEX IF NOT EXISTS idx_pricing_sync_product_id ON pricing_sync(product_id);

CREATE INDEX IF NOT EXISTS idx_api_keys_user_id ON api_keys(user_id);
CREATE INDEX IF NOT EXISTS idx_api_keys_api_key ON api_keys(api_key);
CREATE INDEX IF NOT EXISTS idx_api_keys_is_active ON api_keys(is_active);

CREATE INDEX IF NOT EXISTS idx_api_usage_log_user_id ON api_usage_log(user_id);
CREATE INDEX IF NOT EXISTS idx_api_usage_log_platform_id ON api_usage_log(platform_id);
CREATE INDEX IF NOT EXISTS idx_api_usage_log_created_at ON api_usage_log(created_at);

CREATE INDEX IF NOT EXISTS idx_webhook_endpoints_user_id ON webhook_endpoints(user_id);
-- CREATE INDEX IF NOT EXISTS idx_webhook_endpoints_platform_id ON webhook_endpoints(platform_id);
CREATE INDEX IF NOT EXISTS idx_webhook_endpoints_is_active ON webhook_endpoints(is_active);

-- Insert sample data
INSERT OR IGNORE INTO platform_categories (name, display_name, description, icon) VALUES
('marketplace', 'Pazar Yeri', 'Amazon, eBay, Trendyol gibi pazar yerleri', 'fas fa-store'),
('ecommerce', 'E-ticaret Platformu', 'Shopify, WooCommerce gibi e-ticaret platformları', 'fas fa-shopping-cart'),
('social', 'Sosyal Medya', 'Facebook, Instagram gibi sosyal medya platformları', 'fas fa-share-alt'),
('advertising', 'Reklam Platformu', 'Google Ads, Facebook Ads gibi reklam platformları', 'fas fa-bullhorn');

INSERT OR IGNORE INTO sync_settings (user_id, auto_sync_enabled, sync_frequency, sync_products, sync_orders, sync_inventory, sync_pricing) VALUES
(1, 1, 'hourly', 1, 1, 1, 1);

INSERT OR IGNORE INTO inventory_sync_rules (user_id, platform_id, rule_type, source_field, target_field, sync_direction, threshold_value) VALUES
(1, 1, 'auto_sync', 'local_stock', 'platform_stock', 'both', 5);

INSERT OR IGNORE INTO pricing_sync_rules (user_id, platform_id, rule_type, markup_type, markup_value, currency) VALUES
(1, 1, 'percentage_markup', 'percentage', 10.00, 'TRY');
