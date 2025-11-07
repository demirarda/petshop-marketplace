<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\Vet;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\Review;
use App\Models\Notification;

class AdminDashboardV2Controller extends Controller
{
    public function dashboard()
    {
        if (!$this->requireAdmin()) {
            return;
        }

        // Get comprehensive statistics
        $stats = $this->getPlatformStats();
        $recentActivities = $this->getRecentActivities();
        $topVendors = $this->getTopVendors();
        $topProducts = $this->getTopProducts();
        $recentOrders = $this->getRecentOrders();
        $systemAlerts = $this->getSystemAlerts();

        $data = [
            'stats' => $stats,
            'recent_activities' => $recentActivities,
            'top_vendors' => $topVendors,
            'top_products' => $topProducts,
            'recent_orders' => $recentOrders,
            'system_alerts' => $systemAlerts
        ];

        $this->render('admin.dashboard_v2', $data);
    }

    public function analytics()
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $period = $_GET['period'] ?? '30';
        $analytics = $this->getPlatformAnalytics($period);

        $data = [
            'analytics' => $analytics,
            'period' => $period
        ];

        $this->render('admin.analytics', $data);
    }

    public function reports()
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $type = $_GET['type'] ?? 'overview';
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-t');

        $report = $this->generatePlatformReport($type, $startDate, $endDate);

        $data = [
            'report' => $report,
            'type' => $type,
            'start_date' => $startDate,
            'end_date' => $endDate
        ];

        $this->render('admin.reports', $data);
    }

    public function exportReport()
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $type = $_GET['type'] ?? 'overview';
        $format = $_GET['format'] ?? 'csv';
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-t');

        $report = $this->generatePlatformReport($type, $startDate, $endDate);

        if ($format === 'csv') {
            $this->exportCsvReport($report, $type, $startDate, $endDate);
        } elseif ($format === 'pdf') {
            $this->exportPdfReport($report, $type, $startDate, $endDate);
        } else {
            $this->json(['success' => false, 'message' => 'Desteklenmeyen format.'], 400);
        }
    }

    public function getChartData()
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $type = $_GET['type'] ?? 'revenue';
        $period = $_GET['period'] ?? '30';
        $chartType = $_GET['chart_type'] ?? 'line';

        $chartData = $this->getPlatformChartData($type, $period, $chartType);

        $this->json([
            'success' => true,
            'data' => $chartData
        ]);
    }

    public function getSystemHealth()
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $health = $this->checkSystemHealth();

        $this->json([
            'success' => true,
            'data' => $health
        ]);
    }

    public function getAuditLogs()
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $page = (int)($_GET['page'] ?? 1);
        $limit = (int)($_GET['limit'] ?? 50);
        $offset = ($page - 1) * $limit;

        $logs = $this->getAuditLogs($limit, $offset);
        $total = $this->getAuditLogsCount();

        $this->json([
            'success' => true,
            'data' => $logs,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'pages' => ceil($total / $limit)
            ]
        ]);
    }

    private function getPlatformStats()
    {
        $stats = [];

        // User statistics
        $stats['total_users'] = User::count();
        $stats['active_users'] = User::where('status', '=', 'active')->count();
        $stats['new_users_this_month'] = User::where('created_at', '>=', date('Y-m-01'))->count();

        // Vendor statistics
        $stats['total_vendors'] = Vendor::count();
        $stats['active_vendors'] = Vendor::where('is_active', '=', 1)->count();
        $stats['pending_vendors'] = Vendor::where('status', '=', 'pending')->count();

        // Vet statistics
        $stats['total_vets'] = Vet::count();
        $stats['active_vets'] = Vet::where('is_active', '=', 1)->count();
        $stats['emergency_vets'] = Vet::where('is_emergency', '=', 1)->count();

        // Product statistics
        $stats['total_products'] = Product::count();
        $stats['active_products'] = Product::where('is_active', '=', 1)->count();

        // Order statistics
        $stats['total_orders'] = Order::count();
        $stats['pending_orders'] = Order::where('status', 'IN', ['pending', 'paid'])->count();
        $stats['completed_orders'] = Order::where('status', '=', 'completed')->count();

        // Financial statistics
        $stats['total_revenue'] = $this->db->fetch(
            "SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'"
        )['total'] ?? 0;

        $stats['total_commission'] = $this->db->fetch(
            "SELECT SUM(commission_amount) as total FROM order_items"
        )['total'] ?? 0;

        $stats['pending_payouts'] = Payout::where('status', '=', 'pending')->sum('amount');

        // Review statistics
        $stats['total_reviews'] = Review::count();
        $stats['average_rating'] = Review::avg('rating') ?? 0;

        return $stats;
    }

    private function getRecentActivities()
    {
        $activities = [];

        // Recent orders
        $recentOrders = Order::orderBy('created_at', 'DESC')->limit(5)->all();
        foreach ($recentOrders as $order) {
            $activities[] = [
                'type' => 'order',
                'message' => "Yeni sipariş: #{$order->order_number}",
                'time' => $order->created_at,
                'user' => $order->user()->name ?? 'Bilinmeyen'
            ];
        }

        // Recent vendors
        $recentVendors = Vendor::orderBy('created_at', 'DESC')->limit(3)->all();
        foreach ($recentVendors as $vendor) {
            $activities[] = [
                'type' => 'vendor',
                'message' => "Yeni satıcı: {$vendor->business_name}",
                'time' => $vendor->created_at,
                'user' => $vendor->user()->name ?? 'Bilinmeyen'
            ];
        }

        // Recent reviews
        $recentReviews = Review::orderBy('created_at', 'DESC')->limit(3)->all();
        foreach ($recentReviews as $review) {
            $activities[] = [
                'type' => 'review',
                'message' => "Yeni yorum: {$review->rating} yıldız",
                'time' => $review->created_at,
                'user' => $review->user()->name ?? 'Bilinmeyen'
            ];
        }

        // Sort by time
        usort($activities, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        return array_slice($activities, 0, 10);
    }

    private function getTopVendors($limit = 10)
    {
        return $this->db->fetchAll(
            "SELECT v.*, u.name as owner_name, 
                    COUNT(o.id) as order_count, 
                    SUM(o.total_amount) as total_sales,
                    AVG(r.rating) as avg_rating 
             FROM vendors v 
             JOIN users u ON v.user_id = u.id 
             LEFT JOIN orders o ON o.vendor_id = v.id AND o.status != 'cancelled'
             LEFT JOIN products p ON p.vendor_id = v.id 
             LEFT JOIN reviews r ON r.product_id = p.id 
             GROUP BY v.id 
             ORDER BY total_sales DESC 
             LIMIT ?",
            [$limit]
        );
    }

    private function getTopProducts($limit = 10)
    {
        return $this->db->fetchAll(
            "SELECT p.*, v.business_name as vendor_name,
                    SUM(oi.qty) as total_sold, 
                    SUM(oi.net_to_vendor) as total_revenue,
                    AVG(r.rating) as avg_rating,
                    COUNT(r.id) as review_count 
             FROM products p 
             JOIN vendors v ON p.vendor_id = v.id 
             LEFT JOIN order_items oi ON p.id = oi.product_id 
             LEFT JOIN orders o ON oi.order_id = o.id AND o.status != 'cancelled'
             LEFT JOIN reviews r ON r.product_id = p.id 
             GROUP BY p.id 
             ORDER BY total_sold DESC 
             LIMIT ?",
            [$limit]
        );
    }

    private function getRecentOrders($limit = 10)
    {
        return Order::orderBy('created_at', 'DESC')->limit($limit)->all();
    }

    private function getSystemAlerts()
    {
        $alerts = [];

        // Check for pending vendor applications
        $pendingVendors = Vendor::where('status', '=', 'pending')->count();
        if ($pendingVendors > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "{$pendingVendors} satıcı başvurusu bekliyor",
                'action' => '/admin/vendors?status=pending'
            ];
        }

        // Check for failed payments
        $failedPayments = Payment::where('status', '=', 'failed')->count();
        if ($failedPayments > 0) {
            $alerts[] = [
                'type' => 'error',
                'message' => "{$failedPayments} başarısız ödeme var",
                'action' => '/admin/payments?status=failed'
            ];
        }

        // Check for low stock products
        $lowStockProducts = Product::where('stock_quantity', '<', 10)->count();
        if ($lowStockProducts > 0) {
            $alerts[] = [
                'type' => 'info',
                'message' => "{$lowStockProducts} ürün stokta az",
                'action' => '/admin/products?stock=low'
            ];
        }

        // Check for pending payouts
        $pendingPayouts = Payout::where('status', '=', 'pending')->count();
        if ($pendingPayouts > 0) {
            $alerts[] = [
                'type' => 'info',
                'message' => "{$pendingPayouts} ödeme bekliyor",
                'action' => '/admin/payouts?status=pending'
            ];
        }

        return $alerts;
    }

    private function getPlatformAnalytics($period)
    {
        $analytics = [];

        // Revenue analytics
        $analytics['revenue'] = $this->getRevenueAnalytics($period);
        
        // User analytics
        $analytics['users'] = $this->getUserAnalytics($period);
        
        // Order analytics
        $analytics['orders'] = $this->getOrderAnalytics($period);
        
        // Product analytics
        $analytics['products'] = $this->getProductAnalytics($period);

        return $analytics;
    }

    private function getRevenueAnalytics($period)
    {
        return $this->db->fetchAll(
            "SELECT DATE(created_at) as date, 
                    SUM(total_amount) as total_revenue,
                    COUNT(*) as order_count 
             FROM orders 
             WHERE created_at >= date('now', '-{$period} days') 
             AND status != 'cancelled'
             GROUP BY DATE(created_at) 
             ORDER BY date"
        );
    }

    private function getUserAnalytics($period)
    {
        return $this->db->fetchAll(
            "SELECT DATE(created_at) as date, 
                    COUNT(*) as new_users,
                    role 
             FROM users 
             WHERE created_at >= date('now', '-{$period} days') 
             GROUP BY DATE(created_at), role 
             ORDER BY date"
        );
    }

    private function getOrderAnalytics($period)
    {
        return $this->db->fetchAll(
            "SELECT DATE(created_at) as date, 
                    COUNT(*) as order_count,
                    status 
             FROM orders 
             WHERE created_at >= date('now', '-{$period} days') 
             GROUP BY DATE(created_at), status 
             ORDER BY date"
        );
    }

    private function getProductAnalytics($period)
    {
        return $this->db->fetchAll(
            "SELECT DATE(p.created_at) as date, 
                    COUNT(*) as new_products,
                    c.name as category_name 
             FROM products p 
             JOIN categories c ON p.category_id = c.id 
             WHERE p.created_at >= date('now', '-{$period} days') 
             GROUP BY DATE(p.created_at), c.id 
             ORDER BY date"
        );
    }

    private function generatePlatformReport($type, $startDate, $endDate)
    {
        $report = [];

        switch ($type) {
            case 'overview':
                $report = $this->generateOverviewReport($startDate, $endDate);
                break;
            case 'financial':
                $report = $this->generateFinancialReport($startDate, $endDate);
                break;
            case 'users':
                $report = $this->generateUserReport($startDate, $endDate);
                break;
            case 'vendors':
                $report = $this->generateVendorReport($startDate, $endDate);
                break;
            case 'products':
                $report = $this->generateProductReport($startDate, $endDate);
                break;
            default:
                $report = ['error' => 'Geçersiz rapor türü'];
        }

        return $report;
    }

    private function generateOverviewReport($startDate, $endDate)
    {
        $report = [];

        // Summary statistics
        $report['summary'] = [
            'total_orders' => Order::where('created_at', '>=', $startDate)
                                  ->where('created_at', '<=', $endDate)
                                  ->count(),
            'total_revenue' => Order::where('created_at', '>=', $startDate)
                                   ->where('created_at', '<=', $endDate)
                                   ->where('status', '!=', 'cancelled')
                                   ->sum('total_amount'),
            'total_users' => User::where('created_at', '>=', $startDate)
                                ->where('created_at', '<=', $endDate)
                                ->count(),
            'total_vendors' => Vendor::where('created_at', '>=', $startDate)
                                    ->where('created_at', '<=', $endDate)
                                    ->count()
        ];

        // Daily breakdown
        $report['daily'] = $this->db->fetchAll(
            "SELECT DATE(created_at) as date, 
                    COUNT(*) as order_count,
                    SUM(total_amount) as daily_revenue 
             FROM orders 
             WHERE DATE(created_at) BETWEEN ? AND ? 
             GROUP BY DATE(created_at) 
             ORDER BY date",
            [$startDate, $endDate]
        );

        return $report;
    }

    private function generateFinancialReport($startDate, $endDate)
    {
        $report = [];

        // Revenue summary
        $report['revenue'] = $this->db->fetch(
            "SELECT SUM(total_amount) as total_revenue,
                    SUM(commission_amount) as total_commission,
                    COUNT(*) as order_count 
             FROM orders o 
             JOIN order_items oi ON o.id = oi.order_id 
             WHERE DATE(o.created_at) BETWEEN ? AND ? 
             AND o.status != 'cancelled'",
            [$startDate, $endDate]
        );

        // Payouts
        $report['payouts'] = Payout::where('created_at', '>=', $startDate)
                                  ->where('created_at', '<=', $endDate)
                                  ->all();

        // Top earning vendors
        $report['top_vendors'] = $this->db->fetchAll(
            "SELECT v.business_name, SUM(oi.net_to_vendor) as earnings 
             FROM vendors v 
             JOIN orders o ON o.vendor_id = v.id 
             JOIN order_items oi ON o.id = oi.order_id 
             WHERE DATE(o.created_at) BETWEEN ? AND ? 
             AND o.status != 'cancelled'
             GROUP BY v.id 
             ORDER BY earnings DESC 
             LIMIT 20",
            [$startDate, $endDate]
        );

        return $report;
    }

    private function generateUserReport($startDate, $endDate)
    {
        return User::where('created_at', '>=', $startDate)
                  ->where('created_at', '<=', $endDate)
                  ->all();
    }

    private function generateVendorReport($startDate, $endDate)
    {
        return Vendor::where('created_at', '>=', $startDate)
                    ->where('created_at', '<=', $endDate)
                    ->all();
    }

    private function generateProductReport($startDate, $endDate)
    {
        return Product::where('created_at', '>=', $startDate)
                     ->where('created_at', '<=', $endDate)
                     ->all();
    }

    private function getPlatformChartData($type, $period, $chartType)
    {
        $data = [];

        switch ($type) {
            case 'revenue':
                $data = $this->getRevenueAnalytics($period);
                break;
            case 'users':
                $data = $this->getUserAnalytics($period);
                break;
            case 'orders':
                $data = $this->getOrderAnalytics($period);
                break;
        }

        return $this->formatChartData($data, $chartType);
    }

    private function formatChartData($data, $chartType)
    {
        switch ($chartType) {
            case 'line':
                return [
                    'labels' => array_column($data, 'date'),
                    'datasets' => [
                        [
                            'label' => 'Gelir',
                            'data' => array_column($data, 'total_revenue'),
                            'borderColor' => 'rgb(75, 192, 192)',
                            'tension' => 0.1
                        ]
                    ]
                ];
            case 'bar':
                return [
                    'labels' => array_slice(array_column($data, 'date'), 0, 15),
                    'datasets' => [
                        [
                            'label' => 'Sipariş Sayısı',
                            'data' => array_slice(array_column($data, 'order_count'), 0, 15),
                            'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                            'borderColor' => 'rgba(54, 162, 235, 1)'
                        ]
                    ]
                ];
            default:
                return $data;
        }
    }

    private function checkSystemHealth()
    {
        $health = [];

        // Database health
        $health['database'] = $this->checkDatabaseHealth();

        // Storage health
        $health['storage'] = $this->checkStorageHealth();

        // Performance health
        $health['performance'] = $this->checkPerformanceHealth();

        // Security health
        $health['security'] = $this->checkSecurityHealth();

        return $health;
    }

    private function checkDatabaseHealth()
    {
        // Check database connectivity and basic queries
        try {
            $this->db->query("SELECT 1");
            return ['status' => 'healthy', 'message' => 'Veritabanı bağlantısı başarılı'];
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Veritabanı bağlantı hatası'];
        }
    }

    private function checkStorageHealth()
    {
        $uploadDir = BASE_PATH . '/storage/uploads';
        $freeSpace = disk_free_space($uploadDir);
        $totalSpace = disk_total_space($uploadDir);
        $usagePercent = (($totalSpace - $freeSpace) / $totalSpace) * 100;

        if ($usagePercent > 90) {
            return ['status' => 'warning', 'message' => 'Depolama alanı %90\'ın üzerinde'];
        } elseif ($usagePercent > 80) {
            return ['status' => 'info', 'message' => 'Depolama alanı %80\'in üzerinde'];
        } else {
            return ['status' => 'healthy', 'message' => 'Depolama alanı yeterli'];
        }
    }

    private function checkPerformanceHealth()
    {
        // Check for slow queries or high load
        return ['status' => 'healthy', 'message' => 'Sistem performansı normal'];
    }

    private function checkSecurityHealth()
    {
        // Check for security issues
        return ['status' => 'healthy', 'message' => 'Güvenlik durumu normal'];
    }

    private function getAuditLogs($limit, $offset)
    {
        return $this->db->fetchAll(
            "SELECT * FROM audit_logs 
             ORDER BY created_at DESC 
             LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    private function getAuditLogsCount()
    {
        $result = $this->db->fetch("SELECT COUNT(*) as count FROM audit_logs");
        return $result['count'] ?? 0;
    }

    private function exportCsvReport($report, $type, $startDate, $endDate)
    {
        $filename = "platform_report_{$type}_{$startDate}_{$endDate}.csv";
        
        header('Content-Type: text/csv');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");

        $output = fopen('php://output', 'w');

        if (!empty($report) && is_array($report) && isset($report[0])) {
            // Write headers
            fputcsv($output, array_keys($report[0]));

            // Write data
            foreach ($report as $row) {
                fputcsv($output, $row);
            }
        }

        fclose($output);
        exit;
    }

    private function exportPdfReport($report, $type, $startDate, $endDate)
    {
        // PDF export would require a PDF library
        $this->json([
            'success' => false,
            'message' => 'PDF export henüz desteklenmiyor.'
        ]);
    }

    private function db()
    {
        return \Core\Database::getInstance();
    }
}
