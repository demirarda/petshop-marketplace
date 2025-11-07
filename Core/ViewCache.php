<?php

namespace Core;

/**
 * View Cache System for V3 Performance Features
 * Caches rendered views to improve performance
 */
class ViewCache
{
    private $cache;
    private $config;
    private $cachePath;
    
    public function __construct()
    {
        $this->cache = Cache::getInstance();
        $this->config = require __DIR__ . '/../config/app.php';
        $this->cachePath = __DIR__ . '/../storage/cache/views';
        
        if (!is_dir($this->cachePath)) {
            mkdir($this->cachePath, 0755, true);
        }
    }
    
    /**
     * Check if view is cached
     */
    public function has($view, $data = [])
    {
        if (!$this->config['performance']['enable_view_cache']) {
            return false;
        }
        
        $key = $this->generateKey($view, $data);
        return $this->cache->has($key);
    }
    
    /**
     * Get cached view
     */
    public function get($view, $data = [])
    {
        if (!$this->config['performance']['enable_view_cache']) {
            return null;
        }
        
        $key = $this->generateKey($view, $data);
        return $this->cache->get($key);
    }
    
    /**
     * Cache view content
     */
    public function put($view, $data, $content, $ttl = 3600)
    {
        if (!$this->config['performance']['enable_view_cache']) {
            return false;
        }
        
        $key = $this->generateKey($view, $data);
        return $this->cache->set($key, $content, $ttl);
    }
    
    /**
     * Remember view - get from cache or render and cache
     */
    public function remember($view, $data, $callback, $ttl = 3600)
    {
        if ($this->has($view, $data)) {
            return $this->get($view, $data);
        }
        
        $content = $callback();
        $this->put($view, $data, $content, $ttl);
        return $content;
    }
    
    /**
     * Clear view cache
     */
    public function clear($pattern = null)
    {
        if ($pattern) {
            return $this->cache->delete($pattern);
        }
        
        // Clear all view cache
        $files = glob($this->cachePath . '/*');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        
        return true;
    }
    
    /**
     * Clear cache for specific view
     */
    public function clearView($view)
    {
        $pattern = "view_{$view}_*";
        return $this->cache->delete($pattern);
    }
    
    /**
     * Clear cache for specific data pattern
     */
    public function clearDataPattern($pattern)
    {
        $pattern = "view_*_{$pattern}";
        return $this->cache->delete($pattern);
    }
    
    /**
     * Generate cache key for view and data
     */
    private function generateKey($view, $data)
    {
        $dataHash = md5(serialize($data));
        return "view_{$view}_{$dataHash}";
    }
    
    /**
     * Get cache statistics
     */
    public function getStats()
    {
        $files = glob($this->cachePath . '/*');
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
            'cache_path' => $this->cachePath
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
     * Warm up cache for frequently accessed views
     */
    public function warmUp($views = [])
    {
        $defaultViews = [
            'layouts.app' => [],
            'home.index' => [],
            'products.index' => ['category' => 'all'],
            'categories.index' => []
        ];
        
        $views = array_merge($defaultViews, $views);
        
        foreach ($views as $view => $data) {
            try {
                // This would need to be implemented with actual view rendering
                // For now, just ensure cache directory exists
                $this->has($view, $data);
            } catch (\Exception $e) {
                // Log error but continue
                error_log("View cache warm-up failed for {$view}: " . $e->getMessage());
            }
        }
    }
    
    /**
     * Get cache hit rate (if tracking is enabled)
     */
    public function getHitRate()
    {
        // This would require implementing hit/miss tracking
        // For now, return placeholder data
        return [
            'hits' => 0,
            'misses' => 0,
            'hit_rate' => 0
        ];
    }
}
