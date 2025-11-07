-- Performance and Optimization Tables
-- Migration: 041_create_performance_optimization_tables.sql

-- SEO Settings Table
CREATE TABLE IF NOT EXISTS seo_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    meta_title VARCHAR(60),
    meta_description VARCHAR(160),
    meta_keywords TEXT,
    og_title VARCHAR(60),
    og_description VARCHAR(160),
    og_image VARCHAR(500),
    canonical_url VARCHAR(500),
    robots_txt TEXT,
    sitemap_url VARCHAR(500),
    schema_markup TEXT, -- JSON structured data
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- SEO Metrics Table
CREATE TABLE IF NOT EXISTS seo_metrics (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    url VARCHAR(500) NOT NULL,
    seo_score INTEGER DEFAULT 0, -- 0-100
    page_title_score INTEGER DEFAULT 0,
    meta_description_score INTEGER DEFAULT 0,
    heading_structure_score INTEGER DEFAULT 0,
    image_alt_text_score INTEGER DEFAULT 0,
    internal_linking_score INTEGER DEFAULT 0,
    external_linking_score INTEGER DEFAULT 0,
    page_speed_score INTEGER DEFAULT 0,
    mobile_friendly_score INTEGER DEFAULT 0,
    issues_found INTEGER DEFAULT 0,
    suggestions_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Keyword Rankings Table
CREATE TABLE IF NOT EXISTS keyword_rankings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    keyword VARCHAR(200) NOT NULL,
    url VARCHAR(500) NOT NULL,
    rank INTEGER, -- Position in search results
    search_volume INTEGER DEFAULT 0,
    competition_level VARCHAR(20) DEFAULT 'medium', -- 'low', 'medium', 'high'
    cpc DECIMAL(8,2) DEFAULT 0.00, -- Cost per click
    difficulty_score INTEGER DEFAULT 0, -- 0-100
    trend VARCHAR(20) DEFAULT 'stable', -- 'rising', 'falling', 'stable'
    last_updated DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Competitor Analysis Table
CREATE TABLE IF NOT EXISTS competitor_analysis (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    competitor_domain VARCHAR(200) NOT NULL,
    competitor_name VARCHAR(100),
    domain_authority INTEGER DEFAULT 0,
    page_authority INTEGER DEFAULT 0,
    backlinks_count INTEGER DEFAULT 0,
    referring_domains INTEGER DEFAULT 0,
    organic_keywords INTEGER DEFAULT 0,
    organic_traffic INTEGER DEFAULT 0,
    top_keywords TEXT, -- JSON array
    content_gaps TEXT, -- JSON array
    analysis_date DATE DEFAULT CURRENT_DATE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- SEO Issues Table
CREATE TABLE IF NOT EXISTS seo_issues (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    url VARCHAR(500) NOT NULL,
    issue_type VARCHAR(50) NOT NULL, -- 'missing_title', 'duplicate_content', 'broken_link'
    severity VARCHAR(20) DEFAULT 'medium', -- 'low', 'medium', 'high', 'critical'
    title VARCHAR(200) NOT NULL,
    description TEXT,
    fix_suggestion TEXT,
    is_resolved BOOLEAN DEFAULT 0,
    resolved_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- SEO Suggestions Table
CREATE TABLE IF NOT EXISTS seo_suggestions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    url VARCHAR(500) NOT NULL,
    suggestion_type VARCHAR(50) NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    impact_score INTEGER DEFAULT 0, -- 0-100
    effort_level VARCHAR(20) DEFAULT 'medium', -- 'low', 'medium', 'high'
    estimated_improvement DECIMAL(5,2) DEFAULT 0.00, -- Percentage
    is_applied BOOLEAN DEFAULT 0,
    applied_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Page Speed Tests Table
CREATE TABLE IF NOT EXISTS page_speed_tests (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    url VARCHAR(500) NOT NULL,
    device VARCHAR(20) DEFAULT 'desktop', -- 'desktop', 'mobile'
    performance_score INTEGER DEFAULT 0, -- 0-100
    accessibility_score INTEGER DEFAULT 0,
    best_practices_score INTEGER DEFAULT 0,
    seo_score INTEGER DEFAULT 0,
    first_contentful_paint DECIMAL(6,3) DEFAULT 0.000, -- seconds
    largest_contentful_paint DECIMAL(6,3) DEFAULT 0.000,
    cumulative_layout_shift DECIMAL(6,3) DEFAULT 0.000,
    first_input_delay INTEGER DEFAULT 0, -- milliseconds
    speed_index DECIMAL(6,3) DEFAULT 0.000,
    total_blocking_time INTEGER DEFAULT 0,
    time_to_interactive DECIMAL(6,3) DEFAULT 0.000,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Performance Metrics Table
CREATE TABLE IF NOT EXISTS performance_metrics (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    url VARCHAR(500) NOT NULL,
    metric_name VARCHAR(50) NOT NULL,
    metric_value DECIMAL(10,3) NOT NULL,
    metric_unit VARCHAR(20) DEFAULT 'seconds',
    measurement_date DATE DEFAULT CURRENT_DATE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Resource Optimization Table
CREATE TABLE IF NOT EXISTS resource_optimization (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    url VARCHAR(500) NOT NULL,
    resource_type VARCHAR(50) NOT NULL, -- 'image', 'css', 'js', 'font'
    resource_url VARCHAR(500) NOT NULL,
    current_size INTEGER NOT NULL, -- bytes
    optimized_size INTEGER, -- bytes
    potential_savings INTEGER DEFAULT 0, -- bytes
    optimization_type VARCHAR(50), -- 'compression', 'minification', 'lazy_loading'
    is_optimized BOOLEAN DEFAULT 0,
    optimized_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Speed Suggestions Table
CREATE TABLE IF NOT EXISTS speed_suggestions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    url VARCHAR(500) NOT NULL,
    suggestion_type VARCHAR(50) NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    impact_score INTEGER DEFAULT 0, -- 0-100
    effort_level VARCHAR(20) DEFAULT 'medium',
    estimated_improvement DECIMAL(5,2) DEFAULT 0.00, -- Percentage
    is_applied BOOLEAN DEFAULT 0,
    applied_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- A/B Tests Table
CREATE TABLE IF NOT EXISTS ab_tests (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    test_type VARCHAR(50) NOT NULL, -- 'landing_page', 'button_text', 'color_scheme'
    target_url VARCHAR(500) NOT NULL,
    variant_a TEXT NOT NULL, -- JSON configuration
    variant_b TEXT NOT NULL, -- JSON configuration
    traffic_split INTEGER DEFAULT 50, -- Percentage for variant A
    success_metric VARCHAR(50) DEFAULT 'conversion_rate', -- 'click_rate', 'conversion_rate', 'engagement'
    start_date DATETIME,
    end_date DATETIME,
    is_active BOOLEAN DEFAULT 0,
    status VARCHAR(20) DEFAULT 'draft', -- 'draft', 'running', 'completed', 'paused'
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- A/B Test Results Table
CREATE TABLE IF NOT EXISTS ab_test_results (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    test_id INTEGER NOT NULL,
    visitors_a INTEGER DEFAULT 0,
    visitors_b INTEGER DEFAULT 0,
    conversions_a INTEGER DEFAULT 0,
    conversions_b INTEGER DEFAULT 0,
    conversion_rate_a DECIMAL(5,2) DEFAULT 0.00,
    conversion_rate_b DECIMAL(5,2) DEFAULT 0.00,
    improvement_percentage DECIMAL(5,2) DEFAULT 0.00,
    statistical_significance DECIMAL(5,2) DEFAULT 0.00,
    confidence_level DECIMAL(5,2) DEFAULT 0.00,
    winner VARCHAR(1) DEFAULT 'N', -- 'A', 'B', 'N' (none/inconclusive)
    is_significant BOOLEAN DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (test_id) REFERENCES ab_tests(id) ON DELETE CASCADE
);

-- A/B Test Templates Table
CREATE TABLE IF NOT EXISTS ab_test_templates (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    test_type VARCHAR(50) NOT NULL,
    description TEXT,
    variant_a_template TEXT, -- JSON template
    variant_b_template TEXT, -- JSON template
    success_metrics TEXT, -- JSON array
    is_active BOOLEAN DEFAULT 1,
    usage_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Cache Settings Table
CREATE TABLE IF NOT EXISTS cache_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    cache_enabled BOOLEAN DEFAULT 1,
    cache_ttl INTEGER DEFAULT 3600, -- Time to live in seconds
    cache_driver VARCHAR(20) DEFAULT 'file', -- 'file', 'redis', 'memcached'
    redis_host VARCHAR(100) DEFAULT 'localhost',
    redis_port INTEGER DEFAULT 6379,
    redis_password VARCHAR(100),
    redis_database INTEGER DEFAULT 0,
    memcached_host VARCHAR(100) DEFAULT 'localhost',
    memcached_port INTEGER DEFAULT 11211,
    compression_enabled BOOLEAN DEFAULT 1,
    cache_prefix VARCHAR(50) DEFAULT 'vendor_',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Cache Stats Table
CREATE TABLE IF NOT EXISTS cache_stats (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    cache_type VARCHAR(50) NOT NULL, -- 'page', 'object', 'query', 'asset'
    cache_hit_rate DECIMAL(5,2) DEFAULT 0.00, -- Percentage
    total_requests INTEGER DEFAULT 0,
    cache_hits INTEGER DEFAULT 0,
    cache_misses INTEGER DEFAULT 0,
    avg_response_time DECIMAL(8,3) DEFAULT 0.000, -- seconds
    memory_usage INTEGER DEFAULT 0, -- bytes
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Cache Optimization Table
CREATE TABLE IF NOT EXISTS cache_optimization (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    optimization_type VARCHAR(50) NOT NULL,
    description TEXT,
    current_performance DECIMAL(5,2) DEFAULT 0.00,
    potential_improvement DECIMAL(5,2) DEFAULT 0.00,
    is_applied BOOLEAN DEFAULT 0,
    applied_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Performance Alerts Table
CREATE TABLE IF NOT EXISTS performance_alerts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    alert_type VARCHAR(50) NOT NULL, -- 'slow_page', 'high_bounce_rate', 'seo_issue'
    severity VARCHAR(20) DEFAULT 'medium',
    title VARCHAR(200) NOT NULL,
    description TEXT,
    affected_url VARCHAR(500),
    metric_value DECIMAL(10,3),
    threshold_value DECIMAL(10,3),
    is_resolved BOOLEAN DEFAULT 0,
    resolved_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Optimization Suggestions Table
CREATE TABLE IF NOT EXISTS optimization_suggestions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    suggestion_type VARCHAR(50) NOT NULL,
    category VARCHAR(50) NOT NULL, -- 'performance', 'seo', 'security'
    title VARCHAR(200) NOT NULL,
    description TEXT,
    impact_score INTEGER DEFAULT 0, -- 0-100
    effort_level VARCHAR(20) DEFAULT 'medium',
    estimated_improvement DECIMAL(5,2) DEFAULT 0.00, -- Percentage
    priority VARCHAR(20) DEFAULT 'medium', -- 'low', 'medium', 'high', 'critical'
    is_applied BOOLEAN DEFAULT 0,
    applied_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Automatic Optimizations Table
CREATE TABLE IF NOT EXISTS automatic_optimizations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    optimization_name VARCHAR(100) NOT NULL,
    description TEXT,
    optimization_type VARCHAR(50) NOT NULL,
    is_enabled BOOLEAN DEFAULT 1,
    schedule VARCHAR(50) DEFAULT 'daily', -- 'hourly', 'daily', 'weekly'
    last_run DATETIME,
    next_run DATETIME,
    success_count INTEGER DEFAULT 0,
    failure_count INTEGER DEFAULT 0,
    priority INTEGER DEFAULT 1, -- 1-10
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Optimization History Table
CREATE TABLE IF NOT EXISTS optimization_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    optimization_type VARCHAR(50) NOT NULL,
    optimization_name VARCHAR(100) NOT NULL,
    description TEXT,
    before_value DECIMAL(10,3),
    after_value DECIMAL(10,3),
    improvement_percentage DECIMAL(5,2),
    status VARCHAR(20) DEFAULT 'completed', -- 'pending', 'completed', 'failed'
    error_message TEXT,
    applied_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Performance Analytics Table
CREATE TABLE IF NOT EXISTS performance_analytics (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    date DATE NOT NULL,
    avg_performance_score DECIMAL(5,2) DEFAULT 0.00,
    avg_seo_score DECIMAL(5,2) DEFAULT 0.00,
    page_views INTEGER DEFAULT 0,
    bounce_rate DECIMAL(5,2) DEFAULT 0.00,
    avg_session_duration DECIMAL(8,2) DEFAULT 0.00,
    conversion_rate DECIMAL(5,2) DEFAULT 0.00,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_seo_metrics_user_id ON seo_metrics(user_id);
CREATE INDEX IF NOT EXISTS idx_seo_metrics_url ON seo_metrics(url);
CREATE INDEX IF NOT EXISTS idx_seo_metrics_created_at ON seo_metrics(created_at);

CREATE INDEX IF NOT EXISTS idx_keyword_rankings_user_id ON keyword_rankings(user_id);
CREATE INDEX IF NOT EXISTS idx_keyword_rankings_keyword ON keyword_rankings(keyword);
CREATE INDEX IF NOT EXISTS idx_keyword_rankings_rank ON keyword_rankings(rank);

CREATE INDEX IF NOT EXISTS idx_page_speed_tests_user_id ON page_speed_tests(user_id);
CREATE INDEX IF NOT EXISTS idx_page_speed_tests_url ON page_speed_tests(url);
CREATE INDEX IF NOT EXISTS idx_page_speed_tests_device ON page_speed_tests(device);

CREATE INDEX IF NOT EXISTS idx_ab_tests_user_id ON ab_tests(user_id);
CREATE INDEX IF NOT EXISTS idx_ab_tests_is_active ON ab_tests(is_active);
CREATE INDEX IF NOT EXISTS idx_ab_tests_status ON ab_tests(status);

CREATE INDEX IF NOT EXISTS idx_ab_test_results_user_id ON ab_test_results(user_id);
CREATE INDEX IF NOT EXISTS idx_ab_test_results_test_id ON ab_test_results(test_id);

CREATE INDEX IF NOT EXISTS idx_cache_stats_user_id ON cache_stats(user_id);
CREATE INDEX IF NOT EXISTS idx_cache_stats_cache_type ON cache_stats(cache_type);

CREATE INDEX IF NOT EXISTS idx_performance_alerts_user_id ON performance_alerts(user_id);
CREATE INDEX IF NOT EXISTS idx_performance_alerts_is_resolved ON performance_alerts(is_resolved);

CREATE INDEX IF NOT EXISTS idx_optimization_suggestions_user_id ON optimization_suggestions(user_id);
CREATE INDEX IF NOT EXISTS idx_optimization_suggestions_is_applied ON optimization_suggestions(is_applied);

CREATE INDEX IF NOT EXISTS idx_performance_analytics_user_id ON performance_analytics(user_id);
CREATE INDEX IF NOT EXISTS idx_performance_analytics_date ON performance_analytics(date);

-- Insert sample data
INSERT OR IGNORE INTO ab_test_templates (name, category, test_type, description, variant_a_template, variant_b_template, success_metrics) VALUES
('Landing Page Headline', 'content', 'headline', 'Test different headlines for landing page', '{"headline": "Get the Best Pet Products", "color": "#2563eb"}', '{"headline": "Premium Pet Care Solutions", "color": "#dc2626"}', '["conversion_rate", "time_on_page", "bounce_rate"]'),
('Call-to-Action Button', 'ui', 'button_text', 'Test different CTA button texts', '{"text": "Shop Now", "color": "#059669", "size": "large"}', '{"text": "Buy Today", "color": "#dc2626", "size": "large"}', '["click_rate", "conversion_rate"]'),
('Product Image Layout', 'layout', 'image', 'Test different product image arrangements', '{"layout": "grid", "size": "medium"}', '{"layout": "carousel", "size": "large"}', '["engagement", "conversion_rate"]'),
('Pricing Display', 'pricing', 'pricing', 'Test different pricing presentations', '{"format": "table", "highlight": "popular"}', '{"format": "cards", "highlight": "best_value"}', '["conversion_rate", "click_rate"]');

INSERT OR IGNORE INTO automatic_optimizations (optimization_name, description, optimization_type, schedule, priority) VALUES
('Image Compression', 'Automatically compress images to reduce file size', 'image_compression', 'daily', 1),
('CSS Minification', 'Minify CSS files to reduce load time', 'css_minification', 'daily', 2),
('JavaScript Minification', 'Minify JavaScript files to reduce load time', 'js_minification', 'daily', 3),
('Database Query Optimization', 'Optimize slow database queries', 'query_optimization', 'weekly', 4),
('Cache Warming', 'Pre-load frequently accessed content', 'cache_warming', 'hourly', 5);
