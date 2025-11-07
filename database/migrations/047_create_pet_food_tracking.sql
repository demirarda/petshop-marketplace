-- Create pet_food_tracking table for AI-powered food management
CREATE TABLE IF NOT EXISTS pet_food_tracking (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    order_id INTEGER,
    product_id INTEGER NOT NULL,
    pet_id INTEGER NOT NULL,
    product_name TEXT NOT NULL,
    product_weight REAL NOT NULL, -- Total weight in kg
    daily_portion REAL NOT NULL, -- AI calculated daily portion in grams
    start_date TEXT NOT NULL,
    estimated_end_date TEXT NOT NULL,
    current_remaining_weight REAL NOT NULL, -- Current remaining weight
    is_active INTEGER DEFAULT 1,
    ai_notes TEXT, -- AI generated notes about feeding
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (pet_id) REFERENCES user_pets(id) ON DELETE CASCADE
);

-- Create pet_food_consumption_log table for tracking daily consumption
CREATE TABLE IF NOT EXISTS pet_food_consumption_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tracking_id INTEGER NOT NULL,
    consumption_date TEXT NOT NULL,
    consumed_weight REAL NOT NULL, -- Weight consumed in grams
    notes TEXT,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tracking_id) REFERENCES pet_food_tracking(id) ON DELETE CASCADE
);

-- Create pet_food_notifications table for smart notifications
CREATE TABLE IF NOT EXISTS pet_food_notifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tracking_id INTEGER NOT NULL,
    notification_type TEXT NOT NULL, -- 'low_stock', 'almost_empty', 'refill_reminder', 'feeding_reminder'
    message TEXT NOT NULL,
    scheduled_date TEXT NOT NULL,
    is_sent INTEGER DEFAULT 0,
    sent_at TEXT,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tracking_id) REFERENCES pet_food_tracking(id) ON DELETE CASCADE
);

-- Create pet_feeding_schedule table for personalized feeding schedules
CREATE TABLE IF NOT EXISTS pet_feeding_schedule (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pet_id INTEGER NOT NULL,
    feeding_times TEXT NOT NULL, -- JSON array of feeding times like ["08:00", "18:00"]
    portion_per_meal REAL NOT NULL, -- Portion per meal in grams
    is_active INTEGER DEFAULT 1,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pet_id) REFERENCES user_pets(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_pet_food_tracking_user_id ON pet_food_tracking(user_id);
CREATE INDEX IF NOT EXISTS idx_pet_food_tracking_pet_id ON pet_food_tracking(pet_id);
CREATE INDEX IF NOT EXISTS idx_pet_food_tracking_active ON pet_food_tracking(user_id, is_active);
CREATE INDEX IF NOT EXISTS idx_consumption_log_tracking_id ON pet_food_consumption_log(tracking_id);
CREATE INDEX IF NOT EXISTS idx_consumption_log_date ON pet_food_consumption_log(consumption_date);
CREATE INDEX IF NOT EXISTS idx_notifications_scheduled ON pet_food_notifications(scheduled_date, is_sent);
CREATE INDEX IF NOT EXISTS idx_feeding_schedule_pet_id ON pet_feeding_schedule(pet_id);

-- Create AI feeding recommendations table
CREATE TABLE IF NOT EXISTS ai_feeding_recommendations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pet_type TEXT NOT NULL,
    breed TEXT,
    age_months INTEGER,
    weight_range_min REAL,
    weight_range_max REAL,
    activity_level TEXT, -- 'low', 'medium', 'high'
    daily_calories INTEGER,
    recommended_daily_portion REAL, -- in grams
    feeding_frequency INTEGER, -- meals per day
    special_notes TEXT,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

-- Insert AI feeding recommendations data
INSERT INTO ai_feeding_recommendations (pet_type, breed, age_months, weight_range_min, weight_range_max, activity_level, daily_calories, recommended_daily_portion, feeding_frequency, special_notes) VALUES 
-- Dogs
('dog', 'Golden Retriever', 12, 25.0, 35.0, 'high', 1800, 300, 2, 'Aktif köpekler için yüksek protein'),
('dog', 'Golden Retriever', 6, 15.0, 25.0, 'high', 1200, 200, 3, 'Yavru köpekler için özel formül'),
('dog', 'Husky', 12, 20.0, 30.0, 'high', 1600, 280, 2, 'Soğuk iklim köpekleri için yüksek kalori'),
('dog', 'Husky', 6, 10.0, 20.0, 'high', 1000, 170, 3, 'Yavru Husky için özel beslenme'),
('dog', 'Labrador', 12, 25.0, 35.0, 'medium', 1500, 250, 2, 'Orta aktivite seviyesi'),
('dog', 'Labrador', 6, 15.0, 25.0, 'medium', 1000, 180, 3, 'Yavru Labrador beslenmesi'),
('dog', 'German Shepherd', 12, 30.0, 40.0, 'high', 2000, 350, 2, 'Büyük ırk köpekler için'),
('dog', 'German Shepherd', 6, 20.0, 30.0, 'high', 1400, 240, 3, 'Yavru German Shepherd'),

-- Cats
('cat', 'British Shorthair', 12, 3.0, 6.0, 'low', 250, 60, 2, 'Sakin kediler için'),
('cat', 'British Shorthair', 6, 2.0, 4.0, 'medium', 200, 50, 3, 'Yavru kedi beslenmesi'),
('cat', 'Persian', 12, 3.5, 7.0, 'low', 280, 70, 2, 'Uzun tüylü kediler için'),
('cat', 'Persian', 6, 2.5, 4.5, 'medium', 220, 55, 3, 'Yavru Persian'),
('cat', 'Maine Coon', 12, 4.0, 8.0, 'medium', 350, 85, 2, 'Büyük ırk kediler'),
('cat', 'Maine Coon', 6, 3.0, 5.0, 'high', 280, 70, 3, 'Yavru Maine Coon'),

-- General recommendations
('dog', NULL, 12, 5.0, 10.0, 'medium', 400, 80, 2, 'Küçük ırk köpekler'),
('dog', NULL, 12, 10.0, 20.0, 'medium', 800, 140, 2, 'Orta ırk köpekler'),
('dog', NULL, 12, 20.0, 40.0, 'medium', 1200, 200, 2, 'Büyük ırk köpekler'),
('cat', NULL, 12, 2.0, 4.0, 'low', 200, 50, 2, 'Yetişkin kediler'),
('cat', NULL, 6, 1.0, 3.0, 'high', 150, 40, 3, 'Yavru kediler');
