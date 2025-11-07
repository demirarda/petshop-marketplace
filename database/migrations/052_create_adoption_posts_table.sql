-- Create adoption_posts table for pet adoption listings
CREATE TABLE IF NOT EXISTS adoption_posts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    title TEXT NOT NULL,
    pet_type TEXT NOT NULL, -- dog, cat, bird, fish, other
    breed TEXT,
    age_months INTEGER,
    gender TEXT CHECK(gender IN ('male', 'female', 'unknown')) DEFAULT 'unknown',
    size TEXT CHECK(size IN ('small', 'medium', 'large', 'extra_large')) DEFAULT 'medium',
    weight REAL,
    color TEXT,
    location TEXT NOT NULL, -- City, district
    address TEXT,
    lat REAL,
    lng REAL,
    description TEXT NOT NULL,
    health_info TEXT, -- Vaccination status, health conditions
    care_requirements TEXT, -- Special care needs
    photo_path TEXT,
    additional_photos TEXT, -- JSON array of photo paths
    contact_phone TEXT NOT NULL,
    contact_email TEXT,
    is_free INTEGER DEFAULT 1, -- 1 = free, 0 = paid
    adoption_fee REAL DEFAULT 0, -- If not free
    status TEXT CHECK(status IN ('available', 'pending', 'adopted', 'cancelled')) DEFAULT 'available',
    is_verified INTEGER DEFAULT 0,
    view_count INTEGER DEFAULT 0,
    inquiry_count INTEGER DEFAULT 0, -- How many people inquired
    is_urgent INTEGER DEFAULT 0, -- Urgent adoption needed
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes
CREATE INDEX IF NOT EXISTS idx_adoption_posts_user_id ON adoption_posts(user_id);
CREATE INDEX IF NOT EXISTS idx_adoption_posts_status ON adoption_posts(status);
CREATE INDEX IF NOT EXISTS idx_adoption_posts_pet_type ON adoption_posts(pet_type);
CREATE INDEX IF NOT EXISTS idx_adoption_posts_location ON adoption_posts(location);
CREATE INDEX IF NOT EXISTS idx_adoption_posts_created_at ON adoption_posts(created_at);
CREATE INDEX IF NOT EXISTS idx_adoption_posts_verified ON adoption_posts(is_verified);
CREATE INDEX IF NOT EXISTS idx_adoption_posts_urgent ON adoption_posts(is_urgent);
CREATE INDEX IF NOT EXISTS idx_adoption_posts_is_free ON adoption_posts(is_free);

