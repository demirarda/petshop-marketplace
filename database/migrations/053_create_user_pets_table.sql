-- Create user_pets table for storing user's pet information
CREATE TABLE IF NOT EXISTS user_pets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    name TEXT NOT NULL,
    pet_type TEXT NOT NULL, -- dog, cat, bird, fish, rabbit, hamster, other
    breed TEXT,
    gender TEXT CHECK(gender IN ('male', 'female', 'unknown')) DEFAULT 'unknown',
    birth_date TEXT, -- YYYY-MM-DD format
    weight REAL,
    color TEXT,
    photo_path TEXT,
    microchip_number TEXT,
    vaccination_info TEXT, -- JSON format
    health_notes TEXT,
    special_needs TEXT,
    veterinarian_id INTEGER, -- Optional: link to vet
    is_active INTEGER DEFAULT 1,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (veterinarian_id) REFERENCES vets(id) ON DELETE SET NULL
);

-- Create indexes
CREATE INDEX IF NOT EXISTS idx_user_pets_user_id ON user_pets(user_id);
CREATE INDEX IF NOT EXISTS idx_user_pets_pet_type ON user_pets(pet_type);
CREATE INDEX IF NOT EXISTS idx_user_pets_is_active ON user_pets(is_active);
CREATE INDEX IF NOT EXISTS idx_user_pets_veterinarian_id ON user_pets(veterinarian_id);

