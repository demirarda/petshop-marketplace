-- Create settings table
CREATE TABLE IF NOT EXISTS settings (
    key TEXT PRIMARY KEY,
    value TEXT NOT NULL,
    description TEXT,
    type TEXT CHECK(type IN ('string','integer','float','boolean','json')) DEFAULT 'string',
    is_public INTEGER DEFAULT 0,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);

-- Insert default settings
INSERT OR IGNORE INTO settings (key, value, description, type, is_public) VALUES
('site_name', 'PetShop Marketplace', 'Site adı', 'string', 1),
('site_description', 'Evcil hayvan sahipleri için pazar yeri', 'Site açıklaması', 'string', 1),
('default_commission_rate', '0.10', 'Varsayılan komisyon oranı', 'float', 0),
('appointment_slot_duration', '30', 'Randevu slot süresi (dakika)', 'integer', 0),
('max_upload_size', '5242880', 'Maksimum dosya yükleme boyutu (byte)', 'integer', 0),
('currency', 'TRY', 'Para birimi', 'string', 1),
('timezone', 'Europe/Istanbul', 'Zaman dilimi', 'string', 0),
('maintenance_mode', '0', 'Bakım modu', 'boolean', 0);
