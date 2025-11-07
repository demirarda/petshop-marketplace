<?php

namespace App\Controllers;

use Core\Database;
use Core\Auth;

class NotificationController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function index()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        // Get notification overview data with error handling
        $overview = [];
        try {
            $overview = $this->getNotificationOverview($userId);
        } catch (\Exception $e) {
            $overview = [
                'total' => 0,
                'unread' => 0,
                'reminders' => 0,
                'alerts' => 0
            ];
        }
        
        $this->render('vendor/notifications', [
            'title' => 'Gelişmiş Bildirim Sistemi',
            'vendor' => $vendor,
            'notifications' => $overview,
            'overview' => $overview
        ]);
    }

    public function center()
    {
        $userId = Auth::id();
        
        $notifications = $this->getAllNotifications($userId);
        $categories = $this->getNotificationCategories();
        $channels = $this->getNotificationChannels();
        
        $this->view('vendor/notifications-center', [
            'title' => 'Bildirim Merkezi',
            'notifications' => $notifications,
            'categories' => $categories,
            'channels' => $channels
        ]);
    }

    public function markAsRead()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $notificationId = $_POST['notification_id'] ?? null;
        
        if (!$notificationId) {
            $this->flash('error', 'Bildirim ID\'si eksik.');
            $this->redirect('/vendor/notifications/center');
            return;
        }
        
        try {
            $db->execute("
                UPDATE notifications 
                SET is_read = 1, read_at = datetime('now')
                WHERE id = ? AND user_id = ?
            ", [$notificationId, Auth::id()]);
            
            $this->flash('success', 'Bildirim okundu olarak işaretlendi.');
            $this->redirect('/vendor/notifications/center');
            
        } catch (Exception $e) {
            $this->flash('error', 'Bildirim güncellenirken bir hata oluştu.');
            $this->redirect('/vendor/notifications/center');
        }
    }

    public function markAllAsRead()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        try {
            $db->execute("
                UPDATE notifications 
                SET is_read = 1, read_at = datetime('now')
                WHERE user_id = ? AND is_read = 0
            ", [Auth::id()]);
            
            $this->flash('success', 'Tüm bildirimler okundu olarak işaretlendi.');
            $this->redirect('/vendor/notifications/center');
            
        } catch (Exception $e) {
            $this->flash('error', 'Bildirimler güncellenirken bir hata oluştu.');
            $this->redirect('/vendor/notifications/center');
        }
    }

    public function deleteNotification()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $notificationId = $_POST['notification_id'] ?? null;
        
        if (!$notificationId) {
            $this->flash('error', 'Bildirim ID\'si eksik.');
            $this->redirect('/vendor/notifications/center');
            return;
        }
        
        try {
            $db->execute("
                DELETE FROM notifications 
                WHERE id = ? AND user_id = ?
            ", [$notificationId, Auth::id()]);
            
            $this->flash('success', 'Bildirim silindi.');
            $this->redirect('/vendor/notifications/center');
            
        } catch (Exception $e) {
            $this->flash('error', 'Bildirim silinirken bir hata oluştu.');
            $this->redirect('/vendor/notifications/center');
        }
    }

    public function alerts()
    {
        $userId = Auth::id();
        
        $alerts = $this->getAlerts($userId);
        $alertRules = $this->getAlertRules($userId);
        $alertHistory = $this->getAlertHistory($userId);
        $alertTemplates = $this->getAlertTemplates();
        
        $this->view('vendor/notifications-alerts', [
            'title' => 'Uyarı Sistemi',
            'alerts' => $alerts,
            'alertRules' => $alertRules,
            'alertHistory' => $alertHistory,
            'alertTemplates' => $alertTemplates
        ]);
    }

    public function createAlert()
    {
        $userId = Auth::id();
        
        $alertTypes = $this->getAlertTypes();
        $conditions = $this->getAlertConditions();
        $templates = $this->getAlertTemplates();
        
        $this->view('vendor/notifications-alert-create', [
            'title' => 'Yeni Uyarı Oluştur',
            'alertTypes' => $alertTypes,
            'conditions' => $conditions,
            'templates' => $templates
        ]);
    }

    public function storeAlert()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $alertType = $_POST['alert_type'] ?? '';
        $condition = $_POST['condition'] ?? '';
        $threshold = $_POST['threshold'] ?? '';
        $templateId = $_POST['template_id'] ?? null;
        $channels = $_POST['channels'] ?? [];
        $isActive = $_POST['is_active'] ?? 1;
        
        if (!$name || !$alertType || !$condition) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/notifications/alerts/create');
            return;
        }
        
        try {
            $alertId = $db->execute("
                INSERT INTO alert_rules (
                    user_id, name, description, alert_type, condition_data,
                    threshold_value, template_id, channels, is_active, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
            ", [Auth::id(), $name, $description, $alertType, $condition, $threshold, $templateId, json_encode($channels), $isActive]);
            
            $this->flash('success', 'Uyarı kuralı başarıyla oluşturuldu.');
            $this->redirect('/vendor/notifications/alerts');
            
        } catch (Exception $e) {
            $this->flash('error', 'Uyarı kuralı oluşturulurken bir hata oluştu.');
            $this->redirect('/vendor/notifications/alerts/create');
        }
    }

    public function reminders()
    {
        $userId = Auth::id();
        
        $reminders = $this->getReminders($userId);
        $reminderTemplates = $this->getReminderTemplates();
        $reminderStats = $this->getReminderStats($userId);
        
        $this->view('vendor/notifications-reminders', [
            'title' => 'Hatırlatma Sistemi',
            'reminders' => $reminders,
            'reminderTemplates' => $reminderTemplates,
            'reminderStats' => $reminderStats
        ]);
    }

    public function createReminder()
    {
        $userId = Auth::id();
        
        $reminderTypes = $this->getReminderTypes();
        $templates = $this->getReminderTemplates();
        
        $this->view('vendor/notifications-reminder-create', [
            'title' => 'Yeni Hatırlatma Oluştur',
            'reminderTypes' => $reminderTypes,
            'templates' => $templates
        ]);
    }

    public function storeReminder()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $reminderType = $_POST['reminder_type'] ?? '';
        $reminderDate = $_POST['reminder_date'] ?? '';
        $reminderTime = $_POST['reminder_time'] ?? '';
        $repeatType = $_POST['repeat_type'] ?? 'none';
        $channels = $_POST['channels'] ?? [];
        $isActive = $_POST['is_active'] ?? 1;
        
        if (!$title || !$reminderDate || !$reminderTime) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/notifications/reminders/create');
            return;
        }
        
        try {
            $reminderDateTime = $reminderDate . ' ' . $reminderTime;
            
            $reminderId = $db->execute("
                INSERT INTO reminders (
                    user_id, title, description, reminder_type, reminder_datetime,
                    repeat_type, channels, is_active, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
            ", [Auth::id(), $title, $description, $reminderType, $reminderDateTime, $repeatType, json_encode($channels), $isActive]);
            
            $this->flash('success', 'Hatırlatma başarıyla oluşturuldu.');
            $this->redirect('/vendor/notifications/reminders');
            
        } catch (Exception $e) {
            $this->flash('error', 'Hatırlatma oluşturulurken bir hata oluştu.');
            $this->redirect('/vendor/notifications/reminders/create');
        }
    }

    public function settings()
    {
        $userId = Auth::id();
        
        $notificationSettings = $this->getNotificationSettings($userId);
        $channelSettings = $this->getChannelSettings($userId);
        $subscriptionSettings = $this->getSubscriptionSettings($userId);
        
        $this->view('vendor/notifications-settings', [
            'title' => 'Bildirim Ayarları',
            'notificationSettings' => $notificationSettings,
            'channelSettings' => $channelSettings,
            'subscriptionSettings' => $subscriptionSettings
        ]);
    }

    public function updateSettings()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $settings = $_POST['settings'] ?? [];
        $channels = $_POST['channels'] ?? [];
        $subscriptions = $_POST['subscriptions'] ?? [];
        
        try {
            // Update notification settings
            foreach ($settings as $key => $value) {
                $db->execute("
                    INSERT OR REPLACE INTO notification_settings (
                        user_id, setting_key, setting_value, updated_at
                    ) VALUES (?, ?, ?, datetime('now'))
                ", [Auth::id(), $key, $value]);
            }
            
            // Update channel settings
            foreach ($channels as $channel => $enabled) {
                $db->execute("
                    INSERT OR REPLACE INTO notification_channel_settings (
                        user_id, channel, is_enabled, updated_at
                    ) VALUES (?, ?, ?, datetime('now'))
                ", [Auth::id(), $channel, $enabled]);
            }
            
            // Update subscription settings
            foreach ($subscriptions as $category => $enabled) {
                $db->execute("
                    INSERT OR REPLACE INTO notification_subscriptions (
                        user_id, category, is_subscribed, updated_at
                    ) VALUES (?, ?, ?, datetime('now'))
                ", [Auth::id(), $category, $enabled]);
            }
            
            $this->flash('success', 'Bildirim ayarları güncellendi.');
            $this->redirect('/vendor/notifications/settings');
            
        } catch (Exception $e) {
            $this->flash('error', 'Ayarlar güncellenirken bir hata oluştu.');
            $this->redirect('/vendor/notifications/settings');
        }
    }

    public function sendNotification()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $title = $_POST['title'] ?? '';
        $message = $_POST['message'] ?? '';
        $category = $_POST['category'] ?? 'general';
        $priority = $_POST['priority'] ?? 'medium';
        $channels = $_POST['channels'] ?? [];
        $recipients = $_POST['recipients'] ?? [];
        
        if (!$title || !$message || empty($channels)) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/notifications');
            return;
        }
        
        try {
            $notificationId = $db->execute("
                INSERT INTO notifications (
                    user_id, title, message, category, priority, channels,
                    recipients, is_read, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, 0, datetime('now'))
            ", [Auth::id(), $title, $message, $category, $priority, json_encode($channels), json_encode($recipients)]);
            
            // Send notifications through selected channels
            $this->sendThroughChannels($notificationId, $channels, $recipients, $title, $message);
            
            $this->flash('success', 'Bildirim başarıyla gönderildi.');
            $this->redirect('/vendor/notifications');
            
        } catch (Exception $e) {
            $this->flash('error', 'Bildirim gönderilirken bir hata oluştu.');
            $this->redirect('/vendor/notifications');
        }
    }

    public function analytics()
    {
        $userId = Auth::id();
        
        $notificationStats = $this->getNotificationStats($userId);
        $channelStats = $this->getChannelStats($userId);
        $engagementStats = $this->getEngagementStats($userId);
        $performanceMetrics = $this->getPerformanceMetrics($userId);
        
        $this->view('vendor/notifications-analytics', [
            'title' => 'Bildirim Analitikleri',
            'notificationStats' => $notificationStats,
            'channelStats' => $channelStats,
            'engagementStats' => $engagementStats,
            'performanceMetrics' => $performanceMetrics
        ]);
    }

    // Private helper methods
    private function getNotificationOverview($userId)
    {
        $db = Database::getInstance();
        
        $overview = $db->fetch("
            SELECT 
                (SELECT COUNT(*) FROM notifications WHERE user_id = ?) as total_notifications,
                (SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0) as unread_notifications,
                (SELECT COUNT(*) FROM alert_rules WHERE user_id = ? AND is_active = 1) as active_alerts,
                (SELECT COUNT(*) FROM reminders WHERE user_id = ? AND is_active = 1) as active_reminders,
                (SELECT COUNT(*) FROM notification_subscriptions WHERE user_id = ? AND is_subscribed = 1) as subscriptions
        ", [$userId, $userId, $userId, $userId, $userId]);
        
        return $overview ?: [
            'total_notifications' => 0,
            'unread_notifications' => 0,
            'active_alerts' => 0,
            'active_reminders' => 0,
            'subscriptions' => 0
        ];
    }

    private function getRecentNotifications($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM notifications 
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT 10
        ", [$userId]);
    }

    private function getNotificationStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                category,
                COUNT(*) as count,
                SUM(CASE WHEN is_read = 1 THEN 1 ELSE 0 END) as read_count,
                AVG(CASE WHEN is_read = 1 THEN julianday(read_at) - julianday(created_at) ELSE NULL END) as avg_read_time
            FROM notifications 
            WHERE user_id = ? AND created_at >= date('now', '-30 days')
            GROUP BY category
            ORDER BY count DESC
        ", [$userId]);
    }

    private function getAlertSettings($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM alert_rules 
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT 5
        ", [$userId]);
    }

    private function getUpcomingReminders($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM reminders 
            WHERE user_id = ? AND is_active = 1 
                AND reminder_datetime > datetime('now')
            ORDER BY reminder_datetime ASC
            LIMIT 5
        ", [$userId]);
    }

    private function getAllNotifications($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM notifications 
            WHERE user_id = ?
            ORDER BY created_at DESC
        ", [$userId]);
    }

    private function getNotificationCategories()
    {
        return [
            'general' => 'Genel',
            'order' => 'Sipariş',
            'payment' => 'Ödeme',
            'shipping' => 'Kargo',
            'support' => 'Destek',
            'marketing' => 'Pazarlama',
            'system' => 'Sistem',
            'security' => 'Güvenlik'
        ];
    }

    private function getNotificationChannels()
    {
        return [
            'email' => 'E-posta',
            'sms' => 'SMS',
            'push' => 'Push Bildirim',
            'webhook' => 'Webhook',
            'slack' => 'Slack',
            'telegram' => 'Telegram'
        ];
    }

    private function getAlerts($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM alerts 
            WHERE user_id = ?
            ORDER BY created_at DESC
        ", [$userId]);
    }

    private function getAlertRules($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT ar.*, at.name as template_name
            FROM alert_rules ar
            LEFT JOIN alert_templates at ON ar.template_id = at.id
            WHERE ar.user_id = ?
            ORDER BY ar.created_at DESC
        ", [$userId]);
    }

    private function getAlertHistory($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM alert_history 
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT 20
        ", [$userId]);
    }

    private function getAlertTemplates()
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM alert_templates 
            WHERE is_active = 1
            ORDER BY category, name
        ");
    }

    private function getAlertTypes()
    {
        return [
            'threshold' => 'Eşik Değeri',
            'condition' => 'Koşul',
            'schedule' => 'Zamanlanmış',
            'event' => 'Olay Bazlı',
            'custom' => 'Özel'
        ];
    }

    private function getAlertConditions()
    {
        return [
            'greater_than' => 'Büyüktür',
            'less_than' => 'Küçüktür',
            'equals' => 'Eşittir',
            'not_equals' => 'Eşit Değildir',
            'contains' => 'İçerir',
            'not_contains' => 'İçermez'
        ];
    }

    private function getReminders($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM reminders 
            WHERE user_id = ?
            ORDER BY reminder_datetime DESC
        ", [$userId]);
    }

    private function getReminderTemplates()
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM reminder_templates 
            WHERE is_active = 1
            ORDER BY category, name
        ");
    }

    private function getReminderStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                reminder_type,
                COUNT(*) as count,
                SUM(CASE WHEN is_completed = 1 THEN 1 ELSE 0 END) as completed_count
            FROM reminders 
            WHERE user_id = ? AND created_at >= date('now', '-30 days')
            GROUP BY reminder_type
            ORDER BY count DESC
        ", [$userId]);
    }

    private function getReminderTypes()
    {
        return [
            'task' => 'Görev',
            'appointment' => 'Randevu',
            'deadline' => 'Son Tarih',
            'payment' => 'Ödeme',
            'maintenance' => 'Bakım',
            'custom' => 'Özel'
        ];
    }

    private function getNotificationSettings($userId)
    {
        $db = Database::getInstance();
        $settings = $db->fetchAll("
            SELECT setting_key, setting_value FROM notification_settings 
            WHERE user_id = ?
        ", [$userId]);
        
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting['setting_key']] = $setting['setting_value'];
        }
        
        return $result;
    }

    private function getChannelSettings($userId)
    {
        $db = Database::getInstance();
        $settings = $db->fetchAll("
            SELECT channel, is_enabled FROM notification_channel_settings 
            WHERE user_id = ?
        ", [$userId]);
        
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting['channel']] = $setting['is_enabled'];
        }
        
        return $result;
    }

    private function getSubscriptionSettings($userId)
    {
        $db = Database::getInstance();
        $settings = $db->fetchAll("
            SELECT category, is_subscribed FROM notification_subscriptions 
            WHERE user_id = ?
        ", [$userId]);
        
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting['category']] = $setting['is_subscribed'];
        }
        
        return $result;
    }

    private function sendThroughChannels($notificationId, $channels, $recipients, $title, $message)
    {
        // Simulate sending notifications through different channels
        foreach ($channels as $channel) {
            switch ($channel) {
                case 'email':
                    $this->sendEmail($recipients, $title, $message);
                    break;
                case 'sms':
                    $this->sendSMS($recipients, $message);
                    break;
                case 'push':
                    $this->sendPushNotification($recipients, $title, $message);
                    break;
                case 'webhook':
                    $this->sendWebhook($recipients, $title, $message);
                    break;
                case 'slack':
                    $this->sendSlackMessage($recipients, $title, $message);
                    break;
                case 'telegram':
                    $this->sendTelegramMessage($recipients, $title, $message);
                    break;
            }
        }
    }

    private function sendEmail($recipients, $title, $message)
    {
        // Simulate email sending
        return true;
    }

    private function sendSMS($recipients, $message)
    {
        // Simulate SMS sending
        return true;
    }

    private function sendPushNotification($recipients, $title, $message)
    {
        // Simulate push notification
        return true;
    }

    private function sendWebhook($recipients, $title, $message)
    {
        // Simulate webhook sending
        return true;
    }

    private function sendSlackMessage($recipients, $title, $message)
    {
        // Simulate Slack message
        return true;
    }

    private function sendTelegramMessage($recipients, $title, $message)
    {
        // Simulate Telegram message
        return true;
    }

    private function getChannelStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                channel,
                COUNT(*) as sent_count,
                AVG(delivery_time) as avg_delivery_time,
                SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered_count
            FROM notification_delivery_log 
            WHERE user_id = ? AND created_at >= date('now', '-30 days')
            GROUP BY channel
            ORDER BY sent_count DESC
        ", [$userId]);
    }

    private function getEngagementStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                category,
                COUNT(*) as sent_count,
                SUM(CASE WHEN is_read = 1 THEN 1 ELSE 0 END) as read_count,
                SUM(CASE WHEN is_clicked = 1 THEN 1 ELSE 0 END) as clicked_count
            FROM notifications 
            WHERE user_id = ? AND created_at >= date('now', '-30 days')
            GROUP BY category
            ORDER BY sent_count DESC
        ", [$userId]);
    }

    private function getPerformanceMetrics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                'Delivery Rate' as metric,
                ROUND(
                    (SELECT COUNT(*) FROM notification_delivery_log WHERE user_id = ? AND status = 'delivered') * 100.0 / 
                    (SELECT COUNT(*) FROM notification_delivery_log WHERE user_id = ?), 2
                ) as value
            UNION ALL
            SELECT 
                'Read Rate' as metric,
                ROUND(
                    (SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 1) * 100.0 / 
                    (SELECT COUNT(*) FROM notifications WHERE user_id = ?), 2
                ) as value
            UNION ALL
            SELECT 
                'Click Rate' as metric,
                ROUND(
                    (SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_clicked = 1) * 100.0 / 
                    (SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 1), 2
                ) as value
        ", [$userId, $userId, $userId, $userId, $userId, $userId]);
    }
}