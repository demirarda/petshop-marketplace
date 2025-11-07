<?php

namespace App\Controllers;

use Core\View;
use Core\Auth;
use Core\CSRF;
use Core\Validator;
use Core\Permission;
use App\Models\Setting;

abstract class Controller
{
    protected $user;

    public function __construct()
    {
        $this->user = Auth::user();
        View::share('user', $this->user);
        View::share('csrf_token', CSRF::getToken());
        
        // Share common data with all views
        $this->shareCommonData();
    }

    protected function shareCommonData()
    {
        // Site settings
        View::share('site_name', Setting::getSiteName());
        View::share('site_description', Setting::getSiteDescription());
        
        // User notifications count
        if ($this->user) {
            View::share('unread_notifications_count', \App\Models\Notification::getUnreadCountForUser($this->user->id));
        }
    }

    protected function validate($data, $rules, $messages = [])
    {
        $validator = Validator::make($data, $rules, $messages);
        
        if (!$validator->validate()) {
            $_SESSION['errors'] = $validator->errors();
            $_SESSION['old_input'] = $data;
            return false;
        }

        return true;
    }

    protected function redirect($path, $statusCode = 302)
    {
        View::redirect($path, $statusCode);
    }

    protected function back()
    {
        View::back();
    }

    protected function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        View::json($data);
    }

    protected function render($view, $data = [])
    {
        View::render($view, $data);
    }

    protected function flash($key, $message)
    {
        $_SESSION['flash'][$key] = $message;
    }

    protected function getFlash($key, $default = null)
    {
        $message = $_SESSION['flash'][$key] ?? $default;
        unset($_SESSION['flash'][$key]);
        return $message;
    }

    protected function hasFlash($key)
    {
        return isset($_SESSION['flash'][$key]);
    }

    protected function requireAuth()
    {
        if (!Auth::check()) {
            $this->redirect('/auth/login');
            return false;
        }
        return true;
    }

    protected function requireGuest()
    {
        if (Auth::check()) {
            $this->redirect('/');
            return false;
        }
        return true;
    }

    protected function notFound()
    {
        http_response_code(404);
        View::render('errors.404');
        exit;
    }

    protected function requireRole($role)
    {
        if (!Auth::hasRole($role)) {
            http_response_code(403);
            $this->render('errors.403');
            return false;
        }
        return true;
    }

    protected function requireAdmin()
    {
        return $this->requireRole('admin');
    }

    protected function requireVendor()
    {
        return $this->requireRole('vendor');
    }

    protected function requireVet()
    {
        return $this->requireRole('vet');
    }

    protected function paginate($query, $perPage = 20, $page = 1)
    {
        // This would need to be implemented based on your pagination needs
        // For now, return a simple array structure
        return [
            'data' => [],
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => 0,
            'total_pages' => 0,
            'has_next' => false,
            'has_prev' => false
        ];
    }

    protected function uploadFile($file, $directory = 'uploads')
    {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $config = require __DIR__ . '/../../config/app.php';
        $uploadConfig = $config['upload'];
        
        // Validate file type
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExtension, $uploadConfig['allowed_types'])) {
            return false;
        }

        // Validate file size
        if ($file['size'] > $uploadConfig['max_size']) {
            return false;
        }

        // Generate unique filename
        $filename = uniqid() . '.' . $fileExtension;
        $uploadPath = $uploadConfig['upload_path'] . '/' . $directory;
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $filePath = $uploadPath . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            return $directory . '/' . $filename;
        }

        return false;
    }

    protected function deleteFile($filePath)
    {
        $fullPath = __DIR__ . '/../../storage/' . $filePath;
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        return false;
    }

    protected function generateSlug($text)
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim($text, '-');
    }

    protected function formatPrice($price, $currency = 'TRY')
    {
        return View::formatPrice($price, $currency);
    }

    protected function formatDate($date, $format = 'd.m.Y')
    {
        return View::formatDate($date, $format);
    }

    protected function formatDateTime($date, $format = 'd.m.Y H:i')
    {
        return View::formatDateTime($date, $format);
    }

    protected function timeAgo($date)
    {
        return View::timeAgo($date);
    }

    protected function truncate($text, $limit = 100, $suffix = '...')
    {
        return View::truncate($text, $limit, $suffix);
    }

    /**
     * Check if current user has specific permission
     */
    protected function checkPermission($permission)
    {
        if (!$this->user) {
            return false;
        }
        
        return Permission::has($this->user->id, $permission);
    }

    /**
     * Check if current user has any of the given permissions
     */
    protected function checkAnyPermission($permissions)
    {
        if (!$this->user) {
            return false;
        }
        
        return Permission::hasAny($this->user->id, $permissions);
    }

    /**
     * Check if current user has all of the given permissions
     */
    protected function checkAllPermissions($permissions)
    {
        if (!$this->user) {
            return false;
        }
        
        return Permission::hasAll($this->user->id, $permissions);
    }

    /**
     * Check if current user is super admin
     */
    protected function isSuperAdmin()
    {
        if (!$this->user) {
            return false;
        }
        
        return Permission::isSuperAdmin($this->user->id);
    }

    /**
     * Check if current user is admin
     */
    protected function isAdmin()
    {
        if (!$this->user) {
            return false;
        }
        
        return Permission::isAdmin($this->user->id);
    }

    /**
     * Get vendor information for the current user
     */
    protected function getVendorInfo($userId)
    {
        $db = \Core\Database::getInstance();
        try {
            $vendor = $db->fetch(
                "SELECT v.*, u.name, u.email 
                 FROM vendors v 
                 JOIN users u ON v.user_id = u.id 
                 WHERE v.user_id = ?",
                [$userId]
            );
            return $vendor;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get vendor ID for the current user
     */
    protected function getVendorId()
    {
        if (!$this->user) {
            return null;
        }
        
        $vendor = $this->getVendorInfo($this->user->id);
        return $vendor ? $vendor['id'] : null;
    }
}
