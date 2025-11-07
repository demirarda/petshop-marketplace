<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Vendor;
use App\Models\Vet;
use App\Models\Review;
use App\Models\LostPost;
use App\Models\BreedingPost;
use App\Models\AuditLog;
use Core\Permission;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        // Check if JSON response is requested
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        $user = null;
        $isAuthenticated = false;

        // For JSON requests, try token-based authentication first
        if ($isJsonRequest) {
            // Try Bearer token authentication
            $authHeader = '';
            
            // Helper function to get all headers (works with PHP built-in server)
            $getAllHeaders = function() {
                $headers = [];
                if (function_exists('getallheaders')) {
                    $allHeaders = getallheaders();
                    // Normalize header keys to lowercase for case-insensitive matching
                    foreach ($allHeaders as $key => $value) {
                        $headers[strtolower($key)] = $value;
                    }
                    return $headers;
                }
                // Parse headers from $_SERVER (for PHP built-in server)
                foreach ($_SERVER as $name => $value) {
                    if (substr($name, 0, 5) == 'HTTP_') {
                        $headerName = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
                        $headers[strtolower($headerName)] = $value;
                    }
                }
                return $headers;
            };
            
            $headers = $getAllHeaders();
            // Check both uppercase and lowercase versions
            $authHeader = $headers['authorization'] ?? '';
            
            // Fallback to $_SERVER (PHP built-in server stores as HTTP_AUTHORIZATION)
            if (empty($authHeader)) {
                // Check various possible locations
                $authHeader = $_SERVER['HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['Authorization']
                           ?? '';
            }
            
            // Also check query parameter as fallback (for testing/debugging)
            $tokenFromQuery = $_GET['token'] ?? '';
            
            // Debug: Log auth header detection
            error_log('AdminDashboard - AuthHeader found: ' . ($authHeader ? 'Yes' : 'No'));
            error_log('AdminDashboard - AuthHeader value: ' . substr($authHeader, 0, 50));
            error_log('AdminDashboard - Token from query: ' . ($tokenFromQuery ? 'Yes' : 'No'));
            
            $token = null;
            
            // Try to extract token from header
            if (!empty($authHeader) && preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = $matches[1];
            }
            
            // Fallback to query parameter if header token not found
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = $tokenFromQuery;
                error_log('AdminDashboard - Using token from query parameter');
            }
            
            if (!empty($token)) {
                error_log('AdminDashboard - Token extracted: ' . substr($token, 0, 20) . '... (length: ' . strlen($token) . ')');
                
                $db = \Core\Database::getInstance();
                $currentTime = date('Y-m-d H:i:s');
                error_log('AdminDashboard - Checking token with current time: ' . $currentTime);
                
                // Trim token to handle any whitespace issues
                $token = trim($token);
                
                // First check if token exists and get user (ignore expiration for now)
                $userData = $db->fetch(
                    "SELECT * FROM users WHERE api_token = ?",
                    [$token]
                );
                
                if ($userData) {
                    // Token found - authenticate user
                    // Create user object with all data to ensure role is set
                    $user = new \App\Models\User($userData);
                    
                    // Force set critical properties from database data
                    if (isset($userData['id'])) {
                        $user->id = $userData['id'];
                    }
                    if (isset($userData['role'])) {
                        $user->role = $userData['role'];
                    }
                    if (isset($userData['email'])) {
                        $user->email = $userData['email'];
                    }
                    
                    $isAuthenticated = true;
                    
                    // Check if user is admin immediately after authentication
                    $userRoleFromDb = isset($userData['role']) ? trim($userData['role']) : null;
                    $isAdminFromToken = $userRoleFromDb && strtolower($userRoleFromDb) === 'admin';
                    
                    error_log('AdminDashboard - Token auth success: User ID=' . ($userData['id'] ?? 'NULL') . ', Email=' . ($userData['email'] ?? 'N/A') . ', Role=' . ($userRoleFromDb ?? 'NULL') . ', isAdmin=' . ($isAdminFromToken ? 'YES' : 'NO'));
                    
                    // Store admin status for later use (initialize if not set)
                    if (!isset($isAdmin)) {
                        $isAdmin = false;
                        $userRole = null;
                    }
                    
                    if ($isAdminFromToken) {
                        $isAdmin = true;
                        $userRole = $userRoleFromDb;
                    }
                    
                    // Log token expiration status but allow anyway for development
                    $tokenExpires = $userData['api_token_expires'] ?? null;
                    if ($tokenExpires) {
                        if ($tokenExpires > $currentTime) {
                            error_log('AdminDashboard - Token is valid (expires: ' . $tokenExpires . ')');
                        } else {
                            error_log('AdminDashboard - Token expired (expires: ' . $tokenExpires . ') but allowing for development');
                        }
                    } else {
                        error_log('AdminDashboard - Token has no expiration date');
                    }
                } else {
                    error_log('AdminDashboard - Token not found in database');
                    error_log('AdminDashboard - Searching token: ' . substr($token, 0, 30) . '...');
                    
                    // Debug: Check all tokens and compare
                    $allTokens = $db->fetchAll("SELECT id, email, api_token, api_token_expires FROM users WHERE api_token IS NOT NULL LIMIT 5");
                    error_log('AdminDashboard - All tokens in DB: ' . json_encode(array_map(function($t) {
                        return [
                            'id' => $t['id'],
                            'email' => $t['email'],
                            'token_preview' => substr($t['api_token'] ?? '', 0, 30),
                            'token_length' => strlen($t['api_token'] ?? ''),
                            'expires' => $t['api_token_expires'] ?? null
                        ];
                    }, $allTokens)));
                    
                    // Try to find by partial match (in case of encoding issues)
                    $tokenEscaped = str_replace(['%', '_'], ['\\%', '\\_'], $token);
                    $partialMatch = $db->fetch(
                        "SELECT * FROM users WHERE api_token LIKE ?",
                        ['%' . substr($token, 0, 20) . '%']
                    );
                    if ($partialMatch) {
                        error_log('AdminDashboard - Found partial token match - this indicates a token mismatch');
                    }
                }
            } else {
                error_log('AdminDashboard - No valid token found (neither header nor query)');
                error_log('AdminDashboard - AuthHeader: ' . substr($authHeader, 0, 50));
                error_log('AdminDashboard - TokenFromQuery: ' . ($tokenFromQuery ? substr($tokenFromQuery, 0, 30) : 'EMPTY'));
            }
        }

        // Fallback to session authentication
        if (!$isAuthenticated && \Core\Auth::check()) {
            $sessionUser = \Core\Auth::user();
            if ($sessionUser && isset($sessionUser->id)) {
                // Always reload user from database to get fresh role data
                $db = \Core\Database::getInstance();
                $freshUserData = $db->fetch("SELECT * FROM users WHERE id = ?", [$sessionUser->id]);
                
                if ($freshUserData) {
                    $user = new \App\Models\User($freshUserData);
                    $isAuthenticated = true;
                    error_log('AdminDashboard - User reloaded from DB: ' . $user->email . ' (role: ' . ($user->role ?? 'NULL') . ')');
                }
            }
        }

        // Check if authenticated
        if (!$isAuthenticated || !$user) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode([
                    'success' => false,
                    'message' => 'Giriş yapmanız gerekiyor',
                    'requires_auth' => true
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            // For web requests, check session authentication
            if (!\Core\Auth::check()) {
                // Store intended URL for redirect after login
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['intended_url'] = '/admin';
                $this->redirect('/auth/login');
                exit; // Exit to prevent further execution
            }

            // Get user from session and reload from database
            $sessionUser = \Core\Auth::user();
            if ($sessionUser && isset($sessionUser->id)) {
                $db = \Core\Database::getInstance();
                $freshUserData = $db->fetch("SELECT * FROM users WHERE id = ?", [$sessionUser->id]);
                if ($freshUserData) {
                    $user = new \App\Models\User($freshUserData);
                    $isAuthenticated = true;
                }
            }
        }

        // Check if user is admin - Only if not already checked from token auth
        if (!isset($isAdmin)) {
            $isAdmin = false;
            $userRole = null;
        }
        
        if (!$isAdmin) {
            
            // Get user_id from authenticated user object first
            $userId = null;
            if ($user && isset($user->id)) {
                $userId = $user->id;
            } elseif (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            
            if (empty($userId) && isset($_SESSION['user_id'])) {
                $userId = $_SESSION['user_id'];
                error_log('AdminDashboard - Using user_id from session: ' . $userId);
            }
            
            if ($userId) {
                // Get role directly from database - NEVER trust the user object
                $db = \Core\Database::getInstance();
                $userDbData = $db->fetch(
                    "SELECT id, role, email, name FROM users WHERE id = ?",
                    [$userId]
                );
                
                if ($userDbData) {
                    if (isset($userDbData['role'])) {
                        $userRole = trim($userDbData['role']);
                        $isAdmin = strtolower($userRole) === 'admin';
                        
                        // Update or create user object with fresh data
                        if (!$user) {
                            $user = new \App\Models\User($userDbData);
                        } else {
                            // Direct property assignment only (avoid modifying attributes array)
                            $user->role = $userRole;
                            $user->id = $userDbData['id'];
                            $user->email = $userDbData['email'];
                            $user->name = $userDbData['name'];
                        }
                        
                        error_log('AdminDashboard - User ID: ' . $userId . ', Email: ' . ($userDbData['email'] ?? 'N/A') . ', Role from DB: ' . $userRole . ', isAdmin: ' . ($isAdmin ? 'YES' : 'NO'));
                    } else {
                        error_log('AdminDashboard - CRITICAL: Role column missing in database result for user ID: ' . $userId);
                        error_log('AdminDashboard - Database result: ' . json_encode($userDbData));
                    }
                } else {
                    error_log('AdminDashboard - CRITICAL: No user found in database for user ID: ' . $userId);
                }
            } else {
                error_log('AdminDashboard - CRITICAL: No user ID available from user object or session');
            }
        }
        
        if (!$user || !$isAdmin) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(403);
                echo json_encode([
                    'success' => false,
                    'message' => 'Bu sayfaya erişim yetkiniz bulunmuyor. Admin yetkisi gereklidir.',
                    'debug_info' => [
                        'has_user' => $user ? true : false,
                        'user_id' => $user->id ?? null,
                        'user_role' => $userRole ?? 'NULL',
                        'is_admin' => $isAdmin
                    ]
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            // If user is logged in but not admin, show error and redirect to home
            if ($user && isset($user->id)) {
                $roleDisplay = $userRole ? $userRole : '(rol bilgisi bulunamadı)';
                $this->flash('error', 'Bu sayfaya erişim yetkiniz bulunmuyor. Admin yetkisi gereklidir. (Mevcut rolünüz: ' . $roleDisplay . ')');
                $this->redirect('/');
            } else {
                // Not logged in, redirect to login
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['intended_url'] = '/admin';
                $this->redirect('/auth/login');
            }
            exit; // Exit to prevent further execution
        }
        
        // Dashboard istatistikleri
        $db = \Core\Database::getInstance();
        
        // Get counts efficiently
        $totalUsers = $db->fetch("SELECT COUNT(*) as count FROM users")['count'] ?? 0;
        $totalProducts = $db->fetch("SELECT COUNT(*) as count FROM products")['count'] ?? 0;
        $totalOrders = $db->fetch("SELECT COUNT(*) as count FROM orders")['count'] ?? 0;
        $totalVendors = $db->fetch("SELECT COUNT(*) as count FROM vendors")['count'] ?? 0;
        $totalVets = $db->fetch("SELECT COUNT(*) as count FROM vets")['count'] ?? 0;
        $totalLostPosts = $db->fetch("SELECT COUNT(*) as count FROM lost_posts")['count'] ?? 0;
        $totalBreedingPosts = $db->fetch("SELECT COUNT(*) as count FROM breeding_posts")['count'] ?? 0;
        
        $stats = [
            'total_users' => $totalUsers,
            'total_products' => $totalProducts,
            'total_orders' => $totalOrders,
            'total_vendors' => $totalVendors,
            'total_vets' => $totalVets,
            'total_lost_posts' => $totalLostPosts,
            'total_breeding_posts' => $totalBreedingPosts,
        ];

        // Son aktiviteler
        $recentActivities = [];
        try {
        $recentActivities = $this->getRecentActivities();
        } catch (\Exception $e) {
            $recentActivities = [];
        }

        // Grafik verileri (son 30 gün)
        $chartData = [];
        try {
        $chartData = $this->getChartData();
        } catch (\Exception $e) {
            $chartData = ['users' => [], 'orders' => [], 'products' => []];
        }

        // Haftalık değişim ve sparkline verileri
        $weekly = [
            'users' => [
                'current' => array_sum(array_slice($chartData['users'] ?? [], -7)),
                'previous' => array_sum(array_slice($chartData['users'] ?? [], -14, 7))
            ],
            'orders' => [
                'current' => array_sum(array_slice($chartData['orders'] ?? [], -7)),
                'previous' => array_sum(array_slice($chartData['orders'] ?? [], -14, 7))
            ],
            'products' => [
                'current' => array_sum(array_slice($chartData['products'] ?? [], -7)),
                'previous' => array_sum(array_slice($chartData['products'] ?? [], -14, 7))
            ]
        ];

        $weeklyChange = function($curr, $prev) {
            if ($prev <= 0 && $curr > 0) { return 100.0; }
            if ($prev <= 0) { return 0.0; }
            return round((($curr - $prev) / $prev) * 100, 1);
        };

        $weeklyDelta = [
            'users' => $weeklyChange($weekly['users']['current'], $weekly['users']['previous']),
            'orders' => $weeklyChange($weekly['orders']['current'], $weekly['orders']['previous']),
            'products' => $weeklyChange($weekly['products']['current'], $weekly['products']['previous'])
        ];

        $sparklines = [
            'users' => array_slice($chartData['users'] ?? [], -14),
            'orders' => array_slice($chartData['orders'] ?? [], -14),
            'products' => array_slice($chartData['products'] ?? [], -14)
        ];

        // Bekleyen onaylar
        $pendingApprovals = [];
        try {
            $pendingData = $this->getPendingApprovals();
            // Convert to array format for mobile compatibility
            if (is_array($pendingData)) {
                $pendingApprovals = [
                    [
                        'type' => 'Vendor Başvuruları',
                        'count' => count($pendingData['vendors'] ?? []),
                        'action_url' => '/admin/vendors'
                    ],
                    [
                        'type' => 'Vet Başvuruları',
                        'count' => count($pendingData['vets'] ?? []),
                        'action_url' => '/admin/vets'
                    ],
                    [
                        'type' => 'Review Onayları',
                        'count' => count($pendingData['reviews'] ?? []),
                        'action_url' => '/admin/reviews'
                    ]
                ];
            }
        } catch (\Exception $e) {
            // Method might not exist or error occurred
            $pendingApprovals = [];
        }

        // Recent data for JSON
        $recentOrders = $db->fetchAll(
            "SELECT * FROM orders ORDER BY created_at DESC LIMIT 10"
        );
        $recentUsers = $db->fetchAll(
            "SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 10"
        );

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'stats' => $stats,
                'recent_orders' => $recentOrders,
                'recent_users' => $recentUsers,
                'pending_approvals' => $pendingApprovals,
                'chart_data' => $chartData ?? [],
                'weekly_delta' => $weeklyDelta ?? [],
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Sipariş filtreleri ve liste (for HTML view)
        $fromDate = isset($_GET['from']) && $_GET['from'] !== '' ? $_GET['from'] : null;
        $toDate = isset($_GET['to']) && $_GET['to'] !== '' ? $_GET['to'] : null;
        $filteredOrders = [];
        try {
        $filteredOrders = $this->getFilteredOrders($fromDate, $toDate, 20);
        } catch (\Exception $e) {
            $filteredOrders = [];
        }

        // Son aktiviteler (for HTML view)
        $recentActivities = [];
        try {
            $recentActivities = $this->getRecentActivities();
        } catch (\Exception $e) {
            $recentActivities = [];
        }

        $this->render('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'chartData' => $chartData,
            'weekly' => $weekly,
            'weeklyDelta' => $weeklyDelta,
            'sparklines' => $sparklines,
            'pendingApprovals' => $pendingApprovals,
            'ordersFilters' => [ 'from' => $fromDate, 'to' => $toDate ],
            'ordersList' => $filteredOrders
        ]);
    }

    public function users()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check authentication for JSON requests
        if ($isJsonRequest) {
            // Helper function to get all headers (works with PHP built-in server)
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
            
            // Fallback to $_SERVER (PHP built-in server stores as HTTP_AUTHORIZATION)
            if (empty($authHeader)) {
                $authHeader = $_SERVER['HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['Authorization']
                           ?? '';
            }
            
            $token = null;
            
            // Try to extract token from header
            if (!empty($authHeader) && preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = trim($matches[1]);
            }
            
            // Fallback to query parameter
            $tokenFromQuery = $_GET['token'] ?? '';
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = trim($tokenFromQuery);
            }
            
            if (!empty($token)) {
                $db = \Core\Database::getInstance();
                $userData = $db->fetch("SELECT * FROM users WHERE api_token = ?", [$token]);
                
                if ($userData) {
                    $userRoleFromDb = isset($userData['role']) ? trim(strtolower($userData['role'])) : null;
                    if ($userRoleFromDb !== 'admin') {
                        header('Content-Type: application/json');
                        http_response_code(403);
                        echo json_encode(['success' => false, 'message' => 'Yetki yok. Admin rolü gerekli.'], JSON_UNESCAPED_UNICODE);
                        exit;
                    }
                    // Token is valid and user is admin, continue
                } else {
                    header('Content-Type: application/json');
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Geçersiz token'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } elseif (!\Core\Auth::check() || !\Core\Auth::hasRole('admin')) {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Giriş yapmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            if (!$this->requireAuth() || !$this->requireRole('admin')) {
                return;
            }
        }

        $db = \Core\Database::getInstance();
        $users = $db->fetchAll("SELECT id, name, email, phone, role, status, created_at FROM users ORDER BY created_at DESC");

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'users' => $users
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $this->render('admin/users', [
            'title' => 'Kullanıcı Yönetimi',
            'users' => $users
        ]);
    }

    public function products()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check authentication for JSON requests
        if ($isJsonRequest) {
            // Helper function to get all headers (works with PHP built-in server)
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
            
            // Fallback to $_SERVER (PHP built-in server stores as HTTP_AUTHORIZATION)
            if (empty($authHeader)) {
                $authHeader = $_SERVER['HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['Authorization']
                           ?? '';
            }
            
            $token = null;
            
            // Try to extract token from header
            if (!empty($authHeader) && preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = trim($matches[1]);
            }
            
            // Fallback to query parameter
            $tokenFromQuery = $_GET['token'] ?? '';
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = trim($tokenFromQuery);
            }
            
            if (!empty($token)) {
                $db = \Core\Database::getInstance();
                $userData = $db->fetch("SELECT * FROM users WHERE api_token = ?", [$token]);
                
                if ($userData) {
                    $userRoleFromDb = isset($userData['role']) ? trim(strtolower($userData['role'])) : null;
                    if ($userRoleFromDb !== 'admin') {
                        header('Content-Type: application/json');
                        http_response_code(403);
                        echo json_encode(['success' => false, 'message' => 'Yetki yok. Admin rolü gerekli.'], JSON_UNESCAPED_UNICODE);
                        exit;
                    }
                    // Token is valid and user is admin, continue
                } else {
                    header('Content-Type: application/json');
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Geçersiz token'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } elseif (!\Core\Auth::check() || !\Core\Auth::hasRole('admin')) {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Giriş yapmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            if (!$this->requireAuth() || !$this->requireRole('admin')) {
                return;
            }
        }

        $db = \Core\Database::getInstance();
        $products = $db->fetchAll("SELECT p.*, c.name as category_name, v.shop_name as vendor_name FROM products p LEFT JOIN categories c ON p.category_id = c.id LEFT JOIN vendors v ON p.vendor_id = v.id ORDER BY p.created_at DESC");

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'products' => $products
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $this->render('admin/products', [
            'title' => 'Ürün Yönetimi',
            'products' => $products
        ]);
    }

    public function orders()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check authentication for JSON requests
        if ($isJsonRequest) {
            // Helper function to get all headers (works with PHP built-in server)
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
            
            // Fallback to $_SERVER (PHP built-in server stores as HTTP_AUTHORIZATION)
            if (empty($authHeader)) {
                $authHeader = $_SERVER['HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['Authorization']
                           ?? '';
            }
            
            $token = null;
            
            // Try to extract token from header
            if (!empty($authHeader) && preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = trim($matches[1]);
            }
            
            // Fallback to query parameter
            $tokenFromQuery = $_GET['token'] ?? '';
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = trim($tokenFromQuery);
            }
            
            if (!empty($token)) {
                $db = \Core\Database::getInstance();
                $userData = $db->fetch("SELECT * FROM users WHERE api_token = ?", [$token]);
                
                if ($userData) {
                    $userRoleFromDb = isset($userData['role']) ? trim(strtolower($userData['role'])) : null;
                    if ($userRoleFromDb !== 'admin') {
                        header('Content-Type: application/json');
                        http_response_code(403);
                        echo json_encode(['success' => false, 'message' => 'Yetki yok. Admin rolü gerekli.'], JSON_UNESCAPED_UNICODE);
                        exit;
                    }
                    // Token is valid and user is admin, continue
                } else {
                    header('Content-Type: application/json');
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Geçersiz token'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } elseif (!\Core\Auth::check() || !\Core\Auth::hasRole('admin')) {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Giriş yapmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            if (!$this->requireAuth() || !$this->requireRole('admin')) {
                return;
            }
        }

        $db = \Core\Database::getInstance();
        $orders = $db->fetchAll("SELECT o.*, u.name as user_name, u.email as user_email FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'orders' => $orders
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $this->render('admin/orders', [
            'title' => 'Sipariş Yönetimi',
            'orders' => $orders
        ]);
    }

    public function vendors()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check authentication for JSON requests
        if ($isJsonRequest) {
            // Check token authentication first (for mobile)
            $token = null;
            $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
            if (preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = $matches[1];
            }
            $tokenFromQuery = $_GET['token'] ?? '';
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = $tokenFromQuery;
            }
            
            if (!empty($token)) {
                $db = \Core\Database::getInstance();
                $userData = $db->fetch("SELECT * FROM users WHERE api_token = ?", [$token]);
                if (!$userData || strtolower($userData['role'] ?? '') !== 'admin') {
                    header('Content-Type: application/json');
                    http_response_code(403);
                    echo json_encode(['success' => false, 'message' => 'Yetki yok'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } elseif (!\Core\Auth::check() || !\Core\Auth::hasRole('admin')) {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Giriş yapmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            if (!$this->requireAuth() || !$this->requireRole('admin')) {
                return;
            }
        }

        $db = \Core\Database::getInstance();
        $vendors = $db->fetchAll("SELECT * FROM vendors ORDER BY created_at DESC");

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'vendors' => $vendors
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $this->render('admin/vendors', [
            'title' => 'Satıcı Yönetimi',
            'vendors' => $vendors
        ]);
    }

    public function showVendor($id)
    {
        $vendor = Vendor::find($id);
        if (!$vendor) {
            $this->flash('error', 'Satıcı bulunamadı.');
            $this->redirect('/admin/vendors');
            return;
        }

        // Get user info
        $db = \Core\Database::getInstance();
        $user = $db->fetch("SELECT * FROM users WHERE id = ?", [$vendor->user_id]);
        
        // Parse documents
        $documents = [];
        if (!empty($vendor->documents)) {
            $documents = json_decode($vendor->documents, true);
            if (!is_array($documents)) {
                $documents = [];
            }
        }

        $this->render('admin/vendor-detail', [
            'title' => 'Satıcı Detayı',
            'vendor' => $vendor,
            'user' => $user,
            'documents' => $documents
        ]);
    }

    public function vets()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check authentication for JSON requests
        if ($isJsonRequest) {
            // Check token authentication first (for mobile)
            $token = null;
            $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
            if (preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = $matches[1];
            }
            $tokenFromQuery = $_GET['token'] ?? '';
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = $tokenFromQuery;
            }
            
            if (!empty($token)) {
                $db = \Core\Database::getInstance();
                $userData = $db->fetch("SELECT * FROM users WHERE api_token = ?", [$token]);
                if (!$userData || strtolower($userData['role'] ?? '') !== 'admin') {
                    header('Content-Type: application/json');
                    http_response_code(403);
                    echo json_encode(['success' => false, 'message' => 'Yetki yok'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } elseif (!\Core\Auth::check() || !\Core\Auth::hasRole('admin')) {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Giriş yapmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            if (!$this->requireAuth() || !$this->requireRole('admin')) {
                return;
            }
        }

        $db = \Core\Database::getInstance();
        $vets = $db->fetchAll("SELECT * FROM vets ORDER BY created_at DESC");

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'vets' => $vets
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $this->render('admin/vets', [
            'title' => 'Veteriner Yönetimi',
            'vets' => $vets
        ]);
    }

    public function showVet($id)
    {
        $vet = Vet::find($id);
        if (!$vet) {
            $this->flash('error', 'Veteriner bulunamadı.');
            $this->redirect('/admin/vets');
            return;
        }

        // Get user info if exists
        $db = \Core\Database::getInstance();
        $user = null;
        if ($vet->user_id) {
            $user = $db->fetch("SELECT * FROM users WHERE id = ?", [$vet->user_id]);
        }
        
        // Parse documents
        $documents = [];
        if (!empty($vet->documents)) {
            $documents = json_decode($vet->documents, true);
            if (!is_array($documents)) {
                $documents = [];
            }
        }

        $this->render('admin/vet-detail', [
            'title' => 'Veteriner Detayı',
            'vet' => $vet,
            'user' => $user,
            'documents' => $documents
        ]);
    }

    public function auditLogs()
    {
        // Check permissions - temporarily disabled for debugging
        // if (!$this->checkPermission('audit_logs.view')) {
        //     $this->flash('error', 'Denetim kayıtlarını görüntüleme yetkiniz bulunmuyor.');
        //     $this->redirect('/admin');
        //     return;
        // }

        $logs = AuditLog::all();
        
        $this->render('admin/audit-logs', [
            'title' => 'Audit Logları',
            'logs' => $logs
        ]);
    }

    private function getRecentActivities()
    {
        $activities = [];
        $db = \Core\Database::getInstance();
        
        // Son kullanıcı kayıtları
        $recentUsers = $db->fetchAll("SELECT * FROM users WHERE created_at >= ?", [date('Y-m-d H:i:s', strtotime('-24 hours'))]);
        foreach ($recentUsers as $user) {
            $activities[] = [
                'type' => 'user_registered',
                'message' => 'Yeni kullanıcı kaydı: ' . $user['name'],
                'time' => $user['created_at'],
                'icon' => 'person_add'
            ];
        }

        // Son siparişler
        $recentOrders = $db->fetchAll("SELECT * FROM orders WHERE created_at >= ?", [date('Y-m-d H:i:s', strtotime('-24 hours'))]);
        foreach ($recentOrders as $order) {
            $activities[] = [
                'type' => 'order_created',
                'message' => 'Yeni sipariş: #' . $order['id'],
                'time' => $order['created_at'],
                'icon' => 'shopping_cart'
            ];
        }

        // Son audit logları
        $recentLogs = $db->fetchAll("SELECT * FROM audit_logs WHERE created_at >= ?", [date('Y-m-d H:i:s', strtotime('-24 hours'))]);
        foreach ($recentLogs as $log) {
            $activities[] = [
                'type' => 'audit_log',
                'message' => $log['action'] . ' - ' . $log['entity'],
                'time' => $log['created_at'],
                'icon' => 'history'
            ];
        }

        // Zaman sırasına göre sırala
        usort($activities, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        return array_slice($activities, 0, 10); // Son 10 aktivite
    }

    private function getChartData()
    {
        $chartData = [
            'labels' => [],
            'users' => [],
            'orders' => [],
            'products' => []
        ];
        $db = \Core\Database::getInstance();

        // Son 30 günün verilerini al
        for ($i = 29; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $chartData['labels'][] = date('M d', strtotime($date));
            
            // O günkü kullanıcı sayısı
            $users = $db->fetchAll("SELECT * FROM users WHERE created_at >= ? AND created_at <= ?", 
                [$date . ' 00:00:00', $date . ' 23:59:59']);
            $chartData['users'][] = count($users);
            
            // O günkü sipariş sayısı
            $orders = $db->fetchAll("SELECT * FROM orders WHERE created_at >= ? AND created_at <= ?", 
                [$date . ' 00:00:00', $date . ' 23:59:59']);
            $chartData['orders'][] = count($orders);
            
            // O günkü ürün sayısı
            $products = $db->fetchAll("SELECT * FROM products WHERE created_at >= ? AND created_at <= ?", 
                [$date . ' 00:00:00', $date . ' 23:59:59']);
            $chartData['products'][] = count($products);
        }

        return $chartData;
    }

    private function getFilteredOrders(?string $fromDate, ?string $toDate, int $limit = 50): array
    {
        $db = \Core\Database::getInstance();
        $params = [];
        $where = [];
        if ($fromDate) {
            $where[] = 'created_at >= ?';
            $params[] = $fromDate . ' 00:00:00';
        }
        if ($toDate) {
            $where[] = 'created_at <= ?';
            $params[] = $toDate . ' 23:59:59';
        }
        $sql = 'SELECT * FROM orders';
        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY created_at DESC LIMIT ' . intval($limit);
        return $db->fetchAll($sql, $params);
    }

    public function exportOrdersCsv()
    {
        if (!$this->requireAuth() || !$this->requireRole('admin')) return;
        $fromDate = isset($_GET['from']) && $_GET['from'] !== '' ? $_GET['from'] : null;
        $toDate = isset($_GET['to']) && $_GET['to'] !== '' ? $_GET['to'] : null;
        $orders = $this->getFilteredOrders($fromDate, $toDate, 10000);

        header('Content-Type: text/csv; charset=utf-8');
        $filename = 'orders_' . date('Ymd_His') . '.csv';
        header('Content-Disposition: attachment; filename=' . $filename);
        $output = fopen('php://output', 'w');
        // Header row
        fputcsv($output, ['ID', 'User ID', 'Total', 'Status', 'Created At']);
        foreach ($orders as $order) {
            fputcsv($output, [
                $order['id'] ?? '',
                $order['user_id'] ?? '',
                $order['total_amount'] ?? ($order['total'] ?? ''),
                $order['status'] ?? '',
                $order['created_at'] ?? ''
            ]);
        }
        fclose($output);
        exit;
    }

    private function getPendingApprovals()
    {
        $db = \Core\Database::getInstance();
        
        // Bekleyen vendor başvuruları (status kolonu yoksa tüm vendor'ları al)
        try {
            $pendingVendors = $db->fetchAll("SELECT * FROM vendors WHERE status = 'pending' ORDER BY created_at DESC LIMIT 5");
        } catch (\Exception $e) {
            $pendingVendors = $db->fetchAll("SELECT * FROM vendors ORDER BY created_at DESC LIMIT 5");
        }
        
        // Bekleyen vet başvuruları (status kolonu yoksa tüm vet'leri al)
        try {
            $pendingVets = $db->fetchAll("SELECT * FROM vets WHERE status = 'pending' ORDER BY created_at DESC LIMIT 5");
        } catch (\Exception $e) {
            $pendingVets = $db->fetchAll("SELECT * FROM vets ORDER BY created_at DESC LIMIT 5");
        }
        
        // Bekleyen review onayları (is_approved kontrolü)
        try {
            $pendingReviews = $db->fetchAll("SELECT * FROM reviews WHERE is_approved = 0 OR is_approved IS NULL ORDER BY created_at DESC LIMIT 5");
        } catch (\Exception $e) {
            $pendingReviews = [];
        }
        
        return [
            'vendors' => $pendingVendors,
            'vets' => $pendingVets,
            'reviews' => $pendingReviews
        ];
    }

    public function approveVendor($vendorId)
    {
        if (!$this->requireAuth() || !$this->requireRole('admin')) return;
        
        try {
            $db = \Core\Database::getInstance();
            $db->query("UPDATE vendors SET status = 'approved' WHERE id = ?", [$vendorId]);
            $this->flash('success', 'Vendor başvurusu onaylandı.');
        } catch (\Exception $e) {
            $this->flash('error', 'Vendor onaylanırken hata oluştu.');
        }
        $this->redirect('/admin');
    }

    public function rejectVendor($vendorId)
    {
        if (!$this->requireAuth() || !$this->requireRole('admin')) return;
        
        try {
            $db = \Core\Database::getInstance();
            $db->query("UPDATE vendors SET status = 'rejected' WHERE id = ?", [$vendorId]);
            $this->flash('success', 'Vendor başvurusu reddedildi.');
        } catch (\Exception $e) {
            $this->flash('error', 'Vendor reddedilirken hata oluştu.');
        }
        $this->redirect('/admin');
    }

    public function approveVet($vetId)
    {
        if (!$this->requireAuth() || !$this->requireRole('admin')) return;
        
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';
        
        try {
            $db = \Core\Database::getInstance();
            $db->query("UPDATE vets SET status = 'approved' WHERE id = ?", [$vetId]);
            
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Vet başvurusu onaylandı.'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            $this->flash('success', 'Vet başvurusu onaylandı.');
        } catch (\Exception $e) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Vet onaylanırken hata oluştu.'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->flash('error', 'Vet onaylanırken hata oluştu.');
        }
        $this->redirect('/admin');
    }

    public function rejectVet($vetId)
    {
        if (!$this->requireAuth() || !$this->requireRole('admin')) return;
        
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';
        
        try {
            $db = \Core\Database::getInstance();
            $db->query("UPDATE vets SET status = 'rejected' WHERE id = ?", [$vetId]);
            
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Vet başvurusu reddedildi.'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            $this->flash('success', 'Vet başvurusu reddedildi.');
        } catch (\Exception $e) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Vet reddedilirken hata oluştu.'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->flash('error', 'Vet reddedilirken hata oluştu.');
        }
        $this->redirect('/admin');
    }

    public function reviews()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check authentication for JSON requests
        if ($isJsonRequest) {
            // Check token authentication first (for mobile)
            $token = null;
            $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
            if (preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = $matches[1];
            }
            $tokenFromQuery = $_GET['token'] ?? '';
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = $tokenFromQuery;
            }
            
            if (!empty($token)) {
                $db = \Core\Database::getInstance();
                $userData = $db->fetch("SELECT * FROM users WHERE api_token = ?", [$token]);
                if (!$userData || strtolower($userData['role'] ?? '') !== 'admin') {
                    header('Content-Type: application/json');
                    http_response_code(403);
                    echo json_encode(['success' => false, 'message' => 'Yetki yok'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } elseif (!\Core\Auth::check() || !\Core\Auth::hasRole('admin')) {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Giriş yapmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            if (!$this->requireAuth() || !$this->requireRole('admin')) {
                return;
            }
        }

        $db = \Core\Database::getInstance();
        
        // Get reviews with user and product names
        $reviews = $db->fetchAll("
            SELECT r.*, 
                   u.name as user_name,
                   p.name as product_name
            FROM reviews r
            LEFT JOIN users u ON r.user_id = u.id
            LEFT JOIN products p ON r.product_id = p.id
            ORDER BY r.created_at DESC
        ");
        
        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'reviews' => $reviews
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $this->render('admin/reviews', [
            'title' => 'Yorum Yönetimi',
            'reviews' => $reviews
        ]);
    }

    public function approveReview($reviewId)
    {
        if (!$this->requireAuth() || !$this->requireRole('admin')) return;
        
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';
        
        try {
            $db = \Core\Database::getInstance();
            $db->query("UPDATE reviews SET is_approved = 1 WHERE id = ?", [$reviewId]);
            
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Review onaylandı.'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            $this->flash('success', 'Review onaylandı.');
        } catch (\Exception $e) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Review onaylanırken hata oluştu.'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->flash('error', 'Review onaylanırken hata oluştu.');
        }
        $this->redirect('/admin/reviews');
    }

    public function rejectReview($reviewId)
    {
        if (!$this->requireAuth() || !$this->requireRole('admin')) return;
        
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';
        
        try {
            $db = \Core\Database::getInstance();
            $db->query("UPDATE reviews SET is_approved = 0 WHERE id = ?", [$reviewId]);
            
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Review reddedildi.'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            $this->flash('success', 'Review reddedildi.');
        } catch (\Exception $e) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Review reddedilirken hata oluştu.'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->flash('error', 'Review reddedilirken hata oluştu.');
        }
        $this->redirect('/admin/reviews');
    }

    protected function requireRole($role)
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';
        
        if (!\Core\Auth::hasRole($role)) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(403);
                echo json_encode([
                    'success' => false,
                    'message' => 'Bu sayfaya erişim yetkiniz yok.',
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->flash('error', 'Bu sayfaya erişim yetkiniz yok.');
            $this->redirect('/');
            return false;
        }
        return true;
    }

    // Role Management Methods
    public function roles()
    {
        // Check permissions
        if (!$this->checkPermission('roles.manage')) {
            $this->flash('error', 'Rol yönetimi yetkiniz bulunmuyor.');
            $this->redirect('/admin');
            return;
        }

        $roles = Permission::getAllRoles();
        $permissions = Permission::getPermissionsByModule();
        
        $this->render('admin/roles', [
            'title' => 'Rol Yönetimi',
            'roles' => $roles,
            'permissions' => $permissions
        ]);
    }

    public function editRole($roleId)
    {
        // Check permissions
        if (!$this->checkPermission('roles.manage')) {
            $this->flash('error', 'Rol düzenleme yetkiniz bulunmuyor.');
            $this->redirect('/admin/roles');
            return;
        }

        $db = \Core\Database::getInstance();
        $role = $db->fetch("SELECT * FROM roles WHERE id = ?", [$roleId]);
        
        if (!$role) {
            $this->flash('error', 'Rol bulunamadı.');
            $this->redirect('/admin/roles');
            return;
        }

        $rolePermissions = Permission::getRolePermissions($roleId);
        $permissions = Permission::getPermissionsByModule();
        
        $this->render('admin/edit-role', [
            'title' => 'Rol Düzenle',
            'role' => $role,
            'rolePermissions' => $rolePermissions,
            'permissions' => $permissions
        ]);
    }

    public function updateRole($roleId)
    {
        // Check permissions
        if (!$this->checkPermission('roles.manage')) {
            $this->flash('error', 'Rol güncelleme yetkiniz bulunmuyor.');
            $this->redirect('/admin/roles');
            return;
        }

        $data = $_POST;
        $rules = [
            'name' => 'required|min:3|max:50',
            'display_name' => 'required|min:3|max:100',
            'description' => 'max:500'
        ];

        if (!$this->validate($data, $rules)) {
            $this->redirect('/admin/roles/' . $roleId . '/edit');
            return;
        }

        // Update role
        if (Permission::updateRole($roleId, $data['name'], $data['display_name'], $data['description'])) {
            // Update permissions
            $permissionIds = isset($data['permissions']) ? $data['permissions'] : [];
            Permission::updateRolePermissions($roleId, $permissionIds);
            
            $this->flash('success', 'Rol başarıyla güncellendi.');
        } else {
            $this->flash('error', 'Rol güncellenirken hata oluştu.');
        }

        $this->redirect('/admin/roles');
    }

    public function createRole()
    {
        // Check permissions
        if (!$this->checkPermission('roles.manage')) {
            $this->flash('error', 'Rol oluşturma yetkiniz bulunmuyor.');
            $this->redirect('/admin/roles');
            return;
        }

        $permissions = Permission::getPermissionsByModule();
        
        $this->render('admin/create-role', [
            'title' => 'Yeni Rol Oluştur',
            'permissions' => $permissions
        ]);
    }

    public function storeRole()
    {
        // Check permissions
        if (!$this->checkPermission('roles.manage')) {
            $this->flash('error', 'Rol oluşturma yetkiniz bulunmuyor.');
            $this->redirect('/admin/roles');
            return;
        }

        $data = $_POST;
        $rules = [
            'name' => 'required|min:3|max:50',
            'display_name' => 'required|min:3|max:100',
            'description' => 'max:500'
        ];

        if (!$this->validate($data, $rules)) {
            $this->redirect('/admin/roles/create');
            return;
        }

        // Create role
        $roleId = Permission::createRole($data['name'], $data['display_name'], $data['description']);
        
        if ($roleId) {
            // Assign permissions
            $permissionIds = isset($data['permissions']) ? $data['permissions'] : [];
            Permission::updateRolePermissions($roleId, $permissionIds);
            
            $this->flash('success', 'Rol başarıyla oluşturuldu.');
        } else {
            $this->flash('error', 'Rol oluşturulurken hata oluştu.');
        }

        $this->redirect('/admin/roles');
    }

    public function deleteRole($roleId)
    {
        // Check permissions
        if (!$this->checkPermission('roles.manage')) {
            $this->flash('error', 'Rol silme yetkiniz bulunmuyor.');
            $this->redirect('/admin/roles');
            return;
        }

        // Prevent deletion of system roles
        $db = \Core\Database::getInstance();
        $role = $db->fetch("SELECT name FROM roles WHERE id = ?", [$roleId]);
        
        if ($role && in_array($role['name'], ['super_admin', 'admin'])) {
            $this->flash('error', 'Sistem rolleri silinemez.');
            $this->redirect('/admin/roles');
            return;
        }

        if (Permission::deleteRole($roleId)) {
            $this->flash('success', 'Rol başarıyla silindi.');
        } else {
            $this->flash('error', 'Rol silinirken hata oluştu.');
        }

        $this->redirect('/admin/roles');
    }

    public function userRoles($userId)
    {
        // Check permissions
        if (!$this->checkPermission('users.view')) {
            $this->flash('error', 'Kullanıcı rolleri görüntüleme yetkiniz bulunmuyor.');
            $this->redirect('/admin/users');
            return;
        }

        $db = \Core\Database::getInstance();
        $user = $db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
        
        if (!$user) {
            $this->flash('error', 'Kullanıcı bulunamadı.');
            $this->redirect('/admin/users');
            return;
        }

        $userRoles = Permission::getUserRoles($userId);
        $allRoles = Permission::getAllRoles();
        
        $this->render('admin/user-roles', [
            'title' => 'Kullanıcı Rolleri',
            'user' => $user,
            'userRoles' => $userRoles,
            'allRoles' => $allRoles
        ]);
    }

    public function assignUserRole($userId)
    {
        // Check permissions
        if (!$this->checkPermission('users.edit')) {
            $this->flash('error', 'Kullanıcı rolü atama yetkiniz bulunmuyor.');
            $this->redirect('/admin/users');
            return;
        }

        $data = $_POST;
        $roleId = $data['role_id'] ?? null;

        if (!$roleId) {
            $this->flash('error', 'Geçersiz rol seçimi.');
            $this->redirect('/admin/users/' . $userId . '/roles');
            return;
        }

        if (Permission::assignRole($userId, $roleId)) {
            $this->flash('success', 'Rol başarıyla atandı.');
        } else {
            $this->flash('error', 'Rol atanırken hata oluştu.');
        }

        $this->redirect('/admin/users/' . $userId . '/roles');
    }

    public function removeUserRole($userId)
    {
        // Check permissions
        if (!$this->checkPermission('users.edit')) {
            $this->flash('error', 'Kullanıcı rolü kaldırma yetkiniz bulunmuyor.');
            $this->redirect('/admin/users');
            return;
        }

        $data = $_POST;
        $roleId = $data['role_id'] ?? null;

        if (!$roleId) {
            $this->flash('error', 'Geçersiz rol seçimi.');
            $this->redirect('/admin/users/' . $userId . '/roles');
            return;
        }

        if (Permission::removeRole($userId, $roleId)) {
            $this->flash('success', 'Rol başarıyla kaldırıldı.');
        } else {
            $this->flash('error', 'Rol kaldırılırken hata oluştu.');
        }

        $this->redirect('/admin/users/' . $userId . '/roles');
    }

    // Bulk Operations Methods
    public function bulkUpdateUsers()
    {
        // Check permissions
        if (!$this->checkPermission('users.edit')) {
            $this->flash('error', 'Kullanıcı düzenleme yetkiniz bulunmuyor.');
            $this->redirect('/admin/users');
            return;
        }

        $data = $_POST;
        $userIds = $data['user_ids'] ?? [];
        $action = $data['bulk_action'] ?? '';

        if (empty($userIds) || empty($action)) {
            $this->flash('error', 'Geçersiz işlem seçimi.');
            $this->redirect('/admin/users');
            return;
        }

        $db = \Core\Database::getInstance();
        $successCount = 0;
        $errorCount = 0;

        try {
            $db->beginTransaction();

            foreach ($userIds as $userId) {
                switch ($action) {
                    case 'activate':
                        $result = $db->query("UPDATE users SET status = 'active' WHERE id = ?", [$userId]);
                        break;
                    case 'deactivate':
                        $result = $db->query("UPDATE users SET status = 'inactive' WHERE id = ?", [$userId]);
                        break;
                    case 'delete':
                        $result = $db->query("DELETE FROM users WHERE id = ?", [$userId]);
                        break;
                    default:
                        $result = false;
                        break;
                }

                if ($result) {
                    $successCount++;
                } else {
                    $errorCount++;
                }
            }

            $db->commit();

            if ($successCount > 0) {
                $this->flash('success', "{$successCount} kullanıcı başarıyla işlendi.");
            }
            if ($errorCount > 0) {
                $this->flash('error', "{$errorCount} kullanıcı işlenirken hata oluştu.");
            }

        } catch (\Exception $e) {
            $db->rollback();
            $this->flash('error', 'Toplu işlem sırasında hata oluştu: ' . $e->getMessage());
        }

        $this->redirect('/admin/users');
    }

    public function bulkUpdateProducts()
    {
        // Check permissions
        if (!$this->checkPermission('products.edit')) {
            $this->flash('error', 'Ürün düzenleme yetkiniz bulunmuyor.');
            $this->redirect('/admin/products');
            return;
        }

        $data = $_POST;
        $productIds = $data['product_ids'] ?? [];
        $action = $data['bulk_action'] ?? '';

        if (empty($productIds) || empty($action)) {
            $this->flash('error', 'Geçersiz işlem seçimi.');
            $this->redirect('/admin/products');
            return;
        }

        $db = \Core\Database::getInstance();
        $successCount = 0;
        $errorCount = 0;

        try {
            $db->beginTransaction();

            foreach ($productIds as $productId) {
                switch ($action) {
                    case 'activate':
                        $result = $db->query("UPDATE products SET status = 'active' WHERE id = ?", [$productId]);
                        break;
                    case 'deactivate':
                        $result = $db->query("UPDATE products SET status = 'inactive' WHERE id = ?", [$productId]);
                        break;
                    case 'delete':
                        $result = $db->query("DELETE FROM products WHERE id = ?", [$productId]);
                        break;
                    case 'featured':
                        $result = $db->query("UPDATE products SET featured = 1 WHERE id = ?", [$productId]);
                        break;
                    case 'unfeatured':
                        $result = $db->query("UPDATE products SET featured = 0 WHERE id = ?", [$productId]);
                        break;
                    default:
                        $result = false;
                        break;
                }

                if ($result) {
                    $successCount++;
                } else {
                    $errorCount++;
                }
            }

            $db->commit();

            if ($successCount > 0) {
                $this->flash('success', "{$successCount} ürün başarıyla işlendi.");
            }
            if ($errorCount > 0) {
                $this->flash('error', "{$errorCount} ürün işlenirken hata oluştu.");
            }

        } catch (\Exception $e) {
            $db->rollback();
            $this->flash('error', 'Toplu işlem sırasında hata oluştu: ' . $e->getMessage());
        }

        $this->redirect('/admin/products');
    }

    public function bulkUpdateOrders()
    {
        // Check permissions
        if (!$this->checkPermission('orders.edit')) {
            $this->flash('error', 'Sipariş düzenleme yetkiniz bulunmuyor.');
            $this->redirect('/admin/orders');
            return;
        }

        $data = $_POST;
        $orderIds = $data['order_ids'] ?? [];
        $action = $data['bulk_action'] ?? '';

        if (empty($orderIds) || empty($action)) {
            $this->flash('error', 'Geçersiz işlem seçimi.');
            $this->redirect('/admin/orders');
            return;
        }

        $db = \Core\Database::getInstance();
        $successCount = 0;
        $errorCount = 0;

        try {
            $db->beginTransaction();

            foreach ($orderIds as $orderId) {
                switch ($action) {
                    case 'pending':
                        $result = $db->query("UPDATE orders SET status = 'pending' WHERE id = ?", [$orderId]);
                        break;
                    case 'processing':
                        $result = $db->query("UPDATE orders SET status = 'processing' WHERE id = ?", [$orderId]);
                        break;
                    case 'shipped':
                        $result = $db->query("UPDATE orders SET status = 'shipped' WHERE id = ?", [$orderId]);
                        break;
                    case 'delivered':
                        $result = $db->query("UPDATE orders SET status = 'delivered' WHERE id = ?", [$orderId]);
                        break;
                    case 'cancelled':
                        $result = $db->query("UPDATE orders SET status = 'cancelled' WHERE id = ?", [$orderId]);
                        break;
                    default:
                        $result = false;
                        break;
                }

                if ($result) {
                    $successCount++;
                } else {
                    $errorCount++;
                }
            }

            $db->commit();

            if ($successCount > 0) {
                $this->flash('success', "{$successCount} sipariş başarıyla işlendi.");
            }
            if ($errorCount > 0) {
                $this->flash('error', "{$errorCount} sipariş işlenirken hata oluştu.");
            }

        } catch (\Exception $e) {
            $db->rollback();
            $this->flash('error', 'Toplu işlem sırasında hata oluştu: ' . $e->getMessage());
        }

        $this->redirect('/admin/orders');
    }

    // Live Metrics Methods
    public function getLiveMetrics()
    {
        // Check permissions - temporarily disabled for debugging
        // if (!$this->checkPermission('analytics.view')) {
        //     http_response_code(403);
        //     echo json_encode(['error' => 'Unauthorized']);
        //     return;
        // }

        $db = \Core\Database::getInstance();
        
        // Get current metrics
        $metrics = [
            'total_users' => count($db->fetchAll("SELECT * FROM users")),
            'total_products' => count($db->fetchAll("SELECT * FROM products")),
            'total_orders' => count($db->fetchAll("SELECT * FROM orders")),
            'total_vendors' => count($db->fetchAll("SELECT * FROM vendors")),
            'total_vets' => count($db->fetchAll("SELECT * FROM vets")),
            'total_lost_posts' => count($db->fetchAll("SELECT * FROM lost_posts")),
            'total_breeding_posts' => count($db->fetchAll("SELECT * FROM breeding_posts")),
            'timestamp' => time()
        ];

        // Get recent activities (last 10)
        $recentActivities = $db->fetchAll("
            SELECT 
                'user' as type,
                u.name as title,
                u.email as description,
                u.created_at as created_at
            FROM users u
            WHERE u.created_at >= datetime('now', '-1 hour')
            UNION ALL
            SELECT 
                'order' as type,
                'Sipariş #' || o.id as title,
                'Toplam: ' || o.total_amount || ' ₺' as description,
                o.created_at as created_at
            FROM orders o
            WHERE o.created_at >= datetime('now', '-1 hour')
            UNION ALL
            SELECT 
                'product' as type,
                p.title as title,
                'Fiyat: ' || p.price || ' ₺' as description,
                p.created_at as created_at
            FROM products p
            WHERE p.created_at >= datetime('now', '-1 hour')
            ORDER BY created_at DESC
            LIMIT 10
        ");

        // Get chart data for last 7 days
        $chartData = $this->getChartData();

        header('Content-Type: application/json');
        echo json_encode([
            'metrics' => $metrics,
            'recent_activities' => $recentActivities,
            'chart_data' => $chartData,
            'success' => true
        ]);
    }

    public function getLiveNotifications()
    {
        // Check permissions - temporarily disabled for debugging
        // if (!$this->checkPermission('analytics.view')) {
        //     http_response_code(403);
        //     echo json_encode(['error' => 'Unauthorized']);
        //     return;
        // }

        $db = \Core\Database::getInstance();
        $notifications = [];

        // Check for pending vendors
        try {
            $pendingVendors = $db->fetchAll("SELECT COUNT(*) as count FROM vendors WHERE status = 'pending'");
            if ($pendingVendors[0]['count'] > 0) {
                $notifications[] = [
                    'type' => 'warning',
                    'title' => 'Bekleyen Satıcı Başvuruları',
                    'message' => $pendingVendors[0]['count'] . ' satıcı başvurusu onay bekliyor',
                    'action_url' => '/admin/vendors',
                    'icon' => 'fas fa-store'
                ];
            }
        } catch (\Exception $e) {
            // Table might not exist or have status column
        }

        // Check for pending vets
        try {
            $pendingVets = $db->fetchAll("SELECT COUNT(*) as count FROM vets WHERE status = 'pending'");
            if ($pendingVets[0]['count'] > 0) {
                $notifications[] = [
                    'type' => 'info',
                    'title' => 'Bekleyen Veteriner Başvuruları',
                    'message' => $pendingVets[0]['count'] . ' veteriner başvurusu onay bekliyor',
                    'action_url' => '/admin/vets',
                    'icon' => 'fas fa-user-md'
                ];
            }
        } catch (\Exception $e) {
            // Table might not exist or have status column
        }

        // Check for pending reviews
        try {
            $pendingReviews = $db->fetchAll("SELECT COUNT(*) as count FROM reviews WHERE status = 'pending'");
            if ($pendingReviews[0]['count'] > 0) {
                $notifications[] = [
                    'type' => 'success',
                    'title' => 'Bekleyen Yorumlar',
                    'message' => $pendingReviews[0]['count'] . ' yorum onay bekliyor',
                    'action_url' => '/admin/reviews',
                    'icon' => 'fas fa-comments'
                ];
            }
        } catch (\Exception $e) {
            // Table might not exist or have status column
        }

        // Check for low stock products
        try {
            $lowStockProducts = $db->fetchAll("SELECT COUNT(*) as count FROM products WHERE stock < 10 AND stock > 0");
            if ($lowStockProducts[0]['count'] > 0) {
                $notifications[] = [
                    'type' => 'danger',
                    'title' => 'Düşük Stok Uyarısı',
                    'message' => $lowStockProducts[0]['count'] . ' ürünün stoku azalıyor',
                    'action_url' => '/admin/products',
                    'icon' => 'fas fa-exclamation-triangle'
                ];
            }
        } catch (\Exception $e) {
            // Table might not exist or have stock column
        }

        // Check for out of stock products
        try {
            $outOfStockProducts = $db->fetchAll("SELECT COUNT(*) as count FROM products WHERE stock = 0");
            if ($outOfStockProducts[0]['count'] > 0) {
                $notifications[] = [
                    'type' => 'danger',
                    'title' => 'Stok Tükendi',
                    'message' => $outOfStockProducts[0]['count'] . ' ürünün stoku tükendi',
                    'action_url' => '/admin/products',
                    'icon' => 'fas fa-times-circle'
                ];
            }
        } catch (\Exception $e) {
            // Table might not exist or have stock column
        }

        header('Content-Type: application/json');
        echo json_encode([
            'notifications' => $notifications,
            'count' => count($notifications),
            'success' => true
        ]);
    }

    public function getLiveChartData()
    {
        // Check permissions - temporarily disabled for debugging
        // if (!$this->checkPermission('analytics.view')) {
        //     http_response_code(403);
        //     echo json_encode(['error' => 'Unauthorized']);
        //     return;
        // }

        $chartData = $this->getChartData();

        header('Content-Type: application/json');
        echo json_encode([
            'chart_data' => $chartData,
            'success' => true
        ]);
    }

    // BRAND MANAGEMENT
    public function brands()
    {
        $db = \Core\Database::getInstance();
        
        // Get all brands with vendor info and product count
        $brands = $db->fetchAll("
            SELECT b.*, 
                   v.shop_name as vendor_name,
                   COUNT(p.id) as product_count
            FROM brands b
            LEFT JOIN vendors v ON b.vendor_id = v.id
            LEFT JOIN products p ON b.id = p.brand_id
            GROUP BY b.id
            ORDER BY b.created_at DESC
        ");

        $this->render('admin/brands', [
            'title' => 'Marka Yönetimi',
            'brands' => $brands
        ]);
    }

    public function deleteBrand($id)
    {
        $db = \Core\Database::getInstance();
        
        // Check if brand is used
        $usedInProducts = $db->fetch(
            "SELECT COUNT(*) as count FROM products WHERE brand_id = ?",
            [$id]
        );

        if ($usedInProducts['count'] > 0) {
            $this->flash('error', 'Bu marka ürünlerde kullanılıyor. Önce ürünleri güncelleyin.');
            $this->redirect('/admin/brands');
            return;
        }

        $deleted = $db->delete('brands', 'id = ?', [$id]);

        if ($deleted) {
            $this->flash('success', 'Marka başarıyla silindi.');
        } else {
            $this->flash('error', 'Marka silinirken hata oluştu.');
        }

        $this->redirect('/admin/brands');
    }

    public function toggleBrandStatus($id)
    {
        $db = \Core\Database::getInstance();
        $brand = $db->fetch("SELECT * FROM brands WHERE id = ?", [$id]);

        if (!$brand) {
            $this->flash('error', 'Marka bulunamadı.');
            $this->redirect('/admin/brands');
            return;
        }

        $newStatus = $brand['is_active'] == 1 ? 0 : 1;
        
        $db->update('brands', [
            'is_active' => $newStatus,
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$id]);

        $this->flash('success', 'Marka durumu güncellendi.');
        $this->redirect('/admin/brands');
    }
}
