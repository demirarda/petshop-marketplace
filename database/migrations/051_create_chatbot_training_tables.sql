-- Create chatbot FAQ table for custom FAQs
CREATE TABLE IF NOT EXISTS chatbot_faqs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category TEXT NOT NULL DEFAULT 'general',
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    keywords TEXT, -- JSON array of keywords for better matching
    is_active INTEGER DEFAULT 1,
    usage_count INTEGER DEFAULT 0,
    created_by INTEGER, -- user_id who created this FAQ
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Create chatbot patterns table for custom intent patterns
CREATE TABLE IF NOT EXISTS chatbot_patterns (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    intent_name TEXT NOT NULL,
    pattern TEXT NOT NULL, -- The pattern to match
    response TEXT NOT NULL, -- Response when pattern matches
    priority INTEGER DEFAULT 0, -- Higher priority patterns checked first
    is_active INTEGER DEFAULT 1,
    usage_count INTEGER DEFAULT 0,
    created_by INTEGER,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Create chatbot training history table
CREATE TABLE IF NOT EXISTS chatbot_training_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    training_type TEXT NOT NULL, -- 'faq', 'pattern', 'knowledge'
    data TEXT, -- JSON data about what was trained
    trained_by INTEGER,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trained_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Create indexes
CREATE INDEX IF NOT EXISTS idx_chatbot_faqs_category ON chatbot_faqs(category);
CREATE INDEX IF NOT EXISTS idx_chatbot_faqs_active ON chatbot_faqs(is_active);
CREATE INDEX IF NOT EXISTS idx_chatbot_patterns_intent ON chatbot_patterns(intent_name);
CREATE INDEX IF NOT EXISTS idx_chatbot_patterns_active ON chatbot_patterns(is_active);
CREATE INDEX IF NOT EXISTS idx_chatbot_patterns_priority ON chatbot_patterns(priority DESC);

