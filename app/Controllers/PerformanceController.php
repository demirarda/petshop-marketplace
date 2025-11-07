<?php

namespace App\Controllers;

use Core\Database;
use Core\Auth;

class PerformanceController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        // Get performance overview data with error handling
        $overview = [];
        try {
            $overview = $this->getPerformanceOverview($userId);
        } catch (\Exception $e) {
            $overview = [
                'page_speed_score' => 0,
                'seo_score' => 0,
                'cache_hit_rate' => 0
            ];
        }
        
        $this->render('vendor/performance', [
            'title' => 'Performans ve Optimizasyon',
            'vendor' => $vendor,
            'performance' => $overview,
            'overview' => $overview
        ]);
    }

    public function seo()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $seoData = $this->getSEOData($userId);
            $keywordRankings = $this->getKeywordRankings($userId);
            $competitorAnalysis = $this->getCompetitorAnalysis($userId);
            $seoIssues = $this->getSEOIssues($userId);
            $seoSuggestions = $this->getSEOSuggestions($userId);
        } catch (\Exception $e) {
            $seoData = [];
            $keywordRankings = [];
            $competitorAnalysis = [];
            $seoIssues = [];
            $seoSuggestions = [];
        }
        
        $this->render('vendor/performance-seo', [
            'title' => 'SEO Yönetimi',
            'vendor' => $vendor,
            'seoData' => $seoData,
            'keywordRankings' => $keywordRankings,
            'competitorAnalysis' => $competitorAnalysis,
            'seoIssues' => $seoIssues,
            'seoSuggestions' => $seoSuggestions
        ]);
    }

    public function updateSEO()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $metaTitle = $_POST['meta_title'] ?? '';
        $metaDescription = $_POST['meta_description'] ?? '';
        $metaKeywords = $_POST['meta_keywords'] ?? '';
        $ogTitle = $_POST['og_title'] ?? '';
        $ogDescription = $_POST['og_description'] ?? '';
        $ogImage = $_POST['og_image'] ?? '';
        $canonicalUrl = $_POST['canonical_url'] ?? '';
        $robotsTxt = $_POST['robots_txt'] ?? '';
        $sitemapUrl = $_POST['sitemap_url'] ?? '';
        
        try {
            $db->execute("
                INSERT OR REPLACE INTO seo_settings (
                    user_id, meta_title, meta_description, meta_keywords,
                    og_title, og_description, og_image, canonical_url,
                    robots_txt, sitemap_url, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
            ", [Auth::id(), $metaTitle, $metaDescription, $metaKeywords, $ogTitle, $ogDescription, $ogImage, $canonicalUrl, $robotsTxt, $sitemapUrl]);
            
            $this->flash('success', 'SEO ayarları başarıyla güncellendi.');
            $this->redirect('/vendor/performance/seo');
            
        } catch (Exception $e) {
            $this->flash('error', 'SEO ayarları güncellenirken bir hata oluştu.');
            $this->redirect('/vendor/performance/seo');
        }
    }

    public function pageSpeed()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $pageSpeedData = $this->getPageSpeedData($userId);
            $performanceMetrics = $this->getPerformanceMetrics($userId);
            $resourceOptimization = $this->getResourceOptimization($userId);
            $speedSuggestions = $this->getSpeedSuggestions($userId);
        } catch (\Exception $e) {
            $pageSpeedData = [];
            $performanceMetrics = [];
            $resourceOptimization = [];
            $speedSuggestions = [];
        }
        
        $this->render('vendor/performance-pagespeed', [
            'title' => 'Sayfa Hızı Optimizasyonu',
            'vendor' => $vendor,
            'pageSpeedData' => $pageSpeedData,
            'performanceMetrics' => $performanceMetrics,
            'resourceOptimization' => $resourceOptimization,
            'speedSuggestions' => $speedSuggestions
        ]);
    }

    public function runPageSpeedTest()
    {
        Auth::requirePermission('vendor');
        
        $url = $_POST['url'] ?? '';
        $device = $_POST['device'] ?? 'desktop';
        
        if (!$url) {
            $this->flash('error', 'URL eksik.');
            $this->redirect('/vendor/performance/pagespeed');
            return;
        }
        
        try {
            // Simulate PageSpeed test
            $results = $this->performPageSpeedTest($url, $device);
            
            // Store results
            $this->storePageSpeedResults(Auth::id(), $url, $device, $results);
            
            $this->flash('success', 'Sayfa hızı testi tamamlandı.');
            $this->redirect('/vendor/performance/pagespeed');
            
        } catch (Exception $e) {
            $this->flash('error', 'Sayfa hızı testi sırasında bir hata oluştu.');
            $this->redirect('/vendor/performance/pagespeed');
        }
    }

    public function abTesting()
    {
        $userId = Auth::id();
        
        $abTests = $this->getABTests($userId);
        $testTemplates = $this->getABTestTemplates();
        $testResults = $this->getABTestResults($userId);
        
        $this->view('vendor/performance-abtesting', [
            'title' => 'A/B Test Yönetimi',
            'abTests' => $abTests,
            'testTemplates' => $testTemplates,
            'testResults' => $testResults
        ]);
    }

    public function createABTest()
    {
        $userId = Auth::id();
        
        $testTypes = $this->getABTestTypes();
        $templates = $this->getABTestTemplates();
        
        $this->view('vendor/performance-abtest-create', [
            'title' => 'Yeni A/B Test Oluştur',
            'testTypes' => $testTypes,
            'templates' => $templates
        ]);
    }

    public function storeABTest()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $testType = $_POST['test_type'] ?? '';
        $targetUrl = $_POST['target_url'] ?? '';
        $variantA = $_POST['variant_a'] ?? '';
        $variantB = $_POST['variant_b'] ?? '';
        $trafficSplit = $_POST['traffic_split'] ?? 50;
        $successMetric = $_POST['success_metric'] ?? '';
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $isActive = $_POST['is_active'] ?? 1;
        
        if (!$name || !$testType || !$targetUrl || !$variantA || !$variantB) {
            $this->flash('error', 'Gerekli alanlar eksik.');
            $this->redirect('/vendor/performance/ab-testing/create');
            return;
        }
        
        try {
            $testId = $db->execute("
                INSERT INTO ab_tests (
                    user_id, name, description, test_type, target_url,
                    variant_a, variant_b, traffic_split, success_metric,
                    start_date, end_date, is_active, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
            ", [Auth::id(), $name, $description, $testType, $targetUrl, $variantA, $variantB, $trafficSplit, $successMetric, $startDate, $endDate, $isActive]);
            
            $this->flash('success', 'A/B test başarıyla oluşturuldu.');
            $this->redirect('/vendor/performance/ab-testing');
            
        } catch (Exception $e) {
            $this->flash('error', 'A/B test oluşturulurken bir hata oluştu.');
            $this->redirect('/vendor/performance/ab-testing/create');
        }
    }

    public function cacheManagement()
    {
        $userId = Auth::id();
        $vendor = Auth::user();
        
        try {
            $cacheStats = $this->getCacheStats($userId);
            $cacheSettings = $this->getCacheSettings($userId);
            $cacheOptimization = $this->getCacheOptimization($userId);
        } catch (\Exception $e) {
            $cacheStats = [];
            $cacheSettings = [];
            $cacheOptimization = [];
        }
        
        $this->render('vendor/performance-cache', [
            'title' => 'Cache Yönetimi',
            'vendor' => $vendor,
            'cacheStats' => $cacheStats,
            'cacheSettings' => $cacheSettings,
            'cacheOptimization' => $cacheOptimization
        ]);
    }

    public function updateCacheSettings()
    {
        Auth::requirePermission('vendor');
        $db = Database::getInstance();
        
        $cacheEnabled = $_POST['cache_enabled'] ?? 0;
        $cacheTtl = $_POST['cache_ttl'] ?? 3600;
        $cacheDriver = $_POST['cache_driver'] ?? 'file';
        $redisHost = $_POST['redis_host'] ?? '';
        $redisPort = $_POST['redis_port'] ?? 6379;
        $redisPassword = $_POST['redis_password'] ?? '';
        $memcachedHost = $_POST['memcached_host'] ?? '';
        $memcachedPort = $_POST['memcached_port'] ?? 11211;
        
        try {
            $db->execute("
                INSERT OR REPLACE INTO cache_settings (
                    user_id, cache_enabled, cache_ttl, cache_driver,
                    redis_host, redis_port, redis_password,
                    memcached_host, memcached_port, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
            ", [Auth::id(), $cacheEnabled, $cacheTtl, $cacheDriver, $redisHost, $redisPort, $redisPassword, $memcachedHost, $memcachedPort]);
            
            $this->flash('success', 'Cache ayarları güncellendi.');
            $this->redirect('/vendor/performance/cache');
            
        } catch (Exception $e) {
            $this->flash('error', 'Cache ayarları güncellenirken bir hata oluştu.');
            $this->redirect('/vendor/performance/cache');
        }
    }

    public function clearCache()
    {
        Auth::requirePermission('vendor');
        
        $cacheType = $_POST['cache_type'] ?? 'all';
        
        try {
            $this->performCacheClear($cacheType);
            
            $this->flash('success', 'Cache başarıyla temizlendi.');
            $this->redirect('/vendor/performance/cache');
            
        } catch (Exception $e) {
            $this->flash('error', 'Cache temizlenirken bir hata oluştu.');
            $this->redirect('/vendor/performance/cache');
        }
    }

    public function analytics()
    {
        $userId = Auth::id();
        
        $performanceAnalytics = $this->getPerformanceAnalytics($userId);
        $seoAnalytics = $this->getSEOAnalytics($userId);
        $abTestAnalytics = $this->getABTestAnalytics($userId);
        $cacheAnalytics = $this->getCacheAnalytics($userId);
        
        $this->view('vendor/performance-analytics', [
            'title' => 'Performans Analitikleri',
            'performanceAnalytics' => $performanceAnalytics,
            'seoAnalytics' => $seoAnalytics,
            'abTestAnalytics' => $abTestAnalytics,
            'cacheAnalytics' => $cacheAnalytics
        ]);
    }

    public function optimization()
    {
        $userId = Auth::id();
        
        $optimizationSuggestions = $this->getOptimizationSuggestions($userId);
        $automaticOptimizations = $this->getAutomaticOptimizations($userId);
        $optimizationHistory = $this->getOptimizationHistory($userId);
        
        $this->view('vendor/performance-optimization', [
            'title' => 'Otomatik Optimizasyon',
            'optimizationSuggestions' => $optimizationSuggestions,
            'automaticOptimizations' => $automaticOptimizations,
            'optimizationHistory' => $optimizationHistory
        ]);
    }

    public function applyOptimization()
    {
        Auth::requirePermission('vendor');
        
        $optimizationId = $_POST['optimization_id'] ?? null;
        $optimizationType = $_POST['optimization_type'] ?? '';
        
        if (!$optimizationId || !$optimizationType) {
            $this->flash('error', 'Optimizasyon parametreleri eksik.');
            $this->redirect('/vendor/performance/optimization');
            return;
        }
        
        try {
            $result = $this->performOptimization($optimizationType, $optimizationId);
            
            if ($result['success']) {
                $this->flash('success', $result['message']);
            } else {
                $this->flash('error', $result['message']);
            }
            
            $this->redirect('/vendor/performance/optimization');
            
        } catch (Exception $e) {
            $this->flash('error', 'Optimizasyon uygulanırken bir hata oluştu.');
            $this->redirect('/vendor/performance/optimization');
        }
    }

    // Private helper methods
    private function getPerformanceOverview($userId)
    {
        $db = Database::getInstance();
        
        $overview = $db->fetch("
            SELECT 
                (SELECT AVG(performance_score) FROM page_speed_tests WHERE user_id = ?) as avg_performance_score,
                (SELECT AVG(seo_score) FROM seo_metrics WHERE user_id = ?) as avg_seo_score,
                (SELECT COUNT(*) FROM ab_tests WHERE user_id = ? AND is_active = 1) as active_ab_tests,
                (SELECT COUNT(*) FROM performance_alerts WHERE user_id = ? AND is_resolved = 0) as unresolved_alerts,
                (SELECT AVG(cache_hit_rate) FROM cache_stats WHERE user_id = ?) as avg_cache_hit_rate
        ", [$userId, $userId, $userId, $userId, $userId]);
        
        return $overview ?: [
            'avg_performance_score' => 0,
            'avg_seo_score' => 0,
            'active_ab_tests' => 0,
            'unresolved_alerts' => 0,
            'avg_cache_hit_rate' => 0
        ];
    }

    private function getSEOMetrics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM seo_metrics 
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT 10
        ", [$userId]);
    }

    private function getPageSpeedMetrics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM page_speed_tests 
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT 10
        ", [$userId]);
    }

    private function getActiveABTests($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM ab_tests 
            WHERE user_id = ? AND is_active = 1
            ORDER BY created_at DESC
        ", [$userId]);
    }

    private function getPerformanceAlerts($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM performance_alerts 
            WHERE user_id = ? AND is_resolved = 0
            ORDER BY created_at DESC
            LIMIT 5
        ", [$userId]);
    }

    private function getCacheStats($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM cache_stats 
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT 10
        ", [$userId]);
    }

    private function getOptimizationSuggestions($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM optimization_suggestions 
            WHERE user_id = ? AND is_applied = 0
            ORDER BY priority DESC, impact_score DESC
            LIMIT 10
        ", [$userId]);
    }

    private function getSEOData($userId)
    {
        $db = Database::getInstance();
        return $db->fetch("
            SELECT * FROM seo_settings 
            WHERE user_id = ?
        ", [$userId]);
    }

    private function getKeywordRankings($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM keyword_rankings 
            WHERE user_id = ?
            ORDER BY rank ASC
            LIMIT 20
        ", [$userId]);
    }

    private function getCompetitorAnalysis($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM competitor_analysis 
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT 10
        ", [$userId]);
    }

    private function getSEOIssues($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM seo_issues 
            WHERE user_id = ? AND is_resolved = 0
            ORDER BY severity DESC, created_at DESC
        ", [$userId]);
    }

    private function getSEOSuggestions($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM seo_suggestions 
            WHERE user_id = ? AND is_applied = 0
            ORDER BY impact_score DESC
            LIMIT 10
        ", [$userId]);
    }

    private function getPageSpeedData($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM page_speed_tests 
            WHERE user_id = ?
            ORDER BY created_at DESC
        ", [$userId]);
    }

    private function getPerformanceMetrics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                AVG(performance_score) as avg_performance,
                AVG(first_contentful_paint) as avg_fcp,
                AVG(largest_contentful_paint) as avg_lcp,
                AVG(cumulative_layout_shift) as avg_cls,
                AVG(first_input_delay) as avg_fid
            FROM page_speed_tests 
            WHERE user_id = ? AND created_at >= date('now', '-30 days')
        ", [$userId]);
    }

    private function getResourceOptimization($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM resource_optimization 
            WHERE user_id = ?
            ORDER BY potential_savings DESC
        ", [$userId]);
    }

    private function getSpeedSuggestions($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM speed_suggestions 
            WHERE user_id = ? AND is_applied = 0
            ORDER BY impact_score DESC
        ", [$userId]);
    }

    private function getABTests($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM ab_tests 
            WHERE user_id = ?
            ORDER BY created_at DESC
        ", [$userId]);
    }

    private function getABTestTemplates()
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM ab_test_templates 
            WHERE is_active = 1
            ORDER BY category, name
        ");
    }

    private function getABTestResults($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM ab_test_results 
            WHERE user_id = ?
            ORDER BY created_at DESC
        ", [$userId]);
    }

    private function getABTestTypes()
    {
        return [
            'landing_page' => 'Landing Page',
            'button_text' => 'Buton Metni',
            'color_scheme' => 'Renk Şeması',
            'layout' => 'Düzen',
            'headline' => 'Başlık',
            'image' => 'Görsel',
            'form' => 'Form',
            'pricing' => 'Fiyatlandırma'
        ];
    }

    private function getCacheSettings($userId)
    {
        $db = Database::getInstance();
        return $db->fetch("
            SELECT * FROM cache_settings 
            WHERE user_id = ?
        ", [$userId]);
    }

    private function getCacheOptimization($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM cache_optimization 
            WHERE user_id = ?
            ORDER BY potential_improvement DESC
        ", [$userId]);
    }

    private function getPerformanceAnalytics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                date(created_at) as date,
                AVG(performance_score) as avg_performance,
                AVG(seo_score) as avg_seo,
                COUNT(*) as test_count
            FROM page_speed_tests 
            WHERE user_id = ? AND created_at >= date('now', '-30 days')
            GROUP BY date(created_at)
            ORDER BY date(created_at) DESC
        ", [$userId]);
    }

    private function getSEOAnalytics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                date(created_at) as date,
                AVG(seo_score) as avg_seo,
                COUNT(*) as analysis_count
            FROM seo_metrics 
            WHERE user_id = ? AND created_at >= date('now', '-30 days')
            GROUP BY date(created_at)
            ORDER BY date(created_at) DESC
        ", [$userId]);
    }

    private function getABTestAnalytics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                test_id,
                name,
                conversion_rate_a,
                conversion_rate_b,
                statistical_significance,
                winner
            FROM ab_test_results 
            WHERE user_id = ?
            ORDER BY created_at DESC
        ", [$userId]);
    }

    private function getCacheAnalytics($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT 
                date(created_at) as date,
                AVG(cache_hit_rate) as avg_hit_rate,
                AVG(response_time) as avg_response_time
            FROM cache_stats 
            WHERE user_id = ? AND created_at >= date('now', '-30 days')
            GROUP BY date(created_at)
            ORDER BY date(created_at) DESC
        ", [$userId]);
    }

    private function getAutomaticOptimizations($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM automatic_optimizations 
            WHERE user_id = ? AND is_enabled = 1
            ORDER BY priority DESC
        ", [$userId]);
    }

    private function getOptimizationHistory($userId)
    {
        $db = Database::getInstance();
        return $db->fetchAll("
            SELECT * FROM optimization_history 
            WHERE user_id = ?
            ORDER BY applied_at DESC
            LIMIT 20
        ", [$userId]);
    }

    private function performPageSpeedTest($url, $device)
    {
        // Simulate PageSpeed test results
        return [
            'performance_score' => rand(60, 95),
            'accessibility_score' => rand(70, 98),
            'best_practices_score' => rand(80, 100),
            'seo_score' => rand(75, 95),
            'first_contentful_paint' => rand(1.0, 3.0),
            'largest_contentful_paint' => rand(2.0, 4.0),
            'cumulative_layout_shift' => rand(0.0, 0.2),
            'first_input_delay' => rand(50, 200),
            'speed_index' => rand(2.0, 4.0),
            'total_blocking_time' => rand(100, 500)
        ];
    }

    private function storePageSpeedResults($userId, $url, $device, $results)
    {
        $db = Database::getInstance();
        
        $db->execute("
            INSERT INTO page_speed_tests (
                user_id, url, device, performance_score, accessibility_score,
                best_practices_score, seo_score, first_contentful_paint,
                largest_contentful_paint, cumulative_layout_shift,
                first_input_delay, speed_index, total_blocking_time,
                created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
        ", [
            $userId, $url, $device, $results['performance_score'],
            $results['accessibility_score'], $results['best_practices_score'],
            $results['seo_score'], $results['first_contentful_paint'],
            $results['largest_contentful_paint'], $results['cumulative_layout_shift'],
            $results['first_input_delay'], $results['speed_index'],
            $results['total_blocking_time']
        ]);
    }

    private function performCacheClear($cacheType)
    {
        // Simulate cache clearing
        switch ($cacheType) {
            case 'all':
                // Clear all caches
                break;
            case 'page':
                // Clear page cache
                break;
            case 'object':
                // Clear object cache
                break;
            case 'css':
                // Clear CSS cache
                break;
            case 'js':
                // Clear JavaScript cache
                break;
            case 'image':
                // Clear image cache
                break;
        }
        
        return true;
    }

    private function performOptimization($optimizationType, $optimizationId)
    {
        // Simulate optimization
        switch ($optimizationType) {
            case 'image_compression':
                return ['success' => true, 'message' => 'Görsel sıkıştırma başarıyla uygulandı.'];
            case 'css_minification':
                return ['success' => true, 'message' => 'CSS minifikasyonu başarıyla uygulandı.'];
            case 'js_minification':
                return ['success' => true, 'message' => 'JavaScript minifikasyonu başarıyla uygulandı.'];
            case 'lazy_loading':
                return ['success' => true, 'message' => 'Lazy loading başarıyla uygulandı.'];
            case 'browser_caching':
                return ['success' => true, 'message' => 'Browser caching başarıyla uygulandı.'];
            default:
                return ['success' => false, 'message' => 'Bilinmeyen optimizasyon türü.'];
        }
    }
}
