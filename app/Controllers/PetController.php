<?php

namespace App\Controllers;

use App\Models\UserPet;

class PetController extends Controller
{
    public function index()
    {
        // Check if JSON response is requested
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check authentication
        if (!\Core\Auth::check()) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode([
                    'success' => false,
                    'message' => 'Giriş yapmanız gerekiyor',
                    'requires_auth' => true
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
        if (!$this->requireAuth()) {
            return;
            }
        }

        $db = \Core\Database::getInstance();
        $pets = $db->fetchAll(
            "SELECT * FROM user_pets WHERE user_id = ? AND is_active = 1 ORDER BY created_at DESC",
            [\Core\Auth::user()->id]
        );

        // Convert photo_path to full URL for JSON responses
        if ($isJsonRequest && !empty($pets)) {
            $baseUrl = 'http://localhost:8000';
            foreach ($pets as &$pet) {
                if (!empty($pet['photo_path'])) {
                    // If already a full URL, keep it
                    if (strpos($pet['photo_path'], 'http://') === 0 || strpos($pet['photo_path'], 'https://') === 0) {
                        continue;
                    }
                    // Otherwise, prepend base URL
                    $pet['photo_path'] = rtrim($baseUrl, '/') . '/uploads/pets/' . ltrim($pet['photo_path'], '/');
                }
            }
        }

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'pets' => $pets
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $this->render('profile/pets', ['pets' => $pets]);
    }

    public function create()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $this->render('profile/create-pet');
    }

    public function store()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $input = $_POST;
        
        // Basic validation
        if (empty($input['name']) || empty($input['pet_type'])) {
            $this->json(['success' => false, 'message' => 'Hayvan adı ve türü zorunludur.'], 400);
            return;
        }

        $db = \Core\Database::getInstance();
        
        try {
            // Calculate age_months from birth_date if provided
            $ageMonths = null;
            if (!empty($input['birth_date'])) {
                $birthDate = new \DateTime($input['birth_date']);
                $today = new \DateTime();
                $diff = $today->diff($birthDate);
                $ageMonths = ($diff->y * 12) + $diff->m;
            }

            $id = $db->insert('user_pets', [
                'user_id' => \Core\Auth::user()->id,
                'name' => $input['name'],
                'pet_type' => $input['pet_type'],
                'breed' => $input['breed'] ?? null,
                'gender' => $input['gender'] ?? 'unknown',
                'birth_date' => $input['birth_date'] ?? null,
                'age_months' => $ageMonths,
                'weight' => !empty($input['weight']) ? (float)$input['weight'] : null,
                'color' => $input['color'] ?? null,
                'microchip_number' => $input['microchip_number'] ?? null,
                'description' => $input['description'] ?? null,
                'special_notes' => $input['special_notes'] ?? null,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            if ($id) {
                $this->json(['success' => true, 'message' => 'Hayvan başarıyla eklendi!', 'redirect' => '/profile/pets']);
            } else {
                $this->json(['success' => false, 'message' => 'Hayvan eklenirken bir hata oluştu.'], 500);
            }
        } catch (\Exception $e) {
            error_log("Pet creation error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Bir hata oluştu: ' . $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        // Check if JSON response is requested
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check authentication
        if (!\Core\Auth::check()) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode([
                    'success' => false,
                    'message' => 'Giriş yapmanız gerekiyor',
                    'requires_auth' => true
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
        if (!$this->requireAuth()) {
            return;
            }
        }

        $db = \Core\Database::getInstance();
        $pet = $db->fetch(
            "SELECT * FROM user_pets WHERE id = ? AND user_id = ?",
            [$id, \Core\Auth::user()->id]
        );

        if (!$pet) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Pet bulunamadı'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            $this->notFound();
            return;
        }

        // Get health records
        $healthRecords = [];
        try {
        $healthRecords = $db->fetchAll(
                "SELECT hr.*, v.clinic_name as vet_name
             FROM user_pet_health_records hr 
             LEFT JOIN vets v ON hr.vet_id = v.id 
             WHERE hr.pet_id = ? 
                 ORDER BY hr.record_date DESC
                 LIMIT 10",
            [$id]
        );
        } catch (\Exception $e) {
            // Health records table might not exist
        }

        // Convert photo_path to full URL for JSON responses
        if ($isJsonRequest && !empty($pet['photo_path'])) {
            // If already a full URL, keep it
            if (strpos($pet['photo_path'], 'http://') !== 0 && strpos($pet['photo_path'], 'https://') !== 0) {
                $baseUrl = 'http://localhost:8000';
                $pet['photo_path'] = rtrim($baseUrl, '/') . '/uploads/pets/' . ltrim($pet['photo_path'], '/');
            }
        }

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'pet' => $pet,
                'health_records' => $healthRecords
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $this->render('profile/show-pet', [
            'pet' => $pet,
            'healthRecords' => $healthRecords
        ]);
    }

    public function edit($id)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $db = \Core\Database::getInstance();
        $pet = $db->fetch(
            "SELECT * FROM user_pets WHERE id = ? AND user_id = ?",
            [$id, \Core\Auth::user()->id]
        );

        if (!$pet) {
            $this->notFound();
            return;
        }

        $this->render('profile/edit-pet', ['pet' => $pet]);
    }

    public function update($id)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $db = \Core\Database::getInstance();
        $pet = $db->fetch(
            "SELECT * FROM user_pets WHERE id = ? AND user_id = ?",
            [$id, \Core\Auth::user()->id]
        );

        if (!$pet) {
            $this->json(['success' => false, 'message' => 'Hayvan bulunamadı.'], 404);
            return;
        }

        $input = $_POST;
        
        try {
            // Calculate age_months from birth_date if provided
            $ageMonths = null;
            if (!empty($input['birth_date'])) {
                $birthDate = new \DateTime($input['birth_date']);
                $today = new \DateTime();
                $diff = $today->diff($birthDate);
                $ageMonths = ($diff->y * 12) + $diff->m;
            }

            $db->update('user_pets', [
                'name' => $input['name'] ?? $pet['name'],
                'pet_type' => $input['pet_type'] ?? $pet['pet_type'],
                'breed' => $input['breed'] ?? null,
                'gender' => $input['gender'] ?? 'unknown',
                'birth_date' => $input['birth_date'] ?? null,
                'age_months' => $ageMonths,
                'weight' => !empty($input['weight']) ? (float)$input['weight'] : null,
                'color' => $input['color'] ?? null,
                'microchip_number' => $input['microchip_number'] ?? null,
                'description' => $input['description'] ?? null,
                'special_notes' => $input['special_notes'] ?? null,
                'updated_at' => date('Y-m-d H:i:s')
            ], 'id = ?', [$id]);
            
            $this->json(['success' => true, 'message' => 'Hayvan bilgileri güncellendi!', 'redirect' => '/profile/pets']);
        } catch (\Exception $e) {
            error_log("Pet update error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Bir hata oluştu: ' . $e->getMessage()], 500);
        }
    }

    public function delete($id)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $db = \Core\Database::getInstance();
        $pet = $db->fetch(
            "SELECT * FROM user_pets WHERE id = ? AND user_id = ?",
            [$id, \Core\Auth::user()->id]
        );

        if (!$pet) {
            $this->json(['success' => false, 'message' => 'Hayvan bulunamadı.'], 404);
            return;
        }

        // Soft delete
        $db->update('user_pets', [
            'is_active' => 0,
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$id]);
        
        $this->json(['success' => true, 'message' => 'Hayvan silindi.']);
    }

    public function addHealthRecord($petId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $db = \Core\Database::getInstance();
        $pet = $db->fetch(
            "SELECT * FROM user_pets WHERE id = ? AND user_id = ?",
            [$petId, \Core\Auth::user()->id]
        );

        if (!$pet) {
            $this->json(['success' => false, 'message' => 'Hayvan bulunamadı.'], 404);
            return;
        }

        $input = $_POST;
        
        if (empty($input['record_type']) || empty($input['title']) || empty($input['record_date'])) {
            $this->json(['success' => false, 'message' => 'Kayıt türü, başlık ve tarih zorunludur.'], 400);
            return;
        }

        try {
            $id = $db->insert('user_pet_health_records', [
                'pet_id' => $petId,
                'record_type' => $input['record_type'],
                'title' => $input['title'],
                'description' => $input['description'] ?? null,
                'record_date' => $input['record_date'],
                'vet_id' => !empty($input['vet_id']) ? (int)$input['vet_id'] : null,
                'notes' => $input['notes'] ?? null,
                'next_due_date' => $input['next_due_date'] ?? null,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            if ($id) {
                $this->json(['success' => true, 'message' => 'Sağlık kaydı eklendi!']);
            } else {
                $this->json(['success' => false, 'message' => 'Kayıt eklenirken bir hata oluştu.'], 500);
            }
        } catch (\Exception $e) {
            error_log("Health record creation error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Bir hata oluştu: ' . $e->getMessage()], 500);
        }
    }

    public function healthRecords($petId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $pet = UserPet::find($petId);
        if (!$pet || $pet->user_id != \Core\Auth::user()->id) {
            $this->notFound();
            return;
        }

        $db = \Core\Database::getInstance();
        $healthRecords = $db->fetchAll(
            "SELECT h.*, u.name as vet_name, u.phone as vet_phone,
                    a.reason as appointment_reason, a.created_at as appointment_date
             FROM user_pet_health_records h
             JOIN users u ON h.vet_id = u.id
             LEFT JOIN appointments a ON h.appointment_id = a.id
             WHERE h.pet_id = ?
             ORDER BY h.created_at DESC",
            [$petId]
        );

        $data = [
            'pet' => $pet,
            'healthRecords' => $healthRecords
        ];

        $this->render('profile/health-records', $data);
    }
}

