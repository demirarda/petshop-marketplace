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

echo "🌱 Starting product seeding...\n";

// Check/create user for vendor
$user = $db->fetch("SELECT * FROM users WHERE email = ?", ['test-vendor@example.com']);
if (!$user) {
    $userId = $db->insert('users', [
        'name' => 'Test Vendor',
        'email' => 'test-vendor@example.com',
        'role' => 'vendor',
        'phone' => '+90 555 123 4567',
        'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
        'created_at' => date('Y-m-d H:i:s')
    ]);
    echo "✅ Created test user for vendor (ID: $userId)\n";
} else {
    $userId = $user['id'];
    echo "✅ Using existing user (ID: $userId)\n";
}

// Check/create vendor
$vendor = $db->fetch("SELECT * FROM vendors WHERE user_id = ?", [$userId]);
if (!$vendor) {
    $vendorId = $db->insert('vendors', [
        'user_id' => $userId,
        'shop_name' => 'Test Pet Shop',
        'description' => 'Test vendor for seeding products',
        'status' => 'approved',
        'commission_rate' => 0.10,
        'created_at' => date('Y-m-d H:i:s')
    ]);
    echo "✅ Created test vendor (ID: $vendorId)\n";
} else {
    $vendorId = $vendor['id'];
    echo "✅ Using existing vendor (ID: $vendorId)\n";
}

// Get or create categories
$categories = [];
$categoryData = [
    ['name' => 'Köpek', 'slug' => 'kopek'],
    ['name' => 'Kedi', 'slug' => 'kedi'],
    ['name' => 'Kuş', 'slug' => 'kus'],
    ['name' => 'Balık', 'slug' => 'balik'],
];

foreach ($categoryData as $catData) {
    $category = $db->fetch("SELECT * FROM categories WHERE slug = ?", [$catData['slug']]);
    if (!$category) {
        $catId = $db->insert('categories', [
            'name' => $catData['name'],
            'slug' => $catData['slug'],
            'description' => $catData['name'] . ' ürünleri',
            'is_active' => 1,
            'sort_order' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        $categories[$catData['slug']] = $catId;
        echo "✅ Created category: {$catData['name']} (ID: $catId)\n";
    } else {
        $categories[$catData['slug']] = $category['id'];
        echo "✅ Using category: {$catData['name']} (ID: {$category['id']})\n";
    }
}

// Sample products with images from Unsplash
$products = [
    // Köpek ürünleri
    [
        'title' => 'Royal Canin Köpek Maması 15kg',
        'slug' => 'royal-canin-kopek-mamasi-15kg',
        'category_slug' => 'kopek',
        'description' => 'Yetişkin köpekler için özel formüle edilmiş yüksek kaliteli kuru mama. Protein açısından zengin, sindirim sistemini destekleyen prebiyotikler içerir.',
        'short_description' => 'Yetişkin köpekler için premium kuru mama',
        'price' => 899.90,
        'compare_price' => 1099.90,
        'stock' => 50,
        'sku' => 'RC-DOG-15KG-001',
        'weight' => 15.0,
        'is_featured' => 1,
        'images' => [
            ['url' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?w=800&h=800&fit=crop', 'alt' => 'Royal Canin Köpek Maması'],
            ['url' => 'https://images.unsplash.com/photo-1589924691995-400dc9ecc119?w=800&h=800&fit=crop', 'alt' => 'Köpek Maması Detay']
        ]
    ],
    [
        'title' => 'Köpek Oyuncak Çeşit Seti',
        'slug' => 'kopek-oyuncak-cesit-seti',
        'category_slug' => 'kopek',
        'description' => 'Çeşitli boyutlarda dayanıklı köpek oyuncakları seti. Köpeğinizin eğlenmesi ve diş sağlığı için idealdir.',
        'short_description' => '5 parçalı oyuncak seti',
        'price' => 249.90,
        'compare_price' => 299.90,
        'stock' => 75,
        'sku' => 'DOG-TOY-SET-001',
        'weight' => 0.8,
        'images' => [
            ['url' => 'https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=800&h=800&fit=crop', 'alt' => 'Köpek Oyuncak Seti']
        ]
    ],
    [
        'title' => 'Deri Tasma ve Kayış Seti',
        'slug' => 'deri-tasma-kayis-seti',
        'category_slug' => 'kopek',
        'description' => 'Premium deri köpek tasması ve kayışı. Ayarlanabilir boyut, rahat kullanım.',
        'short_description' => 'Premium deri tasma ve kayış',
        'price' => 179.90,
        'stock' => 120,
        'sku' => 'DOG-LEASH-001',
        'weight' => 0.5,
        'images' => [
            ['url' => 'https://images.unsplash.com/photo-1551717743-49959800b1f6?w=800&h=800&fit=crop', 'alt' => 'Köpek Tasma Seti']
        ]
    ],
    
    // Kedi ürünleri
    [
        'title' => 'Whiskas Kedi Maması 10kg',
        'slug' => 'whiskas-kedi-mamasi-10kg',
        'category_slug' => 'kedi',
        'description' => 'Yetişkin kediler için dengeli beslenme sağlayan kuru kedi maması. Taurin, vitamin ve mineraller içerir.',
        'short_description' => 'Yetişkin kediler için kuru mama',
        'price' => 599.90,
        'compare_price' => 749.90,
        'stock' => 65,
        'sku' => 'WHI-CAT-10KG-001',
        'weight' => 10.0,
        'is_featured' => 1,
        'images' => [
            ['url' => 'https://images.unsplash.com/photo-1574158622682-e40e69881006?w=800&h=800&fit=crop', 'alt' => 'Whiskas Kedi Maması'],
            ['url' => 'https://images.unsplash.com/photo-1548802673-380ab8ebc7b1?w=800&h=800&fit=crop', 'alt' => 'Kedi Maması']
        ]
    ],
    [
        'title' => 'Kedi Kumu Tırmıklama Tahtası',
        'slug' => 'kedi-kumu-tirmiklama-tahtasi',
        'category_slug' => 'kedi',
        'description' => 'Kedinizin tırnak bakımı için ideal tırmıklama tahtası. İçinde oyuncaklı ve tüy yumağı bulunur.',
        'short_description' => 'Premium tırmıklama tahtası',
        'price' => 349.90,
        'compare_price' => 429.90,
        'stock' => 40,
        'sku' => 'CAT-SCRATCH-001',
        'weight' => 3.5,
        'images' => [
            ['url' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=800&h=800&fit=crop', 'alt' => 'Kedi Tırmıklama Tahtası']
        ]
    ],
    [
        'title' => 'Kedi Kumu ve Külü Seti',
        'slug' => 'kedi-kumu-kulu-seti',
        'category_slug' => 'kedi',
        'description' => 'Yüksek emici kedi kumu ve kum küreği seti. Kokusuz ve topaklanan özellikte.',
        'short_description' => 'Topaklanan kedi kumu 20L',
        'price' => 129.90,
        'stock' => 200,
        'sku' => 'CAT-LITTER-001',
        'weight' => 10.0,
        'images' => [
            ['url' => 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=800&h=800&fit=crop', 'alt' => 'Kedi Kumu Seti']
        ]
    ],
    
    // Kuş ürünleri
    [
        'title' => 'Kanarya Yemi Karışımı 2kg',
        'slug' => 'kanarya-yemi-karisimi-2kg',
        'category_slug' => 'kus',
        'description' => 'Doğal kanarya yemi karışımı. Çeşitli tohumlar, vitamin ve mineraller içerir.',
        'short_description' => 'Premium kanarya yemi karışımı',
        'price' => 89.90,
        'stock' => 150,
        'sku' => 'BIRD-SEED-001',
        'weight' => 2.0,
        'is_featured' => 1,
        'images' => [
            ['url' => 'https://images.unsplash.com/photo-1452570053594-1b985d6ea890?w=800&h=800&fit=crop', 'alt' => 'Kanarya Yemi']
        ]
    ],
    [
        'title' => 'Kuş Kafesi Büyük Boy',
        'slug' => 'kus-kafesi-buyuk-boy',
        'category_slug' => 'kus',
        'description' => 'Geniş ve ferah kuş kafesi. İçinde yemlik, suluk ve salıncak dahildir.',
        'short_description' => 'Geniş kuş kafesi seti',
        'price' => 449.90,
        'compare_price' => 549.90,
        'stock' => 25,
        'sku' => 'BIRD-CAGE-001',
        'weight' => 5.5,
        'images' => [
            ['url' => 'https://images.unsplash.com/photo-1562243061-2048e78e6d6b?w=800&h=800&fit=crop', 'alt' => 'Kuş Kafesi']
        ]
    ],
    
    // Balık ürünleri
    [
        'title' => 'Akvaryum Yem Çeşitleri',
        'slug' => 'akvaryum-yem-cesitleri',
        'category_slug' => 'balik',
        'description' => 'Balıklar için çeşitli yem seti. Pull yem, tablet yem ve canlı yem alternatifleri.',
        'short_description' => 'Çeşitli akvaryum yemi seti',
        'price' => 119.90,
        'stock' => 180,
        'sku' => 'FISH-FOOD-001',
        'weight' => 0.5,
        'images' => [
            ['url' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800&h=800&fit=crop', 'alt' => 'Akvaryum Yemi']
        ]
    ],
    [
        'title' => 'Akvaryum Filtresi ve Pompa',
        'slug' => 'akvaryum-filtresi-pompa',
        'category_slug' => 'balik',
        'description' => 'Güçlü akvaryum filtresi ve su pompası seti. Su temizliği için ideal.',
        'short_description' => 'Premium akvaryum filtre seti',
        'price' => 379.90,
        'compare_price' => 459.90,
        'stock' => 35,
        'sku' => 'FISH-FILTER-001',
        'weight' => 1.2,
        'images' => [
            ['url' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?w=800&h=800&fit=crop', 'alt' => 'Akvaryum Filtresi']
        ]
    ],
    
    // Ekstra ürünler
    [
        'title' => 'Pet Şampuanı ve Bakım Seti',
        'slug' => 'pet-sampani-bakim-seti',
        'category_slug' => 'kopek',
        'description' => 'Köpek ve kedi için özel şampuan, fırça ve bakım ürünleri seti.',
        'short_description' => 'Tam bakım seti',
        'price' => 199.90,
        'stock' => 90,
        'sku' => 'PET-GROOM-001',
        'weight' => 1.0,
        'images' => [
            ['url' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?w=800&h=800&fit=crop', 'alt' => 'Pet Bakım Seti']
        ]
    ],
    [
        'title' => 'Köpek Yatak ve Yastık',
        'slug' => 'kopek-yatak-yastik',
        'category_slug' => 'kopek',
        'description' => 'Rahat ve yıkanabilir köpek yatağı. Orta boy köpekler için idealdir.',
        'short_description' => 'Konforlu köpek yatağı',
        'price' => 329.90,
        'compare_price' => 399.90,
        'stock' => 55,
        'sku' => 'DOG-BED-001',
        'weight' => 2.5,
        'images' => [
            ['url' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?w=800&h=800&fit=crop', 'alt' => 'Köpek Yatağı']
        ]
    ],
    [
        'title' => 'Kedi Oyun Tüneli',
        'slug' => 'kedi-oyun-tuneli',
        'category_slug' => 'kedi',
        'description' => 'Kedinizin eğlenmesi için interaktif oyun tüneli. Çeşitli boyutlarda açıklıklar.',
        'short_description' => 'Eğlenceli oyun tüneli',
        'price' => 249.90,
        'stock' => 70,
        'sku' => 'CAT-TUNNEL-001',
        'weight' => 0.8,
        'images' => [
            ['url' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=800&h=800&fit=crop', 'alt' => 'Kedi Oyun Tüneli']
        ]
    ],
];

// Insert products
$insertedCount = 0;
foreach ($products as $productData) {
    $categoryId = $categories[$productData['category_slug']] ?? $categories['kopek'];
    
    // Check if product already exists
    $existing = $db->fetch("SELECT * FROM products WHERE slug = ?", [$productData['slug']]);
    if ($existing) {
        echo "⏭️  Skipping existing product: {$productData['title']}\n";
        continue;
    }
    
    // Insert product
    $productId = $db->insert('products', [
        'vendor_id' => $vendorId,
        'category_id' => $categoryId,
        'title' => $productData['title'],
        'slug' => $productData['slug'],
        'description' => $productData['description'],
        'short_description' => $productData['short_description'],
        'price' => $productData['price'],
        'compare_price' => $productData['compare_price'] ?? null,
        'stock' => $productData['stock'],
        'sku' => $productData['sku'],
        'weight' => $productData['weight'],
        'is_active' => 1,
        'is_featured' => $productData['is_featured'] ?? 0,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]);
    
    if ($productId) {
        echo "✅ Created product: {$productData['title']} (ID: $productId)\n";
        $insertedCount++;
        
        // Insert images
        if (isset($productData['images']) && !empty($productData['images'])) {
            foreach ($productData['images'] as $index => $imageData) {
                $db->insert('product_images', [
                    'product_id' => $productId,
                    'path' => $imageData['url'], // Using full URL from Unsplash
                    'alt_text' => $imageData['alt'],
                    'sort_order' => $index,
                    'is_primary' => $index === 0 ? 1 : 0,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
            echo "   📷 Added " . count($productData['images']) . " images\n";
        }
    } else {
        echo "❌ Failed to create product: {$productData['title']}\n";
    }
}

echo "\n✅ Product seeding completed!\n";
echo "📊 Total products inserted: $insertedCount\n";

