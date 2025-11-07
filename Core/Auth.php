<?php

namespace Core;

use App\Models\User;

class Auth
{
    private static $user = null;

    public static function init()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['user_id'])) {
            self::$user = User::find($_SESSION['user_id']);
        }
    }

    public static function login($email, $password)
    {
        // Direct database query to get password_hash (User model hides it)
        $db = \Core\Database::getInstance();
        $userData = $db->fetch(
            "SELECT * FROM users WHERE email = ?",
            [$email]
        );
        
        if (!$userData || !password_verify($password, $userData['password_hash'] ?? '')) {
            return false;
        }

        if ($userData['status'] !== 'active') {
            return false;
        }

        // Create User object from fetched data
        $user = new User($userData);
        
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_role'] = $user->role;
        self::$user = $user;

        return true;
    }

    public static function logout()
    {
        session_destroy();
        self::$user = null;
    }

    public static function user()
    {
        return self::$user;
    }

    public static function id()
    {
        return self::$user ? self::$user->id : null;
    }

    public static function role()
    {
        return self::$user ? self::$user->role : null;
    }

    public static function check()
    {
        return self::$user !== null;
    }

    public static function guest()
    {
        return !self::check();
    }

    public static function hasRole($role)
    {
        if (!self::check()) {
            return false;
        }

        if (is_array($role)) {
            return in_array(self::$user->role, $role);
        }

        return self::$user->role === $role;
    }

    public static function isAdmin()
    {
        return self::hasRole('admin');
    }

    public static function isVendor()
    {
        return self::hasRole('vendor');
    }

    public static function isVet()
    {
        return self::hasRole('vet');
    }

    public static function isCustomer()
    {
        return self::hasRole('customer');
    }

    public static function attempt($credentials)
    {
        $email = $credentials['email'] ?? '';
        $password = $credentials['password'] ?? '';
        
        return self::login($email, $password);
    }

    public static function register($data)
    {
        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'] ?? null;
        $user->password_hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $user->role = $data['role'] ?? 'customer';
        $user->status = 'active';
        $user->created_at = date('Y-m-d H:i:s');
        $user->updated_at = date('Y-m-d H:i:s');

        if ($user->save()) {
            return $user;
        }

        return false;
    }

    public static function updatePassword($userId, $newPassword)
    {
        $user = User::find($userId);
        if (!$user) {
            return false;
        }

        $user->password_hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $user->updated_at = date('Y-m-d H:i:s');
        
        return $user->save();
    }

    public static function generatePasswordResetToken($email)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $users = User::where('email', $email);
        $user = !empty($users) ? $users[0] : null;
        if (!$user) {
            return false;
        }

        $token = bin2hex(random_bytes(32));
        
        // Store token in session or create a password_reset_tokens table
        $_SESSION['password_reset_token'] = [
            'user_id' => $user->id,
            'token' => $token,
            'expires_at' => time() + 3600 // 1 hour
        ];

        return $token;
    }

    public static function verifyPasswordResetToken($token)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['password_reset_token'])) {
            return false;
        }

        $resetData = $_SESSION['password_reset_token'];
        
        if ($resetData['token'] !== $token || $resetData['expires_at'] < time()) {
            unset($_SESSION['password_reset_token']);
            return false;
        }

        return $resetData['user_id'];
    }

    public static function clearPasswordResetToken()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        unset($_SESSION['password_reset_token']);
    }

    public static function rateLimit($action, $maxAttempts = 5, $windowMinutes = 15)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $key = "rate_limit_{$action}_" . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'attempts' => 0,
                'first_attempt' => time()
            ];
        }

        $data = $_SESSION[$key];
        
        // Reset if window has passed
        if (time() - $data['first_attempt'] > $windowMinutes * 60) {
            $_SESSION[$key] = [
                'attempts' => 1,
                'first_attempt' => time()
            ];
            return true;
        }

        // Check if limit exceeded
        if ($data['attempts'] >= $maxAttempts) {
            return false;
        }

        // Increment attempts
        $_SESSION[$key]['attempts']++;
        return true;
    }

    public static function getRateLimitRemaining($action, $maxAttempts = 5)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $key = "rate_limit_{$action}_" . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        
        if (!isset($_SESSION[$key])) {
            return $maxAttempts;
        }

        $data = $_SESSION[$key];
        return max(0, $maxAttempts - $data['attempts']);
    }
}
