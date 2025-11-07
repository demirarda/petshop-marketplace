<?php

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base path
define('BASE_PATH', dirname(__DIR__, 2));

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

use Core\Database;

$db = Database::getInstance();

echo "🌱 Creating vendor@example.com user...\n";

// Check if user exists
$user = $db->fetch("SELECT * FROM users WHERE email = ?", ['vendor@example.com']);

if (!$user) {
    $userId = $db->insert('users', [
        'name' => 'Test Vendor',
        'email' => 'vendor@example.com',
        'role' => 'vendor',
        'phone' => '+90 555 123 4567',
        'password_hash' => password_hash('password', PASSWORD_DEFAULT),
        'status' => 'active',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]);
    echo "✅ Created vendor user (ID: $userId)\n";
} else {
    // Update password in case it's wrong
    $db->query(
        "UPDATE users SET password_hash = ?, updated_at = ? WHERE email = ?",
        [password_hash('password', PASSWORD_DEFAULT), date('Y-m-d H:i:s'), 'vendor@example.com']
    );
    echo "✅ Updated password for vendor@example.com (ID: {$user['id']})\n";
    $userId = $user['id'];
}

// Create vendor record if it doesn't exist
$vendor = $db->fetch("SELECT * FROM vendors WHERE user_id = ?", [$userId]);
if (!$vendor) {
    $vendorId = $db->insert('vendors', [
        'user_id' => $userId,
        'shop_name' => 'Test Vendor Shop',
        'description' => 'Test vendor shop description',
        'status' => 'approved',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]);
    echo "✅ Created vendor record (ID: $vendorId)\n";
} else {
    echo "✅ Vendor record already exists (ID: {$vendor['id']})\n";
}

echo "🎉 Vendor user setup completed!\n";
echo "   Email: vendor@example.com\n";
echo "   Password: password\n";

