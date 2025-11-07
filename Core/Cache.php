<?php

namespace Core;

/**
 * Cache Manager for performance optimization
 * Supports multiple cache drivers: file, redis, memory
 */
class Cache
{
    private static $instance = null;
    private $driver;
    private $config;
    
    // Cache drivers
    const DRIVER_FILE = 'file';
    const DRIVER_REDIS = 'redis';
    const DRIVER_MEMORY = 'memory';
    
    private function __construct()
    {
        $this->config = require __DIR__ . '/../config/app.php';
        $this->driver = $this->config['cache']['driver'] ?? self::DRIVER_FILE;
        $this->initDriver();
    }
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function initDriver()
    {
        switch ($this->driver) {
            case self::DRIVER_REDIS:
                $this->initRedis();
                break;
            case self::DRIVER_MEMORY:
                $this->initMemory();
                break;
            default:
                $this->initFile();
                break;
        }
    }
    
    private function initFile()
    {
        $cacheDir = __DIR__ . '/../storage/cache';
        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0755, true);
        }
    }
    
    private function initRedis()
    {
        if (!extension_loaded('redis')) {
            throw new \Exception('Redis extension not loaded');
        }
        
        $this->redis = new \Redis();
        $host = $this->config['cache']['redis']['host'] ?? '127.0.0.1';
        $port = $this->config['cache']['redis']['port'] ?? 6379;
        $password = $this->config['cache']['redis']['password'] ?? null;
        
        if (!$this->redis->connect($host, $port)) {
            throw new \Exception('Failed to connect to Redis');
        }
        
        if ($password) {
            $this->redis->auth($password);
        }
    }
    
    private function initMemory()
    {
        $this->memory = [];
    }
    
    /**
     * Get cached value
     */
    public function get($key, $default = null)
    {
        switch ($this->driver) {
            case self::DRIVER_REDIS:
                return $this->getRedis($key, $default);
            case self::DRIVER_MEMORY:
                return $this->getMemory($key, $default);
            default:
                return $this->getFile($key, $default);
        }
    }
    
    /**
     * Set cached value
     */
    public function set($key, $value, $ttl = null)
    {
        $ttl = $ttl ?? $this->config['cache']['ttl'] ?? 3600;
        
        switch ($this->driver) {
            case self::DRIVER_REDIS:
                return $this->setRedis($key, $value, $ttl);
            case self::DRIVER_MEMORY:
                return $this->setMemory($key, $value, $ttl);
            default:
                return $this->setFile($key, $value, $ttl);
        }
    }
    
    /**
     * Check if key exists in cache
     */
    public function has($key)
    {
        switch ($this->driver) {
            case self::DRIVER_REDIS:
                return $this->redis->exists($key);
            case self::DRIVER_MEMORY:
                return isset($this->memory[$key]) && $this->memory[$key]['expires'] > time();
            default:
                $file = $this->getCacheFile($key);
                return file_exists($file) && filemtime($file) > time();
        }
    }
    
    /**
     * Delete cached value
     */
    public function delete($key)
    {
        switch ($this->driver) {
            case self::DRIVER_REDIS:
                return $this->redis->del($key);
            case self::DRIVER_MEMORY:
                unset($this->memory[$key]);
                return true;
            default:
                $file = $this->getCacheFile($key);
                return file_exists($file) ? unlink($file) : true;
        }
    }
    
    /**
     * Clear all cache
     */
    public function flush()
    {
        switch ($this->driver) {
            case self::DRIVER_REDIS:
                return $this->redis->flushAll();
            case self::DRIVER_MEMORY:
                $this->memory = [];
                return true;
            default:
                $cacheDir = __DIR__ . '/../storage/cache';
                $files = glob($cacheDir . '/*');
                foreach ($files as $file) {
                    if (is_file($file)) {
                        unlink($file);
                    }
                }
                return true;
        }
    }
    
    /**
     * Get multiple values
     */
    public function getMultiple($keys, $default = null)
    {
        $result = [];
        foreach ($keys as $key) {
            $result[$key] = $this->get($key, $default);
        }
        return $result;
    }
    
    /**
     * Set multiple values
     */
    public function setMultiple($values, $ttl = null)
    {
        foreach ($values as $key => $value) {
            $this->set($key, $value, $ttl);
        }
        return true;
    }
    
    /**
     * Remember pattern - get from cache or execute callback
     */
    public function remember($key, $callback, $ttl = null)
    {
        if ($this->has($key)) {
            return $this->get($key);
        }
        
        $value = $callback();
        $this->set($key, $value, $ttl);
        return $value;
    }
    
    /**
     * Remember forever pattern
     */
    public function rememberForever($key, $callback)
    {
        return $this->remember($key, $callback, 86400 * 365); // 1 year
    }
    
    // File cache methods
    private function getFile($key, $default = null)
    {
        $file = $this->getCacheFile($key);
        if (!file_exists($file)) {
            return $default;
        }
        
        $content = file_get_contents($file);
        $data = unserialize($content);
        
        if ($data['expires'] < time()) {
            unlink($file);
            return $default;
        }
        
        return $data['value'];
    }
    
    private function setFile($key, $value, $ttl)
    {
        $file = $this->getCacheFile($key);
        $data = [
            'value' => $value,
            'expires' => time() + $ttl
        ];
        
        return file_put_contents($file, serialize($data)) !== false;
    }
    
    private function getCacheFile($key)
    {
        $hash = md5($key);
        return __DIR__ . '/../storage/cache/' . $hash . '.cache';
    }
    
    // Redis cache methods
    private function getRedis($key, $default = null)
    {
        $value = $this->redis->get($key);
        return $value === false ? $default : unserialize($value);
    }
    
    private function setRedis($key, $value, $ttl)
    {
        return $this->redis->setex($key, $ttl, serialize($value));
    }
    
    // Memory cache methods
    private function getMemory($key, $default = null)
    {
        if (!isset($this->memory[$key])) {
            return $default;
        }
        
        if ($this->memory[$key]['expires'] < time()) {
            unset($this->memory[$key]);
            return $default;
        }
        
        return $this->memory[$key]['value'];
    }
    
    private function setMemory($key, $value, $ttl)
    {
        $this->memory[$key] = [
            'value' => $value,
            'expires' => time() + $ttl
        ];
        return true;
    }
    
    /**
     * Cache tags for grouped invalidation
     */
    public function tag($tag)
    {
        return new CacheTag($this, $tag);
    }
}

/**
 * Cache Tag for grouped cache operations
 */
class CacheTag
{
    private $cache;
    private $tag;
    
    public function __construct($cache, $tag)
    {
        $this->cache = $cache;
        $this->tag = $tag;
    }
    
    public function get($key, $default = null)
    {
        return $this->cache->get($this->getTaggedKey($key), $default);
    }
    
    public function set($key, $value, $ttl = null)
    {
        $this->cache->set($this->getTaggedKey($key), $value, $ttl);
        $this->addToTag($key);
        return true;
    }
    
    public function has($key)
    {
        return $this->cache->has($this->getTaggedKey($key));
    }
    
    public function delete($key)
    {
        $this->cache->delete($this->getTaggedKey($key));
        $this->removeFromTag($key);
        return true;
    }
    
    public function flush()
    {
        $keys = $this->getTagKeys();
        foreach ($keys as $key) {
            $this->cache->delete($this->getTaggedKey($key));
        }
        $this->cache->delete($this->getTagMetaKey());
        return true;
    }
    
    private function getTaggedKey($key)
    {
        return $this->tag . ':' . $key;
    }
    
    private function getTagMetaKey()
    {
        return 'tag:' . $this->tag;
    }
    
    private function addToTag($key)
    {
        $keys = $this->getTagKeys();
        if (!in_array($key, $keys)) {
            $keys[] = $key;
            $this->cache->set($this->getTagMetaKey(), $keys, 86400 * 365);
        }
    }
    
    private function removeFromTag($key)
    {
        $keys = $this->getTagKeys();
        $keys = array_diff($keys, [$key]);
        $this->cache->set($this->getTagMetaKey(), $keys, 86400 * 365);
    }
    
    private function getTagKeys()
    {
        return $this->cache->get($this->getTagMetaKey(), []);
    }
}
