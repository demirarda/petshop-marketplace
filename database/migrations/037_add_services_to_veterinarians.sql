-- Add services column if it doesn't exist
-- Note: SQLite doesn't support IF NOT EXISTS for ALTER TABLE ADD COLUMN
-- This migration should only run if the column doesn't already exist
-- The services column is already included in 011_create_vets_table.sql
-- So this migration is safe to skip if the column exists

-- Check if column exists first (will be handled by migration runner or manual check)
-- If running manually, comment out the line below if services column already exists in vets table
-- ALTER TABLE vets ADD COLUMN services TEXT;
