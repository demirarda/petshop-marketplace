<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Address;
use App\Models\Order;
use Core\TwoFactorAuth;

class ProfileController extends Controller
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
        $user = $this->user;
        $role = $user->role ?? 'customer';

        // Base user data
        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $role,
            'avatar' => $user->avatar,
            'created_at' => $user->created_at,
        ];

        $responseData = ['user' => $userData];

        // Role-based data
        if ($role === 'admin') {
            // Admin statistics
            try {
                $totalUsers = $db->fetch("SELECT COUNT(*) as count FROM users")['count'] ?? 0;
                $totalProducts = $db->fetch("SELECT COUNT(*) as count FROM products")['count'] ?? 0;
                $totalOrders = $db->fetch("SELECT COUNT(*) as count FROM orders")['count'] ?? 0;
                $totalVendors = $db->fetch("SELECT COUNT(*) as count FROM vendors")['count'] ?? 0;
                $totalVets = $db->fetch("SELECT COUNT(*) as count FROM vets")['count'] ?? 0;
                
                $responseData['stats'] = [
                    'total_users' => $totalUsers,
                    'total_products' => $totalProducts,
                    'total_orders' => $totalOrders,
                    'total_vendors' => $totalVendors,
                    'total_vets' => $totalVets,
                ];
            } catch (\Exception $e) {
                $responseData['stats'] = [];
            }
        } elseif ($role === 'vendor') {
            // Vendor statistics
            try {
                $vendor = $db->fetch("SELECT * FROM vendors WHERE user_id = ?", [$user->id]);
                $productCount = $db->fetch("SELECT COUNT(*) as count FROM products WHERE vendor_id = ?", [$vendor['id'] ?? 0])['count'] ?? 0;
                $orderCount = $db->fetch("
                    SELECT COUNT(*) as count FROM orders o
                    INNER JOIN order_items oi ON o.id = oi.order_id
                    INNER JOIN products p ON oi.product_id = p.id
                    WHERE p.vendor_id = ?
                ", [$vendor['id'] ?? 0])['count'] ?? 0;
                
                $responseData['vendor'] = $vendor;
                $responseData['stats'] = [
                    'product_count' => $productCount,
                    'order_count' => $orderCount,
                ];
            } catch (\Exception $e) {
                $responseData['vendor'] = null;
                $responseData['stats'] = [];
            }
        } elseif ($role === 'vet') {
            // Vet statistics
            try {
                $vet = $db->fetch("SELECT * FROM vets WHERE user_id = ?", [$user->id]);
                $appointmentCount = $db->fetch("
                    SELECT COUNT(*) as count FROM appointments 
                    WHERE vet_id = ? AND status = 'confirmed'
                ", [$vet['id'] ?? 0])['count'] ?? 0;
                $upcomingAppointments = $db->fetchAll("
                    SELECT * FROM appointments 
                    WHERE vet_id = ? AND status = 'confirmed' AND appointment_date >= CURDATE()
                    ORDER BY appointment_date ASC
                    LIMIT 5
                ", [$vet['id'] ?? 0]);
                
                $responseData['vet'] = $vet;
                $responseData['stats'] = [
                    'appointment_count' => $appointmentCount,
                ];
                $responseData['upcoming_appointments'] = $upcomingAppointments;
            } catch (\Exception $e) {
                $responseData['vet'] = null;
                $responseData['stats'] = [];
                $responseData['upcoming_appointments'] = [];
            }
        } else {
            // Customer statistics
            try {
                $recentOrders = $db->fetchAll("
                    SELECT * FROM orders 
                    WHERE user_id = ? 
                    ORDER BY created_at DESC 
                    LIMIT 5
                ", [$user->id]);
                
                $appointmentCount = $db->fetch("
                    SELECT COUNT(*) as count FROM appointments 
                    WHERE user_id = ? AND status = 'confirmed'
                ", [$user->id])['count'] ?? 0;
                
                $petCount = $db->fetch("
                    SELECT COUNT(*) as count FROM user_pets 
                    WHERE user_id = ? AND is_active = 1
                ", [$user->id])['count'] ?? 0;
                
                $responseData['stats'] = [
                    'appointment_count' => $appointmentCount,
                    'pet_count' => $petCount,
                ];
                $responseData['recent_orders'] = $recentOrders;
            } catch (\Exception $e) {
                $responseData['stats'] = [];
                $responseData['recent_orders'] = [];
            }
        }

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                ...$responseData
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // For HTML view, get additional data
        try {
            $recentOrders = $db->fetchAll("
                SELECT * FROM orders 
                WHERE user_id = ? 
                ORDER BY created_at DESC 
                LIMIT 5
            ", [$user->id]);
        } catch (\Exception $e) {
            $recentOrders = [];
        }

        try {
            $appointmentCount = $db->fetch("
                SELECT COUNT(*) as count FROM appointments 
                WHERE user_id = ? AND status = 'confirmed'
            ", [$user->id])['count'] ?? 0;
        } catch (\Exception $e) {
            $appointmentCount = 0;
        }

        try {
            $petCount = $db->fetch("
                SELECT COUNT(*) as count FROM user_pets 
                WHERE user_id = ? AND is_active = 1
            ", [$user->id])['count'] ?? 0;
        } catch (\Exception $e) {
            $petCount = 0;
        }

        try {
            $foodTrackingCount = $db->fetch("
                SELECT COUNT(*) as count FROM pet_food_tracking 
                WHERE user_id = ? AND is_active = 1
            ", [$user->id])['count'] ?? 0;
        } catch (\Exception $e) {
            $foodTrackingCount = 0;
        }

        $data = [
            'user' => $user,
            'recent_orders' => $recentOrders,
            'appointment_count' => $appointmentCount,
            'pet_count' => $petCount,
            'food_tracking_count' => $foodTrackingCount
        ];

        $this->render('profile/index', $data);
    }

    public function edit()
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

        // Kullanıcı bilgilerini veritabanından yeniden çek (güncel veri için)
        $db = \Core\Database::getInstance();
        $userData = $db->fetch(
            "SELECT id, name, email, phone, role, created_at, updated_at 
             FROM users 
             WHERE id = ?",
            [$this->user->id]
        );

        if ($userData) {
            // User model instance oluştur
            $user = new \App\Models\User($userData);
        } else {
            $user = $this->user;
        }

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone ?? '',
                    'role' => $user->role ?? 'customer',
                ]
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $this->render('profile.edit', ['user' => $user]);
    }

    public function update()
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

        // Get data from POST or JSON
        if ($isJsonRequest && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            if (!$data) {
                header('Content-Type: application/json');
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Geçersiz JSON verisi'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
        } else {
        $data = $_POST;
        }
        $rules = [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email|unique:users,email,' . $this->user->id,
            'phone' => 'required|phone'
        ];

        $messages = [
            'email.unique' => 'Bu e-posta adresi zaten kullanılıyor.'
        ];

        // Şifre değiştirme kontrolü
        $changingPassword = !empty($data['current_password']) || !empty($data['new_password']) || !empty($data['new_password_confirmation']);
        
        if ($changingPassword) {
            // Şifre değiştirme için ek validasyon
            if (empty($data['current_password'])) {
                $errorMsg = 'Mevcut şifrenizi girmelisiniz.';
                if ($isJsonRequest) {
                    header('Content-Type: application/json');
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => $errorMsg], JSON_UNESCAPED_UNICODE);
                    exit;
                }
                $this->flash('error', $errorMsg);
                $this->back();
                return;
            }

            // Mevcut şifreyi doğrula
            if (!password_verify($data['current_password'], $this->user->password_hash)) {
                $errorMsg = 'Mevcut şifreniz yanlış.';
                if ($isJsonRequest) {
                    header('Content-Type: application/json');
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => $errorMsg], JSON_UNESCAPED_UNICODE);
                    exit;
                }
                $this->flash('error', $errorMsg);
                $this->back();
                return;
            }

            if (empty($data['new_password'])) {
                $errorMsg = 'Yeni şifre alanı boş bırakılamaz.';
                if ($isJsonRequest) {
                    header('Content-Type: application/json');
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => $errorMsg], JSON_UNESCAPED_UNICODE);
                    exit;
                }
                $this->flash('error', $errorMsg);
                $this->back();
                return;
            }

            if (strlen($data['new_password']) < 6) {
                $errorMsg = 'Yeni şifre en az 6 karakter olmalıdır.';
                if ($isJsonRequest) {
                    header('Content-Type: application/json');
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => $errorMsg], JSON_UNESCAPED_UNICODE);
                    exit;
                }
                $this->flash('error', $errorMsg);
                $this->back();
                return;
            }

            if ($data['new_password'] !== $data['new_password_confirmation']) {
                $errorMsg = 'Yeni şifre ve şifre tekrarı eşleşmiyor.';
                if ($isJsonRequest) {
                    header('Content-Type: application/json');
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => $errorMsg], JSON_UNESCAPED_UNICODE);
                    exit;
                }
                $this->flash('error', $errorMsg);
                $this->back();
                return;
            }
        }

        if (!$this->validate($data, $rules, $messages)) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Validation hatası',
                    'errors' => $_SESSION['errors'] ?? []
                ], JSON_UNESCAPED_UNICODE);
                unset($_SESSION['errors']);
                exit;
            }
            $this->back();
            return;
        }

        // Kullanıcı bilgilerini güncelle
        $this->user->name = $data['name'];
        $this->user->email = $data['email'];
        $this->user->phone = $data['phone'];
        $this->user->updated_at = date('Y-m-d H:i:s');

        // Şifre değiştirme
        if ($changingPassword) {
            $this->user->password_hash = password_hash($data['new_password'], PASSWORD_DEFAULT);
        }

        if ($this->user->save()) {
            $message = 'Profil bilgileriniz güncellendi.';
            if ($changingPassword) {
                $message = 'Profil bilgileriniz ve şifreniz güncellendi.';
            }
            
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => $message
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            $this->flash('success', $message);
        } else {
            $errorMessage = 'Profil güncelleme işlemi sırasında bir hata oluştu.';
            
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => $errorMessage
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            $this->flash('error', $errorMessage);
        }

        if ($isJsonRequest) {
            // JSON request için zaten response gönderildi
            exit;
        }

        $this->redirect('/profile');
    }

    public function addresses()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $addresses = Address::where('user_id', '=', $this->user->id);

        $this->render('profile.addresses', ['addresses' => $addresses]);
    }

    public function storeAddress()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'title' => 'required|min:2|max:50',
            'line1' => 'required|min:5|max:200',
            'city' => 'required|min:2|max:50',
            'district' => 'required|min:2|max:50',
            'post_code' => 'max:10'
        ];

        if (!$this->validate($data, $rules)) {
            $this->back();
            return;
        }

        $address = new Address([
            'user_id' => $this->user->id,
            'title' => $data['title'],
            'line1' => $data['line1'],
            'line2' => $data['line2'] ?? null,
            'city' => $data['city'],
            'district' => $data['district'],
            'post_code' => $data['post_code'] ?? null,
            'lat' => $data['lat'] ?? null,
            'lng' => $data['lng'] ?? null,
            'is_default' => 0
        ]);

        // If this is the first address, make it default
        $existingAddresses = Address::where('user_id', '=', $this->user->id);
        if (empty($existingAddresses)) {
            $address->is_default = 1;
        }

        if ($address->save()) {
            $this->flash('success', 'Adres başarıyla eklendi.');
        } else {
            $this->flash('error', 'Adres ekleme işlemi sırasında bir hata oluştu.');
        }

        $this->redirect('/profile/addresses');
    }

    public function deleteAddress($id)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $address = Address::find($id);
        
        if (!$address || $address->user_id != $this->user->id) {
            $this->flash('error', 'Adres bulunamadı.');
            $this->redirect('/profile/addresses');
            return;
        }

        if ($address->delete()) {
            $this->flash('success', 'Adres başarıyla silindi.');
        } else {
            $this->flash('error', 'Adres silme işlemi sırasında bir hata oluştu.');
        }

        $this->redirect('/profile/addresses');
    }

    public function twoFactorSettings()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $user = $this->user;
        $backupCodes = $user->two_factor_backup_codes ? json_decode($user->two_factor_backup_codes, true) : [];

        $data = [
            'user' => $user,
            'backup_codes' => $backupCodes,
            'two_factor_enabled' => TwoFactorAuth::isEnabled($user)
        ];

        $this->render('profile/2fa-settings', $data);
    }

    public function settings()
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

        $user = $this->user;
        
        // Base user data
        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role ?? 'customer',
            'avatar' => $user->avatar,
            'created_at' => $user->created_at,
            'email_notifications' => $user->email_notifications ?? 1,
            'sms_notifications' => $user->sms_notifications ?? 0,
            'two_factor_enabled' => TwoFactorAuth::isEnabled($user),
        ];

        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'user' => $userData
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $this->render('profile/settings', ['user' => $user]);
    }
}
