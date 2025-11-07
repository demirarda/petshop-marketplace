<?php

namespace App\Controllers;

use App\Models\UserPet;
use App\Models\Appointment;

class VetController extends Controller
{
    public function dashboard()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        // Check if user is authenticated
        if ($isJsonRequest) {
            // Token-based authentication for mobile
            $getAllHeaders = function() {
                $headers = [];
                if (function_exists('getallheaders')) {
                    $allHeaders = getallheaders();
                    foreach ($allHeaders as $key => $value) {
                        $headers[strtolower($key)] = $value;
                    }
                    return $headers;
                }
                foreach ($_SERVER as $name => $value) {
                    if (substr($name, 0, 5) == 'HTTP_') {
                        $headerName = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
                        $headers[strtolower($headerName)] = $value;
                    }
                }
                return $headers;
            };
            
            $headers = $getAllHeaders();
            $authHeader = $headers['authorization'] ?? '';
            
            if (empty($authHeader)) {
                $authHeader = $_SERVER['HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] 
                           ?? $_SERVER['Authorization']
                           ?? '';
            }
            
            $token = null;
            
            if (!empty($authHeader) && preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
                $token = trim($matches[1]);
            }
            
            $tokenFromQuery = $_GET['token'] ?? '';
            if (empty($token) && !empty($tokenFromQuery)) {
                $token = trim($tokenFromQuery);
            }
            
            if (!empty($token)) {
                $db = \Core\Database::getInstance();
                $userData = $db->fetch("SELECT * FROM users WHERE api_token = ?", [$token]);
                
                if ($userData) {
                    $userRoleFromDb = isset($userData['role']) ? trim(strtolower($userData['role'])) : null;
                    if ($userRoleFromDb !== 'vet') {
                        header('Content-Type: application/json');
                        http_response_code(403);
                        echo json_encode(['success' => false, 'message' => 'Yetki yok. Veteriner rolü gerekli.'], JSON_UNESCAPED_UNICODE);
                        exit;
                    }
                    $user = new \App\Models\User($userData);
                    $user->role = $userRoleFromDb;
                } else {
                    header('Content-Type: application/json');
                    http_response_code(401);
                    echo json_encode(['success' => false, 'message' => 'Geçersiz token'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
            } else {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Giriş yapmanız gerekiyor'], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
            if (!$this->requireAuth()) {
                return;
            }
            $user = \Core\Auth::user();
        }

        // Check if user is a vet
        if ($user->role !== 'vet') {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Bu sayfaya erişim yetkiniz yok.'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->json(['success' => false, 'message' => 'Bu sayfaya erişim yetkiniz yok.'], 403);
            return;
        }

        $db = \Core\Database::getInstance();
        
        // Get vet's ID from vets table - if not found, create one or return error
        $vet = $db->fetch("SELECT * FROM vets WHERE user_id = ?", [$user->id]);
        if (!$vet) {
            // Try to create a basic vet record if user exists
            try {
                // Get user phone - if not exists, use a default
                $userPhone = $user->phone ?? '';
                if (empty($userPhone)) {
                    $userPhone = '05000000000';
                }
                
                $userEmail = $user->email ?? '';
                $userName = $user->name ?? 'Veteriner';
                
                // Required fields according to schema:
                // clinic_name TEXT NOT NULL
                // phone TEXT NOT NULL
                // city TEXT NOT NULL
                // address TEXT NOT NULL
                $vetData = [
                    'user_id' => $user->id,
                    'clinic_name' => $userName . ' Klinik',
                    'phone' => $userPhone,
                    'city' => 'İstanbul', // Default value for NOT NULL field
                    'address' => 'Adres bilgisi girilmemiş' // Default value for NOT NULL field
                ];
                
                // Optional fields that exist in schema
                if ($userEmail) {
                    $vetData['email'] = $userEmail;
                }
                
                // is_active has default value of 1, but we'll set it explicitly
                $vetData['is_active'] = 1;
                
                error_log('VetController::dashboard - Attempting to insert vet with data: ' . print_r($vetData, true));
                
                $vetId = $db->insert('vets', $vetData);
                
                if (!$vetId) {
                    throw new \Exception('Veteriner kaydı oluşturulamadı. Insert ID döndürülmedi.');
                }
                
                error_log('VetController::dashboard - Vet record created with ID: ' . $vetId);
                
                $vet = $db->fetch("SELECT * FROM vets WHERE id = ?", [$vetId]);
                
                if (!$vet) {
                    throw new \Exception('Veteriner kaydı oluşturuldu ancak okunamadı. ID: ' . $vetId);
                }
                
                error_log('VetController::dashboard - Vet record fetched successfully');
            } catch (\Exception $e) {
                error_log('VetController::dashboard - Error creating vet record: ' . $e->getMessage());
                error_log('VetController::dashboard - Stack trace: ' . $e->getTraceAsString());
                error_log('VetController::dashboard - User ID: ' . $user->id);
                error_log('VetController::dashboard - User Data: ' . print_r([
                    'name' => $user->name ?? 'N/A',
                    'email' => $user->email ?? 'N/A',
                    'phone' => $user->phone ?? 'N/A'
                ], true));
                
                if ($isJsonRequest) {
                    header('Content-Type: application/json');
                    http_response_code(404);
                    echo json_encode([
                        'success' => false, 
                        'message' => 'Veteriner bilgisi bulunamadı ve oluşturulamadı.',
                        'error' => $e->getMessage(),
                        'debug' => [
                            'user_id' => $user->id,
                            'user_email' => $user->email ?? 'N/A',
                            'user_name' => $user->name ?? 'N/A',
                            'stack_trace' => $e->getTraceAsString()
                        ]
                    ], JSON_UNESCAPED_UNICODE);
                    exit;
                }
                $this->json(['success' => false, 'message' => 'Veteriner bilgisi bulunamadı.'], 404);
                return;
            }
        }
        
        $vetId = $vet['id'];
        
        // Get vet's appointments
        $appointments = $db->fetchAll(
            "SELECT a.*, u.name as customer_name, u.phone as customer_phone, u.email as customer_email,
                    up.name as pet_name, up.pet_type, up.breed, up.birth_date, up.weight,
                    date(a.start_time) as date, time(a.start_time) as time, a.notes as reason
             FROM appointments a
             JOIN users u ON a.user_id = u.id
             LEFT JOIN user_pets up ON a.pet_id = up.id
             WHERE a.vet_id = ? AND a.status = 'confirmed'
             ORDER BY a.start_time DESC",
            [$vetId]
        );

        // Get today's appointments
        $todayAppointments = $db->fetchAll(
            "SELECT a.*, u.name as customer_name, up.name as pet_name, up.pet_type,
                    a.start_time, a.end_time
             FROM appointments a
             JOIN users u ON a.user_id = u.id
             LEFT JOIN user_pets up ON a.pet_id = up.id
             WHERE a.vet_id = ? AND date(a.start_time) = date('now') AND a.status = 'confirmed'
             ORDER BY a.start_time",
            [$vetId]
        );

        // Get statistics
        $stats = $db->fetch("
            SELECT 
                COUNT(*) as total_appointments,
                COUNT(CASE WHEN a.status = 'confirmed' THEN 1 END) as confirmed_appointments,
                COUNT(CASE WHEN a.status = 'completed' THEN 1 END) as completed_appointments,
                COUNT(CASE WHEN date(a.start_time) = date('now') THEN 1 END) as today_appointments
            FROM appointments a
            WHERE a.vet_id = ?
        ", [$vetId]);

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'vet' => $vet,
                'appointments' => $appointments,
                'today_appointments' => $todayAppointments,
                'stats' => $stats
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $data = [
            'appointments' => $appointments,
            'todayAppointments' => $todayAppointments,
            'vet' => $vet
        ];

        $this->render('vet/dashboard', $data);
    }

    public function addHealthRecord($appointmentId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        // Check if user is a vet
        if (\Core\Auth::user()->role !== 'vet') {
            $this->json(['success' => false, 'message' => 'Bu sayfaya erişim yetkiniz yok.'], 403);
            return;
        }

        $db = \Core\Database::getInstance();
        
        // Get vet's ID from vets table
        $vet = $db->fetch("SELECT id FROM vets WHERE user_id = ?", [\Core\Auth::user()->id]);
        if (!$vet) {
            $this->notFound();
            return;
        }
        
        $vetId = $vet['id'];
        
        // Get appointment with pet info
        $appointment = $db->fetch(
            "SELECT a.*, u.name as customer_name, u.phone as customer_phone,
                    up.name as pet_name, up.pet_type, up.breed, up.birth_date, up.weight, up.gender,
                    date(a.start_time) as date, time(a.start_time) as start_time, time(a.end_time) as end_time,
                    a.notes as reason
             FROM appointments a
             JOIN users u ON a.user_id = u.id
             LEFT JOIN user_pets up ON a.pet_id = up.id
             WHERE a.id = ? AND a.vet_id = ?",
            [$appointmentId, $vetId]
        );

        if (!$appointment) {
            $this->notFound();
            return;
        }

        $data = [
            'appointment' => $appointment
        ];

        $this->render('vet/add-health-record', $data);
    }

    public function storeHealthRecord()
    {
        if (!$this->requireAuth()) {
            return;
        }

        // Check if user is a vet
        if (\Core\Auth::user()->role !== 'vet') {
            $this->json(['success' => false, 'message' => 'Bu sayfaya erişim yetkiniz yok.'], 403);
            return;
        }

        $data = $_POST;
        $rules = [
            'appointment_id' => 'required|integer',
            'pet_id' => 'required|integer',
            'diagnosis' => 'required|string|max:1000',
            'treatment' => 'required|string|max:1000',
            'medications' => 'string|max:1000',
            'notes' => 'string|max:1000',
            'weight' => 'numeric|min:0|max:1000',
            'temperature' => 'numeric|min:30|max:45',
            'next_appointment_date' => 'date'
        ];

        if (!$this->validate($data, $rules)) {
            $this->json([
                'success' => false, 
                'message' => 'Geçersiz veri.', 
                'errors' => $this->getValidationErrors(),
                'data' => $data
            ], 400);
            return;
        }

        // Verify appointment belongs to this vet
        $db = \Core\Database::getInstance();
        
        // Get vet's ID from vets table
        $vet = $db->fetch("SELECT id FROM vets WHERE user_id = ?", [\Core\Auth::user()->id]);
        if (!$vet) {
            $this->json([
                'success' => false, 
                'message' => 'Veteriner bilgisi bulunamadı.',
                'debug' => [
                    'user_id' => \Core\Auth::user()->id,
                    'user_role' => \Core\Auth::user()->role
                ]
            ], 404);
            return;
        }
        
        $vetId = $vet['id'];
        
        $appointment = $db->fetch(
            "SELECT * FROM appointments WHERE id = ? AND vet_id = ?",
            [$data['appointment_id'], $vetId]
        );

        if (!$appointment) {
            $this->json(['success' => false, 'message' => 'Randevu bulunamadı.'], 404);
            return;
        }

        // Create health record
        try {
            $healthRecordId = $db->insert('user_pet_health_records', [
                'pet_id' => $data['pet_id'],
                'record_type' => 'checkup',
                'title' => 'Randevu Sonrası Sağlık Kaydı',
                'description' => $data['diagnosis'] . "\n\nTedavi: " . $data['treatment'] . 
                               ($data['medications'] ? "\n\nİlaçlar: " . $data['medications'] : '') .
                               ($data['notes'] ? "\n\nNotlar: " . $data['notes'] : ''),
                'record_date' => date('Y-m-d'),
                'vet_id' => $vetId,
                'notes' => $data['notes'] ?? null,
                'next_due_date' => $data['next_appointment_date'] ?? null,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            $this->json([
                'success' => false, 
                'message' => 'Database hatası: ' . $e->getMessage(),
                'data' => $data
            ], 500);
            return;
        }

        if ($healthRecordId) {
            // Update appointment status to completed
            $db->query(
                "UPDATE appointments SET status = ? WHERE id = ?",
                ['completed', $data['appointment_id']]
            );

            $this->json([
                'success' => true,
                'message' => 'Sağlık kaydı başarıyla eklendi.',
                'health_record_id' => $healthRecordId
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Sağlık kaydı eklenirken bir hata oluştu.'], 500);
        }
    }

    public function healthRecords()
    {
        if (!$this->requireAuth()) {
            return;
        }

        // Check if user is a vet
        if (\Core\Auth::user()->role !== 'vet') {
            $this->json(['success' => false, 'message' => 'Bu sayfaya erişim yetkiniz yok.'], 403);
            return;
        }

        $db = \Core\Database::getInstance();
        
        // Get health records created by this vet
        $healthRecords = $db->fetchAll(
            "SELECT h.*, up.name as pet_name, up.pet_type, up.breed,
                    u.name as customer_name, u.phone as customer_phone,
                    a.reason as appointment_reason
             FROM user_pet_health_records h
             JOIN user_pets up ON h.pet_id = up.id
             JOIN users u ON up.user_id = u.id
             LEFT JOIN appointments a ON h.appointment_id = a.id
             WHERE h.vet_id = ?
             ORDER BY h.created_at DESC",
            [\Core\Auth::user()->id]
        );

        $data = [
            'healthRecords' => $healthRecords
        ];

        $this->render('vet/health-records', $data);
    }
}