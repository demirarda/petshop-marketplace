-- Visual Design and Media Management Tables
-- Migration: 038_create_visual_design_tables.sql

-- Image Categories Table
CREATE TABLE IF NOT EXISTS image_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    color VARCHAR(7) DEFAULT '#3B82F6',
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- User Images Table
CREATE TABLE IF NOT EXISTS user_images (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    filename VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INTEGER NOT NULL,
    width INTEGER,
    height INTEGER,
    category_id INTEGER,
    description TEXT,
    tags TEXT,
    alt_text TEXT,
    is_optimized BOOLEAN DEFAULT 0,
    webp_path VARCHAR(500),
    thumbnail_path VARCHAR(500),
    views_count INTEGER DEFAULT 0,
    downloads_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES image_categories(id) ON DELETE SET NULL
);

-- Banner Templates Table
CREATE TABLE IF NOT EXISTS banner_templates (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    preview_image VARCHAR(500),
    template_data TEXT, -- JSON data for template structure
    width INTEGER DEFAULT 800,
    height INTEGER DEFAULT 400,
    is_active BOOLEAN DEFAULT 1,
    is_premium BOOLEAN DEFAULT 0,
    usage_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Banners Table
CREATE TABLE IF NOT EXISTS banners (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    title VARCHAR(200) NOT NULL,
    template_id INTEGER,
    width INTEGER DEFAULT 800,
    height INTEGER DEFAULT 400,
    background_color VARCHAR(7) DEFAULT '#ffffff',
    text TEXT,
    font_family VARCHAR(100) DEFAULT 'Arial',
    font_size INTEGER DEFAULT 24,
    text_color VARCHAR(7) DEFAULT '#000000',
    elements TEXT, -- JSON data for banner elements
    image_path VARCHAR(500),
    status VARCHAR(20) DEFAULT 'draft',
    is_public BOOLEAN DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (template_id) REFERENCES banner_templates(id) ON DELETE SET NULL
);

-- AR/VR Templates Table
CREATE TABLE IF NOT EXISTS ar_vr_templates (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    type VARCHAR(10) NOT NULL, -- 'ar' or 'vr'
    description TEXT,
    preview_image VARCHAR(500),
    template_data TEXT, -- JSON data for AR/VR scene
    target_device VARCHAR(20) DEFAULT 'mobile',
    is_active BOOLEAN DEFAULT 1,
    is_premium BOOLEAN DEFAULT 0,
    usage_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- AR/VR Projects Table
CREATE TABLE IF NOT EXISTS ar_vr_projects (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    name VARCHAR(200) NOT NULL,
    type VARCHAR(10) NOT NULL, -- 'ar' or 'vr'
    template_id INTEGER,
    description TEXT,
    target_device VARCHAR(20) DEFAULT 'mobile',
    scene_data TEXT, -- JSON data for AR/VR scene
    assets_data TEXT, -- JSON data for 3D assets and media
    status VARCHAR(20) DEFAULT 'draft',
    preview_image VARCHAR(500),
    is_public BOOLEAN DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (template_id) REFERENCES ar_vr_templates(id) ON DELETE SET NULL
);

-- Image Optimization Settings Table
CREATE TABLE IF NOT EXISTS image_optimization_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    auto_optimize BOOLEAN DEFAULT 1,
    compression_quality INTEGER DEFAULT 85,
    max_width INTEGER DEFAULT 1920,
    max_height INTEGER DEFAULT 1080,
    generate_webp BOOLEAN DEFAULT 1,
    generate_thumbnails BOOLEAN DEFAULT 1,
    thumbnail_sizes TEXT, -- JSON array of thumbnail sizes
    watermark_enabled BOOLEAN DEFAULT 0,
    watermark_text VARCHAR(100),
    watermark_position VARCHAR(20) DEFAULT 'bottom-right',
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Image Optimization Log Table
CREATE TABLE IF NOT EXISTS image_optimization_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    image_id INTEGER NOT NULL,
    original_size INTEGER NOT NULL,
    optimized_size INTEGER NOT NULL,
    compression_ratio DECIMAL(5,2),
    optimization_type VARCHAR(50), -- 'resize', 'compress', 'webp', 'thumbnail'
    processing_time INTEGER, -- in milliseconds
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (image_id) REFERENCES user_images(id) ON DELETE CASCADE
);

-- Image Performance Log Table
CREATE TABLE IF NOT EXISTS image_performance_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    image_id INTEGER,
    load_time INTEGER, -- in milliseconds
    file_size INTEGER,
    request_source VARCHAR(50), -- 'web', 'mobile', 'api'
    user_agent TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (image_id) REFERENCES user_images(id) ON DELETE CASCADE
);

-- Banner Performance Log Table
CREATE TABLE IF NOT EXISTS banner_performance_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    banner_id INTEGER,
    generation_time INTEGER, -- in milliseconds
    template_id INTEGER,
    complexity_score INTEGER, -- 1-10 scale
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (banner_id) REFERENCES banners(id) ON DELETE CASCADE,
    FOREIGN KEY (template_id) REFERENCES banner_templates(id) ON DELETE SET NULL
);

-- Visual Design Analytics Table
CREATE TABLE IF NOT EXISTS visual_design_analytics (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    date DATE NOT NULL,
    images_uploaded INTEGER DEFAULT 0,
    banners_created INTEGER DEFAULT 0,
    ar_vr_projects_created INTEGER DEFAULT 0,
    total_storage_used INTEGER DEFAULT 0,
    optimization_count INTEGER DEFAULT 0,
    total_views INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Design Assets Table
CREATE TABLE IF NOT EXISTS design_assets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    name VARCHAR(200) NOT NULL,
    type VARCHAR(50) NOT NULL, -- 'icon', 'logo', 'texture', 'pattern', 'font'
    file_path VARCHAR(500) NOT NULL,
    file_size INTEGER NOT NULL,
    tags TEXT,
    is_public BOOLEAN DEFAULT 0,
    download_count INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_user_images_user_id ON user_images(user_id);
CREATE INDEX IF NOT EXISTS idx_user_images_category_id ON user_images(category_id);
CREATE INDEX IF NOT EXISTS idx_user_images_created_at ON user_images(created_at);

CREATE INDEX IF NOT EXISTS idx_banners_user_id ON banners(user_id);
CREATE INDEX IF NOT EXISTS idx_banners_template_id ON banners(template_id);
CREATE INDEX IF NOT EXISTS idx_banners_status ON banners(status);

CREATE INDEX IF NOT EXISTS idx_ar_vr_projects_user_id ON ar_vr_projects(user_id);
CREATE INDEX IF NOT EXISTS idx_ar_vr_projects_type ON ar_vr_projects(type);
CREATE INDEX IF NOT EXISTS idx_ar_vr_projects_status ON ar_vr_projects(status);

CREATE INDEX IF NOT EXISTS idx_image_optimization_log_user_id ON image_optimization_log(user_id);
CREATE INDEX IF NOT EXISTS idx_image_optimization_log_image_id ON image_optimization_log(image_id);

CREATE INDEX IF NOT EXISTS idx_image_performance_log_user_id ON image_performance_log(user_id);
CREATE INDEX IF NOT EXISTS idx_banner_performance_log_user_id ON banner_performance_log(user_id);

CREATE INDEX IF NOT EXISTS idx_visual_design_analytics_user_id ON visual_design_analytics(user_id);
CREATE INDEX IF NOT EXISTS idx_visual_design_analytics_date ON visual_design_analytics(date);

-- Insert sample data
INSERT OR IGNORE INTO image_categories (name, description, color) VALUES
('Genel', 'Genel amaçlı görseller', '#3B82F6'),
('Ürün', 'Ürün fotoğrafları', '#10B981'),
('Banner', 'Banner ve reklam görselleri', '#F59E0B'),
('Logo', 'Logo ve marka görselleri', '#8B5CF6'),
('Sosyal Medya', 'Sosyal medya içerikleri', '#EF4444');

INSERT OR IGNORE INTO banner_templates (name, category, description, width, height) VALUES
('Modern Minimalist', 'Business', 'Temiz ve modern iş bannerı', 800, 400),
('Renkli Gradient', 'Creative', 'Renkli gradient tasarım', 1200, 600),
('Elegant Typography', 'Typography', 'Şık tipografi odaklı tasarım', 800, 400),
('Geometric Shapes', 'Abstract', 'Geometrik şekiller ile tasarım', 1000, 500),
('Nature Theme', 'Lifestyle', 'Doğa temalı tasarım', 900, 450);

INSERT OR IGNORE INTO ar_vr_templates (name, category, type, description, target_device) VALUES
('3D Ürün Görüntüleme', 'E-commerce', 'ar', 'Ürünleri 3D olarak görüntüleme', 'mobile'),
('Sanal Mağaza', 'Retail', 'vr', 'Sanal mağaza deneyimi', 'vr_headset'),
('Mobilya Yerleştirme', 'Home', 'ar', 'Mobilyaları evde görüntüleme', 'mobile'),
('Sanal Tur', 'Real Estate', 'vr', 'Emlak sanal turu', 'desktop'),
('AR Menü', 'Restaurant', 'ar', 'Restoran AR menüsü', 'mobile');
