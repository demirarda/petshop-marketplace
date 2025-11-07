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

echo "🌱 Starting appointments seeding...\n";

// 1. Create/Get vet users
$vetUsers = [];
$userEmails = ['vet1@example.com', 'vet2@example.com', 'vet3@example.com', 'vet4@example.com'];

foreach ($userEmails as $email) {
    $user = $db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
    if (!$user) {
        $userId = $db->insert('users', [
            'name' => 'Veteriner ' . substr($email, 4, 1),
            'email' => $email,
            'role' => 'vet',
            'phone' => '+90 555 ' . rand(100, 999) . ' ' . rand(1000, 9999),
            'password_hash' => password_hash('password', PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s')
        ]);
        echo "✅ Created vet user: $email (ID: $userId)\n";
        $vetUsers[] = ['id' => $userId, 'email' => $email];
    } else {
        echo "✅ Using existing user: $email (ID: {$user['id']})\n";
        $vetUsers[] = ['id' => $user['id'], 'email' => $email];
    }
}

// 2. Create vets
$vetsData = [
    [
        'clinic_name' => 'PetCare Veteriner Kliniği',
        'description' => 'Deneyimli veteriner hekimlerimizle evcil hayvanlarınızın sağlığı için buradayız. 7/24 acil servis hizmetimiz mevcuttur.',
        'is_emergency' => 1,
        'phone' => '0212 555 0123',
        'email' => 'info@petcare.com',
        'city' => 'İstanbul',
        'district' => 'Beşiktaş',
        'address' => 'Barbaros Bulvarı No:123 Beşiktaş/İstanbul',
        'lat' => 41.0425,
        'lng' => 29.0075,
        'services' => 'Genel Muayene, Aşı, Cerrahi, Diş Temizliği, Acil Müdahale, Radyoloji',
        'license_number' => 'VET123456',
        'experience_years' => 15,
        'rating' => 4.8,
        'review_count' => 127
    ],
    [
        'clinic_name' => 'Hayvan Dostu Veteriner',
        'description' => 'Köpek, kedi ve küçük hayvanlar için profesyonel veteriner hizmetleri. Modern ekipmanlar ve deneyimli ekibimizle hizmetinizdeyiz.',
        'is_emergency' => 0,
        'phone' => '0216 555 0456',
        'email' => 'info@hayvandostu.com',
        'city' => 'İstanbul',
        'district' => 'Kadıköy',
        'address' => 'Bağdat Caddesi No:456 Kadıköy/İstanbul',
        'lat' => 40.9845,
        'lng' => 29.0195,
        'services' => 'Genel Muayene, Aşı, Kontrol, Beslenme Danışmanlığı',
        'license_number' => 'VET789012',
        'experience_years' => 10,
        'rating' => 4.6,
        'review_count' => 89
    ],
    [
        'clinic_name' => 'Ankara Veteriner Merkezi',
        'description' => 'Ankara\'nın en modern veteriner kliniği. Büyük ve küçük hayvanlar için tam teşekküllü hizmet.',
        'is_emergency' => 1,
        'phone' => '0312 555 0789',
        'email' => 'info@ankara-vet.com',
        'city' => 'Ankara',
        'district' => 'Çankaya',
        'address' => 'Atatürk Bulvarı No:789 Çankaya/Ankara',
        'lat' => 39.9208,
        'lng' => 32.8541,
        'services' => 'Genel Muayene, Cerrahi, Acil Müdahale, Laboratuvar, Ultrason',
        'license_number' => 'VET345678',
        'experience_years' => 20,
        'rating' => 4.9,
        'review_count' => 203
    ],
    [
        'clinic_name' => 'İzmir Hayvan Hastanesi',
        'description' => 'İzmir\'de 24 saat hizmet veren veteriner kliniği. Tüm hayvan türleri için uzman kadromuzla hizmetinizdeyiz.',
        'is_emergency' => 1,
        'phone' => '0232 555 0321',
        'email' => 'info@izmir-vet.com',
        'city' => 'İzmir',
        'district' => 'Konak',
        'address' => 'Kordonboyu No:321 Konak/İzmir',
        'lat' => 38.4237,
        'lng' => 27.1428,
        'services' => 'Genel Muayene, Aşı, Cerrahi, Diş Temizliği, Acil Müdahale, Radyoloji, Kan Tahlili',
        'license_number' => 'VET901234',
        'experience_years' => 12,
        'rating' => 4.7,
        'review_count' => 156
    ]
];

$createdVets = [];
foreach ($vetsData as $index => $vetData) {
    $user = $vetUsers[$index] ?? $vetUsers[0];
    
    // Check if vet already exists
    $existingVet = $db->fetch("SELECT * FROM vets WHERE clinic_name = ?", [$vetData['clinic_name']]);
    if ($existingVet) {
        echo "✅ Vet already exists: {$vetData['clinic_name']} (ID: {$existingVet['id']})\n";
        $createdVets[] = $existingVet['id'];
        continue;
    }
    
    $vetId = $db->insert('vets', array_merge($vetData, [
        'user_id' => $user['id'],
        'is_active' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]));
    
    echo "✅ Created vet: {$vetData['clinic_name']} (ID: $vetId)\n";
    $createdVets[] = $vetId;
}

// 3. Get regular users for appointments
$regularUsers = $db->fetchAll("SELECT id FROM users WHERE role = 'customer' OR role = 'user' LIMIT 5");
if (empty($regularUsers)) {
    // Create a test customer user
    $customerId = $db->insert('users', [
        'name' => 'Test Müşteri',
        'email' => 'customer@example.com',
        'role' => 'customer',
        'phone' => '+90 555 123 4567',
        'password_hash' => password_hash('password', PASSWORD_DEFAULT),
        'created_at' => date('Y-m-d H:i:s')
    ]);
    echo "✅ Created test customer user (ID: $customerId)\n";
    $regularUsers = [['id' => $customerId]];
}

// 4. Create sample appointments
$petNames = ['Max', 'Luna', 'Charlie', 'Bella', 'Milo', 'Daisy', 'Rocky', 'Lucy', 'Buddy', 'Zoe'];
$petTypes = ['Köpek', 'Kedi', 'Köpek', 'Kedi', 'Köpek', 'Kedi', 'Köpek', 'Kedi', 'Köpek', 'Kedi'];
$petBreeds = ['Golden Retriever', 'British Shorthair', 'Labrador', 'Persian', 'German Shepherd', 'Maine Coon', 'Bulldog', 'Siamese', 'Husky', 'Ragdoll'];
$statuses = ['pending', 'confirmed', 'confirmed', 'completed', 'completed'];
$reasons = [
    'Genel kontrol muayenesi',
    'Aşı randevusu',
    'Köpek diş temizliği',
    'Kedi aşı takibi',
    'Yıllık sağlık kontrolü',
    'Acil muayene',
    'Ameliyat öncesi kontrol',
    'Beslenme danışmanlığı',
    'Davranış sorunları',
    'Deri problemi'
];

$appointmentsCreated = 0;
for ($i = 0; $i < 20; $i++) {
    $vetId = $createdVets[array_rand($createdVets)];
    $userId = $regularUsers[array_rand($regularUsers)]['id'];
    
    // Create random dates in the future (next 30 days)
    $daysAhead = rand(1, 30);
    $hour = rand(9, 17);
    $minute = [0, 30][rand(0, 1)];
    
    $startTime = date('Y-m-d H:i:s', strtotime("+$daysAhead days $hour:$minute:00"));
    $endTime = date('Y-m-d H:i:s', strtotime($startTime . ' +30 minutes'));
    
    $petIndex = $i % count($petNames);
    $status = $statuses[array_rand($statuses)];
    $reason = $reasons[array_rand($reasons)];
    
    $appointmentData = [
        'vet_id' => $vetId,
        'user_id' => $userId,
        'start_time' => $startTime,
        'end_time' => $endTime,
        'duration_minutes' => 30,
        'status' => $status,
        'pet_name' => $petNames[$petIndex],
        'pet_type' => $petTypes[$petIndex],
        'pet_breed' => $petBreeds[$petIndex],
        'pet_age_months' => rand(6, 120),
        'notes' => $reason,
        'created_at' => date('Y-m-d H:i:s', strtotime("-" . rand(1, 10) . " days")),
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    // Add cancellation info if cancelled
    if ($status === 'cancelled') {
        $appointmentData['cancelled_at'] = date('Y-m-d H:i:s', strtotime($startTime . ' -1 day'));
        $appointmentData['cancelled_by'] = $userId;
        $appointmentData['cancellation_reason'] = 'Plan değişikliği';
    }
    
    $appointmentId = $db->insert('appointments', $appointmentData);
    if ($appointmentId) {
        $appointmentsCreated++;
    }
}

echo "✅ Created $appointmentsCreated appointments\n";
echo "🎉 Appointments seeding completed!\n";

