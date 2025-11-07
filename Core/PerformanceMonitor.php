<?php

namespace Core;

/**
 * Performance Monitor for V3 Performance Features
 * Tracks and analyzes application performance metrics
 */
class PerformanceMonitor
{
    private static $instance = null;
    private $startTime;
    private $memoryStart;
    private $queries = [];
    private $cacheHits = 0;
    private $cacheMisses = 0;
    private $enabled = true;
    
    private function __construct()
    {
        $this->startTime = microtime(true);
        $this->memoryStart = memory_get_usage();
        $this->enabled = $this->isEnabled();
    }
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function isEnabled()
    {
        $config = require __DIR__ . '/../config/app.php';
        return $config['debug'] ?? false;
    }
    
    /**
     * Start monitoring a database query
     */
    public function startQuery($sql, $params = [])
    {
        if (!$this->enabled) return;
        
        $this->queries[] = [
            'sql' => $sql,
            'params' => $params,
            'start_time' => microtime(true),
            'start_memory' => memory_get_usage()
        ];
    }
    
    /**
     * End monitoring a database query
     */
    public function endQuery($index = null)
    {
        if (!$this->enabled) return;
        
        if ($index === null) {
            $index = count($this->queries) - 1;
        }
        
        if (isset($this->queries[$index])) {
            $this->queries[$index]['end_time'] = microtime(true);
            $this->queries[$index]['end_memory'] = memory_get_usage();
            $this->queries[$index]['execution_time'] = 
                $this->queries[$index]['end_time'] - $this->queries[$index]['start_time'];
            $this->queries[$index]['memory_used'] = 
                $this->queries[$index]['end_memory'] - $this->queries[$index]['start_memory'];
        }
    }
    
    /**
     * Record cache hit
     */
    public function recordCacheHit()
    {
        if (!$this->enabled) return;
        $this->cacheHits++;
    }
    
    /**
     * Record cache miss
     */
    public function recordCacheMiss()
    {
        if (!$this->enabled) return;
        $this->cacheMisses++;
    }
    
    /**
     * Get performance summary
     */
    public function getSummary()
    {
        if (!$this->enabled) {
            return ['enabled' => false];
        }
        
        $endTime = microtime(true);
        $endMemory = memory_get_usage();
        $peakMemory = memory_get_peak_usage();
        
        $totalTime = $endTime - $this->startTime;
        $totalMemory = $endMemory - $this->memoryStart;
        
        $queryStats = $this->getQueryStats();
        $cacheStats = $this->getCacheStats();
        
        return [
            'enabled' => true,
            'execution_time' => [
                'total' => round($totalTime * 1000, 2), // ms
                'queries' => $queryStats['total_time'],
                'queries_count' => $queryStats['count'],
                'slowest_query' => $queryStats['slowest']
            ],
            'memory' => [
                'start' => $this->formatBytes($this->memoryStart),
                'end' => $this->formatBytes($endMemory),
                'peak' => $this->formatBytes($peakMemory),
                'used' => $this->formatBytes($totalMemory)
            ],
            'cache' => $cacheStats,
            'queries' => $this->queries
        ];
    }
    
    /**
     * Get query statistics
     */
    private function getQueryStats()
    {
        $totalTime = 0;
        $slowest = null;
        $slowestTime = 0;
        
        foreach ($this->queries as $query) {
            $time = $query['execution_time'] ?? 0;
            $totalTime += $time;
            
            if ($time > $slowestTime) {
                $slowestTime = $time;
                $slowest = $query;
            }
        }
        
        return [
            'count' => count($this->queries),
            'total_time' => round($totalTime * 1000, 2), // ms
            'slowest' => $slowest
        ];
    }
    
    /**
     * Get cache statistics
     */
    private function getCacheStats()
    {
        $total = $this->cacheHits + $this->cacheMisses;
        $hitRate = $total > 0 ? round(($this->cacheHits / $total) * 100, 2) : 0;
        
        return [
            'hits' => $this->cacheHits,
            'misses' => $this->cacheMisses,
            'total' => $total,
            'hit_rate' => $hitRate . '%'
        ];
    }
    
    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
    
    /**
     * Log performance data
     */
    public function logPerformance()
    {
        if (!$this->enabled) return;
        
        $summary = $this->getSummary();
        $logFile = __DIR__ . '/../storage/logs/performance.log';
        $logDir = dirname($logFile);
        
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $logData = [
            'timestamp' => date('Y-m-d H:i:s'),
            'url' => $_SERVER['REQUEST_URI'] ?? '',
            'method' => $_SERVER['REQUEST_METHOD'] ?? '',
            'summary' => $summary
        ];
        
        file_put_contents($logFile, json_encode($logData) . "\n", FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Get slow queries (execution time > threshold)
     */
    public function getSlowQueries($threshold = 0.1) // 100ms
    {
        $slowQueries = [];
        
        foreach ($this->queries as $query) {
            if (isset($query['execution_time']) && $query['execution_time'] > $threshold) {
                $slowQueries[] = $query;
            }
        }
        
        return $slowQueries;
    }
    
    /**
     * Generate performance report
     */
    public function generateReport()
    {
        if (!$this->enabled) {
            return ['error' => 'Performance monitoring is disabled'];
        }
        
        $summary = $this->getSummary();
        $slowQueries = $this->getSlowQueries();
        
        $report = [
            'summary' => $summary,
            'recommendations' => $this->getRecommendations($summary, $slowQueries),
            'slow_queries' => $slowQueries,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        return $report;
    }
    
    /**
     * Get performance recommendations
     */
    private function getRecommendations($summary, $slowQueries)
    {
        $recommendations = [];
        
        // Check execution time
        if ($summary['execution_time']['total'] > 1000) { // 1 second
            $recommendations[] = [
                'type' => 'performance',
                'message' => 'Page load time is slow. Consider optimizing queries and enabling caching.',
                'severity' => 'high'
            ];
        }
        
        // Check memory usage
        $memoryUsed = $summary['memory']['used'];
        if (strpos($memoryUsed, 'MB') !== false && (float)$memoryUsed > 50) {
            $recommendations[] = [
                'type' => 'memory',
                'message' => 'High memory usage detected. Consider optimizing data loading.',
                'severity' => 'medium'
            ];
        }
        
        // Check cache hit rate
        if ($summary['cache']['hit_rate'] < '50%') {
            $recommendations[] = [
                'type' => 'cache',
                'message' => 'Low cache hit rate. Consider implementing more caching.',
                'severity' => 'medium'
            ];
        }
        
        // Check slow queries
        if (count($slowQueries) > 0) {
            $recommendations[] = [
                'type' => 'database',
                'message' => count($slowQueries) . ' slow queries detected. Consider adding database indexes.',
                'severity' => 'high'
            ];
        }
        
        return $recommendations;
    }
    
    /**
     * Reset monitoring data
     */
    public function reset()
    {
        $this->startTime = microtime(true);
        $this->memoryStart = memory_get_usage();
        $this->queries = [];
        $this->cacheHits = 0;
        $this->cacheMisses = 0;
    }
    
    /**
     * Enable/disable monitoring
     */
    public function setEnabled($enabled)
    {
        $this->enabled = $enabled;
    }
    
    /**
     * Get monitoring status
     */
    public function isEnabled()
    {
        return $this->enabled;
    }
}
