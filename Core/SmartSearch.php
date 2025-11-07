<?php

namespace Core;

/**
 * AI-Powered Smart Search for V3 Features
 * Natural language processing, voice search, and intelligent search suggestions
 */
class SmartSearch
{
    private static $instance = null;
    private $db;
    private $cache;
    private $config;
    
    // Search patterns and synonyms
    private $searchPatterns = [
        'product' => [
            'keywords' => ['ürün', 'product', 'satın al', 'buy', 'satış', 'sale'],
            'synonyms' => [
                'köpek maması' => ['dog food', 'köpek yemi', 'puppy food'],
                'kedi maması' => ['cat food', 'kedi yemi', 'kitten food'],
                'oyuncak' => ['toy', 'plaything', 'game'],
                'aksesuar' => ['accessory', 'equipment', 'gear']
            ]
        ],
        'vet' => [
            'keywords' => ['veteriner', 'vet', 'doktor', 'doctor', 'klinik', 'clinic'],
            'synonyms' => [
                'acil' => ['emergency', 'urgent', 'immediate'],
                'randevu' => ['appointment', 'booking', 'schedule'],
                'muayene' => ['examination', 'checkup', 'inspection']
            ]
        ],
        'breeding' => [
            'keywords' => ['çiftleştirme', 'breeding', 'eşleştirme', 'mating'],
            'synonyms' => [
                'köpek' => ['dog', 'puppy', 'canine'],
                'kedi' => ['cat', 'kitten', 'feline'],
                'erkek' => ['male', 'stud', 'sire'],
                'dişi' => ['female', 'dam', 'bitch']
            ]
        ],
        'lost' => [
            'keywords' => ['kayıp', 'lost', 'bulunamadı', 'missing'],
            'synonyms' => [
                'bulundu' => ['found', 'recovered', 'returned'],
                'sahipsiz' => ['stray', 'homeless', 'abandoned']
            ]
        ]
    ];
    
    // Intent patterns
    private $intentPatterns = [
        'buy_product' => [
            'patterns' => ['satın al', 'buy', 'istiyorum', 'want', 'need', 'gerekli'],
            'entities' => ['product', 'quantity', 'price']
        ],
        'find_vet' => [
            'patterns' => ['veteriner', 'vet', 'doktor', 'klinik', 'muayene', 'randevu'],
            'entities' => ['location', 'specialization', 'emergency']
        ],
        'book_appointment' => [
            'patterns' => ['randevu', 'appointment', 'booking', 'tarih', 'date'],
            'entities' => ['vet_id', 'date', 'time', 'pet_type']
        ],
        'find_breeding' => [
            'patterns' => ['çiftleştirme', 'breeding', 'eşleştirme', 'mating'],
            'entities' => ['pet_type', 'breed', 'gender', 'location']
        ],
        'report_lost' => [
            'patterns' => ['kayıp', 'lost', 'bulunamadı', 'missing'],
            'entities' => ['pet_type', 'breed', 'color', 'location']
        ],
        'get_help' => [
            'patterns' => ['yardım', 'help', 'nasıl', 'how', 'nedir', 'what'],
            'entities' => ['topic', 'category']
        ]
    ];
    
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
     * Process natural language search query
     */
    public function processQuery($query, $userId = null)
    {
        $cacheKey = "smart_search_" . md5($query . ($userId ?? ''));
        
        return $this->cache->remember($cacheKey, function() use ($query, $userId) {
            // Clean and normalize query
            $normalizedQuery = $this->normalizeQuery($query);
            
            // Detect intent
            $intent = $this->detectIntent($normalizedQuery);
            
            // Extract entities
            $entities = $this->extractEntities($normalizedQuery, $intent);
            
            // Generate search suggestions
            $suggestions = $this->generateSuggestions($normalizedQuery);
            
            // Perform search based on intent
            $results = $this->performIntentSearch($intent, $entities, $userId);
            
            // Rank results
            $rankedResults = $this->rankResults($results, $intent, $entities);
            
            return [
                'query' => $query,
                'normalized_query' => $normalizedQuery,
                'intent' => $intent,
                'entities' => $entities,
                'suggestions' => $suggestions,
                'results' => $rankedResults,
                'total_results' => count($rankedResults)
            ];
        }, 300); // 5 minutes cache
    }
    
    /**
     * Process voice search query
     */
    public function processVoiceQuery($audioFile, $userId = null)
    {
        // In a real implementation, this would use speech recognition
        // For now, we'll simulate voice-to-text conversion
        $transcribedText = $this->simulateSpeechRecognition($audioFile);
        
        return $this->processQuery($transcribedText, $userId);
    }
    
    /**
     * Get search suggestions
     */
    public function getSuggestions($partialQuery, $limit = 10)
    {
        $cacheKey = "search_suggestions_" . md5($partialQuery);
        
        return $this->cache->remember($cacheKey, function() use ($partialQuery, $limit) {
            $suggestions = [];
            
            // Get popular searches
            $popularSearches = $this->getPopularSearches($partialQuery, $limit);
            
            // Get product suggestions
            $productSuggestions = $this->getProductSuggestions($partialQuery, $limit);
            
            // Get category suggestions
            $categorySuggestions = $this->getCategorySuggestions($partialQuery, $limit);
            
            // Get user-specific suggestions
            $userSuggestions = $this->getUserSpecificSuggestions($partialQuery, $limit);
            
            // Combine and rank suggestions
            $allSuggestions = array_merge(
                $popularSearches,
                $productSuggestions,
                $categorySuggestions,
                $userSuggestions
            );
            
            // Remove duplicates and sort
            $uniqueSuggestions = array_unique($allSuggestions, SORT_REGULAR);
            usort($uniqueSuggestions, function($a, $b) {
                return ($b['score'] ?? 0) <=> ($a['score'] ?? 0);
            });
            
            return array_slice($uniqueSuggestions, 0, $limit);
        }, 1800); // 30 minutes cache
    }
    
    /**
     * Get search analytics
     */
    public function getSearchAnalytics($period = '30d')
    {
        $cacheKey = "search_analytics_{$period}";
        
        return $this->cache->remember($cacheKey, function() use ($period) {
            $dateFilter = $this->getDateFilter($period);
            
            // Popular searches
            $popularSearches = $this->db->fetchAll(
                "SELECT query, COUNT(*) as count 
                 FROM analytics_actions 
                 WHERE action = 'search' 
                 AND created_at >= ? 
                 AND created_at <= ?
                 GROUP BY query 
                 ORDER BY count DESC 
                 LIMIT 20",
                [$dateFilter['start'], $dateFilter['end']]
            );
            
            // Search intents
            $searchIntents = $this->db->fetchAll(
                "SELECT metadata->>'intent' as intent, COUNT(*) as count 
                 FROM analytics_actions 
                 WHERE action = 'search' 
                 AND created_at >= ? 
                 AND created_at <= ?
                 GROUP BY intent 
                 ORDER BY count DESC",
                [$dateFilter['start'], $dateFilter['end']]
            );
            
            // Zero results searches
            $zeroResults = $this->db->fetchAll(
                "SELECT query, COUNT(*) as count 
                 FROM analytics_actions 
                 WHERE action = 'search' 
                 AND metadata->>'results_count' = '0'
                 AND created_at >= ? 
                 AND created_at <= ?
                 GROUP BY query 
                 ORDER BY count DESC 
                 LIMIT 10",
                [$dateFilter['start'], $dateFilter['end']]
            );
            
            return [
                'popular_searches' => $popularSearches,
                'search_intents' => $searchIntents,
                'zero_results' => $zeroResults,
                'period' => $period
            ];
        }, 3600); // 1 hour cache
    }
    
    /**
     * Normalize search query
     */
    private function normalizeQuery($query)
    {
        // Convert to lowercase
        $query = strtolower(trim($query));
        
        // Remove special characters
        $query = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $query);
        
        // Remove extra spaces
        $query = preg_replace('/\s+/', ' ', $query);
        
        // Apply synonyms
        $query = $this->applySynonyms($query);
        
        return $query;
    }
    
    /**
     * Apply synonyms to query
     */
    private function applySynonyms($query)
    {
        foreach ($this->searchPatterns as $category => $patterns) {
            if (isset($patterns['synonyms'])) {
                foreach ($patterns['synonyms'] as $original => $synonyms) {
                    foreach ($synonyms as $synonym) {
                        if (stripos($query, $synonym) !== false) {
                            $query = str_ireplace($synonym, $original, $query);
                        }
                    }
                }
            }
        }
        
        return $query;
    }
    
    /**
     * Detect search intent
     */
    private function detectIntent($query)
    {
        $bestIntent = 'general_search';
        $bestScore = 0;
        
        foreach ($this->intentPatterns as $intent => $patterns) {
            $score = $this->calculateIntentScore($query, $patterns);
            
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestIntent = $intent;
            }
        }
        
        return [
            'name' => $bestIntent,
            'confidence' => $bestScore,
            'patterns_matched' => $this->getMatchedPatterns($query, $this->intentPatterns[$bestIntent])
        ];
    }
    
    /**
     * Calculate intent score
     */
    private function calculateIntentScore($query, $patterns)
    {
        $score = 0;
        $totalPatterns = count($patterns['patterns']);
        
        foreach ($patterns['patterns'] as $pattern) {
            if (stripos($query, $pattern) !== false) {
                $score += 1;
            }
        }
        
        return $totalPatterns > 0 ? $score / $totalPatterns : 0;
    }
    
    /**
     * Extract entities from query
     */
    private function extractEntities($query, $intent)
    {
        $entities = [];
        
        // Extract product entities
        if (in_array($intent['name'], ['buy_product', 'general_search'])) {
            $entities['products'] = $this->extractProductEntities($query);
        }
        
        // Extract location entities
        $entities['location'] = $this->extractLocationEntities($query);
        
        // Extract pet type entities
        $entities['pet_types'] = $this->extractPetTypeEntities($query);
        
        // Extract breed entities
        $entities['breeds'] = $this->extractBreedEntities($query);
        
        // Extract date/time entities
        $entities['datetime'] = $this->extractDateTimeEntities($query);
        
        return $entities;
    }
    
    /**
     * Extract product entities
     */
    private function extractProductEntities($query)
    {
        $products = [];
        
        // Search for product names in database
        $productMatches = $this->db->fetchAll(
            "SELECT id, title, category_id FROM products 
             WHERE title LIKE ? OR description LIKE ?
             ORDER BY title",
            ["%{$query}%", "%{$query}%"]
        );
        
        foreach ($productMatches as $product) {
            $products[] = [
                'id' => $product['id'],
                'name' => $product['title'],
                'category_id' => $product['category_id'],
                'confidence' => $this->calculateEntityConfidence($query, $product['title'])
            ];
        }
        
        return $products;
    }
    
    /**
     * Extract location entities
     */
    private function extractLocationEntities($query)
    {
        $locations = ['istanbul', 'ankara', 'izmir', 'antalya', 'bursa'];
        $found = [];
        
        foreach ($locations as $location) {
            if (stripos($query, $location) !== false) {
                $found[] = [
                    'name' => $location,
                    'confidence' => 0.8
                ];
            }
        }
        
        return $found;
    }
    
    /**
     * Extract pet type entities
     */
    private function extractPetTypeEntities($query)
    {
        $petTypes = ['köpek', 'kedi', 'kuş', 'balık', 'hamster', 'tavşan'];
        $found = [];
        
        foreach ($petTypes as $petType) {
            if (stripos($query, $petType) !== false) {
                $found[] = [
                    'type' => $petType,
                    'confidence' => 0.9
                ];
            }
        }
        
        return $found;
    }
    
    /**
     * Extract breed entities
     */
    private function extractBreedEntities($query)
    {
        $breeds = [
            'Golden Retriever', 'Labrador', 'German Shepherd', 'Persian', 'Maine Coon',
            'Siberian Husky', 'Bulldog', 'Poodle', 'Beagle', 'British Shorthair'
        ];
        $found = [];
        
        foreach ($breeds as $breed) {
            if (stripos($query, strtolower($breed)) !== false) {
                $found[] = [
                    'breed' => $breed,
                    'confidence' => 0.9
                ];
            }
        }
        
        return $found;
    }
    
    /**
     * Extract date/time entities
     */
    private function extractDateTimeEntities($query)
    {
        $entities = [];
        
        // Simple date patterns
        $datePatterns = [
            '/bugün/' => 'today',
            '/yarın/' => 'tomorrow',
            '/gelecek hafta/' => 'next week',
            '/bu ay/' => 'this month'
        ];
        
        foreach ($datePatterns as $pattern => $value) {
            if (preg_match($pattern, $query)) {
                $entities[] = [
                    'type' => 'date',
                    'value' => $value,
                    'confidence' => 0.8
                ];
            }
        }
        
        return $entities;
    }
    
    /**
     * Generate search suggestions
     */
    private function generateSuggestions($query)
    {
        $suggestions = [];
        
        // Auto-complete suggestions
        $suggestions['autocomplete'] = $this->getAutocompleteSuggestions($query);
        
        // Related searches
        $suggestions['related'] = $this->getRelatedSearches($query);
        
        // Popular in category
        $suggestions['popular'] = $this->getPopularInCategory($query);
        
        return $suggestions;
    }
    
    /**
     * Perform search based on intent
     */
    private function performIntentSearch($intent, $entities, $userId)
    {
        switch ($intent['name']) {
            case 'buy_product':
                return $this->searchProducts($entities, $userId);
            case 'find_vet':
                return $this->searchVets($entities, $userId);
            case 'book_appointment':
                return $this->searchAppointmentSlots($entities, $userId);
            case 'find_breeding':
                return $this->searchBreedingPosts($entities, $userId);
            case 'report_lost':
                return $this->searchLostPets($entities, $userId);
            default:
                return $this->performGeneralSearch($entities, $userId);
        }
    }
    
    /**
     * Search products
     */
    private function searchProducts($entities, $userId)
    {
        $conditions = ['p.is_active = 1'];
        $params = [];
        
        // Product name search
        if (!empty($entities['products'])) {
            $productIds = array_column($entities['products'], 'id');
            $placeholders = implode(',', array_fill(0, count($productIds), '?'));
            $conditions[] = "p.id IN ({$placeholders})";
            $params = array_merge($params, $productIds);
        }
        
        // Category search
        if (!empty($entities['pet_types'])) {
            $petType = $entities['pet_types'][0]['type'];
            $conditions[] = "c.name LIKE ?";
            $params[] = "%{$petType}%";
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT p.*, c.name as category_name 
             FROM products p 
             JOIN categories c ON p.category_id = c.id 
             WHERE {$whereClause}
             ORDER BY p.created_at DESC 
             LIMIT 50",
            $params
        );
    }
    
    /**
     * Search vets
     */
    private function searchVets($entities, $userId)
    {
        $conditions = ['v.is_active = 1'];
        $params = [];
        
        // Location search
        if (!empty($entities['location'])) {
            $location = $entities['location'][0]['name'];
            $conditions[] = "v.location LIKE ?";
            $params[] = "%{$location}%";
        }
        
        // Specialization search
        if (!empty($entities['pet_types'])) {
            $petType = $entities['pet_types'][0]['type'];
            $conditions[] = "v.specializations LIKE ?";
            $params[] = "%{$petType}%";
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT * FROM vets 
             WHERE {$whereClause}
             ORDER BY average_rating DESC 
             LIMIT 20",
            $params
        );
    }
    
    /**
     * Search breeding posts
     */
    private function searchBreedingPosts($entities, $userId)
    {
        $conditions = ["bp.status = 'active'"];
        $params = [];
        
        // Pet type search
        if (!empty($entities['pet_types'])) {
            $petType = $entities['pet_types'][0]['type'];
            $conditions[] = "bp.pet_type = ?";
            $params[] = $petType;
        }
        
        // Breed search
        if (!empty($entities['breeds'])) {
            $breed = $entities['breeds'][0]['breed'];
            $conditions[] = "bp.breed = ?";
            $params[] = $breed;
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT bp.*, u.name as owner_name 
             FROM breeding_posts bp 
             JOIN users u ON bp.user_id = u.id 
             WHERE {$whereClause}
             ORDER BY bp.created_at DESC 
             LIMIT 20",
            $params
        );
    }
    
    /**
     * Search lost pets
     */
    private function searchLostPets($entities, $userId)
    {
        $conditions = ["lp.status = 'open'"];
        $params = [];
        
        // Pet type search
        if (!empty($entities['pet_types'])) {
            $petType = $entities['pet_types'][0]['type'];
            $conditions[] = "lp.pet_type = ?";
            $params[] = $petType;
        }
        
        // Location search
        if (!empty($entities['location'])) {
            $location = $entities['location'][0]['name'];
            $conditions[] = "lp.last_seen_location LIKE ?";
            $params[] = "%{$location}%";
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT lp.*, u.name as owner_name 
             FROM lost_posts lp 
             JOIN users u ON lp.user_id = u.id 
             WHERE {$whereClause}
             ORDER BY lp.created_at DESC 
             LIMIT 20",
            $params
        );
    }
    
    /**
     * Perform general search
     */
    private function performGeneralSearch($entities, $userId)
    {
        $results = [
            'products' => $this->searchProducts($entities, $userId),
            'vets' => $this->searchVets($entities, $userId),
            'breeding_posts' => $this->searchBreedingPosts($entities, $userId),
            'lost_posts' => $this->searchLostPets($entities, $userId)
        ];
        
        return $results;
    }
    
    /**
     * Rank search results
     */
    private function rankResults($results, $intent, $entities)
    {
        if (!is_array($results) || empty($results)) {
            return [];
        }
        
        $rankedResults = [];
        
        foreach ($results as $result) {
            $score = $this->calculateResultScore($result, $intent, $entities);
            $rankedResults[] = [
                'result' => $result,
                'score' => $score,
                'relevance' => $this->calculateRelevance($result, $intent)
            ];
        }
        
        // Sort by score
        usort($rankedResults, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });
        
        return $rankedResults;
    }
    
    /**
     * Calculate result score
     */
    private function calculateResultScore($result, $intent, $entities)
    {
        $score = 0;
        
        // Base score
        $score += 0.1;
        
        // Intent matching
        if ($intent['confidence'] > 0.5) {
            $score += 0.3;
        }
        
        // Entity matching
        if (!empty($entities)) {
            $score += 0.2;
        }
        
        // Popularity boost
        if (isset($result['view_count'])) {
            $score += min($result['view_count'] / 1000, 0.2);
        }
        
        // Rating boost
        if (isset($result['average_rating'])) {
            $score += ($result['average_rating'] / 5) * 0.2;
        }
        
        return min($score, 1);
    }
    
    /**
     * Calculate relevance
     */
    private function calculateRelevance($result, $intent)
    {
        // Simplified relevance calculation
        return $intent['confidence'];
    }
    
    /**
     * Get popular searches
     */
    private function getPopularSearches($partialQuery, $limit)
    {
        $searches = $this->db->fetchAll(
            "SELECT query, COUNT(*) as count 
             FROM analytics_actions 
             WHERE action = 'search' 
             AND query LIKE ? 
             GROUP BY query 
             ORDER BY count DESC 
             LIMIT ?",
            ["%{$partialQuery}%", $limit]
        );
        
        return array_map(function($search) {
            return [
                'text' => $search['query'],
                'type' => 'popular',
                'score' => $search['count']
            ];
        }, $searches);
    }
    
    /**
     * Get product suggestions
     */
    private function getProductSuggestions($partialQuery, $limit)
    {
        $products = $this->db->fetchAll(
            "SELECT title FROM products 
             WHERE is_active = 1 
             AND title LIKE ? 
             ORDER BY view_count DESC 
             LIMIT ?",
            ["%{$partialQuery}%", $limit]
        );
        
        return array_map(function($product) {
            return [
                'text' => $product['title'],
                'type' => 'product',
                'score' => 0.8
            ];
        }, $products);
    }
    
    /**
     * Get category suggestions
     */
    private function getCategorySuggestions($partialQuery, $limit)
    {
        $categories = $this->db->fetchAll(
            "SELECT name FROM categories 
             WHERE is_active = 1 
             AND name LIKE ? 
             ORDER BY name 
             LIMIT ?",
            ["%{$partialQuery}%", $limit]
        );
        
        return array_map(function($category) {
            return [
                'text' => $category['name'],
                'type' => 'category',
                'score' => 0.7
            ];
        }, $categories);
    }
    
    /**
     * Get user-specific suggestions
     */
    private function getUserSpecificSuggestions($partialQuery, $limit)
    {
        // This would be based on user's search history and preferences
        // For now, return empty array
        return [];
    }
    
    /**
     * Get autocomplete suggestions
     */
    private function getAutocompleteSuggestions($query)
    {
        $words = explode(' ', $query);
        $lastWord = end($words);
        
        if (strlen($lastWord) < 2) {
            return [];
        }
        
        $suggestions = [];
        
        // Product autocomplete
        $products = $this->db->fetchAll(
            "SELECT title FROM products 
             WHERE is_active = 1 
             AND title LIKE ? 
             ORDER BY title 
             LIMIT 5",
            ["%{$lastWord}%"]
        );
        
        foreach ($products as $product) {
            $suggestions[] = [
                'text' => $product['title'],
                'type' => 'product'
            ];
        }
        
        return $suggestions;
    }
    
    /**
     * Get related searches
     */
    private function getRelatedSearches($query)
    {
        // Simplified related searches
        $related = [
            'köpek maması' => ['köpek yemi', 'puppy food', 'köpek oyuncak'],
            'kedi maması' => ['kedi yemi', 'cat food', 'kedi oyuncak'],
            'veteriner' => ['klinik', 'doktor', 'muayene', 'randevu']
        ];
        
        return $related[$query] ?? [];
    }
    
    /**
     * Get popular in category
     */
    private function getPopularInCategory($query)
    {
        // This would return popular searches in the same category
        return [];
    }
    
    /**
     * Simulate speech recognition
     */
    private function simulateSpeechRecognition($audioFile)
    {
        // In a real implementation, this would use speech recognition API
        // For now, return a sample transcription
        return "köpek maması satın almak istiyorum";
    }
    
    /**
     * Calculate entity confidence
     */
    private function calculateEntityConfidence($query, $entity)
    {
        $similarity = similar_text(strtolower($query), strtolower($entity), $percent);
        return $percent / 100;
    }
    
    /**
     * Get matched patterns
     */
    private function getMatchedPatterns($query, $patterns)
    {
        $matched = [];
        foreach ($patterns['patterns'] as $pattern) {
            if (stripos($query, $pattern) !== false) {
                $matched[] = $pattern;
            }
        }
        return $matched;
    }
    
    /**
     * Get date filter
     */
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
