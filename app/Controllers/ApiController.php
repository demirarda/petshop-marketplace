<?php

namespace App\Controllers;

use App\Controllers\Controller;
use Core\Database;
use Core\Auth;
use Core\CSRF;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Vendor;
use App\Models\Vet;
use App\Models\Appointment;

class ApiController extends Controller
{
    protected $user;
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = Database::getInstance();
        
        // API için CORS headers
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        
        // OPTIONS request için
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }
    }

    /**
     * API Authentication Middleware
     */
    protected function authenticate()
    {
        $token = $this->getBearerToken();
        
        if (!$token) {
            $this->jsonResponse(['error' => 'Token gerekli'], 401);
            return false;
        }

        $user = $this->getUserFromToken($token);
        
        if (!$user) {
            $this->jsonResponse(['error' => 'Geçersiz token'], 401);
            return false;
        }

        $this->user = $user;
        return true;
    }

    /**
     * Bearer token'ı header'dan al
     */
    private function getBearerToken()
    {
        $headers = getallheaders();
        if (isset($headers['Authorization'])) {
            if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
                return $matches[1];
            }
        }
        
        // Fallback: $_SERVER'dan al
        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            if (preg_match('/Bearer\s(\S+)/', $_SERVER['HTTP_AUTHORIZATION'], $matches)) {
                return $matches[1];
            }
        }
        
        return null;
    }

    /**
     * Token'dan user bilgisi al
     */
    private function getUserFromToken($token)
    {
        $userData = $this->db->fetch(
            "SELECT * FROM users WHERE api_token = ? AND api_token_expires > ?",
            [$token, date('Y-m-d H:i:s')]
        );

        return $userData ? new User($userData) : null;
    }

    /**
     * JSON Response Helper
     */
    protected function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit();
    }

    /**
     * API Success Response
     */
    protected function success($data = [], $message = 'Başarılı')
    {
        $this->jsonResponse([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    /**
     * API Error Response
     */
    protected function error($message = 'Hata oluştu', $statusCode = 400)
    {
        $this->jsonResponse([
            'success' => false,
            'message' => $message
        ], $statusCode);
    }

    // ===========================================
    // AUTHENTICATION ENDPOINTS
    // ===========================================

    /**
     * POST /api/auth/login
     */
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->error('Sadece POST metodu desteklenir', 405);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['email']) || !isset($input['password'])) {
            $this->error('Email ve şifre gerekli');
        }

        $userData = $this->db->fetch("SELECT * FROM users WHERE email = ?", [$input['email']]);
        
        if (!$userData || !password_verify($input['password'], $userData['password_hash'])) {
            $this->error('Geçersiz email veya şifre', 401);
        }

        $user = new User($userData);

        // API Token oluştur
        $apiToken = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+30 days'));

        $this->db->update('users', [
            'api_token' => $apiToken,
            'api_token_expires' => $expiresAt,
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$user->id]);

        $this->success([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'avatar' => $user->avatar
            ],
            'token' => $apiToken,
            'expires_at' => $expiresAt
        ], 'Giriş başarılı');
    }

    /**
     * POST /api/auth/register
     */
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->error('Sadece POST metodu desteklenir', 405);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        
        $required = ['name', 'email', 'password', 'phone'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || empty($input[$field])) {
                $this->error("$field alanı gerekli");
            }
        }

        // Email kontrolü
        $existingUser = $this->db->fetch("SELECT id FROM users WHERE email = ?", [$input['email']]);
        if ($existingUser) {
            $this->error('Bu email adresi zaten kullanılıyor', 409);
        }

        // Şifre hash'le
        $passwordHash = password_hash($input['password'], PASSWORD_DEFAULT);

        // Slug oluştur
        $slug = $this->generateSlug($input['name']);

        // Kullanıcı oluştur
        $userId = $this->db->insert('users', [
            'name' => $input['name'],
            'email' => $input['email'],
            'password_hash' => $passwordHash,
            'phone' => $input['phone'],
            'role' => $input['role'] ?? 'customer',
            'slug' => $slug,
            'email_verified_at' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // API Token oluştur
        $apiToken = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+30 days'));

        $this->db->update('users', [
            'api_token' => $apiToken,
            'api_token_expires' => $expiresAt
        ], 'id = ?', [$userId]);

        $this->success([
            'user' => [
                'id' => $userId,
                'name' => $input['name'],
                'email' => $input['email'],
                'role' => $input['role'] ?? 'customer'
            ],
            'token' => $apiToken,
            'expires_at' => $expiresAt
        ], 'Kayıt başarılı');
    }

    /**
     * POST /api/auth/logout
     */
    public function logout()
    {
        if (!$this->authenticate()) return;

        // Token'ı geçersiz kıl
        $this->db->update('users', [
            'api_token' => null,
            'api_token_expires' => null
        ], 'id = ?', [$this->user->id]);

        $this->success([], 'Çıkış başarılı');
    }

    /**
     * GET /api/auth/me
     */
    public function me()
    {
        if (!$this->authenticate()) return;

        $this->success([
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
                'role' => $this->user->role,
                'avatar' => $this->user->avatar,
                'created_at' => $this->user->created_at
            ]
        ]);
    }

    // ===========================================
    // PRODUCTS ENDPOINTS
    // ===========================================

    /**
     * GET /api/products
     */
    public function products()
    {
        $page = $_GET['page'] ?? 1;
        $limit = $_GET['limit'] ?? 20;
        $category = $_GET['category'] ?? null;
        $brand = $_GET['brand'] ?? null;
        $search = $_GET['search'] ?? null;
        $minPrice = $_GET['min_price'] ?? null;
        $maxPrice = $_GET['max_price'] ?? null;
        $sort = $_GET['sort'] ?? 'newest';

        $offset = ($page - 1) * $limit;

        $sql = "SELECT p.*, c.name as category_name, b.name as brand_name, v.shop_name as vendor_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN vendors v ON p.vendor_id = v.id
                WHERE p.is_active = 1";

        $params = [];

        if ($category) {
            $sql .= " AND p.category_id = ?";
            $params[] = $category;
        }

        if ($brand) {
            $sql .= " AND p.brand_id = ?";
            $params[] = $brand;
        }

        if ($search) {
            $sql .= " AND (p.title LIKE ? OR p.description LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        if ($minPrice) {
            $sql .= " AND p.price >= ?";
            $params[] = $minPrice;
        }

        if ($maxPrice) {
            $sql .= " AND p.price <= ?";
            $params[] = $maxPrice;
        }

        // Sorting
        switch ($sort) {
            case 'price_low':
                $sql .= " ORDER BY p.price ASC";
                break;
            case 'price_high':
                $sql .= " ORDER BY p.price DESC";
                break;
            case 'name':
                $sql .= " ORDER BY p.title ASC";
                break;
            case 'newest':
            default:
                $sql .= " ORDER BY p.created_at DESC";
                break;
        }

        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        $products = $this->db->fetchAll($sql, $params);

        // Her ürün için görselleri ekle
        $config = require __DIR__ . '/../../config/app.php';
        $baseUrl = $config['asset_url'] ?? 'http://localhost:8000';
        
        foreach ($products as &$product) {
            $images = $this->db->fetchAll(
                "SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC",
                [$product['id']]
            );
            
            // Görseller için tam URL oluştur
            $product['images'] = array_map(function($img) use ($baseUrl) {
                $img['url'] = strpos($img['path'], 'http') === 0 
                    ? $img['path'] 
                    : rtrim($baseUrl, '/') . '/uploads/products/' . $img['path'];
                return $img;
            }, $images);
            
            // Main image için tam URL
            if (!empty($images)) {
                $mainImagePath = $images[0]['path'];
                $product['main_image'] = strpos($mainImagePath, 'http') === 0 
                    ? $mainImagePath 
                    : rtrim($baseUrl, '/') . '/uploads/products/' . $mainImagePath;
            } else {
                $product['main_image'] = null;
            }
        }

        // Toplam sayı
        $countSql = str_replace("SELECT p.*, c.name as category_name, b.name as brand_name, v.shop_name as vendor_name", "SELECT COUNT(*) as count", $sql);
        $countSql = preg_replace('/LIMIT \? OFFSET \?/', '', $countSql);
        $total = $this->db->fetch($countSql, array_slice($params, 0, -2))['count'];

        $this->success([
            'products' => $products,
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$limit,
                'total' => (int)$total,
                'total_pages' => ceil($total / $limit)
            ]
        ]);
    }

    /**
     * GET /api/products/{id}
     */
    public function productDetail($id)
    {
        $product = $this->db->fetch(
            "SELECT p.*, c.name as category_name, b.name as brand_name, v.shop_name as vendor_name
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN brands b ON p.brand_id = b.id
             LEFT JOIN vendors v ON p.vendor_id = v.id
             WHERE p.id = ? AND p.is_active = 1",
            [$id]
        );

        if (!$product) {
            $this->error('Ürün bulunamadı', 404);
        }

        // Görselleri ekle ve tam URL oluştur
        $config = require __DIR__ . '/../../config/app.php';
        $baseUrl = $config['asset_url'] ?? 'http://localhost:8000';
        
        $images = $this->db->fetchAll(
            "SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC",
            [$id]
        );
        
        // Görseller için tam URL oluştur
        $product['images'] = array_map(function($img) use ($baseUrl) {
            $img['url'] = strpos($img['path'], 'http') === 0 
                ? $img['path'] 
                : rtrim($baseUrl, '/') . '/uploads/products/' . $img['path'];
            return $img;
        }, $images);
        
        // Main image için tam URL
        if (!empty($images)) {
            $mainImagePath = $images[0]['path'];
            $product['main_image'] = strpos($mainImagePath, 'http') === 0 
                ? $mainImagePath 
                : rtrim($baseUrl, '/') . '/uploads/products/' . $mainImagePath;
        } else {
            $product['main_image'] = null;
        }

        // Benzer ürünler
        $similarProducts = $this->db->fetchAll(
            "SELECT p.*, pi.path as main_image
             FROM products p
             LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.sort_order = 0
             WHERE p.category_id = ? AND p.id != ? AND p.is_active = 1
             ORDER BY RANDOM()
             LIMIT 4",
            [$product['category_id'], $id]
        );
        
        // Benzer ürünler için görsel URL'lerini tamamla
        foreach ($similarProducts as &$similar) {
            if ($similar['main_image']) {
                $similar['main_image'] = strpos($similar['main_image'], 'http') === 0 
                    ? $similar['main_image'] 
                    : rtrim($baseUrl, '/') . '/uploads/products/' . $similar['main_image'];
            }
        }

        $product['similar_products'] = $similarProducts;

        $this->success(['product' => $product]);
    }

    /**
     * GET /api/categories
     */
    public function categories()
    {
        $categories = $this->db->fetchAll(
            "SELECT c.*, COUNT(p.id) as product_count
             FROM categories c
             LEFT JOIN products p ON c.id = p.category_id AND p.is_active = 1
             GROUP BY c.id
             ORDER BY c.name ASC"
        );

        // Hiyerarşik yapı oluştur
        $hierarchy = [];
        foreach ($categories as $category) {
            if ($category['parent_id'] == null) {
                $hierarchy[] = $category;
            } else {
                // Alt kategoriyi parent'a ekle
                foreach ($hierarchy as &$parent) {
                    if ($parent['id'] == $category['parent_id']) {
                        if (!isset($parent['subcategories'])) {
                            $parent['subcategories'] = [];
                        }
                        $parent['subcategories'][] = $category;
                        break;
                    }
                }
            }
        }

        $this->success(['categories' => $hierarchy]);
    }

    /**
     * GET /api/brands
     */
    public function brands()
    {
        $brands = $this->db->fetchAll(
            "SELECT b.*, COUNT(p.id) as product_count
             FROM brands b
             LEFT JOIN products p ON b.id = p.brand_id AND p.is_active = 1
             WHERE b.is_active = 1
             GROUP BY b.id
             ORDER BY b.name ASC"
        );

        $this->success(['brands' => $brands]);
    }

    // ===========================================
    // CART ENDPOINTS
    // ===========================================

    /**
     * GET /api/cart
     */
    public function getCart()
    {
        if (!$this->authenticate()) return;

        $cartItems = $this->db->fetchAll(
            "SELECT ci.*, p.title, p.price, p.stock
             FROM cart_items ci
             JOIN products p ON ci.product_id = p.id
             WHERE ci.user_id = ?",
            [$this->user->id]
        );

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['quantity'] * $item['price'];
        }

        $this->success([
            'items' => $cartItems,
            'total' => $total,
            'item_count' => count($cartItems)
        ]);
    }

    /**
     * POST /api/cart/add
     */
    public function addToCart()
    {
        if (!$this->authenticate()) return;

        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['product_id']) || !isset($input['quantity'])) {
            $this->error('product_id ve quantity gerekli');
        }

        $product = Product::find($input['product_id']);
        if (!$product || !$product->is_active) {
            $this->error('Ürün bulunamadı', 404);
        }

        if ($product->stock < $input['quantity']) {
            $this->error('Yeterli stok yok');
        }

        // Mevcut sepet öğesini kontrol et
        $existingItem = $this->db->fetch(
            "SELECT * FROM cart_items WHERE user_id = ? AND product_id = ?",
            [$this->user->id, $input['product_id']]
        );

        if ($existingItem) {
            // Miktarı güncelle
            $newQuantity = $existingItem['quantity'] + $input['quantity'];
            if ($newQuantity > $product->stock) {
                $this->error('Yeterli stok yok');
            }

            $this->db->update('cart_items', [
                'quantity' => $newQuantity,
                'updated_at' => date('Y-m-d H:i:s')
            ], 'id = ?', [$existingItem['id']]);
        } else {
            // Yeni öğe ekle
            $this->db->insert('cart_items', [
                'user_id' => $this->user->id,
                'product_id' => $input['product_id'],
                'quantity' => $input['quantity'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }

        $this->success([], 'Ürün sepete eklendi');
    }

    /**
     * PUT /api/cart/update
     */
    public function updateCart()
    {
        if (!$this->authenticate()) return;

        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['item_id']) || !isset($input['quantity'])) {
            $this->error('item_id ve quantity gerekli');
        }

        if ($input['quantity'] <= 0) {
            // Öğeyi sil
            $this->db->delete('cart_items', 'id = ? AND user_id = ?', [$input['item_id'], $this->user->id]);
            $this->success([], 'Ürün sepetten çıkarıldı');
            return;
        }

        // Miktarı güncelle
        $this->db->update('cart_items', [
            'quantity' => $input['quantity'],
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ? AND user_id = ?', [$input['item_id'], $this->user->id]);

        $this->success([], 'Sepet güncellendi');
    }

    /**
     * DELETE /api/cart/remove
     */
    public function removeFromCart()
    {
        if (!$this->authenticate()) return;

        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['item_id'])) {
            $this->error('item_id gerekli');
        }

        $this->db->delete('cart_items', 'id = ? AND user_id = ?', [$input['item_id'], $this->user->id]);

        $this->success([], 'Ürün sepetten çıkarıldı');
    }

    /**
     * DELETE /api/cart/clear
     */
    public function clearCart()
    {
        if (!$this->authenticate()) return;

        $this->db->delete('cart_items', 'user_id = ?', [$this->user->id]);

        $this->success([], 'Sepet temizlendi');
    }

    // ===========================================
    // ORDERS ENDPOINTS
    // ===========================================

    /**
     * GET /api/orders
     */
    public function orders()
    {
        if (!$this->authenticate()) return;

        $orders = $this->db->fetchAll(
            "SELECT o.*, COUNT(oi.id) as item_count
             FROM orders o
             LEFT JOIN order_items oi ON o.id = oi.order_id
             WHERE o.user_id = ?
             GROUP BY o.id
             ORDER BY o.created_at DESC",
            [$this->user->id]
        );

        $this->success(['orders' => $orders]);
    }

    /**
     * GET /api/orders/{id}
     */
    public function orderDetail($id)
    {
        if (!$this->authenticate()) return;

        $order = $this->db->fetch(
            "SELECT * FROM orders WHERE id = ? AND user_id = ?",
            [$id, $this->user->id]
        );

        if (!$order) {
            $this->error('Sipariş bulunamadı', 404);
        }

        $orderItems = $this->db->fetchAll(
            "SELECT oi.*, p.title, p.main_image
             FROM order_items oi
             JOIN products p ON oi.product_id = p.id
             WHERE oi.order_id = ?",
            [$id]
        );

        $order['items'] = $orderItems;

        $this->success(['order' => $order]);
    }

    /**
     * POST /api/orders/create
     */
    public function createOrder()
    {
        if (!$this->authenticate()) return;

        $input = json_decode(file_get_contents('php://input'), true);
        
        $required = ['shipping_address', 'payment_method'];
        foreach ($required as $field) {
            if (!isset($input[$field])) {
                $this->error("$field gerekli");
            }
        }

        // Sepet öğelerini kontrol et
        $cartItems = $this->db->fetchAll(
            "SELECT ci.*, p.title, p.price, p.stock
             FROM cart_items ci
             JOIN products p ON ci.product_id = p.id
             WHERE ci.user_id = ?",
            [$this->user->id]
        );

        if (empty($cartItems)) {
            $this->error('Sepetiniz boş');
        }

        // Stok kontrolü
        foreach ($cartItems as $item) {
            if ($item['stock'] < $item['quantity']) {
                $this->error("{$item['title']} için yeterli stok yok");
            }
        }

        // Sipariş oluştur
        $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['quantity'] * $item['price'];
        }

        $orderId = $this->db->insert('orders', [
            'user_id' => $this->user->id,
            'order_number' => $orderNumber,
            'status' => 'pending',
            'total_amount' => $total,
            'shipping_address' => json_encode($input['shipping_address']),
            'payment_method' => $input['payment_method'],
            'notes' => $input['notes'] ?? '',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // Sipariş öğelerini ekle
        foreach ($cartItems as $item) {
            $this->db->insert('order_items', [
                'order_id' => $orderId,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'created_at' => date('Y-m-d H:i:s')
            ]);

            // Stok güncelle
            $this->db->update('products', [
                'stock' => $item['stock'] - $item['quantity']
            ], 'id = ?', [$item['product_id']]);
        }

        // Sepeti temizle
        $this->db->delete('cart_items', 'user_id = ?', [$this->user->id]);

        $this->success([
            'order_id' => $orderId,
            'order_number' => $orderNumber
        ], 'Sipariş oluşturuldu');
    }

    // ===========================================
    // USER PROFILE ENDPOINTS
    // ===========================================

    /**
     * PUT /api/profile
     */
    public function updateProfile()
    {
        if (!$this->authenticate()) return;

        $input = json_decode(file_get_contents('php://input'), true);
        
        $allowedFields = ['name', 'phone', 'avatar'];
        $updateData = [];

        foreach ($allowedFields as $field) {
            if (isset($input[$field])) {
                $updateData[$field] = $input[$field];
            }
        }

        if (empty($updateData)) {
            $this->error('Güncellenecek alan bulunamadı');
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');

        $this->db->update('users', $updateData, 'id = ?', [$this->user->id]);

        $this->success([], 'Profil güncellendi');
    }

    /**
     * GET /api/favorites
     */
    public function getFavorites()
    {
        if (!$this->authenticate()) return;

        $favorites = $this->db->fetchAll(
            "SELECT f.*, p.title, p.price, p.main_image
             FROM favorites f
             JOIN products p ON f.item_id = p.id
             WHERE f.user_id = ? AND f.type = 'product'
             ORDER BY f.created_at DESC",
            [$this->user->id]
        );

        $this->success(['favorites' => $favorites]);
    }

    /**
     * POST /api/favorites/add
     */
    public function addFavorite()
    {
        if (!$this->authenticate()) return;

        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['product_id'])) {
            $this->error('product_id gerekli');
        }

        // Zaten favorilerde mi kontrol et
        $existing = $this->db->fetch(
            "SELECT * FROM favorites WHERE user_id = ? AND item_id = ? AND type = 'product'",
            [$this->user->id, $input['product_id']]
        );

        if ($existing) {
            $this->error('Bu ürün zaten favorilerinizde');
        }

        $this->db->insert('favorites', [
            'user_id' => $this->user->id,
            'item_id' => $input['product_id'],
            'type' => 'product',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $this->success([], 'Favorilere eklendi');
    }

    /**
     * DELETE /api/favorites/remove
     */
    public function removeFavorite()
    {
        if (!$this->authenticate()) return;

        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['product_id'])) {
            $this->error('product_id gerekli');
        }

        $this->db->delete('favorites', 
            'user_id = ? AND item_id = ? AND type = ?', 
            [$this->user->id, $input['product_id'], 'product']
        );

        $this->success([], 'Favorilerden çıkarıldı');
    }

    // ===========================================
    // ADMIN ENDPOINTS
    // ===========================================

    /**
     * GET /api/admin/dashboard-stats
     */
    public function adminDashboardStats()
    {
        if (!$this->authenticate()) return;

        if ($this->user->role !== 'admin') {
            $this->error('Bu işlem için admin yetkisi gerekli', 403);
        }

        // İstatistikler
        $stats = [
            'total_users' => $this->db->fetch("SELECT COUNT(*) as count FROM users")['count'],
            'total_vendors' => $this->db->fetch("SELECT COUNT(*) as count FROM vendors")['count'],
            'total_products' => $this->db->fetch("SELECT COUNT(*) as count FROM products")['count'],
            'total_orders' => $this->db->fetch("SELECT COUNT(*) as count FROM orders")['count'],
            'pending_orders' => $this->db->fetch("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")['count'],
            'total_revenue' => $this->db->fetch("SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'paid'")['total'] ?? 0
        ];

        $this->success(['stats' => $stats]);
    }

    // ===========================================
    // VENDOR ENDPOINTS
    // ===========================================

    /**
     * GET /api/vendor/dashboard
     */
    public function vendorDashboard()
    {
        if (!$this->authenticate()) return;

        if ($this->user->role !== 'vendor') {
            $this->error('Bu işlem için vendor yetkisi gerekli', 403);
        }

        $vendor = Vendor::where('user_id', '=', $this->user->id)->first();
        if (!$vendor) {
            $this->error('Vendor profili bulunamadı', 404);
        }

        // İstatistikler
        $stats = [
            'total_products' => $this->db->fetch("SELECT COUNT(*) as count FROM products WHERE vendor_id = ?", [$vendor->id])['count'],
            'active_products' => $this->db->fetch("SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND is_active = 1", [$vendor->id])['count'],
            'total_orders' => $this->db->fetch("SELECT COUNT(*) as count FROM orders o JOIN order_items oi ON o.id = oi.order_id JOIN products p ON oi.product_id = p.id WHERE p.vendor_id = ?", [$vendor->id])['count'],
            'pending_orders' => $this->db->fetch("SELECT COUNT(*) as count FROM orders o JOIN order_items oi ON o.id = oi.order_id JOIN products p ON oi.product_id = p.id WHERE p.vendor_id = ? AND o.status = 'pending'", [$vendor->id])['count'],
            'total_revenue' => $this->db->fetch("SELECT SUM(oi.quantity * oi.price) as total FROM orders o JOIN order_items oi ON o.id = oi.order_id JOIN products p ON oi.product_id = p.id WHERE p.vendor_id = ? AND o.status = 'completed'", [$vendor->id])['total'] ?? 0
        ];

        $this->success([
            'vendor' => $vendor,
            'stats' => $stats
        ]);
    }

    /**
     * GET /api/vendor/products
     */
    public function vendorProducts()
    {
        if (!$this->authenticate()) return;

        if ($this->user->role !== 'vendor') {
            $this->error('Bu işlem için vendor yetkisi gerekli', 403);
        }

        $vendor = Vendor::where('user_id', '=', $this->user->id)->first();
        if (!$vendor) {
            $this->error('Vendor profili bulunamadı', 404);
        }

        $products = $this->db->fetchAll(
            "SELECT p.*, c.name as category_name, b.name as brand_name
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN brands b ON p.brand_id = b.id
             WHERE p.vendor_id = ?
             ORDER BY p.created_at DESC",
            [$vendor->id]
        );

        $this->success(['products' => $products]);
    }

    // ===========================================
    // VET ENDPOINTS
    // ===========================================

    /**
     * GET /api/vet/appointments
     */
    public function vetAppointments()
    {
        if (!$this->authenticate()) return;

        if ($this->user->role !== 'vet') {
            $this->error('Bu işlem için vet yetkisi gerekli', 403);
        }

        $vet = Vet::where('user_id', '=', $this->user->id)->first();
        if (!$vet) {
            $this->error('Vet profili bulunamadı', 404);
        }

        $appointments = $this->db->fetchAll(
            "SELECT a.*, u.name as customer_name, u.phone as customer_phone
             FROM appointments a
             JOIN users u ON a.user_id = u.id
             WHERE a.vet_id = ?
             ORDER BY a.start_time DESC",
            [$vet->id]
        );

        $this->success(['appointments' => $appointments]);
    }

    // ===========================================
    // APPOINTMENT SLOTS API
    // ===========================================

    /**
     * GET /api/appointment-slots
     */
    public function getAppointmentSlots()
    {
        $date = $_GET['date'] ?? date('Y-m-d');
        $vetId = $_GET['vet_id'] ?? null;

        $sql = "SELECT DISTINCT vs.start_time, vs.end_time, v.name as vet_name
                FROM vet_schedules vs
                JOIN vets v ON vs.vet_id = v.id
                WHERE vs.date = ? AND vs.is_available = 1";

        $params = [$date];

        if ($vetId) {
            $sql .= " AND vs.vet_id = ?";
            $params[] = $vetId;
        }

        $sql .= " ORDER BY vs.start_time ASC";

        $slots = $this->db->fetchAll($sql, $params);

        $this->success(['slots' => $slots]);
    }

    // ===========================================
    // NOTIFICATION METHODS
    // ===========================================

    /**
     * Register push notification token
     */
    public function registerPushToken()
    {
        $user = $this->authenticate();
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['push_token'])) {
            $this->error('Push token is required', 400);
        }
        
        $platform = $data['platform'] ?? 'unknown';
        
        // Update user's push token
        $this->db->update('users', [
            'push_token' => $data['push_token'],
            'push_platform' => $platform,
            'push_token_updated_at' => date('Y-m-d H:i:s')
        ], ['id' => $user['id']]);
        
        $this->success(['message' => 'Push token registered successfully']);
    }

    /**
     * Get user notifications
     */
    public function getNotifications()
    {
        $user = $this->authenticate();
        
        $page = $_GET['page'] ?? 1;
        $limit = $_GET['limit'] ?? 20;
        $offset = ($page - 1) * $limit;
        
        $notifications = $this->db->fetchAll(
            "SELECT * FROM notifications 
             WHERE user_id = ? 
             ORDER BY created_at DESC 
             LIMIT ? OFFSET ?",
            [$user['id'], (int)$limit, (int)$offset]
        );
        
        $total = $this->db->fetch(
            "SELECT COUNT(*) as count FROM notifications WHERE user_id = ?",
            [$user['id']]
        )['count'];
        
        $this->success([
            'notifications' => $notifications,
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$limit,
                'total' => (int)$total,
                'total_pages' => ceil($total / $limit)
            ]
        ]);
    }

    /**
     * Mark notification as read
     */
    public function markNotificationRead()
    {
        $user = $this->authenticate();
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['notification_id'])) {
            $this->error('Notification ID is required', 400);
        }
        
        $this->db->update('notifications', [
            'is_read' => 1,
            'read_at' => date('Y-m-d H:i:s')
        ], [
            'id' => $data['notification_id'],
            'user_id' => $user['id']
        ]);
        
        $this->success(['message' => 'Notification marked as read']);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllNotificationsRead()
    {
        $user = $this->authenticate();
        
        $this->db->execute(
            "UPDATE notifications SET is_read = 1, read_at = ? WHERE user_id = ? AND is_read = 0",
            [date('Y-m-d H:i:s'), $user['id']]
        );
        
        $this->success(['message' => 'All notifications marked as read']);
    }

    // ===========================================
    // PAYMENT METHODS
    // ===========================================

    /**
     * Get user payment methods
     */
    public function getPaymentMethods()
    {
        $user = $this->authenticate();
        
        $methods = $this->db->fetchAll(
            "SELECT * FROM payment_methods WHERE user_id = ? ORDER BY is_default DESC, created_at DESC",
            [$user['id']]
        );
        
        $this->success(['payment_methods' => $methods]);
    }

    /**
     * Add payment method
     */
    public function addPaymentMethod()
    {
        $user = $this->authenticate();
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        if (!isset($data['type'])) {
            $this->error('Payment method type is required', 400);
        }
        
        // Insert payment method
        $methodId = $this->db->insert('payment_methods', [
            'user_id' => $user['id'],
            'type' => $data['type'],
            'last4' => $data['last4'] ?? null,
            'brand' => $data['brand'] ?? null,
            'is_default' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $method = $this->db->fetch("SELECT * FROM payment_methods WHERE id = ?", [$methodId]);
        
        $this->success(['payment_method' => $method]);
    }

    /**
     * Create payment intent
     */
    public function createPaymentIntent()
    {
        $user = $this->authenticate();
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['amount'])) {
            $this->error('Amount is required', 400);
        }
        
        $currency = $data['currency'] ?? 'TRY';
        $orderId = $data['order_id'] ?? null;
        
        // Create payment intent
        $intentId = $this->db->insert('payment_intents', [
            'user_id' => $user['id'],
            'order_id' => $orderId,
            'amount' => $data['amount'],
            'currency' => $currency,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $intent = $this->db->fetch("SELECT * FROM payment_intents WHERE id = ?", [$intentId]);
        
        $this->success(['payment_intent' => $intent]);
    }

    /**
     * Process payment
     */
    public function processPayment()
    {
        $user = $this->authenticate();
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['order_id']) || !isset($data['amount'])) {
            $this->error('Order ID and amount are required', 400);
        }
        
        // Process payment (integrate with real payment gateway here)
        $paymentId = $this->db->insert('payments', [
            'order_id' => $data['order_id'],
            'user_id' => $user['id'],
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'] ?? 'credit_card',
            'status' => 'completed',
            'transaction_id' => 'TXN_' . time() . rand(1000, 9999),
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        // Update order status
        $this->db->update('orders', [
            'payment_status' => 'paid',
            'status' => 'processing'
        ], ['id' => $data['order_id']]);
        
        $this->success([
            'success' => true,
            'transaction_id' => 'TXN_' . time() . rand(1000, 9999),
            'message' => 'Payment processed successfully'
        ]);
    }

    // ===========================================
    // LOST PETS API
    // ===========================================

    /**
     * Get lost pets list
     */
    public function getLostPets()
    {
        $page = $_GET['page'] ?? 1;
        $limit = $_GET['limit'] ?? 20;
        $status = $_GET['status'] ?? null;
        $petType = $_GET['pet_type'] ?? null;
        $city = $_GET['city'] ?? null;
        
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT lp.*, u.name as owner_name, u.phone as owner_phone 
                FROM lost_posts lp
                LEFT JOIN users u ON lp.user_id = u.id
                WHERE 1=1";
        
        $params = [];
        
        if ($status) {
            $sql .= " AND lp.status = ?";
            $params[] = $status;
        }
        
        if ($petType) {
            $sql .= " AND lp.pet_type = ?";
            $params[] = $petType;
        }
        
        if ($city) {
            $sql .= " AND lp.city = ?";
            $params[] = $city;
        }
        
        $sql .= " ORDER BY lp.created_at DESC LIMIT ? OFFSET ?";
        $params[] = (int)$limit;
        $params[] = (int)$offset;
        
        $lostPets = $this->db->fetchAll($sql, $params);
        
        $countSql = str_replace("SELECT lp.*, u.name as owner_name, u.phone as owner_phone", "SELECT COUNT(*) as count", $sql);
        $countSql = preg_replace('/LIMIT \? OFFSET \?/', '', $countSql);
        $total = $this->db->fetch($countSql, array_slice($params, 0, -2))['count'];
        
        $this->success([
            'lost_pets' => $lostPets,
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$limit,
                'total' => (int)$total,
                'total_pages' => ceil($total / $limit)
            ]
        ]);
    }

    /**
     * Get lost pet detail
     */
    public function getLostPetDetail($id)
    {
        $lostPet = $this->db->fetch(
            "SELECT lp.*, u.name as owner_name, u.email as owner_email, u.phone as owner_phone 
             FROM lost_posts lp
             LEFT JOIN users u ON lp.user_id = u.id
             WHERE lp.id = ?",
            [$id]
        );
        
        if (!$lostPet) {
            $this->error('Lost pet not found', 404);
        }
        
        $this->success(['lost_pet' => $lostPet]);
    }

    /**
     * Create lost pet post
     */
    public function createLostPet()
    {
        if (!$this->authenticate()) return;
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $required = ['pet_name', 'pet_type', 'description', 'last_seen_location', 'last_seen_date'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $this->error("$field is required", 400);
            }
        }
        
        $lostPetId = $this->db->insert('lost_posts', [
            'user_id' => $this->user->id,
            'pet_name' => $data['pet_name'],
            'pet_type' => $data['pet_type'],
            'breed' => $data['breed'] ?? null,
            'color' => $data['color'] ?? null,
            'age' => $data['age'] ?? null,
            'description' => $data['description'],
            'last_seen_location' => $data['last_seen_location'],
            'last_seen_date' => $data['last_seen_date'],
            'city' => $data['city'] ?? null,
            'district' => $data['district'] ?? null,
            'reward_amount' => $data['reward_amount'] ?? null,
            'contact_phone' => $data['contact_phone'] ?? $this->user->phone,
            'status' => 'lost',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->success(['lost_pet_id' => $lostPetId, 'message' => 'Lost pet posted successfully'], 201);
    }

    /**
     * Update lost pet post
     */
    public function updateLostPet($id)
    {
        if (!$this->authenticate()) return;
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Verify ownership
        $lostPet = $this->db->fetch("SELECT * FROM lost_posts WHERE id = ?", [$id]);
        if (!$lostPet || $lostPet['user_id'] != $this->user->id) {
            $this->error('Unauthorized', 403);
        }
        
        $updateData = [];
        $allowedFields = ['pet_name', 'description', 'last_seen_location', 'city', 'district', 'status', 'reward_amount', 'contact_phone'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }
        
        $updateData['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->update('lost_posts', $updateData, ['id' => $id]);
        
        $this->success(['message' => 'Lost pet updated successfully']);
    }

    // ===========================================
    // BREEDING API
    // ===========================================

    /**
     * Get breeding posts
     */
    public function getBreedingPosts()
    {
        $page = $_GET['page'] ?? 1;
        $limit = $_GET['limit'] ?? 20;
        $petType = $_GET['pet_type'] ?? null;
        $gender = $_GET['gender'] ?? null;
        $city = $_GET['city'] ?? null;
        
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT bp.*, u.name as owner_name, u.phone as owner_phone 
                FROM breeding_posts bp
                LEFT JOIN users u ON bp.user_id = u.id
                WHERE bp.is_active = 1";
        
        $params = [];
        
        if ($petType) {
            $sql .= " AND bp.pet_type = ?";
            $params[] = $petType;
        }
        
        if ($gender) {
            $sql .= " AND bp.gender = ?";
            $params[] = $gender;
        }
        
        if ($city) {
            $sql .= " AND bp.city = ?";
            $params[] = $city;
        }
        
        $sql .= " ORDER BY bp.created_at DESC LIMIT ? OFFSET ?";
        $params[] = (int)$limit;
        $params[] = (int)$offset;
        
        $breedingPosts = $this->db->fetchAll($sql, $params);
        
        $countSql = str_replace("SELECT bp.*, u.name as owner_name, u.phone as owner_phone", "SELECT COUNT(*) as count", $sql);
        $countSql = preg_replace('/LIMIT \? OFFSET \?/', '', $countSql);
        $total = $this->db->fetch($countSql, array_slice($params, 0, -2))['count'];
        
        $this->success([
            'breeding_posts' => $breedingPosts,
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$limit,
                'total' => (int)$total,
                'total_pages' => ceil($total / $limit)
            ]
        ]);
    }

    /**
     * Get breeding post detail
     */
    public function getBreedingDetail($id)
    {
        $breedingPost = $this->db->fetch(
            "SELECT bp.*, u.name as owner_name, u.email as owner_email, u.phone as owner_phone 
             FROM breeding_posts bp
             LEFT JOIN users u ON bp.user_id = u.id
             WHERE bp.id = ?",
            [$id]
        );
        
        if (!$breedingPost) {
            $this->error('Breeding post not found', 404);
        }
        
        $this->success(['breeding_post' => $breedingPost]);
    }

    /**
     * Create breeding post
     */
    public function createBreedingPost()
    {
        if (!$this->authenticate()) return;
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $required = ['pet_name', 'pet_type', 'breed', 'gender', 'description'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $this->error("$field is required", 400);
            }
        }
        
        $breedingPostId = $this->db->insert('breeding_posts', [
            'user_id' => $this->user->id,
            'pet_name' => $data['pet_name'],
            'pet_type' => $data['pet_type'],
            'breed' => $data['breed'],
            'gender' => $data['gender'],
            'age' => $data['age'] ?? null,
            'weight' => $data['weight'] ?? null,
            'color' => $data['color'] ?? null,
            'description' => $data['description'],
            'city' => $data['city'] ?? null,
            'district' => $data['district'] ?? null,
            'price_type' => $data['price_type'] ?? 'free',
            'price' => $data['price'] ?? null,
            'contact_phone' => $data['contact_phone'] ?? $this->user->phone,
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->success(['breeding_post_id' => $breedingPostId, 'message' => 'Breeding post created successfully'], 201);
    }

    // ===========================================
    // VETS API
    // ===========================================

    /**
     * Get vets list
     */
    public function getVets()
    {
        $page = $_GET['page'] ?? 1;
        $limit = $_GET['limit'] ?? 20;
        $city = $_GET['city'] ?? null;
        $service = $_GET['service'] ?? null;
        
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT v.*, u.name as vet_name, u.email, u.phone 
                FROM vets v
                LEFT JOIN users u ON v.user_id = u.id
                WHERE v.is_active = 1 AND v.status = 'approved'";
        
        $params = [];
        
        if ($city) {
            $sql .= " AND v.city = ?";
            $params[] = $city;
        }
        
        if ($service) {
            $sql .= " AND v.services LIKE ?";
            $params[] = "%$service%";
        }
        
        $sql .= " ORDER BY v.created_at DESC LIMIT ? OFFSET ?";
        $params[] = (int)$limit;
        $params[] = (int)$offset;
        
        $vets = $this->db->fetchAll($sql, $params);
        
        $countSql = str_replace("SELECT v.*, u.name as vet_name, u.email, u.phone", "SELECT COUNT(*) as count", $sql);
        $countSql = preg_replace('/LIMIT \? OFFSET \?/', '', $countSql);
        $total = $this->db->fetch($countSql, array_slice($params, 0, -2))['count'];
        
        $this->success([
            'vets' => $vets,
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$limit,
                'total' => (int)$total,
                'total_pages' => ceil($total / $limit)
            ]
        ]);
    }

    /**
     * Get vet detail
     */
    public function getVetDetail($id)
    {
        $vet = $this->db->fetch(
            "SELECT v.*, u.name as vet_name, u.email, u.phone 
             FROM vets v
             LEFT JOIN users u ON v.user_id = u.id
             WHERE v.id = ?",
            [$id]
        );
        
        if (!$vet) {
            $this->error('Vet not found', 404);
        }
        
        $this->success(['vet' => $vet]);
    }

    /**
     * Book appointment
     */
    public function bookAppointment()
    {
        if (!$this->authenticate()) return;
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $required = ['vet_id', 'appointment_date', 'start_time', 'pet_name', 'service_type'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $this->error("$field is required", 400);
            }
        }
        
        // Check if slot is available
        $existingAppointment = $this->db->fetch(
            "SELECT id FROM appointments WHERE vet_id = ? AND appointment_date = ? AND start_time = ? AND status != 'cancelled'",
            [$data['vet_id'], $data['appointment_date'], $data['start_time']]
        );
        
        if ($existingAppointment) {
            $this->error('This time slot is already booked', 409);
        }
        
        $appointmentId = $this->db->insert('appointments', [
            'user_id' => $this->user->id,
            'vet_id' => $data['vet_id'],
            'appointment_date' => $data['appointment_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'] ?? null,
            'pet_name' => $data['pet_name'],
            'pet_type' => $data['pet_type'] ?? null,
            'service_type' => $data['service_type'],
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->success(['appointment_id' => $appointmentId, 'message' => 'Appointment booked successfully'], 201);
    }

    /**
     * Get user's appointments
     */
    public function getUserAppointments()
    {
        if (!$this->authenticate()) return;
        
        $appointments = $this->db->fetchAll(
            "SELECT a.*, v.clinic_name, u.name as vet_name 
             FROM appointments a
             LEFT JOIN vets v ON a.vet_id = v.id
             LEFT JOIN users u ON v.user_id = u.id
             WHERE a.user_id = ?
             ORDER BY a.appointment_date DESC, a.start_time DESC",
            [$this->user->id]
        );
        
        $this->success(['appointments' => $appointments]);
    }

    /**
     * Cancel appointment
     */
    public function cancelAppointment($id)
    {
        if (!$this->authenticate()) return;
        
        $appointment = $this->db->fetch("SELECT * FROM appointments WHERE id = ?", [$id]);
        
        if (!$appointment || $appointment['user_id'] != $this->user->id) {
            $this->error('Unauthorized', 403);
        }
        
        $this->db->update('appointments', [
            'status' => 'cancelled',
            'updated_at' => date('Y-m-d H:i:s')
        ], ['id' => $id]);
        
        $this->success(['message' => 'Appointment cancelled successfully']);
    }

    // ===========================================
    // MESSAGING API
    // ===========================================

    /**
     * Get user conversations
     */
    public function getConversations()
    {
        if (!$this->authenticate()) return;
        
        $conversations = $this->db->fetchAll(
            "SELECT c.*, 
                    (SELECT message FROM messages WHERE conversation_id = c.id ORDER BY created_at DESC LIMIT 1) as last_message,
                    (SELECT created_at FROM messages WHERE conversation_id = c.id ORDER BY created_at DESC LIMIT 1) as last_message_time,
                    u.name as other_user_name
             FROM conversations c
             JOIN conversation_participants cp ON c.id = cp.conversation_id
             LEFT JOIN conversation_participants cp2 ON c.id = cp2.conversation_id AND cp2.user_id != ?
             LEFT JOIN users u ON cp2.user_id = u.id
             WHERE cp.user_id = ?
             ORDER BY last_message_time DESC",
            [$this->user->id, $this->user->id]
        );
        
        $this->success(['conversations' => $conversations]);
    }

    /**
     * Get conversation messages
     */
    public function getMessages($conversationId)
    {
        if (!$this->authenticate()) return;
        
        // Verify user is participant
        $isParticipant = $this->db->fetch(
            "SELECT id FROM conversation_participants WHERE conversation_id = ? AND user_id = ?",
            [$conversationId, $this->user->id]
        );
        
        if (!$isParticipant) {
            $this->error('Unauthorized', 403);
        }
        
        $messages = $this->db->fetchAll(
            "SELECT m.*, u.name as sender_name 
             FROM messages m
             LEFT JOIN users u ON m.sender_id = u.id
             WHERE m.conversation_id = ?
             ORDER BY m.created_at ASC",
            [$conversationId]
        );
        
        $this->success(['messages' => $messages]);
    }

    /**
     * Send message
     */
    public function sendMessage()
    {
        if (!$this->authenticate()) return;
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['conversation_id']) || !isset($data['message'])) {
            $this->error('Conversation ID and message are required', 400);
        }
        
        // Verify user is participant
        $isParticipant = $this->db->fetch(
            "SELECT id FROM conversation_participants WHERE conversation_id = ? AND user_id = ?",
            [$data['conversation_id'], $this->user->id]
        );
        
        if (!$isParticipant) {
            $this->error('Unauthorized', 403);
        }
        
        $messageId = $this->db->insert('messages', [
            'conversation_id' => $data['conversation_id'],
            'sender_id' => $this->user->id,
            'message' => $data['message'],
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->success(['message_id' => $messageId, 'message' => 'Message sent successfully'], 201);
    }

    /**
     * Create conversation
     */
    public function createConversation()
    {
        if (!$this->authenticate()) return;
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['recipient_id'])) {
            $this->error('Recipient ID is required', 400);
        }
        
        // Check if conversation already exists
        $existing = $this->db->fetch(
            "SELECT c.id FROM conversations c
             JOIN conversation_participants cp1 ON c.id = cp1.conversation_id
             JOIN conversation_participants cp2 ON c.id = cp2.conversation_id
             WHERE cp1.user_id = ? AND cp2.user_id = ?",
            [$this->user->id, $data['recipient_id']]
        );
        
        if ($existing) {
            $this->success(['conversation_id' => $existing['id'], 'message' => 'Conversation already exists']);
            return;
        }
        
        // Create new conversation
        $conversationId = $this->db->insert('conversations', [
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        // Add participants
        $this->db->insert('conversation_participants', [
            'conversation_id' => $conversationId,
            'user_id' => $this->user->id,
            'joined_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->db->insert('conversation_participants', [
            'conversation_id' => $conversationId,
            'user_id' => $data['recipient_id'],
            'joined_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->success(['conversation_id' => $conversationId, 'message' => 'Conversation created successfully'], 201);
    }

    // ===========================================
    // REVIEWS API
    // ===========================================

    /**
     * Get product reviews
     */
    public function getProductReviews($productId)
    {
        $reviews = $this->db->fetchAll(
            "SELECT r.*, u.name as user_name 
             FROM reviews r
             LEFT JOIN users u ON r.user_id = u.id
             WHERE r.product_id = ? AND r.status = 'approved'
             ORDER BY r.created_at DESC",
            [$productId]
        );
        
        $avgRating = $this->db->fetch(
            "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE product_id = ? AND status = 'approved'",
            [$productId]
        );
        
        $this->success([
            'reviews' => $reviews,
            'average_rating' => round($avgRating['avg_rating'] ?? 0, 1),
            'total_reviews' => $avgRating['total_reviews'] ?? 0
        ]);
    }

    /**
     * Submit product review
     */
    public function submitReview()
    {
        if (!$this->authenticate()) return;
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['product_id']) || !isset($data['rating']) || !isset($data['comment'])) {
            $this->error('Product ID, rating and comment are required', 400);
        }
        
        // Check if user already reviewed this product
        $existing = $this->db->fetch(
            "SELECT id FROM reviews WHERE product_id = ? AND user_id = ?",
            [$data['product_id'], $this->user->id]
        );
        
        if ($existing) {
            $this->error('You have already reviewed this product', 409);
        }
        
        $reviewId = $this->db->insert('reviews', [
            'product_id' => $data['product_id'],
            'user_id' => $this->user->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'],
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->success(['review_id' => $reviewId, 'message' => 'Review submitted successfully'], 201);
    }

    // ===========================================
    // ADMIN MANAGEMENT API
    // ===========================================

    /**
     * Get all users (Admin only)
     */
    public function adminGetUsers()
    {
        if (!$this->authenticate()) return;
        
        if ($this->user->role !== 'admin') {
            $this->error('Admin permission required', 403);
        }
        
        $page = $_GET['page'] ?? 1;
        $limit = $_GET['limit'] ?? 20;
        $role = $_GET['role'] ?? null;
        $status = $_GET['status'] ?? null;
        
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT id, name, email, phone, role, status, created_at FROM users WHERE 1=1";
        $params = [];
        
        if ($role) {
            $sql .= " AND role = ?";
            $params[] = $role;
        }
        
        if ($status) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = (int)$limit;
        $params[] = (int)$offset;
        
        $users = $this->db->fetchAll($sql, $params);
        
        $countSql = str_replace("SELECT id, name, email, phone, role, status, created_at", "SELECT COUNT(*) as count", $sql);
        $countSql = preg_replace('/LIMIT \? OFFSET \?/', '', $countSql);
        $total = $this->db->fetch($countSql, array_slice($params, 0, -2))['count'];
        
        $this->success([
            'users' => $users,
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$limit,
                'total' => (int)$total,
                'total_pages' => ceil($total / $limit)
            ]
        ]);
    }

    /**
     * Update user status (Admin only)
     */
    public function adminUpdateUserStatus($userId)
    {
        if (!$this->authenticate()) return;
        
        if ($this->user->role !== 'admin') {
            $this->error('Admin permission required', 403);
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['status'])) {
            $this->error('Status is required', 400);
        }
        
        $this->db->update('users', ['status' => $data['status']], ['id' => $userId]);
        
        $this->success(['message' => 'User status updated successfully']);
    }

    /**
     * Get all products (Admin only)
     */
    public function adminGetProducts()
    {
        if (!$this->authenticate()) return;
        
        if ($this->user->role !== 'admin') {
            $this->error('Admin permission required', 403);
        }
        
        $page = $_GET['page'] ?? 1;
        $limit = $_GET['limit'] ?? 20;
        
        $offset = ($page - 1) * $limit;
        
        $products = $this->db->fetchAll(
            "SELECT p.*, c.name as category_name, v.shop_name as vendor_name 
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN vendors v ON p.vendor_id = v.id
             ORDER BY p.created_at DESC
             LIMIT ? OFFSET ?",
            [(int)$limit, (int)$offset]
        );
        
        $total = $this->db->fetch("SELECT COUNT(*) as count FROM products")['count'];
        
        $this->success([
            'products' => $products,
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$limit,
                'total' => (int)$total,
                'total_pages' => ceil($total / $limit)
            ]
        ]);
    }

    /**
     * Toggle product status (Admin only)
     */
    public function adminToggleProductStatus($productId)
    {
        if (!$this->authenticate()) return;
        
        if ($this->user->role !== 'admin') {
            $this->error('Admin permission required', 403);
        }
        
        $product = $this->db->fetch("SELECT is_active FROM products WHERE id = ?", [$productId]);
        
        if (!$product) {
            $this->error('Product not found', 404);
        }
        
        $newStatus = $product['is_active'] ? 0 : 1;
        $this->db->update('products', ['is_active' => $newStatus], ['id' => $productId]);
        
        $this->success(['message' => 'Product status updated successfully', 'is_active' => $newStatus]);
    }

    /**
     * Get all orders (Admin only)
     */
    public function adminGetOrders()
    {
        if (!$this->authenticate()) return;
        
        if ($this->user->role !== 'admin') {
            $this->error('Admin permission required', 403);
        }
        
        $page = $_GET['page'] ?? 1;
        $limit = $_GET['limit'] ?? 20;
        $status = $_GET['status'] ?? null;
        
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email 
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                WHERE 1=1";
        
        $params = [];
        
        if ($status) {
            $sql .= " AND o.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY o.created_at DESC LIMIT ? OFFSET ?";
        $params[] = (int)$limit;
        $params[] = (int)$offset;
        
        $orders = $this->db->fetchAll($sql, $params);
        
        $countSql = str_replace("SELECT o.*, u.name as user_name, u.email as user_email", "SELECT COUNT(*) as count", $sql);
        $countSql = preg_replace('/LIMIT \? OFFSET \?/', '', $countSql);
        $total = $this->db->fetch($countSql, array_slice($params, 0, -2))['count'];
        
        $this->success([
            'orders' => $orders,
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$limit,
                'total' => (int)$total,
                'total_pages' => ceil($total / $limit)
            ]
        ]);
    }

    /**
     * Get all vendors (Admin only)
     */
    public function adminGetVendors()
    {
        if (!$this->authenticate()) return;
        
        if ($this->user->role !== 'admin') {
            $this->error('Admin permission required', 403);
        }
        
        $vendors = $this->db->fetchAll(
            "SELECT v.*, u.name as owner_name, u.email 
             FROM vendors v
             LEFT JOIN users u ON v.user_id = u.id
             ORDER BY v.created_at DESC"
        );
        
        $this->success(['vendors' => $vendors]);
    }

    /**
     * Get all vets (Admin only)
     */
    public function adminGetVets()
    {
        if (!$this->authenticate()) return;
        
        if ($this->user->role !== 'admin') {
            $this->error('Admin permission required', 403);
        }
        
        $vets = $this->db->fetchAll(
            "SELECT v.*, u.name as vet_name, u.email 
             FROM vets v
             LEFT JOIN users u ON v.user_id = u.id
             ORDER BY v.created_at DESC"
        );
        
        $this->success(['vets' => $vets]);
    }

    // ===========================================
    // SOCIAL API
    // ===========================================

    /**
     * Get social feed
     */
    public function getSocialFeed()
    {
        if (!$this->authenticate()) return;
        
        $page = $_GET['page'] ?? 1;
        $limit = $_GET['limit'] ?? 20;
        $offset = ($page - 1) * $limit;
        
        // This is a placeholder - you would implement this based on your social feed logic
        $this->success([
            'posts' => [],
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$limit,
                'total' => 0,
                'total_pages' => 0
            ]
        ]);
    }

    /**
     * Get user profile
     */
    public function getUserProfile($userId)
    {
        $user = $this->db->fetch(
            "SELECT id, name, email, phone, avatar, bio, created_at FROM users WHERE id = ?",
            [$userId]
        );
        
        if (!$user) {
            $this->error('User not found', 404);
        }
        
        $this->success(['user' => $user]);
    }

    // ===========================================
    // VENDOR EXTENDED API
    // ===========================================

    /**
     * Vendor analytics
     */
    public function vendorAnalytics()
    {
        if (!$this->authenticate()) return;
        
        if ($this->user->role !== 'vendor') {
            $this->error('Vendor permission required', 403);
        }
        
        $vendor = $this->db->fetch("SELECT * FROM vendors WHERE user_id = ?", [$this->user->id]);
        
        if (!$vendor) {
            $this->error('Vendor not found', 404);
        }
        
        // Get analytics data
        $analytics = [
            'sales_trend' => [],
            'top_products' => $this->db->fetchAll(
                "SELECT p.id, p.title, COUNT(oi.id) as order_count, SUM(oi.quantity) as total_sold
                 FROM products p
                 LEFT JOIN order_items oi ON p.id = oi.product_id
                 WHERE p.vendor_id = ?
                 GROUP BY p.id
                 ORDER BY total_sold DESC
                 LIMIT 10",
                [$vendor['id']]
            ),
            'revenue_by_category' => []
        ];
        
        $this->success(['analytics' => $analytics]);
    }

    /**
     * Vendor create product
     */
    public function vendorCreateProduct()
    {
        if (!$this->authenticate()) return;
        
        if ($this->user->role !== 'vendor') {
            $this->error('Vendor permission required', 403);
        }
        
        $vendor = $this->db->fetch("SELECT * FROM vendors WHERE user_id = ?", [$this->user->id]);
        
        if (!$vendor) {
            $this->error('Vendor not found', 404);
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $required = ['title', 'description', 'price', 'category_id', 'stock'];
        foreach ($required as $field) {
            if (!isset($data[$field])) {
                $this->error("$field is required", 400);
            }
        }
        
        $slug = $this->generateSlug($data['title']);
        
        $productId = $this->db->insert('products', [
            'vendor_id' => $vendor['id'],
            'category_id' => $data['category_id'],
            'brand_id' => $data['brand_id'] ?? null,
            'title' => $data['title'],
            'slug' => $slug,
            'description' => $data['description'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'sku' => $data['sku'] ?? 'SKU-' . time(),
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->success(['product_id' => $productId, 'message' => 'Product created successfully'], 201);
    }

    /**
     * Vendor update product
     */
    public function vendorUpdateProduct($productId)
    {
        if (!$this->authenticate()) return;
        
        if ($this->user->role !== 'vendor') {
            $this->error('Vendor permission required', 403);
        }
        
        $vendor = $this->db->fetch("SELECT * FROM vendors WHERE user_id = ?", [$this->user->id]);
        
        if (!$vendor) {
            $this->error('Vendor not found', 404);
        }
        
        // Verify ownership
        $product = $this->db->fetch("SELECT * FROM products WHERE id = ? AND vendor_id = ?", [$productId, $vendor['id']]);
        
        if (!$product) {
            $this->error('Product not found or unauthorized', 404);
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $updateData = [];
        $allowedFields = ['title', 'description', 'price', 'stock', 'category_id', 'brand_id', 'is_active'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }
        
        if (isset($data['title'])) {
            $updateData['slug'] = $this->generateSlug($data['title']);
        }
        
        $updateData['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->update('products', $updateData, ['id' => $productId]);
        
        $this->success(['message' => 'Product updated successfully']);
    }

    /**
     * Vendor delete product
     */
    public function vendorDeleteProduct($productId)
    {
        if (!$this->authenticate()) return;
        
        if ($this->user->role !== 'vendor') {
            $this->error('Vendor permission required', 403);
        }
        
        $vendor = $this->db->fetch("SELECT * FROM vendors WHERE user_id = ?", [$this->user->id]);
        
        if (!$vendor) {
            $this->error('Vendor not found', 404);
        }
        
        // Verify ownership
        $product = $this->db->fetch("SELECT * FROM products WHERE id = ? AND vendor_id = ?", [$productId, $vendor['id']]);
        
        if (!$product) {
            $this->error('Product not found or unauthorized', 404);
        }
        
        $this->db->delete('products', ['id' => $productId]);
        
        $this->success(['message' => 'Product deleted successfully']);
    }

    /**
     * Vendor get orders
     */
    public function vendorGetOrders()
    {
        if (!$this->authenticate()) return;
        
        if ($this->user->role !== 'vendor') {
            $this->error('Vendor permission required', 403);
        }
        
        $vendor = $this->db->fetch("SELECT * FROM vendors WHERE user_id = ?", [$this->user->id]);
        
        if (!$vendor) {
            $this->error('Vendor not found', 404);
        }
        
        $page = $_GET['page'] ?? 1;
        $limit = $_GET['limit'] ?? 20;
        $offset = ($page - 1) * $limit;
        
        $orders = $this->db->fetchAll(
            "SELECT DISTINCT o.*, u.name as user_name, u.email as user_email
             FROM orders o
             JOIN order_items oi ON o.id = oi.order_id
             JOIN products p ON oi.product_id = p.id
             LEFT JOIN users u ON o.user_id = u.id
             WHERE p.vendor_id = ?
             ORDER BY o.created_at DESC
             LIMIT ? OFFSET ?",
            [$vendor['id'], (int)$limit, (int)$offset]
        );
        
        $total = $this->db->fetch(
            "SELECT COUNT(DISTINCT o.id) as count
             FROM orders o
             JOIN order_items oi ON o.id = oi.order_id
             JOIN products p ON oi.product_id = p.id
             WHERE p.vendor_id = ?",
            [$vendor['id']]
        )['count'];
        
        $this->success([
            'orders' => $orders,
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$limit,
                'total' => (int)$total,
                'total_pages' => ceil($total / $limit)
            ]
        ]);
    }

    // ===========================================
    // UTILITY METHODS
    // ===========================================

    /**
     * Slug oluştur
     */
    protected function generateSlug($text)
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        $text = trim($text, '-');
        
        // Benzersizlik kontrolü
        $originalSlug = $text;
        $counter = 1;
        
        while ($this->db->fetch("SELECT id FROM products WHERE slug = ?", [$text])) {
            $text = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $text;
    }
}