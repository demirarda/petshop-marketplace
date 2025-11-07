-- Add documents column to vendors table
ALTER TABLE vendors ADD COLUMN documents TEXT;

-- Add documents column to vets table
ALTER TABLE vets ADD COLUMN documents TEXT;

-- Add status column to vets table if not exists
ALTER TABLE vets ADD COLUMN status TEXT CHECK(status IN ('pending','approved','rejected','suspended')) DEFAULT 'pending';

-- Create indexes for documents
CREATE INDEX IF NOT EXISTS idx_vets_status ON vets(status);

