-- Create vets table
CREATE TABLE IF NOT EXISTS vets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    clinic_name TEXT NOT NULL,
    description TEXT,
    is_emergency INTEGER DEFAULT 0,
    phone TEXT NOT NULL,
    email TEXT,
    city TEXT NOT NULL,
    district TEXT,
    address TEXT NOT NULL,
    lat REAL,
    lng REAL,
    working_hours TEXT, -- JSON format
    services TEXT, -- JSON format
    license_number TEXT,
    experience_years INTEGER,
    rating REAL DEFAULT 0,
    review_count INTEGER DEFAULT 0,
    is_active INTEGER DEFAULT 1,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Create indexes
CREATE INDEX IF NOT EXISTS idx_vets_user_id ON vets(user_id);
CREATE INDEX IF NOT EXISTS idx_vets_emergency ON vets(is_emergency);
CREATE INDEX IF NOT EXISTS idx_vets_city ON vets(city);
CREATE INDEX IF NOT EXISTS idx_vets_active ON vets(is_active);
CREATE INDEX IF NOT EXISTS idx_vets_rating ON vets(rating);
CREATE INDEX IF NOT EXISTS idx_vets_location ON vets(lat, lng);
