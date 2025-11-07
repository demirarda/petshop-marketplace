<?php

namespace Core;

class Helper
{
    /**
     * Get product image URL with fallback to placeholder
     */
    public static function productImage($product, $size = 'medium')
    {
        // Check _images first (set by controller to avoid method conflict)
        if (isset($product->_images) && !empty($product->_images)) {
            $image = is_array($product->_images) ? $product->_images[0] : $product->_images;
            
            // If image is ProductImage object, use getUrl()
            if (is_object($image) && method_exists($image, 'getUrl')) {
                return $image->getUrl();
            }
            
            // Otherwise get path from array/object
            $imagePath = is_object($image) ? ($image->path ?? null) : ($image['path'] ?? null);
            if ($imagePath) {
                return '/uploads/products/' . $imagePath;
            }
        }
        
        // Check imageList (backward compatibility)
        if (isset($product->imageList) && !empty($product->imageList)) {
            $image = is_array($product->imageList) ? $product->imageList[0] : $product->imageList;
            
            // If image is ProductImage object, use getUrl()
            if (is_object($image) && method_exists($image, 'getUrl')) {
                return $image->getUrl();
            }
            
            // Otherwise get path from array/object
            $imagePath = is_object($image) ? ($image->path ?? null) : ($image['path'] ?? null);
            if ($imagePath) {
                return '/uploads/products/' . $imagePath;
            }
        }
        
        // Check if product has images property
        if (isset($product->images) && !empty($product->images)) {
            $image = is_array($product->images) ? $product->images[0] : $product->images;
            
            // If image is ProductImage object, use getUrl()
            if (is_object($image) && method_exists($image, 'getUrl')) {
                return $image->getUrl();
            }
            
            // Otherwise get path from array/object
            $imagePath = is_object($image) ? ($image->path ?? null) : ($image['path'] ?? null);
            if ($imagePath) {
                return '/uploads/products/' . $imagePath;
            }
        }
        
        // Check if product has main_image property
        if (isset($product->main_image) && !empty($product->main_image)) {
            return '/uploads/products/' . $product->main_image;
        }
        
        // Return category-based placeholder
        return self::categoryPlaceholder($product->category_id ?? null);
    }
    
    /**
     * Get category-based placeholder image
     */
    public static function categoryPlaceholder($categoryId = null)
    {
        // Placeholder images by category
        $placeholders = [
            1 => 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=400', // Köpek
            2 => 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=400', // Kedi
            3 => 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=400', // Kuş
            4 => 'https://images.unsplash.com/photo-1535591273668-578e31182c4f?w=400', // Balık
            5 => 'https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=400', // Kemirgen
        ];
        
        if ($categoryId && isset($placeholders[$categoryId])) {
            return $placeholders[$categoryId];
        }
        
        // Default pet placeholder
        return 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?w=400';
    }
    
    /**
     * Format price with currency
     */
    public static function formatPrice($price, $currency = '₺')
    {
        return number_format($price, 2, ',', '.') . ' ' . $currency;
    }
    
    /**
     * Get status badge HTML
     */
    public static function statusBadge($status, $type = 'order')
    {
        $badges = [
            'order' => [
                'pending' => '<span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">Bekliyor</span>',
                'processing' => '<span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">İşleniyor</span>',
                'shipped' => '<span class="inline-flex rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-800">Kargoda</span>',
                'delivered' => '<span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">Teslim Edildi</span>',
                'cancelled' => '<span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">İptal</span>',
            ],
            'appointment' => [
                'pending' => '<span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">Bekliyor</span>',
                'confirmed' => '<span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">Onaylandı</span>',
                'completed' => '<span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">Tamamlandı</span>',
                'cancelled' => '<span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">İptal</span>',
            ],
            'payment' => [
                'pending' => '<span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">Bekliyor</span>',
                'completed' => '<span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">Ödendi</span>',
                'failed' => '<span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">Başarısız</span>',
                'refunded' => '<span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-800">İade Edildi</span>',
            ]
        ];
        
        return $badges[$type][$status] ?? '<span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-800">' . ucfirst($status) . '</span>';
    }
    
    /**
     * Truncate text
     */
    public static function truncate($text, $length = 100, $suffix = '...')
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        
        return mb_substr($text, 0, $length) . $suffix;
    }
    
    /**
     * Time ago helper
     */
    public static function timeAgo($datetime)
    {
        $time = strtotime($datetime);
        $diff = time() - $time;
        
        if ($diff < 60) {
            return 'Az önce';
        } elseif ($diff < 3600) {
            return floor($diff / 60) . ' dakika önce';
        } elseif ($diff < 86400) {
            return floor($diff / 3600) . ' saat önce';
        } elseif ($diff < 604800) {
            return floor($diff / 86400) . ' gün önce';
        } else {
            return date('d.m.Y', $time);
        }
    }
    
    /**
     * Get user avatar
     */
    public static function userAvatar($user, $size = 48)
    {
        if (isset($user->avatar) && !empty($user->avatar)) {
            return '/storage/uploads/avatars/' . $user->avatar;
        }
        
        // Generate initials avatar
        $name = $user->name ?? 'User';
        return 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&size=' . $size . '&background=random';
    }
    
    /**
     * Generate SEO-friendly slug
     */
    public static function slug($string)
    {
        $turkish = ['ı', 'ğ', 'ü', 'ş', 'ö', 'ç', 'İ', 'Ğ', 'Ü', 'Ş', 'Ö', 'Ç'];
        $english = ['i', 'g', 'u', 's', 'o', 'c', 'i', 'g', 'u', 's', 'o', 'c'];
        $string = str_replace($turkish, $english, $string);
        
        $string = strtolower($string);
        $string = preg_replace('/[^a-z0-9]+/', '-', $string);
        $string = trim($string, '-');
        
        return $string;
    }
    
    /**
     * Check if value is valid email
     */
    public static function isEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Sanitize string
     */
    public static function sanitize($string)
    {
        return htmlspecialchars(strip_tags($string), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Format phone number
     */
    public static function formatPhone($phone)
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (strlen($phone) === 11 && substr($phone, 0, 1) === '0') {
            return '(' . substr($phone, 0, 4) . ') ' . substr($phone, 4, 3) . ' ' . substr($phone, 7, 2) . ' ' . substr($phone, 9, 2);
        }
        
        return $phone;
    }
    
    /**
     * Get file size in human readable format
     */
    public static function fileSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }
    
    /**
     * Generate random token
     */
    public static function generateToken($length = 32)
    {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Check if URL is external
     */
    public static function isExternalUrl($url)
    {
        $host = parse_url($url, PHP_URL_HOST);
        $serverHost = $_SERVER['HTTP_HOST'] ?? '';
        
        return $host && $host !== $serverHost;
    }
    
    /**
     * Get discount percentage
     */
    public static function discountPercent($original, $current)
    {
        if ($original <= 0) return 0;
        return round((($original - $current) / $original) * 100);
    }
}

