-- Advanced Financial Management Tables

-- Invoices
CREATE TABLE IF NOT EXISTS invoices (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    customer_id INTEGER NOT NULL,
    invoice_number VARCHAR(50) UNIQUE NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    tax_amount DECIMAL(10,2) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending', -- pending, paid, overdue, cancelled
    payment_date DATE,
    payment_method VARCHAR(50),
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Invoice Items
CREATE TABLE IF NOT EXISTS invoice_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    invoice_id INTEGER NOT NULL,
    description TEXT NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    tax_rate DECIMAL(5,2) DEFAULT 18.00,
    total DECIMAL(10,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
);

-- Expenses
CREATE TABLE IF NOT EXISTS expenses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    description TEXT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL, -- office_supplies, marketing, rent, utilities, etc.
    expense_date DATE NOT NULL,
    supplier VARCHAR(255),
    payment_method VARCHAR(50) DEFAULT 'cash', -- cash, bank_transfer, credit_card, check
    receipt_number VARCHAR(100),
    receipt_file VARCHAR(500),
    is_tax_deductible BOOLEAN DEFAULT 1,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Tax Settings
CREATE TABLE IF NOT EXISTS tax_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL UNIQUE,
    tax_id VARCHAR(50), -- Tax ID Number
    vat_rate DECIMAL(5,2) DEFAULT 18.00,
    income_tax_rate DECIMAL(5,2) DEFAULT 20.00,
    withholding_tax_rate DECIMAL(5,2) DEFAULT 15.00,
    tax_year INTEGER DEFAULT 2024,
    filing_frequency VARCHAR(20) DEFAULT 'monthly', -- monthly, quarterly, annually
    accountant_name VARCHAR(255),
    accountant_contact VARCHAR(255),
    tax_consultant VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Tax Calculations
CREATE TABLE IF NOT EXISTS tax_calculations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    period_start DATE NOT NULL,
    period_end DATE NOT NULL,
    gross_revenue DECIMAL(10,2) NOT NULL,
    total_expenses DECIMAL(10,2) NOT NULL,
    taxable_income DECIMAL(10,2) NOT NULL,
    vat_collected DECIMAL(10,2) NOT NULL,
    vat_paid DECIMAL(10,2) NOT NULL,
    net_vat DECIMAL(10,2) NOT NULL,
    income_tax DECIMAL(10,2) NOT NULL,
    withholding_tax DECIMAL(10,2) NOT NULL,
    total_tax DECIMAL(10,2) NOT NULL,
    is_filed BOOLEAN DEFAULT 0,
    filed_date DATE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Tax Reports
CREATE TABLE IF NOT EXISTS tax_reports (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    report_type VARCHAR(50) NOT NULL, -- vat_return, income_tax, withholding_tax
    period_start DATE NOT NULL,
    period_end DATE NOT NULL,
    report_date DATE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) DEFAULT 'draft', -- draft, submitted, approved, rejected
    submission_reference VARCHAR(100),
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Financial Reports
CREATE TABLE IF NOT EXISTS financial_reports (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    report_type VARCHAR(50) NOT NULL, -- profit_loss, balance_sheet, cashflow, tax_summary
    period_start DATE NOT NULL,
    period_end DATE NOT NULL,
    report_data TEXT NOT NULL, -- JSON data
    generated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    is_exported BOOLEAN DEFAULT 0,
    export_format VARCHAR(10), -- pdf, excel, csv
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Cashflow Transactions
CREATE TABLE IF NOT EXISTS cashflow_transactions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    type VARCHAR(20) NOT NULL, -- income, expense, transfer
    category VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    transaction_date DATE NOT NULL,
    description TEXT,
    reference_id INTEGER, -- Links to orders, invoices, expenses
    reference_type VARCHAR(50), -- order, invoice, expense, manual
    payment_method VARCHAR(50),
    bank_account VARCHAR(100),
    is_reconciled BOOLEAN DEFAULT 0,
    reconciled_date DATE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Bank Accounts
CREATE TABLE IF NOT EXISTS bank_accounts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    account_name VARCHAR(255) NOT NULL,
    bank_name VARCHAR(255) NOT NULL,
    account_number VARCHAR(50) NOT NULL,
    iban VARCHAR(34),
    swift_code VARCHAR(11),
    currency VARCHAR(3) DEFAULT 'TRY',
    account_type VARCHAR(20) DEFAULT 'checking', -- checking, savings, business
    is_primary BOOLEAN DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    opening_balance DECIMAL(10,2) DEFAULT 0,
    current_balance DECIMAL(10,2) DEFAULT 0,
    last_updated DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Payment Methods
CREATE TABLE IF NOT EXISTS payment_methods (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    name VARCHAR(100) NOT NULL,
    type VARCHAR(50) NOT NULL, -- bank_transfer, credit_card, cash, check, online
    is_enabled BOOLEAN DEFAULT 1,
    processing_fee_percentage DECIMAL(5,2) DEFAULT 0,
    processing_fee_fixed DECIMAL(10,2) DEFAULT 0,
    settlement_days INTEGER DEFAULT 0,
    auto_reconcile BOOLEAN DEFAULT 0,
    settings TEXT, -- JSON configuration
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Financial Goals
CREATE TABLE IF NOT EXISTS financial_goals (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    goal_type VARCHAR(50) NOT NULL, -- revenue, profit, expense_reduction, cash_reserve
    title VARCHAR(255) NOT NULL,
    description TEXT,
    target_amount DECIMAL(10,2) NOT NULL,
    current_amount DECIMAL(10,2) DEFAULT 0,
    target_date DATE NOT NULL,
    start_date DATE NOT NULL,
    status VARCHAR(20) DEFAULT 'active', -- active, achieved, failed, paused
    progress_percentage DECIMAL(5,2) DEFAULT 0,
    is_milestone BOOLEAN DEFAULT 0,
    milestone_rewards TEXT, -- JSON array
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Budget Planning
CREATE TABLE IF NOT EXISTS budgets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    budget_name VARCHAR(255) NOT NULL,
    budget_type VARCHAR(50) NOT NULL, -- monthly, quarterly, yearly, project
    period_start DATE NOT NULL,
    period_end DATE NOT NULL,
    total_budget DECIMAL(10,2) NOT NULL,
    allocated_amount DECIMAL(10,2) NOT NULL,
    spent_amount DECIMAL(10,2) DEFAULT 0,
    remaining_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) DEFAULT 'active', -- active, completed, exceeded, cancelled
    categories TEXT NOT NULL, -- JSON budget breakdown by category
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Financial Alerts
CREATE TABLE IF NOT EXISTS financial_alerts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    alert_type VARCHAR(50) NOT NULL, -- low_cash, overdue_invoice, budget_exceeded, tax_deadline
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    severity VARCHAR(20) DEFAULT 'medium', -- low, medium, high, critical
    threshold_value DECIMAL(10,2),
    current_value DECIMAL(10,2),
    is_active BOOLEAN DEFAULT 1,
    is_read BOOLEAN DEFAULT 0,
    read_at DATETIME,
    triggered_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    resolved_at DATETIME,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Financial KPIs
CREATE TABLE IF NOT EXISTS financial_kpis (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vendor_id INTEGER NOT NULL,
    kpi_name VARCHAR(100) NOT NULL,
    kpi_type VARCHAR(50) NOT NULL, -- revenue, profit_margin, cashflow, roi, etc.
    current_value DECIMAL(10,2) NOT NULL,
    target_value DECIMAL(10,2),
    previous_value DECIMAL(10,2),
    change_percentage DECIMAL(5,2),
    measurement_date DATE NOT NULL,
    period VARCHAR(20) NOT NULL, -- daily, weekly, monthly, quarterly, yearly
    is_positive BOOLEAN, -- true if higher is better
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(user_id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_invoices_vendor_status ON invoices(vendor_id, status);
CREATE INDEX IF NOT EXISTS idx_invoices_due_date ON invoices(due_date);
CREATE INDEX IF NOT EXISTS idx_invoices_customer ON invoices(customer_id);

CREATE INDEX IF NOT EXISTS idx_invoice_items_invoice ON invoice_items(invoice_id);

CREATE INDEX IF NOT EXISTS idx_expenses_vendor_date ON expenses(vendor_id, expense_date);
CREATE INDEX IF NOT EXISTS idx_expenses_category ON expenses(category);
CREATE INDEX IF NOT EXISTS idx_expenses_tax_deductible ON expenses(is_tax_deductible);

CREATE INDEX IF NOT EXISTS idx_tax_calculations_vendor_period ON tax_calculations(vendor_id, period_start, period_end);
CREATE INDEX IF NOT EXISTS idx_tax_calculations_filed ON tax_calculations(is_filed);

CREATE INDEX IF NOT EXISTS idx_tax_reports_vendor_type ON tax_reports(vendor_id, report_type);
CREATE INDEX IF NOT EXISTS idx_tax_reports_period ON tax_reports(period_start, period_end);

CREATE INDEX IF NOT EXISTS idx_financial_reports_vendor_type ON financial_reports(vendor_id, report_type);
CREATE INDEX IF NOT EXISTS idx_financial_reports_period ON financial_reports(period_start, period_end);

CREATE INDEX IF NOT EXISTS idx_cashflow_transactions_vendor_date ON cashflow_transactions(vendor_id, transaction_date);
CREATE INDEX IF NOT EXISTS idx_cashflow_transactions_type ON cashflow_transactions(type);
CREATE INDEX IF NOT EXISTS idx_cashflow_transactions_reconciled ON cashflow_transactions(is_reconciled);

CREATE INDEX IF NOT EXISTS idx_bank_accounts_vendor ON bank_accounts(vendor_id);
CREATE INDEX IF NOT EXISTS idx_bank_accounts_primary ON bank_accounts(is_primary);

CREATE INDEX IF NOT EXISTS idx_payment_methods_vendor ON payment_methods(vendor_id);
CREATE INDEX IF NOT EXISTS idx_payment_methods_enabled ON payment_methods(is_enabled);

CREATE INDEX IF NOT EXISTS idx_financial_goals_vendor_status ON financial_goals(vendor_id, status);
CREATE INDEX IF NOT EXISTS idx_financial_goals_target_date ON financial_goals(target_date);

CREATE INDEX IF NOT EXISTS idx_budgets_vendor_period ON budgets(vendor_id, period_start, period_end);
CREATE INDEX IF NOT EXISTS idx_budgets_status ON budgets(status);

CREATE INDEX IF NOT EXISTS idx_financial_alerts_vendor_active ON financial_alerts(vendor_id, is_active);
CREATE INDEX IF NOT EXISTS idx_financial_alerts_read ON financial_alerts(is_read);
CREATE INDEX IF NOT EXISTS idx_financial_alerts_severity ON financial_alerts(severity);

CREATE INDEX IF NOT EXISTS idx_financial_kpis_vendor_date ON financial_kpis(vendor_id, measurement_date);
CREATE INDEX IF NOT EXISTS idx_financial_kpis_type ON financial_kpis(kpi_type);
CREATE INDEX IF NOT EXISTS idx_financial_kpis_period ON financial_kpis(period);
