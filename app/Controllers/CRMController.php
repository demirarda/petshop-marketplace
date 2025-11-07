<?php

namespace App\Controllers;

use Core\Database;
use Core\Auth;

class CRMController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        // Get CRM overview data with error handling
        $overview = [];
        $recentTickets = [];
        $customerFeedback = [];
        $supportStats = [];
        $customerSegments = [];
        
        try {
            $overview = $this->getCRMOverview($userId);
        } catch (\Exception $e) {
            $overview = [
                'total_customers' => 0,
                'total_tickets' => 0,
                'satisfaction_score' => 0,
                'avg_response_time' => 0
            ];
        }
        
        $this->render('vendor/crm', [
            'title' => 'Müşteri İlişkileri (CRM)',
            'vendor' => $vendor,
            'crm' => $overview,
            'overview' => $overview,
            'recentTickets' => $recentTickets,
            'customerFeedback' => $customerFeedback,
            'supportStats' => $supportStats,
            'customerSegments' => $customerSegments
        ]);
    }

    public function tickets()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $tickets = $this->getAllTickets($userId);
            $ticketCategories = $this->getTicketCategories();
            $ticketPriorities = $this->getTicketPriorities();
            $supportAgents = $this->getSupportAgents($userId);
        } catch (\Exception $e) {
            $tickets = [];
            $ticketCategories = [];
            $ticketPriorities = [];
            $supportAgents = [];
        }
        
        $this->render('vendor/crm-tickets', [
            'title' => 'Destek Talepleri',
            'vendor' => $vendor,
            'tickets' => $tickets,
            'ticketCategories' => $ticketCategories,
            'ticketPriorities' => $ticketPriorities,
            'supportAgents' => $supportAgents
        ]);
    }

    public function createTicket()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $customers = $this->getCustomers($userId);
            $categories = $this->getTicketCategories();
            $priorities = $this->getTicketPriorities();
            $templates = $this->getTicketTemplates();
        } catch (\Exception $e) {
            $customers = [];
            $categories = ['Genel', 'Teknik', 'Ödeme', 'Kargo', 'Ürün'];
            $priorities = ['Düşük', 'Normal', 'Yüksek', 'Acil'];
            $templates = [];
        }
        
        $this->render('vendor/crm-ticket-create', [
            'title' => 'Yeni Destek Talebi',
            'vendor' => $vendor,
            'customers' => $customers,
            'categories' => $categories,
            'priorities' => $priorities,
            'templates' => $templates
        ]);
    }

    public function storeTicket()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $userId = Auth::id();
        $customerId = $_POST['customer_id'] ?? null;
        $subject = $_POST['subject'] ?? '';
        $category = $_POST['category'] ?? '';
        $priority = $_POST['priority'] ?? 'medium';
        $description = $_POST['description'] ?? '';
        $templateId = $_POST['template_id'] ?? null;
        
        if (!$customerId || !$subject || !$description) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/crm/tickets/create');
            return;
        }
        
        try {
            $ticketId = $db->execute("
                INSERT INTO support_tickets (
                    vendor_id, customer_id, subject, category, priority, description,
                    status, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, 'open', datetime('now'))
            ", [$userId, $customerId, $subject, $category, $priority, $description]);
            
            // Add initial message
            $db->execute("
                INSERT INTO support_messages (
                    ticket_id, sender_type, sender_id, message, created_at
                ) VALUES (?, 'vendor', ?, ?, datetime('now'))
            ", [$ticketId, $userId, $description]);
            
            $this->flash('success', 'Destek talebi başarıyla oluşturuldu.');
            $this->redirect('/vendor/crm/tickets');
            
        } catch (Exception $e) {
            $this->flash('error', 'Destek talebi oluşturulurken bir hata oluştu.');
            $this->redirect('/vendor/crm/tickets/create');
        }
    }

    public function viewTicket()
    {
        $userId = Auth::id();
        $ticketId = $_GET['id'] ?? null;
        
        if (!$ticketId) {
            $this->flash('error', 'Ticket ID\'si eksik.');
            $this->redirect('/vendor/crm/tickets');
            return;
        }
        
        $ticket = $this->getTicketById($ticketId, $userId);
        $messages = $this->getTicketMessages($ticketId);
        $attachments = $this->getTicketAttachments($ticketId);
        
        if (!$ticket) {
            $this->flash('error', 'Destek talebi bulunamadı.');
            $this->redirect('/vendor/crm/tickets');
            return;
        }
        
        $this->render('vendor/crm-ticket-view', [
            'title' => 'Destek Talebi Detayı',
            'ticket' => $ticket,
            'messages' => $messages,
            'attachments' => $attachments
        ]);
    }

    public function replyTicket()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $ticketId = $_POST['ticket_id'] ?? null;
        $message = $_POST['message'] ?? '';
        $isInternal = $_POST['is_internal'] ?? 0;
        
        if (!$ticketId || !$message) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/crm/tickets');
            return;
        }
        
        try {
            $db->execute("
                INSERT INTO support_messages (
                    ticket_id, sender_type, sender_id, message, is_internal, created_at
                ) VALUES (?, 'vendor', ?, ?, ?, datetime('now'))
            ", [$ticketId, Auth::id(), $message, $isInternal]);
            
            // Update ticket status if not internal
            if (!$isInternal) {
                $db->execute("
                    UPDATE support_tickets 
                    SET status = 'waiting_customer', updated_at = datetime('now')
                    WHERE id = ? AND vendor_id = ?
                ", [$ticketId, Auth::id()]);
            }
            
            $this->flash('success', 'Yanıt başarıyla gönderildi.');
            $this->redirect('/vendor/crm/tickets/view?id=' . $ticketId);
            
        } catch (Exception $e) {
            $this->flash('error', 'Yanıt gönderilirken bir hata oluştu.');
            $this->redirect('/vendor/crm/tickets');
        }
    }

    public function updateTicketStatus()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $ticketId = $_POST['ticket_id'] ?? null;
        $status = $_POST['status'] ?? null;
        $notes = $_POST['notes'] ?? '';
        
        if (!$ticketId || !$status) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/crm/tickets');
            return;
        }
        
        try {
            $db->execute("
                UPDATE support_tickets 
                SET status = ?, notes = ?, updated_at = datetime('now')
                WHERE id = ? AND vendor_id = ?
            ", [$status, $notes, $ticketId, Auth::id()]);
            
            $this->flash('success', 'Ticket durumu güncellendi.');
            $this->redirect('/vendor/crm/tickets/view?id=' . $ticketId);
            
        } catch (Exception $e) {
            $this->flash('error', 'Ticket durumu güncellenirken bir hata oluştu.');
            $this->redirect('/vendor/crm/tickets');
        }
    }

    public function customers()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $customers = $this->getCustomers($userId);
            $customerStats = $this->getCustomerStats($userId);
            $customerSegments = $this->getCustomerSegments($userId);
            $loyaltyPrograms = $this->getLoyaltyPrograms($userId);
        } catch (\Exception $e) {
            $customers = [];
            $customerStats = [];
            $customerSegments = [];
            $loyaltyPrograms = [];
        }
        
        $this->render('vendor/crm-customers', [
            'title' => 'Müşteri Yönetimi',
            'vendor' => $vendor,
            'customers' => $customers,
            'customerStats' => $customerStats,
            'customerSegments' => $customerSegments,
            'loyaltyPrograms' => $loyaltyPrograms
        ]);
    }

    public function customerProfile()
    {
        $userId = Auth::id();
        $customerId = $_GET['id'] ?? null;
        
        if (!$customerId) {
            $this->flash('error', 'Müşteri ID\'si eksik.');
            $this->redirect('/vendor/crm/customers');
            return;
        }
        
        $customer = $this->getCustomerById($customerId, $userId);
        $customerOrders = $this->getCustomerOrders($customerId, $userId);
        $customerTickets = $this->getCustomerTickets($customerId, $userId);
        $customerFeedback = $this->getCustomerFeedback($customerId, $userId);
        
        if (!$customer) {
            $this->flash('error', 'Müşteri bulunamadı.');
            $this->redirect('/vendor/crm/customers');
            return;
        }
        
        $this->render('vendor/crm-customer-profile', [
            'title' => 'Müşteri Profili',
            'customer' => $customer,
            'customerOrders' => $customerOrders,
            'customerTickets' => $customerTickets,
            'customerFeedback' => $customerFeedback
        ]);
    }

    public function feedback()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $feedback = $this->getAllFeedback($userId);
            $feedbackStats = $this->getFeedbackStats($userId);
            $feedbackCategories = $this->getFeedbackCategories();
        } catch (\Exception $e) {
            $feedback = [];
            $feedbackStats = [];
            $feedbackCategories = [];
        }
        
        $this->render('vendor/crm-feedback', [
            'title' => 'Müşteri Geri Bildirimleri',
            'vendor' => $vendor,
            'feedback' => $feedback,
            'feedbackStats' => $feedbackStats,
            'feedbackCategories' => $feedbackCategories
        ]);
    }

    public function respondToFeedback()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $feedbackId = $_POST['feedback_id'] ?? null;
        $response = $_POST['response'] ?? '';
        $isPublic = $_POST['is_public'] ?? 0;
        
        if (!$feedbackId || !$response) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/crm/feedback');
            return;
        }
        
        try {
            $db->execute("
                INSERT INTO feedback_responses (
                    feedback_id, vendor_id, response, is_public, created_at
                ) VALUES (?, ?, ?, ?, datetime('now'))
            ", [$feedbackId, Auth::id(), $response, $isPublic]);
            
            $this->flash('success', 'Geri bildirime yanıt gönderildi.');
            $this->redirect('/vendor/crm/feedback');
            
        } catch (Exception $e) {
            $this->flash('error', 'Yanıt gönderilirken bir hata oluştu.');
            $this->redirect('/vendor/crm/feedback');
        }
    }

    public function liveChat()
    {
        $userId = Auth::id();
        
        $activeChats = $this->getActiveChats($userId);
        $chatStats = $this->getChatStats($userId);
        $chatSettings = $this->getChatSettings($userId);
        $quickReplies = $this->getQuickReplies($userId);
        
        $this->render('vendor/crm-live-chat', [
            'title' => 'Canlı Destek',
            'activeChats' => $activeChats,
            'chatStats' => $chatStats,
            'chatSettings' => $chatSettings,
            'quickReplies' => $quickReplies
        ]);
    }

    public function sendChatMessage()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $chatId = $_POST['chat_id'] ?? null;
        $message = $_POST['message'] ?? '';
        $messageType = $_POST['message_type'] ?? 'text';
        
        if (!$chatId || !$message) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/crm/live-chat');
            return;
        }
        
        try {
            $db->execute("
                INSERT INTO chat_messages (
                    chat_id, sender_type, sender_id, message, message_type, created_at
                ) VALUES (?, 'vendor', ?, ?, ?, datetime('now'))
            ", [$chatId, Auth::id(), $message, $messageType]);
            
            // Update chat last activity
            $db->execute("
                UPDATE live_chats 
                SET last_activity = datetime('now'), status = 'active'
                WHERE id = ? AND vendor_id = ?
            ", [$chatId, Auth::id()]);
            
            $this->flash('success', 'Mesaj gönderildi.');
            $this->redirect('/vendor/crm/live-chat');
            
        } catch (Exception $e) {
            $this->flash('error', 'Mesaj gönderilirken bir hata oluştu.');
            $this->redirect('/vendor/crm/live-chat');
        }
    }

    public function automation()
    {
        $userId = Auth::id();
        
        $automationRules = $this->getAutomationRules($userId);
        $emailTemplates = $this->getEmailTemplates($userId);
        $automationStats = $this->getAutomationStats($userId);
        
        $this->render('vendor/crm-automation', [
            'title' => 'CRM Otomasyonu',
            'automationRules' => $automationRules,
            'emailTemplates' => $emailTemplates,
            'automationStats' => $automationStats
        ]);
    }

    public function createAutomationRule()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $name = $_POST['name'] ?? '';
        $trigger = $_POST['trigger'] ?? '';
        $conditions = $_POST['conditions'] ?? '{}';
        $actions = $_POST['actions'] ?? '{}';
        $isActive = $_POST['is_active'] ?? 1;
        
        if (!$name || !$trigger) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/crm/automation');
            return;
        }
        
        try {
            $db->execute("
                INSERT INTO crm_automation_rules (
                    vendor_id, name, trigger_type, conditions, actions, is_active, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, datetime('now'))
            ", [Auth::id(), $name, $trigger, $conditions, $actions, $isActive]);
            
            $this->flash('success', 'Otomasyon kuralı oluşturuldu.');
            $this->redirect('/vendor/crm/automation');
            
        } catch (Exception $e) {
            $this->flash('error', 'Otomasyon kuralı oluşturulurken bir hata oluştu.');
            $this->redirect('/vendor/crm/automation');
        }
    }

    public function analytics()
    {
        $userId = Auth::id();
        
        $crmStats = $this->getCRMStats($userId);
        $supportMetrics = $this->getSupportMetrics($userId);
        $customerMetrics = $this->getCustomerMetrics($userId);
        $feedbackMetrics = $this->getFeedbackMetrics($userId);
        
        $this->render('vendor/crm-analytics', [
            'title' => 'CRM Analitikleri',
            'crmStats' => $crmStats,
            'supportMetrics' => $supportMetrics,
            'customerMetrics' => $customerMetrics,
            'feedbackMetrics' => $feedbackMetrics
        ]);
    }

    // Private helper methods
    private function getCRMOverview($userId)
    {
        $db = Database::getInstance();
        
        $overview = $db->fetch("
            SELECT 
                (SELECT COUNT(*) FROM support_tickets WHERE vendor_id = ?) as total_tickets,
                (SELECT COUNT(*) FROM support_tickets WHERE vendor_id = ? AND status = 'open') as open_tickets,
                (SELECT COUNT(*) FROM live_chats WHERE vendor_id = ? AND status = 'active') as active_chats,
                (SELECT COUNT(*) FROM customer_feedback WHERE vendor_id = ?) as total_feedback,
                (SELECT COUNT(*) FROM customers WHERE vendor_id = ?) as total_customers
        ", [$userId, $userId, $userId, $userId, $userId]);
        
        return $overview ?: [
            'total_tickets' => 0,
            'open_tickets' => 0,
            'active_chats' => 0,
            'total_feedback' => 0,
            'total_customers' => 0
        ];
    }

    private function getRecentTickets($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT st.*, u.name as customer_name, u.email as customer_email
            FROM support_tickets st
            JOIN users u ON st.customer_id = u.id
            WHERE st.vendor_id = ?
            ORDER BY st.created_at DESC
            LIMIT 10
        ", [$userId]);
    }

    private function getRecentFeedback($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT cf.*, u.name as customer_name
            FROM customer_feedback cf
            JOIN users u ON cf.customer_id = u.id
            WHERE cf.vendor_id = ?
            ORDER BY cf.created_at DESC
            LIMIT 5
        ", [$userId]);
    }

    private function getSupportStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                status,
                COUNT(*) as count,
                AVG(CASE 
                    WHEN status = 'closed' AND closed_at IS NOT NULL 
                    THEN julianday(closed_at) - julianday(created_at) 
                    ELSE NULL 
                END) as avg_resolution_time
            FROM support_tickets 
            WHERE vendor_id = ?
            GROUP BY status
        ", [$userId]);
    }

    private function getCustomerSegments($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                cs.name as segment_name,
                COUNT(c.id) as customer_count,
                AVG(c.total_spent) as avg_spent
            FROM customer_segments cs
            LEFT JOIN customers c ON cs.id = c.segment_id
            WHERE cs.vendor_id = ?
            GROUP BY cs.id, cs.name
            ORDER BY customer_count DESC
        ", [$userId]);
    }

    private function getAllTickets($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT st.*, u.name as customer_name, u.email as customer_email
            FROM support_tickets st
            JOIN users u ON st.customer_id = u.id
            WHERE st.vendor_id = ?
            ORDER BY st.created_at DESC
        ", [$userId]);
    }

    private function getTicketCategories()
    {
        return [
            'general' => 'Genel',
            'technical' => 'Teknik Destek',
            'billing' => 'Faturalama',
            'shipping' => 'Kargo',
            'product' => 'Ürün',
            'account' => 'Hesap',
            'other' => 'Diğer'
        ];
    }

    private function getTicketPriorities()
    {
        return [
            'low' => 'Düşük',
            'medium' => 'Orta',
            'high' => 'Yüksek',
            'urgent' => 'Acil'
        ];
    }

    private function getSupportAgents($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT u.*, COUNT(st.id) as assigned_tickets
            FROM users u
            LEFT JOIN support_tickets st ON u.id = st.assigned_to
            WHERE u.vendor_id = ? AND u.role = 'support_agent'
            GROUP BY u.id
            ORDER BY assigned_tickets DESC
        ", [$userId]);
    }

    private function getCustomers($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                u.*, c.total_orders, c.total_spent, c.last_order_date,
                cs.name as segment_name
            FROM users u
            JOIN customers c ON u.id = c.user_id
            LEFT JOIN customer_segments cs ON c.segment_id = cs.id
            WHERE c.vendor_id = ?
            ORDER BY c.total_spent DESC
        ", [$userId]);
    }

    private function getTicketTemplates()
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM ticket_templates 
            WHERE is_active = 1
            ORDER BY category, name
        ");
    }

    private function getTicketById($ticketId, $userId)
    {
        $db = Database::getInstance();
        return $db->fetch("
            SELECT st.*, u.name as customer_name, u.email as customer_email
            FROM support_tickets st
            JOIN users u ON st.customer_id = u.id
            WHERE st.id = ? AND st.vendor_id = ?
        ", [$ticketId, $userId]);
    }

    private function getTicketMessages($ticketId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT sm.*, u.name as sender_name
            FROM support_messages sm
            LEFT JOIN users u ON sm.sender_id = u.id
            WHERE sm.ticket_id = ?
            ORDER BY sm.created_at ASC
        ", [$ticketId]);
    }

    private function getTicketAttachments($ticketId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM support_attachments 
            WHERE ticket_id = ?
            ORDER BY created_at ASC
        ", [$ticketId]);
    }

    private function getCustomerStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                'Total Customers' as metric,
                COUNT(*) as value
            FROM customers 
            WHERE vendor_id = ?
            UNION ALL
            SELECT 
                'Active Customers' as metric,
                COUNT(*) as value
            FROM customers 
            WHERE vendor_id = ? AND last_order_date >= date('now', '-30 days')
            UNION ALL
            SELECT 
                'Avg Order Value' as metric,
                AVG(total_spent / total_orders) as value
            FROM customers 
            WHERE vendor_id = ? AND total_orders > 0
        ", [$userId, $userId, $userId]);
    }

    private function getLoyaltyPrograms($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM loyalty_programs 
            WHERE vendor_id = ?
            ORDER BY name
        ", [$userId]);
    }

    private function getCustomerById($customerId, $userId)
    {
        $db = Database::getInstance();
        return $db->fetch("
            SELECT 
                u.*, c.total_orders, c.total_spent, c.last_order_date,
                cs.name as segment_name
            FROM users u
            JOIN customers c ON u.id = c.user_id
            LEFT JOIN customer_segments cs ON c.segment_id = cs.id
            WHERE u.id = ? AND c.vendor_id = ?
        ", [$customerId, $userId]);
    }

    private function getCustomerOrders($customerId, $userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT o.*
            FROM orders o
            WHERE o.user_id = ? AND o.vendor_id = ?
            ORDER BY o.created_at DESC
            LIMIT 10
        ", [$customerId, $userId]);
    }

    private function getCustomerTickets($customerId, $userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT st.*
            FROM support_tickets st
            WHERE st.customer_id = ? AND st.vendor_id = ?
            ORDER BY st.created_at DESC
            LIMIT 5
        ", [$customerId, $userId]);
    }

    private function getCustomerFeedback($customerId, $userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT cf.*
            FROM customer_feedback cf
            WHERE cf.customer_id = ? AND cf.vendor_id = ?
            ORDER BY cf.created_at DESC
            LIMIT 5
        ", [$customerId, $userId]);
    }

    private function getAllFeedback($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT cf.*, u.name as customer_name, u.email as customer_email
            FROM customer_feedback cf
            JOIN users u ON cf.customer_id = u.id
            WHERE cf.vendor_id = ?
            ORDER BY cf.created_at DESC
        ", [$userId]);
    }

    private function getFeedbackStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                rating,
                COUNT(*) as count,
                AVG(rating) as avg_rating
            FROM customer_feedback 
            WHERE vendor_id = ?
            GROUP BY rating
            ORDER BY rating DESC
        ", [$userId]);
    }

    private function getFeedbackCategories()
    {
        return [
            'product_quality' => 'Ürün Kalitesi',
            'shipping' => 'Kargo',
            'customer_service' => 'Müşteri Hizmetleri',
            'website' => 'Website',
            'pricing' => 'Fiyatlandırma',
            'general' => 'Genel'
        ];
    }

    private function getActiveChats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT lc.*, u.name as customer_name
            FROM live_chats lc
            JOIN users u ON lc.customer_id = u.id
            WHERE lc.vendor_id = ? AND lc.status = 'active'
            ORDER BY lc.last_activity DESC
        ", [$userId]);
    }

    private function getChatStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                status,
                COUNT(*) as count,
                AVG(CASE 
                    WHEN status = 'closed' AND closed_at IS NOT NULL 
                    THEN julianday(closed_at) - julianday(created_at) 
                    ELSE NULL 
                END) as avg_duration
            FROM live_chats 
            WHERE vendor_id = ?
            GROUP BY status
        ", [$userId]);
    }

    private function getChatSettings($userId)
    {
        $db = Database::getInstance();
        return $db->fetch("
            SELECT * FROM chat_settings 
            WHERE vendor_id = ?
        ", [$userId]) ?: [
            'auto_greeting' => 1,
            'business_hours' => '09:00-18:00',
            'timezone' => 'Europe/Istanbul',
            'welcome_message' => 'Merhaba! Size nasıl yardımcı olabilirim?',
            'offline_message' => 'Şu anda çevrimdışıyız. Mesajınızı bırakabilirsiniz.'
        ];
    }

    private function getQuickReplies($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM quick_replies 
            WHERE vendor_id = ?
            ORDER BY category, name
        ", [$userId]);
    }

    private function getAutomationRules($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM crm_automation_rules 
            WHERE vendor_id = ?
            ORDER BY created_at DESC
        ", [$userId]);
    }

    private function getEmailTemplates($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM email_templates 
            WHERE vendor_id = ?
            ORDER BY category, name
        ", [$userId]);
    }

    private function getAutomationStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                'Active Rules' as metric,
                COUNT(*) as value
            FROM crm_automation_rules 
            WHERE vendor_id = ? AND is_active = 1
            UNION ALL
            SELECT 
                'Executions Today' as metric,
                COUNT(*) as value
            FROM automation_log 
            WHERE vendor_id = ? AND DATE(created_at) = DATE('now')
        ", [$userId, $userId]);
    }

    private function getCRMStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                'Total Interactions' as metric,
                (SELECT COUNT(*) FROM support_tickets WHERE vendor_id = ?) + 
                (SELECT COUNT(*) FROM live_chats WHERE vendor_id = ?) + 
                (SELECT COUNT(*) FROM customer_feedback WHERE vendor_id = ?) as value
            UNION ALL
            SELECT 
                'Response Time (hours)' as metric,
                AVG(CASE 
                    WHEN status = 'closed' 
                    THEN julianday(closed_at) - julianday(created_at) * 24
                    ELSE NULL 
                END) as value
            FROM support_tickets 
            WHERE vendor_id = ?
        ", [$userId, $userId, $userId, $userId]);
    }

    private function getSupportMetrics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                'Resolution Rate' as metric,
                ROUND(
                    (SELECT COUNT(*) FROM support_tickets WHERE vendor_id = ? AND status = 'closed') * 100.0 / 
                    (SELECT COUNT(*) FROM support_tickets WHERE vendor_id = ?), 2
                ) as value
            UNION ALL
            SELECT 
                'Avg Resolution Time' as metric,
                AVG(CASE 
                    WHEN status = 'closed' 
                    THEN julianday(closed_at) - julianday(created_at) * 24
                    ELSE NULL 
                END) as value
            FROM support_tickets 
            WHERE vendor_id = ?
        ", [$userId, $userId, $userId]);
    }

    private function getCustomerMetrics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                'Customer Satisfaction' as metric,
                AVG(rating) as value
            FROM customer_feedback 
            WHERE vendor_id = ?
            UNION ALL
            SELECT 
                'Repeat Purchase Rate' as metric,
                ROUND(
                    (SELECT COUNT(*) FROM customers WHERE vendor_id = ? AND total_orders > 1) * 100.0 / 
                    (SELECT COUNT(*) FROM customers WHERE vendor_id = ?), 2
                ) as value
        ", [$userId, $userId, $userId]);
    }

    private function getFeedbackMetrics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                category,
                COUNT(*) as count,
                AVG(rating) as avg_rating
            FROM customer_feedback 
            WHERE vendor_id = ?
            GROUP BY category
            ORDER BY count DESC
        ", [$userId]);
    }

    // Bulk Message Methods
    public function bulkMessage()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $customers = $this->getCustomers($userId);
            $segments = $this->getCustomerSegments($userId);
            $templates = $this->getMessageTemplates();
        } catch (\Exception $e) {
            $customers = [];
            $segments = [
                ['id' => 1, 'name' => 'Tüm Müşteriler', 'count' => 0],
                ['id' => 2, 'name' => 'Aktif Müşteriler', 'count' => 0],
                ['id' => 3, 'name' => 'VIP Müşteriler', 'count' => 0],
                ['id' => 4, 'name' => 'Yeni Müşteriler', 'count' => 0]
            ];
            $templates = $this->getDefaultMessageTemplates();
        }
        
        $this->render('vendor/crm-bulk-message', [
            'title' => 'Toplu Mesaj Gönderimi',
            'vendor' => $vendor,
            'customers' => $customers,
            'segments' => $segments,
            'templates' => $templates
        ]);
    }

    public function sendBulkMessage()
    {
        $userId = Auth::id();
        
        $segment = $_POST['segment'] ?? 'all';
        $subject = $_POST['subject'] ?? '';
        $message = $_POST['message'] ?? '';
        $scheduleDate = $_POST['schedule_date'] ?? null;
        
        // In real implementation, this would queue the messages
        $this->flash('success', 'Toplu mesaj gönderildi veya zamanlandı.');
        $this->redirect('/vendor/crm/bulk-message');
    }
    
    private function getDefaultMessageTemplates()
    {
        return [
            [
                'id' => 1,
                'name' => 'Hoş Geldiniz Mesajı',
                'subject' => 'Mağazamıza Hoş Geldiniz!',
                'content' => 'Merhaba {customer_name},\n\nMağazamıza hoş geldiniz! Size özel fırsatlarımızdan haberdar olmak için bizi takip etmeye devam edin.'
            ],
            [
                'id' => 2,
                'name' => 'Kampanya Duyurusu',
                'subject' => 'Özel İndirim Fırsatı!',
                'content' => 'Merhaba {customer_name},\n\nSadece sizin için %20 indirim! Kod: SPECIAL20'
            ],
            [
                'id' => 3,
                'name' => 'Teşekkür Mesajı',
                'subject' => 'Siparişiniz İçin Teşekkürler',
                'content' => 'Merhaba {customer_name},\n\nSiparişiniz için teşekkür ederiz. En kısa sürede kargoya verilecektir.'
            ]
        ];
    }
    
    private function getMessageTemplates()
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT * FROM message_templates 
                WHERE vendor_id = ? OR vendor_id IS NULL
                ORDER BY name
            ", [Auth::id()]);
        } catch (\Exception $e) {
            return $this->getDefaultMessageTemplates();
        }
    }
}
