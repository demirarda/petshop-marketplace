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

// Get a user ID (use first user or create a test user)
$user = $db->fetch("SELECT id FROM users LIMIT 1");
if (!$user) {
    // Try to create a test user if none exists
    try {
        // Check users table structure
        $columns = $db->getTableInfo('users');
        $emailCol = 'email';
        $nameCol = 'name';
        
        // Try to insert a test user (password: password123)
        $testUserId = $db->insert('users', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'customer',
            'phone' => '0532 123 4567',
            'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s')
        ]);
        $userId = $testUserId;
        echo "Created test user with ID: {$userId}\n";
    } catch (Exception $e) {
        echo "Error: No users found and cannot create test user: " . $e->getMessage() . "\n";
        echo "Please create a user first through the registration system.\n";
        exit(1);
    }
} else {
    $userId = $user['id'];
    echo "Using existing user ID: {$userId}\n";
}

echo "Seeding adoption posts...\n";

$adoptionPosts = [
    [
        'user_id' => $userId,
        'title' => 'Sevimli Golden Retriever Sahiplendirilecek',
        'pet_type' => 'dog',
        'breed' => 'Golden Retriever',
        'age_months' => 18,
        'gender' => 'male',
        'size' => 'large',
        'weight' => 28.5,
        'color' => 'Altın sarısı',
        'location' => 'İstanbul, Kadıköy',
        'address' => 'Fenerbahçe Mahallesi, Bağdat Caddesi',
        'description' => '2 yaşında, çok sevecen ve oyuncu bir Golden Retriever. Çocuklarla çok iyi anlaşır, eğitimli ve tuvalet eğitimi tamamlanmış. Aşıları yapılmış, sağlıklı. Sahibimizin iş değişikliği nedeniyle maalesef bakamıyoruz. Yeni sahibine çok mutlu olacak.',
        'health_info' => 'Tüm aşıları yapılmış, son muayenesi 1 ay önce. Mikroçipli. Hiçbir sağlık sorunu yok.',
        'care_requirements' => 'Günlük yürüyüş ve oyun ihtiyacı var. Evde yalnız bırakılabiliyor ama sosyal bir köpek.',
        'contact_phone' => '0532 123 4567',
        'contact_email' => 'example@email.com',
        'is_free' => 1,
        'adoption_fee' => 0,
        'status' => 'available',
        'is_urgent' => 0
    ],
    [
        'user_id' => $userId,
        'title' => 'Sakin ve Uyumlu Tekir Kedi',
        'pet_type' => 'cat',
        'breed' => 'Tekir',
        'age_months' => 24,
        'gender' => 'female',
        'size' => 'medium',
        'weight' => 4.2,
        'color' => 'Siyah-beyaz',
        'location' => 'Ankara, Çankaya',
        'address' => 'Kızılay, Atatürk Bulvarı',
        'description' => '2 yaşında, sakin ve sevecen bir kedi. Apartman hayatına uyumlu, çocuklarla iyi geçiniyor. Tuvalet eğitimi tam, temizlik konusunda çok düzenli.',
        'health_info' => 'Aşıları güncel, kısırlaştırılmış. Sağlık problemi yok.',
        'care_requirements' => 'Günlük mama ve su, kum kabı temizliği yeterli. İç mekan kedisi.',
        'contact_phone' => '0533 234 5678',
        'contact_email' => 'example2@email.com',
        'is_free' => 1,
        'adoption_fee' => 0,
        'status' => 'available',
        'is_urgent' => 0
    ],
    [
        'user_id' => $userId,
        'title' => 'ACİL: Yavru Labradoodle Sahiplendirilecek',
        'pet_type' => 'dog',
        'breed' => 'Labradoodle',
        'age_months' => 8,
        'gender' => 'female',
        'size' => 'medium',
        'weight' => 12.0,
        'color' => 'Krem rengi',
        'location' => 'İzmir, Konak',
        'address' => 'Alsancak, Kordon',
        'description' => '8 aylık çok sevimli bir Labradoodle. Çok aktif ve oyuncu, eğitime açık. Sahibimiz yurtdışına taşınıyor, acil sahiplendirme gerekiyor.',
        'health_info' => 'Aşıları tamamlanmış, sağlıklı. Mikroçipli.',
        'care_requirements' => 'Günlük egzersiz ihtiyacı var. Yavru olduğu için özel ilgi gerekiyor.',
        'contact_phone' => '0534 345 6789',
        'contact_email' => 'example3@email.com',
        'is_free' => 1,
        'adoption_fee' => 0,
        'status' => 'available',
        'is_urgent' => 1
    ],
    [
        'user_id' => $userId,
        'title' => 'Muhabbet Kuşu - Sarı Kanarya',
        'pet_type' => 'bird',
        'breed' => 'Kanarya',
        'age_months' => 12,
        'gender' => 'male',
        'size' => 'small',
        'weight' => 0.03,
        'color' => 'Sarı',
        'location' => 'Bursa, Nilüfer',
        'address' => 'Uludağ Üniversitesi Çevresi',
        'description' => '1 yaşında, çok güzel öten bir kanarya. Kafes hayatına alışkın, sessiz bir ortamda mutlu.',
        'health_info' => 'Sağlıklı, düzenli veteriner kontrolleri yapılıyor.',
        'care_requirements' => 'Günlük yem ve su değişimi, haftalık kafes temizliği.',
        'contact_phone' => '0535 456 7890',
        'contact_email' => 'example4@email.com',
        'is_free' => 1,
        'adoption_fee' => 0,
        'status' => 'available',
        'is_urgent' => 0
    ],
    [
        'user_id' => $userId,
        'title' => 'Yavru Sarman Kedi - 3 Aylık',
        'pet_type' => 'cat',
        'breed' => 'Sarman',
        'age_months' => 3,
        'gender' => 'male',
        'size' => 'small',
        'weight' => 1.5,
        'color' => 'Turuncu-beyaz',
        'location' => 'Antalya, Muratpaşa',
        'address' => 'Lara, Atatürk Caddesi',
        'description' => '3 aylık çok sevimli bir yavru kedi. Çok oyuncu ve meraklı. Yeni sahibine çok bağlanacak.',
        'health_info' => 'İlk aşıları yapıldı, sağlıklı. Kısırlaştırma için henüz erken.',
        'care_requirements' => 'Yavru mama, sık yem verme gerekiyor. Özel ilgi ve bakım şart.',
        'contact_phone' => '0536 567 8901',
        'contact_email' => 'example5@email.com',
        'is_free' => 1,
        'adoption_fee' => 0,
        'status' => 'available',
        'is_urgent' => 0
    ],
    [
        'user_id' => $userId,
        'title' => 'Eğitimli Border Collie Sahiplendirilecek',
        'pet_type' => 'dog',
        'breed' => 'Border Collie',
        'age_months' => 36,
        'gender' => 'male',
        'size' => 'medium',
        'weight' => 20.0,
        'color' => 'Siyah-beyaz',
        'location' => 'İstanbul, Beşiktaş',
        'address' => 'Ortaköy, Kuruçeşme',
        'description' => '3 yaşında, çok eğitimli ve zeki bir Border Collie. Komutları çok iyi biliyor, çocuklarla harika anlaşıyor. Aktif bir yaşam tarzı olan aileler için ideal.',
        'health_info' => 'Tüm sağlık kontrolleri yapılmış, aşıları güncel. Mikroçipli.',
        'care_requirements' => 'Günlük yoğun egzersiz ve mental stimülasyon gerekiyor. Bahçeli ev tercih edilir.',
        'contact_phone' => '0537 678 9012',
        'contact_email' => 'example6@email.com',
        'is_free' => 1,
        'adoption_fee' => 0,
        'status' => 'available',
        'is_urgent' => 0
    ],
    [
        'user_id' => $userId,
        'title' => 'Bakımlı Pers Kedisi',
        'pet_type' => 'cat',
        'breed' => 'Persian',
        'age_months' => 30,
        'gender' => 'female',
        'size' => 'medium',
        'weight' => 4.5,
        'color' => 'Beyaz',
        'location' => 'İstanbul, Şişli',
        'address' => 'Nişantaşı, Teşvikiye Caddesi',
        'description' => '2.5 yaşında, çok bakımlı ve sakin bir Pers kedisi. Uzun tüylü, düzenli bakım yapılıyor. Apartman hayatına çok uyumlu.',
        'health_info' => 'Aşıları güncel, kısırlaştırılmış. Sağlık problemi yok.',
        'care_requirements' => 'Haftalık tüy bakımı gerekiyor. Düzenli fırçalama şart.',
        'contact_phone' => '0538 789 0123',
        'contact_email' => 'example7@email.com',
        'is_free' => 0,
        'adoption_fee' => 500,
        'status' => 'available',
        'is_urgent' => 0
    ],
    [
        'user_id' => $userId,
        'title' => 'Aktif Jack Russell Terrier',
        'pet_type' => 'dog',
        'breed' => 'Jack Russell Terrier',
        'age_months' => 15,
        'gender' => 'male',
        'size' => 'small',
        'weight' => 6.5,
        'color' => 'Beyaz-kahverengi',
        'location' => 'Ankara, Keçiören',
        'address' => 'Aktepe Mahallesi',
        'description' => '1 yaşında, çok enerjik ve oyuncu bir Jack Russell. Çok zeki, eğitime açık. Aktif bir yaşam tarzı olanlar için mükemmel.',
        'health_info' => 'Aşıları tamamlanmış, sağlıklı.',
        'care_requirements' => 'Günlük yoğun egzersiz gerekiyor. Bahçeli ev veya düzenli park yürüyüşü şart.',
        'contact_phone' => '0539 890 1234',
        'contact_email' => 'example8@email.com',
        'is_free' => 1,
        'adoption_fee' => 0,
        'status' => 'available',
        'is_urgent' => 0
    ],
    [
        'user_id' => $userId,
        'title' => 'Sakin Yaşlı Kedi - 10 Yaşında',
        'pet_type' => 'cat',
        'breed' => 'Tekir',
        'age_months' => 120,
        'gender' => 'female',
        'size' => 'medium',
        'weight' => 4.0,
        'color' => 'Gri',
        'location' => 'İzmir, Bornova',
        'address' => 'Evka 3, 167 Sokak',
        'description' => '10 yaşında, çok sakin ve sevecen bir kedi. Yaşlı kediler de sevgiyi hak ediyor. Apartman hayatına çok uyumlu, sessiz bir ortamda mutlu oluyor.',
        'health_info' => 'Yaşlı kedi olduğu için düzenli veteriner kontrolleri yapılıyor. Sağlık durumu iyi.',
        'care_requirements' => 'Yaşlı kedi maması, özel ilgi gerekiyor. Sessiz bir ortam tercih eder.',
        'contact_phone' => '0540 901 2345',
        'contact_email' => 'example9@email.com',
        'is_free' => 1,
        'adoption_fee' => 0,
        'status' => 'available',
        'is_urgent' => 1
    ],
    [
        'user_id' => $userId,
        'title' => 'Golden Retriever Yavru - 5 Aylık',
        'pet_type' => 'dog',
        'breed' => 'Golden Retriever',
        'age_months' => 5,
        'gender' => 'female',
        'size' => 'medium',
        'weight' => 15.0,
        'color' => 'Altın sarısı',
        'location' => 'Antalya, Konyaaltı',
        'address' => 'Liman Caddesi',
        'description' => '5 aylık çok sevimli bir Golden Retriever yavrusu. Çok oyuncu ve meraklı, eğitime çok açık. Yeni sahibine çok bağlanacak.',
        'health_info' => 'Aşıları devam ediyor, sağlıklı. Mikroçipli.',
        'care_requirements' => 'Yavru köpek maması, sık yem verme. Eğitim ve sosyalleşme çok önemli.',
        'contact_phone' => '0541 012 3456',
        'contact_email' => 'example10@email.com',
        'is_free' => 0,
        'adoption_fee' => 1000,
        'status' => 'available',
        'is_urgent' => 0
    ]
];

$count = 0;
foreach ($adoptionPosts as $post) {
    try {
        $post['created_at'] = date('Y-m-d H:i:s', strtotime('-' . rand(1, 90) . ' days'));
        $post['updated_at'] = $post['created_at'];
        $post['view_count'] = rand(5, 150);
        $post['inquiry_count'] = rand(0, 20);
        
        $db->insert('adoption_posts', $post);
        $count++;
        echo "✓ Added: {$post['title']}\n";
    } catch (Exception $e) {
        echo "✗ Error adding {$post['title']}: " . $e->getMessage() . "\n";
    }
}

echo "\n✅ Successfully added {$count} adoption posts!\n";

