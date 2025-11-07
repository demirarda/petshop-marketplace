-- Create favorites table
CREATE TABLE IF NOT EXISTS favorites (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    item_type TEXT CHECK(item_type IN ('product','vendor','vet')) NOT NULL,
    item_id INTEGER NOT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE(user_id, item_type, item_id)
);

-- Create follows table for vendor/vet following
CREATE TABLE IF NOT EXISTS follows (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    follower_id INTEGER NOT NULL,
    followable_type TEXT CHECK(followable_type IN ('vendor','vet')) NOT NULL,
    followable_id INTEGER NOT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE(follower_id, followable_type, followable_id)
);

-- Create notifications for follow activities
CREATE TABLE IF NOT EXISTS follow_notifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    follow_id INTEGER NOT NULL,
    notification_type TEXT CHECK(notification_type IN ('new_product','new_appointment_slot','promotion','announcement')) NOT NULL,
    title TEXT NOT NULL,
    message TEXT NOT NULL,
    is_read INTEGER DEFAULT 0,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (follow_id) REFERENCES follows(id) ON DELETE CASCADE
);

-- Create indexes
CREATE INDEX IF NOT EXISTS idx_favorites_user_id ON favorites(user_id);
CREATE INDEX IF NOT EXISTS idx_favorites_item ON favorites(item_type, item_id);
CREATE INDEX IF NOT EXISTS idx_favorites_user_item ON favorites(user_id, item_type);

CREATE INDEX IF NOT EXISTS idx_follows_follower_id ON follows(follower_id);
CREATE INDEX IF NOT EXISTS idx_follows_followable ON follows(followable_type, followable_id);
CREATE INDEX IF NOT EXISTS idx_follows_follower_followable ON follows(follower_id, followable_type);

CREATE INDEX IF NOT EXISTS idx_follow_notifications_follow_id ON follow_notifications(follow_id);
CREATE INDEX IF NOT EXISTS idx_follow_notifications_read ON follow_notifications(is_read);
