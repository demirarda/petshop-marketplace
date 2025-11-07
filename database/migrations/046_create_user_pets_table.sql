-- Create user_pets table for customer pet management
CREATE TABLE IF NOT EXISTS user_pets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    name TEXT NOT NULL,
    pet_type TEXT NOT NULL, -- dog, cat, bird, rabbit, etc.
    breed TEXT,
    gender TEXT, -- male, female, unknown
    birth_date TEXT,
    age_months INTEGER,
    weight REAL,
    color TEXT,
    microchip_number TEXT,
    photo_path TEXT,
    description TEXT,
    special_notes TEXT, -- Allergies, medications, special care
    is_active INTEGER DEFAULT 1,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create user_pet_health_records table for tracking
CREATE TABLE IF NOT EXISTS user_pet_health_records (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pet_id INTEGER NOT NULL,
    record_type TEXT NOT NULL, -- vaccination, checkup, illness, surgery, medication
    title TEXT NOT NULL,
    description TEXT,
    record_date TEXT NOT NULL,
    vet_id INTEGER,
    notes TEXT,
    next_due_date TEXT, -- For vaccinations, checkups
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pet_id) REFERENCES user_pets(id) ON DELETE CASCADE,
    FOREIGN KEY (vet_id) REFERENCES vets(id) ON DELETE SET NULL
);

-- Create indexes
CREATE INDEX IF NOT EXISTS idx_user_pets_user_id ON user_pets(user_id);
CREATE INDEX IF NOT EXISTS idx_user_pets_active ON user_pets(user_id, is_active);
CREATE INDEX IF NOT EXISTS idx_pet_health_records_pet_id ON user_pet_health_records(pet_id);
CREATE INDEX IF NOT EXISTS idx_pet_health_records_date ON user_pet_health_records(pet_id, record_date);

