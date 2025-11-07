<?php

namespace App\Controllers;

use Core\Database;
use Core\Auth;

class VisualDesignController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        // Get visual design overview data with error handling
        $overview = [];
        $recentUploads = [];
        $designTemplates = [];
        $imageAnalytics = [];
        $arVrProjects = [];
        
        try {
            $overview = $this->getVisualDesignOverview($userId);
        } catch (\Exception $e) {
            // Ignore
        }
        
        try {
            $recentUploads = $this->getRecentUploads($userId);
        } catch (\Exception $e) {
            // Ignore
        }
        
        try {
            $designTemplates = $this->getDesignTemplates($userId);
        } catch (\Exception $e) {
            // Ignore
        }
        
        try {
            $imageAnalytics = $this->getImageAnalytics($userId);
        } catch (\Exception $e) {
            // Ignore
        }
        
        try {
            $arVrProjects = $this->getARVRProjects($userId);
        } catch (\Exception $e) {
            // Ignore
        }
        
        $this->render('vendor/visual-design', [
            'title' => 'Görsel ve Tasarım Araçları',
            'vendor' => $vendor,
            'design' => is_array($overview) ? $overview : [],
            'overview' => $overview,
            'recentUploads' => $recentUploads,
            'designTemplates' => $designTemplates,
            'imageAnalytics' => $imageAnalytics,
            'arVrProjects' => $arVrProjects
        ]);
    }

    public function imageManager()
    {
        $userId = Auth::id();
        
        $images = $this->getUserImages($userId);
        $categories = $this->getImageCategories($userId);
        $storageUsage = $this->getStorageUsage($userId);
        
        $this->view('vendor/visual-design-images', [
            'title' => 'Görsel Yönetimi',
            'images' => $images,
            'categories' => $categories,
            'storageUsage' => $storageUsage
        ]);
    }

    public function uploadImage()
    {
        Auth::requirePermission('vendor');
        
        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $this->flash('error', 'Görsel yükleme hatası.');
            $this->redirect('/vendor/visual-design/images');
            return;
        }
        
        $file = $_FILES['image'];
        $categoryId = $_POST['category_id'] ?? null;
        $description = $_POST['description'] ?? '';
        $tags = $_POST['tags'] ?? '';
        
        try {
            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($file['type'], $allowedTypes)) {
                $this->flash('error', 'Desteklenmeyen dosya formatı.');
                $this->redirect('/vendor/visual-design/images');
                return;
            }
            
            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '_' . time() . '.' . $extension;
            $uploadPath = 'storage/uploads/images/' . $filename;
            
            // Create directory if not exists
            $uploadDir = dirname($uploadPath);
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                // Get image dimensions
                $imageInfo = getimagesize($uploadPath);
                $width = $imageInfo[0];
                $height = $imageInfo[1];
                $fileSize = filesize($uploadPath);
                
                // Save to database
                $db = Database::getInstance();
                $db->execute("
                    INSERT INTO user_images (
                        user_id, filename, original_name, file_path, file_size,
                        width, height, category_id, description, tags, created_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
                ", [Auth::id(), $filename, $file['name'], $uploadPath, $fileSize, $width, $height, $categoryId, $description, $tags]);
                
                $this->flash('success', 'Görsel başarıyla yüklendi.');
            } else {
                $this->flash('error', 'Görsel yüklenirken bir hata oluştu.');
            }
            
        } catch (Exception $e) {
            $this->flash('error', 'Görsel yüklenirken bir hata oluştu.');
        }
        
        $this->redirect('/vendor/visual-design/images');
    }

    public function deleteImage()
    {
        Auth::requirePermission('vendor');
        
        $imageId = $_POST['image_id'] ?? null;
        
        if (!$imageId) {
            $this->flash('error', 'Görsel ID\'si eksik.');
            $this->redirect('/vendor/visual-design/images');
            return;
        }
        
        try {
            $db = Database::getInstance();
            
            // Get image info
            $image = $db->fetch("
                SELECT * FROM user_images 
                WHERE id = ? AND user_id = ?
            ", [$imageId, Auth::id()]);
            
            if (!$image) {
                $this->flash('error', 'Görsel bulunamadı.');
                $this->redirect('/vendor/visual-design/images');
                return;
            }
            
            // Delete file
            if (file_exists($image['file_path'])) {
                unlink($image['file_path']);
            }
            
            // Delete from database
            $db->execute("
                DELETE FROM user_images 
                WHERE id = ? AND user_id = ?
            ", [$imageId, Auth::id()]);
            
            $this->flash('success', 'Görsel başarıyla silindi.');
            
        } catch (Exception $e) {
            $this->flash('error', 'Görsel silinirken bir hata oluştu.');
        }
        
        $this->redirect('/vendor/visual-design/images');
    }

    public function bannerCreator()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $banners = $this->getUserBanners($userId);
            $templates = $this->getBannerTemplates();
            $fonts = $this->getAvailableFonts();
            $colors = $this->getColorPalettes();
        } catch (\Exception $e) {
            $banners = [];
            $templates = $this->getDefaultTemplates();
            $fonts = $this->getDefaultFonts();
            $colors = $this->getDefaultColors();
        }
        
        $this->render('vendor/banner-creator', [
            'title' => 'Banner Oluşturucu',
            'vendor' => $vendor,
            'banners' => $banners,
            'templates' => $templates,
            'fonts' => $fonts,
            'colors' => $colors
        ]);
    }
    
    private function getDefaultTemplates()
    {
        return [
            ['id' => 1, 'name' => 'Modern Minimal', 'width' => 1200, 'height' => 400],
            ['id' => 2, 'name' => 'Kampanya Banner', 'width' => 1920, 'height' => 600],
            ['id' => 3, 'name' => 'Instagram Post', 'width' => 1080, 'height' => 1080],
            ['id' => 4, 'name' => 'Facebook Cover', 'width' => 820, 'height' => 312]
        ];
    }
    
    private function getDefaultFonts()
    {
        return ['Arial', 'Helvetica', 'Georgia', 'Times New Roman', 'Courier', 'Verdana', 'Public Sans'];
    }
    
    private function getDefaultColors()
    {
        return [
            ['name' => 'Modern', 'colors' => ['#667eea', '#764ba2', '#f093fb']],
            ['name' => 'Nature', 'colors' => ['#56ab2f', '#a8e063', '#7ec8e3']],
            ['name' => 'Sunset', 'colors' => ['#ff6a00', '#ee0979', '#ff8c00']],
            ['name' => 'Ocean', 'colors' => ['#2e3192', '#1bffff', '#00d4ff']]
        ];
    }

    public function createBanner()
    {
        Auth::requirePermission('vendor');
        
        $title = $_POST['title'] ?? '';
        $templateId = $_POST['template_id'] ?? null;
        $width = $_POST['width'] ?? 800;
        $height = $_POST['height'] ?? 400;
        $backgroundColor = $_POST['background_color'] ?? '#ffffff';
        $text = $_POST['text'] ?? '';
        $fontFamily = $_POST['font_family'] ?? 'Arial';
        $fontSize = $_POST['font_size'] ?? 24;
        $textColor = $_POST['text_color'] ?? '#000000';
        $elements = $_POST['elements'] ?? '[]';
        
        if (!$title) {
            $this->flash('error', 'Başlık alanı zorunludur.');
            $this->redirect('/vendor/visual-design/banners');
            return;
        }
        
        try {
            $db = Database::getInstance();
            
            // Save banner data
            $bannerId = $db->execute("
                INSERT INTO banners (
                    user_id, title, template_id, width, height, background_color,
                    text, font_family, font_size, text_color, elements, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
            ", [Auth::id(), $title, $templateId, $width, $height, $backgroundColor, $text, $fontFamily, $fontSize, $textColor, $elements]);
            
            // Generate banner image (simulated)
            $bannerPath = $this->generateBannerImage($bannerId, $width, $height, $backgroundColor, $text, $fontFamily, $fontSize, $textColor);
            
            // Update banner with generated path
            $db->execute("
                UPDATE banners 
                SET image_path = ?, updated_at = datetime('now')
                WHERE id = ?
            ", [$bannerPath, $bannerId]);
            
            $this->flash('success', 'Banner başarıyla oluşturuldu.');
            $this->redirect('/vendor/visual-design/banners');
            
        } catch (Exception $e) {
            $this->flash('error', 'Banner oluşturulurken bir hata oluştu.');
            $this->redirect('/vendor/visual-design/banners');
        }
    }

    public function arVrManager()
    {
        $userId = Auth::id();
        
        $projects = $this->getARVRProjects($userId);
        $templates = $this->getARVRTemplates();
        $devices = $this->getARVRDevices();
        
        $this->view('vendor/visual-design-ar-vr', [
            'title' => 'AR/VR Yönetimi',
            'projects' => $projects,
            'templates' => $templates,
            'devices' => $devices
        ]);
    }

    public function createARVRProject()
    {
        Auth::requirePermission('vendor');
        
        $name = $_POST['name'] ?? '';
        $type = $_POST['type'] ?? 'ar'; // ar or vr
        $templateId = $_POST['template_id'] ?? null;
        $description = $_POST['description'] ?? '';
        $targetDevice = $_POST['target_device'] ?? 'mobile';
        
        if (!$name) {
            $this->flash('error', 'Proje adı zorunludur.');
            $this->redirect('/vendor/visual-design/ar-vr');
            return;
        }
        
        try {
            $db = Database::getInstance();
            
            $projectId = $db->execute("
                INSERT INTO ar_vr_projects (
                    user_id, name, type, template_id, description, target_device, status, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, 'draft', datetime('now'))
            ", [Auth::id(), $name, $type, $templateId, $description, $targetDevice]);
            
            $this->flash('success', 'AR/VR projesi başarıyla oluşturuldu.');
            $this->redirect('/vendor/visual-design/ar-vr');
            
        } catch (Exception $e) {
            $this->flash('error', 'Proje oluşturulurken bir hata oluştu.');
            $this->redirect('/vendor/visual-design/ar-vr');
        }
    }

    public function imageOptimization()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $optimizationSettings = $this->getOptimizationSettings($userId);
            $optimizationHistory = $this->getOptimizationHistory($userId);
            $compressionStats = $this->getCompressionStats($userId);
        } catch (\Exception $e) {
            $optimizationSettings = $this->getDefaultOptimizationSettings();
            $optimizationHistory = [];
            $compressionStats = [
                'total_optimized' => 0,
                'space_saved' => 0,
                'avg_reduction' => 0
            ];
        }
        
        $this->render('vendor/image-optimization', [
            'title' => 'Görsel Optimizasyonu',
            'vendor' => $vendor,
            'optimizationSettings' => $optimizationSettings,
            'optimizationHistory' => $optimizationHistory,
            'compressionStats' => $compressionStats
        ]);
    }
    
    private function getDefaultOptimizationSettings()
    {
        return [
            'auto_optimize' => false,
            'quality' => 85,
            'max_width' => 2000,
            'max_height' => 2000,
            'convert_to_webp' => true,
            'keep_original' => true
        ];
    }

    public function updateOptimizationSettings()
    {
        Auth::requirePermission('vendor');
        
        $autoOptimize = $_POST['auto_optimize'] ?? 0;
        $compressionQuality = $_POST['compression_quality'] ?? 85;
        $maxWidth = $_POST['max_width'] ?? 1920;
        $maxHeight = $_POST['max_height'] ?? 1080;
        $generateWebP = $_POST['generate_webp'] ?? 0;
        $generateThumbnails = $_POST['generate_thumbnails'] ?? 1;
        
        try {
            $db = Database::getInstance();
            
            $db->execute("
                INSERT OR REPLACE INTO image_optimization_settings (
                    user_id, auto_optimize, compression_quality, max_width, max_height,
                    generate_webp, generate_thumbnails, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, datetime('now'))
            ", [Auth::id(), $autoOptimize, $compressionQuality, $maxWidth, $maxHeight, $generateWebP, $generateThumbnails]);
            
            $this->flash('success', 'Optimizasyon ayarları güncellendi.');
            $this->redirect('/vendor/visual-design/optimization');
            
        } catch (Exception $e) {
            $this->flash('error', 'Ayarlar güncellenirken bir hata oluştu.');
            $this->redirect('/vendor/visual-design/optimization');
        }
    }

    public function analytics()
    {
        $userId = Auth::id();
        
        $imageStats = $this->getImageStats($userId);
        $bannerStats = $this->getBannerStats($userId);
        $arVrStats = $this->getARVRStats($userId);
        $performanceMetrics = $this->getPerformanceMetrics($userId);
        
        $this->view('vendor/visual-design-analytics', [
            'title' => 'Görsel Analitikleri',
            'imageStats' => $imageStats,
            'bannerStats' => $bannerStats,
            'arVrStats' => $arVrStats,
            'performanceMetrics' => $performanceMetrics
        ]);
    }

    // Private helper methods
    private function getVisualDesignOverview($userId)
    {
        $db = Database::getInstance();
        
        $overview = $db->fetch("
            SELECT 
                (SELECT COUNT(*) FROM user_images WHERE user_id = ?) as total_images,
                (SELECT COUNT(*) FROM banners WHERE user_id = ?) as total_banners,
                (SELECT COUNT(*) FROM ar_vr_projects WHERE user_id = ?) as total_ar_vr_projects,
                (SELECT SUM(file_size) FROM user_images WHERE user_id = ?) as total_storage_used,
                (SELECT COUNT(*) FROM image_categories WHERE user_id = ?) as total_categories
        ", [$userId, $userId, $userId, $userId, $userId]);
        
        return $overview ?: [
            'total_images' => 0,
            'total_banners' => 0,
            'total_ar_vr_projects' => 0,
            'total_storage_used' => 0,
            'total_categories' => 0
        ];
    }

    private function getRecentUploads($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT ui.*, ic.name as category_name
            FROM user_images ui
            LEFT JOIN image_categories ic ON ui.category_id = ic.id
            WHERE ui.user_id = ?
            ORDER BY ui.created_at DESC
            LIMIT 10
        ", [$userId]);
    }

    private function getDesignTemplates($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM banner_templates 
            WHERE is_active = 1
            ORDER BY usage_count DESC
            LIMIT 8
        ");
    }

    private function getImageAnalytics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                DATE(created_at) as date,
                COUNT(*) as upload_count,
                AVG(file_size) as avg_file_size
            FROM user_images 
            WHERE user_id = ? AND created_at >= date('now', '-30 days')
            GROUP BY DATE(created_at)
            ORDER BY date DESC
        ", [$userId]);
    }

    private function getARVRProjects($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT ar.*, bt.name as template_name
            FROM ar_vr_projects ar
            LEFT JOIN ar_vr_templates bt ON ar.template_id = bt.id
            WHERE ar.user_id = ?
            ORDER BY ar.created_at DESC
            LIMIT 10
        ", [$userId]);
    }

    private function getUserImages($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT ui.*, ic.name as category_name
            FROM user_images ui
            LEFT JOIN image_categories ic ON ui.category_id = ic.id
            WHERE ui.user_id = ?
            ORDER BY ui.created_at DESC
        ", [$userId]);
    }

    private function getImageCategories($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM image_categories 
            WHERE user_id = ? OR user_id IS NULL
            ORDER BY name
        ", [$userId]);
    }

    private function getStorageUsage($userId)
    {
        $db = Database::getInstance();
        return $db->fetch("
            SELECT 
                SUM(file_size) as total_size,
                COUNT(*) as total_files,
                AVG(file_size) as avg_file_size
            FROM user_images 
            WHERE user_id = ?
        ", [$userId]);
    }

    private function getUserBanners($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT b.*, bt.name as template_name
            FROM banners b
            LEFT JOIN banner_templates bt ON b.template_id = bt.id
            WHERE b.user_id = ?
            ORDER BY b.created_at DESC
        ", [$userId]);
    }

    private function getBannerTemplates()
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM banner_templates 
            WHERE is_active = 1
            ORDER BY category, name
        ");
    }

    private function getAvailableFonts()
    {
        return [
            'Arial' => 'Arial',
            'Helvetica' => 'Helvetica',
            'Times New Roman' => 'Times New Roman',
            'Georgia' => 'Georgia',
            'Verdana' => 'Verdana',
            'Impact' => 'Impact',
            'Comic Sans MS' => 'Comic Sans MS',
            'Trebuchet MS' => 'Trebuchet MS'
        ];
    }

    private function getColorPalettes()
    {
        return [
            'primary' => ['#3B82F6', '#1E40AF', '#1E3A8A'],
            'secondary' => ['#10B981', '#059669', '#047857'],
            'accent' => ['#F59E0B', '#D97706', '#B45309'],
            'neutral' => ['#6B7280', '#374151', '#111827'],
            'warm' => ['#EF4444', '#DC2626', '#B91C1C'],
            'cool' => ['#8B5CF6', '#7C3AED', '#6D28D9']
        ];
    }

    private function generateBannerImage($bannerId, $width, $height, $backgroundColor, $text, $fontFamily, $fontSize, $textColor)
    {
        // Simulate banner generation
        $filename = 'banner_' . $bannerId . '_' . time() . '.png';
        $path = 'storage/uploads/banners/' . $filename;
        
        // Create directory if not exists
        $uploadDir = dirname($path);
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Create a simple banner image (in real implementation, use GD or ImageMagick)
        // For now, just create a placeholder file
        file_put_contents($path, 'Banner placeholder');
        
        return $path;
    }

    private function getARVRTemplates()
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM ar_vr_templates 
            WHERE is_active = 1
            ORDER BY category, name
        ");
    }

    private function getARVRDevices()
    {
        return [
            'mobile' => 'Mobil Cihaz',
            'tablet' => 'Tablet',
            'desktop' => 'Masaüstü',
            'vr_headset' => 'VR Başlığı',
            'ar_glasses' => 'AR Gözlük'
        ];
    }

    private function getOptimizationSettings($userId)
    {
        $db = Database::getInstance();
        $settings = $db->fetch("
            SELECT * FROM image_optimization_settings 
            WHERE user_id = ?
        ", [$userId]);
        
        return $settings ?: [
            'auto_optimize' => 1,
            'compression_quality' => 85,
            'max_width' => 1920,
            'max_height' => 1080,
            'generate_webp' => 1,
            'generate_thumbnails' => 1
        ];
    }

    private function getOptimizationHistory($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM image_optimization_log 
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT 20
        ", [$userId]);
    }

    private function getCompressionStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetch("
            SELECT 
                COUNT(*) as total_optimized,
                AVG(original_size - optimized_size) as avg_size_reduction,
                SUM(original_size - optimized_size) as total_size_saved
            FROM image_optimization_log 
            WHERE user_id = ?
        ", [$userId]);
    }

    private function getImageStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                ic.name as category,
                COUNT(ui.id) as image_count,
                AVG(ui.file_size) as avg_file_size,
                SUM(ui.file_size) as total_size
            FROM user_images ui
            LEFT JOIN image_categories ic ON ui.category_id = ic.id
            WHERE ui.user_id = ?
            GROUP BY ic.id, ic.name
            ORDER BY image_count DESC
        ", [$userId]);
    }

    private function getBannerStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                bt.name as template,
                COUNT(b.id) as banner_count,
                AVG(b.width * b.height) as avg_size
            FROM banners b
            LEFT JOIN banner_templates bt ON b.template_id = bt.id
            WHERE b.user_id = ?
            GROUP BY bt.id, bt.name
            ORDER BY banner_count DESC
        ", [$userId]);
    }

    private function getARVRStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                type,
                COUNT(*) as project_count,
                AVG(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completion_rate
            FROM ar_vr_projects 
            WHERE user_id = ?
            GROUP BY type
        ", [$userId]);
    }

    private function getPerformanceMetrics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                'Image Load Time' as metric,
                AVG(load_time) as avg_value,
                'ms' as unit
            FROM image_performance_log 
            WHERE user_id = ?
            UNION ALL
            SELECT 
                'Banner Generation Time' as metric,
                AVG(generation_time) as avg_value,
                'ms' as unit
            FROM banner_performance_log 
            WHERE user_id = ?
        ", [$userId, $userId]);
    }
}
