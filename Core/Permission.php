<?php

namespace Core;

class Permission
{
    private static $cache = [];
    private static $cacheExpiry = 300; // 5 minutes
    
    /**
     * Check if user has specific permission
     */
    public static function has($userId, $permission)
    {
        $cacheKey = "permission_{$userId}_{$permission}";
        
        // Check cache first
        if (isset(self::$cache[$cacheKey])) {
            return self::$cache[$cacheKey];
        }
        
        $db = Database::getInstance();
        
        // Get user's roles and their permissions
        $result = $db->fetchAll("
            SELECT DISTINCT p.name 
            FROM permissions p
            INNER JOIN role_permissions rp ON p.id = rp.permission_id
            INNER JOIN user_roles ur ON rp.role_id = ur.role_id
            WHERE ur.user_id = ? AND p.name = ?
        ", [$userId, $permission]);
        
        $hasPermission = !empty($result);
        
        // Cache the result
        self::$cache[$cacheKey] = $hasPermission;
        
        return $hasPermission;
    }
    
    /**
     * Check if user has any of the given permissions
     */
    public static function hasAny($userId, $permissions)
    {
        foreach ($permissions as $permission) {
            if (self::has($userId, $permission)) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Check if user has all of the given permissions
     */
    public static function hasAll($userId, $permissions)
    {
        foreach ($permissions as $permission) {
            if (!self::has($userId, $permission)) {
                return false;
            }
        }
        return true;
    }
    
    /**
     * Get all permissions for a user
     */
    public static function getUserPermissions($userId)
    {
        $cacheKey = "user_permissions_{$userId}";
        
        if (isset(self::$cache[$cacheKey])) {
            return self::$cache[$cacheKey];
        }
        
        $db = Database::getInstance();
        
        $permissions = $db->fetchAll("
            SELECT DISTINCT p.name, p.display_name, p.module
            FROM permissions p
            INNER JOIN role_permissions rp ON p.id = rp.permission_id
            INNER JOIN user_roles ur ON rp.role_id = ur.role_id
            WHERE ur.user_id = ?
            ORDER BY p.module, p.name
        ", [$userId]);
        
        self::$cache[$cacheKey] = $permissions;
        
        return $permissions;
    }
    
    /**
     * Get all roles for a user
     */
    public static function getUserRoles($userId)
    {
        $cacheKey = "user_roles_{$userId}";
        
        if (isset(self::$cache[$cacheKey])) {
            return self::$cache[$cacheKey];
        }
        
        $db = Database::getInstance();
        
        $roles = $db->fetchAll("
            SELECT r.id, r.name, r.display_name, r.description
            FROM roles r
            INNER JOIN user_roles ur ON r.id = ur.role_id
            WHERE ur.user_id = ?
            ORDER BY r.name
        ", [$userId]);
        
        self::$cache[$cacheKey] = $roles;
        
        return $roles;
    }
    
    /**
     * Assign role to user
     */
    public static function assignRole($userId, $roleId)
    {
        $db = Database::getInstance();
        
        try {
            $db->query("
                INSERT OR IGNORE INTO user_roles (user_id, role_id) 
                VALUES (?, ?)
            ", [$userId, $roleId]);
            
            // Clear user cache
            self::clearUserCache($userId);
            
            return true;
        } catch (Exception $e) {
            error_log("Permission::assignRole error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Remove role from user
     */
    public static function removeRole($userId, $roleId)
    {
        $db = Database::getInstance();
        
        try {
            $db->query("
                DELETE FROM user_roles 
                WHERE user_id = ? AND role_id = ?
            ", [$userId, $roleId]);
            
            // Clear user cache
            self::clearUserCache($userId);
            
            return true;
        } catch (Exception $e) {
            error_log("Permission::removeRole error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all roles
     */
    public static function getAllRoles()
    {
        $db = Database::getInstance();
        
        return $db->fetchAll("
            SELECT r.*, 
                   COUNT(ur.user_id) as user_count
            FROM roles r
            LEFT JOIN user_roles ur ON r.id = ur.role_id
            GROUP BY r.id
            ORDER BY r.name
        ");
    }
    
    /**
     * Get all permissions
     */
    public static function getAllPermissions()
    {
        $db = Database::getInstance();
        
        return $db->fetchAll("
            SELECT * FROM permissions 
            ORDER BY module, name
        ");
    }
    
    /**
     * Get permissions by module
     */
    public static function getPermissionsByModule()
    {
        $permissions = self::getAllPermissions();
        $grouped = [];
        
        foreach ($permissions as $permission) {
            $module = $permission['module'];
            if (!isset($grouped[$module])) {
                $grouped[$module] = [];
            }
            $grouped[$module][] = $permission;
        }
        
        return $grouped;
    }
    
    /**
     * Get role permissions
     */
    public static function getRolePermissions($roleId)
    {
        $db = Database::getInstance();
        
        return $db->fetchAll("
            SELECT p.* FROM permissions p
            INNER JOIN role_permissions rp ON p.id = rp.permission_id
            WHERE rp.role_id = ?
            ORDER BY p.module, p.name
        ", [$roleId]);
    }
    
    /**
     * Update role permissions
     */
    public static function updateRolePermissions($roleId, $permissionIds)
    {
        $db = Database::getInstance();
        
        try {
            $db->beginTransaction();
            
            // Remove existing permissions
            $db->query("DELETE FROM role_permissions WHERE role_id = ?", [$roleId]);
            
            // Add new permissions
            foreach ($permissionIds as $permissionId) {
                $db->query("
                    INSERT INTO role_permissions (role_id, permission_id) 
                    VALUES (?, ?)
                ", [$roleId, $permissionId]);
            }
            
            $db->commit();
            
            // Clear all cache
            self::clearAllCache();
            
            return true;
        } catch (Exception $e) {
            $db->rollback();
            error_log("Permission::updateRolePermissions error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create new role
     */
    public static function createRole($name, $displayName, $description = null)
    {
        $db = Database::getInstance();
        
        try {
            $db->query("
                INSERT INTO roles (name, display_name, description) 
                VALUES (?, ?, ?)
            ", [$name, $displayName, $description]);
            
            self::clearAllCache();
            
            return $db->lastInsertId();
        } catch (Exception $e) {
            error_log("Permission::createRole error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update role
     */
    public static function updateRole($roleId, $name, $displayName, $description = null)
    {
        $db = Database::getInstance();
        
        try {
            $db->query("
                UPDATE roles 
                SET name = ?, display_name = ?, description = ?, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ", [$name, $displayName, $description, $roleId]);
            
            self::clearAllCache();
            
            return true;
        } catch (Exception $e) {
            error_log("Permission::updateRole error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete role
     */
    public static function deleteRole($roleId)
    {
        $db = Database::getInstance();
        
        try {
            $db->query("DELETE FROM roles WHERE id = ?", [$roleId]);
            
            self::clearAllCache();
            
            return true;
        } catch (Exception $e) {
            error_log("Permission::deleteRole error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Clear user-specific cache
     */
    private static function clearUserCache($userId)
    {
        $keys = array_keys(self::$cache);
        foreach ($keys as $key) {
            if (strpos($key, "user_permissions_{$userId}") === 0 || 
                strpos($key, "user_roles_{$userId}") === 0 ||
                strpos($key, "permission_{$userId}_") === 0) {
                unset(self::$cache[$key]);
            }
        }
    }
    
    /**
     * Clear all cache
     */
    private static function clearAllCache()
    {
        self::$cache = [];
    }
    
    /**
     * Check if user is super admin
     */
    public static function isSuperAdmin($userId)
    {
        $roles = self::getUserRoles($userId);
        foreach ($roles as $role) {
            if ($role['name'] === 'super_admin') {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Check if user is admin (super_admin or admin)
     */
    public static function isAdmin($userId)
    {
        $roles = self::getUserRoles($userId);
        foreach ($roles as $role) {
            if (in_array($role['name'], ['super_admin', 'admin'])) {
                return true;
            }
        }
        return false;
    }
}
