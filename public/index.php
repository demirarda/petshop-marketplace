<?php

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Start session
session_start();

// Composer autoload (preferred)
$composerAutoload = BASE_PATH . '/vendor/autoload.php';
if (file_exists($composerAutoload)) {
    require $composerAutoload;
}

// Autoload classes
spl_autoload_register(function ($class) {
    $prefix = '';
    $baseDir = BASE_PATH . '/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Initialize error handler
require_once BASE_PATH . '/Core/ErrorHandler.php';

// Load environment configuration
\Core\Env::load(BASE_PATH . '/.env');

// Apply timezone from configuration
$config = require BASE_PATH . '/config/app.php';

\Core\Logger::init($config['logging'] ?? []);
\Core\ErrorHandler::init($config);

if (!empty($config['timezone'])) {
    date_default_timezone_set($config['timezone']);
}

// Configure error reporting based on debug mode
if (!empty($config['debug'])) {
    error_reporting(E_ALL & ~E_DEPRECATED);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ERROR | E_WARNING | E_PARSE);
    ini_set('display_errors', '0');
}

// Initialize authentication
\Core\Auth::init();

// Initialize database and run migrations
try {
    $db = \Core\Database::getInstance();
    
    // Run migrations if database is empty
    if (!$db->tableExists('users')) {
        $db->runMigrations();
    } else {
        // Check and run missing migrations (for newly added tables)
        // This ensures new migrations are applied even if users table exists
        $missingMigrations = [
            BASE_PATH . '/database/migrations/052_create_adoption_posts_table.sql' => 'adoption_posts',
            BASE_PATH . '/database/migrations/053_create_user_pets_table.sql' => 'user_pets',
            BASE_PATH . '/database/migrations/047_create_pet_food_tracking.sql' => 'pet_food_tracking',
            BASE_PATH . '/database/migrations/054_create_brands_table.sql' => 'brands'
        ];
        
        // Check and add brand_id column to products table if missing
        if ($db->tableExists('products') && !$db->columnExists('products', 'brand_id')) {
            try {
                $db->getConnection()->exec("ALTER TABLE products ADD COLUMN brand_id INTEGER");
                $db->getConnection()->exec("CREATE INDEX IF NOT EXISTS idx_products_brand_id ON products(brand_id)");
            } catch (Exception $e) {
                // Ignore if column already exists
            }
        }
        
        foreach ($missingMigrations as $migrationFile => $tableName) {
            if (file_exists($migrationFile) && !$db->tableExists($tableName)) {
                try {
                    $sql = file_get_contents($migrationFile);
                    $db->getConnection()->exec($sql);
                } catch (Exception $e) {
                    // Ignore if table already exists (from IF NOT EXISTS)
                }
            }
        }
    }
} catch (Exception $e) {
    die('Database initialization failed: ' . $e->getMessage());
}

// Initialize router
$router = new \Core\Router();

// Set up middleware
$router->middleware('auth', function() {
    // Check if JSON request
    $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
    $formatParam = $_GET['format'] ?? '';
    $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';
    
    if (!\Core\Auth::check()) {
        if ($isJsonRequest) {
            // Return JSON error for API requests
            header('Content-Type: application/json');
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Giriş yapmanız gerekiyor',
                'requires_auth' => true
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        \Core\View::redirect('/auth/login');
        return false;
    }
    
    // Check if 2FA is required but not verified
    $user = \Core\Auth::user();
    if ($user && isset($user->two_factor_enabled) && $user->two_factor_enabled == 1) {
        if (!isset($_SESSION['2fa_verified']) || $_SESSION['2fa_verified'] !== true) {
            // Allow access to 2FA verification pages
            $currentPath = $_SERVER['REQUEST_URI'];
            if (strpos($currentPath, '/auth/2fa/verify') === 0 || strpos($currentPath, '/auth/logout') === 0) {
                return true;
            }
            
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode([
                    'success' => false,
                    'message' => '2FA doğrulaması gerekli',
                    'requires_auth' => true
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            \Core\View::redirect('/auth/2fa/verify');
            return false;
        }
    }
    
    return true;
});

$router->middleware('guest', function() {
    if (\Core\Auth::check()) {
        $user = \Core\Auth::user();
        if ($user) {
            switch ($user->role) {
                case 'vendor':
                    \Core\View::redirect('/vendor');
                    break;
                case 'admin':
                    \Core\View::redirect('/admin');
                    break;
                case 'vet':
                    \Core\View::redirect('/vet');
                    break;
                default:
                    \Core\View::redirect('/');
                    break;
            }
        } else {
            \Core\View::redirect('/');
        }
        return false;
    }
    return true;
});

$router->middleware('admin', function() {
    if (!\Core\Auth::isAdmin()) {
        http_response_code(403);
        echo '403 Forbidden';
        return false;
    }
    return true;
});

$router->middleware('vendor', function() {
    if (!\Core\Auth::isVendor()) {
        http_response_code(403);
        echo '403 Forbidden';
        return false;
    }
    return true;
});

$router->middleware('vet', function() {
    if (!\Core\Auth::isVet()) {
        http_response_code(403);
        echo '403 Forbidden';
        return false;
    }
    return true;
});

$router->middleware('csrf', \Core\CSRF::middleware());

// Include routes
require BASE_PATH . '/routes/web.php';

// Get request method and URI
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'] ?? '/';

// Remove query string first (same as Router does)
$uri = strtok($uri, '?');

// For PHP built-in server, REQUEST_URI should be preserved as-is
// Don't modify it unless we're actually in a subdirectory
// The router.php script handles file serving, so by the time we get here,
// we know it's a route that needs to be handled

// Ensure URI starts with /
if (empty($uri) || $uri[0] !== '/') {
    $uri = '/' . $uri;
}

// Handle method override for PUT, PATCH, DELETE
if ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper($_POST['_method']);
}

// Dispatch the request
$router->dispatch($method, $uri);
