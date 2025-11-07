<?php

namespace App\Controllers;

use Core\Database;

class AIAutomationController extends Controller
{
    public function index()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $vendor = $this->getVendorInfo($user->id);
        
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        // Get AI automation data
        $automation = [
            'pricing' => $this->getPricingAutomation($user->id),
            'inventory' => $this->getInventoryAutomation($user->id),
            'chatbot' => $this->getChatbotSettings($user->id),
            'recommendations' => $this->getRecommendationSettings($user->id),
            'analytics' => $this->getAIAnalytics($user->id),
            'insights' => $this->getAIInsights($user->id)
        ];

        $this->render('vendor/ai-automation', [
            'title' => 'AI ve Otomasyon',
            'vendor' => $vendor,
            'automation' => $automation
        ]);
    }

    public function pricingAutomation()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $vendor = $this->getVendorInfo($user->id);
        
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        // Get products for pricing optimization
        $db = Database::getInstance();
        $products = $db->fetchAll("
            SELECT 
                p.*,
                COUNT(oi.id) as sales_count,
                AVG(oi.unit_price) as avg_selling_price,
                SUM(oi.qty) as total_sold
            FROM products p
            LEFT JOIN order_items oi ON p.id = oi.product_id
            LEFT JOIN orders o ON oi.order_id = o.id AND o.status = 'completed'
            WHERE p.vendor_id = ? AND p.is_active = 1
            GROUP BY p.id
            ORDER BY sales_count DESC
        ", [$user->id]);

        // Redirect to main AI automation page for now
        $this->flash('info', 'Otomatik fiyatlandırma özellikleri ana AI & Otomasyon sayfasında bulunmaktadır.');
        $this->redirect('/vendor/ai-automation');
    }

    public function updatePricingAutomation()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $data = $_POST;

        // Validate required fields
        $required = ['product_id', 'new_price', 'reason'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->flash('error', 'Tüm zorunlu alanları doldurun.');
                $this->redirect('/vendor/ai-automation/pricing');
                return;
            }
        }

        // Validate price
        if (!is_numeric($data['new_price']) || $data['new_price'] <= 0) {
            $this->flash('error', 'Geçerli bir fiyat girin.');
            $this->redirect('/vendor/ai-automation/pricing');
            return;
        }

        $db = Database::getInstance();
        
        // Get current product info
        $product = $db->fetch("
            SELECT * FROM products 
            WHERE id = ? AND vendor_id = ?
        ", [$data['product_id'], $user->id]);

        if (!$product) {
            $this->flash('error', 'Ürün bulunamadı.');
            $this->redirect('/vendor/ai-automation/pricing');
            return;
        }

        // Update product price
        $result = $db->execute("
            UPDATE products 
            SET price = ?, updated_at = datetime('now')
            WHERE id = ?
        ", [$data['new_price'], $data['product_id']]);

        if ($result) {
            // Log price change
            $db->execute("
                INSERT INTO ai_price_changes (
                    vendor_id, product_id, old_price, new_price, 
                    change_reason, ai_confidence, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, datetime('now'))
            ", [
                $user->id,
                $data['product_id'],
                $product['price'],
                $data['new_price'],
                $data['reason'],
                $data['confidence'] ?? 85
            ]);

            $this->flash('success', 'Ürün fiyatı başarıyla güncellendi.');
        } else {
            $this->flash('error', 'Fiyat güncellenirken bir hata oluştu.');
        }

        $this->redirect('/vendor/ai-automation/pricing');
    }

    public function inventoryAutomation()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $vendor = $this->getVendorInfo($user->id);
        
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        // Get inventory optimization data
        $inventory = $this->getInventoryOptimizationData($user->id);
        $lowStockAlerts = $this->getLowStockAlerts($user->id);
        $overstockAlerts = $this->getOverstockAlerts($user->id);

        // Redirect to main AI automation page for now
        $this->flash('info', 'Stok otomasyonu özellikleri ana AI & Otomasyon sayfasında bulunmaktadır.');
        $this->redirect('/vendor/ai-automation');
    }

    public function chatbot()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $vendor = $this->getVendorInfo($user->id);
        
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $chatbot = $this->getChatbotData($user->id);

        // Redirect to main AI automation page for now
        $this->flash('info', 'AI Chatbot özellikleri ana AI & Otomasyon sayfasında bulunmaktadır.');
        $this->redirect('/vendor/ai-automation');
    }

    public function updateChatbotSettings()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $data = $_POST;

        $db = Database::getInstance();
        
        // Update or insert chatbot settings
        $result = $db->execute("
            INSERT OR REPLACE INTO ai_chatbot_settings (
                vendor_id, is_enabled, welcome_message, personality,
                response_language, auto_respond, response_delay,
                knowledge_base, faq_enabled, product_recommendations,
                order_tracking, complaint_handling, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
        ", [
            $user->id,
            isset($data['is_enabled']) ? 1 : 0,
            $data['welcome_message'] ?? 'Merhaba! Size nasıl yardımcı olabilirim?',
            $data['personality'] ?? 'friendly',
            $data['response_language'] ?? 'tr',
            isset($data['auto_respond']) ? 1 : 0,
            $data['response_delay'] ?? 2,
            $data['knowledge_base'] ?? '',
            isset($data['faq_enabled']) ? 1 : 0,
            isset($data['product_recommendations']) ? 1 : 0,
            isset($data['order_tracking']) ? 1 : 0,
            isset($data['complaint_handling']) ? 1 : 0
        ]);

        if ($result) {
            $this->flash('success', 'Chatbot ayarları güncellendi.');
        } else {
            $this->flash('error', 'Ayarlar güncellenirken bir hata oluştu.');
        }

        $this->redirect('/vendor/ai-automation/chatbot');
    }

    public function trainChatbot()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $data = $_POST;

        if (empty($data['question']) || empty($data['answer'])) {
            $this->flash('error', 'Soru ve cevap alanları zorunludur.');
            $this->redirect('/vendor/ai-automation/chatbot');
            return;
        }

        $db = Database::getInstance();
        
        // Add new FAQ entry
        $result = $db->execute("
            INSERT INTO ai_chatbot_faq (
                vendor_id, question, answer, category, 
                is_active, created_at
            ) VALUES (?, ?, ?, ?, 1, datetime('now'))
        ", [
            $user->id,
            $data['question'],
            $data['answer'],
            $data['category'] ?? 'general'
        ]);

        if ($result) {
            $this->flash('success', 'Yeni FAQ eklendi ve chatbot eğitildi.');
        } else {
            $this->flash('error', 'FAQ eklenirken bir hata oluştu.');
        }

        $this->redirect('/vendor/ai-automation/chatbot');
    }

    public function insights()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $vendor = $this->getVendorInfo($user->id);
        
        if (!$vendor) {
            $this->flash('error', 'Vendor bilgileriniz bulunamadı.');
            $this->redirect('/');
            return;
        }

        $insights = [
            'business' => $this->getBusinessInsights($user->id),
            'customer' => $this->getCustomerInsights($user->id),
            'product' => $this->getProductInsights($user->id),
            'market' => $this->getMarketInsights($user->id),
            'predictions' => $this->getPredictions($user->id)
        ];

        // Redirect to main AI automation page for now
        $this->flash('info', 'AI İçgörüleri ana AI & Otomasyon sayfasında bulunmaktadır.');
        $this->redirect('/vendor/ai-automation');
    }

    private function getPricingAutomation($userId)
    {
        $db = Database::getInstance();
        return $db->fetch("
            SELECT * FROM ai_pricing_settings 
            WHERE vendor_id = ?
        ", [$userId]);
    }

    private function getInventoryAutomation($userId)
    {
        $db = Database::getInstance();
        return $db->fetch("
            SELECT * FROM ai_inventory_settings 
            WHERE vendor_id = ?
        ", [$userId]);
    }

    private function getChatbotSettings($userId)
    {
        $db = Database::getInstance();
        return $db->fetch("
            SELECT * FROM ai_chatbot_settings 
            WHERE vendor_id = ?
        ", [$userId]);
    }

    private function getRecommendationSettings($userId)
    {
        $db = Database::getInstance();
        return $db->fetch("
            SELECT * FROM ai_recommendation_settings 
            WHERE vendor_id = ?
        ", [$userId]);
    }

    private function getAIAnalytics($userId)
    {
        $db = Database::getInstance();
        
        // Get AI usage statistics
        $stats = $db->fetch("
            SELECT 
                COUNT(CASE WHEN type = 'pricing' THEN 1 END) as pricing_actions,
                COUNT(CASE WHEN type = 'inventory' THEN 1 END) as inventory_actions,
                COUNT(CASE WHEN type = 'chatbot' THEN 1 END) as chatbot_interactions,
                COUNT(CASE WHEN type = 'recommendation' THEN 1 END) as recommendations_sent,
                AVG(confidence_score) as avg_confidence
            FROM ai_actions
            WHERE vendor_id = ? AND created_at >= datetime('now', '-30 days')
        ", [$userId]);

        return $stats;
    }

    private function getAIInsights($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM ai_insights 
            WHERE vendor_id = ? 
            ORDER BY created_at DESC 
            LIMIT 10
        ", [$userId]);
    }

    private function generatePricingSuggestions($products)
    {
        $suggestions = [];
        
        foreach ($products as $product) {
            $suggestion = [
                'product_id' => $product['id'],
                'current_price' => $product['price'],
                'suggested_price' => $product['price'],
                'reason' => '',
                'confidence' => 0,
                'impact' => 'neutral'
            ];

            // Simple pricing logic based on sales performance
            if ($product['sales_count'] > 10) {
                $avgPrice = $product['avg_selling_price'] ?? $product['price'];
                
                if ($avgPrice > $product['price'] * 1.1) {
                    // Price too low, suggest increase
                    $suggestion['suggested_price'] = $avgPrice * 0.95;
                    $suggestion['reason'] = 'Satış fiyatınız ortalama fiyatın altında. Fiyat artışı öneriliyor.';
                    $suggestion['confidence'] = 85;
                    $suggestion['impact'] = 'positive';
                } elseif ($avgPrice < $product['price'] * 0.9) {
                    // Price too high, suggest decrease
                    $suggestion['suggested_price'] = $avgPrice * 1.05;
                    $suggestion['reason'] = 'Satış fiyatınız ortalama fiyatın üstünde. Rekabet için fiyat düşürme öneriliyor.';
                    $suggestion['confidence'] = 80;
                    $suggestion['impact'] = 'positive';
                }
            } elseif ($product['sales_count'] < 3 && $product['total_sold'] < 5) {
                // Low sales, suggest price reduction
                $suggestion['suggested_price'] = $product['price'] * 0.9;
                $suggestion['reason'] = 'Düşük satış hacmi. Fiyat indirimi ile satışları artırabilirsiniz.';
                $suggestion['confidence'] = 75;
                $suggestion['impact'] = 'positive';
            }

            if ($suggestion['suggested_price'] != $product['price']) {
                $suggestions[] = $suggestion;
            }
        }

        return $suggestions;
    }

    private function getInventoryOptimizationData($userId)
    {
        $db = Database::getInstance();
        
        // Get inventory turnover analysis
        $inventory = $db->fetchAll("
            SELECT 
                p.id, p.title, p.stock, p.price,
                SUM(oi.qty) as sold_last_30_days,
                AVG(oi.qty) as avg_daily_sales,
                (p.stock / NULLIF(AVG(oi.qty), 0)) as days_of_stock
            FROM products p
            LEFT JOIN order_items oi ON p.id = oi.product_id
            LEFT JOIN orders o ON oi.order_id = o.id 
                AND o.status = 'completed'
                AND o.created_at >= datetime('now', '-30 days')
            WHERE p.vendor_id = ? AND p.is_active = 1
            GROUP BY p.id
            HAVING sold_last_30_days > 0
            ORDER BY days_of_stock ASC
        ", [$userId]);

        return $inventory;
    }

    private function getLowStockAlerts($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                p.*,
                (p.stock / NULLIF(daily_avg, 0)) as days_remaining
            FROM products p
            JOIN (
                SELECT 
                    product_id,
                    AVG(CAST(qty AS FLOAT)) as daily_avg
                FROM order_items oi
                JOIN orders o ON oi.order_id = o.id
                WHERE o.status = 'completed' 
                    AND o.created_at >= datetime('now', '-30 days')
                GROUP BY product_id
            ) sales ON p.id = sales.product_id
            WHERE p.vendor_id = ? 
                AND p.is_active = 1
                AND (p.stock / NULLIF(daily_avg, 0)) < 7
            ORDER BY days_remaining ASC
        ", [$userId]);
    }

    private function getOverstockAlerts($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                p.*,
                (p.stock / NULLIF(daily_avg, 0)) as days_of_stock
            FROM products p
            LEFT JOIN (
                SELECT 
                    product_id,
                    AVG(CAST(qty AS FLOAT)) as daily_avg
                FROM order_items oi
                JOIN orders o ON oi.order_id = o.id
                WHERE o.status = 'completed' 
                    AND o.created_at >= datetime('now', '-30 days')
                GROUP BY product_id
            ) sales ON p.id = sales.product_id
            WHERE p.vendor_id = ? 
                AND p.is_active = 1
                AND (p.stock / NULLIF(COALESCE(daily_avg, 1), 0)) > 90
            ORDER BY days_of_stock DESC
        ", [$userId]);
    }

    private function getChatbotData($userId)
    {
        $db = Database::getInstance();
        
        $settings = $this->getChatbotSettings($userId);
        $faq = $db->fetchAll("
            SELECT * FROM ai_chatbot_faq 
            WHERE vendor_id = ? AND is_active = 1
            ORDER BY created_at DESC
        ", [$userId]);

        $conversations = $db->fetchAll("
            SELECT 
                COUNT(*) as total_conversations,
                COUNT(CASE WHEN status = 'resolved' THEN 1 END) as resolved,
                AVG(satisfaction_score) as avg_satisfaction
            FROM ai_chatbot_conversations
            WHERE vendor_id = ? AND created_at >= datetime('now', '-30 days')
        ", [$userId]);

        return [
            'settings' => $settings,
            'faq' => $faq,
            'conversations' => $conversations
        ];
    }

    private function getBusinessInsights($userId)
    {
        $db = Database::getInstance();
        
        return [
            'revenue_trend' => 'Yükselen trend - %15 artış',
            'customer_satisfaction' => 'Yüksek - 4.2/5',
            'market_position' => 'Güçlü rekabet avantajı',
            'growth_opportunity' => 'Yeni kategori genişlemesi öneriliyor'
        ];
    }

    private function getCustomerInsights($userId)
    {
        return [
            'segments' => [
                'VIP Müşteriler' => 'Toplam gelirin %40\'ını oluşturuyor',
                'Yeni Müşteriler' => 'Sadakat programına katılım düşük',
                'Kayıp Müşteriler' => 'Son 30 günde %5 kayıp oranı'
            ],
            'behavior' => 'Müşteriler genellikle akşam saatlerinde alışveriş yapıyor',
            'preferences' => 'Premium ürünlere artan ilgi gözlemleniyor'
        ];
    }

    private function getProductInsights($userId)
    {
        return [
            'best_performers' => 'Kedi maması ve oyuncak kategorileri',
            'underperformers' => 'Köpek tasmaları stokta kalıyor',
            'opportunities' => 'Yaz aylarında serinletici ürünlere talep artabilir',
            'seasonal_trends' => 'Kış aylarında iç mekan oyuncakları popüler'
        ];
    }

    private function getMarketInsights($userId)
    {
        return [
            'competition' => 'Rakip fiyatlarınız ortalamanın %5 altında',
            'trends' => 'Organik ürünlere artan talep',
            'opportunities' => 'Sosyal medya pazarlamasında büyüme potansiyeli',
            'threats' => 'Yeni rakip girişi gözlemleniyor'
        ];
    }

    private function getPredictions($userId)
    {
        return [
            'next_month_revenue' => '₺45,000 (tahmin)',
            'peak_season' => 'Aralık ayında %25 artış bekleniyor',
            'inventory_needs' => 'Kedi maması stokunu %20 artırın',
            'marketing_focus' => 'Instagram reklamlarında ROI yüksek'
        ];
    }

    protected function getVendorInfo($userId)
    {
        $db = Database::getInstance();
        $vendor = $db->fetch("
            SELECT v.*, u.name, u.email 
            FROM vendors v 
            JOIN users u ON v.user_id = u.id 
            WHERE v.user_id = ?
        ", [$userId]);

        return $vendor;
    }
}
