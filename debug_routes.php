<?php
define('BASE_PATH', __DIR__);
require BASE_PATH . '/Core/Router.php';
require BASE_PATH . '/Core/View.php';

$router = new \Core\Router();

// Register a debug route
$router->get('/debug-routes', function() use ($router) {
    header('Content-Type: text/plain');
    echo "Registered Routes:\n\n";
    foreach ($router->getRoutes() as $route) {
        if ($route['method'] === 'GET' && strpos($route['path'], '/ai') === 0) {
            echo "{$route['method']} {$route['path']} -> {$route['handler']}\n";
        }
    }
    exit;
});

// Load actual routes
require BASE_PATH . '/routes/web.php';

// Test dispatch
$_SERVER['REQUEST_URI'] = '/debug-routes';
$_SERVER['REQUEST_METHOD'] = 'GET';
$router->dispatch('GET', '/debug-routes');
