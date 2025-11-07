<?php

namespace Core;

use PDO;
use PDOException;

class Database
{
    private static $instance = null;
    private $connection;
    private $config;
    private $cache;

    private function __construct()
    {
        $this->config = require __DIR__ . '/../config/app.php';
        $this->cache = Cache::getInstance();
        $this->connect();
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function connect()
    {
        try {
            $config = $this->config['database'];
            $config['database'] = $this->prepareDatabaseFile($config['database']);
            
            $dsn = "sqlite:" . $config['database'];
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => false,
            ];

            $this->connection = new PDO($dsn, null, null, $options);
            
            // Enable foreign key constraints
            $this->connection->exec('PRAGMA foreign_keys = ON');
            
        } catch (PDOException $e) {
            throw new \Exception("Database connection failed: " . $e->getMessage());
        }
    }

    private function prepareDatabaseFile($path)
    {
        $dbDir = dirname($path);
        if (!is_dir($dbDir)) {
            mkdir($dbDir, 0755, true);
        }

        if (!file_exists($path) || filesize($path) === 0) {
            $source = $this->findExistingDatabase($path);
            if ($source) {
                copy($source, $path);
            } else {
                touch($path);
            }
        }

        return $path;
    }

    private function findExistingDatabase($preferredPath)
    {
        $candidates = [
            dirname(__DIR__) . '/database/database.db',
            dirname(__DIR__) . '/database/database.sqlite',
            dirname(__DIR__) . '/database/petshop.db',
            dirname(__DIR__) . '/database.sqlite',
            dirname(__DIR__) . '/database.db',
            dirname(__DIR__) . '/storage/petshop.db'
        ];

        $bestCandidate = null;
        $bestTime = 0;

        foreach ($candidates as $candidate) {
            if (!file_exists($candidate) || realpath($candidate) === realpath($preferredPath)) {
                continue;
            }

            $mtime = filemtime($candidate);
            if ($mtime > $bestTime) {
                $bestTime = $mtime;
                $bestCandidate = $candidate;
            }
        }

        return $bestCandidate;
    }

    public function getConnection()
    {
        return $this->connection;
    }

    public function query($sql, $params = [])
    {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            throw new \Exception("Query failed: " . $e->getMessage());
        }
    }

    public function fetch($sql, $params = [], $cacheKey = null, $cacheTtl = 300)
    {
        // Check cache first if enabled and cache key provided
        if ($this->config['performance']['enable_query_cache'] && $cacheKey) {
            $cached = $this->cache->get($cacheKey);
            if ($cached !== null) {
                return $cached;
            }
        }

        $stmt = $this->query($sql, $params);
        $result = $stmt->fetch();

        // Cache the result if enabled
        if ($this->config['performance']['enable_query_cache'] && $cacheKey) {
            $this->cache->set($cacheKey, $result, $cacheTtl);
        }

        return $result;
    }

    public function fetchAll($sql, $params = [], $cacheKey = null, $cacheTtl = 300)
    {
        // Check cache first if enabled and cache key provided
        if ($this->config['performance']['enable_query_cache'] && $cacheKey) {
            $cached = $this->cache->get($cacheKey);
            if ($cached !== null) {
                return $cached;
            }
        }

        $stmt = $this->query($sql, $params);
        $result = $stmt->fetchAll();

        // Cache the result if enabled
        if ($this->config['performance']['enable_query_cache'] && $cacheKey) {
            $this->cache->set($cacheKey, $result, $cacheTtl);
        }

        return $result;
    }

    public function insert($table, $data)
    {
        $columns = implode(',', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        
        $stmt = $this->query($sql, $data);
        return $this->connection->lastInsertId();
    }

    public function update($table, $data, $where, $whereParams = [])
    {
        $setParts = [];
        foreach (array_keys($data) as $key) {
            $setParts[] = "{$key} = :{$key}";
        }
        $setClause = implode(', ', $setParts);
        
        $sql = "UPDATE {$table} SET {$setClause} WHERE {$where}";
        
        $params = array_merge($data, $whereParams);
        return $this->query($sql, $params);
    }

    public function delete($table, $where, $params = [])
    {
        $sql = "DELETE FROM {$table} WHERE {$where}";
        return $this->query($sql, $params);
    }

    public function beginTransaction()
    {
        return $this->connection->beginTransaction();
    }

    public function commit()
    {
        return $this->connection->commit();
    }

    public function rollback()
    {
        return $this->connection->rollback();
    }

    public function lastInsertId()
    {
        return $this->connection->lastInsertId();
    }

    public function runMigrations()
    {
        $migrationFiles = glob(__DIR__ . '/../database/migrations/*.sql');
        sort($migrationFiles);

        foreach ($migrationFiles as $file) {
            $sql = file_get_contents($file);
            
            // Skip empty or commented migrations
            if (trim($sql) === '' || strpos(trim($sql), '--') === 0) {
                continue;
            }
            
            // Handle ALTER TABLE ADD COLUMN with safety check
            if (preg_match('/ALTER TABLE\s+(\w+)\s+ADD COLUMN\s+(\w+)/i', $sql, $matches)) {
                $tableName = $matches[1];
                $columnName = $matches[2];
                
                // Check if column already exists
                if ($this->columnExists($tableName, $columnName)) {
                    continue; // Skip this migration if column already exists
                }
            }
            
            try {
                $this->connection->exec($sql);
            } catch (PDOException $e) {
                // Ignore duplicate column errors
                if (strpos($e->getMessage(), 'duplicate column') !== false) {
                    continue;
                }
                // Re-throw other errors
                throw $e;
            }
        }
    }

    public function columnExists($tableName, $columnName)
    {
        $columns = $this->getTableInfo($tableName);
        foreach ($columns as $column) {
            if ($column['name'] === $columnName) {
                return true;
            }
        }
        return false;
    }

    public function tableExists($tableName)
    {
        $sql = "SELECT name FROM sqlite_master WHERE type='table' AND name=?";
        $result = $this->fetch($sql, [$tableName]);
        return $result !== false;
    }

    public function getTableInfo($tableName)
    {
        $sql = "PRAGMA table_info({$tableName})";
        return $this->fetchAll($sql);
    }

    /**
     * Clear cache for specific table or pattern
     */
    public function clearCache($pattern = null)
    {
        if ($pattern) {
            // Clear specific cache pattern (e.g., 'products:*')
            $this->cache->delete($pattern);
        } else {
            // Clear all query cache
            $this->cache->flush();
        }
    }

    /**
     * Invalidate cache for a table
     */
    public function invalidateTableCache($table)
    {
        $patterns = [
            "query_{$table}_*",
            "products_*",
            "categories_*",
            "users_*",
            "vendors_*"
        ];

        foreach ($patterns as $pattern) {
            $this->clearCache($pattern);
        }
    }

    // Prevent cloning
    private function __clone() {}

    // Prevent unserialization
    public function __wakeup()
    {
        throw new \Exception("Cannot unserialize singleton");
    }
}
