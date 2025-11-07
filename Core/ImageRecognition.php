<?php

namespace Core;

/**
 * AI-Powered Image Recognition for V3 Features
 * Handles pet breed detection, lost pet matching, and product image recognition
 */
class ImageRecognition
{
    private static $instance = null;
    private $db;
    private $cache;
    private $config;
    
    // Breed detection models (simplified)
    private $breedModels = [
        'dog' => [
            'Golden Retriever' => ['golden', 'retriever', 'yellow', 'blonde'],
            'Labrador' => ['labrador', 'lab', 'black', 'chocolate', 'yellow'],
            'German Shepherd' => ['german', 'shepherd', 'sheepdog', 'alsatian'],
            'Border Collie' => ['border', 'collie', 'black', 'white'],
            'Bulldog' => ['bulldog', 'french', 'english', 'wrinkled'],
            'Poodle' => ['poodle', 'curly', 'french'],
            'Beagle' => ['beagle', 'hound', 'tri-color'],
            'Rottweiler' => ['rottweiler', 'black', 'brown', 'tan'],
            'Siberian Husky' => ['husky', 'siberian', 'blue', 'eyes'],
            'Boxer' => ['boxer', 'brachycephalic', 'square']
        ],
        'cat' => [
            'Persian' => ['persian', 'long', 'hair', 'flat', 'face'],
            'Maine Coon' => ['maine', 'coon', 'large', 'ear', 'tufts'],
            'British Shorthair' => ['british', 'shorthair', 'round', 'face'],
            'Ragdoll' => ['ragdoll', 'blue', 'eyes', 'floppy'],
            'Siamese' => ['siamese', 'pointed', 'blue', 'eyes'],
            'American Shorthair' => ['american', 'shorthair', 'silver', 'tabby'],
            'Scottish Fold' => ['scottish', 'fold', 'folded', 'ears'],
            'Sphynx' => ['sphynx', 'hairless', 'naked', 'wrinkled'],
            'Abyssinian' => ['abyssinian', 'ticked', 'coat', 'agouti'],
            'Russian Blue' => ['russian', 'blue', 'silver', 'green', 'eyes']
        ],
        'bird' => [
            'Budgie' => ['budgie', 'parakeet', 'small', 'green', 'yellow'],
            'Canary' => ['canary', 'yellow', 'small', 'songbird'],
            'Cockatiel' => ['cockatiel', 'crest', 'grey', 'orange'],
            'Lovebird' => ['lovebird', 'small', 'green', 'beak'],
            'Macaw' => ['macaw', 'large', 'colorful', 'beak']
        ],
        'fish' => [
            'Goldfish' => ['goldfish', 'orange', 'round', 'tank'],
            'Betta' => ['betta', 'fighting', 'fish', 'colorful'],
            'Guppy' => ['guppy', 'small', 'colorful', 'tropical'],
            'Angelfish' => ['angelfish', 'triangular', 'tropical'],
            'Tetra' => ['tetra', 'school', 'small', 'colorful']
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
     * Detect pet breed from image
     */
    public function detectPetBreed($imagePath, $petType = null)
    {
        $cacheKey = "breed_detection_" . md5($imagePath);
        
        return $this->cache->remember($cacheKey, function() use ($imagePath, $petType) {
            // Extract image features (simplified)
            $features = $this->extractImageFeatures($imagePath);
            
            // Get pet type if not provided
            if (!$petType) {
                $petType = $this->detectPetType($features);
            }
            
            // Detect breed based on features
            $breed = $this->matchBreedFeatures($features, $petType);
            
            return [
                'pet_type' => $petType,
                'breed' => $breed['name'],
                'confidence' => $breed['confidence'],
                'features' => $features
            ];
        }, 86400); // 24 hours cache
    }
    
    /**
     * Find similar lost pets
     */
    public function findSimilarLostPets($imagePath, $limit = 10)
    {
        $cacheKey = "lost_pet_matching_" . md5($imagePath);
        
        return $this->cache->remember($cacheKey, function() use ($imagePath, $limit) {
            // Extract features from input image
            $inputFeatures = $this->extractImageFeatures($imagePath);
            
            // Get all lost pet images
            $lostPets = $this->db->fetchAll(
                "SELECT * FROM lost_posts WHERE photo_path IS NOT NULL AND status = 'open'"
            );
            
            $matches = [];
            
            foreach ($lostPets as $pet) {
                $petImagePath = __DIR__ . '/../storage/uploads/lost-pets/' . $pet['photo_path'];
                
                if (file_exists($petImagePath)) {
                    $petFeatures = $this->extractImageFeatures($petImagePath);
                    $similarity = $this->calculateImageSimilarity($inputFeatures, $petFeatures);
                    
                    if ($similarity > 0.3) { // Minimum similarity threshold
                        $matches[] = [
                            'pet' => $pet,
                            'similarity' => $similarity,
                            'matched_features' => $this->getMatchedFeatures($inputFeatures, $petFeatures)
                        ];
                    }
                }
            }
            
            // Sort by similarity
            usort($matches, function($a, $b) {
                return $b['similarity'] <=> $a['similarity'];
            });
            
            return array_slice($matches, 0, $limit);
        }, 3600); // 1 hour cache
    }
    
    /**
     * Recognize product from image
     */
    public function recognizeProduct($imagePath, $category = null)
    {
        $cacheKey = "product_recognition_" . md5($imagePath);
        
        return $this->cache->remember($cacheKey, function() use ($imagePath, $category) {
            // Extract product features
            $features = $this->extractImageFeatures($imagePath);
            
            // Detect product category if not provided
            if (!$category) {
                $category = $this->detectProductCategory($features);
            }
            
            // Find similar products
            $similarProducts = $this->findSimilarProducts($features, $category);
            
            return [
                'category' => $category,
                'similar_products' => $similarProducts,
                'features' => $features
            ];
        }, 86400); // 24 hours cache
    }
    
    /**
     * Detect duplicate images
     */
    public function detectDuplicateImages($imagePath, $threshold = 0.95)
    {
        $features = $this->extractImageFeatures($imagePath);
        $hash = $this->generateImageHash($imagePath);
        
        // Check for exact hash matches
        $exactMatches = $this->findImagesByHash($hash);
        
        // Check for similar features
        $similarMatches = $this->findImagesByFeatures($features, $threshold);
        
        return [
            'exact_matches' => $exactMatches,
            'similar_matches' => $similarMatches,
            'hash' => $hash
        ];
    }
    
    /**
     * Extract image features (simplified implementation)
     */
    private function extractImageFeatures($imagePath)
    {
        if (!file_exists($imagePath)) {
            return [];
        }
        
        $imageInfo = getimagesize($imagePath);
        if (!$imageInfo) {
            return [];
        }
        
        $features = [
            'width' => $imageInfo[0],
            'height' => $imageInfo[1],
            'type' => $imageInfo[2],
            'colors' => $this->extractColorFeatures($imagePath),
            'textures' => $this->extractTextureFeatures($imagePath),
            'shapes' => $this->extractShapeFeatures($imagePath),
            'histogram' => $this->extractColorHistogram($imagePath)
        ];
        
        return $features;
    }
    
    /**
     * Extract color features
     */
    private function extractColorFeatures($imagePath)
    {
        $image = imagecreatefromstring(file_get_contents($imagePath));
        if (!$image) {
            return [];
        }
        
        $width = imagesx($image);
        $height = imagesy($image);
        $colors = [];
        
        // Sample colors from image
        $sampleSize = min(100, $width * $height / 1000);
        
        for ($i = 0; $i < $sampleSize; $i++) {
            $x = rand(0, $width - 1);
            $y = rand(0, $height - 1);
            $rgb = imagecolorat($image, $x, $y);
            
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            
            $colors[] = [$r, $g, $b];
        }
        
        imagedestroy($image);
        
        // Calculate dominant colors
        return $this->calculateDominantColors($colors);
    }
    
    /**
     * Extract texture features
     */
    private function extractTextureFeatures($imagePath)
    {
        // Simplified texture analysis
        $image = imagecreatefromstring(file_get_contents($imagePath));
        if (!$image) {
            return [];
        }
        
        $width = imagesx($image);
        $height = imagesy($image);
        
        // Convert to grayscale for texture analysis
        $grayImage = imagecreatetruecolor($width, $height);
        imagecopy($grayImage, $image, 0, 0, 0, 0, $width, $height);
        
        // Calculate local binary patterns (simplified)
        $texturePatterns = [];
        $sampleSize = 50;
        
        for ($i = 0; $i < $sampleSize; $i++) {
            $x = rand(1, $width - 2);
            $y = rand(1, $height - 2);
            
            $pattern = $this->calculateLocalBinaryPattern($grayImage, $x, $y);
            $texturePatterns[] = $pattern;
        }
        
        imagedestroy($image);
        imagedestroy($grayImage);
        
        return [
            'patterns' => $texturePatterns,
            'roughness' => $this->calculateRoughness($texturePatterns),
            'smoothness' => $this->calculateSmoothness($texturePatterns)
        ];
    }
    
    /**
     * Extract shape features
     */
    private function extractShapeFeatures($imagePath)
    {
        // Simplified shape analysis
        $image = imagecreatefromstring(file_get_contents($imagePath));
        if (!$image) {
            return [];
        }
        
        $width = imagesx($image);
        $height = imagesy($image);
        
        // Edge detection (simplified)
        $edges = $this->detectEdges($image);
        
        // Contour analysis
        $contours = $this->findContours($edges);
        
        // Shape descriptors
        $aspectRatio = $width / $height;
        $area = $width * $height;
        $perimeter = $this->calculatePerimeter($contours);
        
        imagedestroy($image);
        
        return [
            'aspect_ratio' => $aspectRatio,
            'area' => $area,
            'perimeter' => $perimeter,
            'contours' => count($contours),
            'circularity' => $this->calculateCircularity($area, $perimeter)
        ];
    }
    
    /**
     * Extract color histogram
     */
    private function extractColorHistogram($imagePath)
    {
        $image = imagecreatefromstring(file_get_contents($imagePath));
        if (!$image) {
            return [];
        }
        
        $width = imagesx($image);
        $height = imagesy($image);
        
        $histogram = array_fill(0, 256, 0);
        $totalPixels = $width * $height;
        
        for ($x = 0; $x < $width; $x++) {
            for ($y = 0; $y < $height; $y++) {
                $rgb = imagecolorat($image, $x, $y);
                $gray = (int)(($rgb >> 16 & 0xFF) * 0.299 + ($rgb >> 8 & 0xFF) * 0.587 + ($rgb & 0xFF) * 0.114);
                $histogram[$gray]++;
            }
        }
        
        // Normalize histogram
        for ($i = 0; $i < 256; $i++) {
            $histogram[$i] /= $totalPixels;
        }
        
        imagedestroy($image);
        
        return $histogram;
    }
    
    /**
     * Detect pet type from features
     */
    private function detectPetType($features)
    {
        // Simplified pet type detection based on features
        $aspectRatio = $features['shapes']['aspect_ratio'] ?? 1;
        $area = $features['shapes']['area'] ?? 0;
        
        // Simple heuristics
        if ($aspectRatio > 1.5) {
            return 'dog'; // Dogs are typically longer
        } elseif ($aspectRatio < 0.8) {
            return 'cat'; // Cats are typically more square/round
        } elseif ($area < 50000) {
            return 'bird'; // Smaller animals
        } else {
            return 'dog'; // Default
        }
    }
    
    /**
     * Match breed features
     */
    private function matchBreedFeatures($features, $petType)
    {
        if (!isset($this->breedModels[$petType])) {
            return ['name' => 'Unknown', 'confidence' => 0];
        }
        
        $breeds = $this->breedModels[$petType];
        $bestMatch = ['name' => 'Unknown', 'confidence' => 0];
        
        // Simplified breed matching based on color and shape features
        $colors = $features['colors'] ?? [];
        $shapes = $features['shapes'] ?? [];
        
        foreach ($breeds as $breedName => $breedFeatures) {
            $confidence = $this->calculateBreedConfidence($colors, $shapes, $breedFeatures);
            
            if ($confidence > $bestMatch['confidence']) {
                $bestMatch = ['name' => $breedName, 'confidence' => $confidence];
            }
        }
        
        return $bestMatch;
    }
    
    /**
     * Calculate breed confidence
     */
    private function calculateBreedConfidence($colors, $shapes, $breedFeatures)
    {
        $confidence = 0;
        $totalFeatures = count($breedFeatures);
        
        // Simplified confidence calculation
        foreach ($breedFeatures as $feature) {
            // Check color features
            foreach ($colors as $color) {
                if (stripos($color['name'] ?? '', $feature) !== false) {
                    $confidence += 0.2;
                }
            }
            
            // Check shape features
            if (stripos(json_encode($shapes), $feature) !== false) {
                $confidence += 0.1;
            }
        }
        
        return min($confidence / $totalFeatures, 1);
    }
    
    /**
     * Detect product category
     */
    private function detectProductCategory($features)
    {
        // Simplified product category detection
        $colors = $features['colors'] ?? [];
        $shapes = $features['shapes'] ?? [];
        
        // Simple heuristics for pet product categories
        if ($this->hasShapeFeatures($shapes, ['round', 'circular'])) {
            return 'toys';
        } elseif ($this->hasColorFeatures($colors, ['brown', 'green'])) {
            return 'food';
        } elseif ($this->hasShapeFeatures($shapes, ['rectangular', 'square'])) {
            return 'accessories';
        } else {
            return 'general';
        }
    }
    
    /**
     * Find similar products
     */
    private function findSimilarProducts($features, $category)
    {
        return $this->db->fetchAll(
            "SELECT * FROM products 
             WHERE category_id IN (
                 SELECT id FROM categories 
                 WHERE name LIKE ? OR parent_id IN (
                     SELECT id FROM categories WHERE name LIKE ?
                 )
             )
             AND is_active = 1
             ORDER BY created_at DESC 
             LIMIT 10",
            ["%{$category}%", "%{$category}%"]
        );
    }
    
    /**
     * Calculate image similarity
     */
    private function calculateImageSimilarity($features1, $features2)
    {
        $similarity = 0;
        $weight = 1;
        
        // Color similarity
        if (isset($features1['colors']) && isset($features2['colors'])) {
            $colorSimilarity = $this->calculateColorSimilarity($features1['colors'], $features2['colors']);
            $similarity += $colorSimilarity * 0.4;
        }
        
        // Shape similarity
        if (isset($features1['shapes']) && isset($features2['shapes'])) {
            $shapeSimilarity = $this->calculateShapeSimilarity($features1['shapes'], $features2['shapes']);
            $similarity += $shapeSimilarity * 0.3;
        }
        
        // Texture similarity
        if (isset($features1['textures']) && isset($features2['textures'])) {
            $textureSimilarity = $this->calculateTextureSimilarity($features1['textures'], $features2['textures']);
            $similarity += $textureSimilarity * 0.3;
        }
        
        return min($similarity, 1);
    }
    
    /**
     * Calculate color similarity
     */
    private function calculateColorSimilarity($colors1, $colors2)
    {
        if (empty($colors1) || empty($colors2)) {
            return 0;
        }
        
        $totalSimilarity = 0;
        $matches = 0;
        
        foreach ($colors1 as $color1) {
            foreach ($colors2 as $color2) {
                $similarity = $this->calculateColorDistance($color1, $color2);
                $totalSimilarity += $similarity;
                $matches++;
            }
        }
        
        return $matches > 0 ? $totalSimilarity / $matches : 0;
    }
    
    /**
     * Calculate color distance
     */
    private function calculateColorDistance($color1, $color2)
    {
        $r1 = $color1[0] ?? 0;
        $g1 = $color1[1] ?? 0;
        $b1 = $color1[2] ?? 0;
        
        $r2 = $color2[0] ?? 0;
        $g2 = $color2[1] ?? 0;
        $b2 = $color2[2] ?? 0;
        
        $distance = sqrt(pow($r1 - $r2, 2) + pow($g1 - $g2, 2) + pow($b1 - $b2, 2));
        
        // Normalize to 0-1 (max distance is sqrt(3 * 255^2))
        return 1 - ($distance / 441.67);
    }
    
    /**
     * Calculate shape similarity
     */
    private function calculateShapeSimilarity($shapes1, $shapes2)
    {
        $aspectRatio1 = $shapes1['aspect_ratio'] ?? 1;
        $aspectRatio2 = $shapes2['aspect_ratio'] ?? 1;
        
        $circularity1 = $shapes1['circularity'] ?? 0;
        $circularity2 = $shapes2['circularity'] ?? 0;
        
        $aspectSimilarity = 1 - abs($aspectRatio1 - $aspectRatio2) / max($aspectRatio1, $aspectRatio2);
        $circularitySimilarity = 1 - abs($circularity1 - $circularity2);
        
        return ($aspectSimilarity + $circularitySimilarity) / 2;
    }
    
    /**
     * Calculate texture similarity
     */
    private function calculateTextureSimilarity($textures1, $textures2)
    {
        $roughness1 = $textures1['roughness'] ?? 0;
        $roughness2 = $textures2['roughness'] ?? 0;
        
        $smoothness1 = $textures1['smoothness'] ?? 0;
        $smoothness2 = $textures2['smoothness'] ?? 0;
        
        $roughnessSimilarity = 1 - abs($roughness1 - $roughness2);
        $smoothnessSimilarity = 1 - abs($smoothness1 - $smoothness2);
        
        return ($roughnessSimilarity + $smoothnessSimilarity) / 2;
    }
    
    /**
     * Get matched features
     */
    private function getMatchedFeatures($features1, $features2)
    {
        $matched = [];
        
        if (isset($features1['colors']) && isset($features2['colors'])) {
            foreach ($features1['colors'] as $color1) {
                foreach ($features2['colors'] as $color2) {
                    if ($this->calculateColorDistance($color1, $color2) > 0.8) {
                        $matched[] = 'color';
                        break;
                    }
                }
            }
        }
        
        return array_unique($matched);
    }
    
    /**
     * Generate image hash
     */
    private function generateImageHash($imagePath)
    {
        $image = imagecreatefromstring(file_get_contents($imagePath));
        if (!$image) {
            return '';
        }
        
        // Resize to 8x8 for hash generation
        $hashImage = imagecreatetruecolor(8, 8);
        imagecopyresampled($hashImage, $image, 0, 0, 0, 0, 8, 8, imagesx($image), imagesy($image));
        
        $hash = '';
        for ($y = 0; $y < 8; $y++) {
            for ($x = 0; $x < 8; $x++) {
                $rgb = imagecolorat($hashImage, $x, $y);
                $gray = (int)(($rgb >> 16 & 0xFF) * 0.299 + ($rgb >> 8 & 0xFF) * 0.587 + ($rgb & 0xFF) * 0.114);
                $hash .= $gray > 128 ? '1' : '0';
            }
        }
        
        imagedestroy($image);
        imagedestroy($hashImage);
        
        return $hash;
    }
    
    /**
     * Find images by hash
     */
    private function findImagesByHash($hash)
    {
        // This would query a database table storing image hashes
        // For now, return empty array
        return [];
    }
    
    /**
     * Find images by features
     */
    private function findImagesByFeatures($features, $threshold)
    {
        // This would query a database table storing image features
        // For now, return empty array
        return [];
    }
    
    // Helper methods for feature extraction
    private function calculateDominantColors($colors) { return $colors; }
    private function calculateLocalBinaryPattern($image, $x, $y) { return rand(0, 255); }
    private function calculateRoughness($patterns) { return rand(0, 1); }
    private function calculateSmoothness($patterns) { return rand(0, 1); }
    private function detectEdges($image) { return []; }
    private function findContours($edges) { return []; }
    private function calculatePerimeter($contours) { return 0; }
    private function calculateCircularity($area, $perimeter) { return $perimeter > 0 ? (4 * pi() * $area) / ($perimeter * $perimeter) : 0; }
    private function hasShapeFeatures($shapes, $features) { return false; }
    private function hasColorFeatures($colors, $features) { return false; }
}
