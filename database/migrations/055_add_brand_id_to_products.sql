-- Add brand_id column to products table
ALTER TABLE products ADD COLUMN brand_id INTEGER;

-- Add foreign key constraint
-- Note: SQLite doesn't support adding foreign keys via ALTER TABLE directly
-- We'll rely on the application logic to maintain referential integrity

-- Create index for better performance
CREATE INDEX IF NOT EXISTS idx_products_brand_id ON products(brand_id);

