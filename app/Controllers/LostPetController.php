<?php

namespace App\Controllers;

use App\Models\LostPost;

class LostPetController extends Controller
{
    public function index()
    {
        // Get all active lost pet posts using Core Database
        $db = \Core\Database::getInstance();
        $lostPets = $db->fetchAll(
            "SELECT lp.*, u.name as owner_name, u.phone as owner_phone 
             FROM lost_posts lp 
             LEFT JOIN users u ON lp.user_id = u.id 
             WHERE lp.status != 'closed' 
             ORDER BY lp.created_at DESC"
        );

        // Check if request wants JSON
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        if (strpos($acceptHeader, 'application/json') !== false || (isset($_GET['format']) && $_GET['format'] === 'json')) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'lostPets' => $lostPets
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $data = [
            'lostPets' => $lostPets
        ];

        // Set layout variables
        $title = 'Kayıp Hayvanlar';
        $site_name = 'PetShop Marketplace';
        $site_description = 'Evcil hayvan sahipleri için pazar yeri';
        $user = \Core\Auth::user();
        
        // Render the lost pets view
        \Core\View::render('lost-pets/index', $data, [
            'title' => $title,
            'site_name' => $site_name,
            'site_description' => $site_description,
            'user' => $user
        ]);
    }

    public function show($id)
    {
        // Use Core Database
        $db = \Core\Database::getInstance();
        $lostPetResult = $db->fetch(
            "SELECT lp.*, u.name as owner_name, u.phone as owner_phone 
             FROM lost_posts lp 
             LEFT JOIN users u ON lp.user_id = u.id 
             WHERE lp.id = ?",
            [$id]
        );

        if (!$lostPetResult) {
            // Check if request wants JSON
            $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
            if (strpos($acceptHeader, 'application/json') !== false || (isset($_GET['format']) && $_GET['format'] === 'json')) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Kayıp pet bulunamadı'
                ], JSON_UNESCAPED_UNICODE);
                return;
            }
            $this->notFound();
            return;
        }

        // Check if request wants JSON
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        if (strpos($acceptHeader, 'application/json') !== false || (isset($_GET['format']) && $_GET['format'] === 'json')) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'lostPet' => $lostPetResult
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $data = [
            'lostPet' => $lostPetResult
        ];

        // Set layout variables
        $title = htmlspecialchars($lostPetResult['title']) . ' - Kayıp Hayvan';
        $site_name = 'PetShop Marketplace';
        $site_description = 'Evcil hayvan sahipleri için pazar yeri';
        $user = \Core\Auth::user();
        
        // Render the lost pet detail view
        \Core\View::render('lost-pets/show', $data, [
            'title' => $title,
            'site_name' => $site_name,
            'site_description' => $site_description,
            'user' => $user
        ]);
    }

    public function create()
    {
        if (!\Core\Auth::check()) {
            header('Location: /auth/login');
            exit;
        }

        $this->render('lost-pets.create');
    }

    public function store()
    {
        if (!\Core\Auth::check()) {
            $this->json(['success' => false, 'message' => 'Giriş yapmanız gerekiyor.'], 401);
            return;
        }

        // Get POST data
        $input = $_POST;
        
        // Basic validation
        if (empty($input['title']) || empty($input['pet_type']) || empty($input['description']) || 
            empty($input['last_seen_address']) || empty($input['last_seen_at']) || empty($input['contact_phone'])) {
            $this->json(['success' => false, 'message' => 'Lütfen tüm zorunlu alanları doldurun.'], 400);
            return;
        }

        // Insert directly using Database
        $db = \Core\Database::getInstance();
        
        try {
            $id = $db->insert('lost_posts', [
                'user_id' => \Core\Auth::user()->id,
                'title' => $input['title'],
                'pet_type' => $input['pet_type'],
                'breed' => $input['breed'] ?? null,
                'color' => $input['color'] ?? null,
                'age_months' => !empty($input['age']) ? (int)$input['age'] : null,
                'gender' => $input['gender'] ?? 'unknown',
                'description' => $input['description'],
                'last_seen_address' => $input['last_seen_address'],
                'last_seen_at' => $input['last_seen_at'],
                'contact_phone' => $input['contact_phone'],
                'contact_email' => $input['contact_email'] ?? null,
                'reward_amount' => !empty($input['reward']) ? (float)$input['reward'] : 0,
                'status' => 'open',
                'is_verified' => 0,
                'view_count' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            if ($id) {
                $this->json(['success' => true, 'message' => 'Kayıp hayvan ilanı başarıyla oluşturuldu.', 'redirect' => '/lost-pets']);
            } else {
                $this->json(['success' => false, 'message' => 'İlan oluşturulurken bir hata oluştu.'], 500);
            }
        } catch (\Exception $e) {
            error_log("Lost pet creation error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'İlan oluşturulurken bir hata oluştu: ' . $e->getMessage()], 500);
        }
    }


    public function edit($id)
    {
        if (!\Core\Auth::check()) {
            header('Location: /auth/login');
            exit;
        }

        $db = \Core\Database::getInstance();
        $lostPet = $db->fetch("SELECT * FROM lost_posts WHERE id = ? AND user_id = ?", [$id, \Core\Auth::user()->id]);

        if (!$lostPet) {
            $this->notFound();
            return;
        }

        $data = [
            'lostPet' => $lostPet
        ];

        $this->render('lost-pets.edit', $data);
    }

    public function update($id)
    {
        if (!\Core\Auth::check()) {
            $this->json(['success' => false, 'message' => 'Giriş yapmanız gerekiyor.'], 401);
            return;
        }

        $db = \Core\Database::getInstance();
        $lostPet = $db->fetch("SELECT * FROM lost_posts WHERE id = ? AND user_id = ?", [$id, \Core\Auth::user()->id]);

        if (!$lostPet) {
            $this->json(['success' => false, 'message' => 'İlan bulunamadı.'], 404);
            return;
        }

        $input = $this->input();
        $rules = [
            'pet_name' => 'required|string|max:100',
            'pet_type' => 'required|string|max:50',
            'breed' => 'string|max:100',
            'color' => 'string|max:100',
            'description' => 'required|string',
            'last_seen_location' => 'required|string|max:255',
            'last_seen_date' => 'required|date',
            'contact_phone' => 'required|string|max:20',
            'contact_email' => 'email|max:100'
        ];

        if (!$this->validate($input, $rules)) {
            $this->json(['success' => false, 'message' => 'Lütfen tüm gerekli alanları doldurun.'], 400);
            return;
        }

        $result = $db->query(
            "UPDATE lost_posts SET 
                title = ?, pet_type = ?, breed = ?, color = ?, description = ?,
                last_seen_address = ?, last_seen_at = ?, contact_phone = ?,
                contact_email = ?, updated_at = ?
             WHERE id = ?",
            [
                $input['title'], $input['pet_type'], $input['breed'] ?? null,
                $input['color'] ?? null, $input['description'], $input['last_seen_address'],
                $input['last_seen_at'], $input['contact_phone'], $input['contact_email'] ?? null,
                date('Y-m-d H:i:s'), $id
            ]
        );

        if ($result) {
            $this->json(['success' => true, 'message' => 'İlan başarıyla güncellendi.', 'redirect' => '/lost-pets/' . $id]);
        } else {
            $this->json(['success' => false, 'message' => 'İlan güncellenirken bir hata oluştu.'], 500);
        }
    }

    public function markFound($id)
    {
        if (!\Core\Auth::check()) {
            $this->json(['success' => false, 'message' => 'Giriş yapmanız gerekiyor.'], 401);
            return;
        }

        $db = \Core\Database::getInstance();
        $lostPet = $db->fetch("SELECT * FROM lost_posts WHERE id = ? AND user_id = ?", [$id, \Core\Auth::user()->id]);

        if (!$lostPet) {
            $this->json(['success' => false, 'message' => 'İlan bulunamadı.'], 404);
            return;
        }

        $result = $db->query(
            "UPDATE lost_posts SET status = 'found', updated_at = ? WHERE id = ?",
            [date('Y-m-d H:i:s'), $id]
        );

        if ($result) {
            $this->json(['success' => true, 'message' => 'Hayvan bulundu olarak işaretlendi.', 'redirect' => '/lost-pets']);
        } else {
            $this->json(['success' => false, 'message' => 'İşlem gerçekleştirilirken bir hata oluştu.'], 500);
        }
    }
}
