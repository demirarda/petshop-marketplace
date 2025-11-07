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
use App\Models\User;
use App\Models\Category;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Vet;

class DatabaseSeeder
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function run()
    {
        echo "Running migrations...\n";
        $this->db->runMigrations();
        
        echo "Seeding database...\n";

        $this->seedUsers();
        $this->seedCategories();
        $this->seedVendors();
        $this->seedProducts();
        $this->seedVets();

        echo "Database seeded successfully!\n";
    }

    private function seedUsers()
    {
        echo "Seeding users...\n";

        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@petshop.com',
                'phone' => '05551234567',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Test Customer',
                'email' => 'customer@petshop.com',
                'phone' => '05551234568',
                'password_hash' => password_hash('customer123', PASSWORD_DEFAULT),
                'role' => 'customer',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Test Vendor',
                'email' => 'vendor@petshop.com',
                'phone' => '05551234569',
                'password_hash' => password_hash('vendor123', PASSWORD_DEFAULT),
                'role' => 'vendor',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Test Vet',
                'email' => 'vet@petshop.com',
                'phone' => '05551234570',
                'password_hash' => password_hash('vet123', PASSWORD_DEFAULT),
                'role' => 'vet',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        foreach ($users as $userData) {
            // Check if user already exists
            $existingUser = $this->db->fetch(
                "SELECT id FROM users WHERE email = ?",
                [$userData['email']]
            );
            
            if (!$existingUser) {
                $this->db->insert('users', $userData);
            }
        }
    }

    private function seedCategories()
    {
        echo "Seeding categories...\n";

        $categories = [
            [
                'parent_id' => null,
                'name' => 'Köpek',
                'slug' => 'kopek',
                'description' => 'Köpekler için ürünler',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'parent_id' => null,
                'name' => 'Kedi',
                'slug' => 'kedi',
                'description' => 'Kediler için ürünler',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'parent_id' => null,
                'name' => 'Kuş',
                'slug' => 'kus',
                'description' => 'Kuşlar için ürünler',
                'sort_order' => 3,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'parent_id' => null,
                'name' => 'Balık',
                'slug' => 'balik',
                'description' => 'Balıklar için ürünler',
                'sort_order' => 4,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'parent_id' => null,
                'name' => 'Diğer',
                'slug' => 'diger',
                'description' => 'Diğer evcil hayvanlar için ürünler',
                'sort_order' => 5,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        foreach ($categories as $categoryData) {
            // Check if category already exists
            $existingCategory = $this->db->fetch(
                "SELECT id FROM categories WHERE slug = ?",
                [$categoryData['slug']]
            );
            
            if (!$existingCategory) {
                $this->db->insert('categories', $categoryData);
            }
        }

        // Add subcategories for Köpek
        $kopekId = $this->db->fetch("SELECT id FROM categories WHERE slug = 'kopek'")['id'];
        
        $subcategories = [
            [
                'parent_id' => $kopekId,
                'name' => 'Köpek Maması',
                'slug' => 'kopek-mamasi',
                'description' => 'Köpek mamaları',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'parent_id' => $kopekId,
                'name' => 'Köpek Oyuncağı',
                'slug' => 'kopek-oyuncagi',
                'description' => 'Köpek oyuncakları',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'parent_id' => $kopekId,
                'name' => 'Köpek Aksesuarı',
                'slug' => 'kopek-aksesuari',
                'description' => 'Köpek aksesuarları',
                'sort_order' => 3,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        foreach ($subcategories as $subcategoryData) {
            // Check if subcategory already exists
            $existingSubcategory = $this->db->fetch(
                "SELECT id FROM categories WHERE slug = ?",
                [$subcategoryData['slug']]
            );
            
            if (!$existingSubcategory) {
                $this->db->insert('categories', $subcategoryData);
            }
        }
    }

    private function seedVendors()
    {
        echo "Seeding vendors...\n";

        $vendorUser = $this->db->fetch("SELECT id FROM users WHERE email = 'vendor@petshop.com'");
        
        $vendors = [
            [
                'user_id' => $vendorUser['id'],
                'shop_name' => 'PetShop Mağazası',
                'description' => 'Evcil hayvanlar için kaliteli ürünler sunan güvenilir mağaza.',
                'tax_no' => '1234567890',
                'iban' => 'TR1234567890123456789012345',
                'status' => 'approved',
                'commission_rate' => 0.10,
                'balance' => 0.0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        foreach ($vendors as $vendorData) {
            // Check if vendor already exists
            $existingVendor = $this->db->fetch(
                "SELECT id FROM vendors WHERE user_id = ?",
                [$vendorData['user_id']]
            );
            
            if (!$existingVendor) {
                $this->db->insert('vendors', $vendorData);
            }
        }
    }

    private function seedProducts()
    {
        echo "Seeding products...\n";

        $vendor = $this->db->fetch("SELECT id FROM vendors WHERE shop_name = 'PetShop Mağazası'");
        $kopekMamasi = $this->db->fetch("SELECT id FROM categories WHERE slug = 'kopek-mamasi'");
        $kopekOyuncagi = $this->db->fetch("SELECT id FROM categories WHERE slug = 'kopek-oyuncagi'");

        $products = [
            [
                'vendor_id' => $vendor['id'],
                'category_id' => $kopekMamasi['id'],
                'title' => 'Royal Canin Köpek Maması',
                'slug' => 'royal-canin-kopek-mamasi',
                'description' => 'Yetişkin köpekler için özel olarak formüle edilmiş premium köpek maması.',
                'short_description' => 'Premium köpek maması',
                'price' => 299.99,
                'compare_price' => 349.99,
                'stock' => 50,
                'sku' => 'RC-KM-001',
                'weight' => 2.5,
                'is_active' => 1,
                'is_featured' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'vendor_id' => $vendor['id'],
                'category_id' => $kopekOyuncagi['id'],
                'title' => 'Köpek Oyuncağı Top',
                'slug' => 'kopek-oyuncagi-top',
                'description' => 'Dayanıklı kauçuktan üretilmiş, köpeklerin seveceği renkli top.',
                'short_description' => 'Dayanıklı köpek topu',
                'price' => 45.50,
                'compare_price' => null,
                'stock' => 100,
                'sku' => 'KO-T-001',
                'weight' => 0.3,
                'is_active' => 1,
                'is_featured' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'vendor_id' => $vendor['id'],
                'category_id' => $kopekMamasi['id'],
                'title' => 'Pro Plan Köpek Maması',
                'slug' => 'pro-plan-kopek-mamasi',
                'description' => 'Yavru köpekler için özel formülle üretilmiş besleyici mama.',
                'short_description' => 'Yavru köpek maması',
                'price' => 189.99,
                'compare_price' => 219.99,
                'stock' => 30,
                'sku' => 'PP-KM-002',
                'weight' => 1.5,
                'is_active' => 1,
                'is_featured' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        foreach ($products as $productData) {
            $this->db->insert('products', $productData);
        }
    }

    private function seedVets()
    {
        echo "Seeding vets...\n";

        $vetUser = $this->db->fetch("SELECT id FROM users WHERE email = 'vet@petshop.com'");

        $vets = [
            [
                'user_id' => $vetUser['id'],
                'clinic_name' => 'PetCare Veteriner Kliniği',
                'description' => 'Deneyimli veteriner hekimlerimizle evcil hayvanlarınızın sağlığı için buradayız.',
                'is_emergency' => 1,
                'phone' => '0212 555 0123',
                'email' => 'info@petcare.com',
                'city' => 'İstanbul',
                'district' => 'Beşiktaş',
                'address' => 'Barbaros Bulvarı No:123 Beşiktaş/İstanbul',
                'lat' => 41.0425,
                'lng' => 29.0075,
                'working_hours' => json_encode([
                    'monday' => ['start' => '09:00', 'end' => '18:00', 'closed' => false],
                    'tuesday' => ['start' => '09:00', 'end' => '18:00', 'closed' => false],
                    'wednesday' => ['start' => '09:00', 'end' => '18:00', 'closed' => false],
                    'thursday' => ['start' => '09:00', 'end' => '18:00', 'closed' => false],
                    'friday' => ['start' => '09:00', 'end' => '18:00', 'closed' => false],
                    'saturday' => ['start' => '10:00', 'end' => '16:00', 'closed' => false],
                    'sunday' => ['start' => '10:00', 'end' => '14:00', 'closed' => false]
                ]),
                'services' => json_encode(['Genel Muayene', 'Aşı', 'Cerrahi', 'Diş Temizliği', 'Acil Müdahale']),
                'license_number' => 'VET123456',
                'experience_years' => 15,
                'rating' => 4.8,
                'review_count' => 127,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        foreach ($vets as $vetData) {
            $this->db->insert('vets', $vetData);
        }
    }
}

// Run seeder if called directly
if (php_sapi_name() === 'cli') {
    $seeder = new DatabaseSeeder();
    $seeder->run();
}
