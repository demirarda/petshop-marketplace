<?php

namespace App\Controllers;

use Core\Database;

class SocialMediaController extends Controller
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

        // Get social media data
        $social = [
            'accounts' => $this->getSocialAccounts($user->id),
            'posts' => $this->getSocialPosts($user->id),
            'analytics' => $this->getSocialAnalytics($user->id),
            'scheduled' => $this->getScheduledPosts($user->id)
        ];

        $this->render('vendor/social-media', [
            'title' => 'Sosyal Medya Yönetimi',
            'vendor' => $vendor,
            'social' => $social
        ]);
    }

    public function connectAccount()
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

        $platform = $_GET['platform'] ?? '';

        // Validate platform
        $validPlatforms = ['instagram', 'facebook', 'twitter', 'tiktok', 'youtube'];
        if (!in_array($platform, $validPlatforms)) {
            $this->flash('error', 'Geçersiz platform.');
            $this->redirect('/vendor/social-media');
            return;
        }

        // Generate OAuth URL (simplified for demo)
        $oauthUrl = $this->generateOAuthUrl($platform, $user->id);

        $this->redirect($oauthUrl);
    }

    public function oauthCallback()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $platform = $_GET['platform'] ?? '';
        $code = $_GET['code'] ?? '';
        $state = $_GET['state'] ?? '';

        // Validate state parameter
        if ($state !== md5($user->id . $platform . 'secret_key')) {
            $this->flash('error', 'Güvenlik hatası.');
            $this->redirect('/vendor/social-media');
            return;
        }

        // Exchange code for access token (simplified)
        $accessToken = $this->exchangeCodeForToken($platform, $code);
        
        if (!$accessToken) {
            $this->flash('error', 'Hesap bağlantısı başarısız.');
            $this->redirect('/vendor/social-media');
            return;
        }

        // Get account info
        $accountInfo = $this->getAccountInfo($platform, $accessToken);
        
        if (!$accountInfo) {
            $this->flash('error', 'Hesap bilgileri alınamadı.');
            $this->redirect('/vendor/social-media');
            return;
        }

        // Save account to database
        $db = Database::getInstance();
        $result = $db->execute("
            INSERT OR REPLACE INTO social_accounts (
                vendor_id, platform, account_id, username, display_name,
                access_token, refresh_token, expires_at, is_active,
                created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, datetime('now'), datetime('now'))
        ", [
            $user->id,
            $platform,
            $accountInfo['id'],
            $accountInfo['username'],
            $accountInfo['display_name'],
            $accessToken,
            $accountInfo['refresh_token'] ?? null,
            $accountInfo['expires_at'] ?? null
        ]);

        if ($result) {
            $this->flash('success', ucfirst($platform) . ' hesabı başarıyla bağlandı.');
        } else {
            $this->flash('error', 'Hesap kaydedilirken bir hata oluştu.');
        }

        $this->redirect('/vendor/social-media');
    }

    public function createPost()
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

        $accounts = $this->getSocialAccounts($user->id);

        $this->render('vendor/create-social-post', [
            'title' => 'Sosyal Medya Gönderisi Oluştur',
            'vendor' => $vendor,
            'accounts' => $accounts
        ]);
    }

    public function storePost()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $data = $_POST;

        // Validate required fields
        if (empty($data['content']) || empty($data['platforms'])) {
            $this->flash('error', 'İçerik ve platform seçimi zorunludur.');
            $this->redirect('/vendor/social-media/posts/create');
            return;
        }

        $db = Database::getInstance();
        
        // Handle image upload
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $imagePath = $this->uploadImage($_FILES['image']);
            if (!$imagePath) {
                $this->flash('error', 'Resim yüklenirken bir hata oluştu.');
                $this->redirect('/vendor/social-media/posts/create');
                return;
            }
        }

        // Insert post
        $result = $db->execute("
            INSERT INTO social_posts (
                vendor_id, content, image_path, platforms, scheduled_at,
                status, created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, datetime('now'), datetime('now'))
        ", [
            $user->id,
            $data['content'],
            $imagePath,
            json_encode($data['platforms']),
            $data['scheduled_at'] ?? null,
            $data['scheduled_at'] ? 'scheduled' : 'draft'
        ]);

        if ($result) {
            $postId = $db->lastInsertId();

            // If not scheduled, publish immediately
            if (!$data['scheduled_at']) {
                $this->publishPostToPlatforms($postId, $data['platforms']);
            }

            $this->flash('success', 'Gönderi başarıyla oluşturuldu.');
            $this->redirect('/vendor/social-media');
        } else {
            $this->flash('error', 'Gönderi oluşturulurken bir hata oluştu.');
            $this->redirect('/vendor/social-media/posts/create');
        }
    }

    public function publishPost()
    {
        if (!$this->requireAuth() || !$this->requireVendor()) {
            return;
        }

        $user = \Core\Auth::user();
        $postId = $_POST['post_id'] ?? 0;

        // Verify post belongs to vendor
        $db = Database::getInstance();
        $post = $db->fetch("
            SELECT * FROM social_posts 
            WHERE id = ? AND vendor_id = ?
        ", [$postId, $user->id]);

        if (!$post) {
            $this->flash('error', 'Gönderi bulunamadı.');
            $this->redirect('/vendor/social-media');
            return;
        }

        $platforms = json_decode($post['platforms'], true);
        $success = $this->publishPostToPlatforms($postId, $platforms);

        if ($success) {
            // Update post status
            $db->execute("
                UPDATE social_posts 
                SET status = 'published', published_at = datetime('now')
                WHERE id = ?
            ", [$postId]);

            $this->flash('success', 'Gönderi başarıyla yayınlandı.');
        } else {
            $this->flash('error', 'Gönderi yayınlanırken bir hata oluştu.');
        }

        $this->redirect('/vendor/social-media');
    }

    public function analytics()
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

        $analytics = [
            'overview' => $this->getSocialAnalyticsOverview($user->id),
            'platform_stats' => $this->getPlatformStats($user->id),
            'post_performance' => $this->getPostPerformance($user->id),
            'engagement_trends' => $this->getEngagementTrends($user->id)
        ];

        $this->render('vendor/social-analytics', [
            'title' => 'Sosyal Medya Analitiği',
            'vendor' => $vendor,
            'analytics' => $analytics
        ]);
    }

    private function getSocialAccounts($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT * FROM social_accounts 
                WHERE vendor_id = ? AND is_active = 1
                ORDER BY platform, created_at DESC
            ", [$userId]);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getSocialPosts($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT * FROM social_posts 
                WHERE vendor_id = ?
                ORDER BY created_at DESC
                LIMIT 20
            ", [$userId]);
        } catch (\Exception $e) {
            // Return empty array if table doesn't exist or column is missing
            return [];
        }
    }

    private function getSocialAnalytics($userId)
    {
        $db = Database::getInstance();
        
        try {
            // Get basic stats
            $stats = $db->fetch("
                SELECT 
                    COUNT(*) as total_posts,
                    COUNT(CASE WHEN status = 'published' THEN 1 END) as published_posts,
                    COUNT(CASE WHEN status = 'scheduled' THEN 1 END) as scheduled_posts,
                    COUNT(CASE WHEN status = 'draft' THEN 1 END) as draft_posts,
                    AVG(engagement_rate) as avg_engagement,
                    SUM(total_reach) as total_reach,
                    SUM(total_engagement) as total_engagement
                FROM social_posts
                WHERE vendor_id = ?
            ", [$userId]);

            return $stats;
        } catch (\Exception $e) {
            return [
                'total_posts' => 0,
                'published_posts' => 0,
                'scheduled_posts' => 0,
                'draft_posts' => 0,
                'avg_engagement' => 0,
                'total_reach' => 0,
                'total_engagement' => 0
            ];
        }
    }

    private function getScheduledPosts($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT * FROM social_posts 
                WHERE vendor_id = ? AND status = 'scheduled'
                ORDER BY scheduled_at ASC
            ", [$userId]);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function generateOAuthUrl($platform, $userId)
    {
        // Simplified OAuth URL generation
        $baseUrls = [
            'instagram' => 'https://api.instagram.com/oauth/authorize',
            'facebook' => 'https://www.facebook.com/v18.0/dialog/oauth',
            'twitter' => 'https://twitter.com/i/oauth2/authorize',
            'tiktok' => 'https://www.tiktok.com/auth/authorize',
            'youtube' => 'https://accounts.google.com/oauth/authorize'
        ];

        $clientIds = [
            'instagram' => 'YOUR_INSTAGRAM_CLIENT_ID',
            'facebook' => 'YOUR_FACEBOOK_CLIENT_ID',
            'twitter' => 'YOUR_TWITTER_CLIENT_ID',
            'tiktok' => 'YOUR_TIKTOK_CLIENT_ID',
            'youtube' => 'YOUR_YOUTUBE_CLIENT_ID'
        ];

        $redirectUri = urlencode("http://localhost:8000/vendor/social-media/oauth/callback?platform={$platform}");
        $state = md5($userId . $platform . 'secret_key');
        $scope = $this->getPlatformScope($platform);

        $params = http_build_query([
            'client_id' => $clientIds[$platform] ?? 'demo_client_id',
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => $scope,
            'state' => $state
        ]);

        return $baseUrls[$platform] . '?' . $params;
    }

    private function getPlatformScope($platform)
    {
        $scopes = [
            'instagram' => 'user_profile,user_media',
            'facebook' => 'pages_manage_posts,pages_read_engagement',
            'twitter' => 'tweet.read,tweet.write',
            'tiktok' => 'user.info.basic,video.list',
            'youtube' => 'https://www.googleapis.com/auth/youtube'
        ];

        return $scopes[$platform] ?? '';
    }

    private function exchangeCodeForToken($platform, $code)
    {
        // Simplified token exchange
        // In real implementation, you would make API calls to exchange code for token
        return 'demo_access_token_' . $platform . '_' . time();
    }

    private function getAccountInfo($platform, $accessToken)
    {
        // Simplified account info retrieval
        // In real implementation, you would make API calls to get account info
        return [
            'id' => 'demo_' . $platform . '_' . time(),
            'username' => 'demo_' . $platform . '_user',
            'display_name' => 'Demo ' . ucfirst($platform) . ' Account',
            'refresh_token' => null,
            'expires_at' => date('Y-m-d H:i:s', strtotime('+60 days'))
        ];
    }

    private function uploadImage($file)
    {
        $uploadDir = '/Users/ardademir/Desktop/pt-yns/storage/uploads/social/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        $filepath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return 'storage/uploads/social/' . $filename;
        }

        return false;
    }

    private function publishPostToPlatforms($postId, $platforms)
    {
        $db = Database::getInstance();
        $post = $db->fetch("SELECT * FROM social_posts WHERE id = ?", [$postId]);
        
        if (!$post) {
            return false;
        }

        $success = true;
        foreach ($platforms as $platform) {
            // Simulate API call to publish post
            $apiSuccess = $this->publishToPlatform($platform, $post);
            
            if ($apiSuccess) {
                // Record successful publication
                $db->execute("
                    INSERT INTO social_post_publications (
                        post_id, platform, published_at, post_id_on_platform
                    ) VALUES (?, ?, datetime('now'), ?)
                ", [$postId, $platform, 'demo_post_id_' . time()]);
            } else {
                $success = false;
            }
        }

        return $success;
    }

    private function publishToPlatform($platform, $post)
    {
        // Simulate API call to platform
        // In real implementation, you would make actual API calls
        return true; // Always return true for demo
    }

    private function getSocialAnalyticsOverview($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetch("
                SELECT 
                    COUNT(DISTINCT sa.platform) as connected_platforms,
                    COUNT(sp.id) as total_posts,
                    COUNT(CASE WHEN sp.status = 'published' THEN 1 END) as published_posts,
                    SUM(sp.total_reach) as total_reach,
                    SUM(sp.total_engagement) as total_engagement,
                    AVG(sp.engagement_rate) as avg_engagement_rate
                FROM social_accounts sa
                LEFT JOIN social_posts sp ON sa.vendor_id = sp.vendor_id
                WHERE sa.vendor_id = ? AND sa.is_active = 1
            ", [$userId]);
        } catch (\Exception $e) {
            return [
                'connected_platforms' => 0,
                'total_posts' => 0,
                'published_posts' => 0,
                'total_reach' => 0,
                'total_engagement' => 0,
                'avg_engagement_rate' => 0
            ];
        }
    }

    private function getPlatformStats($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT 
                    sa.platform,
                    COUNT(sp.id) as post_count,
                    SUM(sp.total_reach) as total_reach,
                    SUM(sp.total_engagement) as total_engagement,
                    AVG(sp.engagement_rate) as avg_engagement_rate
                FROM social_accounts sa
                LEFT JOIN social_posts sp ON sa.vendor_id = sp.vendor_id
                WHERE sa.vendor_id = ? AND sa.is_active = 1
                GROUP BY sa.platform
            ", [$userId]);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getPostPerformance($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT 
                    id, content, platforms, total_reach, total_engagement,
                    engagement_rate, published_at
                FROM social_posts
                WHERE vendor_id = ? AND status = 'published'
                ORDER BY total_engagement DESC
                LIMIT 10
            ", [$userId]);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getEngagementTrends($userId)
    {
        $db = Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT 
                    DATE(published_at) as date,
                    SUM(total_reach) as daily_reach,
                    SUM(total_engagement) as daily_engagement,
                    AVG(engagement_rate) as avg_engagement_rate
                FROM social_posts
                WHERE vendor_id = ? AND status = 'published' 
                    AND published_at >= datetime('now', '-30 days')
                GROUP BY DATE(published_at)
                ORDER BY date ASC
            ", [$userId]);
        } catch (\Exception $e) {
            return [];
        }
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
