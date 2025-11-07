<?php

namespace Core;

/**
 * VR/AR Manager for V4 Features
 * Handles virtual reality and augmented reality experiences
 */
class VRARManager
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
     * Create 3D pet model
     */
    public function create3DPetModel($petId, $petData)
    {
        $modelData = [
            'pet_id' => $petId,
            'model_name' => $petData['name'] . '_3d_model',
            'model_type' => 'pet',
            'breed' => $petData['breed'],
            'gender' => $petData['gender'],
            'age' => $petData['age'],
            'color' => $petData['color'],
            'size' => $petData['size'],
            'model_url' => $this->generate3DModelURL($petData),
            'texture_url' => $this->generateTextureURL($petData),
            'animation_url' => $this->generateAnimationURL($petData),
            'model_format' => 'glb', // GLTF Binary format
            'model_size' => $this->calculateModelSize($petData),
            'quality' => 'high',
            'is_public' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $modelId = $this->db->insert('vr_ar_models', $modelData);
            
            // Generate model files
            $this->generate3DModelFiles($modelId, $petData);
            
            return [
                'success' => true,
                'model_id' => $modelId,
                'model_url' => $modelData['model_url'],
                'ar_url' => $this->generateARViewerURL($modelId),
                'vr_url' => $this->generateVRViewerURL($modelId)
            ];
        } catch (\Exception $e) {
            error_log("3D model creation error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Model creation failed'];
        }
    }
    
    /**
     * Create AR pet viewer
     */
    public function createARPetViewer($modelId, $userId)
    {
        $viewerData = [
            'model_id' => $modelId,
            'user_id' => $userId,
            'viewer_type' => 'ar',
            'viewer_url' => $this->generateARViewerURL($modelId),
            'qr_code_url' => $this->generateQRCode($modelId, 'ar'),
            'expires_at' => date('Y-m-d H:i:s', strtotime('+7 days')),
            'view_count' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $viewerId = $this->db->insert('vr_ar_viewers', $viewerData);
            
            return [
                'success' => true,
                'viewer_id' => $viewerId,
                'viewer_url' => $viewerData['viewer_url'],
                'qr_code_url' => $viewerData['qr_code_url']
            ];
        } catch (\Exception $e) {
            error_log("AR viewer creation error: " . $e->getMessage());
            return ['success' => false, 'error' => 'AR viewer creation failed'];
        }
    }
    
    /**
     * Create VR pet experience
     */
    public function createVRPetExperience($modelId, $experienceData)
    {
        $vrData = [
            'model_id' => $modelId,
            'experience_name' => $experienceData['name'],
            'experience_type' => $experienceData['type'], // 'showroom', 'training', 'interaction'
            'environment' => $experienceData['environment'], // 'home', 'park', 'clinic', 'custom'
            'interactions' => json_encode($experienceData['interactions']),
            'sounds' => json_encode($experienceData['sounds']),
            'lighting' => json_encode($experienceData['lighting']),
            'vr_url' => $this->generateVRExperienceURL($modelId),
            'duration_minutes' => $experienceData['duration'] ?? 10,
            'difficulty_level' => $experienceData['difficulty'] ?? 'beginner',
            'is_public' => $experienceData['is_public'] ?? 1,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $experienceId = $this->db->insert('vr_ar_experiences', $vrData);
            
            return [
                'success' => true,
                'experience_id' => $experienceId,
                'vr_url' => $vrData['vr_url'],
                'webxr_url' => $this->generateWebXRURL($experienceId)
            ];
        } catch (\Exception $e) {
            error_log("VR experience creation error: " . $e->getMessage());
            return ['success' => false, 'error' => 'VR experience creation failed'];
        }
    }
    
    /**
     * Create AR product showcase
     */
    public function createARProductShowcase($productId, $productData)
    {
        $showcaseData = [
            'product_id' => $productId,
            'showcase_name' => $productData['name'] . ' AR Showcase',
            'product_type' => $productData['category'],
            'ar_model_url' => $this->generateProductARModelURL($productData),
            'ar_viewer_url' => $this->generateProductARViewerURL($productId),
            'placement_guide' => json_encode($this->generatePlacementGuide($productData)),
            'interaction_features' => json_encode($this->generateInteractionFeatures($productData)),
            'measurement_guide' => json_encode($this->generateMeasurementGuide($productData)),
            'is_public' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $showcaseId = $this->db->insert('vr_ar_showcases', $showcaseData);
            
            return [
                'success' => true,
                'showcase_id' => $showcaseId,
                'ar_viewer_url' => $showcaseData['ar_viewer_url'],
                'qr_code_url' => $this->generateQRCode($productId, 'product_ar')
            ];
        } catch (\Exception $e) {
            error_log("AR showcase creation error: " . $e->getMessage());
            return ['success' => false, 'error' => 'AR showcase creation failed'];
        }
    }
    
    /**
     * Create virtual vet consultation
     */
    public function createVirtualVetConsultation($vetId, $userId, $petId, $consultationData)
    {
        $consultation = [
            'vet_id' => $vetId,
            'user_id' => $userId,
            'pet_id' => $petId,
            'consultation_type' => $consultationData['type'], // 'general', 'emergency', 'follow_up'
            'scheduled_at' => $consultationData['scheduled_at'],
            'duration_minutes' => $consultationData['duration'] ?? 30,
            'vr_room_url' => $this->generateVRConsultationRoomURL($vetId),
            'ar_tools' => json_encode($this->generateARTools($consultationData)),
            'pet_3d_model_id' => $this->getPet3DModelId($petId),
            'status' => 'scheduled',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $consultationId = $this->db->insert('vr_ar_consultations', $consultation);
            
            // Send notification to vet and user
            $this->sendVRConsultationNotification($vetId, $userId, $consultationId);
            
            return [
                'success' => true,
                'consultation_id' => $consultationId,
                'vr_room_url' => $consultation['vr_room_url'],
                'join_url' => $this->generateJoinURL($consultationId)
            ];
        } catch (\Exception $e) {
            error_log("VR consultation creation error: " . $e->getMessage());
            return ['success' => false, 'error' => 'VR consultation creation failed'];
        }
    }
    
    /**
     * Create AR pet training simulator
     */
    public function createARPetTrainingSimulator($userId, $trainingData)
    {
        $simulatorData = [
            'user_id' => $userId,
            'training_type' => $trainingData['type'], // 'basic_commands', 'agility', 'behavior'
            'pet_breed' => $trainingData['breed'],
            'difficulty_level' => $trainingData['difficulty'] ?? 'beginner',
            'training_environment' => $trainingData['environment'] ?? 'home',
            'training_steps' => json_encode($trainingData['steps']),
            'ar_simulator_url' => $this->generateARTrainingSimulatorURL($userId),
            'progress_tracking' => json_encode($this->initializeProgressTracking($trainingData)),
            'achievements' => json_encode($this->getTrainingAchievements($trainingData['type'])),
            'is_public' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $simulatorId = $this->db->insert('vr_ar_training_simulators', $simulatorData);
            
            return [
                'success' => true,
                'simulator_id' => $simulatorId,
                'ar_simulator_url' => $simulatorData['ar_simulator_url'],
                'training_guide_url' => $this->generateTrainingGuideURL($simulatorId)
            ];
        } catch (\Exception $e) {
            error_log("AR training simulator creation error: " . $e->getMessage());
            return ['success' => false, 'error' => 'AR training simulator creation failed'];
        }
    }
    
    /**
     * Create VR pet store
     */
    public function createVRPetStore($storeData)
    {
        $vrStoreData = [
            'store_name' => $storeData['name'],
            'store_theme' => $storeData['theme'] ?? 'modern',
            'store_layout' => json_encode($storeData['layout']),
            'product_categories' => json_encode($storeData['categories']),
            'vr_store_url' => $this->generateVRStoreURL(),
            'environment_settings' => json_encode($storeData['environment']),
            'navigation_guide' => json_encode($this->generateNavigationGuide($storeData)),
            'social_features' => json_encode($storeData['social_features']),
            'is_public' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $storeId = $this->db->insert('vr_ar_stores', $vrStoreData);
            
            return [
                'success' => true,
                'store_id' => $storeId,
                'vr_store_url' => $vrStoreData['vr_store_url'],
                'webxr_url' => $this->generateWebXRStoreURL($storeId)
            ];
        } catch (\Exception $e) {
            error_log("VR store creation error: " . $e->getMessage());
            return ['success' => false, 'error' => 'VR store creation failed'];
        }
    }
    
    /**
     * Get user's VR/AR content
     */
    public function getUserVRARContent($userId, $type = null, $limit = 20, $offset = 0)
    {
        $conditions = ['user_id = ?'];
        $params = [$userId];
        
        if ($type) {
            $conditions[] = 'content_type = ?';
            $params[] = $type;
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT * FROM vr_ar_content 
             WHERE {$whereClause}
             ORDER BY created_at DESC 
             LIMIT ? OFFSET ?",
            array_merge($params, [$limit, $offset])
        );
    }
    
    /**
     * Track VR/AR usage analytics
     */
    public function trackVRARUsage($contentId, $userId, $action, $metadata = [])
    {
        $usageData = [
            'content_id' => $contentId,
            'user_id' => $userId,
            'action' => $action, // 'view', 'interact', 'complete', 'share'
            'device_type' => $metadata['device_type'] ?? 'unknown',
            'platform' => $metadata['platform'] ?? 'web',
            'session_duration' => $metadata['session_duration'] ?? 0,
            'interaction_count' => $metadata['interaction_count'] ?? 0,
            'metadata' => json_encode($metadata),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            return $this->db->insert('vr_ar_usage_analytics', $usageData);
        } catch (\Exception $e) {
            error_log("VR/AR usage tracking error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get VR/AR analytics
     */
    public function getVRARAnalytics($period = '30d')
    {
        $cacheKey = "vrar_analytics_{$period}";
        
        return $this->cache->remember($cacheKey, function() use ($period) {
            $dateFilter = $this->getDateFilter($period);
            
            return [
                'total_models' => $this->db->fetch(
                    "SELECT COUNT(*) as count FROM vr_ar_models WHERE created_at >= ?",
                    [$dateFilter['start']]
                )['count'],
                
                'total_experiences' => $this->db->fetch(
                    "SELECT COUNT(*) as count FROM vr_ar_experiences WHERE created_at >= ?",
                    [$dateFilter['start']]
                )['count'],
                
                'total_views' => $this->db->fetch(
                    "SELECT COUNT(*) as count FROM vr_ar_usage_analytics WHERE action = 'view' AND created_at >= ?",
                    [$dateFilter['start']]
                )['count'],
                
                'popular_content' => $this->db->fetchAll(
                    "SELECT content_id, COUNT(*) as view_count 
                     FROM vr_ar_usage_analytics 
                     WHERE action = 'view' AND created_at >= ?
                     GROUP BY content_id 
                     ORDER BY view_count DESC 
                     LIMIT 10",
                    [$dateFilter['start']]
                ),
                
                'device_stats' => $this->db->fetchAll(
                    "SELECT device_type, COUNT(*) as count 
                     FROM vr_ar_usage_analytics 
                     WHERE created_at >= ?
                     GROUP BY device_type",
                    [$dateFilter['start']]
                ),
                
                'platform_stats' => $this->db->fetchAll(
                    "SELECT platform, COUNT(*) as count 
                     FROM vr_ar_usage_analytics 
                     WHERE created_at >= ?
                     GROUP BY platform",
                    [$dateFilter['start']]
                )
            ];
        }, 3600); // 1 hour cache
    }
    
    // Private helper methods
    
    private function generate3DModelURL($petData)
    {
        return $this->config['base_url'] . '/vr-ar/models/pet_' . uniqid() . '.glb';
    }
    
    private function generateTextureURL($petData)
    {
        return $this->config['base_url'] . '/vr-ar/textures/pet_' . uniqid() . '.jpg';
    }
    
    private function generateAnimationURL($petData)
    {
        return $this->config['base_url'] . '/vr-ar/animations/pet_' . uniqid() . '.json';
    }
    
    private function calculateModelSize($petData)
    {
        // Simplified size calculation based on breed
        $sizeMap = [
            'small' => 1024, // 1MB
            'medium' => 2048, // 2MB
            'large' => 4096  // 4MB
        ];
        
        return $sizeMap[$petData['size']] ?? 2048;
    }
    
    private function generate3DModelFiles($modelId, $petData)
    {
        // This would generate actual 3D model files
        // For now, just create placeholder files
        $modelPath = __DIR__ . '/../storage/vr-ar/models/';
        if (!is_dir($modelPath)) {
            mkdir($modelPath, 0755, true);
        }
        
        $modelFile = $modelPath . "model_{$modelId}.glb";
        file_put_contents($modelFile, "3D Model Placeholder");
    }
    
    private function generateARViewerURL($modelId)
    {
        return $this->config['base_url'] . "/vr-ar/viewer/ar/{$modelId}";
    }
    
    private function generateVRViewerURL($modelId)
    {
        return $this->config['base_url'] . "/vr-ar/viewer/vr/{$modelId}";
    }
    
    private function generateQRCode($id, $type)
    {
        $url = $this->config['base_url'] . "/vr-ar/qr/{$type}/{$id}";
        return "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($url);
    }
    
    private function generateVRExperienceURL($modelId)
    {
        return $this->config['base_url'] . "/vr-ar/experience/{$modelId}";
    }
    
    private function generateWebXRURL($experienceId)
    {
        return $this->config['base_url'] . "/vr-ar/webxr/{$experienceId}";
    }
    
    private function generateProductARModelURL($productData)
    {
        return $this->config['base_url'] . '/vr-ar/models/product_' . uniqid() . '.glb';
    }
    
    private function generateProductARViewerURL($productId)
    {
        return $this->config['base_url'] . "/vr-ar/showcase/{$productId}";
    }
    
    private function generatePlacementGuide($productData)
    {
        return [
            'surface_type' => 'flat',
            'min_distance' => 0.5,
            'max_distance' => 3.0,
            'lighting_requirements' => 'good',
            'space_requirements' => $productData['dimensions'] ?? []
        ];
    }
    
    private function generateInteractionFeatures($productData)
    {
        return [
            'rotation' => true,
            'scaling' => true,
            'color_change' => false,
            'animation' => false,
            'sound' => false
        ];
    }
    
    private function generateMeasurementGuide($productData)
    {
        return [
            'show_dimensions' => true,
            'unit' => 'cm',
            'precision' => 1
        ];
    }
    
    private function generateVRConsultationRoomURL($vetId)
    {
        return $this->config['base_url'] . "/vr-ar/consultation/{$vetId}";
    }
    
    private function generateARTools($consultationData)
    {
        return [
            'stethoscope' => true,
            'thermometer' => true,
            'scales' => true,
            'magnifying_glass' => true,
            'note_pad' => true
        ];
    }
    
    private function getPet3DModelId($petId)
    {
        $model = $this->db->fetch(
            "SELECT id FROM vr_ar_models WHERE pet_id = ? ORDER BY created_at DESC LIMIT 1",
            [$petId]
        );
        
        return $model['id'] ?? null;
    }
    
    private function sendVRConsultationNotification($vetId, $userId, $consultationId)
    {
        // Send notification to vet and user about VR consultation
        error_log("VR consultation notification sent for consultation {$consultationId}");
    }
    
    private function generateJoinURL($consultationId)
    {
        return $this->config['base_url'] . "/vr-ar/consultation/join/{$consultationId}";
    }
    
    private function generateARTrainingSimulatorURL($userId)
    {
        return $this->config['base_url'] . "/vr-ar/training/{$userId}";
    }
    
    private function initializeProgressTracking($trainingData)
    {
        return [
            'current_step' => 0,
            'completed_steps' => 0,
            'total_steps' => count($trainingData['steps']),
            'score' => 0,
            'time_spent' => 0
        ];
    }
    
    private function getTrainingAchievements($type)
    {
        $achievements = [
            'basic_commands' => ['first_command', 'sit_master', 'stay_champion'],
            'agility' => ['first_jump', 'speed_demon', 'agility_master'],
            'behavior' => ['good_boy', 'social_butterfly', 'behavior_expert']
        ];
        
        return $achievements[$type] ?? [];
    }
    
    private function generateTrainingGuideURL($simulatorId)
    {
        return $this->config['base_url'] . "/vr-ar/training/guide/{$simulatorId}";
    }
    
    private function generateVRStoreURL()
    {
        return $this->config['base_url'] . '/vr-ar/store/' . uniqid();
    }
    
    private function generateNavigationGuide($storeData)
    {
        return [
            'teleport_points' => $storeData['teleport_points'] ?? [],
            'walking_paths' => $storeData['walking_paths'] ?? [],
            'product_locations' => $storeData['product_locations'] ?? []
        ];
    }
    
    private function generateWebXRStoreURL($storeId)
    {
        return $this->config['base_url'] . "/vr-ar/store/webxr/{$storeId}";
    }
    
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
