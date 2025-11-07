<?php

namespace App\Controllers;

use Core\Database;
use Core\Auth;

class MultiPlatformController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        // Get multi-platform overview data with error handling
        $overview = [];
        try {
            $overview = $this->getMultiPlatformOverview($userId);
        } catch (\Exception $e) {
            $overview = [
                'connected_count' => 0,
                'synced_products' => 0,
                'platform_orders' => 0,
                'api_calls' => 0
            ];
        }
        
        $this->render('vendor/multi-platform', [
            'title' => 'Çoklu Platform Desteği',
            'vendor' => $vendor,
            'platforms' => $overview,
            'overview' => $overview
        ]);
    }

    public function platforms()
    {
        $userId = Auth::id();
        
        $availablePlatforms = $this->getAvailablePlatforms();
        $connectedPlatforms = $this->getConnectedPlatforms($userId);
        $platformCategories = $this->getPlatformCategories();
        
        $this->view('vendor/multi-platform-platforms', [
            'title' => 'Platform Entegrasyonları',
            'availablePlatforms' => $availablePlatforms,
            'connectedPlatforms' => $connectedPlatforms,
            'platformCategories' => $platformCategories
        ]);
    }

    public function connectPlatform()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $platformName = $_POST['platform_name'] ?? '';
        $apiKey = $_POST['api_key'] ?? '';
        $apiSecret = $_POST['api_secret'] ?? '';
        $storeId = $_POST['store_id'] ?? '';
        $settings = $_POST['settings'] ?? [];
        
        if (!$platformName || !$apiKey) {
            $this->flash('error', 'Platform adı ve API anahtarı gereklidir.');
            $this->redirect('/vendor/multi-platform/platforms');
            return;
        }
        
        try {
            // Test API connection
            $connectionTest = $this->testPlatformConnection($platformName, $apiKey, $apiSecret);
            
            if (!$connectionTest['success']) {
                $this->flash('error', 'Platform bağlantısı başarısız: ' . $connectionTest['message']);
                $this->redirect('/vendor/multi-platform/platforms');
                return;
            }
            
            $platformId = $db->execute("
                INSERT INTO platform_connections (
                    user_id, platform_name, api_key, api_secret, store_id,
                    settings, is_active, connected_at, last_sync_at
                ) VALUES (?, ?, ?, ?, ?, ?, 1, datetime('now'), datetime('now'))
            ", [Auth::id(), $platformName, $apiKey, $apiSecret, $storeId, json_encode($settings)]);
            
            // Perform initial sync
            $this->performInitialSync($platformId, $platformName);
            
            $this->flash('success', 'Platform başarıyla bağlandı ve ilk senkronizasyon tamamlandı.');
            $this->redirect('/vendor/multi-platform/platforms');
            
        } catch (Exception $e) {
            $this->flash('error', 'Platform bağlanırken bir hata oluştu.');
            $this->redirect('/vendor/multi-platform/platforms');
        }
    }

    public function disconnectPlatform()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $connectionId = $_POST['connection_id'] ?? null;
        
        if (!$connectionId) {
            $this->flash('error', 'Bağlantı ID\'si eksik.');
            $this->redirect('/vendor/multi-platform/platforms');
            return;
        }
        
        try {
            $db->execute("
                UPDATE platform_connections 
                SET is_active = 0, disconnected_at = datetime('now')
                WHERE id = ? AND user_id = ?
            ", [$connectionId, Auth::id()]);
            
            $this->flash('success', 'Platform bağlantısı kesildi.');
            $this->redirect('/vendor/multi-platform/platforms');
            
        } catch (Exception $e) {
            $this->flash('error', 'Platform bağlantısı kesilirken bir hata oluştu.');
            $this->redirect('/vendor/multi-platform/platforms');
        }
    }

    public function sync()
    {
        $userId = Auth::id();
        
        $syncHistory = $this->getSyncHistory($userId);
        $syncSettings = $this->getSyncSettings($userId);
        $syncStats = $this->getSyncStats($userId);
        
        $this->view('vendor/multi-platform-sync', [
            'title' => 'Senkronizasyon Yönetimi',
            'syncHistory' => $syncHistory,
            'syncSettings' => $syncSettings,
            'syncStats' => $syncStats
        ]);
    }

    public function performSync()
    {
        Auth::requirePermission('vendor');
        
        $syncType = $_POST['sync_type'] ?? 'full';
        $platformIds = $_POST['platform_ids'] ?? [];
        
        if (empty($platformIds)) {
            $this->flash('error', 'En az bir platform seçilmelidir.');
            $this->redirect('/vendor/multi-platform/sync');
            return;
        }
        
        try {
            $syncResults = [];
            
            foreach ($platformIds as $platformId) {
                $result = $this->performPlatformSync($platformId, $syncType);
                $syncResults[] = $result;
            }
            
            $successCount = count(array_filter($syncResults, function($r) { return $r['success']; }));
            
            if ($successCount > 0) {
                $this->flash('success', $successCount . ' platform başarıyla senkronize edildi.');
            } else {
                $this->flash('error', 'Senkronizasyon başarısız oldu.');
            }
            
            $this->redirect('/vendor/multi-platform/sync');
            
        } catch (Exception $e) {
            $this->flash('error', 'Senkronizasyon sırasında bir hata oluştu.');
            $this->redirect('/vendor/multi-platform/sync');
        }
    }

    public function inventory()
    {
        $userId = Auth::id();
        
        $inventorySync = $this->getInventorySync($userId);
        $stockAlerts = $this->getStockAlerts($userId);
        $inventoryRules = $this->getInventoryRules($userId);
        
        $this->view('vendor/multi-platform-inventory', [
            'title' => 'Stok Senkronizasyonu',
            'inventorySync' => $inventorySync,
            'stockAlerts' => $stockAlerts,
            'inventoryRules' => $inventoryRules
        ]);
    }

    public function updateInventoryRule()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $ruleId = $_POST['rule_id'] ?? null;
        $ruleType = $_POST['rule_type'] ?? '';
        $sourceField = $_POST['source_field'] ?? '';
        $targetField = $_POST['target_field'] ?? '';
        $platformId = $_POST['platform_id'] ?? null;
        $isActive = $_POST['is_active'] ?? 1;
        
        if (!$ruleType || !$sourceField || !$targetField || !$platformId) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/multi-platform/inventory');
            return;
        }
        
        try {
            if ($ruleId) {
                // Update existing rule
                $db->execute("
                    UPDATE inventory_sync_rules 
                    SET rule_type = ?, source_field = ?, target_field = ?,
                        platform_id = ?, is_active = ?, updated_at = datetime('now')
                    WHERE id = ? AND user_id = ?
                ", [$ruleType, $sourceField, $targetField, $platformId, $isActive, $ruleId, Auth::id()]);
            } else {
                // Create new rule
                $db->execute("
                    INSERT INTO inventory_sync_rules (
                        user_id, rule_type, source_field, target_field,
                        platform_id, is_active, created_at
                    ) VALUES (?, ?, ?, ?, ?, ?, datetime('now'))
                ", [Auth::id(), $ruleType, $sourceField, $targetField, $platformId, $isActive]);
            }
            
            $this->flash('success', 'Stok senkronizasyon kuralı güncellendi.');
            $this->redirect('/vendor/multi-platform/inventory');
            
        } catch (Exception $e) {
            $this->flash('error', 'Stok kuralı güncellenirken bir hata oluştu.');
            $this->redirect('/vendor/multi-platform/inventory');
        }
    }

    public function pricing()
    {
        $userId = Auth::id();
        
        $pricingSync = $this->getPricingSync($userId);
        $pricingRules = $this->getPricingRules($userId);
        $priceAlerts = $this->getPriceAlerts($userId);
        
        $this->view('vendor/multi-platform-pricing', [
            'title' => 'Fiyat Senkronizasyonu',
            'pricingSync' => $pricingSync,
            'pricingRules' => $pricingRules,
            'priceAlerts' => $priceAlerts
        ]);
    }

    public function updatePricingRule()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $ruleId = $_POST['rule_id'] ?? null;
        $ruleType = $_POST['rule_type'] ?? '';
        $markupType = $_POST['markup_type'] ?? 'percentage';
        $markupValue = $_POST['markup_value'] ?? 0;
        $platformId = $_POST['platform_id'] ?? null;
        $isActive = $_POST['is_active'] ?? 1;
        
        if (!$ruleType || !$platformId) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/multi-platform/pricing');
            return;
        }
        
        try {
            if ($ruleId) {
                // Update existing rule
                $db->execute("
                    UPDATE pricing_sync_rules 
                    SET rule_type = ?, markup_type = ?, markup_value = ?,
                        platform_id = ?, is_active = ?, updated_at = datetime('now')
                    WHERE id = ? AND user_id = ?
                ", [$ruleType, $markupType, $markupValue, $platformId, $isActive, $ruleId, Auth::id()]);
            } else {
                // Create new rule
                $db->execute("
                    INSERT INTO pricing_sync_rules (
                        user_id, rule_type, markup_type, markup_value,
                        platform_id, is_active, created_at
                    ) VALUES (?, ?, ?, ?, ?, ?, datetime('now'))
                ", [Auth::id(), $ruleType, $markupType, $markupValue, $platformId, $isActive]);
            }
            
            $this->flash('success', 'Fiyat senkronizasyon kuralı güncellendi.');
            $this->redirect('/vendor/multi-platform/pricing');
            
        } catch (Exception $e) {
            $this->flash('error', 'Fiyat kuralı güncellenirken bir hata oluştu.');
            $this->redirect('/vendor/multi-platform/pricing');
        }
    }

    public function orders()
    {
        $userId = Auth::id();
        
        $orderSync = $this->getOrderSync($userId);
        $orderMapping = $this->getOrderMapping($userId);
        $orderStats = $this->getOrderStats($userId);
        
        $this->view('vendor/multi-platform-orders', [
            'title' => 'Sipariş Entegrasyonu',
            'orderSync' => $orderSync,
            'orderMapping' => $orderMapping,
            'orderStats' => $orderStats
        ]);
    }

    public function api()
    {
        $userId = Auth::id();
        
        $apiKeys = $this->getAPIKeys($userId);
        $apiUsage = $this->getAPIUsage($userId);
        $apiDocumentation = $this->getAPIDocumentation();
        
        $this->view('vendor/multi-platform-api', [
            'title' => 'API Yönetimi',
            'apiKeys' => $apiKeys,
            'apiUsage' => $apiUsage,
            'apiDocumentation' => $apiDocumentation
        ]);
    }

    public function generateAPIKey()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $keyName = $_POST['key_name'] ?? '';
        $permissions = $_POST['permissions'] ?? [];
        $expiryDate = $_POST['expiry_date'] ?? null;
        
        if (!$keyName) {
            $this->flash('error', 'API anahtarı adı gereklidir.');
            $this->redirect('/vendor/multi-platform/api');
            return;
        }
        
        try {
            $apiKey = $this->generateSecureAPIKey();
            
            $db->execute("
                INSERT INTO api_keys (
                    user_id, key_name, api_key, permissions, expiry_date, created_at
                ) VALUES (?, ?, ?, ?, ?, datetime('now'))
            ", [Auth::id(), $keyName, $apiKey, json_encode($permissions), $expiryDate]);
            
            $this->flash('success', 'API anahtarı oluşturuldu: ' . $apiKey);
            $this->redirect('/vendor/multi-platform/api');
            
        } catch (Exception $e) {
            $this->flash('error', 'API anahtarı oluşturulurken bir hata oluştu.');
            $this->redirect('/vendor/multi-platform/api');
        }
    }

    public function revokeAPIKey()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $keyId = $_POST['key_id'] ?? null;
        
        if (!$keyId) {
            $this->flash('error', 'API anahtarı ID\'si eksik.');
            $this->redirect('/vendor/multi-platform/api');
            return;
        }
        
        try {
            $db->execute("
                UPDATE api_keys 
                SET is_active = 0, revoked_at = datetime('now')
                WHERE id = ? AND user_id = ?
            ", [$keyId, Auth::id()]);
            
            $this->flash('success', 'API anahtarı iptal edildi.');
            $this->redirect('/vendor/multi-platform/api');
            
        } catch (Exception $e) {
            $this->flash('error', 'API anahtarı iptal edilirken bir hata oluştu.');
            $this->redirect('/vendor/multi-platform/api');
        }
    }

    public function analytics()
    {
        $userId = Auth::id();
        
        $platformAnalytics = $this->getPlatformAnalytics($userId);
        $salesAnalytics = $this->getSalesAnalytics($userId);
        $syncAnalytics = $this->getSyncAnalytics($userId);
        $performanceMetrics = $this->getPerformanceMetrics($userId);
        
        $this->view('vendor/multi-platform-analytics', [
            'title' => 'Çoklu Platform Analitikleri',
            'platformAnalytics' => $platformAnalytics,
            'salesAnalytics' => $salesAnalytics,
            'syncAnalytics' => $syncAnalytics,
            'performanceMetrics' => $performanceMetrics
        ]);
    }

    // Private helper methods
    private function getMultiPlatformOverview($userId)
    {
        $db = Database::getInstance();
        
        $overview = $db->fetch("
            SELECT 
                (SELECT COUNT(*) FROM platform_connections WHERE user_id = ? AND is_active = 1) as connected_platforms,
                (SELECT COUNT(*) FROM sync_history WHERE user_id = ? AND created_at >= date('now', '-24 hours')) as syncs_24h,
                (SELECT COUNT(*) FROM sync_errors WHERE user_id = ? AND created_at >= date('now', '-7 days')) as sync_errors_7d,
                (SELECT SUM(total_products) FROM platform_stats WHERE user_id = ?) as total_products,
                (SELECT SUM(total_orders) FROM platform_stats WHERE user_id = ?) as total_orders
        ", [$userId, $userId, $userId, $userId, $userId]);
        
        return $overview ?: [
            'connected_platforms' => 0,
            'syncs_24h' => 0,
            'sync_errors_7d' => 0,
            'total_products' => 0,
            'total_orders' => 0
        ];
    }

    private function getConnectedPlatforms($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT pc.*, ps.total_products, ps.total_orders, ps.last_sync_at as platform_last_sync
            FROM platform_connections pc
            LEFT JOIN platform_stats ps ON pc.id = ps.connection_id
            WHERE pc.user_id = ? AND pc.is_active = 1
            ORDER BY pc.connected_at DESC
        ", [$userId]);
    }

    private function getRecentSyncs($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT sh.*, pc.platform_name
            FROM sync_history sh
            JOIN platform_connections pc ON sh.connection_id = pc.id
            WHERE pc.user_id = ?
            ORDER BY sh.created_at DESC
            LIMIT 10
        ", [$userId]);
    }

    private function getPlatformStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT pc.platform_name, ps.total_products, ps.total_orders, ps.total_sales
            FROM platform_connections pc
            LEFT JOIN platform_stats ps ON pc.id = ps.connection_id
            WHERE pc.user_id = ? AND pc.is_active = 1
            ORDER BY ps.total_sales DESC
        ", [$userId]);
    }

    private function getSyncErrors($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT se.*, pc.platform_name
            FROM sync_errors se
            JOIN platform_connections pc ON se.connection_id = pc.id
            WHERE pc.user_id = ?
            ORDER BY se.created_at DESC
            LIMIT 10
        ", [$userId]);
    }

    private function getAPIUsage($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                date(created_at) as date,
                COUNT(*) as api_calls,
                SUM(CASE WHEN response_code >= 200 AND response_code < 300 THEN 1 ELSE 0 END) as successful_calls,
                AVG(response_time) as avg_response_time
            FROM api_usage_log 
            WHERE user_id = ? AND created_at >= date('now', '-30 days')
            GROUP BY date(created_at)
            ORDER BY date(created_at) DESC
        ", [$userId]);
    }

    private function getAvailablePlatforms()
    {
        return [
            [
                'name' => 'Amazon',
                'category' => 'marketplace',
                'description' => 'Amazon Marketplace entegrasyonu',
                'features' => ['product_sync', 'order_sync', 'inventory_sync'],
                'api_docs' => 'https://developer.amazon.com/'
            ],
            [
                'name' => 'eBay',
                'category' => 'marketplace',
                'description' => 'eBay Marketplace entegrasyonu',
                'features' => ['product_sync', 'order_sync', 'listing_management'],
                'api_docs' => 'https://developer.ebay.com/'
            ],
            [
                'name' => 'Trendyol',
                'category' => 'marketplace',
                'description' => 'Trendyol Marketplace entegrasyonu',
                'features' => ['product_sync', 'order_sync', 'price_sync'],
                'api_docs' => 'https://developers.trendyol.com/'
            ],
            [
                'name' => 'Hepsiburada',
                'category' => 'marketplace',
                'description' => 'Hepsiburada Marketplace entegrasyonu',
                'features' => ['product_sync', 'order_sync', 'inventory_sync'],
                'api_docs' => 'https://developers.hepsiburada.com/'
            ],
            [
                'name' => 'GittiGidiyor',
                'category' => 'marketplace',
                'description' => 'GittiGidiyor Marketplace entegrasyonu',
                'features' => ['product_sync', 'order_sync', 'auction_management'],
                'api_docs' => 'https://developer.gittigidiyor.com/'
            ],
            [
                'name' => 'Shopify',
                'category' => 'ecommerce',
                'description' => 'Shopify e-ticaret entegrasyonu',
                'features' => ['product_sync', 'order_sync', 'customer_sync'],
                'api_docs' => 'https://shopify.dev/'
            ],
            [
                'name' => 'WooCommerce',
                'category' => 'ecommerce',
                'description' => 'WooCommerce WordPress entegrasyonu',
                'features' => ['product_sync', 'order_sync', 'customer_sync'],
                'api_docs' => 'https://woocommerce.github.io/woocommerce-rest-api-docs/'
            ],
            [
                'name' => 'Magento',
                'category' => 'ecommerce',
                'description' => 'Magento e-ticaret entegrasyonu',
                'features' => ['product_sync', 'order_sync', 'inventory_sync'],
                'api_docs' => 'https://devdocs.magento.com/'
            ]
        ];
    }

    private function getPlatformCategories()
    {
        return [
            'marketplace' => 'Pazar Yeri',
            'ecommerce' => 'E-ticaret Platformu',
            'social' => 'Sosyal Medya',
            'advertising' => 'Reklam Platformu'
        ];
    }

    private function testPlatformConnection($platformName, $apiKey, $apiSecret)
    {
        // Simulate platform connection test
        $success = rand(0, 1) > 0.1; // 90% success rate for demo
        
        if ($success) {
            return [
                'success' => true,
                'message' => 'Bağlantı başarılı',
                'platform_info' => [
                    'store_name' => 'Demo Store',
                    'total_products' => rand(100, 1000),
                    'api_version' => 'v2.1'
                ]
            ];
        } else {
            return [
                'success' => false,
                'message' => 'API anahtarı geçersiz veya bağlantı hatası'
            ];
        }
    }

    private function performInitialSync($platformId, $platformName)
    {
        // Simulate initial sync
        $syncId = $this->logSync($platformId, 'initial', 'success', 'İlk senkronizasyon tamamlandı');
        return $syncId;
    }

    private function performPlatformSync($platformId, $syncType)
    {
        // Simulate platform sync
        $success = rand(0, 1) > 0.2; // 80% success rate for demo
        
        if ($success) {
            $this->logSync($platformId, $syncType, 'success', 'Senkronizasyon başarılı');
            return ['success' => true, 'message' => 'Senkronizasyon başarılı'];
        } else {
            $this->logSyncError($platformId, $syncType, 'Senkronizasyon hatası');
            return ['success' => false, 'message' => 'Senkronizasyon başarısız'];
        }
    }

    private function logSync($platformId, $syncType, $status, $message)
    {
        $db = Database::getInstance();
        
        return $db->execute("
            INSERT INTO sync_history (
                connection_id, sync_type, status, message, created_at
            ) VALUES (?, ?, ?, ?, datetime('now'))
        ", [$platformId, $syncType, $status, $message]);
    }

    private function logSyncError($platformId, $syncType, $errorMessage)
    {
        $db = Database::getInstance();
        
        $db->execute("
            INSERT INTO sync_errors (
                connection_id, sync_type, error_message, created_at
            ) VALUES (?, ?, ?, datetime('now'))
        ", [$platformId, $syncType, $errorMessage]);
    }

    private function getSyncHistory($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT sh.*, pc.platform_name
            FROM sync_history sh
            JOIN platform_connections pc ON sh.connection_id = pc.id
            WHERE pc.user_id = ?
            ORDER BY sh.created_at DESC
            LIMIT 50
        ", [$userId]);
    }

    private function getSyncSettings($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM sync_settings 
            WHERE user_id = ?
        ", [$userId]);
    }

    private function getSyncStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                sync_type,
                COUNT(*) as total_syncs,
                SUM(CASE WHEN status = 'success' THEN 1 ELSE 0 END) as successful_syncs,
                AVG(CASE WHEN status = 'success' THEN 1.0 ELSE 0.0 END) * 100 as success_rate
            FROM sync_history sh
            JOIN platform_connections pc ON sh.connection_id = pc.id
            WHERE pc.user_id = ? AND sh.created_at >= date('now', '-30 days')
            GROUP BY sync_type
            ORDER BY total_syncs DESC
        ", [$userId]);
    }

    private function getInventorySync($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM inventory_sync 
            WHERE user_id = ?
            ORDER BY last_sync DESC
        ", [$userId]);
    }

    private function getStockAlerts($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM stock_alerts 
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT 20
        ", [$userId]);
    }

    private function getInventoryRules($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT isr.*, pc.platform_name
            FROM inventory_sync_rules isr
            JOIN platform_connections pc ON isr.platform_id = pc.id
            WHERE isr.user_id = ?
            ORDER BY isr.created_at DESC
        ", [$userId]);
    }

    private function getPricingSync($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM pricing_sync 
            WHERE user_id = ?
            ORDER BY last_sync DESC
        ", [$userId]);
    }

    private function getPricingRules($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT psr.*, pc.platform_name
            FROM pricing_sync_rules psr
            JOIN platform_connections pc ON psr.platform_id = pc.id
            WHERE psr.user_id = ?
            ORDER BY psr.created_at DESC
        ", [$userId]);
    }

    private function getPriceAlerts($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM price_alerts 
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT 20
        ", [$userId]);
    }

    private function getOrderSync($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM order_sync 
            WHERE user_id = ?
            ORDER BY last_sync DESC
        ", [$userId]);
    }

    private function getOrderMapping($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT om.*, pc.platform_name
            FROM order_mapping om
            JOIN platform_connections pc ON om.platform_id = pc.id
            WHERE om.user_id = ?
            ORDER BY om.created_at DESC
        ", [$userId]);
    }

    private function getOrderStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                pc.platform_name,
                COUNT(*) as total_orders,
                SUM(CASE WHEN order_status = 'completed' THEN 1 ELSE 0 END) as completed_orders,
                SUM(order_total) as total_revenue
            FROM orders o
            JOIN order_mapping om ON o.id = om.local_order_id
            JOIN platform_connections pc ON om.platform_id = pc.id
            WHERE pc.user_id = ? AND o.created_at >= date('now', '-30 days')
            GROUP BY pc.platform_name
            ORDER BY total_revenue DESC
        ", [$userId]);
    }

    private function getAPIKeys($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM api_keys 
            WHERE user_id = ?
            ORDER BY created_at DESC
        ", [$userId]);
    }

    private function getAPIDocumentation()
    {
        return [
            'endpoints' => [
                [
                    'method' => 'GET',
                    'path' => '/api/v1/products',
                    'description' => 'Ürün listesini getir',
                    'parameters' => ['page', 'limit', 'category']
                ],
                [
                    'method' => 'POST',
                    'path' => '/api/v1/products',
                    'description' => 'Yeni ürün oluştur',
                    'parameters' => ['name', 'price', 'description', 'category']
                ],
                [
                    'method' => 'GET',
                    'path' => '/api/v1/orders',
                    'description' => 'Sipariş listesini getir',
                    'parameters' => ['page', 'limit', 'status', 'date_from', 'date_to']
                ],
                [
                    'method' => 'PUT',
                    'path' => '/api/v1/orders/{id}/status',
                    'description' => 'Sipariş durumunu güncelle',
                    'parameters' => ['status']
                ]
            ],
            'authentication' => 'API anahtarı header\'da X-API-Key olarak gönderilmelidir.',
            'rate_limits' => 'Dakikada 100 istek, saatte 1000 istek',
            'response_format' => 'JSON'
        ];
    }

    private function generateSecureAPIKey()
    {
        return 'pk_' . bin2hex(random_bytes(32));
    }

    private function getPlatformAnalytics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                pc.platform_name,
                ps.total_products,
                ps.total_orders,
                ps.total_sales,
                ps.last_sync_at
            FROM platform_connections pc
            LEFT JOIN platform_stats ps ON pc.id = ps.connection_id
            WHERE pc.user_id = ? AND pc.is_active = 1
            ORDER BY ps.total_sales DESC
        ", [$userId]);
    }

    private function getSalesAnalytics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                date(o.created_at) as date,
                pc.platform_name,
                COUNT(*) as order_count,
                SUM(o.total) as total_revenue
            FROM orders o
            JOIN order_mapping om ON o.id = om.local_order_id
            JOIN platform_connections pc ON om.platform_id = pc.id
            WHERE pc.user_id = ? AND o.created_at >= date('now', '-30 days')
            GROUP BY date(o.created_at), pc.platform_name
            ORDER BY date(o.created_at) DESC
        ", [$userId]);
    }

    private function getSyncAnalytics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                date(sh.created_at) as date,
                pc.platform_name,
                sh.sync_type,
                COUNT(*) as sync_count,
                SUM(CASE WHEN sh.status = 'success' THEN 1 ELSE 0 END) as successful_syncs
            FROM sync_history sh
            JOIN platform_connections pc ON sh.connection_id = pc.id
            WHERE pc.user_id = ? AND sh.created_at >= date('now', '-30 days')
            GROUP BY date(sh.created_at), pc.platform_name, sh.sync_type
            ORDER BY date(sh.created_at) DESC
        ", [$userId]);
    }

    private function getPerformanceMetrics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                pc.platform_name,
                AVG(aul.response_time) as avg_response_time,
                COUNT(*) as total_api_calls,
                SUM(CASE WHEN aul.response_code >= 200 AND aul.response_code < 300 THEN 1 ELSE 0 END) as successful_calls
            FROM api_usage_log aul
            JOIN platform_connections pc ON aul.platform_id = pc.id
            WHERE pc.user_id = ? AND aul.created_at >= date('now', '-30 days')
            GROUP BY pc.platform_name
            ORDER BY avg_response_time ASC
        ", [$userId]);
    }
}
