<?php

namespace App\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\Review;
use App\Models\Conversation;

class VendorDashboardV2Controller extends Controller
{
    public function dashboard()
    {
        if (!$this->requireVendor()) {
            return;
        }

        $vendor = $this->user->vendor();
        if (!$vendor) {
            $this->render('errors.404');
            return;
        }

        // Get statistics
        $stats = $this->getVendorStats($vendor->id);
        $recentOrders = $this->getRecentOrders($vendor->id);
        $topProducts = $this->getTopProducts($vendor->id);
        $recentReviews = $this->getRecentReviews($vendor->id);
        $messages = $this->getRecentMessages($vendor->id);

        $data = [
            'vendor' => $vendor,
            'stats' => $stats,
            'recent_orders' => $recentOrders,
            'top_products' => $topProducts,
            'recent_reviews' => $recentReviews,
            'messages' => $messages
        ];

        $this->render('vendor.dashboard_v2', $data);
    }

    public function analytics()
    {
        if (!$this->requireVendor()) {
            return;
        }

        $vendor = $this->user->vendor();
        if (!$vendor) {
            $this->render('errors.404');
            return;
        }

        $period = $_GET['period'] ?? '30'; // days
        $analytics = $this->getVendorAnalytics($vendor->id, $period);

        $data = [
            'vendor' => $vendor,
            'analytics' => $analytics,
            'period' => $period
        ];

        $this->render('vendor.analytics', $data);
    }

    public function reports()
    {
        if (!$this->requireVendor()) {
            return;
        }

        $vendor = $this->user->vendor();
        if (!$vendor) {
            $this->render('errors.404');
            return;
        }

        $type = $_GET['type'] ?? 'sales';
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-t');

        $report = $this->generateVendorReport($vendor->id, $type, $startDate, $endDate);

        $data = [
            'vendor' => $vendor,
            'report' => $report,
            'type' => $type,
            'start_date' => $startDate,
            'end_date' => $endDate
        ];

        $this->render('vendor.reports', $data);
    }

    public function exportReport()
    {
        if (!$this->requireVendor()) {
            return;
        }

        $vendor = $this->user->vendor();
        if (!$vendor) {
            $this->render('errors.404');
            return;
        }

        $type = $_GET['type'] ?? 'sales';
        $format = $_GET['format'] ?? 'csv';
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-t');

        $report = $this->generateVendorReport($vendor->id, $type, $startDate, $endDate);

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
        if (!$this->requireVendor()) {
            return;
        }

        $vendor = $this->user->vendor();
        if (!$vendor) {
            $this->json(['success' => false, 'message' => 'Satıcı bulunamadı.'], 404);
            return;
        }

        $type = $_GET['type'] ?? 'sales';
        $period = $_GET['period'] ?? '30';
        $chartType = $_GET['chart_type'] ?? 'line';

        $chartData = $this->getVendorChartData($vendor->id, $type, $period, $chartType);

        $this->json([
            'success' => true,
            'data' => $chartData
        ]);
    }

    public function getTopCustomers()
    {
        if (!$this->requireVendor()) {
            return;
        }

        $vendor = $this->user->vendor();
        if (!$vendor) {
            $this->json(['success' => false, 'message' => 'Satıcı bulunamadı.'], 404);
            return;
        }

        $limit = (int)($_GET['limit'] ?? 10);
        $period = $_GET['period'] ?? '30';

        $customers = $this->getVendorTopCustomers($vendor->id, $limit, $period);

        $this->json([
            'success' => true,
            'data' => $customers
        ]);
    }

    public function getProductPerformance()
    {
        if (!$this->requireVendor()) {
            return;
        }

        $vendor = $this->user->vendor();
        if (!$vendor) {
            $this->json(['success' => false, 'message' => 'Satıcı bulunamadı.'], 404);
            return;
        }

        $period = $_GET['period'] ?? '30';
        $sortBy = $_GET['sort_by'] ?? 'revenue';

        $products = $this->getVendorProductPerformance($vendor->id, $period, $sortBy);

        $this->json([
            'success' => true,
            'data' => $products
        ]);
    }

    private function getVendorStats($vendorId)
    {
        $stats = [];

        // Total orders
        $stats['total_orders'] = Order::where('vendor_id', '=', $vendorId)->count();

        // Total revenue
        $stats['total_revenue'] = $this->db->fetch(
            "SELECT SUM(net_to_vendor) as total FROM order_items oi 
             JOIN orders o ON oi.order_id = o.id 
             WHERE o.vendor_id = ? AND o.status != 'cancelled'",
            [$vendorId]
        )['total'] ?? 0;

        // This month's revenue
        $stats['monthly_revenue'] = $this->db->fetch(
            "SELECT SUM(net_to_vendor) as total FROM order_items oi 
             JOIN orders o ON oi.order_id = o.id 
             WHERE o.vendor_id = ? AND o.status != 'cancelled' 
             AND strftime('%Y-%m', o.created_at) = strftime('%Y-%m', 'now')",
            [$vendorId]
        )['total'] ?? 0;

        // Active products
        $stats['active_products'] = Product::where('vendor_id', '=', $vendorId)
                                          ->where('is_active', '=', 1)
                                          ->count();

        // Pending orders
        $stats['pending_orders'] = Order::where('vendor_id', '=', $vendorId)
                                       ->where('status', 'IN', ['pending', 'paid', 'processing'])
                                       ->count();

        // Average rating
        $stats['average_rating'] = $this->db->fetch(
            "SELECT AVG(rating) as avg_rating FROM reviews r 
             JOIN products p ON r.product_id = p.id 
             WHERE p.vendor_id = ?",
            [$vendorId]
        )['avg_rating'] ?? 0;

        // Total reviews
        $stats['total_reviews'] = $this->db->fetch(
            "SELECT COUNT(*) as count FROM reviews r 
             JOIN products p ON r.product_id = p.id 
             WHERE p.vendor_id = ?",
            [$vendorId]
        )['count'] ?? 0;

        // Unread messages
        $stats['unread_messages'] = $this->db->fetch(
            "SELECT COUNT(*) as count FROM messages m 
             JOIN conversations c ON m.conversation_id = c.id 
             JOIN conversation_participants cp ON c.id = cp.conversation_id 
             WHERE cp.user_id = ? AND m.sender_id != ? AND m.is_read = 0",
            [$this->user->id, $this->user->id]
        )['count'] ?? 0;

        // Pending payouts
        $stats['pending_payouts'] = Payout::where('vendor_id', '=', $vendorId)
                                         ->where('status', '=', 'pending')
                                         ->sum('amount');

        return $stats;
    }

    private function getRecentOrders($vendorId, $limit = 10)
    {
        return Order::where('vendor_id', '=', $vendorId)
                   ->orderBy('created_at', 'DESC')
                   ->limit($limit)
                   ->all();
    }

    private function getTopProducts($vendorId, $limit = 5)
    {
        $results = $this->db->fetchAll(
            "SELECT p.*, SUM(oi.qty) as total_sold, SUM(oi.net_to_vendor) as total_revenue 
             FROM products p 
             JOIN order_items oi ON p.id = oi.product_id 
             JOIN orders o ON oi.order_id = o.id 
             WHERE p.vendor_id = ? AND o.status != 'cancelled' 
             GROUP BY p.id 
             ORDER BY total_sold DESC 
             LIMIT ?",
            [$vendorId, $limit]
        );

        return array_map(function($row) {
            return new Product($row);
        }, $results);
    }

    private function getRecentReviews($vendorId, $limit = 5)
    {
        return Review::join('products', 'reviews.product_id', '=', 'products.id')
                    ->where('products.vendor_id', '=', $vendorId)
                    ->orderBy('reviews.created_at', 'DESC')
                    ->limit($limit)
                    ->all();
    }

    private function getRecentMessages($vendorId, $limit = 5)
    {
        return Conversation::join('conversation_participants', 'conversations.id', '=', 'conversation_participants.conversation_id')
                          ->where('conversation_participants.user_id', '=', $this->user->id)
                          ->where('conversations.type', '=', 'product_inquiry')
                          ->orderBy('conversations.last_message_at', 'DESC')
                          ->limit($limit)
                          ->all();
    }

    private function getVendorAnalytics($vendorId, $period)
    {
        $analytics = [];

        // Sales analytics
        $analytics['sales'] = $this->getSalesAnalytics($vendorId, $period);
        
        // Product analytics
        $analytics['products'] = $this->getProductAnalytics($vendorId, $period);
        
        // Customer analytics
        $analytics['customers'] = $this->getCustomerAnalytics($vendorId, $period);
        
        // Revenue analytics
        $analytics['revenue'] = $this->getRevenueAnalytics($vendorId, $period);

        return $analytics;
    }

    private function getSalesAnalytics($vendorId, $period)
    {
        $results = $this->db->fetchAll(
            "SELECT DATE(o.created_at) as date, COUNT(*) as order_count, SUM(o.total_amount) as total_sales 
             FROM orders o 
             WHERE o.vendor_id = ? AND o.created_at >= date('now', '-{$period} days') 
             GROUP BY DATE(o.created_at) 
             ORDER BY date",
            [$vendorId]
        );

        return $results;
    }

    private function getProductAnalytics($vendorId, $period)
    {
        $results = $this->db->fetchAll(
            "SELECT p.title, SUM(oi.qty) as units_sold, SUM(oi.net_to_vendor) as revenue 
             FROM products p 
             JOIN order_items oi ON p.id = oi.product_id 
             JOIN orders o ON oi.order_id = o.id 
             WHERE p.vendor_id = ? AND o.created_at >= date('now', '-{$period} days') 
             GROUP BY p.id 
             ORDER BY units_sold DESC",
            [$vendorId]
        );

        return $results;
    }

    private function getCustomerAnalytics($vendorId, $period)
    {
        $results = $this->db->fetchAll(
            "SELECT u.name, COUNT(o.id) as order_count, SUM(o.total_amount) as total_spent 
             FROM users u 
             JOIN orders o ON u.id = o.user_id 
             WHERE o.vendor_id = ? AND o.created_at >= date('now', '-{$period} days') 
             GROUP BY u.id 
             ORDER BY total_spent DESC 
             LIMIT 20",
            [$vendorId]
        );

        return $results;
    }

    private function getRevenueAnalytics($vendorId, $period)
    {
        $results = $this->db->fetchAll(
            "SELECT DATE(o.created_at) as date, SUM(oi.net_to_vendor) as net_revenue, 
                    SUM(oi.commission_amount) as commission_paid 
             FROM orders o 
             JOIN order_items oi ON o.id = oi.order_id 
             WHERE o.vendor_id = ? AND o.created_at >= date('now', '-{$period} days') 
             GROUP BY DATE(o.created_at) 
             ORDER BY date",
            [$vendorId]
        );

        return $results;
    }

    private function generateVendorReport($vendorId, $type, $startDate, $endDate)
    {
        $report = [];

        switch ($type) {
            case 'sales':
                $report = $this->generateSalesReport($vendorId, $startDate, $endDate);
                break;
            case 'products':
                $report = $this->generateProductReport($vendorId, $startDate, $endDate);
                break;
            case 'customers':
                $report = $this->generateCustomerReport($vendorId, $startDate, $endDate);
                break;
            case 'financial':
                $report = $this->generateFinancialReport($vendorId, $startDate, $endDate);
                break;
            default:
                $report = ['error' => 'Geçersiz rapor türü'];
        }

        return $report;
    }

    private function generateSalesReport($vendorId, $startDate, $endDate)
    {
        return $this->db->fetchAll(
            "SELECT o.*, u.name as customer_name, SUM(oi.net_to_vendor) as vendor_earnings 
             FROM orders o 
             JOIN users u ON o.user_id = u.id 
             JOIN order_items oi ON o.id = oi.order_id 
             WHERE o.vendor_id = ? AND DATE(o.created_at) BETWEEN ? AND ? 
             GROUP BY o.id 
             ORDER BY o.created_at DESC",
            [$vendorId, $startDate, $endDate]
        );
    }

    private function generateProductReport($vendorId, $startDate, $endDate)
    {
        return $this->db->fetchAll(
            "SELECT p.*, SUM(oi.qty) as total_sold, SUM(oi.net_to_vendor) as total_revenue 
             FROM products p 
             JOIN order_items oi ON p.id = oi.product_id 
             JOIN orders o ON oi.order_id = o.id 
             WHERE p.vendor_id = ? AND DATE(o.created_at) BETWEEN ? AND ? 
             GROUP BY p.id 
             ORDER BY total_sold DESC",
            [$vendorId, $startDate, $endDate]
        );
    }

    private function generateCustomerReport($vendorId, $startDate, $endDate)
    {
        return $this->db->fetchAll(
            "SELECT u.*, COUNT(o.id) as order_count, SUM(o.total_amount) as total_spent,
                    AVG(o.total_amount) as avg_order_value 
             FROM users u 
             JOIN orders o ON u.id = o.user_id 
             WHERE o.vendor_id = ? AND DATE(o.created_at) BETWEEN ? AND ? 
             GROUP BY u.id 
             ORDER BY total_spent DESC",
            [$vendorId, $startDate, $endDate]
        );
    }

    private function generateFinancialReport($vendorId, $startDate, $endDate)
    {
        $report = [];

        // Revenue summary
        $report['revenue'] = $this->db->fetch(
            "SELECT SUM(oi.net_to_vendor) as total_revenue, 
                    SUM(oi.commission_amount) as total_commission 
             FROM order_items oi 
             JOIN orders o ON oi.order_id = o.id 
             WHERE o.vendor_id = ? AND DATE(o.created_at) BETWEEN ? AND ?",
            [$vendorId, $startDate, $endDate]
        );

        // Payouts
        $report['payouts'] = Payout::where('vendor_id', '=', $vendorId)
                                  ->where('created_at', '>=', $startDate)
                                  ->where('created_at', '<=', $endDate)
                                  ->all();

        // Daily breakdown
        $report['daily'] = $this->db->fetchAll(
            "SELECT DATE(o.created_at) as date, 
                    SUM(oi.net_to_vendor) as daily_revenue,
                    COUNT(o.id) as order_count 
             FROM orders o 
             JOIN order_items oi ON o.id = oi.order_id 
             WHERE o.vendor_id = ? AND DATE(o.created_at) BETWEEN ? AND ? 
             GROUP BY DATE(o.created_at) 
             ORDER BY date",
            [$vendorId, $startDate, $endDate]
        );

        return $report;
    }

    private function getVendorChartData($vendorId, $type, $period, $chartType)
    {
        $data = [];

        switch ($type) {
            case 'sales':
                $data = $this->getSalesAnalytics($vendorId, $period);
                break;
            case 'revenue':
                $data = $this->getRevenueAnalytics($vendorId, $period);
                break;
            case 'products':
                $data = $this->getProductAnalytics($vendorId, $period);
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
                            'label' => 'Satışlar',
                            'data' => array_column($data, 'order_count'),
                            'borderColor' => 'rgb(75, 192, 192)',
                            'tension' => 0.1
                        ]
                    ]
                ];
            case 'bar':
                return [
                    'labels' => array_slice(array_column($data, 'title'), 0, 10),
                    'datasets' => [
                        [
                            'label' => 'Satılan Adet',
                            'data' => array_slice(array_column($data, 'units_sold'), 0, 10),
                            'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                            'borderColor' => 'rgba(54, 162, 235, 1)'
                        ]
                    ]
                ];
            default:
                return $data;
        }
    }

    private function getVendorTopCustomers($vendorId, $limit, $period)
    {
        return $this->db->fetchAll(
            "SELECT u.name, u.email, COUNT(o.id) as order_count, SUM(o.total_amount) as total_spent 
             FROM users u 
             JOIN orders o ON u.id = o.user_id 
             WHERE o.vendor_id = ? AND o.created_at >= date('now', '-{$period} days') 
             GROUP BY u.id 
             ORDER BY total_spent DESC 
             LIMIT ?",
            [$vendorId, $limit]
        );
    }

    private function getVendorProductPerformance($vendorId, $period, $sortBy)
    {
        $orderBy = $sortBy === 'revenue' ? 'total_revenue DESC' : 'total_sold DESC';

        return $this->db->fetchAll(
            "SELECT p.*, SUM(oi.qty) as total_sold, SUM(oi.net_to_vendor) as total_revenue,
                    AVG(r.rating) as avg_rating, COUNT(r.id) as review_count 
             FROM products p 
             LEFT JOIN order_items oi ON p.id = oi.product_id 
             LEFT JOIN orders o ON oi.order_id = o.id AND o.created_at >= date('now', '-{$period} days')
             LEFT JOIN reviews r ON p.id = r.product_id 
             WHERE p.vendor_id = ? 
             GROUP BY p.id 
             ORDER BY {$orderBy}",
            [$vendorId]
        );
    }

    private function exportCsvReport($report, $type, $startDate, $endDate)
    {
        $filename = "vendor_report_{$type}_{$startDate}_{$endDate}.csv";
        
        header('Content-Type: text/csv');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");

        $output = fopen('php://output', 'w');

        if (!empty($report)) {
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
        // PDF export would require a PDF library like TCPDF or FPDF
        // For now, return JSON response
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
