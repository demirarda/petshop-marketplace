<?php

namespace Core;

/**
 * AI-Powered Recommendation Engine for V3 Features
 * Provides intelligent recommendations for products, vets, and breeding matches
 */
class RecommendationEngine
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
     * Get product recommendations for user
     */
    public function getProductRecommendations($userId, $limit = 10)
    {
        $cacheKey = "product_recommendations_{$userId}";
        
        return $this->cache->remember($cacheKey, function() use ($userId, $limit) {
            // Get user's purchase history
            $userPurchases = $this->getUserPurchaseHistory($userId);
            
            // Get user's view history
            $userViews = $this->getUserViewHistory($userId);
            
            // Get user's favorite categories
            $userCategories = $this->getUserFavoriteCategories($userId);
            
            // Collaborative filtering - users with similar purchases
            $similarUsers = $this->findSimilarUsers($userId, $userPurchases);
            
            // Content-based filtering - similar products
            $similarProducts = $this->findSimilarProducts($userPurchases, $userViews);
            
            // Popular products in user's categories
            $popularInCategories = $this->getPopularInUserCategories($userCategories);
            
            // Trending products
            $trendingProducts = $this->getTrendingProducts();
            
            // Combine and score recommendations
            $recommendations = $this->combineRecommendations([
                'collaborative' => $similarUsers,
                'content_based' => $similarProducts,
                'category_popular' => $popularInCategories,
                'trending' => $trendingProducts
            ], $userId);
            
            // Filter out already purchased/viewed products
            $recommendations = $this->filterUserHistory($recommendations, $userId);
            
            // Sort by score and return top recommendations
            usort($recommendations, function($a, $b) {
                return $b['score'] <=> $a['score'];
            });
            
            return array_slice($recommendations, 0, $limit);
        }, 1800); // 30 minutes cache
    }
    
    /**
     * Get vet recommendations for user
     */
    public function getVetRecommendations($userId, $userLocation = null, $limit = 5)
    {
        $cacheKey = "vet_recommendations_{$userId}_" . md5($userLocation ?? '');
        
        return $this->cache->remember($cacheKey, function() use ($userId, $userLocation, $limit) {
            $recommendations = [];
            
            // Location-based recommendations
            if ($userLocation) {
                $locationBased = $this->getNearbyVets($userLocation, $limit * 2);
                foreach ($locationBased as $vet) {
                    $recommendations[] = [
                        'vet' => $vet,
                        'score' => $this->calculateLocationScore($vet, $userLocation),
                        'reason' => 'location'
                    ];
                }
            }
            
            // Specialization-based recommendations
            $userPetTypes = $this->getUserPetTypes($userId);
            $specializationBased = $this->getVetsBySpecialization($userPetTypes);
            foreach ($specializationBased as $vet) {
                $recommendations[] = [
                    'vet' => $vet,
                    'score' => $this->calculateSpecializationScore($vet, $userPetTypes),
                    'reason' => 'specialization'
                ];
            }
            
            // Rating-based recommendations
            $topRatedVets = $this->getTopRatedVets($limit * 2);
            foreach ($topRatedVets as $vet) {
                $recommendations[] = [
                    'vet' => $vet,
                    'score' => $vet['average_rating'] ?? 0,
                    'reason' => 'rating'
                ];
            }
            
            // Emergency vets
            $emergencyVets = $this->getEmergencyVets($limit);
            foreach ($emergencyVets as $vet) {
                $recommendations[] = [
                    'vet' => $vet,
                    'score' => 10, // High priority for emergency
                    'reason' => 'emergency'
                ];
            }
            
            // Deduplicate and sort
            $recommendations = $this->deduplicateVets($recommendations);
            usort($recommendations, function($a, $b) {
                return $b['score'] <=> $a['score'];
            });
            
            return array_slice($recommendations, 0, $limit);
        }, 3600); // 1 hour cache
    }
    
    /**
     * Get breeding match recommendations
     */
    public function getBreedingRecommendations($breedingPostId, $limit = 10)
    {
        $cacheKey = "breeding_recommendations_{$breedingPostId}";
        
        return $this->cache->remember($cacheKey, function() use ($breedingPostId, $limit) {
            $post = $this->db->fetch(
                "SELECT * FROM breeding_posts WHERE id = ?",
                [$breedingPostId]
            );
            
            if (!$post) {
                return [];
            }
            
            $recommendations = [];
            
            // Same breed recommendations
            if (!empty($post['breed'])) {
                $sameBreed = $this->getBreedingPostsByBreed($post['breed'], $post['gender']);
                foreach ($sameBreed as $match) {
                    $recommendations[] = [
                        'post' => $match,
                        'score' => $this->calculateBreedingCompatibility($post, $match),
                        'reason' => 'same_breed'
                    ];
                }
            }
            
            // Compatible breed recommendations
            $compatibleBreeds = $this->getCompatibleBreeds($post['breed']);
            foreach ($compatibleBreeds as $breed) {
                $compatiblePosts = $this->getBreedingPostsByBreed($breed, $post['gender']);
                foreach ($compatiblePosts as $match) {
                    $recommendations[] = [
                        'post' => $match,
                        'score' => $this->calculateBreedingCompatibility($post, $match) * 0.8,
                        'reason' => 'compatible_breed'
                    ];
                }
            }
            
            // Location-based recommendations
            if (!empty($post['location'])) {
                $nearbyPosts = $this->getNearbyBreedingPosts($post['location'], $post['gender']);
                foreach ($nearbyPosts as $match) {
                    $recommendations[] = [
                        'post' => $match,
                        'score' => $this->calculateLocationCompatibility($post, $match),
                        'reason' => 'location'
                    ];
                }
            }
            
            // Age compatibility
            $ageCompatible = $this->getAgeCompatiblePosts($post);
            foreach ($ageCompatible as $match) {
                $recommendations[] = [
                    'post' => $match,
                    'score' => $this->calculateAgeCompatibility($post, $match),
                    'reason' => 'age_compatible'
                ];
            }
            
            // Deduplicate and sort
            $recommendations = $this->deduplicateBreedingPosts($recommendations);
            usort($recommendations, function($a, $b) {
                return $b['score'] <=> $a['score'];
            });
            
            return array_slice($recommendations, 0, $limit);
        }, 1800); // 30 minutes cache
    }
    
    /**
     * Get user purchase history
     */
    private function getUserPurchaseHistory($userId)
    {
        return $this->db->fetchAll(
            "SELECT p.*, oi.quantity, o.created_at 
             FROM order_items oi 
             JOIN orders o ON oi.order_id = o.id 
             JOIN products p ON oi.product_id = p.id 
             WHERE o.user_id = ? AND o.status = 'completed'
             ORDER BY o.created_at DESC",
            [$userId]
        );
    }
    
    /**
     * Get user view history
     */
    private function getUserViewHistory($userId)
    {
        return $this->db->fetchAll(
            "SELECT DISTINCT p.* 
             FROM analytics_page_views apv 
             JOIN products p ON apv.page LIKE CONCAT('%products/', p.id, '%')
             WHERE apv.user_id = ? 
             AND apv.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
             ORDER BY apv.created_at DESC",
            [$userId]
        );
    }
    
    /**
     * Get user's favorite categories
     */
    private function getUserFavoriteCategories($userId)
    {
        return $this->db->fetchAll(
            "SELECT c.*, COUNT(*) as frequency 
             FROM order_items oi 
             JOIN orders o ON oi.order_id = o.id 
             JOIN products p ON oi.product_id = p.id 
             JOIN categories c ON p.category_id = c.id 
             WHERE o.user_id = ? AND o.status = 'completed'
             GROUP BY c.id 
             ORDER BY frequency DESC",
            [$userId]
        );
    }
    
    /**
     * Find similar users based on purchase history
     */
    private function findSimilarUsers($userId, $userPurchases)
    {
        if (empty($userPurchases)) {
            return [];
        }
        
        $productIds = array_column($userPurchases, 'id');
        $placeholders = implode(',', array_fill(0, count($productIds), '?'));
        
        return $this->db->fetchAll(
            "SELECT DISTINCT p.*, COUNT(*) as similarity_score 
             FROM order_items oi 
             JOIN orders o ON oi.order_id = o.id 
             JOIN products p ON oi.product_id = p.id 
             WHERE o.user_id != ? 
             AND p.id IN ({$placeholders})
             AND o.status = 'completed'
             GROUP BY p.id 
             ORDER BY similarity_score DESC 
             LIMIT 20",
            array_merge([$userId], $productIds)
        );
    }
    
    /**
     * Find similar products based on categories and attributes
     */
    private function findSimilarProducts($userPurchases, $userViews)
    {
        $allProducts = array_merge($userPurchases, $userViews);
        $recommendations = [];
        
        foreach ($allProducts as $product) {
            $similar = $this->db->fetchAll(
                "SELECT * FROM products 
                 WHERE category_id = ? 
                 AND id != ? 
                 AND is_active = 1
                 ORDER BY created_at DESC 
                 LIMIT 5",
                [$product['category_id'], $product['id']]
            );
            
            $recommendations = array_merge($recommendations, $similar);
        }
        
        return $recommendations;
    }
    
    /**
     * Get popular products in user's favorite categories
     */
    private function getPopularInUserCategories($userCategories)
    {
        if (empty($userCategories)) {
            return [];
        }
        
        $categoryIds = array_column($userCategories, 'id');
        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
        
        return $this->db->fetchAll(
            "SELECT p.*, SUM(oi.quantity) as total_sold 
             FROM products p 
             JOIN order_items oi ON p.id = oi.product_id 
             JOIN orders o ON oi.order_id = o.id 
             WHERE p.category_id IN ({$placeholders}) 
             AND o.status = 'completed'
             AND p.is_active = 1
             GROUP BY p.id 
             ORDER BY total_sold DESC 
             LIMIT 20",
            $categoryIds
        );
    }
    
    /**
     * Get trending products
     */
    private function getTrendingProducts()
    {
        return $this->db->fetchAll(
            "SELECT p.*, COUNT(apv.id) as view_count 
             FROM products p 
             JOIN analytics_page_views apv ON apv.page LIKE CONCAT('%products/', p.id, '%')
             WHERE apv.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
             AND p.is_active = 1
             GROUP BY p.id 
             ORDER BY view_count DESC 
             LIMIT 20"
        );
    }
    
    /**
     * Combine different recommendation sources
     */
    private function combineRecommendations($sources, $userId)
    {
        $combined = [];
        $weights = [
            'collaborative' => 0.4,
            'content_based' => 0.3,
            'category_popular' => 0.2,
            'trending' => 0.1
        ];
        
        foreach ($sources as $source => $products) {
            foreach ($products as $product) {
                $productId = $product['id'] ?? $product['product_id'] ?? null;
                if (!$productId) continue;
                
                $score = isset($product['score']) ? $product['score'] : 1;
                $score *= $weights[$source] ?? 0.1;
                
                if (!isset($combined[$productId])) {
                    $combined[$productId] = [
                        'product' => $product,
                        'score' => 0,
                        'sources' => []
                    ];
                }
                
                $combined[$productId]['score'] += $score;
                $combined[$productId]['sources'][] = $source;
            }
        }
        
        return array_values($combined);
    }
    
    /**
     * Filter out products user already has
     */
    private function filterUserHistory($recommendations, $userId)
    {
        $userProductIds = $this->db->fetchAll(
            "SELECT DISTINCT p.id 
             FROM order_items oi 
             JOIN orders o ON oi.order_id = o.id 
             JOIN products p ON oi.product_id = p.id 
             WHERE o.user_id = ?",
            [$userId]
        );
        
        $userProductIds = array_column($userProductIds, 'id');
        
        return array_filter($recommendations, function($rec) use ($userProductIds) {
            $productId = $rec['product']['id'] ?? null;
            return $productId && !in_array($productId, $userProductIds);
        });
    }
    
    /**
     * Get nearby vets
     */
    private function getNearbyVets($userLocation, $limit)
    {
        // Simplified location search - in real implementation, use proper geolocation
        return $this->db->fetchAll(
            "SELECT * FROM vets 
             WHERE is_active = 1 
             AND location LIKE ? 
             ORDER BY clinic_name 
             LIMIT ?",
            ["%{$userLocation}%", $limit]
        );
    }
    
    /**
     * Get user's pet types
     */
    private function getUserPetTypes($userId)
    {
        return $this->db->fetchAll(
            "SELECT DISTINCT bp.pet_type 
             FROM breeding_posts bp 
             JOIN users u ON bp.user_id = u.id 
             WHERE u.id = ?",
            [$userId]
        );
    }
    
    /**
     * Get vets by specialization
     */
    private function getVetsBySpecialization($userPetTypes)
    {
        if (empty($userPetTypes)) {
            return [];
        }
        
        $petTypes = array_column($userPetTypes, 'pet_type');
        $conditions = [];
        
        foreach ($petTypes as $petType) {
            $conditions[] = "specializations LIKE ?";
        }
        
        $whereClause = implode(' OR ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT * FROM vets 
             WHERE is_active = 1 
             AND ({$whereClause})
             ORDER BY average_rating DESC",
            array_map(function($type) { return "%{$type}%"; }, $petTypes)
        );
    }
    
    /**
     * Get top rated vets
     */
    private function getTopRatedVets($limit)
    {
        return $this->db->fetchAll(
            "SELECT * FROM vets 
             WHERE is_active = 1 
             ORDER BY average_rating DESC 
             LIMIT ?",
            [$limit]
        );
    }
    
    /**
     * Get emergency vets
     */
    private function getEmergencyVets($limit)
    {
        return $this->db->fetchAll(
            "SELECT * FROM vets 
             WHERE is_active = 1 
             AND is_emergency = 1 
             ORDER BY average_rating DESC 
             LIMIT ?",
            [$limit]
        );
    }
    
    /**
     * Calculate location score for vet
     */
    private function calculateLocationScore($vet, $userLocation)
    {
        // Simplified scoring - in real implementation, use distance calculation
        $vetLocation = $vet['location'] ?? '';
        if (empty($vetLocation) || empty($userLocation)) {
            return 0.5;
        }
        
        $similarity = similar_text(strtolower($vetLocation), strtolower($userLocation), $percent);
        return $percent / 100;
    }
    
    /**
     * Calculate specialization score
     */
    private function calculateSpecializationScore($vet, $userPetTypes)
    {
        if (empty($userPetTypes) || empty($vet['specializations'])) {
            return 0.5;
        }
        
        $score = 0;
        $vetSpecializations = explode(',', $vet['specializations']);
        
        foreach ($userPetTypes as $petType) {
            foreach ($vetSpecializations as $specialization) {
                if (stripos($specialization, $petType['pet_type']) !== false) {
                    $score += 1;
                }
            }
        }
        
        return min($score / count($userPetTypes), 1);
    }
    
    /**
     * Deduplicate vet recommendations
     */
    private function deduplicateVets($recommendations)
    {
        $seen = [];
        $deduplicated = [];
        
        foreach ($recommendations as $rec) {
            $vetId = $rec['vet']['id'];
            if (!isset($seen[$vetId])) {
                $seen[$vetId] = true;
                $deduplicated[] = $rec;
            } else {
                // Merge scores for duplicate vets
                $existing = array_search($vetId, array_column($deduplicated, 'vet'));
                if ($existing !== false) {
                    $deduplicated[$existing]['score'] = max(
                        $deduplicated[$existing]['score'], 
                        $rec['score']
                    );
                }
            }
        }
        
        return $deduplicated;
    }
    
    /**
     * Get breeding posts by breed and gender
     */
    private function getBreedingPostsByBreed($breed, $gender)
    {
        return $this->db->fetchAll(
            "SELECT * FROM breeding_posts 
             WHERE breed = ? 
             AND gender != ? 
             AND status = 'active' 
             ORDER BY created_at DESC 
             LIMIT 20",
            [$breed, $gender]
        );
    }
    
    /**
     * Get compatible breeds
     */
    private function getCompatibleBreeds($breed)
    {
        // Simplified breed compatibility - in real implementation, use breed database
        $compatibility = [
            'Golden Retriever' => ['Labrador', 'Border Collie'],
            'Labrador' => ['Golden Retriever', 'Border Collie'],
            'Border Collie' => ['Golden Retriever', 'Labrador'],
            'Persian' => ['Maine Coon', 'British Shorthair'],
            'Maine Coon' => ['Persian', 'British Shorthair'],
            'British Shorthair' => ['Persian', 'Maine Coon']
        ];
        
        return $compatibility[$breed] ?? [];
    }
    
    /**
     * Calculate breeding compatibility score
     */
    private function calculateBreedingCompatibility($post1, $post2)
    {
        $score = 0;
        
        // Age compatibility (prefer similar ages)
        $ageDiff = abs(($post1['age_months'] ?? 0) - ($post2['age_months'] ?? 0));
        if ($ageDiff <= 12) {
            $score += 0.4;
        } elseif ($ageDiff <= 24) {
            $score += 0.2;
        }
        
        // Location compatibility
        if (!empty($post1['location']) && !empty($post2['location'])) {
            if (strtolower($post1['location']) === strtolower($post2['location'])) {
                $score += 0.3;
            }
        }
        
        // Health and verification
        if ($post1['is_verified'] && $post2['is_verified']) {
            $score += 0.2;
        }
        
        // Weight compatibility
        if (!empty($post1['weight']) && !empty($post2['weight'])) {
            $weightDiff = abs($post1['weight'] - $post2['weight']);
            if ($weightDiff <= 5) {
                $score += 0.1;
            }
        }
        
        return min($score, 1);
    }
    
    /**
     * Get nearby breeding posts
     */
    private function getNearbyBreedingPosts($location, $gender)
    {
        return $this->db->fetchAll(
            "SELECT * FROM breeding_posts 
             WHERE gender != ? 
             AND status = 'active' 
             AND location LIKE ? 
             ORDER BY created_at DESC 
             LIMIT 20",
            [$gender, "%{$location}%"]
        );
    }
    
    /**
     * Get age compatible posts
     */
    private function getAgeCompatiblePosts($post)
    {
        $age = $post['age_months'] ?? 0;
        $minAge = max(0, $age - 12);
        $maxAge = $age + 12;
        
        return $this->db->fetchAll(
            "SELECT * FROM breeding_posts 
             WHERE gender != ? 
             AND status = 'active' 
             AND age_months BETWEEN ? AND ? 
             ORDER BY created_at DESC 
             LIMIT 20",
            [$post['gender'], $minAge, $maxAge]
        );
    }
    
    /**
     * Calculate location compatibility for breeding
     */
    private function calculateLocationCompatibility($post1, $post2)
    {
        if (empty($post1['location']) || empty($post2['location'])) {
            return 0.5;
        }
        
        $location1 = strtolower($post1['location']);
        $location2 = strtolower($post2['location']);
        
        if ($location1 === $location2) {
            return 1.0;
        }
        
        // Check if locations are in same city/region
        $words1 = explode(' ', $location1);
        $words2 = explode(' ', $location2);
        
        foreach ($words1 as $word1) {
            foreach ($words2 as $word2) {
                if (strlen($word1) > 3 && strlen($word2) > 3 && $word1 === $word2) {
                    return 0.7;
                }
            }
        }
        
        return 0.3;
    }
    
    /**
     * Calculate age compatibility
     */
    private function calculateAgeCompatibility($post1, $post2)
    {
        $age1 = $post1['age_months'] ?? 0;
        $age2 = $post2['age_months'] ?? 0;
        
        if ($age1 === 0 || $age2 === 0) {
            return 0.5;
        }
        
        $ageDiff = abs($age1 - $age2);
        
        if ($ageDiff <= 6) {
            return 1.0;
        } elseif ($ageDiff <= 12) {
            return 0.8;
        } elseif ($ageDiff <= 18) {
            return 0.6;
        } elseif ($ageDiff <= 24) {
            return 0.4;
        } else {
            return 0.2;
        }
    }
    
    /**
     * Deduplicate breeding post recommendations
     */
    private function deduplicateBreedingPosts($recommendations)
    {
        $seen = [];
        $deduplicated = [];
        
        foreach ($recommendations as $rec) {
            $postId = $rec['post']['id'];
            if (!isset($seen[$postId])) {
                $seen[$postId] = true;
                $deduplicated[] = $rec;
            } else {
                // Merge scores for duplicate posts
                $existing = array_search($postId, array_column($deduplicated, 'post'));
                if ($existing !== false) {
                    $deduplicated[$existing]['score'] = max(
                        $deduplicated[$existing]['score'], 
                        $rec['score']
                    );
                }
            }
        }
        
        return $deduplicated;
    }
    
    /**
     * Get recommendation explanation
     */
    public function getRecommendationExplanation($type, $itemId, $reason)
    {
        $explanations = [
            'product' => [
                'collaborative' => 'Kullanıcılar sizin gibi ürünler alan kişiler de bunu beğendi',
                'content_based' => 'Beğendiğiniz ürünlere benzer',
                'category_popular' => 'İlgi alanınızda popüler',
                'trending' => 'Şu anda trend olan'
            ],
            'vet' => [
                'location' => 'Yakınınızda bulunan',
                'specialization' => 'Evcil hayvanınız için uzman',
                'rating' => 'Yüksek puanlı',
                'emergency' => 'Acil durum için'
            ],
            'breeding' => [
                'same_breed' => 'Aynı cins',
                'compatible_breed' => 'Uyumlu cins',
                'location' => 'Yakın bölgede',
                'age_compatible' => 'Yaş uyumlu'
            ]
        ];
        
        return $explanations[$type][$reason] ?? 'Önerilen';
    }
}
