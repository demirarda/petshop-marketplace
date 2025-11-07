<?php

namespace App\Controllers;

use App\Models\BreedingPost;
use Core\Auth;
use Core\Database;

class BreedingController extends Controller
{
    public function index()
    {
        $db = Database::getInstance();
        $breedingPosts = $db->fetchAll(
            "SELECT bp.*, u.name as owner_name, u.phone as owner_phone 
             FROM breeding_posts bp 
             LEFT JOIN users u ON bp.user_id = u.id 
             WHERE bp.status = 'active' 
             ORDER BY bp.created_at DESC"
        );

        // Check if JSON response is requested
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'breedingPosts' => $breedingPosts
            ]);
            exit;
        }

        $data = [
            'breedingPosts' => $breedingPosts
        ];

        // Set layout variables
        $title = 'Çiftleştirme İlanları';
        $site_name = 'PetShop Marketplace';
        $site_description = 'Evcil hayvan sahipleri için pazar yeri';
        $user = Auth::user();
        
        // Render the breeding view
        \Core\View::render('breeding/index', $data, [
            'title' => $title,
            'site_name' => $site_name,
            'site_description' => $site_description,
            'user' => $user
        ]);
    }

    public function create()
    {
        // Set layout variables
        $title = 'Yeni Çiftleştirme İlanı';
        $site_name = 'PetShop Marketplace';
        $site_description = 'Evcil hayvan sahipleri için pazar yeri';
        $user = Auth::user();
        
        // Render the breeding create view
        \Core\View::render('breeding/create', [], [
            'title' => $title,
            'site_name' => $site_name,
            'site_description' => $site_description,
            'user' => $user
        ]);
    }

    public function store()
    {
        if (!Auth::check()) {
            header('Location: /auth/login');
            exit;
        }

        $input = $_POST;
        
        // Basic validation
        if (empty($input['title']) || empty($input['pet_type']) || empty($input['description'])) {
            $this->json(['success' => false, 'message' => 'Lütfen tüm zorunlu alanları doldurun.'], 400);
        }

        $breedingPost = new BreedingPost([
            'user_id' => Auth::user()->id,
            'title' => $input['title'],
            'pet_type' => $input['pet_type'],
            'breed' => $input['breed'] ?? null,
            'gender' => $input['gender'] ?? null,
            'age_months' => $input['age_months'] ?? null,
            'weight' => $input['weight'] ?? null,
            'color' => $input['color'] ?? null,
            'location' => $input['location'] ?? null,
            'description' => $input['description'],
            'contact_phone' => $input['contact_phone'] ?? null,
            'contact_email' => $input['contact_email'] ?? null,
            'price' => $input['price'] ?? null,
            'is_free' => isset($input['is_free']) ? 1 : 0,
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        if ($breedingPost->save()) {
            $this->json(['success' => true, 'message' => 'Çiftleştirme ilanı başarıyla oluşturuldu.', 'redirect' => '/breeding']);
        } else {
            $this->json(['success' => false, 'message' => 'İlan oluşturulurken bir hata oluştu.'], 500);
        }
    }

    public function show($id)
    {
        $db = Database::getInstance();
        $breedingPost = $db->fetch(
            "SELECT bp.*, u.name as owner_name, u.phone as owner_phone, u.email as owner_email
             FROM breeding_posts bp 
             LEFT JOIN users u ON bp.user_id = u.id 
             WHERE bp.id = ?",
            [$id]
        );

        if (!$breedingPost) {
            // Check if JSON response is requested
            $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
            $formatParam = $_GET['format'] ?? '';
            $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';
            
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Çiftleştirme ilanı bulunamadı'
                ]);
                exit;
            }
            
            $this->notFound();
        }

        // Check if JSON response is requested
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'breedingPost' => $breedingPost
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $data = [
            'breedingPost' => $breedingPost
        ];

        // Set layout variables
        $title = htmlspecialchars($breedingPost['title'] ?? 'Bilinmiyor') . ' - Çiftleştirme İlanı';
        $site_name = 'PetShop Marketplace';
        $site_description = 'Evcil hayvan sahipleri için pazar yeri';
        $user = Auth::user();
        
        // Render the breeding detail view
        \Core\View::render('breeding/show', $data, [
            'title' => $title,
            'site_name' => $site_name,
            'site_description' => $site_description,
            'user' => $user
        ]);
    }

    public function edit($id)
    {
        if (!Auth::check()) {
            header('Location: /auth/login');
            exit;
        }

        $db = Database::getInstance();
        $breedingPost = $db->fetch("SELECT * FROM breeding_posts WHERE id = ? AND user_id = ?", [$id, Auth::user()->id]);

        if (!$breedingPost) {
            $this->notFound();
            return;
        }

        $data = [
            'breedingPost' => $breedingPost
        ];

        // Set layout variables
        $title = 'Çiftleştirme İlanını Düzenle';
        $site_name = 'PetShop Marketplace';
        $site_description = 'Evcil hayvan sahipleri için pazar yeri';
        $user = Auth::user();
        
        // Render the breeding edit view
        \Core\View::render('breeding/edit', $data, [
            'title' => $title,
            'site_name' => $site_name,
            'site_description' => $site_description,
            'user' => $user
        ]);
    }

    public function update($id)
    {
        if (!Auth::check()) {
            header('Location: /auth/login');
            exit;
        }

        $input = $_POST;
        
        $db = Database::getInstance();
        $breedingPost = $db->fetch("SELECT * FROM breeding_posts WHERE id = ? AND user_id = ?", [$id, Auth::user()->id]);

        if (!$breedingPost) {
            $this->json(['success' => false, 'message' => 'İlan bulunamadı.'], 404);
        }

        // Basic validation
        if (empty($input['title']) || empty($input['pet_type']) || empty($input['description'])) {
            $this->json(['success' => false, 'message' => 'Lütfen tüm zorunlu alanları doldurun.'], 400);
        }

        $updateData = [
            'title' => $input['title'],
            'pet_type' => $input['pet_type'],
            'breed' => $input['breed'] ?? null,
            'gender' => $input['gender'] ?? null,
            'age_months' => $input['age_months'] ?? null,
            'weight' => $input['weight'] ?? null,
            'color' => $input['color'] ?? null,
            'location' => $input['location'] ?? null,
            'description' => $input['description'],
            'contact_phone' => $input['contact_phone'] ?? null,
            'contact_email' => $input['contact_email'] ?? null,
            'price' => $input['price'] ?? null,
            'is_free' => isset($input['is_free']) ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($db->update('breeding_posts', $updateData, ['id' => $id])) {
            $this->json(['success' => true, 'message' => 'İlan başarıyla güncellendi.', 'redirect' => '/breeding/' . $id]);
        } else {
            $this->json(['success' => false, 'message' => 'İlan güncellenirken bir hata oluştu.'], 500);
        }
    }

    public function delete($id)
    {
        if (!Auth::check()) {
            header('Location: /auth/login');
            exit;
        }

        $db = Database::getInstance();
        $breedingPost = $db->fetch("SELECT * FROM breeding_posts WHERE id = ? AND user_id = ?", [$id, Auth::user()->id]);

        if (!$breedingPost) {
            $this->json(['success' => false, 'message' => 'İlan bulunamadı.'], 404);
        }

        if ($db->delete('breeding_posts', ['id' => $id])) {
            $this->json(['success' => true, 'message' => 'İlan başarıyla silindi.', 'redirect' => '/breeding']);
        } else {
            $this->json(['success' => false, 'message' => 'İlan silinirken bir hata oluştu.'], 500);
        }
    }
}
