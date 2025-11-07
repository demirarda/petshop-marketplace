<?php

namespace Core;

/**
 * Analytics System for V3 Features
 * Tracks user behavior, business metrics, and generates reports
 */
class Analytics
{
    private static $instance = null;
    private $db;
    private $cache;
    private $config;
    
    private function __construct()
    {
        $this->db = Database::getInstance();
        $this->cache = Cache::getInstance();
        $this->config = require __DIR__ . '/../config/app.php';
    }
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Track page view
     */
    public function trackPageView($page, $userId = null, $metadata = [])
    {
        $data = [
            'page' => $page,
            'user_id' => $userId,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'referrer' => $_SERVER['HTTP_REFERER'] ?? '',
            'metadata' => json_encode($metadata),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $this->db->insert('analytics_page_views', $data);
        } catch (\Exception $e) {
            // Log error but don't break the application
            error_log("Analytics tracking error: " . $e->getMessage());
        }
    }
    
    /**
     * Track user action
     */
    public function trackAction($action, $userId = null, $metadata = [])
    {
        $data = [
            'action' => $action,
            'user_id' => $userId,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'metadata' => json_encode($metadata),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $this->db->insert('analytics_actions', $data);
        } catch (\Exception $e) {
            error_log("Analytics tracking error: " . $e->getMessage());
        }
    }
    
    /**
     * Track e-commerce event
     */
    public function trackEcommerce($event, $userId = null, $orderData = [])
    {
        $data = [
            'event' => $event, // purchase, add_to_cart, remove_from_cart, etc.
            'user_id' => $userId,
            'order_id' => $orderData['order_id'] ?? null,
            'product_id' => $orderData['product_id'] ?? null,
            'value' => $orderData['value'] ?? 0,
            'currency' => $orderData['currency'] ?? 'TRY',
            'metadata' => json_encode($orderData),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $this->db->insert('analytics_ecommerce', $data);
        } catch (\Exception $e) {
            error_log("Analytics tracking error: " . $e->getMessage());
        }
    }
    
    /**
     * Get dashboard metrics
     */
    public function getDashboardMetrics($period = '30d')
    {
        $cacheKey = "dashboard_metrics_{$period}";
        
        return $this->cache->remember($cacheKey, function() use ($period) {
            $dateFilter = $this->getDateFilter($period);
            
            return [
                'users' => $this->getUserMetrics($dateFilter),
                'revenue' => $this->getRevenueMetrics($dateFilter),
                'products' => $this->getProductMetrics($dateFilter),
                'traffic' => $this->getTrafficMetrics($dateFilter),
                'conversion' => $this->getConversionMetrics($dateFilter)
            ];
        }, 300); // 5 minutes cache
    }
    
    /**
     * Get user metrics
     */
    private function getUserMetrics($dateFilter)
    {
        $totalUsers = $this->db->fetch(
            "SELECT COUNT(*) as count FROM users WHERE created_at >= ?",
            [$dateFilter['start']]
        )['count'];
        
        $newUsers = $this->db->fetch(
            "SELECT COUNT(*) as count FROM users WHERE created_at >= ? AND created_at <= ?",
            [$dateFilter['start'], $dateFilter['end']]
        )['count'];
        
        $activeUsers = $this->db->fetch(
            "SELECT COUNT(DISTINCT user_id) as count FROM analytics_page_views WHERE created_at >= ?",
            [$dateFilter['start']]
        )['count'];
        
        return [
            'total' => $totalUsers,
            'new' => $newUsers,
            'active' => $activeUsers,
            'growth_rate' => $this->calculateGrowthRate('users', $dateFilter)
        ];
    }
    
    /**
     * Get revenue metrics
     */
    private function getRevenueMetrics($dateFilter)
    {
        $totalRevenue = $this->db->fetch(
            "SELECT SUM(total_amount) as total FROM orders WHERE status = 'completed' AND created_at >= ?",
            [$dateFilter['start']]
        )['total'] ?? 0;
        
        $periodRevenue = $this->db->fetch(
            "SELECT SUM(total_amount) as total FROM orders WHERE status = 'completed' AND created_at >= ? AND created_at <= ?",
            [$dateFilter['start'], $dateFilter['end']]
        )['total'] ?? 0;
        
        $orders = $this->db->fetch(
            "SELECT COUNT(*) as count FROM orders WHERE created_at >= ? AND created_at <= ?",
            [$dateFilter['start'], $dateFilter['end']]
        )['count'];
        
        $avgOrderValue = $orders > 0 ? $periodRevenue / $orders : 0;
        
        return [
            'total' => $totalRevenue,
            'period' => $periodRevenue,
            'orders' => $orders,
            'avg_order_value' => $avgOrderValue,
            'growth_rate' => $this->calculateGrowthRate('revenue', $dateFilter)
        ];
    }
    
    /**
     * Get product metrics
     */
    private function getProductMetrics($dateFilter)
    {
        $totalProducts = $this->db->fetch(
            "SELECT COUNT(*) as count FROM products WHERE is_active = 1"
        )['count'];
        
        $soldProducts = $this->db->fetch(
            "SELECT SUM(qty) as total FROM order_items oi 
             JOIN orders o ON oi.order_id = o.id 
             WHERE o.status = 'completed' AND o.created_at >= ?",
            [$dateFilter['start']]
        )['total'] ?? 0;
        
        $topProducts = $this->db->fetchAll(
            "SELECT p.id, p.title, SUM(oi.qty) as sold 
             FROM order_items oi 
             JOIN orders o ON oi.order_id = o.id 
             JOIN products p ON oi.product_id = p.id 
             WHERE o.status = 'completed' AND o.created_at >= ? 
             GROUP BY p.id, p.title 
             ORDER BY sold DESC 
             LIMIT 5",
            [$dateFilter['start']]
        );
        
        return [
            'total' => $totalProducts,
            'sold' => $soldProducts,
            'top_products' => $topProducts
        ];
    }
    
    /**
     * Get traffic metrics
     */
    private function getTrafficMetrics($dateFilter)
    {
        $pageViews = $this->db->fetch(
            "SELECT COUNT(*) as count FROM analytics_page_views WHERE created_at >= ? AND created_at <= ?",
            [$dateFilter['start'], $dateFilter['end']]
        )['count'];
        
        $uniqueVisitors = $this->db->fetch(
            "SELECT COUNT(DISTINCT ip_address) as count FROM analytics_page_views WHERE created_at >= ? AND created_at <= ?",
            [$dateFilter['start'], $dateFilter['end']]
        )['count'];
        
        $topPages = $this->db->fetchAll(
            "SELECT page, COUNT(*) as views 
             FROM analytics_page_views 
             WHERE created_at >= ? AND created_at <= ? 
             GROUP BY page 
             ORDER BY views DESC 
             LIMIT 10",
            [$dateFilter['start'], $dateFilter['end']]
        );
        
        return [
            'page_views' => $pageViews,
            'unique_visitors' => $uniqueVisitors,
            'pages_per_visit' => $uniqueVisitors > 0 ? round($pageViews / $uniqueVisitors, 2) : 0,
            'top_pages' => $topPages
        ];
    }
    
    /**
     * Get conversion metrics
     */
    private function getConversionMetrics($dateFilter)
    {
        $visitors = $this->getTrafficMetrics($dateFilter)['unique_visitors'];
        $orders = $this->getRevenueMetrics($dateFilter)['orders'];
        
        $conversionRate = $visitors > 0 ? round(($orders / $visitors) * 100, 2) : 0;
        
        $cartAbandonment = $this->db->fetch(
            "SELECT COUNT(*) as count FROM analytics_actions WHERE action = 'add_to_cart' AND created_at >= ?",
            [$dateFilter['start']]
        )['count'];
        
        $completedPurchases = $this->db->fetch(
            "SELECT COUNT(*) as count FROM analytics_ecommerce WHERE event = 'purchase' AND created_at >= ?",
            [$dateFilter['start']]
        )['count'];
        
        $abandonmentRate = $cartAbandonment > 0 ? round((($cartAbandonment - $completedPurchases) / $cartAbandonment) * 100, 2) : 0;
        
        return [
            'conversion_rate' => $conversionRate,
            'cart_abandonment_rate' => $abandonmentRate,
            'cart_adds' => $cartAbandonment,
            'completed_purchases' => $completedPurchases
        ];
    }
    
    /**
     * Get date filter for period
     */
    private function getDateFilter($period)
    {
        $end = date('Y-m-d H:i:s');
        
        switch ($period) {
            case '7d':
                $start = date('Y-m-d H:i:s', strtotime('-7 days'));
                break;
            case '30d':
                $start = date('Y-m-d H:i:s', strtotime('-30 days'));
                break;
            case '90d':
                $start = date('Y-m-d H:i:s', strtotime('-90 days'));
                break;
            case '1y':
                $start = date('Y-m-d H:i:s', strtotime('-1 year'));
                break;
            default:
                $start = date('Y-m-d H:i:s', strtotime('-30 days'));
        }
        
        return ['start' => $start, 'end' => $end];
    }
    
    /**
     * Calculate growth rate
     */
    private function calculateGrowthRate($metric, $dateFilter)
    {
        $currentPeriod = $this->getMetricValue($metric, $dateFilter);
        
        $previousPeriodStart = date('Y-m-d H:i:s', strtotime($dateFilter['start'] . ' -' . $this->getPeriodDays($dateFilter) . ' days'));
        $previousPeriodEnd = $dateFilter['start'];
        
        $previousPeriod = $this->getMetricValue($metric, ['start' => $previousPeriodStart, 'end' => $previousPeriodEnd]);
        
        if ($previousPeriod == 0) {
            return $currentPeriod > 0 ? 100 : 0;
        }
        
        return round((($currentPeriod - $previousPeriod) / $previousPeriod) * 100, 2);
    }
    
    /**
     * Get metric value for period
     */
    private function getMetricValue($metric, $dateFilter)
    {
        switch ($metric) {
            case 'users':
                return $this->db->fetch(
                    "SELECT COUNT(*) as count FROM users WHERE created_at >= ? AND created_at <= ?",
                    [$dateFilter['start'], $dateFilter['end']]
                )['count'];
            case 'revenue':
                return $this->db->fetch(
                    "SELECT SUM(total_amount) as total FROM orders WHERE status = 'completed' AND created_at >= ? AND created_at <= ?",
                    [$dateFilter['start'], $dateFilter['end']]
                )['total'] ?? 0;
            default:
                return 0;
        }
    }
    
    /**
     * Get period days
     */
    private function getPeriodDays($dateFilter)
    {
        $start = new \DateTime($dateFilter['start']);
        $end = new \DateTime($dateFilter['end']);
        return $start->diff($end)->days;
    }
    
    /**
     * Generate analytics report
     */
    public function generateReport($type = 'comprehensive', $period = '30d')
    {
        $report = [
            'type' => $type,
            'period' => $period,
            'generated_at' => date('Y-m-d H:i:s'),
            'data' => []
        ];
        
        switch ($type) {
            case 'dashboard':
                $report['data'] = $this->getDashboardMetrics($period);
                break;
            case 'user_behavior':
                $report['data'] = $this->getUserBehaviorReport($period);
                break;
            case 'ecommerce':
                $report['data'] = $this->getEcommerceReport($period);
                break;
            case 'comprehensive':
            default:
                $report['data'] = [
                    'dashboard' => $this->getDashboardMetrics($period),
                    'user_behavior' => $this->getUserBehaviorReport($period),
                    'ecommerce' => $this->getEcommerceReport($period)
                ];
                break;
        }
        
        return $report;
    }
    
    /**
     * Get user behavior report
     */
    private function getUserBehaviorReport($period)
    {
        $dateFilter = $this->getDateFilter($period);
        
        return [
            'top_actions' => $this->db->fetchAll(
                "SELECT action, COUNT(*) as count 
                 FROM analytics_actions 
                 WHERE created_at >= ? AND created_at <= ? 
                 GROUP BY action 
                 ORDER BY count DESC 
                 LIMIT 10",
                [$dateFilter['start'], $dateFilter['end']]
            ),
            'user_engagement' => $this->getUserEngagementMetrics($dateFilter),
            'session_data' => $this->getSessionMetrics($dateFilter)
        ];
    }
    
    /**
     * Get e-commerce report
     */
    private function getEcommerceReport($period)
    {
        $dateFilter = $this->getDateFilter($period);
        
        return [
            'revenue_by_day' => $this->db->fetchAll(
                "SELECT DATE(created_at) as date, SUM(total_amount) as revenue 
                 FROM orders 
                 WHERE status = 'completed' AND created_at >= ? AND created_at <= ? 
                 GROUP BY DATE(created_at) 
                 ORDER BY date",
                [$dateFilter['start'], $dateFilter['end']]
            ),
            'top_categories' => $this->db->fetchAll(
                "SELECT c.name, SUM(oi.qty * oi.unit_price) as revenue 
                 FROM order_items oi 
                 JOIN orders o ON oi.order_id = o.id 
                 JOIN products p ON oi.product_id = p.id 
                 JOIN categories c ON p.category_id = c.id 
                 WHERE o.status = 'completed' AND o.created_at >= ? AND o.created_at <= ? 
                 GROUP BY c.id, c.name 
                 ORDER BY revenue DESC 
                 LIMIT 10",
                [$dateFilter['start'], $dateFilter['end']]
            ),
            'conversion_funnel' => $this->getConversionFunnel($dateFilter)
        ];
    }
    
    /**
     * Get user engagement metrics
     */
    private function getUserEngagementMetrics($dateFilter)
    {
        return [
            'avg_session_duration' => $this->calculateAvgSessionDuration($dateFilter),
            'bounce_rate' => $this->calculateBounceRate($dateFilter),
            'return_visitors' => $this->getReturnVisitors($dateFilter)
        ];
    }
    
    /**
     * Get session metrics
     */
    private function getSessionMetrics($dateFilter)
    {
        return [
            'total_sessions' => $this->db->fetch(
                "SELECT COUNT(DISTINCT ip_address, DATE(created_at)) as count 
                 FROM analytics_page_views 
                 WHERE created_at >= ? AND created_at <= ?",
                [$dateFilter['start'], $dateFilter['end']]
            )['count'],
            'new_sessions' => $this->db->fetch(
                "SELECT COUNT(*) as count 
                 FROM analytics_page_views 
                 WHERE user_id IS NULL AND created_at >= ? AND created_at <= ?",
                [$dateFilter['start'], $dateFilter['end']]
            )['count']
        ];
    }
    
    /**
     * Calculate average session duration
     */
    private function calculateAvgSessionDuration($dateFilter)
    {
        // Simplified calculation - in real implementation, you'd track session start/end
        return 180; // 3 minutes placeholder
    }
    
    /**
     * Calculate bounce rate
     */
    private function calculateBounceRate($dateFilter)
    {
        $singlePageVisits = $this->db->fetch(
            "SELECT COUNT(*) as count 
             FROM (
                 SELECT ip_address, DATE(created_at) as date, COUNT(*) as pages 
                 FROM analytics_page_views 
                 WHERE created_at >= ? AND created_at <= ? 
                 GROUP BY ip_address, DATE(created_at) 
                 HAVING pages = 1
             ) as single_visits",
            [$dateFilter['start'], $dateFilter['end']]
        )['count'];
        
        $totalVisits = $this->db->fetch(
            "SELECT COUNT(DISTINCT ip_address, DATE(created_at)) as count 
             FROM analytics_page_views 
             WHERE created_at >= ? AND created_at <= ?",
            [$dateFilter['start'], $dateFilter['end']]
        )['count'];
        
        return $totalVisits > 0 ? round(($singlePageVisits / $totalVisits) * 100, 2) : 0;
    }
    
    /**
     * Get return visitors count
     */
    private function getReturnVisitors($dateFilter)
    {
        return $this->db->fetch(
            "SELECT COUNT(DISTINCT user_id) as count 
             FROM analytics_page_views 
             WHERE user_id IS NOT NULL AND created_at >= ? AND created_at <= ?",
            [$dateFilter['start'], $dateFilter['end']]
        )['count'];
    }
    
    /**
     * Get conversion funnel data
     */
    private function getConversionFunnel($dateFilter)
    {
        return [
            'visitors' => $this->db->fetch(
                "SELECT COUNT(DISTINCT ip_address) as count 
                 FROM analytics_page_views 
                 WHERE created_at >= ? AND created_at <= ?",
                [$dateFilter['start'], $dateFilter['end']]
            )['count'],
            'cart_adds' => $this->db->fetch(
                "SELECT COUNT(*) as count 
                 FROM analytics_actions 
                 WHERE action = 'add_to_cart' AND created_at >= ? AND created_at <= ?",
                [$dateFilter['start'], $dateFilter['end']]
            )['count'],
            'checkouts' => $this->db->fetch(
                "SELECT COUNT(*) as count 
                 FROM analytics_actions 
                 WHERE action = 'checkout' AND created_at >= ? AND created_at <= ?",
                [$dateFilter['start'], $dateFilter['end']]
            )['count'],
            'purchases' => $this->db->fetch(
                "SELECT COUNT(*) as count 
                 FROM analytics_ecommerce 
                 WHERE event = 'purchase' AND created_at >= ? AND created_at <= ?",
                [$dateFilter['start'], $dateFilter['end']]
            )['count']
        ];
    }
    
    /**
     * Export analytics data
     */
    public function exportData($format = 'json', $period = '30d')
    {
        $data = $this->generateReport('comprehensive', $period);
        
        switch ($format) {
            case 'csv':
                return $this->exportToCsv($data);
            case 'xml':
                return $this->exportToXml($data);
            case 'json':
            default:
                return json_encode($data, JSON_PRETTY_PRINT);
        }
    }
    
    /**
     * Export to CSV format
     */
    private function exportToCsv($data)
    {
        // Simplified CSV export - in real implementation, you'd create proper CSV
        return "Metric,Value\n" . 
               "Generated," . date('Y-m-d H:i:s') . "\n" . 
               "Period," . $data['period'] . "\n";
    }
    
    /**
     * Export to XML format
     */
    private function exportToXml($data)
    {
        $xml = new \SimpleXMLElement('<analytics></analytics>');
        $xml->addAttribute('generated', $data['generated_at']);
        $xml->addAttribute('period', $data['period']);
        
        return $xml->asXML();
    }
}
