-- Security and Compliance Tables
-- Migration: 042_create_security_compliance_tables.sql

-- Security Settings Table
CREATE TABLE IF NOT EXISTS security_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    two_factor_enabled BOOLEAN DEFAULT 0,
    session_timeout INTEGER DEFAULT 3600, -- seconds
    max_login_attempts INTEGER DEFAULT 5,
    lockout_duration INTEGER DEFAULT 900, -- seconds
    password_min_length INTEGER DEFAULT 8,
    password_require_special BOOLEAN DEFAULT 1,
    password_require_numbers BOOLEAN DEFAULT 1,
    password_require_uppercase BOOLEAN DEFAULT 1,
    enable_ip_whitelist BOOLEAN DEFAULT 0,
    enable_audit_log BOOLEAN DEFAULT 1,
    enable_security_alerts BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Two Factor Authentication Settings
CREATE TABLE IF NOT EXISTS two_factor_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    secret_key VARCHAR(32) NOT NULL,
    backup_codes TEXT, -- JSON array of backup codes
    is_enabled BOOLEAN DEFAULT 0,
    last_used DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Two Factor Authentication History
CREATE TABLE IF NOT EXISTS two_factor_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    event_type VARCHAR(50) NOT NULL, -- 'enabled', 'disabled', 'backup_used', 'code_used'
    ip_address VARCHAR(45),
    user_agent TEXT,
    success BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Login Attempts Table
CREATE TABLE IF NOT EXISTS login_attempts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    email VARCHAR(255),
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    is_successful BOOLEAN DEFAULT 0,
    failure_reason VARCHAR(100), -- 'invalid_password', 'account_locked', 'two_factor_failed'
    country VARCHAR(2), -- ISO country code
    city VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- IP Whitelist Table
CREATE TABLE IF NOT EXISTS ip_whitelist (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    description VARCHAR(255),
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Blocked IPs Table
CREATE TABLE IF NOT EXISTS blocked_ips (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    reason VARCHAR(255),
    block_type VARCHAR(50) DEFAULT 'manual', -- 'manual', 'automatic', 'temporary'
    blocked_until DATETIME,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- IP History Table
CREATE TABLE IF NOT EXISTS ip_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    country VARCHAR(2),
    city VARCHAR(100),
    isp VARCHAR(255),
    first_seen DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_seen DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Security Alerts Table
CREATE TABLE IF NOT EXISTS security_alerts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    alert_type VARCHAR(50) NOT NULL, -- 'failed_login', 'suspicious_activity', 'data_breach'
    severity VARCHAR(20) DEFAULT 'medium', -- 'low', 'medium', 'high', 'critical'
    title VARCHAR(200) NOT NULL,
    description TEXT,
    affected_resource VARCHAR(500),
    ip_address VARCHAR(45),
    is_resolved BOOLEAN DEFAULT 0,
    resolved_at DATETIME,
    resolved_by INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (resolved_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Audit Logs Table
CREATE TABLE IF NOT EXISTS audit_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    event_type VARCHAR(50) NOT NULL, -- 'login', 'logout', 'data_access', 'data_modification'
    event_category VARCHAR(50) NOT NULL, -- 'authentication', 'authorization', 'data_access'
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    resource_type VARCHAR(100), -- 'user', 'product', 'order', 'payment'
    resource_id INTEGER,
    old_values TEXT, -- JSON
    new_values TEXT, -- JSON
    severity VARCHAR(20) DEFAULT 'info', -- 'info', 'warning', 'error', 'critical'
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Security Events Table
CREATE TABLE IF NOT EXISTS security_events (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    event_type VARCHAR(50) NOT NULL,
    severity VARCHAR(20) DEFAULT 'medium',
    title VARCHAR(200) NOT NULL,
    description TEXT,
    source_ip VARCHAR(45),
    affected_resource VARCHAR(500),
    event_data TEXT, -- JSON additional data
    is_investigated BOOLEAN DEFAULT 0,
    investigation_notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Threat Intelligence Table
CREATE TABLE IF NOT EXISTS threat_intelligence (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    threat_type VARCHAR(50) NOT NULL, -- 'malware', 'phishing', 'ddos', 'botnet'
    threat_level VARCHAR(20) DEFAULT 'medium', -- 'low', 'medium', 'high', 'critical'
    source VARCHAR(100),
    description TEXT,
    indicators TEXT, -- JSON array of IOCs
    affected_systems TEXT, -- JSON array
    mitigation_recommendations TEXT,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Vulnerability Scans Table
CREATE TABLE IF NOT EXISTS vulnerability_scans (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    scan_type VARCHAR(50) NOT NULL, -- 'full', 'quick', 'targeted'
    total_vulnerabilities INTEGER DEFAULT 0,
    high_severity INTEGER DEFAULT 0,
    medium_severity INTEGER DEFAULT 0,
    low_severity INTEGER DEFAULT 0,
    scan_duration INTEGER, -- seconds
    scan_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    scan_results TEXT, -- JSON detailed results
    is_resolved BOOLEAN DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Security Issues Table
CREATE TABLE IF NOT EXISTS security_issues (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    issue_type VARCHAR(50) NOT NULL, -- 'vulnerability', 'misconfiguration', 'weak_password'
    severity VARCHAR(20) DEFAULT 'medium',
    title VARCHAR(200) NOT NULL,
    description TEXT,
    affected_component VARCHAR(100),
    cve_id VARCHAR(20), -- Common Vulnerabilities and Exposures ID
    cvss_score DECIMAL(3,1), -- Common Vulnerability Scoring System
    remediation_steps TEXT,
    is_resolved BOOLEAN DEFAULT 0,
    resolved_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Patch Status Table
CREATE TABLE IF NOT EXISTS patch_status (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    component_name VARCHAR(100) NOT NULL,
    current_version VARCHAR(50),
    latest_version VARCHAR(50),
    patch_available BOOLEAN DEFAULT 0,
    patch_type VARCHAR(50), -- 'security', 'feature', 'bugfix'
    patch_date DATETIME,
    patch_notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Security Recommendations Table
CREATE TABLE IF NOT EXISTS security_recommendations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    recommendation_type VARCHAR(50) NOT NULL,
    category VARCHAR(50) NOT NULL, -- 'authentication', 'network', 'data_protection'
    title VARCHAR(200) NOT NULL,
    description TEXT,
    priority VARCHAR(20) DEFAULT 'medium', -- 'low', 'medium', 'high', 'critical'
    impact_score INTEGER DEFAULT 0, -- 0-100
    effort_level VARCHAR(20) DEFAULT 'medium', -- 'low', 'medium', 'high'
    implementation_steps TEXT,
    is_applied BOOLEAN DEFAULT 0,
    applied_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Risk Assessment Table
CREATE TABLE IF NOT EXISTS risk_assessment (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    risk_category VARCHAR(50) NOT NULL, -- 'data_breach', 'system_outage', 'financial_loss'
    risk_description TEXT,
    likelihood VARCHAR(20) DEFAULT 'medium', -- 'low', 'medium', 'high'
    impact VARCHAR(20) DEFAULT 'medium', -- 'low', 'medium', 'high'
    risk_score INTEGER DEFAULT 0, -- 0-100 calculated score
    mitigation_measures TEXT,
    residual_risk INTEGER DEFAULT 0,
    assessment_date DATE DEFAULT CURRENT_DATE,
    next_review_date DATE,
    assessed_by VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- GDPR Compliance Table
CREATE TABLE IF NOT EXISTS gdpr_compliance (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    compliance_area VARCHAR(100) NOT NULL, -- 'data_processing', 'consent_management', 'data_portability'
    compliance_status VARCHAR(20) DEFAULT 'pending', -- 'compliant', 'non_compliant', 'pending', 'not_applicable'
    compliance_score INTEGER DEFAULT 0, -- 0-100
    requirements_met INTEGER DEFAULT 0,
    total_requirements INTEGER DEFAULT 0,
    last_audit_date DATE,
    next_audit_date DATE,
    compliance_notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- KVKK Compliance Table
CREATE TABLE IF NOT EXISTS kvkk_compliance (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    compliance_area VARCHAR(100) NOT NULL, -- 'data_collection', 'data_storage', 'data_sharing'
    compliance_status VARCHAR(20) DEFAULT 'pending',
    compliance_score INTEGER DEFAULT 0,
    requirements_met INTEGER DEFAULT 0,
    total_requirements INTEGER DEFAULT 0,
    last_audit_date DATE,
    next_audit_date DATE,
    compliance_notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ISO Compliance Table
CREATE TABLE IF NOT EXISTS iso_compliance (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    standard_type VARCHAR(50) NOT NULL, -- 'ISO27001', 'ISO27002', 'ISO22301'
    compliance_status VARCHAR(20) DEFAULT 'pending',
    compliance_score INTEGER DEFAULT 0,
    requirements_met INTEGER DEFAULT 0,
    total_requirements INTEGER DEFAULT 0,
    certification_date DATE,
    expiry_date DATE,
    certification_body VARCHAR(100),
    compliance_notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Compliance Reports Table
CREATE TABLE IF NOT EXISTS compliance_reports (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    report_type VARCHAR(50) NOT NULL, -- 'gdpr', 'kvkk', 'iso', 'security_audit'
    report_name VARCHAR(200) NOT NULL,
    date_range VARCHAR(50), -- '30_days', '90_days', '1_year'
    report_data TEXT, -- JSON report content
    compliance_score INTEGER DEFAULT 0,
    issues_found INTEGER DEFAULT 0,
    recommendations_count INTEGER DEFAULT 0,
    generated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    generated_by INTEGER,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (generated_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Compliance Status Table
CREATE TABLE IF NOT EXISTS compliance_status (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    compliance_type VARCHAR(50) NOT NULL, -- 'gdpr', 'kvkk', 'iso27001', 'sox'
    overall_status VARCHAR(20) DEFAULT 'pending', -- 'compliant', 'non_compliant', 'pending'
    compliance_score INTEGER DEFAULT 0,
    last_check DATETIME DEFAULT CURRENT_TIMESTAMP,
    next_check DATETIME,
    compliance_officer VARCHAR(100),
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- User Activities Table
CREATE TABLE IF NOT EXISTS user_activities (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    activity_type VARCHAR(50) NOT NULL, -- 'login', 'logout', 'data_access', 'data_modification'
    resource_type VARCHAR(100),
    resource_id INTEGER,
    activity_description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    session_id VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- System Events Table
CREATE TABLE IF NOT EXISTS system_events (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    event_type VARCHAR(50) NOT NULL, -- 'system_start', 'system_stop', 'error', 'warning'
    event_category VARCHAR(50) NOT NULL, -- 'system', 'security', 'performance', 'application'
    title VARCHAR(200) NOT NULL,
    description TEXT,
    severity VARCHAR(20) DEFAULT 'info',
    event_data TEXT, -- JSON additional data
    resolved BOOLEAN DEFAULT 0,
    resolved_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Incident Reports Table
CREATE TABLE IF NOT EXISTS incident_reports (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    incident_type VARCHAR(50) NOT NULL, -- 'security_breach', 'data_loss', 'system_outage'
    severity VARCHAR(20) DEFAULT 'medium',
    title VARCHAR(200) NOT NULL,
    description TEXT,
    affected_systems TEXT, -- JSON array
    detection_time DATETIME,
    resolution_time DATETIME,
    root_cause TEXT,
    impact_assessment TEXT,
    lessons_learned TEXT,
    preventive_measures TEXT,
    reported_by VARCHAR(100),
    assigned_to VARCHAR(100),
    status VARCHAR(20) DEFAULT 'open', -- 'open', 'investigating', 'resolved', 'closed'
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Threat Analysis Table
CREATE TABLE IF NOT EXISTS threat_analysis (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    threat_type VARCHAR(50) NOT NULL,
    threat_level VARCHAR(20) DEFAULT 'medium',
    attack_vector VARCHAR(100),
    target_systems TEXT, -- JSON array
    potential_impact TEXT,
    likelihood VARCHAR(20) DEFAULT 'medium',
    mitigation_strategies TEXT,
    monitoring_recommendations TEXT,
    analysis_date DATE DEFAULT CURRENT_DATE,
    analyst VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_security_alerts_user_id ON security_alerts(user_id);
CREATE INDEX IF NOT EXISTS idx_security_alerts_severity ON security_alerts(severity);
CREATE INDEX IF NOT EXISTS idx_security_alerts_is_resolved ON security_alerts(is_resolved);

CREATE INDEX IF NOT EXISTS idx_audit_logs_user_id ON audit_logs(user_id);
CREATE INDEX IF NOT EXISTS idx_audit_logs_event_type ON audit_logs(event_type);
CREATE INDEX IF NOT EXISTS idx_audit_logs_created_at ON audit_logs(created_at);

CREATE INDEX IF NOT EXISTS idx_login_attempts_user_id ON login_attempts(user_id);
CREATE INDEX IF NOT EXISTS idx_login_attempts_ip_address ON login_attempts(ip_address);
CREATE INDEX IF NOT EXISTS idx_login_attempts_is_successful ON login_attempts(is_successful);

CREATE INDEX IF NOT EXISTS idx_security_events_user_id ON security_events(user_id);
CREATE INDEX IF NOT EXISTS idx_security_events_event_type ON security_events(event_type);
CREATE INDEX IF NOT EXISTS idx_security_events_severity ON security_events(severity);

CREATE INDEX IF NOT EXISTS idx_vulnerability_scans_user_id ON vulnerability_scans(user_id);
CREATE INDEX IF NOT EXISTS idx_vulnerability_scans_scan_type ON vulnerability_scans(scan_type);

CREATE INDEX IF NOT EXISTS idx_compliance_reports_user_id ON compliance_reports(user_id);
CREATE INDEX IF NOT EXISTS idx_compliance_reports_report_type ON compliance_reports(report_type);

CREATE INDEX IF NOT EXISTS idx_incident_reports_user_id ON incident_reports(user_id);
CREATE INDEX IF NOT EXISTS idx_incident_reports_incident_type ON incident_reports(incident_type);
CREATE INDEX IF NOT EXISTS idx_incident_reports_status ON incident_reports(status);

-- Insert sample data
INSERT OR IGNORE INTO security_recommendations (user_id, recommendation_type, category, title, description, priority, impact_score, effort_level, implementation_steps) VALUES
(1, 'password_policy', 'authentication', 'Güçlü Şifre Politikası Uygula', 'Minimum 12 karakter, büyük/küçük harf, sayı ve özel karakter gerektiren şifre politikası uygulayın', 'high', 85, 'low', '1. Şifre politikası ayarlarını güncelleyin\n2. Mevcut kullanıcıları bilgilendirin\n3. Şifre yenileme zorunluluğu ekleyin'),
(1, 'two_factor', 'authentication', 'İki Faktörlü Kimlik Doğrulama', 'Tüm kullanıcı hesapları için 2FA etkinleştirin', 'critical', 95, 'medium', '1. 2FA ayarlarını etkinleştirin\n2. Kullanıcıları 2FA kurulumu için yönlendirin\n3. Yedek kodları güvenli şekilde saklayın'),
(1, 'ssl_certificate', 'network', 'SSL Sertifikası Güncelle', 'SSL sertifikasını güncelleyin ve HTTPS kullanımını zorunlu hale getirin', 'high', 80, 'low', '1. SSL sertifikasını yenileyin\n2. HTTPS yönlendirmesi ekleyin\n3. HSTS başlıkları ekleyin'),
(1, 'firewall_config', 'network', 'Firewall Yapılandırması', 'Güvenlik duvarı kurallarını gözden geçirin ve güncelleyin', 'medium', 70, 'medium', '1. Mevcut firewall kurallarını analiz edin\n2. Gereksiz portları kapatın\n3. IP whitelist uygulayın'),
(1, 'data_encryption', 'data_protection', 'Veri Şifreleme', 'Hassas verileri şifreleyin', 'high', 90, 'high', '1. Veritabanı şifreleme etkinleştirin\n2. Dosya şifreleme uygulayın\n3. Şifreleme anahtarlarını güvenli şekilde saklayın');

INSERT OR IGNORE INTO compliance_status (user_id, compliance_type, overall_status, compliance_score, next_check, compliance_officer) VALUES
(1, 'gdpr', 'pending', 75, date('now', '+30 days'), 'Güvenlik Uzmanı'),
(1, 'kvkk', 'compliant', 85, date('now', '+90 days'), 'Veri Koruma Uzmanı'),
(1, 'iso27001', 'non_compliant', 45, date('now', '+60 days'), 'ISO Uzmanı');

INSERT OR IGNORE INTO risk_assessment (user_id, risk_category, risk_description, likelihood, impact, risk_score, mitigation_measures, assessed_by) VALUES
(1, 'data_breach', 'Müşteri verilerinin yetkisiz erişim riski', 'medium', 'high', 75, 'Veri şifreleme, erişim kontrolü, güvenlik eğitimi', 'Güvenlik Uzmanı'),
(1, 'system_outage', 'Sistem kesintisi nedeniyle hizmet kaybı', 'low', 'high', 60, 'Yedekleme sistemleri, failover mekanizmaları', 'Sistem Uzmanı'),
(1, 'financial_loss', 'Güvenlik ihlali nedeniyle mali kayıp', 'low', 'medium', 40, 'Sigorta, güvenlik önlemleri, olay müdahale planı', 'Risk Uzmanı');
