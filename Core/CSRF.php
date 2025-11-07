<?php

namespace Core;

class CSRF
{
    private static $tokenName = '_token';

    public static function generateToken()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        $_SESSION['csrf_token_time'] = time();

        return $token;
    }

    public static function getToken()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['csrf_token'])) {
            return self::generateToken();
        }

        // Regenerate token if it's older than 1 hour
        if (isset($_SESSION['csrf_token_time']) && 
            (time() - $_SESSION['csrf_token_time']) > 3600) {
            return self::generateToken();
        }

        return $_SESSION['csrf_token'];
    }

    public static function verifyToken($token)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['csrf_token'])) {
            return false;
        }

        // Check if token is expired (older than 2 hours)
        if (isset($_SESSION['csrf_token_time']) && 
            (time() - $_SESSION['csrf_token_time']) > 7200) {
            unset($_SESSION['csrf_token'], $_SESSION['csrf_token_time']);
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function verifyRequest()
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        
        // Skip CSRF verification for GET requests
        if ($method === 'GET') {
            return true;
        }

        $token = null;

        // Check for token in POST data
        if (isset($_POST[self::$tokenName])) {
            $token = $_POST[self::$tokenName];
        }
        // Check for token in headers
        elseif (isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'];
        }
        // Check for token in JSON body
        elseif ($method === 'POST' && 
                isset($_SERVER['CONTENT_TYPE']) && 
                strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
            $input = json_decode(file_get_contents('php://input'), true);
            if (isset($input[self::$tokenName])) {
                $token = $input[self::$tokenName];
            }
        }

        if (!$token) {
            return false;
        }

        return self::verifyToken($token);
    }

    public static function field()
    {
        return '<input type="hidden" name="' . self::$tokenName . '" value="' . htmlspecialchars(self::getToken()) . '">';
    }

    public static function meta()
    {
        return '<meta name="csrf-token" content="' . htmlspecialchars(self::getToken()) . '">';
    }

    public static function getTokenName()
    {
        return self::$tokenName;
    }

    public static function regenerateToken()
    {
        return self::generateToken();
    }

    public static function middleware()
    {
        return function() {
            if (!self::verifyRequest()) {
                http_response_code(419);
                echo json_encode([
                    'error' => 'CSRF token mismatch',
                    'message' => 'Güvenlik nedeniyle işlem reddedildi. Lütfen sayfayı yenileyin.'
                ]);
                exit;
            }
            return true;
        };
    }
}
