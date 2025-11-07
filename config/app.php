<?php

use Core\Env;

$dbPath = Env::get('DB_PATH', __DIR__ . '/../storage/database/app.sqlite');
if (!str_starts_with($dbPath, '/')) {
    $dbPath = dirname(__DIR__) . '/' . ltrim($dbPath, '/');
}

return [
    // Application settings
    'name' => Env::get('APP_NAME', 'PetShop Marketplace'),
    'version' => '1.0.0',
    'debug' => Env::get('APP_DEBUG', false),
    'timezone' => Env::get('APP_TIMEZONE', 'Europe/Istanbul'),
    
    // Database settings
    'database' => [
        'driver' => Env::get('DB_DRIVER', 'sqlite'),
        'database' => $dbPath,
        'charset' => Env::get('DB_CHARSET', 'utf8'),
    ],
    
    // Application URLs
    'url' => Env::get('APP_URL', 'http://localhost:8000'),
    'asset_url' => Env::get('ASSET_URL', Env::get('APP_URL', 'http://localhost:8000')),
    
    // Security settings
    'key' => Env::get('APP_KEY', 'base64:default-app-key'),
    'csrf_token_name' => '_token',
    'session_lifetime' => 120, // minutes
    
    // Commission settings
    'default_commission_rate' => 0.10, // 10%
    
    // File upload settings
    'upload' => [
        'max_size' => 5 * 1024 * 1024, // 5MB
        'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'upload_path' => __DIR__ . '/../storage/uploads',
    ],
    
    // Mail settings
    'mail' => [
        'driver' => Env::get('MAIL_DRIVER', 'smtp'),
        'host' => Env::get('MAIL_HOST', 'smtp.gmail.com'),
        'port' => Env::get('MAIL_PORT', 587),
        'username' => Env::get('MAIL_USERNAME', ''),
        'password' => Env::get('MAIL_PASSWORD', ''),
        'encryption' => Env::get('MAIL_ENCRYPTION', 'tls'),
        'from' => [
            'address' => Env::get('MAIL_FROM_ADDRESS', 'noreply@petshop.com'),
            'name' => Env::get('MAIL_FROM_NAME', Env::get('APP_NAME', 'PetShop Marketplace'))
        ],
    ],

    // Logging
    'logging' => [
        'channel' => Env::get('LOG_CHANNEL', 'daily'),
        'path' => Env::get('LOG_PATH', __DIR__ . '/../storage/logs/app.log'),
        'level' => Env::get('LOG_LEVEL', 'info'),
        'days' => Env::get('LOG_DAYS', 14),
        'use_stdout' => Env::get('LOG_STDOUT', false),
    ],
    
    // Pagination
    'pagination' => [
        'per_page' => 20,
    ],
    
    // Cache settings
    'cache' => [
        'driver' => Env::get('CACHE_DRIVER', 'file'), // file, redis, memory
        'path' => Env::get('CACHE_PATH', __DIR__ . '/../storage/cache'),
        'ttl' => Env::get('CACHE_TTL', 3600), // Default TTL in seconds
        'redis' => [
            'host' => Env::get('REDIS_HOST', '127.0.0.1'),
            'port' => Env::get('REDIS_PORT', 6379),
            'password' => Env::get('REDIS_PASSWORD', null),
            'database' => Env::get('REDIS_DB', 0)
        ]
    ],

    // Performance settings
    'performance' => [
        'enable_query_cache' => false,
        'enable_view_cache' => false,
        'enable_asset_cache' => false,
        'cache_frequently_accessed' => false,
        'optimize_images' => Env::get('PERF_OPTIMIZE_IMAGES', true),
        'lazy_loading' => Env::get('PERF_LAZY_LOADING', true)
    ],
    
    // Rate limiting
    'rate_limit' => [
        'login_attempts' => Env::get('RATE_LIMIT_LOGIN_ATTEMPTS', 5),
        'window_minutes' => Env::get('RATE_LIMIT_WINDOW_MINUTES', 15),
    ],
    
    // AI settings
    'ai' => [
        'openai' => [
            'api_key' => Env::get('OPENAI_API_KEY', ''),
            'model' => Env::get('OPENAI_MODEL', 'gpt-3.5-turbo'),
            'max_tokens' => Env::get('OPENAI_MAX_TOKENS', 500),
            'temperature' => Env::get('OPENAI_TEMPERATURE', 0.7),
            'timeout' => Env::get('OPENAI_TIMEOUT', 30),
        ],
        'fallback_enabled' => Env::get('AI_FALLBACK_ENABLED', true),
        'context_memory' => Env::get('AI_CONTEXT_MEMORY', true),
        'max_context_length' => Env::get('AI_MAX_CONTEXT_LENGTH', 10), // Last 10 messages
    ],
];
