-- Create appointment_slots table
CREATE TABLE IF NOT EXISTS appointment_slots (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vet_id INTEGER NOT NULL,
    date TEXT NOT NULL,
    start_time TEXT NOT NULL,
    end_time TEXT NOT NULL,
    duration_minutes INTEGER DEFAULT 30,
    is_available INTEGER DEFAULT 1,
    is_blocked INTEGER DEFAULT 0,
    block_reason TEXT,
    max_appointments INTEGER DEFAULT 1,
    current_appointments INTEGER DEFAULT 0,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vet_id) REFERENCES vets(id) ON DELETE CASCADE
);

-- Create indexes
CREATE INDEX IF NOT EXISTS idx_appointment_slots_vet_id ON appointment_slots(vet_id);
CREATE INDEX IF NOT EXISTS idx_appointment_slots_date ON appointment_slots(date);
CREATE INDEX IF NOT EXISTS idx_appointment_slots_available ON appointment_slots(is_available, is_blocked);
CREATE INDEX IF NOT EXISTS idx_appointment_slots_vet_date ON appointment_slots(vet_id, date);
