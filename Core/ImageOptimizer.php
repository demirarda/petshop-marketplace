<?php

namespace Core;

/**
 * Image Optimization for V3 Performance Features
 * Handles image compression, resizing, and format conversion
 */
class ImageOptimizer
{
    private $config;
    private $uploadPath;
    
    public function __construct()
    {
        $this->config = require __DIR__ . '/../config/app.php';
        $this->uploadPath = $this->config['upload']['upload_path'];
    }
    
    /**
     * Optimize uploaded image
     */
    public function optimize($sourcePath, $options = [])
    {
        $defaultOptions = [
            'max_width' => 1200,
            'max_height' => 1200,
            'quality' => 85,
            'format' => 'webp', // webp, jpg, png
            'create_thumbnail' => true,
            'thumbnail_size' => 300
        ];
        
        $options = array_merge($defaultOptions, $options);
        
        // Check if source file exists
        if (!file_exists($sourcePath)) {
            throw new \Exception("Source image not found: {$sourcePath}");
        }
        
        // Get image info
        $imageInfo = getimagesize($sourcePath);
        if (!$imageInfo) {
            throw new \Exception("Invalid image file");
        }
        
        $sourceWidth = $imageInfo[0];
        $sourceHeight = $imageInfo[1];
        $sourceType = $imageInfo[2];
        
        // Create source image resource
        $sourceImage = $this->createImageResource($sourcePath, $sourceType);
        if (!$sourceImage) {
            throw new \Exception("Failed to create image resource");
        }
        
        // Calculate new dimensions
        $dimensions = $this->calculateDimensions($sourceWidth, $sourceHeight, $options['max_width'], $options['max_height']);
        
        // Create optimized image
        $optimizedImage = imagecreatetruecolor($dimensions['width'], $dimensions['height']);
        
        // Preserve transparency for PNG
        if ($sourceType === IMAGETYPE_PNG) {
            imagealphablending($optimizedImage, false);
            imagesavealpha($optimizedImage, true);
            $transparent = imagecolorallocatealpha($optimizedImage, 255, 255, 255, 127);
            imagefill($optimizedImage, 0, 0, $transparent);
        }
        
        // Resize image
        imagecopyresampled(
            $optimizedImage, $sourceImage,
            0, 0, 0, 0,
            $dimensions['width'], $dimensions['height'],
            $sourceWidth, $sourceHeight
        );
        
        // Generate output filename
        $pathInfo = pathinfo($sourcePath);
        $outputPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '_optimized.' . $options['format'];
        
        // Save optimized image
        $this->saveImage($optimizedImage, $outputPath, $options['format'], $options['quality']);
        
        // Create thumbnail if requested
        if ($options['create_thumbnail']) {
            $this->createThumbnail($optimizedImage, $sourcePath, $options['thumbnail_size'], $options['format']);
        }
        
        // Clean up memory
        imagedestroy($sourceImage);
        imagedestroy($optimizedImage);
        
        return $outputPath;
    }
    
    /**
     * Create thumbnail
     */
    public function createThumbnail($sourceImage, $originalPath, $size, $format = 'webp')
    {
        $sourceWidth = imagesx($sourceImage);
        $sourceHeight = imagesy($sourceImage);
        
        // Calculate thumbnail dimensions (square)
        $thumbSize = min($size, min($sourceWidth, $sourceHeight));
        $thumbX = ($sourceWidth - $thumbSize) / 2;
        $thumbY = ($sourceHeight - $thumbSize) / 2;
        
        // Create thumbnail
        $thumbnail = imagecreatetruecolor($thumbSize, $thumbSize);
        
        // Preserve transparency
        if ($format === 'png') {
            imagealphablending($thumbnail, false);
            imagesavealpha($thumbnail, true);
            $transparent = imagecolorallocatealpha($thumbnail, 255, 255, 255, 127);
            imagefill($thumbnail, 0, 0, $transparent);
        }
        
        // Crop to square
        imagecopyresampled(
            $thumbnail, $sourceImage,
            0, 0, $thumbX, $thumbY,
            $thumbSize, $thumbSize,
            $thumbSize, $thumbSize
        );
        
        // Save thumbnail
        $pathInfo = pathinfo($originalPath);
        $thumbnailPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '_thumb.' . $format;
        
        $this->saveImage($thumbnail, $thumbnailPath, $format, 90);
        
        imagedestroy($thumbnail);
        
        return $thumbnailPath;
    }
    
    /**
     * Lazy loading placeholder generator
     */
    public function createPlaceholder($width, $height, $color = '#f0f0f0')
    {
        $image = imagecreatetruecolor($width, $height);
        
        // Parse color
        $rgb = $this->hexToRgb($color);
        $bgColor = imagecolorallocate($image, $rgb['r'], $rgb['g'], $rgb['b']);
        imagefill($image, 0, 0, $bgColor);
        
        // Add "Loading..." text
        $textColor = imagecolorallocate($image, 128, 128, 128);
        $font = 3; // Built-in font
        $text = "Loading...";
        $textWidth = imagefontwidth($font) * strlen($text);
        $textHeight = imagefontheight($font);
        $x = ($width - $textWidth) / 2;
        $y = ($height - $textHeight) / 2;
        
        imagestring($image, $font, $x, $y, $text, $textColor);
        
        // Save placeholder
        $placeholderPath = $this->uploadPath . '/placeholders/' . $width . 'x' . $height . '.png';
        $placeholderDir = dirname($placeholderPath);
        
        if (!is_dir($placeholderDir)) {
            mkdir($placeholderDir, 0755, true);
        }
        
        imagepng($image, $placeholderPath);
        imagedestroy($image);
        
        return $placeholderPath;
    }
    
    /**
     * Generate responsive image sizes
     */
    public function generateResponsiveSizes($sourcePath, $sizes = [300, 600, 900, 1200])
    {
        if (!file_exists($sourcePath)) {
            throw new \Exception("Source image not found");
        }
        
        $imageInfo = getimagesize($sourcePath);
        $sourceType = $imageInfo[2];
        $sourceImage = $this->createImageResource($sourcePath, $sourceType);
        
        $pathInfo = pathinfo($sourcePath);
        $generatedSizes = [];
        
        foreach ($sizes as $size) {
            // Calculate dimensions maintaining aspect ratio
            $ratio = $imageInfo[0] / $imageInfo[1];
            $width = $size;
            $height = round($size / $ratio);
            
            // Create resized image
            $resizedImage = imagecreatetruecolor($width, $height);
            
            // Preserve transparency
            if ($sourceType === IMAGETYPE_PNG) {
                imagealphablending($resizedImage, false);
                imagesavealpha($resizedImage, true);
                $transparent = imagecolorallocatealpha($resizedImage, 255, 255, 255, 127);
                imagefill($resizedImage, 0, 0, $transparent);
            }
            
            // Resize
            imagecopyresampled(
                $resizedImage, $sourceImage,
                0, 0, 0, 0,
                $width, $height,
                $imageInfo[0], $imageInfo[1]
            );
            
            // Save
            $outputPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '_' . $size . 'w.webp';
            $this->saveImage($resizedImage, $outputPath, 'webp', 85);
            
            $generatedSizes[] = [
                'width' => $width,
                'height' => $height,
                'path' => $outputPath,
                'size' => $size
            ];
            
            imagedestroy($resizedImage);
        }
        
        imagedestroy($sourceImage);
        
        return $generatedSizes;
    }
    
    private function createImageResource($path, $type)
    {
        switch ($type) {
            case IMAGETYPE_JPEG:
                return imagecreatefromjpeg($path);
            case IMAGETYPE_PNG:
                return imagecreatefrompng($path);
            case IMAGETYPE_GIF:
                return imagecreatefromgif($path);
            case IMAGETYPE_WEBP:
                return imagecreatefromwebp($path);
            default:
                return false;
        }
    }
    
    private function saveImage($image, $path, $format, $quality)
    {
        switch ($format) {
            case 'webp':
                return imagewebp($image, $path, $quality);
            case 'jpg':
            case 'jpeg':
                return imagejpeg($image, $path, $quality);
            case 'png':
                return imagepng($image, $path, round((100 - $quality) / 10));
            case 'gif':
                return imagegif($image, $path);
            default:
                return false;
        }
    }
    
    private function calculateDimensions($sourceWidth, $sourceHeight, $maxWidth, $maxHeight)
    {
        $ratio = $sourceWidth / $sourceHeight;
        
        if ($sourceWidth <= $maxWidth && $sourceHeight <= $maxHeight) {
            return ['width' => $sourceWidth, 'height' => $sourceHeight];
        }
        
        if ($ratio > 1) {
            // Landscape
            $width = min($sourceWidth, $maxWidth);
            $height = round($width / $ratio);
        } else {
            // Portrait or square
            $height = min($sourceHeight, $maxHeight);
            $width = round($height * $ratio);
        }
        
        return ['width' => $width, 'height' => $height];
    }
    
    private function hexToRgb($hex)
    {
        $hex = ltrim($hex, '#');
        return [
            'r' => hexdec(substr($hex, 0, 2)),
            'g' => hexdec(substr($hex, 2, 2)),
            'b' => hexdec(substr($hex, 4, 2))
        ];
    }
    
    /**
     * Get file size in human readable format
     */
    public function getFileSize($path)
    {
        if (!file_exists($path)) {
            return '0 B';
        }
        
        $bytes = filesize($path);
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
    
    /**
     * Batch optimize directory
     */
    public function batchOptimize($directory, $options = [])
    {
        $files = glob($directory . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
        $results = [];
        
        foreach ($files as $file) {
            try {
                $optimizedPath = $this->optimize($file, $options);
                $originalSize = $this->getFileSize($file);
                $optimizedSize = $this->getFileSize($optimizedPath);
                
                $results[] = [
                    'original' => $file,
                    'optimized' => $optimizedPath,
                    'original_size' => $originalSize,
                    'optimized_size' => $optimizedSize,
                    'saved' => filesize($file) - filesize($optimizedPath)
                ];
            } catch (\Exception $e) {
                $results[] = [
                    'original' => $file,
                    'error' => $e->getMessage()
                ];
            }
        }
        
        return $results;
    }
}
