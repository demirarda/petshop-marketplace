<?php

namespace Core;

/**
 * Push Notification Manager for V3 Features
 * Handles real-time notifications, email notifications, and SMS notifications
 */
class NotificationManager
{
    private static $instance = null;
    private $db;
    private $cache;
    private $config;
    
    private function __construct()
    {
        $this->db = Database::getInstance();
        $this->cache = Cache::getInstance();
        $this->config = require __DIR__ . '/../config/app.php';
    }
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Send push notification
     */
    public function sendPushNotification($userId, $title, $body, $data = [])
    {
        // Get user's device tokens
        $deviceTokens = $this->getUserDeviceTokens($userId);
        
        if (empty($deviceTokens)) {
            return false;
        }
        
        $notification = [
            'title' => $title,
            'body' => $body,
            'data' => $data,
            'timestamp' => time()
        ];
        
        // Send to Firebase Cloud Messaging (FCM)
        $results = $this->sendToFCM($deviceTokens, $notification);
        
        // Save notification to database
        $this->saveNotification([
            'user_id' => $userId,
            'type' => 'push',
            'title' => $title,
            'message' => $body,
            'data' => json_encode($data),
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        return $results;
    }
    
    /**
     * Send email notification
     */
    public function sendEmailNotification($userId, $subject, $body, $template = null, $templateData = [])
    {
        $user = $this->getUser($userId);
        
        if (!$user || !$user['email']) {
            return false;
        }
        
        // Prepare email content
        $emailContent = $this->prepareEmailContent($subject, $body, $template, $templateData);
        
        // Send email using configured mail service
        $result = $this->sendEmail($user['email'], $subject, $emailContent);
        
        // Save notification to database
        $this->saveNotification([
            'user_id' => $userId,
            'type' => 'email',
            'title' => $subject,
            'message' => $body,
            'data' => json_encode(['template' => $template, 'template_data' => $templateData]),
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        return $result;
    }
    
    /**
     * Send SMS notification
     */
    public function sendSMSNotification($userId, $message)
    {
        $user = $this->getUser($userId);
        
        if (!$user || !$user['phone']) {
            return false;
        }
        
        // Send SMS using configured SMS service
        $result = $this->sendSMS($user['phone'], $message);
        
        // Save notification to database
        $this->saveNotification([
            'user_id' => $userId,
            'type' => 'sms',
            'title' => 'SMS Bildirimi',
            'message' => $message,
            'data' => json_encode(['phone' => $user['phone']]),
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        return $result;
    }
    
    /**
     * Send in-app notification
     */
    public function sendInAppNotification($userId, $title, $message, $type = 'info', $actionUrl = null)
    {
        $data = [
            'user_id' => $userId,
            'type' => 'in_app',
            'title' => $title,
            'message' => $message,
            'notification_type' => $type,
            'action_url' => $actionUrl,
            'data' => json_encode(['action_url' => $actionUrl]),
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->saveNotification($data);
    }
    
    /**
     * Get user notifications
     */
    public function getUserNotifications($userId, $limit = 20, $offset = 0, $unreadOnly = false)
    {
        $conditions = ['user_id = ?'];
        $params = [$userId];
        
        if ($unreadOnly) {
            $conditions[] = 'is_read = 0';
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT * FROM notifications 
             WHERE {$whereClause}
             ORDER BY created_at DESC 
             LIMIT ? OFFSET ?",
            array_merge($params, [$limit, $offset])
        );
    }
    
    /**
     * Mark notification as read
     */
    public function markAsRead($notificationId, $userId = null)
    {
        $conditions = ['id = ?'];
        $params = [$notificationId];
        
        if ($userId) {
            $conditions[] = 'user_id = ?';
            $params[] = $userId;
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->update('notifications', 
            ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')], 
            $whereClause, 
            $params
        );
    }
    
    /**
     * Mark all notifications as read
     */
    public function markAllAsRead($userId)
    {
        return $this->db->update('notifications', 
            ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')], 
            'user_id = ? AND is_read = 0', 
            [$userId]
        );
    }
    
    /**
     * Get unread notification count
     */
    public function getUnreadCount($userId)
    {
        return $this->db->fetch(
            "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0",
            [$userId]
        )['count'];
    }
    
    /**
     * Register device token for push notifications
     */
    public function registerDeviceToken($userId, $token, $platform = 'web', $browser = null)
    {
        // Check if token already exists
        $existing = $this->db->fetch(
            "SELECT id FROM device_tokens WHERE user_id = ? AND token = ?",
            [$userId, $token]
        );
        
        if ($existing) {
            // Update existing token
            return $this->db->update('device_tokens', [
                'platform' => $platform,
                'browser' => $browser,
                'last_used_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ], 'id = ?', [$existing['id']]);
        } else {
            // Insert new token
            return $this->db->insert('device_tokens', [
                'user_id' => $userId,
                'token' => $token,
                'platform' => $platform,
                'browser' => $browser,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'last_used_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
    
    /**
     * Unregister device token
     */
    public function unregisterDeviceToken($userId, $token)
    {
        return $this->db->update('device_tokens', 
            ['is_active' => 0, 'updated_at' => date('Y-m-d H:i:s')], 
            'user_id = ? AND token = ?', 
            [$userId, $token]
        );
    }
    
    /**
     * Send bulk notifications
     */
    public function sendBulkNotifications($userIds, $title, $message, $type = 'push', $data = [])
    {
        $results = [];
        
        foreach ($userIds as $userId) {
            switch ($type) {
                case 'push':
                    $result = $this->sendPushNotification($userId, $title, $message, $data);
                    break;
                case 'email':
                    $result = $this->sendEmailNotification($userId, $title, $message);
                    break;
                case 'sms':
                    $result = $this->sendSMSNotification($userId, $message);
                    break;
                case 'in_app':
                    $result = $this->sendInAppNotification($userId, $title, $message, $data['notification_type'] ?? 'info', $data['action_url'] ?? null);
                    break;
                default:
                    $result = false;
            }
            
            $results[$userId] = $result;
        }
        
        return $results;
    }
    
    /**
     * Send notification to user groups
     */
    public function sendGroupNotification($groupId, $title, $message, $type = 'push', $data = [])
    {
        // Get group members
        $members = $this->db->fetchAll(
            "SELECT user_id FROM group_members WHERE group_id = ?",
            [$groupId]
        );
        
        $userIds = array_column($members, 'user_id');
        
        return $this->sendBulkNotifications($userIds, $title, $message, $type, $data);
    }
    
    /**
     * Send scheduled notifications
     */
    public function sendScheduledNotifications()
    {
        // Get pending scheduled notifications
        $notifications = $this->db->fetchAll(
            "SELECT * FROM scheduled_notifications 
             WHERE scheduled_at <= ? AND status = 'pending'",
            [date('Y-m-d H:i:s')]
        );
        
        $results = [];
        
        foreach ($notifications as $notification) {
            $data = json_decode($notification['data'], true) ?? [];
            
            switch ($notification['type']) {
                case 'push':
                    $result = $this->sendPushNotification($notification['user_id'], $notification['title'], $notification['message'], $data);
                    break;
                case 'email':
                    $result = $this->sendEmailNotification($notification['user_id'], $notification['title'], $notification['message'], $data['template'] ?? null, $data['template_data'] ?? []);
                    break;
                case 'sms':
                    $result = $this->sendSMSNotification($notification['user_id'], $notification['message']);
                    break;
                default:
                    $result = false;
            }
            
            // Update scheduled notification status
            $this->db->update('scheduled_notifications', [
                'status' => $result ? 'sent' : 'failed',
                'sent_at' => date('Y-m-d H:i:s')
            ], 'id = ?', [$notification['id']]);
            
            $results[] = $result;
        }
        
        return $results;
    }
    
    /**
     * Schedule notification
     */
    public function scheduleNotification($userId, $title, $message, $scheduledAt, $type = 'push', $data = [])
    {
        return $this->db->insert('scheduled_notifications', [
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => json_encode($data),
            'scheduled_at' => $scheduledAt,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Get notification preferences
     */
    public function getNotificationPreferences($userId)
    {
        $preferences = $this->db->fetch(
            "SELECT * FROM notification_preferences WHERE user_id = ?",
            [$userId]
        );
        
        if (!$preferences) {
            // Return default preferences
            return [
                'user_id' => $userId,
                'push_enabled' => 1,
                'email_enabled' => 1,
                'sms_enabled' => 0,
                'in_app_enabled' => 1,
                'marketing_enabled' => 1,
                'order_updates' => 1,
                'appointment_reminders' => 1,
                'social_notifications' => 1,
                'promotional_offers' => 1
            ];
        }
        
        return $preferences;
    }
    
    /**
     * Update notification preferences
     */
    public function updateNotificationPreferences($userId, $preferences)
    {
        $existing = $this->db->fetch(
            "SELECT id FROM notification_preferences WHERE user_id = ?",
            [$userId]
        );
        
        $data = [
            'push_enabled' => $preferences['push_enabled'] ?? 1,
            'email_enabled' => $preferences['email_enabled'] ?? 1,
            'sms_enabled' => $preferences['sms_enabled'] ?? 0,
            'in_app_enabled' => $preferences['in_app_enabled'] ?? 1,
            'marketing_enabled' => $preferences['marketing_enabled'] ?? 1,
            'order_updates' => $preferences['order_updates'] ?? 1,
            'appointment_reminders' => $preferences['appointment_reminders'] ?? 1,
            'social_notifications' => $preferences['social_notifications'] ?? 1,
            'promotional_offers' => $preferences['promotional_offers'] ?? 1,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($existing) {
            return $this->db->update('notification_preferences', $data, 'user_id = ?', [$userId]);
        } else {
            $data['user_id'] = $userId;
            $data['created_at'] = date('Y-m-d H:i:s');
            return $this->db->insert('notification_preferences', $data);
        }
    }
    
    /**
     * Get notification analytics
     */
    public function getNotificationAnalytics($period = '30d')
    {
        $cacheKey = "notification_analytics_{$period}";
        
        return $this->cache->remember($cacheKey, function() use ($period) {
            $dateFilter = $this->getDateFilter($period);
            
            return [
                'total_sent' => $this->db->fetch(
                    "SELECT COUNT(*) as count FROM notifications WHERE created_at >= ?",
                    [$dateFilter['start']]
                )['count'],
                
                'push_sent' => $this->db->fetch(
                    "SELECT COUNT(*) as count FROM notifications WHERE type = 'push' AND created_at >= ?",
                    [$dateFilter['start']]
                )['count'],
                
                'email_sent' => $this->db->fetch(
                    "SELECT COUNT(*) as count FROM notifications WHERE type = 'email' AND created_at >= ?",
                    [$dateFilter['start']]
                )['count'],
                
                'sms_sent' => $this->db->fetch(
                    "SELECT COUNT(*) as count FROM notifications WHERE type = 'sms' AND created_at >= ?",
                    [$dateFilter['start']]
                )['count'],
                
                'read_rate' => $this->db->fetch(
                    "SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN is_read = 1 THEN 1 ELSE 0 END) as read_count
                     FROM notifications 
                     WHERE created_at >= ?",
                    [$dateFilter['start']]
                ),
                
                'device_stats' => $this->db->fetchAll(
                    "SELECT platform, COUNT(*) as count 
                     FROM device_tokens 
                     WHERE is_active = 1
                     GROUP BY platform"
                )
            ];
        }, 3600); // 1 hour cache
    }
    
    // Private helper methods
    
    private function getUserDeviceTokens($userId)
    {
        return $this->db->fetchAll(
            "SELECT token FROM device_tokens WHERE user_id = ? AND is_active = 1",
            [$userId]
        );
    }
    
    private function getUser($userId)
    {
        return $this->db->fetch(
            "SELECT * FROM users WHERE id = ?",
            [$userId]
        );
    }
    
    private function sendToFCM($deviceTokens, $notification)
    {
        // FCM implementation would go here
        // For now, return mock success
        return array_fill_keys(array_column($deviceTokens, 'token'), true);
    }
    
    private function sendEmail($email, $subject, $content)
    {
        // Email sending implementation would go here
        // For now, return mock success
        return true;
    }
    
    private function sendSMS($phone, $message)
    {
        // SMS sending implementation would go here
        // For now, return mock success
        return true;
    }
    
    private function prepareEmailContent($subject, $body, $template = null, $templateData = [])
    {
        if ($template) {
            // Load email template
            $templateContent = $this->loadEmailTemplate($template);
            
            // Replace template variables
            foreach ($templateData as $key => $value) {
                $templateContent = str_replace("{{$key}}", $value, $templateContent);
            }
            
            return $templateContent;
        }
        
        return $body;
    }
    
    private function loadEmailTemplate($template)
    {
        $templatePath = __DIR__ . '/../Views/emails/' . $template . '.php';
        
        if (file_exists($templatePath)) {
            ob_start();
            include $templatePath;
            return ob_get_clean();
        }
        
        return '';
    }
    
    private function saveNotification($data)
    {
        try {
            return $this->db->insert('notifications', $data);
        } catch (\Exception $e) {
            error_log("Notification save error: " . $e->getMessage());
            return false;
        }
    }
    
    private function getDateFilter($period)
    {
        $end = date('Y-m-d H:i:s');
        
        switch ($period) {
            case '7d':
                $start = date('Y-m-d H:i:s', strtotime('-7 days'));
                break;
            case '30d':
                $start = date('Y-m-d H:i:s', strtotime('-30 days'));
                break;
            default:
                $start = date('Y-m-d H:i:s', strtotime('-30 days'));
        }
        
        return ['start' => $start, 'end' => $end];
    }
}
