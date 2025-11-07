<?php

namespace App\Controllers;

use Core\Auth;
use Core\CSRF;
use Core\TwoFactorAuth;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Vet;
use App\Models\AuditLog;
use Core\Upload;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (!$this->requireGuest()) {
            return;
        }

        \Core\View::render('auth/login', [
            'title' => 'Giriş Yap',
            'user' => Auth::user(),
            'csrf_token' => \Core\CSRF::getToken()
        ]);
    }

    public function login()
    {
        // Check if JSON request
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || 
                        strpos($contentType, 'application/json') !== false || 
                        $formatParam === 'json';

        // For JSON requests, check if already logged in
        if ($isJsonRequest && Auth::check()) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Zaten giriş yapmışsınız'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // For non-JSON requests, check guest requirement
        if (!$isJsonRequest && !$this->requireGuest()) {
            return;
        }

        // Get data based on request type
        if ($isJsonRequest) {
            $rawInput = file_get_contents('php://input');
            $data = json_decode($rawInput, true) ?? [];
        } else {
        $data = $_POST;
        }

        // Validation
        if (empty($data['email']) || empty($data['password'])) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Email ve şifre gerekli'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            $this->flash('error', 'Email ve şifre gerekli');
            $this->back();
            return;
        }

        $email = $data['email'];
        $password = $data['password'];

        // Attempt login
        if (\Core\Auth::attempt(['email' => $email, 'password' => $password])) {
            // Reset rate limit on successful login
            $rateKey = 'rate_limit_login_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
            if (session_status() === PHP_SESSION_NONE) { session_start(); }
            unset($_SESSION[$rateKey]);
            $user = Auth::user();
            
            // Check if 2FA is enabled for this user
            if (TwoFactorAuth::isEnabled($user)) {
                if ($isJsonRequest) {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => '2FA doğrulaması gerekli',
                        'requires_2fa' => true
                    ], JSON_UNESCAPED_UNICODE);
                    exit;
                }
                
                // Set session flag for 2FA verification
                $_SESSION['2fa_required'] = true;
                $_SESSION['2fa_verified'] = false;
                $this->redirect('/auth/2fa/verify');
                return;
            }
            
            // JSON response for API
            if ($isJsonRequest) {
                // Generate API token for mobile apps
                $db = \Core\Database::getInstance();
                $apiToken = bin2hex(random_bytes(32));
                $expiresAt = date('Y-m-d H:i:s', strtotime('+30 days'));
                
                // Update user with API token
                $updateResult = $db->update('users', [
                    'api_token' => $apiToken,
                    'api_token_expires' => $expiresAt,
                    'updated_at' => date('Y-m-d H:i:s')
                ], 'id = ?', [$user->id]);
                
                // Verify token was saved
                $verifyToken = $db->fetch("SELECT api_token FROM users WHERE id = ?", [$user->id]);
                if (!$verifyToken || $verifyToken['api_token'] !== $apiToken) {
                    error_log('AuthController - WARNING: Token not saved correctly! Expected: ' . substr($apiToken, 0, 20) . '... Got: ' . ($verifyToken['api_token'] ?? 'NULL'));
                    // Try direct SQL update as fallback
                    $db->query("UPDATE users SET api_token = ?, api_token_expires = ? WHERE id = ?", [$apiToken, $expiresAt, $user->id]);
                } else {
                    error_log('AuthController - Token saved successfully for user ID: ' . $user->id);
                }
                
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Giriş başarılı',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                        'avatar' => $user->avatar,
                    ],
                    'token' => $apiToken,
                    'expires_at' => $expiresAt
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            // Redirect based on user role for web
            // Check if there's an intended URL (redirect after login)
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $intendedUrl = $_SESSION['intended_url'] ?? null;
            if ($intendedUrl) {
                unset($_SESSION['intended_url']);
                $this->redirect($intendedUrl);
                return;
            }
            
            switch ($user->role) {
                case 'admin':
                    $this->redirect('/admin');
                    break;
                case 'vendor':
                    $this->redirect('/vendor');
                    break;
                case 'vet':
                    $this->redirect('/vet');
                    break;
                case 'customer':
                default:
                    $this->redirect('/profile');
                    break;
            }
        } else {
            // Failed login
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode([
                    'success' => false,
                    'message' => 'Geçersiz email veya şifre'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            // Record failed attempt to rate limit (increment session key)
            $rateKey = 'rate_limit_login_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
            if (session_status() === PHP_SESSION_NONE) { session_start(); }
            if (!isset($_SESSION[$rateKey])) {
                $_SESSION[$rateKey] = [ 'attempts' => 0, 'first_attempt' => time() ];
            }
            $_SESSION[$rateKey]['attempts']++;
            
            // Log failed login attempt
            // try {
            //     AuditLog::logFailedLogin($email, [
            //         'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            //         'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
            //     ]);
            // } catch (Exception $e) {
            //     error_log("AuditLog error: " . $e->getMessage());
            // }

            $this->flash('error', 'E-posta adresi veya şifre hatalı.');
            $this->back();
        }
    }

    public function showRegister()
    {
        if (!$this->requireGuest()) {
            return;
        }

        \Core\View::render('auth/register', [
            'title' => 'Kayıt Ol',
            'user' => Auth::user(),
            'csrf_token' => \Core\CSRF::getToken()
        ]);
    }

    public function register()
    {
        if (!$this->requireGuest()) {
            return;
        }

        $data = $_POST;
        $role = $data['role'] ?? 'customer';
        
        $rules = [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|phone',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password',
            'role' => 'required|in:customer,vendor,vet'
        ];
        
        // Add role-specific validation rules
        if ($role === 'vendor') {
            $rules['shop_name'] = 'required|min:2|max:100';
        } elseif ($role === 'vet') {
            $rules['clinic_name'] = 'required|min:2|max:100';
            $rules['license_number'] = 'required|min:5|max:50';
            $rules['city'] = 'required|min:2|max:100';
            $rules['address'] = 'required|min:10|max:500';
        }

        $messages = [
            'email.unique' => 'Bu e-posta adresi zaten kullanılıyor.',
            'password_confirmation.same' => 'Şifreler eşleşmiyor.',
            'role.in' => 'Geçersiz hesap türü seçildi.'
        ];

        if (!$this->validate($data, $rules, $messages)) {
            $this->back();
            return;
        }

        // Check rate limiting
        if (!Auth::rateLimit('register', 3, 60)) {
            $this->flash('error', 'Çok fazla kayıt denemesi yapıldı. Lütfen 1 saat sonra tekrar deneyin.');
            $this->back();
            return;
        }

        $userData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'],
            'role' => $role
        ];

        $user = Auth::register($userData);

        if ($user) {
            // Log user registration
            AuditLog::logCreate('user', $user->id, $userData, [
                'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);
            
            // Handle role-specific data
            if ($role === 'vendor') {
                $this->createVendor($user->id, $data);
            } elseif ($role === 'vet') {
                $this->createVet($user->id, $data);
            }
            
            // Send welcome email
            try {
                \Core\Mailer::sendWelcomeEmail($user);
            } catch (\Exception $e) {
                error_log("Email sending failed: " . $e->getMessage());
            }

            // Auto login after registration
            Auth::login($user->email, $data['password']);

            $message = 'Kayıt işlemi başarılı. Hoş geldiniz!';
            if ($role === 'vendor' || $role === 'vet') {
                $message .= ' Başvurunuz incelendikten sonra hesabınız aktif edilecektir.';
            }
            $this->flash('success', $message);
            $this->redirect('/');
        } else {
            $this->flash('error', 'Kayıt işlemi sırasında bir hata oluştu.');
            $this->back();
        }
    }
    
    private function createVendor($userId, $data)
    {
        $vendorData = [
            'user_id' => $userId,
            'shop_name' => $data['shop_name'] ?? '',
            'tax_no' => $data['tax_no'] ?? null,
            'iban' => $data['iban'] ?? null,
            'documents' => $this->uploadDocuments('vendor_documents'),
            'status' => 'pending',
            'commission_rate' => 0.10, // 10% default
            'balance' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $db = \Core\Database::getInstance();
        return $db->insert('vendors', $vendorData);
    }
    
    private function createVet($userId, $data)
    {
        $vetData = [
            'user_id' => $userId,
            'clinic_name' => $data['clinic_name'] ?? '',
            'license_number' => $data['license_number'] ?? '',
            'city' => $data['city'] ?? '',
            'district' => $data['district'] ?? null,
            'address' => $data['address'] ?? '',
            'documents' => $this->uploadDocuments('vet_documents'),
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $db = \Core\Database::getInstance();
        return $db->insert('vets', $vetData);
    }
    
    private function uploadDocuments($fieldName)
    {
        if (!isset($_FILES[$fieldName])) {
            return null;
        }
        
        $files = $_FILES[$fieldName];
        $uploadedFiles = [];
        $fileCount = is_array($files['name']) ? count($files['name']) : 1;
        $baseStorage = dirname(__DIR__, 2) . '/storage/uploads';

        for ($i = 0; $i < $fileCount; $i++) {
            $fileName = is_array($files['name']) ? $files['name'][$i] : $files['name'];
            $fileTmp = is_array($files['tmp_name']) ? $files['tmp_name'][$i] : $files['tmp_name'];
            $fileSize = is_array($files['size']) ? $files['size'][$i] : $files['size'];
            $fileError = is_array($files['error']) ? $files['error'][$i] : $files['error'];
            
            if ($fileError !== UPLOAD_ERR_OK) {
                continue;
            }

            try {
                $result = Upload::store([
                    'name' => $fileName,
                    'type' => is_array($files['type']) ? ($files['type'][$i] ?? null) : ($files['type'] ?? null),
                    'tmp_name' => $fileTmp,
                    'error' => $fileError,
                    'size' => $fileSize,
                ], [
                    'destination' => $baseStorage . '/documents',
                    'relative_to' => $baseStorage,
                    'allowed_extensions' => ['pdf', 'png', 'jpg', 'jpeg'],
                    'max_size' => 5 * 1024 * 1024,
                    'prefix' => 'doc_',
                ]);

                $uploadedFiles[] = $result['relative_path'];
            } catch (\Throwable $e) {
                error_log('Document upload failed: ' . $e->getMessage());
            }
        }
        
        return !empty($uploadedFiles) ? json_encode($uploadedFiles) : null;
    }

    public function logout()
    {
        // Check if JSON response is requested
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        $formatParam = $_GET['format'] ?? '';
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false || $formatParam === 'json';

        if (!Auth::check()) {
            if ($isJsonRequest) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Zaten çıkış yapılmış'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->redirect('/');
            return;
        }

        $userId = Auth::id();
        
        // Log logout (temporarily disabled)
        // AuditLog::logLogout($userId, [
        //     'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        //     'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        // ]);

        Auth::logout();
        
        if ($isJsonRequest) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Başarıyla çıkış yaptınız.'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $this->flash('success', 'Başarıyla çıkış yaptınız.');
        $this->redirect('/auth/login');
    }

    public function showForgotPassword()
    {
        if (!$this->requireGuest()) {
            return;
        }

        $this->render('auth.forgot-password');
    }

    public function forgotPassword()
    {
        if (!$this->requireGuest()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'email' => 'required|email'
        ];

        if (!$this->validate($data, $rules)) {
            $this->back();
            return;
        }

        // Check rate limiting
        if (!Auth::rateLimit('forgot_password', 3, 60)) {
            $this->flash('error', 'Çok fazla şifre sıfırlama talebi gönderildi. Lütfen 1 saat sonra tekrar deneyin.');
            $this->back();
            return;
        }

        $email = $data['email'];
        $user = User::first('email', '=', $email);

        if ($user) {
            $token = Auth::generatePasswordResetToken($email);
            
            if ($token) {
                // Send password reset email
                try {
                    \Core\Mailer::sendPasswordReset($user, $token);
                    $this->flash('success', 'Şifre sıfırlama bağlantısı e-posta adresinize gönderildi.');
                } catch (\Exception $e) {
                    error_log("Email sending failed: " . $e->getMessage());
                    $this->flash('error', 'E-posta gönderilirken bir hata oluştu.');
                }
            } else {
                $this->flash('error', 'Şifre sıfırlama işlemi sırasında bir hata oluştu.');
            }
        } else {
            // Don't reveal if email exists or not
            $this->flash('success', 'Eğer bu e-posta adresi kayıtlıysa, şifre sıfırlama bağlantısı gönderildi.');
        }

        $this->redirect('/auth/login');
    }

    public function showResetPassword()
    {
        if (!$this->requireGuest()) {
            return;
        }

        $token = $_GET['token'] ?? null;
        
        if (!$token || !Auth::verifyPasswordResetToken($token)) {
            $this->flash('error', 'Geçersiz veya süresi dolmuş şifre sıfırlama bağlantısı.');
            $this->redirect('/auth/login');
            return;
        }

        $this->render('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword()
    {
        if (!$this->requireGuest()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'token' => 'required',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password'
        ];

        $messages = [
            'password_confirmation.same' => 'Şifreler eşleşmiyor.'
        ];

        if (!$this->validate($data, $rules, $messages)) {
            $this->back();
            return;
        }

        $token = $data['token'];
        $userId = Auth::verifyPasswordResetToken($token);

        if (!$userId) {
            $this->flash('error', 'Geçersiz veya süresi dolmuş şifre sıfırlama bağlantısı.');
            $this->redirect('/auth/login');
            return;
        }

        $user = User::find($userId);
        if (!$user) {
            $this->flash('error', 'Kullanıcı bulunamadı.');
            $this->redirect('/auth/login');
            return;
        }

        if (Auth::updatePassword($userId, $data['password'])) {
            // Clear the reset token
            Auth::clearPasswordResetToken();

            // Log password change
            AuditLog::logPasswordChange($userId, [
                'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);

            $this->flash('success', 'Şifreniz başarıyla güncellendi. Giriş yapabilirsiniz.');
            $this->redirect('/auth/login');
        } else {
            $this->flash('error', 'Şifre güncelleme işlemi sırasında bir hata oluştu.');
            $this->back();
        }
    }

    // 2FA Methods
    public function show2FASetup()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $user = Auth::user();
        
        // Generate new secret if not exists
        if (!$user->two_factor_secret) {
            $secret = TwoFactorAuth::generateSecret();
            $backupCodes = TwoFactorAuth::generateBackupCodes();
            
            // Store temporarily in session for verification
            $_SESSION['2fa_temp_secret'] = $secret;
            $_SESSION['2fa_temp_backup_codes'] = $backupCodes;
        } else {
            $secret = $user->two_factor_secret;
            $backupCodes = json_decode($user->two_factor_backup_codes, true);
        }

        \Core\View::render('auth/2fa-setup', [
            'title' => 'İki Aşamalı Doğrulama Kurulumu',
            'user' => $user,
            'secret' => $secret,
            'backupCodes' => $backupCodes,
            'qrCodeUrl' => TwoFactorAuth::getQRCodeImageUrl($user->email, $secret),
            'csrf_token' => \Core\CSRF::getToken()
        ]);
    }

    public function verify2FASetup()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'code' => 'required|min:6|max:6'
        ];

        if (!$this->validate($data, $rules)) {
            $this->flash('error', 'Geçersiz kod formatı.');
            $this->redirect('/auth/2fa/setup');
            return;
        }

        $user = Auth::user();
        $secret = $_SESSION['2fa_temp_secret'] ?? $user->two_factor_secret;
        $backupCodes = $_SESSION['2fa_temp_backup_codes'] ?? json_decode($user->two_factor_backup_codes, true);

        if (TwoFactorAuth::verifyCode($secret, $data['code'])) {
            // Enable 2FA
            TwoFactorAuth::enable($user, $secret, $backupCodes);
            
            // Clear temp session data
            unset($_SESSION['2fa_temp_secret']);
            unset($_SESSION['2fa_temp_backup_codes']);
            
            $this->flash('success', 'İki aşamalı doğrulama başarıyla etkinleştirildi!');
            $this->redirect('/profile');
        } else {
            $this->flash('error', 'Geçersiz doğrulama kodu. Lütfen tekrar deneyin.');
            $this->redirect('/auth/2fa/setup');
        }
    }

    public function disable2FA()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'code' => 'required|min:6|max:6'
        ];

        if (!$this->validate($data, $rules)) {
            $this->flash('error', 'Geçersiz kod formatı.');
            $this->redirect('/profile');
            return;
        }

        $user = Auth::user();
        
        // Verify current code before disabling
        if (TwoFactorAuth::verifyCode($user->two_factor_secret, $data['code'])) {
            TwoFactorAuth::disable($user);
            $this->flash('success', 'İki aşamalı doğrulama devre dışı bırakıldı.');
        } else {
            $this->flash('error', 'Geçersiz doğrulama kodu.');
        }
        
        $this->redirect('/profile');
    }

    public function show2FAVerification()
    {
        if (!isset($_SESSION['2fa_required'])) {
            $this->redirect('/');
            return;
        }

        \Core\View::render('auth/2fa-verify', [
            'title' => 'İki Aşamalı Doğrulama',
            'csrf_token' => \Core\CSRF::getToken()
        ]);
    }

    public function verify2FA()
    {
        if (!isset($_SESSION['2fa_required'])) {
            $this->redirect('/');
            return;
        }

        $data = $_POST;
        $rules = [
            'code' => 'required|min:6|max:6'
        ];

        if (!$this->validate($data, $rules)) {
            $this->flash('error', 'Geçersiz kod formatı.');
            $this->redirect('/auth/2fa/verify');
            return;
        }

        $user = Auth::user();
        $code = $data['code'];

        // Try TOTP code first
        if (TwoFactorAuth::verifyCode($user->two_factor_secret, $code)) {
            // Success - complete login
            unset($_SESSION['2fa_required']);
            $_SESSION['2fa_verified'] = true;
            
            $this->flash('success', 'Giriş başarılı!');
            
            // Redirect based on user role
            switch ($user->role) {
                case 'admin':
                    $this->redirect('/admin');
                    break;
                default:
                    $this->redirect('/');
                    break;
            }
        } else {
            // Try backup code
            $updatedBackupCodes = TwoFactorAuth::verifyBackupCode($user->two_factor_backup_codes, $code);
            if ($updatedBackupCodes !== false) {
                // Update backup codes (remove used one)
                $db = \Core\Database::getInstance();
                $db->query("UPDATE users SET two_factor_backup_codes = ? WHERE id = ?", [$updatedBackupCodes, $user->id]);
                
                unset($_SESSION['2fa_required']);
                $_SESSION['2fa_verified'] = true;
                
                $this->flash('success', 'Giriş başarılı! (Yedek kod kullanıldı)');
                
                switch ($user->role) {
                    case 'admin':
                        $this->redirect('/admin');
                        break;
                    default:
                        $this->redirect('/');
                        break;
                }
            } else {
                $this->flash('error', 'Geçersiz doğrulama kodu.');
                $this->redirect('/auth/2fa/verify');
            }
        }
    }
}