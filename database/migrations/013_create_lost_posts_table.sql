-- Create lost_posts table
CREATE TABLE IF NOT EXISTS lost_posts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    title TEXT NOT NULL,
    pet_type TEXT NOT NULL,
    breed TEXT,
    color TEXT,
    size TEXT, -- small, medium, large
    age_months INTEGER,
    gender TEXT CHECK(gender IN ('male','female','unknown')) DEFAULT 'unknown',
    last_seen_lat REAL,
    last_seen_lng REAL,
    last_seen_address TEXT,
    last_seen_at TEXT NOT NULL,
    description TEXT,
    photo_path TEXT,
    contact_phone TEXT,
    contact_email TEXT,
    reward_amount REAL,
    status TEXT CHECK(status IN ('open','found','closed')) DEFAULT 'open',
    is_verified INTEGER DEFAULT 0,
    view_count INTEGER DEFAULT 0,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes
CREATE INDEX IF NOT EXISTS idx_lost_posts_user_id ON lost_posts(user_id);
CREATE INDEX IF NOT EXISTS idx_lost_posts_status ON lost_posts(status);
CREATE INDEX IF NOT EXISTS idx_lost_posts_pet_type ON lost_posts(pet_type);
CREATE INDEX IF NOT EXISTS idx_lost_posts_location ON lost_posts(last_seen_lat, last_seen_lng);
CREATE INDEX IF NOT EXISTS idx_lost_posts_created_at ON lost_posts(created_at);
CREATE INDEX IF NOT EXISTS idx_lost_posts_verified ON lost_posts(is_verified);
