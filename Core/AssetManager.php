<?php

namespace Core;

/**
 * Asset Manager for V3 Performance Features
 * Handles CSS/JS minification, combination, and caching
 */
class AssetManager
{
    private $config;
    private $cache;
    private $publicPath;
    private $assetPath;
    
    public function __construct()
    {
        $this->config = require __DIR__ . '/../config/app.php';
        $this->cache = Cache::getInstance();
        $this->publicPath = __DIR__ . '/../public';
        $this->assetPath = $this->publicPath . '/assets';
        
        if (!is_dir($this->assetPath)) {
            mkdir($this->assetPath, 0755, true);
        }
    }
    
    /**
     * Combine and minify CSS files
     */
    public function combineCss($files, $outputFile = null, $minify = true)
    {
        if (!$outputFile) {
            $hash = md5(implode('', $files));
            $outputFile = "combined_{$hash}.css";
        }
        
        $outputPath = $this->assetPath . '/' . $outputFile;
        
        // Check if already exists and not expired
        if (file_exists($outputPath) && $this->isCacheValid($outputPath, $files)) {
            return $this->getAssetUrl($outputFile);
        }
        
        $combined = '';
        
        foreach ($files as $file) {
            $filePath = $this->resolveAssetPath($file);
            if (file_exists($filePath)) {
                $content = file_get_contents($filePath);
                
                // Remove comments and whitespace if minifying
                if ($minify) {
                    $content = $this->minifyCss($content);
                }
                
                $combined .= $content . "\n";
            }
        }
        
        // Write combined file
        file_put_contents($outputPath, $combined);
        
        return $this->getAssetUrl($outputFile);
    }
    
    /**
     * Combine and minify JavaScript files
     */
    public function combineJs($files, $outputFile = null, $minify = true)
    {
        if (!$outputFile) {
            $hash = md5(implode('', $files));
            $outputFile = "combined_{$hash}.js";
        }
        
        $outputPath = $this->assetPath . '/' . $outputFile;
        
        // Check if already exists and not expired
        if (file_exists($outputPath) && $this->isCacheValid($outputPath, $files)) {
            return $this->getAssetUrl($outputFile);
        }
        
        $combined = '';
        
        foreach ($files as $file) {
            $filePath = $this->resolveAssetPath($file);
            if (file_exists($filePath)) {
                $content = file_get_contents($filePath);
                
                // Remove comments and whitespace if minifying
                if ($minify) {
                    $content = $this->minifyJs($content);
                }
                
                $combined .= $content . ";\n";
            }
        }
        
        // Write combined file
        file_put_contents($outputPath, $combined);
        
        return $this->getAssetUrl($outputFile);
    }
    
    /**
     * Generate CSS with variables
     */
    public function generateCss($variables = [], $outputFile = 'variables.css')
    {
        $css = '';
        
        foreach ($variables as $name => $value) {
            $css .= ":root { --{$name}: {$value}; }\n";
        }
        
        $outputPath = $this->assetPath . '/' . $outputFile;
        file_put_contents($outputPath, $css);
        
        return $this->getAssetUrl($outputFile);
    }
    
    /**
     * Minify CSS
     */
    private function minifyCss($css)
    {
        // Remove comments
        $css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);
        
        // Remove unnecessary whitespace
        $css = preg_replace('/\s+/', ' ', $css);
        $css = preg_replace('/;\s*}/', '}', $css);
        $css = preg_replace('/\s*{\s*/', '{', $css);
        $css = preg_replace('/;\s*/', ';', $css);
        $css = preg_replace('/:\s*/', ':', $css);
        $css = preg_replace('/,\s*/', ',', $css);
        
        // Remove leading and trailing whitespace
        $css = trim($css);
        
        return $css;
    }
    
    /**
     * Minify JavaScript
     */
    private function minifyJs($js)
    {
        // Remove single-line comments
        $js = preg_replace('~//.*~', '', $js);
        
        // Remove multi-line comments
        $js = preg_replace('~/\*.*?\*/~s', '', $js);
        
        // Remove unnecessary whitespace
        $js = preg_replace('/\s+/', ' ', $js);
        $js = preg_replace('/;\s*/', ';', $js);
        $js = preg_replace('/,\s*/', ',', $js);
        $js = preg_replace('/{\s*/', '{', $js);
        $js = preg_replace('/}\s*/', '}', $js);
        
        // Remove leading and trailing whitespace
        $js = trim($js);
        
        return $js;
    }
    
    /**
     * Resolve asset path
     */
    private function resolveAssetPath($file)
    {
        // If absolute path, use as is
        if (strpos($file, '/') === 0) {
            return $file;
        }
        
        // Check in assets directory first
        $assetFile = $this->assetPath . '/' . $file;
        if (file_exists($assetFile)) {
            return $assetFile;
        }
        
        // Check in public directory
        $publicFile = $this->publicPath . '/' . $file;
        if (file_exists($publicFile)) {
            return $publicFile;
        }
        
        // Check in vendor directories (for external libraries)
        $vendorPaths = [
            $this->publicPath . '/vendor/' . $file,
            $this->publicPath . '/node_modules/' . $file
        ];
        
        foreach ($vendorPaths as $vendorPath) {
            if (file_exists($vendorPath)) {
                return $vendorPath;
            }
        }
        
        throw new \Exception("Asset file not found: {$file}");
    }
    
    /**
     * Get asset URL
     */
    public function getAssetUrl($file)
    {
        return $this->config['asset_url'] . '/assets/' . $file;
    }
    
    /**
     * Check if cache is valid
     */
    private function isCacheValid($outputPath, $sourceFiles)
    {
        if (!file_exists($outputPath)) {
            return false;
        }
        
        $outputTime = filemtime($outputPath);
        
        foreach ($sourceFiles as $file) {
            $filePath = $this->resolveAssetPath($file);
            if (file_exists($filePath) && filemtime($filePath) > $outputTime) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Clear asset cache
     */
    public function clearCache()
    {
        $files = glob($this->assetPath . '/combined_*.{css,js}', GLOB_BRACE);
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        
        return true;
    }
    
    /**
     * Get asset statistics
     */
    public function getStats()
    {
        $files = glob($this->assetPath . '/*');
        $totalSize = 0;
        $fileCount = 0;
        
        foreach ($files as $file) {
            if (is_file($file)) {
                $totalSize += filesize($file);
                $fileCount++;
            }
        }
        
        return [
            'file_count' => $fileCount,
            'total_size' => $totalSize,
            'total_size_human' => $this->formatBytes($totalSize),
            'asset_path' => $this->assetPath
        ];
    }
    
    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
    
    /**
     * Generate critical CSS for above-the-fold content
     */
    public function generateCriticalCss($css, $selectors = [])
    {
        $defaultSelectors = [
            'body', 'html', '.container', '.header', '.nav', '.main',
            '.btn', '.btn-primary', '.btn-secondary', '.form-control',
            '.alert', '.card', '.card-header', '.card-body'
        ];
        
        $selectors = array_merge($defaultSelectors, $selectors);
        $criticalCss = '';
        
        // Extract CSS rules for critical selectors
        foreach ($selectors as $selector) {
            $pattern = "/([^{}]*{$selector}[^{}]*)\s*\{[^}]*\}/i";
            if (preg_match($pattern, $css, $matches)) {
                $criticalCss .= $matches[0] . "\n";
            }
        }
        
        return $this->minifyCss($criticalCss);
    }
    
    /**
     * Inline critical CSS
     */
    public function inlineCriticalCss($html, $criticalCss)
    {
        $styleTag = "<style>{$criticalCss}</style>";
        
        // Insert before </head>
        $html = preg_replace('/(<\/head>)/i', $styleTag . '$1', $html);
        
        return $html;
    }
    
    /**
     * Preload critical assets
     */
    public function preloadAssets($assets, $html)
    {
        $preloadTags = '';
        
        foreach ($assets as $asset) {
            $type = pathinfo($asset, PATHINFO_EXTENSION) === 'css' ? 'style' : 'script';
            $preloadTags .= "<link rel=\"preload\" href=\"{$asset}\" as=\"{$type}\">\n";
        }
        
        // Insert before </head>
        $html = preg_replace('/(<\/head>)/i', $preloadTags . '$1', $html);
        
        return $html;
    }
}
