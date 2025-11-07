<?php

namespace App\Controllers;

use Core\Database;
use Core\Upload;

class VendorDashboardController extends Controller
{
    public function index()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check if user is authenticated
        if ($isJsonRequest) {
            // Token-based authentication for mobile
            $getAllHeaders = function() {
                $headers = [];
                if (function_exists('getallheaders')) {
                    $allHeaders = getallheaders();
                    foreach ($allHeaders as $key => $value) {
                        $headers[strtolower($key)] = $value;
                    }
                    return $headers;
                }
                foreach ($_SERVER as $name => $value) {
                    if (substr($name, 0, 5) == 'HTTP_') {
                        $headerName = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
                        $headers[strtolower($headerName)] = $value;
                    }
                }
                return $headers;
            };
            
            $headers = $getAllHeaders();
            $authHeader = $headers['authorization'] ?? '';
            
            if (empty($authHeader)) {
                $authHeader = $_SERVER['HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['Authorization']
                           ?? '';
            }
            
            $token = null;
            
            if (!empty($authHeader) && preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = trim($matches[1]);
            }
            
            $tokenFromQuery = $_GET['token'] ?? '';
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = trim($tokenFromQuery);
            }
            
            if (!empty($token)) {
                $db = Database::getInstance();
                $userData = $db->fetch("SELECT * FROM users WHERE api_token = ?", [$token]);
                
                if ($userData) {
                    $userRoleFromDb = isset($userData['role']) ? trim(strtolower($userData['role'])) : null;
                    if ($userRoleFromDb !== 'vendor') {
                        header('Content-Type: application/json');
                        http_response_code(403);
                        echo json_encode(['success' => false, 'message' => 'Yetki yok. Vendor rolü gerekli.'], JSON_UNESCAPED_UNICODE);
                        exit;
                    }
                    // Create user object
                    $user = new \App\Models\User($userData);
                    $user->role = $userRoleFromDb;
                } else {
                    header('Content-Type: application/json');
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Geçersiz token'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } else {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Giriş yapmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            // Web authentication
            if (!$this->requireAuth()) {
                return;
            }

            $user = \Core\Auth::user();
            if (!$user) {
                if (isset($_SESSION['user_role']) && !isset($_SESSION['user_id'])) {
                    \Core\Auth::clearCorruptedSession();
                }
                $this->flash('error', 'Oturum bilgileriniz bulunamadı. Lütfen tekrar giriş yapın.');
                $this->redirect('/auth/login');
                return;
            }
            
            if ($user->role !== 'vendor') {
                $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
                $this->redirect('/');
                return;
            }
        }

        // Get vendor info
        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Vendor bilgileriniz bulunamadı.'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        // Get dashboard statistics
        $stats = $this->getDashboardStats($vendor['id']);
        
        // Get recent orders
        $recentOrders = $this->getRecentOrders($vendor['id']);
        
        // Get low stock products
        $lowStockProducts = $this->getLowStockProducts($vendor['id']);
        
        // Get sales chart data
        $chartData = $this->getSalesChartData($vendor['id']);

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'vendor' => $vendor,
                'stats' => $stats,
                'recent_orders' => $recentOrders,
                'low_stock_products' => $lowStockProducts,
                'chart_data' => $chartData
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $this->render('vendor/dashboard', [
            'title' => 'Vendor Dashboard',
            'vendor' => $vendor,
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
            'chartData' => $chartData
        ]);
    }

    private function getDashboardStats($vendorId)
    {
        $db = Database::getInstance();
        
        // Get vendor's products count
        $totalProducts = $db->fetch("
            SELECT COUNT(*) as count 
            FROM products 
            WHERE vendor_id = ?
        ", [$vendorId])['count'] ?? 0;

        // Get active products count
        $activeProducts = $db->fetch("
            SELECT COUNT(*) as count 
            FROM products 
            WHERE vendor_id = ? AND is_active = 1
        ", [$vendorId])['count'] ?? 0;

        // Get total orders count
        $totalOrders = $db->fetch("
            SELECT COUNT(*) as count 
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ?
        ", [$vendorId])['count'] ?? 0;

        // Get pending orders count
        $pendingOrders = $db->fetch("
            SELECT COUNT(*) as count 
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? AND o.status = 'pending'
        ", [$vendorId])['count'] ?? 0;

        // Get total revenue (before commission)
        $totalRevenue = $db->fetch("
            SELECT SUM(oi.total) as revenue 
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? AND o.status = 'completed'
        ", [$vendorId])['revenue'] ?? 0;

        // Get commission rate
        $vendor = $db->fetch("SELECT commission_rate FROM vendors WHERE id = ?", [$vendorId]);
        $commissionRate = $vendor['commission_rate'] ?? 0.10;
        
        // Calculate net revenue (after commission)
        $netRevenue = $totalRevenue * (1 - $commissionRate);

        return [
            'total_products' => $totalProducts,
            'active_products' => $activeProducts,
            'total_orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'total_revenue' => $totalRevenue,
            'net_revenue' => $netRevenue,
            'commission_rate' => $commissionRate
        ];
    }

    private function getRecentOrders($vendorId)
    {
        $db = Database::getInstance();
        $orders = $db->fetchAll("
            SELECT DISTINCT o.*, u.name as customer_name
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            JOIN users u ON o.user_id = u.id
            WHERE p.vendor_id = ?
            ORDER BY o.created_at DESC
            LIMIT 10
        ", [$vendorId]);

        return $orders;
    }

    private function getLowStockProducts($vendorId)
    {
        $db = Database::getInstance();
        $products = $db->fetchAll("
            SELECT * FROM products 
            WHERE vendor_id = ? AND stock <= 10 AND is_active = 1
            ORDER BY stock ASC
            LIMIT 5
        ", [$vendorId]);

        return $products;
    }

    private function getSalesChartData($vendorId)
    {
        $db = Database::getInstance();
        
        // Get sales data for last 30 days
        $salesData = $db->fetchAll("
            SELECT DATE(o.created_at) as date, SUM(oi.total) as daily_revenue
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? AND o.status = 'completed' AND o.created_at >= date('now', '-30 days')
            GROUP BY DATE(o.created_at)
            ORDER BY date ASC
        ", [$vendorId]);

        // Format data for Chart.js
        $labels = [];
        $data = [];
        
        for ($i = 29; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $labels[] = date('M j', strtotime($date));
            
            $found = false;
            foreach ($salesData as $sale) {
                if ($sale['date'] === $date) {
                    $data[] = (float)$sale['daily_revenue'];
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $data[] = 0;
            }
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    public function products()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check if user is vendor
        if ($isJsonRequest) {
            // Token-based authentication for mobile
            $getAllHeaders = function() {
                $headers = [];
                if (function_exists('getallheaders')) {
                    $allHeaders = getallheaders();
                    foreach ($allHeaders as $key => $value) {
                        $headers[strtolower($key)] = $value;
                    }
                    return $headers;
                }
                foreach ($_SERVER as $name => $value) {
                    if (substr($name, 0, 5) == 'HTTP_') {
                        $headerName = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
                        $headers[strtolower($headerName)] = $value;
                    }
                }
                return $headers;
            };
            
            $headers = $getAllHeaders();
            $authHeader = $headers['authorization'] ?? '';
            
            if (empty($authHeader)) {
                $authHeader = $_SERVER['HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['Authorization']
                           ?? '';
            }
            
            $token = null;
            
            if (!empty($authHeader) && preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = trim($matches[1]);
            }
            
            $tokenFromQuery = $_GET['token'] ?? '';
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = trim($tokenFromQuery);
            }
            
            if (!empty($token)) {
                $db = Database::getInstance();
                $userData = $db->fetch("SELECT * FROM users WHERE api_token = ?", [$token]);
                
                if ($userData) {
                    $userRoleFromDb = isset($userData['role']) ? trim(strtolower($userData['role'])) : null;
                    if ($userRoleFromDb !== 'vendor') {
                        header('Content-Type: application/json');
                        http_response_code(403);
                        echo json_encode(['success' => false, 'message' => 'Yetki yok. Vendor rolü gerekli.'], JSON_UNESCAPED_UNICODE);
                        exit;
                    }
                    $user = new \App\Models\User($userData);
                    $user->role = $userRoleFromDb;
                } else {
                    header('Content-Type: application/json');
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Geçersiz token'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } else {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Giriş yapmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            if (!$this->requireAuth()) {
                return;
            }

            $user = \Core\Auth::user();
            if ($user->role !== 'vendor') {
                $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
                $this->redirect('/');
                return;
            }
        }

        // Get vendor info
        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Vendor bilgileriniz bulunamadı.'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        // Get products
        $db = Database::getInstance();
        $products = $db->fetchAll("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.vendor_id = ? 
            ORDER BY p.created_at DESC
        ", [$vendor['id']]);

        // Add main image URLs
        $config = require __DIR__ . '/../../config/app.php';
        $baseUrl = $config['asset_url'] ?? 'http://localhost:8000';
        
        foreach ($products as &$product) {
            // First try to get primary image, then fallback to first image by sort_order
            $images = $db->fetchAll(
                "SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC LIMIT 1",
                [$product['id']]
            );
            
            if (!empty($images)) {
                $mainImagePath = $images[0]['path'];
                $product['main_image'] = strpos($mainImagePath, 'http') === 0 
                    ? $mainImagePath 
                    : rtrim($baseUrl, '/') . '/uploads/products/' . $mainImagePath;
            } else {
                $product['main_image'] = null;
            }
        }

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'products' => $products
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Get categories for filter
        $categories = $db->fetchAll("SELECT * FROM categories ORDER BY name");

        $this->render('vendor/products', [
            'title' => 'Ürün Yönetimi',
            'vendor' => $vendor,
            'products' => $products,
            'categories' => $categories
        ]);
    }

    public function createProduct()
    {
        // Check if user is vendor
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        // Get vendor info
        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        // Get categories with hierarchy
        $db = Database::getInstance();
        
        // Get parent categories
        $parentCategories = $db->fetchAll(
            "SELECT * FROM categories WHERE parent_id IS NULL AND is_active = 1 ORDER BY sort_order, name"
        );
        
        $categoriesHierarchy = [];
        foreach ($parentCategories as $parent) {
            $categoriesHierarchy[] = $parent;
            
            // Get subcategories
            $subcategories = $db->fetchAll(
                "SELECT * FROM categories WHERE parent_id = ? AND is_active = 1 ORDER BY sort_order, name",
                [$parent['id']]
            );
            
            foreach ($subcategories as $sub) {
                $sub['name'] = '  └─ ' . $sub['name']; // Add visual hierarchy
                $categoriesHierarchy[] = $sub;
            }
        }
        
        // Get brands (system brands + vendor's own brands)
        $brands = $db->fetchAll("
            SELECT * FROM brands 
            WHERE is_active = 1 
            AND (vendor_id IS NULL OR vendor_id = ?)
            ORDER BY name
        ", [$vendor['id']]);

        $this->render('vendor/create-product', [
            'title' => 'Yeni Ürün Ekle',
            'vendor' => $vendor,
            'categories' => $categoriesHierarchy,
            'brands' => $brands
        ]);
    }

    public function storeProduct()
    {
        // Check if user is vendor
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        // Get vendor info
        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $data = $_POST;
        
        // Validate required fields
        $required = ['title', 'description', 'price', 'stock', 'category_id'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->flash('error', 'Tüm zorunlu alanları doldurun.');
                $this->redirect('/vendor/products/create');
                return;
            }
        }

        // Validate price
        if (!is_numeric($data['price']) || $data['price'] <= 0) {
            $this->flash('error', 'Geçerli bir fiyat girin.');
            $this->redirect('/vendor/products/create');
            return;
        }

        // Validate stock
        if (!is_numeric($data['stock']) || $data['stock'] < 0) {
            $this->flash('error', 'Geçerli bir stok miktarı girin.');
            $this->redirect('/vendor/products/create');
            return;
        }

        // Insert product
        $db = Database::getInstance();
        
        // Generate unique slug from title
        $baseSlug = \Core\Helper::slug($data['title']);
        $slug = $baseSlug;
        $counter = 1;
        
        // Check if slug exists and make it unique
        while ($db->fetch("SELECT id FROM products WHERE slug = ?", [$slug])) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        $productId = $db->insert('products', [
            'vendor_id' => $vendor['id'],
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $slug,
            'description' => $data['description'],
            'short_description' => substr($data['description'], 0, 200),
            'price' => $data['price'],
            'stock' => $data['stock'],
            'sku' => strtoupper(uniqid('PRD-')),
            'is_active' => 1,
            'is_featured' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        // Handle image uploads
        if ($productId && isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
            $this->handleImageUploads($productId, $_FILES['images']);
        }
        
        $result = $productId;

        if ($result) {
            $this->flash('success', 'Ürün başarıyla eklendi.');
            $this->redirect('/vendor/products');
        } else {
            $this->flash('error', 'Ürün eklenirken bir hata oluştu.');
            $this->redirect('/vendor/products/create');
        }
    }

    public function editProduct($id)
    {
        // Check if user is vendor
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        // Get vendor info
        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        // Get product
        $db = Database::getInstance();
        $product = $db->fetch("
            SELECT * FROM products 
            WHERE id = ? AND vendor_id = ?
        ", [$id, $vendor['id']]);

        if (!$product) {
            $this->flash('error', 'Ürün bulunamadı.');
            $this->redirect('/vendor/products');
            return;
        }

        // Get categories with hierarchy
        $parentCategories = $db->fetchAll(
            "SELECT * FROM categories WHERE parent_id IS NULL AND is_active = 1 ORDER BY sort_order, name"
        );
        
        $categoriesHierarchy = [];
        foreach ($parentCategories as $parent) {
            $categoriesHierarchy[] = $parent;
            
            // Get subcategories
            $subcategories = $db->fetchAll(
                "SELECT * FROM categories WHERE parent_id = ? AND is_active = 1 ORDER BY sort_order, name",
                [$parent['id']]
            );
            
            foreach ($subcategories as $sub) {
                $sub['name'] = '  └─ ' . $sub['name']; // Add visual hierarchy
                $categoriesHierarchy[] = $sub;
            }
        }
        
        // Get brands (system brands + vendor's own brands)
        $brands = $db->fetchAll("
            SELECT * FROM brands 
            WHERE is_active = 1 
            AND (vendor_id IS NULL OR vendor_id = ?)
            ORDER BY name
        ", [$vendor['id']]);

        $this->render('vendor/edit-product', [
            'title' => 'Ürün Düzenle',
            'product' => $product,
            'categories' => $categoriesHierarchy,
            'brands' => $brands
        ]);
    }

    public function updateProduct($id)
    {
        // Check if user is vendor
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        // Get vendor info
        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        // Check if product exists and belongs to vendor
        $db = Database::getInstance();
        $product = $db->fetch("
            SELECT * FROM products 
            WHERE id = ? AND vendor_id = ?
        ", [$id, $vendor['id']]);

        if (!$product) {
            $this->flash('error', 'Ürün bulunamadı.');
            $this->redirect('/vendor/products');
            return;
        }

        $data = $_POST;
        
        // Validate required fields
        $required = ['title', 'description', 'price', 'stock', 'category_id'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->flash('error', 'Tüm zorunlu alanları doldurun.');
                $this->redirect('/vendor/products/' . $id . '/edit');
                return;
            }
        }

        // Validate price
        if (!is_numeric($data['price']) || $data['price'] <= 0) {
            $this->flash('error', 'Geçerli bir fiyat girin.');
            $this->redirect('/vendor/products/' . $id . '/edit');
            return;
        }

        // Validate stock
        if (!is_numeric($data['stock']) || $data['stock'] < 0) {
            $this->flash('error', 'Geçerli bir stok miktarı girin.');
            $this->redirect('/vendor/products/' . $id . '/edit');
            return;
        }

        // Update product
        $updateData = [
            'title' => $data['title'],
            'description' => $data['description'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'category_id' => $data['category_id'],
            'is_active' => isset($data['is_active']) ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $result = $db->update('products', $updateData, 'id = ? AND vendor_id = ?', [$id, $vendor['id']]);
        
        // Handle image uploads
        if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
            $this->handleImageUploads($id, $_FILES['images']);
        }

        if ($result) {
            $this->flash('success', 'Ürün başarıyla güncellendi.');
            $this->redirect('/vendor/products');
        } else {
            $this->flash('error', 'Ürün güncellenirken bir hata oluştu.');
            $this->redirect('/vendor/products/' . $id . '/edit');
        }
    }

    public function deleteProduct($id)
    {
        // Check if user is vendor
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        // Get vendor info
        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        // Check if product exists and belongs to vendor
        $db = Database::getInstance();
        $product = $db->fetch("
            SELECT * FROM products 
            WHERE id = ? AND vendor_id = ?
        ", [$id, $vendor['id']]);

        if (!$product) {
            $this->flash('error', 'Ürün bulunamadı.');
            $this->redirect('/vendor/products');
            return;
        }

        // Delete product
        $result = $db->delete('products', 'id = ? AND vendor_id = ?', [$id, $vendor['id']]);

        if ($result) {
            $this->flash('success', 'Ürün başarıyla silindi.');
        } else {
            $this->flash('error', 'Ürün silinirken bir hata oluştu.');
        }

        $this->redirect('/vendor/products');
    }
    
    /**
     * Handle image uploads for products
     */
    private function handleImageUploads($productId, $files)
    {
        $uploadDir = __DIR__ . '/../../public/uploads/products';
        
        // Create upload directory if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $db = Database::getInstance();
        $sortOrder = 0;
        
        foreach ($files['name'] as $index => $filename) {
            if (($files['error'][$index] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                continue;
            }

            try {
                $result = Upload::store([
                    'name' => $filename,
                    'type' => $files['type'][$index] ?? null,
                    'tmp_name' => $files['tmp_name'][$index] ?? null,
                    'error' => $files['error'][$index] ?? UPLOAD_ERR_NO_FILE,
                    'size' => $files['size'][$index] ?? 0,
                ], [
                    'destination' => $uploadDir,
                    'relative_to' => dirname(__DIR__, 2) . '/public',
                    'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
                    'allowed_mimes' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
                    'max_size' => 5 * 1024 * 1024,
                    'prefix' => 'product_',
                ]);

                $db->insert('product_images', [
                    'product_id' => $productId,
                    'path' => $result['filename'],
                    'alt_text' => pathinfo($filename, PATHINFO_FILENAME),
                    'sort_order' => $sortOrder,
                    'is_primary' => $sortOrder === 0 ? 1 : 0,
                    'created_at' => date('Y-m-d H:i:s')
                ]);

                $sortOrder++;
            } catch (\Throwable $e) {
                error_log('Product image upload failed: ' . $e->getMessage());
            }
        }
    }

    public function orders()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check if user is vendor
        if ($isJsonRequest) {
            // Token-based authentication for mobile
            $getAllHeaders = function() {
                $headers = [];
                if (function_exists('getallheaders')) {
                    $allHeaders = getallheaders();
                    foreach ($allHeaders as $key => $value) {
                        $headers[strtolower($key)] = $value;
                    }
                    return $headers;
                }
                foreach ($_SERVER as $name => $value) {
                    if (substr($name, 0, 5) == 'HTTP_') {
                        $headerName = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
                        $headers[strtolower($headerName)] = $value;
                    }
                }
                return $headers;
            };
            
            $headers = $getAllHeaders();
            $authHeader = $headers['authorization'] ?? '';
            
            if (empty($authHeader)) {
                $authHeader = $_SERVER['HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['Authorization']
                           ?? '';
            }
            
            $token = null;
            
            if (!empty($authHeader) && preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = trim($matches[1]);
            }
            
            $tokenFromQuery = $_GET['token'] ?? '';
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = trim($tokenFromQuery);
            }
            
            if (!empty($token)) {
                $db = Database::getInstance();
                $userData = $db->fetch("SELECT * FROM users WHERE api_token = ?", [$token]);
                
                if ($userData) {
                    $userRoleFromDb = isset($userData['role']) ? trim(strtolower($userData['role'])) : null;
                    if ($userRoleFromDb !== 'vendor') {
                        header('Content-Type: application/json');
                        http_response_code(403);
                        echo json_encode(['success' => false, 'message' => 'Yetki yok. Vendor rolü gerekli.'], JSON_UNESCAPED_UNICODE);
                        exit;
                    }
                    $user = new \App\Models\User($userData);
                    $user->role = $userRoleFromDb;
                } else {
                    header('Content-Type: application/json');
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Geçersiz token'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } else {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Giriş yapmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            if (!$this->requireAuth()) {
                return;
            }

            $user = \Core\Auth::user();
            if ($user->role !== 'vendor') {
                $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
                $this->redirect('/');
                return;
            }
        }

        // Get vendor info
        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Vendor bilgileriniz bulunamadı.'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        // Get orders for this vendor
        $db = Database::getInstance();
        $orders = $db->fetchAll("
            SELECT DISTINCT o.*, u.name as customer_name, u.email as customer_email
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            JOIN users u ON o.user_id = u.id
            WHERE p.vendor_id = ?
            ORDER BY o.created_at DESC
        ", [$user->id]);

        // Get order statistics
        $stats = $db->fetch("
            SELECT 
                COUNT(*) as total_orders,
                SUM(CASE WHEN o.status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                SUM(CASE WHEN o.status = 'processing' THEN 1 ELSE 0 END) as processing_orders,
                SUM(CASE WHEN o.status = 'shipped' THEN 1 ELSE 0 END) as shipped_orders,
                SUM(CASE WHEN o.status = 'completed' THEN 1 ELSE 0 END) as completed_orders
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ?
        ", [$user->id]);

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'orders' => $orders,
                'stats' => $stats
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $this->render('vendor/orders', [
            'title' => 'Sipariş Yönetimi',
            'vendor' => $vendor,
            'orders' => $orders,
            'stats' => $stats
        ]);
    }

    public function showOrder($id)
    {
        // Check if user is vendor
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        // Get order details
        $db = Database::getInstance();
        $order = $db->fetch("
            SELECT DISTINCT o.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            JOIN users u ON o.user_id = u.id
            WHERE o.id = ? AND p.vendor_id = ?
        ", [$id, $user->id]);

        if (!$order) {
            $this->flash('error', 'Sipariş bulunamadı.');
            $this->redirect('/vendor/orders');
            return;
        }

        // Get order items for this vendor
        $orderItems = $db->fetchAll("
            SELECT oi.*, p.title as product_name, p.price as product_price
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ? AND p.vendor_id = ?
        ", [$id, $user->id]);

        $this->render('vendor/order-detail', [
            'title' => 'Sipariş Detayı #' . $id,
            'order' => $order,
            'orderItems' => $orderItems
        ]);
    }

    public function updateOrderStatus($id)
    {
        // Check if user is vendor
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        $data = $_POST;
        $newStatus = $data['status'] ?? '';

        // Validate status
        $validStatuses = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];
        if (!in_array($newStatus, $validStatuses)) {
            $this->flash('error', 'Geçersiz sipariş durumu.');
            $this->redirect('/vendor/orders/' . $id);
            return;
        }

        // Check if order belongs to this vendor
        $db = Database::getInstance();
        $order = $db->fetch("
            SELECT DISTINCT o.*
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE o.id = ? AND p.vendor_id = ?
        ", [$id, $user->id]);

        if (!$order) {
            $this->flash('error', 'Sipariş bulunamadı.');
            $this->redirect('/vendor/orders');
            return;
        }

        // Update order status
        $result = $db->execute("
            UPDATE orders SET 
                status = ?, 
                updated_at = datetime('now')
            WHERE id = ?
        ", [$newStatus, $id]);

        if ($result) {
            $this->flash('success', 'Sipariş durumu başarıyla güncellendi.');
        } else {
            $this->flash('error', 'Sipariş durumu güncellenirken bir hata oluştu.');
        }

        $this->redirect('/vendor/orders/' . $id);
    }

    public function finance()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check if user is vendor
        if ($isJsonRequest) {
            // Token-based authentication for mobile
            $getAllHeaders = function() {
                $headers = [];
                if (function_exists('getallheaders')) {
                    $allHeaders = getallheaders();
                    foreach ($allHeaders as $key => $value) {
                        $headers[strtolower($key)] = $value;
                    }
                    return $headers;
                }
                foreach ($_SERVER as $name => $value) {
                    if (substr($name, 0, 5) == 'HTTP_') {
                        $headerName = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
                        $headers[strtolower($headerName)] = $value;
                    }
                }
                return $headers;
            };
            
            $headers = $getAllHeaders();
            $authHeader = $headers['authorization'] ?? '';
            
            if (empty($authHeader)) {
                $authHeader = $_SERVER['HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['Authorization']
                           ?? '';
            }
            
            $token = null;
            
            if (!empty($authHeader) && preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = trim($matches[1]);
            }
            
            $tokenFromQuery = $_GET['token'] ?? '';
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = trim($tokenFromQuery);
            }
            
            if (!empty($token)) {
                $db = Database::getInstance();
                $userData = $db->fetch("SELECT * FROM users WHERE api_token = ?", [$token]);
                
                if ($userData) {
                    $userRoleFromDb = isset($userData['role']) ? trim(strtolower($userData['role'])) : null;
                    if ($userRoleFromDb !== 'vendor') {
                        header('Content-Type: application/json');
                        http_response_code(403);
                        echo json_encode(['success' => false, 'message' => 'Yetki yok. Vendor rolü gerekli.'], JSON_UNESCAPED_UNICODE);
                        exit;
                    }
                    $user = new \App\Models\User($userData);
                    $user->role = $userRoleFromDb;
                } else {
                    header('Content-Type: application/json');
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Geçersiz token'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } else {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Giriş yapmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            if (!$this->requireAuth()) {
                return;
            }

            $user = \Core\Auth::user();
            if ($user->role !== 'vendor') {
                $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
                $this->redirect('/');
                return;
            }
        }

        // Get vendor info
        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Vendor bilgileriniz bulunamadı.'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $db = Database::getInstance();
        
        // Get financial statistics
        $stats = $db->fetch("
            SELECT 
                SUM(oi.total) as total_revenue,
                SUM(CASE WHEN o.status = 'completed' THEN oi.total ELSE 0 END) as completed_revenue,
                SUM(CASE WHEN o.status = 'pending' THEN oi.total ELSE 0 END) as pending_revenue,
                SUM(CASE WHEN o.status = 'processing' THEN oi.total ELSE 0 END) as processing_revenue,
                COUNT(DISTINCT o.id) as total_orders,
                COUNT(DISTINCT CASE WHEN o.status = 'completed' THEN o.id END) as completed_orders
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ?
        ", [$user->id]);

        // Calculate commission
        $commissionRate = $vendor['commission_rate'] ?? 0.10;
        $totalCommission = ($stats['completed_revenue'] ?? 0) * $commissionRate;
        $netRevenue = ($stats['completed_revenue'] ?? 0) - $totalCommission;

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'total_revenue' => (float)($stats['total_revenue'] ?? 0),
                'completed_revenue' => (float)($stats['completed_revenue'] ?? 0),
                'pending_revenue' => (float)($stats['pending_revenue'] ?? 0),
                'processing_revenue' => (float)($stats['processing_revenue'] ?? 0),
                'total_orders' => (int)($stats['total_orders'] ?? 0),
                'completed_orders' => (int)($stats['completed_orders'] ?? 0),
                'commission_rate' => (float)$commissionRate,
                'total_commission' => (float)$totalCommission,
                'net_revenue' => (float)$netRevenue,
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Get recent completed orders for payment history
        $recentOrders = $db->fetchAll("
            SELECT DISTINCT o.*, u.name as customer_name
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            JOIN users u ON o.user_id = u.id
            WHERE p.vendor_id = ? AND o.status = 'completed'
            ORDER BY o.created_at DESC
            LIMIT 10
        ", [$user->id]);

        // Get monthly revenue data for chart
        $monthlyData = $db->fetchAll("
            SELECT 
                strftime('%Y-%m', o.created_at) as month,
                SUM(oi.total) as revenue,
                SUM((oi.total) * ?) as commission
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? AND o.status = 'completed' AND o.created_at >= date('now', '-12 months')
            GROUP BY strftime('%Y-%m', o.created_at)
            ORDER BY month ASC
        ", [$commissionRate, $user->id]);

        $this->render('vendor/finance', [
            'title' => 'Finansal Yönetim',
            'vendor' => $vendor,
            'stats' => $stats,
            'commissionRate' => $commissionRate,
            'totalCommission' => $totalCommission,
            'netRevenue' => $netRevenue,
            'recentOrders' => $recentOrders,
            'monthlyData' => $monthlyData
        ]);
    }

    public function exportFinance()
    {
        // Check if user is vendor
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        $db = Database::getInstance();
        
        // Get financial data for export
        $orders = $db->fetchAll("
            SELECT DISTINCT 
                o.id as order_id,
                o.created_at as order_date,
                o.status,
                u.name as customer_name,
                SUM(oi.total) as order_total,
                SUM((oi.total) * ?) as commission_amount,
                SUM((oi.total) * (1 - ?)) as net_amount
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            JOIN users u ON o.user_id = u.id
            WHERE p.vendor_id = ? AND o.status = 'completed'
            GROUP BY o.id
            ORDER BY o.created_at DESC
        ", [$vendor['commission_rate'] ?? 0.10, $vendor['commission_rate'] ?? 0.10, $user->id]);

        // Generate CSV
        $filename = 'vendor_finance_' . date('Y-m-d') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        
        // CSV headers
        fputcsv($output, [
            'Sipariş No',
            'Tarih',
            'Durum',
            'Müşteri',
            'Toplam Tutar',
            'Komisyon',
            'Net Tutar'
        ]);

        // CSV data
        foreach ($orders as $order) {
            fputcsv($output, [
                $order['order_id'],
                date('d.m.Y', strtotime($order['order_date'])),
                $order['status'],
                $order['customer_name'],
                number_format($order['order_total'], 2),
                number_format($order['commission_amount'], 2),
                number_format($order['net_amount'], 2)
            ]);
        }

        fclose($output);
        exit;
    }

    public function reports()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check if user is vendor
        if ($isJsonRequest) {
            // Token-based authentication for mobile
            $getAllHeaders = function() {
                $headers = [];
                if (function_exists('getallheaders')) {
                    $allHeaders = getallheaders();
                    foreach ($allHeaders as $key => $value) {
                        $headers[strtolower($key)] = $value;
                    }
                    return $headers;
                }
                foreach ($_SERVER as $name => $value) {
                    if (substr($name, 0, 5) == 'HTTP_') {
                        $headerName = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
                        $headers[strtolower($headerName)] = $value;
                    }
                }
                return $headers;
            };
            
            $headers = $getAllHeaders();
            $authHeader = $headers['authorization'] ?? '';
            
            if (empty($authHeader)) {
                $authHeader = $_SERVER['HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['Authorization']
                           ?? '';
            }
            
            $token = null;
            
            if (!empty($authHeader) && preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = trim($matches[1]);
            }
            
            $tokenFromQuery = $_GET['token'] ?? '';
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = trim($tokenFromQuery);
            }
            
            if (!empty($token)) {
                $db = Database::getInstance();
                $userData = $db->fetch("SELECT * FROM users WHERE api_token = ?", [$token]);
                
                if ($userData) {
                    $userRoleFromDb = isset($userData['role']) ? trim(strtolower($userData['role'])) : null;
                    if ($userRoleFromDb !== 'vendor') {
                        header('Content-Type: application/json');
                        http_response_code(403);
                        echo json_encode(['success' => false, 'message' => 'Yetki yok. Vendor rolü gerekli.'], JSON_UNESCAPED_UNICODE);
                        exit;
                    }
                    $user = new \App\Models\User($userData);
                    $user->role = $userRoleFromDb;
                } else {
                    header('Content-Type: application/json');
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Geçersiz token'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } else {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Giriş yapmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            if (!$this->requireAuth()) {
                return;
            }

            $user = \Core\Auth::user();
            if ($user->role !== 'vendor') {
                $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
                $this->redirect('/');
                return;
            }
        }

        // Get vendor info
        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Vendor bilgileriniz bulunamadı.'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $db = Database::getInstance();
        
        // Get date range from request
        $startDate = $_GET['start_date'] ?? date('Y-m-01'); // First day of current month
        $endDate = $_GET['end_date'] ?? date('Y-m-d'); // Today
        
        // Top selling products
        $topProducts = $db->fetchAll("
            SELECT 
                p.id,
                p.title,
                p.price,
                SUM(oi.qty) as total_sold,
                SUM(oi.total) as total_revenue,
                COUNT(DISTINCT o.id) as order_count
            FROM products p
            JOIN order_items oi ON p.id = oi.product_id
            JOIN orders o ON oi.order_id = o.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY p.id
            ORDER BY total_sold DESC
            LIMIT 10
        ", [$user->id, $startDate, $endDate]);

        // Customer analysis
        $customerStats = $db->fetchAll("
            SELECT 
                u.id,
                u.name,
                u.email,
                COUNT(DISTINCT o.id) as order_count,
                SUM(oi.total) as total_spent,
                MAX(o.created_at) as last_order_date
            FROM users u
            JOIN orders o ON u.id = o.user_id
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY u.id
            ORDER BY total_spent DESC
            LIMIT 10
        ", [$user->id, $startDate, $endDate]);

        // Overall statistics
        $overallStats = $db->fetch("
            SELECT 
                COUNT(DISTINCT o.id) as total_orders,
                SUM(oi.qty) as total_items_sold,
                SUM(oi.total) as total_revenue,
                AVG(oi.total) as avg_order_value,
                COUNT(DISTINCT o.user_id) as unique_customers
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND DATE(o.created_at) BETWEEN ? AND ?
        ", [$user->id, $startDate, $endDate]);

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'top_products' => $topProducts,
                'customer_stats' => $customerStats,
                'overall_stats' => $overallStats
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Sales by category
        $categoryStats = $db->fetchAll("
            SELECT 
                c.name as category_name,
                COUNT(DISTINCT o.id) as order_count,
                SUM(oi.qty) as total_quantity,
                SUM(oi.total) as total_revenue
            FROM categories c
            JOIN products p ON c.id = p.category_id
            JOIN order_items oi ON p.id = oi.product_id
            JOIN orders o ON oi.order_id = o.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY c.id
            ORDER BY total_revenue DESC
        ", [$user->id, $startDate, $endDate]);

        // Daily sales data for chart
        $dailySales = $db->fetchAll("
            SELECT 
                DATE(o.created_at) as sale_date,
                COUNT(DISTINCT o.id) as order_count,
                SUM(oi.total) as daily_revenue
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE p.vendor_id = ? 
                AND o.status = 'completed'
                AND DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY DATE(o.created_at)
            ORDER BY sale_date ASC
        ", [$user->id, $startDate, $endDate]);

        $this->render('vendor/reports', [
            'title' => 'Raporlar & Analitik',
            'vendor' => $vendor,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'topProducts' => $topProducts,
            'customerStats' => $customerStats,
            'categoryStats' => $categoryStats,
            'dailySales' => $dailySales,
            'overallStats' => $overallStats
        ]);
    }

    public function salesReport()
    {
        // Check if user is vendor
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        $db = Database::getInstance();
        
        // Get date range from request
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        
        // Get detailed sales data
        $salesData = $db->fetchAll("
            SELECT 
                o.id as order_id,
                o.created_at as order_date,
                o.status,
                u.name as customer_name,
                u.email as customer_email,
                p.title as product_name,
                p.price as product_price,
                oi.qty,
                (oi.total) as line_total,
                c.name as category_name
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            JOIN users u ON o.user_id = u.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.vendor_id = ? 
                AND DATE(o.created_at) BETWEEN ? AND ?
            ORDER BY o.created_at DESC
        ", [$user->id, $startDate, $endDate]);

        // Generate CSV
        $filename = 'sales_report_' . $startDate . '_to_' . $endDate . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        
        // CSV headers
        fputcsv($output, [
            'Sipariş No',
            'Tarih',
            'Durum',
            'Müşteri',
            'E-posta',
            'Ürün',
            'Kategori',
            'Birim Fiyat',
            'Miktar',
            'Toplam'
        ]);

        // CSV data
        foreach ($salesData as $sale) {
            fputcsv($output, [
                $sale['order_id'],
                date('d.m.Y H:i', strtotime($sale['order_date'])),
                $sale['status'],
                $sale['customer_name'],
                $sale['customer_email'],
                $sale['product_name'],
                $sale['category_name'],
                number_format($sale['product_price'], 2),
                $sale['quantity'],
                number_format($sale['line_total'], 2)
            ]);
        }

        fclose($output);
        exit;
    }

    public function settings()
    {
        // Check if user is vendor
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        // Get vendor info
        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $this->render('vendor/settings', [
            'title' => 'Mağaza Ayarları',
            'vendor' => $vendor
        ]);
    }

    public function updateSettings()
    {
        // Check if user is vendor
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        $data = $_POST;
        
        // Validate required fields
        $requiredFields = ['shop_name', 'description', 'tax_no', 'iban'];
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                $this->flash('error', ucfirst($field) . ' alanı zorunludur.');
                $this->redirect('/vendor/settings');
                return;
            }
        }

        // Validate IBAN format (basic validation)
        $iban = str_replace(' ', '', strtoupper($data['iban']));
        if (!preg_match('/^TR[0-9]{22}$/', $iban)) {
            $this->flash('error', 'Geçersiz IBAN formatı.');
            $this->redirect('/vendor/settings');
            return;
        }

        // Validate tax number (basic validation)
        if (!preg_match('/^[0-9]{10}$/', $data['tax_no'])) {
            $this->flash('error', 'Vergi numarası 10 haneli olmalıdır.');
            $this->redirect('/vendor/settings');
            return;
        }

        $db = Database::getInstance();
        
        // Update vendor settings
        $result = $db->execute("
            UPDATE vendors SET 
                shop_name = ?,
                description = ?,
                tax_no = ?,
                iban = ?,
                phone = ?,
                address = ?,
                city = ?,
                postal_code = ?,
                updated_at = datetime('now')
            WHERE user_id = ?
        ", [
            $data['shop_name'],
            $data['description'],
            $data['tax_no'],
            $iban,
            $data['phone'] ?? null,
            $data['address'] ?? null,
            $data['city'] ?? null,
            $data['postal_code'] ?? null,
            $user->id
        ]);

        if ($result) {
            $this->flash('success', 'Mağaza ayarları başarıyla güncellendi.');
        } else {
            $this->flash('error', 'Mağaza ayarları güncellenirken bir hata oluştu.');
        }

        $this->redirect('/vendor/settings');
    }

    public function notifications()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check if user is vendor
        if ($isJsonRequest) {
            // Token-based authentication for mobile
            $getAllHeaders = function() {
                $headers = [];
                if (function_exists('getallheaders')) {
                    $allHeaders = getallheaders();
                    foreach ($allHeaders as $key => $value) {
                        $headers[strtolower($key)] = $value;
                    }
                    return $headers;
                }
                foreach ($_SERVER as $name => $value) {
                    if (substr($name, 0, 5) == 'HTTP_') {
                        $headerName = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
                        $headers[strtolower($headerName)] = $value;
                    }
                }
                return $headers;
            };
            
            $headers = $getAllHeaders();
            $authHeader = $headers['authorization'] ?? '';
            
            if (empty($authHeader)) {
                $authHeader = $_SERVER['HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['Authorization']
                           ?? '';
            }
            
            $token = null;
            
            if (!empty($authHeader) && preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = trim($matches[1]);
            }
            
            $tokenFromQuery = $_GET['token'] ?? '';
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = trim($tokenFromQuery);
            }
            
            if (!empty($token)) {
                $db = Database::getInstance();
                $userData = $db->fetch("SELECT * FROM users WHERE api_token = ?", [$token]);
                
                if ($userData) {
                    $userRoleFromDb = isset($userData['role']) ? trim(strtolower($userData['role'])) : null;
                    if ($userRoleFromDb !== 'vendor') {
                        header('Content-Type: application/json');
                        http_response_code(403);
                        echo json_encode(['success' => false, 'message' => 'Yetki yok. Vendor rolü gerekli.'], JSON_UNESCAPED_UNICODE);
                        exit;
                    }
                    $user = new \App\Models\User($userData);
                    $user->role = $userRoleFromDb;
                } else {
                    header('Content-Type: application/json');
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Geçersiz token'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } else {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Giriş yapmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            if (!$this->requireAuth()) {
                return;
            }

            $user = \Core\Auth::user();
            if ($user->role !== 'vendor') {
                $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
                $this->redirect('/');
                return;
            }
        }

        // Get vendor info
        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Vendor bilgileriniz bulunamadı.'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $db = Database::getInstance();
        
        // Get notifications for this vendor
        $notifications = $db->fetchAll("
            SELECT n.*
            FROM notifications n
            WHERE n.user_id = ? OR n.user_id IS NULL
            ORDER BY n.created_at DESC
            LIMIT 50
        ", [$user->id]);

        // Get recent orders for notifications
        $recentOrders = $db->fetchAll("
            SELECT DISTINCT o.*, u.name as customer_name
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            JOIN users u ON o.user_id = u.id
            WHERE p.vendor_id = ? 
                AND o.created_at >= datetime('now', '-7 days')
            ORDER BY o.created_at DESC
            LIMIT 10
        ", [$user->id]);

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'notifications' => $notifications,
                'recent_orders' => $recentOrders
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Get low stock products
        $lowStockProducts = $db->fetchAll("
            SELECT p.*
            FROM products p
            WHERE p.vendor_id = ? 
                AND p.stock <= 5
                AND p.is_active = 1
            ORDER BY p.stock ASC
        ", [$user->id]);

        // Mark notifications as read
        $db->execute("
            UPDATE notifications 
            SET is_read = 1 
            WHERE user_id = ? AND is_read = 0
        ", [$user->id]);

        $this->render('vendor/notifications', [
            'title' => 'Bildirimler',
            'vendor' => $vendor,
            'notifications' => $notifications,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts
        ]);
    }

    // BRAND MANAGEMENT
    public function brands()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        // Get vendor's brands with product count
        $db = Database::getInstance();
        $brands = $db->fetchAll("
            SELECT b.*, COUNT(p.id) as product_count
            FROM brands b
            LEFT JOIN products p ON b.id = p.brand_id
            WHERE b.vendor_id = ?
            GROUP BY b.id
            ORDER BY b.name
        ", [$vendor['id']]);

        $this->render('vendor/brands', [
            'title' => 'Markalarım',
            'vendor' => $vendor,
            'brands' => $brands
        ]);
    }

    public function createBrand()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $this->render('vendor/create-brand', [
            'title' => 'Yeni Marka Ekle',
            'vendor' => $vendor
        ]);
    }

    public function storeBrand()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $data = $_POST;

        // Validate
        if (empty($data['name'])) {
            $this->flash('error', 'Marka adı zorunludur.');
            $this->redirect('/vendor/brands/create');
            return;
        }

        // Generate slug
        $slug = $this->generateSlug($data['name']);
        
        // Check if slug exists
        $db = Database::getInstance();
        $existing = $db->fetch("SELECT id FROM brands WHERE slug = ?", [$slug]);
        if ($existing) {
            $slug = $slug . '-' . time();
        }

        // Insert brand
        $brandId = $db->insert('brands', [
            'vendor_id' => $vendor['id'],
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'website' => $data['website'] ?? null,
            'approval_status' => 'approved',
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // Check if AJAX request
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            if ($brandId) {
                echo json_encode(['success' => true, 'brand_id' => $brandId, 'message' => 'Marka başarıyla eklendi.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Marka eklenirken hata oluştu.']);
            }
            exit;
        }

        if ($brandId) {
            $this->flash('success', 'Marka başarıyla eklendi.');
            $this->redirect('/vendor/brands');
        } else {
            $this->flash('error', 'Marka eklenirken hata oluştu.');
            $this->redirect('/vendor/brands/create');
        }
    }

    public function editBrand($id)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $db = Database::getInstance();
        $brand = $db->fetch(
            "SELECT * FROM brands WHERE id = ? AND vendor_id = ?",
            [$id, $vendor['id']]
        );

        if (!$brand) {
            $this->flash('error', 'Marka bulunamadı.');
            $this->redirect('/vendor/brands');
            return;
        }

        $this->render('vendor/edit-brand', [
            'title' => 'Marka Düzenle',
            'vendor' => $vendor,
            'brand' => $brand
        ]);
    }

    public function updateBrand($id)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $db = Database::getInstance();
        $brand = $db->fetch(
            "SELECT * FROM brands WHERE id = ? AND vendor_id = ?",
            [$id, $vendor['id']]
        );

        if (!$brand) {
            $this->flash('error', 'Marka bulunamadı.');
            $this->redirect('/vendor/brands');
            return;
        }

        $data = $_POST;

        // Validate
        if (empty($data['name'])) {
            $this->flash('error', 'Marka adı zorunludur.');
            $this->redirect('/vendor/brands/edit/' . $id);
            return;
        }

        // Update brand
        $updated = $db->update('brands', [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'website' => $data['website'] ?? null,
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ? AND vendor_id = ?', [$id, $vendor['id']]);

        if ($updated) {
            $this->flash('success', 'Marka başarıyla güncellendi.');
        } else {
            $this->flash('error', 'Marka güncellenirken hata oluştu.');
        }

        $this->redirect('/vendor/brands');
    }

    public function deleteBrand($id)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $user = \Core\Auth::user();
        if ($user->role !== 'vendor') {
            $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor.');
            $this->redirect('/');
            return;
        }

        $vendor = $this->getVendorInfo($user->id);
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $db = Database::getInstance();
        
        // Check if brand belongs to vendor
        $brand = $db->fetch(
            "SELECT * FROM brands WHERE id = ? AND vendor_id = ?",
            [$id, $vendor['id']]
        );

        if (!$brand) {
            $this->flash('error', 'Marka bulunamadı.');
            $this->redirect('/vendor/brands');
            return;
        }

        // Check if brand is used in products
        $usedInProducts = $db->fetch(
            "SELECT COUNT(*) as count FROM products WHERE brand_id = ?",
            [$id]
        );

        if ($usedInProducts['count'] > 0) {
            $this->flash('error', 'Bu marka ürünlerde kullanılıyor. Önce ürünleri güncelleyin.');
            $this->redirect('/vendor/brands');
            return;
        }

        // Delete brand
        $deleted = $db->delete('brands', 'id = ? AND vendor_id = ?', [$id, $vendor['id']]);

        if ($deleted) {
            $this->flash('success', 'Marka başarıyla silindi.');
        } else {
            $this->flash('error', 'Marka silinirken hata oluştu.');
        }

        $this->redirect('/vendor/brands');
    }
}
