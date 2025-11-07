-- Social Media Integration Tables

-- Social accounts (connected platforms)
CREATE TABLE IF NOT EXISTS social_accounts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    platform VARCHAR(50) NOT NULL, -- instagram, facebook, twitter, tiktok, youtube
    account_id VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL,
    display_name VARCHAR(255),
    access_token TEXT,
    refresh_token TEXT,
    expires_at DATETIME,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE,
    UNIQUE(vendor_id, platform, account_id)
);

-- Social media posts
CREATE TABLE IF NOT EXISTS social_posts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    content TEXT NOT NULL,
    image_path VARCHAR(500),
    platforms TEXT NOT NULL, -- JSON array of platforms
    scheduled_at DATETIME,
    published_at DATETIME,
    status VARCHAR(20) DEFAULT 'draft', -- draft, scheduled, published, failed
    total_reach INTEGER DEFAULT 0,
    total_engagement INTEGER DEFAULT 0,
    engagement_rate DECIMAL(5,2) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Social post publications (track posts on each platform)
CREATE TABLE IF NOT EXISTS social_post_publications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    post_id INTEGER NOT NULL,
    platform VARCHAR(50) NOT NULL,
    published_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    post_id_on_platform VARCHAR(255),
    reach INTEGER DEFAULT 0,
    likes INTEGER DEFAULT 0,
    comments INTEGER DEFAULT 0,
    shares INTEGER DEFAULT 0,
    saves INTEGER DEFAULT 0,
    engagement INTEGER DEFAULT 0,
    FOREIGN KEY (post_id) REFERENCES social_posts(id) ON DELETE CASCADE
);

-- Social media analytics (daily aggregated data)
CREATE TABLE IF NOT EXISTS social_analytics (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    platform VARCHAR(50) NOT NULL,
    date DATE NOT NULL,
    followers_count INTEGER DEFAULT 0,
    posts_count INTEGER DEFAULT 0,
    total_reach INTEGER DEFAULT 0,
    total_engagement INTEGER DEFAULT 0,
    engagement_rate DECIMAL(5,2) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE,
    UNIQUE(vendor_id, platform, date)
);

-- Social media hashtags tracking
CREATE TABLE IF NOT EXISTS social_hashtags (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    post_id INTEGER NOT NULL,
    hashtag VARCHAR(255) NOT NULL,
    usage_count INTEGER DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE,
    FOREIGN KEY (post_id) REFERENCES social_posts(id) ON DELETE CASCADE
);

-- Social media mentions
CREATE TABLE IF NOT EXISTS social_mentions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    post_id INTEGER NOT NULL,
    mentioned_user VARCHAR(255) NOT NULL,
    platform VARCHAR(50) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE,
    FOREIGN KEY (post_id) REFERENCES social_posts(id) ON DELETE CASCADE
);

-- Social media campaigns
CREATE TABLE IF NOT EXISTS social_campaigns (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    platforms TEXT NOT NULL, -- JSON array
    start_date DATETIME,
    end_date DATETIME,
    budget DECIMAL(10,2) DEFAULT 0,
    spent_amount DECIMAL(10,2) DEFAULT 0,
    target_reach INTEGER DEFAULT 0,
    actual_reach INTEGER DEFAULT 0,
    target_engagement INTEGER DEFAULT 0,
    actual_engagement INTEGER DEFAULT 0,
    status VARCHAR(20) DEFAULT 'draft', -- draft, active, paused, completed, cancelled
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Social media influencers
CREATE TABLE IF NOT EXISTS social_influencers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL,
    platform VARCHAR(50) NOT NULL,
    followers_count INTEGER DEFAULT 0,
    engagement_rate DECIMAL(5,2) DEFAULT 0,
    contact_email VARCHAR(255),
    contact_phone VARCHAR(50),
    rates DECIMAL(10,2) DEFAULT 0,
    notes TEXT,
    status VARCHAR(20) DEFAULT 'potential', -- potential, contacted, negotiating, active, inactive
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Social media collaborations
CREATE TABLE IF NOT EXISTS social_collaborations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    influencer_id INTEGER NOT NULL,
    campaign_id INTEGER,
    type VARCHAR(50) NOT NULL, -- sponsored_post, review, giveaway, takeover
    description TEXT,
    agreed_rate DECIMAL(10,2),
    deliverables TEXT, -- JSON array
    start_date DATETIME,
    end_date DATETIME,
    status VARCHAR(20) DEFAULT 'proposed', -- proposed, accepted, in_progress, completed, cancelled
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE,
    FOREIGN KEY (influencer_id) REFERENCES social_influencers(id) ON DELETE CASCADE,
    FOREIGN KEY (campaign_id) REFERENCES social_campaigns(id) ON DELETE SET NULL
);

-- Mobile app analytics
CREATE TABLE IF NOT EXISTS mobile_analytics (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    date DATE NOT NULL,
    app_opens INTEGER DEFAULT 0,
    unique_users INTEGER DEFAULT 0,
    session_duration INTEGER DEFAULT 0, -- in seconds
    page_views INTEGER DEFAULT 0,
    bounce_rate DECIMAL(5,2) DEFAULT 0,
    conversion_rate DECIMAL(5,2) DEFAULT 0,
    push_notifications_sent INTEGER DEFAULT 0,
    push_notifications_opened INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE,
    UNIQUE(vendor_id, date)
);

-- Push notification templates
CREATE TABLE IF NOT EXISTS push_notification_templates (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    name VARCHAR(255) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    icon_url VARCHAR(500),
    image_url VARCHAR(500),
    action_url VARCHAR(500),
    target_audience VARCHAR(50) DEFAULT 'all', -- all, loyalty_members, recent_customers, inactive_customers
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Push notification campaigns
CREATE TABLE IF NOT EXISTS push_notification_campaigns (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    template_id INTEGER NOT NULL,
    name VARCHAR(255) NOT NULL,
    scheduled_at DATETIME,
    sent_at DATETIME,
    status VARCHAR(20) DEFAULT 'draft', -- draft, scheduled, sent, cancelled
    sent_count INTEGER DEFAULT 0,
    opened_count INTEGER DEFAULT 0,
    clicked_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE,
    FOREIGN KEY (template_id) REFERENCES push_notification_templates(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_social_accounts_vendor_platform ON social_accounts(vendor_id, platform);
CREATE INDEX IF NOT EXISTS idx_social_accounts_active ON social_accounts(is_active);

-- CREATE INDEX IF NOT EXISTS idx_social_posts_vendor_id ON social_posts(vendor_id);
-- CREATE INDEX IF NOT EXISTS idx_social_posts_status ON social_posts(status);
-- CREATE INDEX IF NOT EXISTS idx_social_posts_scheduled ON social_posts(scheduled_at);
-- CREATE INDEX IF NOT EXISTS idx_social_posts_published ON social_posts(published_at);

CREATE INDEX IF NOT EXISTS idx_social_publications_post_platform ON social_post_publications(post_id, platform);

CREATE INDEX IF NOT EXISTS idx_social_analytics_vendor_date ON social_analytics(vendor_id, date);
CREATE INDEX IF NOT EXISTS idx_social_analytics_platform ON social_analytics(platform);

CREATE INDEX IF NOT EXISTS idx_social_hashtags_vendor ON social_hashtags(vendor_id);
CREATE INDEX IF NOT EXISTS idx_social_hashtags_hashtag ON social_hashtags(hashtag);

CREATE INDEX IF NOT EXISTS idx_mobile_analytics_vendor_date ON mobile_analytics(vendor_id, date);

CREATE INDEX IF NOT EXISTS idx_push_templates_vendor ON push_notification_templates(vendor_id);
CREATE INDEX IF NOT EXISTS idx_push_campaigns_vendor ON push_notification_campaigns(vendor_id);
CREATE INDEX IF NOT EXISTS idx_push_campaigns_status ON push_notification_campaigns(status);
