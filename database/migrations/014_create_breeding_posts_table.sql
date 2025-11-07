-- Create breeding_posts table
CREATE TABLE IF NOT EXISTS breeding_posts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    title TEXT NOT NULL,
    pet_type TEXT NOT NULL,
    breed TEXT,
    gender TEXT CHECK(gender IN ('male','female')) NOT NULL,
    age_months INTEGER NOT NULL,
    weight REAL,
    color TEXT,
    location TEXT NOT NULL,
    description TEXT,
    photo_path TEXT,
    contact_phone TEXT,
    contact_email TEXT,
    price REAL,
    is_free INTEGER DEFAULT 0,
    status TEXT CHECK(status IN ('active','inactive','sold','adopted')) DEFAULT 'active',
    is_verified INTEGER DEFAULT 0,
    view_count INTEGER DEFAULT 0,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes
CREATE INDEX IF NOT EXISTS idx_breeding_posts_user_id ON breeding_posts(user_id);
CREATE INDEX IF NOT EXISTS idx_breeding_posts_status ON breeding_posts(status);
CREATE INDEX IF NOT EXISTS idx_breeding_posts_pet_type ON breeding_posts(pet_type);
CREATE INDEX IF NOT EXISTS idx_breeding_posts_gender ON breeding_posts(gender);
CREATE INDEX IF NOT EXISTS idx_breeding_posts_location ON breeding_posts(location);
CREATE INDEX IF NOT EXISTS idx_breeding_posts_created_at ON breeding_posts(created_at);
CREATE INDEX IF NOT EXISTS idx_breeding_posts_verified ON breeding_posts(is_verified);
