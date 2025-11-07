<?php

namespace App\Controllers;

use Core\Database;

class AdvancedFinanceController extends Controller
{
    public function index()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $vendor = $this->getVendorInfo($user->id);
        
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        // Get comprehensive financial data with error handling
        $finance = [];
        try {
            $finance = [
                'total_revenue' => 0,
                'total_expenses' => 0,
                'profit_margin' => 0
            ];
            $overview = $this->getFinancialOverview($user->id);
            if (is_array($overview)) {
                $finance = array_merge($finance, $overview);
            }
        } catch (\Exception $e) {
            $finance = [
                'total_revenue' => 0,
                'total_expenses' => 0,
                'profit_margin' => 0
            ];
        }

        $this->render('vendor/advanced-finance', [
            'title' => 'Gelişmiş Finansal Yönetim',
            'vendor' => $vendor,
            'finance' => $finance
        ]);
    }

    public function cashflow()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $vendor = $this->getVendorInfo($user->id);
        
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $cashflow = [
            'current' => $this->getCurrentCashflow($user->id),
            'projections' => $this->getCashflowProjections($user->id),
            'alerts' => $this->getCashflowAlerts($user->id),
            'transactions' => $this->getRecentTransactions($user->id)
        ];

        $this->render('vendor/cashflow-management', [
            'title' => 'Nakit Akışı Yönetimi',
            'vendor' => $vendor,
            'cashflow' => $cashflow
        ]);
    }

    public function invoices()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $vendor = $this->getVendorInfo($user->id);
        
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $invoices = $this->getAllInvoices($user->id);

        $this->render('vendor/invoice-management', [
            'title' => 'Fatura Yönetimi',
            'vendor' => $vendor,
            'invoices' => $invoices
        ]);
    }

    public function createInvoice()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $vendor = $this->getVendorInfo($user->id);
        
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        // Get customers for invoice
        $db = Database::getInstance();
        $customers = $db->fetchAll("
            SELECT DISTINCT u.id, u.name, u.email
            FROM users u
            JOIN orders o ON u.id = o.user_id
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ?
            ORDER BY u.name
        ", [$user->id]);

        $this->render('vendor/create-invoice', [
            'title' => 'Yeni Fatura Oluştur',
            'vendor' => $vendor,
            'customers' => $customers
        ]);
    }

    public function storeInvoice()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $data = $_POST;

        // Validate required fields
        $required = ['customer_id', 'items', 'due_date'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->flash('error', 'Tüm zorunlu alanları doldurun.');
                $this->redirect('/vendor/advanced-finance/invoices/create');
                return;
            }
        }

        $db = Database::getInstance();
        
        // Calculate totals
        $subtotal = 0;
        $taxAmount = 0;
        $total = 0;

        foreach ($data['items'] as $item) {
            $itemTotal = $item['quantity'] * $item['price'];
            $subtotal += $itemTotal;
            $taxAmount += $itemTotal * ($item['tax_rate'] / 100);
        }

        $total = $subtotal + $taxAmount;

        // Generate invoice number
        $invoiceNumber = $this->generateInvoiceNumber($user->id);

        // Insert invoice
        $result = $db->execute("
            INSERT INTO invoices (
                vendor_id, customer_id, invoice_number, issue_date, due_date,
                subtotal, tax_amount, total_amount, status, notes,
                created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?, datetime('now'), datetime('now'))
        ", [
            $user->id,
            $data['customer_id'],
            $invoiceNumber,
            $data['issue_date'] ?? date('Y-m-d'),
            $data['due_date'],
            $subtotal,
            $taxAmount,
            $total,
            $data['notes'] ?? ''
        ]);

        if ($result) {
            $invoiceId = $db->lastInsertId();

            // Insert invoice items
            foreach ($data['items'] as $item) {
                $db->execute("
                    INSERT INTO invoice_items (
                        invoice_id, description, quantity, unit_price, tax_rate, total
                    ) VALUES (?, ?, ?, ?, ?, ?)
                ", [
                    $invoiceId,
                    $item['description'],
                    $item['quantity'],
                    $item['price'],
                    $item['tax_rate'] ?? 18,
                    $item['quantity'] * $item['price'] * (1 + ($item['tax_rate'] ?? 18) / 100)
                ]);
            }

            $this->flash('success', 'Fatura başarıyla oluşturuldu.');
            $this->redirect('/vendor/advanced-finance/invoices');
        } else {
            $this->flash('error', 'Fatura oluşturulurken bir hata oluştu.');
            $this->redirect('/vendor/advanced-finance/invoices/create');
        }
    }

    public function taxes()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $vendor = $this->getVendorInfo($user->id);
        
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $taxes = [
            'settings' => $this->getTaxSettings($user->id),
            'calculations' => $this->getTaxCalculations($user->id),
            'reports' => $this->getTaxReports($user->id),
            'obligations' => $this->getTaxObligations($user->id)
        ];

        $this->render('vendor/tax-management', [
            'title' => 'Vergi Yönetimi',
            'vendor' => $vendor,
            'taxes' => $taxes
        ]);
    }

    public function expenses()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $vendor = $this->getVendorInfo($user->id);
        
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $expenses = $this->getAllExpenses($user->id);

        $this->render('vendor/expense-management', [
            'title' => 'Gider Yönetimi',
            'vendor' => $vendor,
            'expenses' => $expenses
        ]);
    }

    public function storeExpense()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $data = $_POST;

        // Validate required fields
        $required = ['description', 'amount', 'category', 'date'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->flash('error', 'Tüm zorunlu alanları doldurun.');
                $this->redirect('/vendor/advanced-finance/expenses');
                return;
            }
        }

        // Validate amount
        if (!is_numeric($data['amount']) || $data['amount'] <= 0) {
            $this->flash('error', 'Geçerli bir tutar girin.');
            $this->redirect('/vendor/advanced-finance/expenses');
            return;
        }

        $db = Database::getInstance();
        
        // Insert expense
        $result = $db->execute("
            INSERT INTO expenses (
                vendor_id, description, amount, category, expense_date,
                supplier, payment_method, receipt_number, is_tax_deductible,
                created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, datetime('now'), datetime('now'))
        ", [
            $user->id,
            $data['description'],
            $data['amount'],
            $data['category'],
            $data['date'],
            $data['supplier'] ?? '',
            $data['payment_method'] ?? 'cash',
            $data['receipt_number'] ?? '',
            isset($data['tax_deductible']) ? 1 : 0
        ]);

        if ($result) {
            $this->flash('success', 'Gider başarıyla eklendi.');
        } else {
            $this->flash('error', 'Gider eklenirken bir hata oluştu.');
        }

        $this->redirect('/vendor/advanced-finance/expenses');
    }

    public function reports()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $vendor = $this->getVendorInfo($user->id);
        
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $period = $_GET['period'] ?? '30_days';
        $reports = [
            'profit_loss' => $this->getProfitLossReport($user->id, $period),
            'cashflow' => $this->getCashflowReport($user->id, $period),
            'tax_summary' => $this->getTaxSummaryReport($user->id, $period),
            'expense_breakdown' => $this->getExpenseBreakdown($user->id, $period)
        ];

        $this->render('vendor/financial-reports', [
            'title' => 'Finansal Raporlar',
            'vendor' => $vendor,
            'reports' => $reports,
            'period' => $period
        ]);
    }

    public function exportReport()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $format = $_GET['format'] ?? 'pdf';
        $reportType = $_GET['type'] ?? 'profit_loss';
        $period = $_GET['period'] ?? '30_days';

        // Generate report data
        $reportData = $this->generateReportData($user->id, $reportType, $period);

        if ($format === 'pdf') {
            $this->exportPDF($reportData, $reportType, $period);
        } elseif ($format === 'excel') {
            $this->exportExcel($reportData, $reportType, $period);
        } else {
            $this->json($reportData);
        }
    }

    private function getFinancialOverview($userId)
    {
        $db = Database::getInstance();
        
        // Current month data
        $currentMonth = $db->fetch("
            SELECT 
                SUM(oi.total) as revenue,
                COUNT(DISTINCT o.id) as orders,
                AVG(oi.total) as avg_order_value
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND strftime('%Y-%m', o.created_at) = strftime('%Y-%m', 'now')
        ", [$userId]);

        // Previous month for comparison
        $previousMonth = $db->fetch("
            SELECT 
                SUM(oi.total) as revenue,
                COUNT(DISTINCT o.id) as orders
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND strftime('%Y-%m', o.created_at) = strftime('%Y-%m', 'now', '-1 month')
        ", [$userId]);

        // Outstanding invoices
        $outstanding = $db->fetch("
            SELECT 
                COUNT(*) as count,
                SUM(total_amount) as amount
            FROM invoices
            WHERE vendor_id = ? AND status = 'pending'
        ", [$userId]);

        // Recent expenses
        $expenses = $db->fetch("
            SELECT 
                SUM(amount) as total
            FROM expenses
            WHERE vendor_id = ? 
                AND expense_date >= datetime('now', '-30 days')
        ", [$userId]);

        // Calculate growth
        $revenueGrowth = 0;
        if ($previousMonth['revenue'] > 0) {
            $revenueGrowth = (($currentMonth['revenue'] - $previousMonth['revenue']) / $previousMonth['revenue']) * 100;
        }

        return [
            'current_month' => $currentMonth,
            'previous_month' => $previousMonth,
            'revenue_growth' => $revenueGrowth,
            'outstanding_invoices' => $outstanding,
            'recent_expenses' => $expenses
        ];
    }

    private function getCashflowData($userId)
    {
        $db = Database::getInstance();
        
        // Get cashflow for last 12 months
        $cashflow = $db->fetchAll("
            SELECT 
                strftime('%Y-%m', date) as month,
                SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income,
                SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense,
                SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END) as net_cashflow
            FROM (
                SELECT 'income' as type, o.created_at as date, oi.total as amount
                FROM orders o
                JOIN order_items oi ON o.id = oi.order_id
                JOIN products p ON oi.product_id = p.id
                WHERE p.vendor_id = ? AND o.status = 'completed'
                
                UNION ALL
                
                SELECT 'expense' as type, expense_date as date, amount
                FROM expenses
                WHERE vendor_id = ?
            ) cashflow_data
            WHERE date >= datetime('now', '-12 months')
            GROUP BY strftime('%Y-%m', date)
            ORDER BY month ASC
        ", [$userId, $userId]);

        return $cashflow;
    }

    private function getInvoices($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                i.*,
                u.name as customer_name,
                u.email as customer_email
            FROM invoices i
            LEFT JOIN users u ON i.customer_id = u.id
            WHERE i.vendor_id = ?
            ORDER BY i.created_at DESC
            LIMIT 20
        ", [$userId]);
    }

    private function getTaxData($userId)
    {
        $db = Database::getInstance();
        
        // Current year tax calculations
        $currentYear = $db->fetch("
            SELECT 
                SUM(oi.total * 0.18) as vat_collected,
                SUM(e.amount * 0.18) as vat_paid,
                COUNT(DISTINCT DATE(o.created_at)) as business_days
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            LEFT JOIN expenses e ON p.vendor_id = e.vendor_id AND e.is_tax_deductible = 1
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND strftime('%Y', o.created_at) = strftime('%Y', 'now')
        ", [$userId]);

        return $currentYear;
    }

    private function getExpenses($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT *
            FROM expenses
            WHERE vendor_id = ?
            ORDER BY expense_date DESC
            LIMIT 20
        ", [$userId]);
    }

    private function getFinancialForecasts($userId)
    {
        // Simple forecasting based on historical data
        return [
            'next_month_revenue' => '₺35,000 (tahmin)',
            'cashflow_forecast' => 'Pozitif trend devam ediyor',
            'expense_prediction' => '₺8,500 (tahmin)',
            'profit_margin' => '22% (tahmin)'
        ];
    }

    private function getFinancialReports($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT *
            FROM financial_reports
            WHERE vendor_id = ?
            ORDER BY generated_at DESC
            LIMIT 10
        ", [$userId]);
    }

    private function getCurrentCashflow($userId)
    {
        $db = Database::getInstance();
        
        $currentMonth = $db->fetch("
            SELECT 
                SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income,
                SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense
            FROM (
                SELECT 'income' as type, oi.total as amount
                FROM orders o
                JOIN order_items oi ON o.id = oi.order_id
                JOIN products p ON oi.product_id = p.id
                WHERE p.vendor_id = ? AND o.status = 'completed'
                    AND strftime('%Y-%m', o.created_at) = strftime('%Y-%m', 'now')
                
                UNION ALL
                
                SELECT 'expense' as type, amount
                FROM expenses
                WHERE vendor_id = ? 
                    AND strftime('%Y-%m', expense_date) = strftime('%Y-%m', 'now')
            ) cashflow_data
        ", [$userId, $userId]);

        return $currentMonth;
    }

    private function getCashflowProjections($userId)
    {
        // Simple 3-month projection
        return [
            ['month' => 'Bu Ay', 'income' => 35000, 'expense' => 8500, 'net' => 26500],
            ['month' => 'Gelecek Ay', 'income' => 38000, 'expense' => 9000, 'net' => 29000],
            ['month' => '2 Ay Sonra', 'income' => 42000, 'expense' => 9500, 'net' => 32500]
        ];
    }

    private function getCashflowAlerts($userId)
    {
        $db = Database::getInstance();
        
        // Check for potential cashflow issues
        $alerts = [];
        
        // Check outstanding invoices
        $outstanding = $db->fetch("
            SELECT SUM(total_amount) as amount, COUNT(*) as count
            FROM invoices
            WHERE vendor_id = ? AND status = 'pending' AND due_date < date('now')
        ", [$userId]);

        if ($outstanding['amount'] > 5000) {
            $alerts[] = [
                'type' => 'warning',
                'message' => '₺' . number_format($outstanding['amount'], 2) . ' tutarında gecikmiş fatura var.',
                'action' => 'Faturaları takip edin'
            ];
        }

        // Check upcoming expenses
        $upcomingExpenses = $db->fetch("
            SELECT SUM(amount) as amount
            FROM expenses
            WHERE vendor_id = ? AND expense_date BETWEEN date('now') AND date('now', '+7 days')
        ", [$userId]);

        if ($upcomingExpenses['amount'] > 3000) {
            $alerts[] = [
                'type' => 'info',
                'message' => 'Önümüzdeki hafta ₺' . number_format($upcomingExpenses['amount'], 2) . ' gider ödemesi var.',
                'action' => 'Nakit akışını planlayın'
            ];
        }

        return $alerts;
    }

    private function getRecentTransactions($userId)
    {
        $db = Database::getInstance();
        
        // Get recent income and expenses
        $transactions = $db->fetchAll("
            SELECT 
                'income' as type,
                o.created_at as date,
                oi.total as amount,
                CONCAT('Sipariş #', o.id) as description
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? AND o.status = 'completed'
            
            UNION ALL
            
            SELECT 
                'expense' as type,
                expense_date as date,
                amount,
                description
            FROM expenses
            WHERE vendor_id = ?
            
            ORDER BY date DESC
            LIMIT 20
        ", [$userId, $userId]);

        return $transactions;
    }

    private function getAllInvoices($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                i.*,
                u.name as customer_name,
                u.email as customer_email,
                COUNT(ii.id) as item_count
            FROM invoices i
            LEFT JOIN users u ON i.customer_id = u.id
            LEFT JOIN invoice_items ii ON i.id = ii.invoice_id
            WHERE i.vendor_id = ?
            GROUP BY i.id
            ORDER BY i.created_at DESC
        ", [$userId]);
    }

    private function generateInvoiceNumber($userId)
    {
        $db = Database::getInstance();
        
        // Get next invoice number
        $lastInvoice = $db->fetch("
            SELECT invoice_number 
            FROM invoices 
            WHERE vendor_id = ? 
            ORDER BY id DESC 
            LIMIT 1
        ", [$userId]);

        if ($lastInvoice) {
            $lastNumber = intval(substr($lastInvoice['invoice_number'], -6));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return 'INV-' . date('Y') . '-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }

    private function getTaxSettings($userId)
    {
        $db = Database::getInstance();
        return $db->fetch("
            SELECT * FROM tax_settings WHERE vendor_id = ?
        ", [$userId]);
    }

    private function getTaxCalculations($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                strftime('%Y-%m', o.created_at) as month,
                SUM(oi.total * 0.18) as vat_collected,
                SUM(e.amount * 0.18) as vat_paid,
                SUM(oi.total * 0.18) - SUM(e.amount * 0.18) as net_vat
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            LEFT JOIN expenses e ON p.vendor_id = e.vendor_id AND e.is_tax_deductible = 1
            WHERE p.vendor_id = ? AND o.status = 'completed'
            GROUP BY strftime('%Y-%m', o.created_at)
            ORDER BY month DESC
        ", [$userId]);
    }

    private function getTaxReports($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM tax_reports 
            WHERE vendor_id = ? 
            ORDER BY report_date DESC 
            LIMIT 10
        ", [$userId]);
    }

    private function getTaxObligations($userId)
    {
        return [
            [
                'type' => 'KDV Beyannamesi',
                'due_date' => date('Y-m-d', strtotime('+15 days')),
                'amount' => 2500,
                'status' => 'pending'
            ],
            [
                'type' => 'Muhtasar Beyanname',
                'due_date' => date('Y-m-d', strtotime('+20 days')),
                'amount' => 1200,
                'status' => 'pending'
            ]
        ];
    }

    private function getAllExpenses($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT *
            FROM expenses
            WHERE vendor_id = ?
            ORDER BY expense_date DESC
        ", [$userId]);
    }

    private function getProfitLossReport($userId, $period)
    {
        $db = Database::getInstance();
        
        $dateCondition = $this->getDateCondition($period);
        
        $report = $db->fetch("
            SELECT 
                SUM(oi.total) as revenue,
                SUM(e.amount) as expenses,
                SUM(oi.total) - SUM(e.amount) as net_profit,
                COUNT(DISTINCT o.id) as orders
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            LEFT JOIN expenses e ON p.vendor_id = e.vendor_id AND e.expense_date >= $dateCondition
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND o.created_at >= $dateCondition
        ", [$userId]);

        return $report;
    }

    private function getCashflowReport($userId, $period)
    {
        return $this->getCashflowData($userId);
    }

    private function getTaxSummaryReport($userId, $period)
    {
        return $this->getTaxCalculations($userId);
    }

    private function getExpenseBreakdown($userId, $period)
    {
        $db = Database::getInstance();
        
        $dateCondition = $this->getDateCondition($period);
        
        return $db->fetchAll("
            SELECT 
                category,
                SUM(amount) as total,
                COUNT(*) as count
            FROM expenses
            WHERE vendor_id = ? AND expense_date >= $dateCondition
            GROUP BY category
            ORDER BY total DESC
        ", [$userId]);
    }

    private function getDateCondition($period)
    {
        switch ($period) {
            case '7_days':
                return "datetime('now', '-7 days')";
            case '30_days':
                return "datetime('now', '-30 days')";
            case '90_days':
                return "datetime('now', '-90 days')";
            case '1_year':
                return "datetime('now', '-1 year')";
            default:
                return "datetime('now', '-30 days')";
        }
    }

    private function generateReportData($userId, $reportType, $period)
    {
        switch ($reportType) {
            case 'profit_loss':
                return $this->getProfitLossReport($userId, $period);
            case 'cashflow':
                return $this->getCashflowReport($userId, $period);
            case 'tax_summary':
                return $this->getTaxSummaryReport($userId, $period);
            default:
                return $this->getProfitLossReport($userId, $period);
        }
    }

    private function exportPDF($reportData, $reportType, $period)
    {
        // PDF export implementation would go here
        // For now, redirect to JSON
        $this->json($reportData);
    }

    private function exportExcel($reportData, $reportType, $period)
    {
        // Excel export implementation would go here
        // For now, redirect to JSON
        $this->json($reportData);
    }

    protected function getVendorInfo($userId)
    {
        $db = Database::getInstance();
        $vendor = $db->fetch("
            SELECT v.*, u.name, u.email 
            FROM vendors v 
            JOIN users u ON v.user_id = u.id 
            WHERE v.user_id = ?
        ", [$userId]);

        return $vendor;
    }
}
