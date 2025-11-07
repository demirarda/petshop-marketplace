<?php

namespace App\Controllers;

use Core\Database;

class AnalyticsController extends Controller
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

        // Get comprehensive analytics data
        $analytics = [
            'performance' => $this->getPerformanceMetrics($user->id),
            'sales' => $this->getSalesAnalytics($user->id),
            'customers' => $this->getCustomerAnalytics($user->id),
            'products' => $this->getProductAnalytics($user->id),
            'trends' => $this->getTrendAnalytics($user->id),
            'comparison' => $this->getComparisonData($user->id)
        ];

        $this->render('vendor/analytics', [
            'title' => 'Gelişmiş Analitik',
            'vendor' => $vendor,
            'analytics' => $analytics
        ]);
    }

    private function getPerformanceMetrics($userId)
    {
        $db = Database::getInstance();
        
        // Current period (last 30 days)
        $currentPeriod = $db->fetch("
            SELECT 
                COUNT(DISTINCT o.id) as orders,
                SUM(oi.total) as revenue,
                AVG(oi.total) as avg_order_value,
                COUNT(DISTINCT o.user_id) as unique_customers,
                SUM(oi.qty) as items_sold
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND o.created_at >= datetime('now', '-30 days')
        ", [$userId]);

        // Previous period (30-60 days ago)
        $previousPeriod = $db->fetch("
            SELECT 
                COUNT(DISTINCT o.id) as orders,
                SUM(oi.total) as revenue,
                AVG(oi.total) as avg_order_value,
                COUNT(DISTINCT o.user_id) as unique_customers,
                SUM(oi.qty) as items_sold
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND o.created_at >= datetime('now', '-60 days')
                AND o.created_at < datetime('now', '-30 days')
        ", [$userId]);

        // Calculate growth percentages
        $growth = [];
        foreach ($currentPeriod as $key => $value) {
            $previous = $previousPeriod[$key] ?? 0;
            if ($previous > 0) {
                $growth[$key . '_growth'] = round((($value - $previous) / $previous) * 100, 2);
            } else {
                $growth[$key . '_growth'] = $value > 0 ? 100 : 0;
            }
        }

        return array_merge($currentPeriod, $growth);
    }

    private function getSalesAnalytics($userId)
    {
        $db = Database::getInstance();
        
        // Daily sales for last 30 days
        $dailySales = $db->fetchAll("
            SELECT 
                DATE(o.created_at) as date,
                COUNT(DISTINCT o.id) as orders,
                SUM(oi.total) as revenue,
                SUM(oi.qty) as items
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND o.created_at >= datetime('now', '-30 days')
            GROUP BY DATE(o.created_at)
            ORDER BY date ASC
        ", [$userId]);

        // Hourly sales pattern
        $hourlyPattern = $db->fetchAll("
            SELECT 
                strftime('%H', o.created_at) as hour,
                COUNT(DISTINCT o.id) as orders,
                SUM(oi.total) as revenue
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND o.created_at >= datetime('now', '-30 days')
            GROUP BY strftime('%H', o.created_at)
            ORDER BY hour ASC
        ", [$userId]);

        // Sales by day of week
        $weeklyPattern = $db->fetchAll("
            SELECT 
                strftime('%w', o.created_at) as day_of_week,
                COUNT(DISTINCT o.id) as orders,
                SUM(oi.total) as revenue
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND o.created_at >= datetime('now', '-30 days')
            GROUP BY strftime('%w', o.created_at)
            ORDER BY day_of_week ASC
        ", [$userId]);

        return [
            'daily_sales' => $dailySales,
            'hourly_pattern' => $hourlyPattern,
            'weekly_pattern' => $weeklyPattern
        ];
    }

    private function getCustomerAnalytics($userId)
    {
        $db = Database::getInstance();
        
        // Customer segments
        $segments = $db->fetchAll("
            SELECT 
                CASE 
                    WHEN total_spent >= 1000 THEN 'VIP'
                    WHEN total_spent >= 500 THEN 'Premium'
                    WHEN total_spent >= 100 THEN 'Regular'
                    ELSE 'New'
                END as segment,
                COUNT(*) as count,
                AVG(total_spent) as avg_spent,
                SUM(total_spent) as total_revenue
            FROM (
                SELECT 
                    o.user_id,
                    SUM(oi.total) as total_spent,
                    COUNT(DISTINCT o.id) as order_count
                FROM orders o
                JOIN order_items oi ON o.id = oi.order_id
                JOIN products p ON oi.product_id = p.id
                WHERE p.vendor_id = ? 
                    AND o.status = 'completed'
                GROUP BY o.user_id
            ) customer_totals
            GROUP BY segment
            ORDER BY avg_spent DESC
        ", [$userId]);

        // Customer lifetime value
        $clv = $db->fetch("
            SELECT 
                AVG(total_spent) as avg_clv,
                AVG(order_count) as avg_orders,
                AVG(lifespan_days) as avg_lifespan_days
            FROM (
                SELECT 
                    o.user_id,
                    SUM(oi.total) as total_spent,
                    COUNT(DISTINCT o.id) as order_count,
                    (julianday(MAX(o.created_at)) - julianday(MIN(o.created_at))) as lifespan_days
                FROM orders o
                JOIN order_items oi ON o.id = oi.order_id
                JOIN products p ON oi.product_id = p.id
                WHERE p.vendor_id = ? 
                    AND o.status = 'completed'
                GROUP BY o.user_id
            ) customer_lifetime
        ", [$userId]);

        // Top customers
        $topCustomers = $db->fetchAll("
            SELECT 
                u.name,
                u.email,
                SUM(oi.total) as total_spent,
                COUNT(DISTINCT o.id) as order_count,
                MAX(o.created_at) as last_order
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            JOIN users u ON o.user_id = u.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
            GROUP BY o.user_id
            ORDER BY total_spent DESC
            LIMIT 10
        ", [$userId]);

        return [
            'segments' => $segments,
            'clv' => $clv,
            'top_customers' => $topCustomers
        ];
    }

    private function getProductAnalytics($userId)
    {
        $db = Database::getInstance();
        
        // Best selling products
        $bestSellers = $db->fetchAll("
            SELECT 
                p.id,
                p.title,
                p.price,
                SUM(oi.qty) as total_sold,
                SUM(oi.total) as total_revenue,
                COUNT(DISTINCT o.id) as order_count,
                AVG(oi.total) as avg_order_value
            FROM products p
            JOIN order_items oi ON p.id = oi.product_id
            JOIN orders o ON oi.order_id = o.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND o.created_at >= datetime('now', '-30 days')
            GROUP BY p.id
            ORDER BY total_sold DESC
            LIMIT 10
        ", [$userId]);

        // Product performance by category
        $categoryPerformance = $db->fetchAll("
            SELECT 
                c.name as category,
                COUNT(DISTINCT p.id) as product_count,
                SUM(oi.qty) as total_sold,
                SUM(oi.total) as total_revenue,
                AVG(oi.total) as avg_order_value
            FROM categories c
            JOIN products p ON c.id = p.category_id
            JOIN order_items oi ON p.id = oi.product_id
            JOIN orders o ON oi.order_id = o.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND o.created_at >= datetime('now', '-30 days')
            GROUP BY c.id
            ORDER BY total_revenue DESC
        ", [$userId]);

        // Inventory turnover
        $inventoryTurnover = $db->fetchAll("
            SELECT 
                p.id,
                p.title,
                p.stock as current_stock,
                SUM(oi.qty) as sold_last_30_days,
                CASE 
                    WHEN p.stock > 0 THEN (SUM(oi.qty) / p.stock) * 30
                    ELSE 0 
                END as turnover_rate
            FROM products p
            LEFT JOIN order_items oi ON p.id = oi.product_id
            LEFT JOIN orders o ON oi.order_id = o.id 
                AND o.status = 'completed'
                AND o.created_at >= datetime('now', '-30 days')
            WHERE p.vendor_id = ?
            GROUP BY p.id
            HAVING turnover_rate > 0 OR sold_last_30_days > 0
            ORDER BY turnover_rate DESC
            LIMIT 10
        ", [$userId]);

        return [
            'best_sellers' => $bestSellers,
            'category_performance' => $categoryPerformance,
            'inventory_turnover' => $inventoryTurnover
        ];
    }

    private function getTrendAnalytics($userId)
    {
        $db = Database::getInstance();
        
        // Monthly trends for last 12 months
        $monthlyTrends = $db->fetchAll("
            SELECT 
                strftime('%Y-%m', o.created_at) as month,
                COUNT(DISTINCT o.id) as orders,
                SUM(oi.total) as revenue,
                COUNT(DISTINCT o.user_id) as unique_customers,
                SUM(oi.qty) as items_sold
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND o.created_at >= datetime('now', '-12 months')
            GROUP BY strftime('%Y-%m', o.created_at)
            ORDER BY month ASC
        ", [$userId]);

        // Seasonal patterns
        $seasonalPatterns = $db->fetchAll("
            SELECT 
                CASE 
                    WHEN strftime('%m', o.created_at) IN ('12', '01', '02') THEN 'Kış'
                    WHEN strftime('%m', o.created_at) IN ('03', '04', '05') THEN 'İlkbahar'
                    WHEN strftime('%m', o.created_at) IN ('06', '07', '08') THEN 'Yaz'
                    ELSE 'Sonbahar'
                END as season,
                COUNT(DISTINCT o.id) as orders,
                SUM(oi.total) as revenue,
                AVG(oi.total) as avg_order_value
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
            GROUP BY season
            ORDER BY revenue DESC
        ", [$userId]);

        return [
            'monthly_trends' => $monthlyTrends,
            'seasonal_patterns' => $seasonalPatterns
        ];
    }

    private function getComparisonData($userId)
    {
        $db = Database::getInstance();
        
        // Compare with previous periods
        $periods = [
            'last_7_days' => "datetime('now', '-7 days')",
            'last_30_days' => "datetime('now', '-30 days')",
            'last_90_days' => "datetime('now', '-90 days')",
            'last_year' => "datetime('now', '-1 year')"
        ];

        $comparison = [];
        foreach ($periods as $period => $dateCondition) {
            $comparison[$period] = $db->fetch("
                SELECT 
                    COUNT(DISTINCT o.id) as orders,
                    SUM(oi.total) as revenue,
                    COUNT(DISTINCT o.user_id) as unique_customers,
                    SUM(oi.qty) as items_sold
                FROM orders o
                JOIN order_items oi ON o.id = oi.order_id
                JOIN products p ON oi.product_id = p.id
                WHERE p.vendor_id = ? 
                    AND o.status = 'completed'
                    AND o.created_at >= $dateCondition
            ", [$userId]);
        }

        return $comparison;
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

    public function exportAnalytics()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $format = $_GET['format'] ?? 'csv';
        $period = $_GET['period'] ?? '30_days';

        // Get analytics data
        $analytics = [
            'performance' => $this->getPerformanceMetrics($user->id),
            'sales' => $this->getSalesAnalytics($user->id),
            'customers' => $this->getCustomerAnalytics($user->id),
            'products' => $this->getProductAnalytics($user->id)
        ];

        if ($format === 'csv') {
            $this->exportCSV($analytics, $period);
        } elseif ($format === 'pdf') {
            $this->exportPDF($analytics, $period);
        } else {
            $this->json($analytics);
        }
    }

    private function exportCSV($analytics, $period)
    {
        $filename = 'analytics_' . $period . '_' . date('Y-m-d') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        
        // Performance metrics
        fputcsv($output, ['Metrik', 'Değer', 'Büyüme (%)']);
        foreach ($analytics['performance'] as $key => $value) {
            if (!str_contains($key, '_growth')) {
                $growthKey = $key . '_growth';
                $growth = $analytics['performance'][$growthKey] ?? 0;
                fputcsv($output, [$key, $value, $growth]);
            }
        }

        fclose($output);
        exit;
    }

    private function exportPDF($analytics, $period)
    {
        // PDF export implementation would go here
        // For now, redirect to CSV
        $this->redirect('/vendor/analytics/export?format=csv&period=' . $period);
    }
}