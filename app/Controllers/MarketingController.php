<?php

namespace App\Controllers;

use Core\Database;

class MarketingController extends Controller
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

        // Get marketing data
        $marketing = [
            'promotions' => $this->getPromotions($user->id),
            'coupons' => $this->getCoupons($user->id),
            'loyalty' => $this->getLoyaltyData($user->id),
            'campaigns' => $this->getCampaigns($user->id),
            'stats' => $this->getMarketingStats($user->id)
        ];

        $this->render('vendor/marketing', [
            'title' => 'Pazarlama Araçları',
            'vendor' => $vendor,
            'marketing' => $marketing
        ]);
    }

    public function promotions()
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

        $promotions = $this->getPromotions($user->id);

        $this->render('vendor/promotions', [
            'title' => 'Promosyon Yönetimi',
            'vendor' => $vendor,
            'promotions' => $promotions
        ]);
    }

    public function createPromotion()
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

        // Get vendor's products for selection
        $db = Database::getInstance();
        $products = $db->fetchAll("
            SELECT id, title, price, stock
            FROM products 
            WHERE vendor_id = ? AND is_active = 1
            ORDER BY title
        ", [$user->id]);

        $this->render('vendor/create-promotion', [
            'title' => 'Yeni Promosyon Oluştur',
            'vendor' => $vendor,
            'products' => $products
        ]);
    }

    public function storePromotion()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $data = $_POST;

        // Validate required fields
        $required = ['name', 'type', 'discount_type', 'discount_value'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->flash('error', 'Tüm zorunlu alanları doldurun.');
                $this->redirect('/vendor/marketing/promotions/create');
                return;
            }
        }

        // Validate discount value
        if (!is_numeric($data['discount_value']) || $data['discount_value'] <= 0) {
            $this->flash('error', 'Geçerli bir indirim değeri girin.');
            $this->redirect('/vendor/marketing/promotions/create');
            return;
        }

        // Validate percentage discount
        if ($data['discount_type'] === 'percentage' && $data['discount_value'] > 100) {
            $this->flash('error', 'Yüzde indirimi 100\'den fazla olamaz.');
            $this->redirect('/vendor/marketing/promotions/create');
            return;
        }

        // Insert promotion
        $db = Database::getInstance();
        $result = $db->execute("
            INSERT INTO promotions (
                vendor_id, name, description, type, discount_type, discount_value,
                start_date, end_date, usage_limit, min_order_amount, 
                is_active, created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, datetime('now'), datetime('now'))
        ", [
            $user->id,
            $data['name'],
            $data['description'] ?? '',
            $data['type'],
            $data['discount_type'],
            $data['discount_value'],
            $data['start_date'] ?? date('Y-m-d H:i:s'),
            $data['end_date'] ?? null,
            $data['usage_limit'] ?? null,
            $data['min_order_amount'] ?? 0
        ]);

        if ($result) {
            $promotionId = $db->lastInsertId();

            // Add products to promotion if selected
            if (!empty($data['products'])) {
                foreach ($data['products'] as $productId) {
                    $db->execute("
                        INSERT INTO promotion_products (promotion_id, product_id)
                        VALUES (?, ?)
                    ", [$promotionId, $productId]);
                }
            }

            $this->flash('success', 'Promosyon başarıyla oluşturuldu.');
            $this->redirect('/vendor/marketing/promotions');
        } else {
            $this->flash('error', 'Promosyon oluşturulurken bir hata oluştu.');
            $this->redirect('/vendor/marketing/promotions/create');
        }
    }

    public function coupons()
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

        $coupons = $this->getCoupons($user->id);

        $this->render('vendor/coupons', [
            'title' => 'Kupon Yönetimi',
            'vendor' => $vendor,
            'coupons' => $coupons
        ]);
    }

    public function createCoupon()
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

        $this->render('vendor/create-coupon', [
            'title' => 'Yeni Kupon Oluştur',
            'vendor' => $vendor
        ]);
    }

    public function storeCoupon()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $data = $_POST;

        // Validate required fields
        $required = ['code', 'type', 'discount_value'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->flash('error', 'Tüm zorunlu alanları doldurun.');
                $this->redirect('/vendor/marketing/coupons/create');
                return;
            }
        }

        // Validate coupon code format
        if (!preg_match('/^[A-Z0-9_-]+$/', strtoupper($data['code']))) {
            $this->flash('error', 'Kupon kodu sadece büyük harf, rakam, tire ve alt çizgi içerebilir.');
            $this->redirect('/vendor/marketing/coupons/create');
            return;
        }

        // Check if coupon code already exists
        $db = Database::getInstance();
        $existing = $db->fetch("
            SELECT id FROM coupons 
            WHERE code = ? AND vendor_id = ?
        ", [strtoupper($data['code']), $user->id]);

        if ($existing) {
            $this->flash('error', 'Bu kupon kodu zaten kullanılıyor.');
            $this->redirect('/vendor/marketing/coupons/create');
            return;
        }

        // Validate discount value
        if (!is_numeric($data['discount_value']) || $data['discount_value'] <= 0) {
            $this->flash('error', 'Geçerli bir indirim değeri girin.');
            $this->redirect('/vendor/marketing/coupons/create');
            return;
        }

        // Validate percentage discount
        if ($data['type'] === 'percentage' && $data['discount_value'] > 100) {
            $this->flash('error', 'Yüzde indirimi 100\'den fazla olamaz.');
            $this->redirect('/vendor/marketing/coupons/create');
            return;
        }

        // Insert coupon
        $result = $db->execute("
            INSERT INTO coupons (
                vendor_id, code, description, type, discount_value,
                start_date, end_date, usage_limit, usage_count,
                min_order_amount, max_discount_amount, is_active, 
                created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?, 1, datetime('now'), datetime('now'))
        ", [
            $user->id,
            strtoupper($data['code']),
            $data['description'] ?? '',
            $data['type'],
            $data['discount_value'],
            $data['start_date'] ?? date('Y-m-d H:i:s'),
            $data['end_date'] ?? null,
            $data['usage_limit'] ?? null,
            $data['min_order_amount'] ?? 0,
            $data['max_discount_amount'] ?? null
        ]);

        if ($result) {
            $this->flash('success', 'Kupon başarıyla oluşturuldu.');
            $this->redirect('/vendor/marketing/coupons');
        } else {
            $this->flash('error', 'Kupon oluşturulurken bir hata oluştu.');
            $this->redirect('/vendor/marketing/coupons/create');
        }
    }

    public function loyalty()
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

        $loyalty = $this->getLoyaltyData($user->id);

        $this->render('vendor/loyalty', [
            'title' => 'Sadakat Programı',
            'vendor' => $vendor,
            'loyalty' => $loyalty
        ]);
    }

    public function updateLoyaltySettings()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $data = $_POST;

        // Validate required fields
        $required = ['points_per_purchase', 'points_per_currency'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || !is_numeric($data[$field]) || $data[$field] < 0) {
                $this->flash('error', 'Geçerli puan değerleri girin.');
                $this->redirect('/vendor/marketing/loyalty');
                return;
            }
        }

        $db = Database::getInstance();
        
        // Update or insert loyalty settings
        $result = $db->execute("
            INSERT OR REPLACE INTO loyalty_settings (
                vendor_id, is_enabled, points_per_purchase, points_per_currency,
                currency_per_point, welcome_bonus, birthday_bonus,
                tier_1_threshold, tier_1_discount, tier_1_name,
                tier_2_threshold, tier_2_discount, tier_2_name,
                tier_3_threshold, tier_3_discount, tier_3_name,
                updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
        ", [
            $user->id,
            isset($data['is_enabled']) ? 1 : 0,
            $data['points_per_purchase'],
            $data['points_per_currency'],
            $data['currency_per_point'] ?? 0.01,
            $data['welcome_bonus'] ?? 0,
            $data['birthday_bonus'] ?? 0,
            $data['tier_1_threshold'] ?? 100,
            $data['tier_1_discount'] ?? 5,
            $data['tier_1_name'] ?? 'Bronze',
            $data['tier_2_threshold'] ?? 500,
            $data['tier_2_discount'] ?? 10,
            $data['tier_2_name'] ?? 'Silver',
            $data['tier_3_threshold'] ?? 1000,
            $data['tier_3_discount'] ?? 15,
            $data['tier_3_name'] ?? 'Gold'
        ]);

        if ($result) {
            $this->flash('success', 'Sadakat programı ayarları güncellendi.');
        } else {
            $this->flash('error', 'Ayarlar güncellenirken bir hata oluştu.');
        }

        $this->redirect('/vendor/marketing/loyalty');
    }

    private function getPromotions($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                p.*,
                COUNT(pp.product_id) as product_count,
                COUNT(po.id) as usage_count
            FROM promotions p
            LEFT JOIN promotion_products pp ON p.id = pp.promotion_id
            LEFT JOIN promotion_orders po ON p.id = po.promotion_id
            WHERE p.vendor_id = ?
            GROUP BY p.id
            ORDER BY p.created_at DESC
        ", [$userId]);
    }

    private function getCoupons($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT 
                    c.*,
                    COUNT(co.id) as usage_count
                FROM coupons c
                LEFT JOIN coupon_orders co ON c.id = co.coupon_id
                WHERE c.vendor_id = ?
                GROUP BY c.id
                ORDER BY c.created_at DESC
            ", [$userId]);
        } catch (\Exception $e) {
            // Return empty array if table doesn't exist or column is missing
            return [];
        }
    }

    private function getLoyaltyData($userId)
    {
        $db = Database::getInstance();
        
        // Get loyalty settings
        $settings = $db->fetch("
            SELECT * FROM loyalty_settings WHERE vendor_id = ?
        ", [$userId]);

        // Get loyalty members
        $members = $db->fetchAll("
            SELECT 
                u.name, u.email, lp.points, lp.tier, lp.total_spent,
                lp.orders_count, lp.last_order_date
            FROM loyalty_points lp
            JOIN users u ON lp.user_id = u.id
            WHERE lp.vendor_id = ?
            ORDER BY lp.points DESC
            LIMIT 20
        ", [$userId]);

        // Get loyalty statistics
        $stats = $db->fetch("
            SELECT 
                COUNT(*) as total_members,
                AVG(points) as avg_points,
                SUM(points) as total_points_issued,
                COUNT(CASE WHEN tier = 'Gold' THEN 1 END) as gold_members,
                COUNT(CASE WHEN tier = 'Silver' THEN 1 END) as silver_members,
                COUNT(CASE WHEN tier = 'Bronze' THEN 1 END) as bronze_members
            FROM loyalty_points
            WHERE vendor_id = ?
        ", [$userId]);

        return [
            'settings' => $settings,
            'members' => $members,
            'stats' => $stats
        ];
    }

    private function getCampaigns($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                c.*,
                COUNT(cs.id) as subscribers_count
            FROM campaigns c
            LEFT JOIN campaign_subscribers cs ON c.id = cs.campaign_id
            WHERE c.vendor_id = ?
            GROUP BY c.id
            ORDER BY c.created_at DESC
        ", [$userId]);
    }

    private function getMarketingStats($userId)
    {
        $db = Database::getInstance();
        
        // Promotion stats
        try {
            $promotionStats = $db->fetch("
                SELECT 
                    COUNT(*) as total_promotions,
                    COUNT(CASE WHEN is_active = 1 THEN 1 END) as active_promotions,
                    COUNT(CASE WHEN end_date > datetime('now') THEN 1 END) as ongoing_promotions
                FROM promotions
                WHERE vendor_id = ?
            ", [$userId]);
        } catch (\Exception $e) {
            $promotionStats = [
                'total_promotions' => 0,
                'active_promotions' => 0,
                'ongoing_promotions' => 0
            ];
        }

        // Coupon stats
        try {
            $couponStats = $db->fetch("
                SELECT 
                    COUNT(*) as total_coupons,
                    COUNT(CASE WHEN is_active = 1 THEN 1 END) as active_coupons,
                    SUM(usage_count) as total_usage,
                    SUM(discount_value * usage_count) as total_discount_given
                FROM coupons
                WHERE vendor_id = ?
            ", [$userId]);
        } catch (\Exception $e) {
            $couponStats = [
                'total_coupons' => 0,
                'active_coupons' => 0,
                'total_usage' => 0,
                'total_discount_given' => 0
            ];
        }

        // Loyalty stats
        try {
            $loyaltyStats = $db->fetch("
                SELECT 
                    COUNT(*) as total_members,
                    SUM(points) as total_points,
                    AVG(points) as avg_points_per_member
                FROM loyalty_points
                WHERE vendor_id = ?
            ", [$userId]);
        } catch (\Exception $e) {
            $loyaltyStats = [
                'total_members' => 0,
                'total_points' => 0,
                'avg_points_per_member' => 0
            ];
        }

        return [
            'promotions' => $promotionStats,
            'coupons' => $couponStats,
            'loyalty' => $loyaltyStats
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

    // Email Campaign Methods
    public function emailCampaigns()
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

        $db = Database::getInstance();
        
        try {
            $campaigns = $db->fetchAll(
                "SELECT * FROM email_campaigns WHERE vendor_id = ? ORDER BY created_at DESC",
                [$user->id]
            );
        } catch (\Exception $e) {
            $campaigns = [];
        }

        $this->render('vendor/email-campaigns', [
            'title' => 'E-posta Kampanyaları',
            'vendor' => $vendor,
            'campaigns' => $campaigns
        ]);
    }

    public function createEmailCampaign()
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

        $this->render('vendor/create-email-campaign', [
            'title' => 'Yeni E-posta Kampanyası',
            'vendor' => $vendor
        ]);
    }

    public function storeEmailCampaign()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        
        $db = Database::getInstance();
        
        try {
            $db->execute(
                "INSERT INTO email_campaigns (vendor_id, name, subject, content, status, created_at) 
                 VALUES (?, ?, ?, ?, 'draft', datetime('now'))",
                [
                    $user->id,
                    $_POST['name'] ?? 'Yeni Kampanya',
                    $_POST['subject'] ?? '',
                    $_POST['content'] ?? ''
                ]
            );
            
            $this->flash('success', 'E-posta kampanyası oluşturuldu.');
        } catch (\Exception $e) {
            $this->flash('error', 'E-posta kampanyası oluşturulamadı.');
        }
        
        $this->redirect('/vendor/marketing/email-campaigns');
    }

    public function editEmailCampaign($id)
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

        $db = Database::getInstance();
        
        try {
            $campaign = $db->fetch(
                "SELECT * FROM email_campaigns WHERE id = ? AND vendor_id = ?",
                [$id, $user->id]
            );
            
            if (!$campaign) {
                $this->flash('error', 'Kampanya bulunamadı.');
                $this->redirect('/vendor/marketing/email-campaigns');
                return;
            }
        } catch (\Exception $e) {
            $this->flash('error', 'Bir hata oluştu.');
            $this->redirect('/vendor/marketing/email-campaigns');
            return;
        }

        $this->render('vendor/edit-email-campaign', [
            'title' => 'Kampanyayı Düzenle',
            'vendor' => $vendor,
            'campaign' => $campaign
        ]);
    }

    public function updateEmailCampaign($id)
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $db = Database::getInstance();
        
        try {
            $db->execute(
                "UPDATE email_campaigns 
                 SET name = ?, subject = ?, content = ?, updated_at = datetime('now')
                 WHERE id = ? AND vendor_id = ?",
                [
                    $_POST['name'] ?? '',
                    $_POST['subject'] ?? '',
                    $_POST['content'] ?? '',
                    $id,
                    $user->id
                ]
            );
            
            $this->flash('success', 'Kampanya güncellendi.');
        } catch (\Exception $e) {
            $this->flash('error', 'Kampanya güncellenemedi.');
        }
        
        $this->redirect('/vendor/marketing/email-campaigns');
    }

    public function deleteEmailCampaign($id)
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $db = Database::getInstance();
        
        try {
            $db->execute(
                "DELETE FROM email_campaigns WHERE id = ? AND vendor_id = ?",
                [$id, $user->id]
            );
            
            $this->flash('success', 'Kampanya silindi.');
        } catch (\Exception $e) {
            $this->flash('error', 'Kampanya silinemedi.');
        }
        
        $this->redirect('/vendor/marketing/email-campaigns');
    }
}
