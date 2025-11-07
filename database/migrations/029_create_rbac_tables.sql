-- Migration: Create roles and permissions tables
-- File: database/migrations/029_create_rbac_tables.sql

-- Roles table
CREATE TABLE IF NOT EXISTS roles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    display_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Permissions table
CREATE TABLE IF NOT EXISTS permissions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    display_name VARCHAR(150) NOT NULL,
    description TEXT,
    module VARCHAR(50) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Role permissions junction table
CREATE TABLE IF NOT EXISTS role_permissions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    role_id INTEGER NOT NULL,
    permission_id INTEGER NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
    UNIQUE(role_id, permission_id)
);

-- User roles junction table
CREATE TABLE IF NOT EXISTS user_roles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    role_id INTEGER NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    UNIQUE(user_id, role_id)
);

-- Insert default roles
INSERT OR IGNORE INTO roles (name, display_name, description) VALUES
('super_admin', 'Süper Admin', 'Tüm yetkilere sahip sistem yöneticisi'),
('admin', 'Admin', 'Genel admin yetkileri'),
('moderator', 'Moderatör', 'İçerik moderasyon yetkileri'),
('support', 'Destek', 'Müşteri destek yetkileri');

-- Insert default permissions
INSERT OR IGNORE INTO permissions (name, display_name, description, module) VALUES
-- User Management
('users.view', 'Kullanıcıları Görüntüle', 'Kullanıcı listesini görüntüleme', 'users'),
('users.create', 'Kullanıcı Oluştur', 'Yeni kullanıcı oluşturma', 'users'),
('users.edit', 'Kullanıcı Düzenle', 'Kullanıcı bilgilerini düzenleme', 'users'),
('users.delete', 'Kullanıcı Sil', 'Kullanıcı hesabını silme', 'users'),
('users.status', 'Kullanıcı Durumu', 'Kullanıcı durumunu değiştirme', 'users'),

-- Product Management
('products.view', 'Ürünleri Görüntüle', 'Ürün listesini görüntüleme', 'products'),
('products.create', 'Ürün Oluştur', 'Yeni ürün oluşturma', 'products'),
('products.edit', 'Ürün Düzenle', 'Ürün bilgilerini düzenleme', 'products'),
('products.delete', 'Ürün Sil', 'Ürünü silme', 'products'),
('products.status', 'Ürün Durumu', 'Ürün durumunu değiştirme', 'products'),

-- Order Management
('orders.view', 'Siparişleri Görüntüle', 'Sipariş listesini görüntüleme', 'orders'),
('orders.edit', 'Sipariş Düzenle', 'Sipariş bilgilerini düzenleme', 'orders'),
('orders.status', 'Sipariş Durumu', 'Sipariş durumunu değiştirme', 'orders'),
('orders.export', 'Sipariş Dışa Aktar', 'Siparişleri CSV olarak dışa aktarma', 'orders'),

-- Vendor Management
('vendors.view', 'Satıcıları Görüntüle', 'Satıcı listesini görüntüleme', 'vendors'),
('vendors.approve', 'Satıcı Onayla', 'Satıcı başvurularını onaylama', 'vendors'),
('vendors.reject', 'Satıcı Reddet', 'Satıcı başvurularını reddetme', 'vendors'),
('vendors.edit', 'Satıcı Düzenle', 'Satıcı bilgilerini düzenleme', 'vendors'),

-- Vet Management
('vets.view', 'Veterinerleri Görüntüle', 'Veteriner listesini görüntüleme', 'vets'),
('vets.approve', 'Veteriner Onayla', 'Veteriner başvurularını onaylama', 'vets'),
('vets.reject', 'Veteriner Reddet', 'Veteriner başvurularını reddetme', 'vets'),
('vets.edit', 'Veteriner Düzenle', 'Veteriner bilgilerini düzenleme', 'vets'),

-- Review Management
('reviews.view', 'Yorumları Görüntüle', 'Yorum listesini görüntüleme', 'reviews'),
('reviews.approve', 'Yorum Onayla', 'Yorumları onaylama', 'reviews'),
('reviews.reject', 'Yorum Reddet', 'Yorumları reddetme', 'reviews'),
('reviews.delete', 'Yorum Sil', 'Yorumları silme', 'reviews'),

-- Analytics & Reports
('analytics.view', 'Analitik Görüntüle', 'Analitik verilerini görüntüleme', 'analytics'),
('reports.generate', 'Rapor Oluştur', 'Rapor oluşturma', 'reports'),

-- System Management
('settings.view', 'Ayarları Görüntüle', 'Sistem ayarlarını görüntüleme', 'settings'),
('settings.edit', 'Ayarları Düzenle', 'Sistem ayarlarını düzenleme', 'settings'),
('audit_logs.view', 'Denetim Kayıtları', 'Denetim kayıtlarını görüntüleme', 'audit'),
('roles.manage', 'Rol Yönetimi', 'Rolleri ve izinleri yönetme', 'rbac');

-- Assign permissions to roles
-- Super Admin gets all permissions
INSERT OR IGNORE INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- Admin gets most permissions except role management
INSERT OR IGNORE INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE name != 'roles.manage';

-- Moderator gets content moderation permissions
INSERT OR IGNORE INTO role_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE name IN (
    'users.view', 'products.view', 'products.edit', 'products.status',
    'orders.view', 'vendors.view', 'vets.view', 'reviews.view',
    'reviews.approve', 'reviews.reject', 'reviews.delete'
);

-- Support gets customer service permissions
INSERT OR IGNORE INTO role_permissions (role_id, permission_id)
SELECT 4, id FROM permissions WHERE name IN (
    'users.view', 'users.edit', 'orders.view', 'orders.edit',
    'orders.status', 'analytics.view'
);

-- Assign super_admin role to existing admin user
INSERT OR IGNORE INTO user_roles (user_id, role_id)
SELECT id, 1 FROM users WHERE role = 'admin' AND email = 'admin@petshop.com';
