-- Migration: Add 2FA fields to users table
-- File: database/migrations/028_add_2fa_to_users.sql

ALTER TABLE users ADD COLUMN two_factor_secret VARCHAR(255) DEFAULT NULL;
ALTER TABLE users ADD COLUMN two_factor_enabled BOOLEAN DEFAULT 0;
ALTER TABLE users ADD COLUMN two_factor_backup_codes TEXT DEFAULT NULL;
ALTER TABLE users ADD COLUMN two_factor_verified_at DATETIME DEFAULT NULL;
