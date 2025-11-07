<?php

define('BASE_PATH', dirname(__DIR__));

$autoload = BASE_PATH . '/vendor/autoload.php';
if (file_exists($autoload)) {
    require $autoload;
}

// Load environment variables if available
\Core\Env::load(BASE_PATH . '/.env');

// Ensure timezone is set for deterministic tests
$config = require BASE_PATH . '/config/app.php';
date_default_timezone_set($config['timezone'] ?? 'UTC');

