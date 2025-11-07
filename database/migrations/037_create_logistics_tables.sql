-- Logistics and Supply Chain Tables
-- Migration: 037_create_logistics_tables.sql

-- Shipping Methods Table
CREATE TABLE IF NOT EXISTS shipping_methods (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    base_cost DECIMAL(10,2) DEFAULT 0.00,
    cost_per_kg DECIMAL(10,2) DEFAULT 0.00,
    estimated_days INTEGER DEFAULT 3,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Shipping Rates Table
CREATE TABLE IF NOT EXISTS shipping_rates (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    shipping_method_id INTEGER NOT NULL,
    weight_min DECIMAL(8,2) NOT NULL,
    weight_max DECIMAL(8,2) NOT NULL,
    cost DECIMAL(10,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (shipping_method_id) REFERENCES shipping_methods(id) ON DELETE CASCADE
);

-- Warehouses Table
CREATE TABLE IF NOT EXISTS warehouses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    capacity INTEGER DEFAULT 1000,
    manager VARCHAR(100),
    phone VARCHAR(20),
    notes TEXT,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Suppliers Table
CREATE TABLE IF NOT EXISTS suppliers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    name VARCHAR(100) NOT NULL,
    contact_person VARCHAR(100),
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    payment_terms VARCHAR(100),
    notes TEXT,
    is_active BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Shipments Table
CREATE TABLE IF NOT EXISTS shipments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    vendor_id INTEGER NOT NULL,
    shipping_method_id INTEGER NOT NULL,
    warehouse_id INTEGER NOT NULL,
    tracking_number VARCHAR(50),
    estimated_delivery DATE,
    actual_delivery DATE,
    status VARCHAR(20) DEFAULT 'pending',
    cost DECIMAL(10,2) DEFAULT 0.00,
    weight DECIMAL(8,2) DEFAULT 0.00,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (shipping_method_id) REFERENCES shipping_methods(id) ON DELETE CASCADE,
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id) ON DELETE CASCADE
);

-- Inventory Table
CREATE TABLE IF NOT EXISTS inventory (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL,
    warehouse_id INTEGER NOT NULL,
    quantity INTEGER DEFAULT 0,
    reserved_quantity INTEGER DEFAULT 0,
    min_stock_level INTEGER DEFAULT 10,
    max_stock_level INTEGER DEFAULT 1000,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id) ON DELETE CASCADE,
    UNIQUE(product_id, warehouse_id)
);

-- Inventory Movements Table
CREATE TABLE IF NOT EXISTS inventory_movements (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL,
    warehouse_id INTEGER NOT NULL,
    movement_type VARCHAR(20) NOT NULL, -- 'in', 'out', 'transfer', 'adjustment'
    quantity INTEGER NOT NULL,
    reference_type VARCHAR(50), -- 'order', 'purchase', 'return', 'adjustment'
    reference_id INTEGER,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id) ON DELETE CASCADE
);

-- Supplier Orders Table
CREATE TABLE IF NOT EXISTS supplier_orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    supplier_id INTEGER NOT NULL,
    vendor_id INTEGER NOT NULL,
    order_number VARCHAR(50) NOT NULL,
    order_date DATE NOT NULL,
    expected_delivery DATE,
    actual_delivery DATE,
    total_amount DECIMAL(10,2) DEFAULT 0.00,
    status VARCHAR(20) DEFAULT 'pending',
    delivery_time INTEGER, -- in days
    quality_rating INTEGER DEFAULT 5, -- 1-5 scale
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Supplier Order Items Table
CREATE TABLE IF NOT EXISTS supplier_order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    supplier_order_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL,
    unit_cost DECIMAL(10,2) NOT NULL,
    total_cost DECIMAL(10,2) NOT NULL,
    received_quantity INTEGER DEFAULT 0,
    FOREIGN KEY (supplier_order_id) REFERENCES supplier_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Logistics Analytics Table
CREATE TABLE IF NOT EXISTS logistics_analytics (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    date DATE NOT NULL,
    total_shipments INTEGER DEFAULT 0,
    delivered_shipments INTEGER DEFAULT 0,
    total_shipping_cost DECIMAL(10,2) DEFAULT 0.00,
    avg_delivery_time DECIMAL(5,2) DEFAULT 0.00,
    inventory_turnover DECIMAL(5,2) DEFAULT 0.00,
    warehouse_utilization DECIMAL(5,2) DEFAULT 0.00,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_shipments_vendor_id ON shipments(vendor_id);
CREATE INDEX IF NOT EXISTS idx_shipments_order_id ON shipments(order_id);
CREATE INDEX IF NOT EXISTS idx_shipments_status ON shipments(status);
CREATE INDEX IF NOT EXISTS idx_inventory_product_id ON inventory(product_id);
CREATE INDEX IF NOT EXISTS idx_inventory_warehouse_id ON inventory(warehouse_id);
CREATE INDEX IF NOT EXISTS idx_inventory_movements_product_id ON inventory_movements(product_id);
CREATE INDEX IF NOT EXISTS idx_inventory_movements_warehouse_id ON inventory_movements(warehouse_id);
CREATE INDEX IF NOT EXISTS idx_supplier_orders_supplier_id ON supplier_orders(supplier_id);
CREATE INDEX IF NOT EXISTS idx_supplier_orders_vendor_id ON supplier_orders(vendor_id);
CREATE INDEX IF NOT EXISTS idx_logistics_analytics_vendor_id ON logistics_analytics(vendor_id);
CREATE INDEX IF NOT EXISTS idx_logistics_analytics_date ON logistics_analytics(date);

-- Insert sample data
INSERT OR IGNORE INTO shipping_methods (vendor_id, name, description, base_cost, cost_per_kg, estimated_days) VALUES
(1, 'Standart Kargo', '3-5 iş günü içinde teslimat', 15.00, 2.50, 4),
(1, 'Hızlı Kargo', '1-2 iş günü içinde teslimat', 25.00, 4.00, 2),
(1, 'Aynı Gün Teslimat', 'Aynı gün teslimat (sadece İstanbul)', 35.00, 5.00, 1);

INSERT OR IGNORE INTO warehouses (vendor_id, name, address, capacity, manager, phone) VALUES
(1, 'Ana Depo', 'İstanbul, Türkiye', 5000, 'Ahmet Yılmaz', '+90 212 555 0123'),
(1, 'İkinci Depo', 'Ankara, Türkiye', 3000, 'Mehmet Demir', '+90 312 555 0456');

INSERT OR IGNORE INTO suppliers (vendor_id, name, contact_person, email, phone, address, payment_terms) VALUES
(1, 'ABC Tedarik', 'Ali Veli', 'ali@abctedarik.com', '+90 212 555 0789', 'İstanbul, Türkiye', '30 gün'),
(1, 'XYZ Lojistik', 'Ayşe Kaya', 'ayse@xyzltd.com', '+90 216 555 0321', 'İzmir, Türkiye', '15 gün');
