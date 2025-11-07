<?php

namespace App\Controllers;

use Core\Cache;
use App\Models\Product;
use App\Models\Category;
use App\Models\Vet;
use App\Models\LostPost;
use App\Models\BreedingPost;

class HomeController extends Controller
{
    public function index()
    {
        $db = \Core\Database::getInstance();
        $cache = Cache::getInstance();

        // Get featured products with cache
        $featuredProductsResults = $cache->remember(
            'homepage_featured_products',
            function() use ($db) {
                return $db->fetchAll(
                    "SELECT * FROM products WHERE is_featured = 1 AND is_active = 1 ORDER BY created_at DESC LIMIT 8",
                    [],
                    'homepage_featured_products',
                    1800 // 30 minutes cache
                );
            },
            1800
        );
        $featuredProducts = array_map(function($row) {
            return new Product($row);
        }, $featuredProductsResults);

        // Get recent products with cache
        $recentProductsResults = $cache->remember(
            'homepage_recent_products',
            function() use ($db) {
                return $db->fetchAll(
                    "SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT 8",
                    [],
                    'homepage_recent_products',
                    1800
                );
            },
            1800
        );
        $recentProducts = array_map(function($row) {
            return new Product($row);
        }, $recentProductsResults);

        // Get main categories with cache
        $mainCategoriesResults = $cache->remember(
            'homepage_main_categories',
            function() use ($db) {
                return $db->fetchAll(
                    "SELECT * FROM categories WHERE parent_id IS NULL AND is_active = 1 ORDER BY name LIMIT 6",
                    [],
                    'homepage_main_categories',
                    3600 // 1 hour cache - categories don't change often
                );
            },
            3600
        );
        $mainCategories = array_map(function($row) {
            return new Category($row);
        }, $mainCategoriesResults);

        // Get emergency vets with cache (aligned to vets table schema)
        $emergencyVetsResults = $cache->remember(
            'homepage_emergency_vets',
            function() use ($db) {
                return $db->fetchAll(
                    "SELECT * FROM vets WHERE is_emergency = 1 AND is_active = 1 ORDER BY clinic_name LIMIT 3",
                    [],
                    'homepage_emergency_vets',
                    1800
                );
            },
            1800
        );
        $emergencyVets = array_map(function($row) {
            return (object) $row;
        }, $emergencyVetsResults);

        // Get recent lost pets with cache
        $recentLostPetsResults = $cache->remember(
            'homepage_recent_lost_pets',
            function() use ($db) {
                return $db->fetchAll(
                    "SELECT * FROM lost_posts WHERE status = 'open' ORDER BY created_at DESC LIMIT 4",
                    [],
                    'homepage_recent_lost_pets',
                    900 // 15 minutes cache
                );
            },
            900
        );
        $recentLostPets = array_map(function($row) {
            return new LostPost($row);
        }, $recentLostPetsResults);

        // Get recent breeding posts with cache
        $recentBreedingPostsResults = $cache->remember(
            'homepage_recent_breeding_posts',
            function() use ($db) {
                return $db->fetchAll(
                    "SELECT * FROM breeding_posts WHERE status = 'active' ORDER BY created_at DESC LIMIT 4",
                    [],
                    'homepage_recent_breeding_posts',
                    900 // 15 minutes cache
                );
            },
            900
        );
        $recentBreedingPosts = array_map(function($row) {
            return new BreedingPost($row);
        }, $recentBreedingPostsResults);

        // Get trusted brands with cache
        $trustedBrandsResults = $cache->remember(
            'homepage_trusted_brands',
            function() use ($db) {
                return $db->fetchAll(
                    "SELECT * FROM brands WHERE is_active = 1 AND approval_status = 'approved' ORDER BY name LIMIT 8",
                    [],
                    'homepage_trusted_brands',
                    3600 // 1 hour cache - brands don't change often
                );
            },
            3600
        );
        $trustedBrands = array_map(function($row) {
            return (object) $row;
        }, $trustedBrandsResults);

        $data = [
            'featured_products' => $featuredProducts,
            'recent_products' => $recentProducts,
            'main_categories' => $mainCategories,
            'categories' => $mainCategories, // Alias for view compatibility
            'emergency_vets' => $emergencyVets,
            'recent_lost_pets' => $recentLostPets,
            'recent_breeding_posts' => $recentBreedingPosts,
            'trusted_brands' => $trustedBrands
        ];

        // Set layout variables
        $title = 'Ana Sayfa';
        $site_name = 'PetShop Marketplace';
        $site_description = 'Evcil hayvan sahipleri için pazar yeri';
        $user = \Core\Auth::user();
        
        // Extract data to variables for the view
        extract($data);
        
        // Render the home page view
        \Core\View::render('home/index', $data, [
            'title' => $title,
            'site_name' => $site_name,
            'site_description' => $site_description,
            'user' => $user
        ]);
    }
}
