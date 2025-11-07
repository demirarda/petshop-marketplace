-- Create payments table
CREATE TABLE IF NOT EXISTS payments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    provider TEXT NOT NULL,
    provider_transaction_id TEXT,
    status TEXT CHECK(status IN ('pending','processing','completed','failed','cancelled','refunded')) DEFAULT 'pending',
    amount REAL NOT NULL,
    commission_total REAL NOT NULL DEFAULT 0,
    net_total REAL NOT NULL,
    currency TEXT DEFAULT 'TRY',
    payment_method TEXT,
    gateway_response TEXT, -- JSON response from payment gateway
    processed_at TEXT,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Create indexes
CREATE INDEX IF NOT EXISTS idx_payments_order_id ON payments(order_id);
CREATE INDEX IF NOT EXISTS idx_payments_provider ON payments(provider);
CREATE INDEX IF NOT EXISTS idx_payments_status ON payments(status);
CREATE INDEX IF NOT EXISTS idx_payments_created_at ON payments(created_at);
