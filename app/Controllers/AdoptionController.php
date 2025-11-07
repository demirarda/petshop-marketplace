<?php

namespace App\Controllers;

use App\Models\AdoptionPost;

class AdoptionController extends Controller
{
    public function index()
    {
        // Get filter parameters
        $petType = $_GET['pet_type'] ?? null;
        $location = $_GET['location'] ?? null;
        $search = $_GET['search'] ?? null;
        // Ücret filtresi kaldırıldı - tüm ilanlar ücretsiz
        // $isFree = isset($_GET['is_free']) ? (int)$_GET['is_free'] : null;
        $gender = $_GET['gender'] ?? null;

        $db = \Core\Database::getInstance();
        
        // Build query
        $conditions = ["a.status = 'available'"];
        $params = [];

        if ($petType) {
            $conditions[] = "a.pet_type = ?";
            $params[] = $petType;
        }

        if ($location) {
            $conditions[] = "a.location LIKE ?";
            $params[] = '%' . $location . '%';
        }

        if ($search) {
            $conditions[] = "(a.title LIKE ? OR a.description LIKE ? OR a.breed LIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        // Ücret filtresi kaldırıldı - tüm ilanlar ücretsiz
        // if ($isFree !== null) {
        //     $conditions[] = "a.is_free = ?";
        //     $params[] = $isFree;
        // }

        if ($gender) {
            $conditions[] = "a.gender = ?";
            $params[] = $gender;
        }

        $whereClause = implode(' AND ', $conditions);

        $adoptions = $db->fetchAll(
            "SELECT a.*, u.name as owner_name, u.phone as owner_phone 
             FROM adoption_posts a
             LEFT JOIN users u ON a.user_id = u.id
             WHERE {$whereClause}
             ORDER BY a.is_urgent DESC, a.created_at DESC",
            $params
        );

        // Get statistics
        $stats = $db->fetch(
            "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN adoption_posts.pet_type = 'dog' THEN 1 ELSE 0 END) as dogs,
                SUM(CASE WHEN adoption_posts.pet_type = 'cat' THEN 1 ELSE 0 END) as cats,
                SUM(CASE WHEN adoption_posts.pet_type = 'bird' THEN 1 ELSE 0 END) as birds,
                SUM(CASE WHEN adoption_posts.is_free = 1 THEN 1 ELSE 0 END) as free
             FROM adoption_posts 
             WHERE adoption_posts.status = 'available'"
        );

        // Check if request wants JSON
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        if (strpos($acceptHeader, 'application/json') !== false || (isset($_GET['format']) && $_GET['format'] === 'json')) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'adoptions' => $adoptions,
                'stats' => $stats
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $data = [
            'adoptions' => $adoptions,
            'stats' => $stats,
            'filters' => [
                'pet_type' => $petType,
                'location' => $location,
                'search' => $search,
                'gender' => $gender
            ]
        ];

        $title = 'Sahiplendirme İlanları';
        $site_name = 'PetShop Marketplace';
        $site_description = 'Evcil hayvan sahiplendirme ilanları';
        $user = \Core\Auth::user();
        
        \Core\View::render('adoption/index', $data, [
            'title' => $title,
            'site_name' => $site_name,
            'site_description' => $site_description,
            'user' => $user
        ]);
    }

    public function show($id)
    {
        $db = \Core\Database::getInstance();
        $adoptionResult = $db->fetch(
            "SELECT a.*, u.name as owner_name, u.phone as owner_phone, u.email as owner_email
             FROM adoption_posts a
             LEFT JOIN users u ON a.user_id = u.id
             WHERE a.id = ?",
            [$id]
        );

        if (!$adoptionResult) {
            $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
            if (strpos($acceptHeader, 'application/json') !== false || (isset($_GET['format']) && $_GET['format'] === 'json')) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Sahiplendirme ilanı bulunamadı'
                ], JSON_UNESCAPED_UNICODE);
                return;
            }
            $this->notFound();
            return;
        }

        // Increment view count
        $db->query(
            "UPDATE adoption_posts SET view_count = view_count + 1 WHERE id = ?",
            [$id]
        );
        $adoptionResult['view_count'] = ($adoptionResult['view_count'] ?? 0) + 1;

        // Get similar adoptions
        $similarAdoptions = $db->fetchAll(
            "SELECT a.*, u.name as owner_name 
             FROM adoption_posts a
             LEFT JOIN users u ON a.user_id = u.id
             WHERE a.status = 'available' 
             AND a.pet_type = ? 
             AND a.id != ?
             ORDER BY a.created_at DESC
             LIMIT 4",
            [$adoptionResult['pet_type'], $id]
        );

        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        if (strpos($acceptHeader, 'application/json') !== false || (isset($_GET['format']) && $_GET['format'] === 'json')) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'adoption' => $adoptionResult,
                'similar' => $similarAdoptions
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $data = [
            'adoption' => $adoptionResult,
            'similar' => $similarAdoptions
        ];

        $title = htmlspecialchars($adoptionResult['title']) . ' - Sahiplendirme';
        $site_name = 'PetShop Marketplace';
        $site_description = htmlspecialchars(mb_substr($adoptionResult['description'], 0, 160));
        $user = \Core\Auth::user();
        
        \Core\View::render('adoption/show', $data, [
            'title' => $title,
            'site_name' => $site_name,
            'site_description' => $site_description,
            'user' => $user
        ]);
    }

    public function create()
    {
        if (!\Core\Auth::check()) {
            header('Location: /auth/login?redirect=' . urlencode('/adoption/create'));
            exit;
        }

        // Sadece müşteri rolü sahiplendirme ilanı ekleyebilir
        if (!\Core\Auth::isCustomer()) {
            http_response_code(403);
            $title = 'Erişim Reddedildi';
            $site_name = 'PetShop Marketplace';
            $site_description = 'Erişim reddedildi';
            $user = \Core\Auth::user();
            
            \Core\View::render('errors/403', [
                'message' => 'Sahiplendirme ilanı eklemek için müşteri hesabı ile giriş yapmanız gerekiyor.'
            ], [
                'title' => $title,
                'site_name' => $site_name,
                'site_description' => $site_description,
                'user' => $user
            ]);
            return;
        }

        $title = 'Yeni Sahiplendirme İlanı';
        $site_name = 'PetShop Marketplace';
        $site_description = 'Evcil hayvan sahiplendirme ilanı oluştur';
        $user = \Core\Auth::user();

        \Core\View::render('adoption/create', [], [
            'title' => $title,
            'site_name' => $site_name,
            'site_description' => $site_description,
            'user' => $user
        ]);
    }

    public function store()
    {
        if (!\Core\Auth::check()) {
            $this->json(['success' => false, 'message' => 'Giriş yapmanız gerekiyor.'], 401);
            return;
        }

        // Sadece müşteri rolü sahiplendirme ilanı ekleyebilir
        if (!\Core\Auth::isCustomer()) {
            $this->json(['success' => false, 'message' => 'Sahiplendirme ilanı eklemek için müşteri hesabı ile giriş yapmanız gerekiyor.'], 403);
            return;
        }

        $input = $_POST;
        
        // Validation
        $required = ['title', 'pet_type', 'description', 'location', 'contact_phone'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                $this->json(['success' => false, 'message' => 'Lütfen tüm zorunlu alanları doldurun.'], 400);
                return;
            }
        }

        $db = \Core\Database::getInstance();
        
        try {
            // Handle file upload
            $photoPath = null;
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = BASE_PATH . '/public/uploads/adoptions/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '.' . $extension;
                $targetPath = $uploadDir . $filename;
                
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
                    $photoPath = $filename;
                }
            }

            // Handle additional photos
            $additionalPhotos = [];
            if (isset($_FILES['additional_photos']) && is_array($_FILES['additional_photos']['name'])) {
                for ($i = 0; $i < count($_FILES['additional_photos']['name']); $i++) {
                    if ($_FILES['additional_photos']['error'][$i] === UPLOAD_ERR_OK) {
                        $uploadDir = BASE_PATH . '/public/uploads/adoptions/';
                        $extension = pathinfo($_FILES['additional_photos']['name'][$i], PATHINFO_EXTENSION);
                        $filename = uniqid() . '.' . $extension;
                        $targetPath = $uploadDir . $filename;
                        
                        if (move_uploaded_file($_FILES['additional_photos']['tmp_name'][$i], $targetPath)) {
                            $additionalPhotos[] = $filename;
                        }
                    }
                }
            }

            // Sahiplendirme her zaman ücretsiz
            $isFree = 1;
            $adoptionFee = 0;

            $id = $db->insert('adoption_posts', [
                'user_id' => \Core\Auth::user()->id,
                'title' => $input['title'],
                'pet_type' => $input['pet_type'],
                'breed' => $input['breed'] ?? null,
                'age_months' => !empty($input['age_months']) ? (int)$input['age_months'] : null,
                'gender' => $input['gender'] ?? 'unknown',
                'size' => $input['size'] ?? 'medium',
                'weight' => !empty($input['weight']) ? (float)$input['weight'] : null,
                'color' => $input['color'] ?? null,
                'location' => $input['location'],
                'address' => $input['address'] ?? null,
                'lat' => !empty($input['lat']) ? (float)$input['lat'] : null,
                'lng' => !empty($input['lng']) ? (float)$input['lng'] : null,
                'description' => $input['description'],
                'health_info' => $input['health_info'] ?? null,
                'care_requirements' => $input['care_requirements'] ?? null,
                'photo_path' => $photoPath,
                'additional_photos' => !empty($additionalPhotos) ? json_encode($additionalPhotos) : null,
                'contact_phone' => $input['contact_phone'],
                'contact_email' => $input['contact_email'] ?? null,
                'is_free' => $isFree,
                'adoption_fee' => $adoptionFee,
                'status' => 'available',
                'is_urgent' => isset($input['is_urgent']) ? 1 : 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            $this->json([
                'success' => true,
                'message' => 'Sahiplendirme ilanı başarıyla oluşturuldu!',
                'id' => $id
            ]);
        } catch (\Exception $e) {
            $this->json([
                'success' => false,
                'message' => 'Bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    public function myAdoptions()
    {
        if (!\Core\Auth::check()) {
            header('Location: /auth/login');
            exit;
        }

        $db = \Core\Database::getInstance();
        $adoptions = $db->fetchAll(
            "SELECT * FROM adoption_posts 
             WHERE user_id = ? 
             ORDER BY adoption_posts.created_at DESC",
            [\Core\Auth::user()->id]
        );

        $title = 'Sahiplendirme İlanlarım';
        $site_name = 'PetShop Marketplace';
        $site_description = 'Sahiplendirme ilanlarınızı yönetin';
        $user = \Core\Auth::user();

        \Core\View::render('adoption/my-adoptions', [
            'adoptions' => $adoptions
        ], [
            'title' => $title,
            'site_name' => $site_name,
            'site_description' => $site_description,
            'user' => $user
        ]);
    }

    public function updateStatus($id)
    {
        if (!\Core\Auth::check()) {
            $this->json(['success' => false, 'message' => 'Giriş yapmanız gerekiyor.'], 401);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $status = $input['status'] ?? null;

        if (!in_array($status, ['available', 'pending', 'adopted', 'cancelled'])) {
            $this->json(['success' => false, 'message' => 'Geçersiz durum.'], 400);
            return;
        }

        $db = \Core\Database::getInstance();
        
        // Check ownership
        $adoption = $db->fetch(
            "SELECT * FROM adoption_posts WHERE id = ? AND user_id = ?",
            [$id, \Core\Auth::user()->id]
        );

        if (!$adoption) {
            $this->json(['success' => false, 'message' => 'İlan bulunamadı veya yetkiniz yok.'], 404);
            return;
        }

        $db->query(
            "UPDATE adoption_posts SET status = ?, updated_at = ? WHERE id = ?",
            [$status, date('Y-m-d H:i:s'), $id]
        );

        $this->json([
            'success' => true,
            'message' => 'Durum güncellendi!'
        ]);
    }
}

