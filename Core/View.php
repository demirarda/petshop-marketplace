<?php

namespace Core;

class View
{
    private static $data = [];
    private static $layout = 'layouts/app';

    public static function make($view, $data = [])
    {
        self::$data = array_merge(self::$data, $data);
        
        $viewPath = __DIR__ . '/../app/Views/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewPath)) {
            throw new \Exception("View not found: {$view}");
        }

        // Extract data to variables
        extract(self::$data);
        
        // Start output buffering
        ob_start();
        
        // Include the view file
        include $viewPath;
        
        // Get the content
        $content = ob_get_clean();
        
        // Include layout if specified
        if (self::$layout) {
            $layoutPath = __DIR__ . '/../app/Views/' . str_replace('.', '/', self::$layout) . '.php';
            
            if (file_exists($layoutPath)) {
                ob_start();
                include $layoutPath;
                return ob_get_clean();
            }
        }
        
        return $content;
    }

    public static function render($view, $data = [])
    {
        echo self::make($view, $data);
    }

    public static function share($key, $value = null)
    {
        if (is_array($key)) {
            self::$data = array_merge(self::$data, $key);
        } else {
            self::$data[$key] = $value;
        }
    }

    public static function with($key, $value = null)
    {
        return self::share($key, $value);
    }

    public static function layout($layout)
    {
        self::$layout = $layout;
        return new self();
    }

    public static function noLayout()
    {
        self::$layout = null;
        return new self();
    }

    public static function exists($view)
    {
        $viewPath = __DIR__ . '/../app/Views/' . str_replace('.', '/', $view) . '.php';
        return file_exists($viewPath);
    }

    public static function escape($value)
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    public static function e($value)
    {
        return self::escape($value);
    }

    public static function old($key, $default = '')
    {
        return $_SESSION['old_input'][$key] ?? $default;
    }

    public static function error($key)
    {
        return $_SESSION['errors'][$key][0] ?? null;
    }

    public static function hasError($key)
    {
        return isset($_SESSION['errors'][$key]);
    }

    public static function errors()
    {
        return $_SESSION['errors'] ?? [];
    }

    public static function csrf()
    {
        return CSRF::field();
    }

    public static function method($method)
    {
        $method = strtoupper($method);
        if (in_array($method, ['PUT', 'PATCH', 'DELETE'])) {
            return '<input type="hidden" name="_method" value="' . $method . '">';
        }
        return '';
    }

    public static function asset($path)
    {
        $config = require __DIR__ . '/../config/app.php';
        return rtrim($config['asset_url'], '/') . '/' . ltrim($path, '/');
    }

    public static function url($path = '')
    {
        $config = require __DIR__ . '/../config/app.php';
        return rtrim($config['url'], '/') . '/' . ltrim($path, '/');
    }

    public static function route($name, $params = [])
    {
        // This would need to be implemented with named routes
        // For now, just return a basic URL
        return self::url($name);
    }

    public static function formatPrice($price, $currency = 'TRY')
    {
        $formatted = number_format($price, 2, ',', '.');
        
        switch ($currency) {
            case 'TRY':
                return $formatted . ' ₺';
            case 'USD':
                return '$' . $formatted;
            case 'EUR':
                return '€' . $formatted;
            default:
                return $formatted . ' ' . $currency;
        }
    }

    public static function formatDate($date, $format = 'd.m.Y')
    {
        if (is_string($date)) {
            $date = strtotime($date);
        }
        
        return date($format, $date);
    }

    public static function formatDateTime($date, $format = 'd.m.Y H:i')
    {
        return self::formatDate($date, $format);
    }

    public static function timeAgo($date)
    {
        if (is_string($date)) {
            $date = strtotime($date);
        }
        
        $diff = time() - $date;
        
        if ($diff < 60) {
            return 'Az önce';
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return $minutes . ' dakika önce';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' saat önce';
        } elseif ($diff < 2592000) {
            $days = floor($diff / 86400);
            return $days . ' gün önce';
        } elseif ($diff < 31536000) {
            $months = floor($diff / 2592000);
            return $months . ' ay önce';
        } else {
            $years = floor($diff / 31536000);
            return $years . ' yıl önce';
        }
    }

    public static function truncate($text, $limit = 100, $suffix = '...')
    {
        if (strlen($text) <= $limit) {
            return $text;
        }
        
        return substr($text, 0, $limit) . $suffix;
    }

    public static function slug($text)
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim($text, '-');
    }

    public static function json($data)
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public static function redirect($url, $statusCode = 302)
    {
        http_response_code($statusCode);
        header("Location: {$url}");
        exit;
    }

    public static function back()
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        self::redirect($referer);
    }
}
