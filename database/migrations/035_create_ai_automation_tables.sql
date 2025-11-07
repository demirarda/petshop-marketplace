-- AI and Automation Tables

-- AI Pricing Settings
CREATE TABLE IF NOT EXISTS ai_pricing_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL UNIQUE,
    is_enabled BOOLEAN DEFAULT 0,
    pricing_strategy VARCHAR(50) DEFAULT 'competitive', -- competitive, premium, volume_based
    min_margin_percentage DECIMAL(5,2) DEFAULT 10.00,
    max_margin_percentage DECIMAL(5,2) DEFAULT 50.00,
    competitor_tracking BOOLEAN DEFAULT 1,
    demand_based_pricing BOOLEAN DEFAULT 1,
    seasonal_adjustments BOOLEAN DEFAULT 1,
    price_change_threshold DECIMAL(5,2) DEFAULT 5.00,
    auto_approve_changes BOOLEAN DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- AI Price Changes Log
CREATE TABLE IF NOT EXISTS ai_price_changes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    old_price DECIMAL(10,2) NOT NULL,
    new_price DECIMAL(10,2) NOT NULL,
    change_percentage DECIMAL(5,2),
    change_reason TEXT,
    ai_confidence INTEGER DEFAULT 0, -- 0-100
    market_analysis TEXT,
    competitor_data TEXT, -- JSON
    approved_by_user BOOLEAN DEFAULT 0,
    approved_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- AI Inventory Settings
CREATE TABLE IF NOT EXISTS ai_inventory_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL UNIQUE,
    is_enabled BOOLEAN DEFAULT 0,
    low_stock_threshold INTEGER DEFAULT 10,
    high_stock_threshold INTEGER DEFAULT 100,
    reorder_point_calculation VARCHAR(50) DEFAULT 'demand_based', -- demand_based, fixed, seasonal
    lead_time_days INTEGER DEFAULT 7,
    safety_stock_percentage DECIMAL(5,2) DEFAULT 20.00,
    auto_reorder BOOLEAN DEFAULT 0,
    supplier_integration BOOLEAN DEFAULT 0,
    demand_forecasting BOOLEAN DEFAULT 1,
    seasonal_adjustments BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- AI Inventory Alerts
CREATE TABLE IF NOT EXISTS ai_inventory_alerts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    alert_type VARCHAR(50) NOT NULL, -- low_stock, overstock, reorder, slow_moving
    current_stock INTEGER NOT NULL,
    recommended_action TEXT,
    urgency_level VARCHAR(20) DEFAULT 'medium', -- low, medium, high, critical
    is_resolved BOOLEAN DEFAULT 0,
    resolved_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- AI Chatbot Settings
CREATE TABLE IF NOT EXISTS ai_chatbot_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL UNIQUE,
    is_enabled BOOLEAN DEFAULT 0,
    welcome_message TEXT DEFAULT 'Merhaba! Size nasıl yardımcı olabilirim?',
    personality VARCHAR(50) DEFAULT 'friendly', -- friendly, professional, casual, helpful
    response_language VARCHAR(10) DEFAULT 'tr',
    auto_respond BOOLEAN DEFAULT 1,
    response_delay INTEGER DEFAULT 2, -- seconds
    knowledge_base TEXT,
    faq_enabled BOOLEAN DEFAULT 1,
    product_recommendations BOOLEAN DEFAULT 1,
    order_tracking BOOLEAN DEFAULT 1,
    complaint_handling BOOLEAN DEFAULT 1,
    escalation_enabled BOOLEAN DEFAULT 1,
    escalation_keywords TEXT, -- JSON array
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- AI Chatbot FAQ
CREATE TABLE IF NOT EXISTS ai_chatbot_faq (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    category VARCHAR(100) DEFAULT 'general',
    keywords TEXT, -- JSON array for better matching
    usage_count INTEGER DEFAULT 0,
    success_rate DECIMAL(5,2) DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- AI Chatbot Conversations
CREATE TABLE IF NOT EXISTS ai_chatbot_conversations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    session_id VARCHAR(255) NOT NULL,
    status VARCHAR(20) DEFAULT 'active', -- active, resolved, escalated, abandoned
    satisfaction_score INTEGER, -- 1-5
    satisfaction_feedback TEXT,
    conversation_summary TEXT,
    started_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    ended_at DATETIME,
    escalated_at DATETIME,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- AI Chatbot Messages
CREATE TABLE IF NOT EXISTS ai_chatbot_messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    conversation_id INTEGER NOT NULL,
    sender_type VARCHAR(20) NOT NULL, -- user, bot, human_agent
    message TEXT NOT NULL,
    message_type VARCHAR(20) DEFAULT 'text', -- text, image, button, quick_reply
    intent VARCHAR(100),
    confidence DECIMAL(5,2),
    response_time INTEGER, -- milliseconds
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (conversation_id) REFERENCES ai_chatbot_conversations(id) ON DELETE CASCADE
);

-- AI Recommendation Settings
CREATE TABLE IF NOT EXISTS ai_recommendation_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL UNIQUE,
    is_enabled BOOLEAN DEFAULT 0,
    recommendation_engine VARCHAR(50) DEFAULT 'collaborative', -- collaborative, content_based, hybrid
    personalized_recommendations BOOLEAN DEFAULT 1,
    cross_sell_enabled BOOLEAN DEFAULT 1,
    upsell_enabled BOOLEAN DEFAULT 1,
    seasonal_recommendations BOOLEAN DEFAULT 1,
    inventory_aware BOOLEAN DEFAULT 1,
    min_confidence_score DECIMAL(5,2) DEFAULT 70.00,
    max_recommendations INTEGER DEFAULT 5,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- AI Recommendations
CREATE TABLE IF NOT EXISTS ai_recommendations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    user_id INTEGER,
    product_id INTEGER NOT NULL,
    recommended_product_id INTEGER NOT NULL,
    recommendation_type VARCHAR(50) NOT NULL, -- cross_sell, upsell, related, trending
    confidence_score DECIMAL(5,2) NOT NULL,
    reason TEXT,
    algorithm_version VARCHAR(20) DEFAULT '1.0',
    is_shown BOOLEAN DEFAULT 0,
    is_clicked BOOLEAN DEFAULT 0,
    is_purchased BOOLEAN DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (recommended_product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- AI Actions Log
CREATE TABLE IF NOT EXISTS ai_actions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    type VARCHAR(50) NOT NULL, -- pricing, inventory, chatbot, recommendation
    action VARCHAR(100) NOT NULL,
    target_id INTEGER,
    parameters TEXT, -- JSON
    confidence_score DECIMAL(5,2),
    success BOOLEAN DEFAULT 1,
    error_message TEXT,
    execution_time INTEGER, -- milliseconds
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- AI Insights
CREATE TABLE IF NOT EXISTS ai_insights (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    insight_type VARCHAR(50) NOT NULL, -- business, customer, product, market, prediction
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    impact_level VARCHAR(20) DEFAULT 'medium', -- low, medium, high, critical
    confidence_score DECIMAL(5,2) DEFAULT 0,
    actionable BOOLEAN DEFAULT 1,
    suggested_actions TEXT, -- JSON array
    data_source TEXT, -- JSON
    is_read BOOLEAN DEFAULT 0,
    is_implemented BOOLEAN DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- AI Performance Metrics
CREATE TABLE IF NOT EXISTS ai_performance_metrics (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    date DATE NOT NULL,
    pricing_accuracy DECIMAL(5,2) DEFAULT 0,
    inventory_optimization_score DECIMAL(5,2) DEFAULT 0,
    chatbot_resolution_rate DECIMAL(5,2) DEFAULT 0,
    recommendation_click_rate DECIMAL(5,2) DEFAULT 0,
    recommendation_conversion_rate DECIMAL(5,2) DEFAULT 0,
    total_ai_interactions INTEGER DEFAULT 0,
    successful_ai_actions INTEGER DEFAULT 0,
    user_satisfaction_score DECIMAL(3,2) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE,
    UNIQUE(vendor_id, date)
);

-- AI Model Training Data
CREATE TABLE IF NOT EXISTS ai_training_data (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    data_type VARCHAR(50) NOT NULL, -- pricing, inventory, chatbot, recommendation
    input_data TEXT NOT NULL, -- JSON
    output_data TEXT NOT NULL, -- JSON
    accuracy_score DECIMAL(5,2),
    training_date DATE NOT NULL,
    model_version VARCHAR(20) DEFAULT '1.0',
    is_used_for_training BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- AI Automation Rules
CREATE TABLE IF NOT EXISTS ai_automation_rules (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    rule_name VARCHAR(255) NOT NULL,
    rule_type VARCHAR(50) NOT NULL, -- pricing, inventory, chatbot, notification
    conditions TEXT NOT NULL, -- JSON
    actions TEXT NOT NULL, -- JSON
    is_active BOOLEAN DEFAULT 1,
    priority INTEGER DEFAULT 0,
    execution_count INTEGER DEFAULT 0,
    last_executed_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_ai_price_changes_vendor_date ON ai_price_changes(vendor_id, created_at);
CREATE INDEX IF NOT EXISTS idx_ai_price_changes_product ON ai_price_changes(product_id);

CREATE INDEX IF NOT EXISTS idx_ai_inventory_alerts_vendor ON ai_inventory_alerts(vendor_id);
CREATE INDEX IF NOT EXISTS idx_ai_inventory_alerts_type ON ai_inventory_alerts(alert_type);
CREATE INDEX IF NOT EXISTS idx_ai_inventory_alerts_resolved ON ai_inventory_alerts(is_resolved);

CREATE INDEX IF NOT EXISTS idx_chatbot_conversations_vendor ON ai_chatbot_conversations(vendor_id);
CREATE INDEX IF NOT EXISTS idx_chatbot_conversations_user ON ai_chatbot_conversations(user_id);
CREATE INDEX IF NOT EXISTS idx_chatbot_conversations_status ON ai_chatbot_conversations(status);

CREATE INDEX IF NOT EXISTS idx_chatbot_messages_conversation ON ai_chatbot_messages(conversation_id);
CREATE INDEX IF NOT EXISTS idx_chatbot_messages_sender ON ai_chatbot_messages(sender_type);

CREATE INDEX IF NOT EXISTS idx_ai_recommendations_vendor ON ai_recommendations(vendor_id);
CREATE INDEX IF NOT EXISTS idx_ai_recommendations_user ON ai_recommendations(user_id);
CREATE INDEX IF NOT EXISTS idx_ai_recommendations_product ON ai_recommendations(product_id);

CREATE INDEX IF NOT EXISTS idx_ai_actions_vendor_type ON ai_actions(vendor_id, type);
CREATE INDEX IF NOT EXISTS idx_ai_actions_date ON ai_actions(created_at);

CREATE INDEX IF NOT EXISTS idx_ai_insights_vendor_type ON ai_insights(vendor_id, insight_type);
CREATE INDEX IF NOT EXISTS idx_ai_insights_read ON ai_insights(is_read);

CREATE INDEX IF NOT EXISTS idx_ai_performance_vendor_date ON ai_performance_metrics(vendor_id, date);

CREATE INDEX IF NOT EXISTS idx_ai_training_vendor_type ON ai_training_data(vendor_id, data_type);

CREATE INDEX IF NOT EXISTS idx_ai_rules_vendor_type ON ai_automation_rules(vendor_id, rule_type);
CREATE INDEX IF NOT EXISTS idx_ai_rules_active ON ai_automation_rules(is_active);
