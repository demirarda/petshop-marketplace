<?php

namespace Core;

/**
 * IoT Manager for V4 Features
 * Handles smart pet equipment and home automation integration
 */
class IoTManager
{
    private static $instance = null;
    private $db;
    private $cache;
    private $config;
    
    // Supported IoT device types
    private $deviceTypes = [
        'smart_feeder' => [
            'name' => 'Smart Pet Feeder',
            'features' => ['feeding_schedule', 'portion_control', 'food_level', 'remote_feeding'],
            'sensors' => ['weight', 'level', 'temperature'],
            'protocols' => ['wifi', 'bluetooth', 'zigbee']
        ],
        'gps_tracker' => [
            'name' => 'GPS Pet Tracker',
            'features' => ['location_tracking', 'geo_fencing', 'activity_monitoring', 'health_metrics'],
            'sensors' => ['gps', 'accelerometer', 'gyroscope', 'heart_rate'],
            'protocols' => ['cellular', 'gps', 'bluetooth']
        ],
        'health_monitor' => [
            'name' => 'Pet Health Monitor',
            'features' => ['heart_rate', 'temperature', 'activity_level', 'sleep_patterns'],
            'sensors' => ['heart_rate', 'temperature', 'accelerometer', 'gyroscope'],
            'protocols' => ['bluetooth', 'wifi']
        ],
        'smart_toy' => [
            'name' => 'Smart Interactive Toy',
            'features' => ['remote_control', 'auto_play', 'sound_effects', 'movement_patterns'],
            'sensors' => ['proximity', 'sound', 'motion'],
            'protocols' => ['wifi', 'bluetooth']
        ],
        'security_camera' => [
            'name' => 'Pet Security Camera',
            'features' => ['live_streaming', 'motion_detection', 'night_vision', 'two_way_audio'],
            'sensors' => ['camera', 'microphone', 'motion', 'light'],
            'protocols' => ['wifi', 'ethernet']
        ],
        'smart_door' => [
            'name' => 'Smart Pet Door',
            'features' => ['auto_lock', 'pet_recognition', 'access_control', 'entry_logs'],
            'sensors' => ['rfid', 'camera', 'motion'],
            'protocols' => ['wifi', 'rfid', 'bluetooth']
        ],
        'air_quality_monitor' => [
            'name' => 'Air Quality Monitor',
            'features' => ['air_quality_index', 'temperature', 'humidity', 'pollutant_detection'],
            'sensors' => ['temperature', 'humidity', 'air_quality', 'co2'],
            'protocols' => ['wifi', 'bluetooth']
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
     * Register IoT device
     */
    public function registerDevice($userId, $deviceData)
    {
        $device = [
            'user_id' => $userId,
            'device_name' => $deviceData['name'],
            'device_type' => $deviceData['type'],
            'device_model' => $deviceData['model'],
            'serial_number' => $deviceData['serial_number'],
            'mac_address' => $deviceData['mac_address'],
            'firmware_version' => $deviceData['firmware_version'],
            'device_key' => $this->generateDeviceKey(),
            'connection_type' => $deviceData['connection_type'], // 'wifi', 'bluetooth', 'cellular'
            'ip_address' => $deviceData['ip_address'] ?? null,
            'location' => $deviceData['location'] ?? null,
            'is_active' => 1,
            'last_seen' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $deviceId = $this->db->insert('iot_devices', $device);
            
            // Initialize device settings
            $this->initializeDeviceSettings($deviceId, $deviceData['type']);
            
            return [
                'success' => true,
                'device_id' => $deviceId,
                'device_key' => $device['device_key']
            ];
        } catch (\Exception $e) {
            error_log("IoT device registration error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Device registration failed'];
        }
    }
    
    /**
     * Send command to IoT device
     */
    public function sendDeviceCommand($deviceId, $command, $parameters = [])
    {
        $device = $this->getDevice($deviceId);
        
        if (!$device) {
            return ['success' => false, 'error' => 'Device not found'];
        }
        
        if (!$device['is_active']) {
            return ['success' => false, 'error' => 'Device is offline'];
        }
        
        $commandData = [
            'device_id' => $deviceId,
            'command' => $command,
            'parameters' => json_encode($parameters),
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $commandId = $this->db->insert('iot_device_commands', $commandData);
            
            // Send command to device via appropriate protocol
            $result = $this->executeDeviceCommand($device, $command, $parameters);
            
            // Update command status
            $this->db->update('iot_device_commands', [
                'status' => $result['success'] ? 'completed' : 'failed',
                'response' => json_encode($result),
                'completed_at' => date('Y-m-d H:i:s')
            ], 'id = ?', [$commandId]);
            
            return [
                'success' => $result['success'],
                'command_id' => $commandId,
                'response' => $result['response'] ?? null
            ];
        } catch (\Exception $e) {
            error_log("IoT device command error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Command execution failed'];
        }
    }
    
    /**
     * Receive data from IoT device
     */
    public function receiveDeviceData($deviceId, $data)
    {
        $device = $this->getDevice($deviceId);
        
        if (!$device) {
            return ['success' => false, 'error' => 'Device not found'];
        }
        
        // Validate device key
        if (!isset($data['device_key']) || $data['device_key'] !== $device['device_key']) {
            return ['success' => false, 'error' => 'Invalid device key'];
        }
        
        $sensorData = [
            'device_id' => $deviceId,
            'sensor_type' => $data['sensor_type'],
            'sensor_value' => $data['sensor_value'],
            'unit' => $data['unit'] ?? null,
            'timestamp' => $data['timestamp'] ?? date('Y-m-d H:i:s'),
            'metadata' => json_encode($data['metadata'] ?? []),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $dataId = $this->db->insert('iot_sensor_data', $sensorData);
            
            // Update device last seen
            $this->db->update('iot_devices', [
                'last_seen' => date('Y-m-d H:i:s')
            ], 'id = ?', [$deviceId]);
            
            // Process sensor data
            $this->processSensorData($deviceId, $sensorData);
            
            // Check for alerts
            $this->checkDeviceAlerts($deviceId, $sensorData);
            
            return [
                'success' => true,
                'data_id' => $dataId,
                'processed' => true
            ];
        } catch (\Exception $e) {
            error_log("IoT sensor data error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Data processing failed'];
        }
    }
    
    /**
     * Get device status and health
     */
    public function getDeviceStatus($deviceId)
    {
        $device = $this->getDevice($deviceId);
        
        if (!$device) {
            return ['success' => false, 'error' => 'Device not found'];
        }
        
        // Get recent sensor data
        $recentData = $this->db->fetchAll(
            "SELECT * FROM iot_sensor_data 
             WHERE device_id = ? 
             ORDER BY created_at DESC 
             LIMIT 10",
            [$deviceId]
        );
        
        // Get device health metrics
        $healthMetrics = $this->calculateDeviceHealth($deviceId);
        
        // Get device alerts
        $alerts = $this->getDeviceAlerts($deviceId);
        
        return [
            'success' => true,
            'device' => $device,
            'recent_data' => $recentData,
            'health_metrics' => $healthMetrics,
            'alerts' => $alerts,
            'is_online' => $this->isDeviceOnline($deviceId)
        ];
    }
    
    /**
     * Create smart feeding schedule
     */
    public function createFeedingSchedule($deviceId, $scheduleData)
    {
        $schedule = [
            'device_id' => $deviceId,
            'schedule_name' => $scheduleData['name'],
            'pet_id' => $scheduleData['pet_id'],
            'feeding_times' => json_encode($scheduleData['times']),
            'portion_size' => $scheduleData['portion_size'],
            'food_type' => $scheduleData['food_type'],
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $scheduleId = $this->db->insert('iot_feeding_schedules', $schedule);
            
            return [
                'success' => true,
                'schedule_id' => $scheduleId
            ];
        } catch (\Exception $e) {
            error_log("Feeding schedule creation error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Schedule creation failed'];
        }
    }
    
    /**
     * Create geo-fence for pet tracker
     */
    public function createGeoFence($deviceId, $fenceData)
    {
        $fence = [
            'device_id' => $deviceId,
            'fence_name' => $fenceData['name'],
            'pet_id' => $fenceData['pet_id'],
            'center_latitude' => $fenceData['center_lat'],
            'center_longitude' => $fenceData['center_lng'],
            'radius_meters' => $fenceData['radius'],
            'alert_type' => $fenceData['alert_type'], // 'entry', 'exit', 'both'
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $fenceId = $this->db->insert('iot_geo_fences', $fence);
            
            return [
                'success' => true,
                'fence_id' => $fenceId
            ];
        } catch (\Exception $e) {
            error_log("Geo-fence creation error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Geo-fence creation failed'];
        }
    }
    
    /**
     * Get pet activity analytics
     */
    public function getPetActivityAnalytics($petId, $period = '7d')
    {
        $cacheKey = "pet_activity_analytics_{$petId}_{$period}";
        
        return $this->cache->remember($cacheKey, function() use ($petId, $period) {
            $dateFilter = $this->getDateFilter($period);
            
            // Get pet's devices
            $devices = $this->db->fetchAll(
                "SELECT id FROM iot_devices WHERE user_id = (SELECT user_id FROM pets WHERE id = ?)",
                [$petId]
            );
            
            $deviceIds = array_column($devices, 'id');
            
            if (empty($deviceIds)) {
                return ['success' => false, 'error' => 'No devices found for pet'];
            }
            
            $placeholders = implode(',', array_fill(0, count($deviceIds), '?'));
            
            return [
                'activity_summary' => $this->db->fetchAll(
                    "SELECT sensor_type, AVG(sensor_value) as avg_value, 
                            MIN(sensor_value) as min_value, MAX(sensor_value) as max_value
                     FROM iot_sensor_data 
                     WHERE device_id IN ({$placeholders}) AND created_at >= ?
                     GROUP BY sensor_type",
                    array_merge($deviceIds, [$dateFilter['start']])
                ),
                
                'daily_activity' => $this->db->fetchAll(
                    "SELECT DATE(created_at) as date, 
                            COUNT(*) as data_points,
                            AVG(sensor_value) as avg_value
                     FROM iot_sensor_data 
                     WHERE device_id IN ({$placeholders}) AND created_at >= ?
                     GROUP BY DATE(created_at)
                     ORDER BY date",
                    array_merge($deviceIds, [$dateFilter['start']])
                ),
                
                'health_trends' => $this->analyzeHealthTrends($deviceIds, $dateFilter['start']),
                
                'behavior_patterns' => $this->analyzeBehaviorPatterns($deviceIds, $dateFilter['start'])
            ];
        }, 1800); // 30 minutes cache
    }
    
    /**
     * Get IoT device analytics
     */
    public function getIoTDeviceAnalytics($period = '30d')
    {
        $cacheKey = "iot_device_analytics_{$period}";
        
        return $this->cache->remember($cacheKey, function() use ($period) {
            $dateFilter = $this->getDateFilter($period);
            
            return [
                'total_devices' => $this->db->fetch(
                    "SELECT COUNT(*) as count FROM iot_devices WHERE created_at >= ?",
                    [$dateFilter['start']]
                )['count'],
                
                'devices_by_type' => $this->db->fetchAll(
                    "SELECT device_type, COUNT(*) as count 
                     FROM iot_devices 
                     WHERE created_at >= ?
                     GROUP BY device_type",
                    [$dateFilter['start']]
                ),
                
                'online_devices' => $this->db->fetch(
                    "SELECT COUNT(*) as count FROM iot_devices 
                     WHERE is_active = 1 AND last_seen >= ?",
                    [date('Y-m-d H:i:s', strtotime('-5 minutes'))]
                )['count'],
                
                'total_sensor_data' => $this->db->fetch(
                    "SELECT COUNT(*) as count FROM iot_sensor_data WHERE created_at >= ?",
                    [$dateFilter['start']]
                )['count'],
                
                'device_health' => $this->db->fetchAll(
                    "SELECT device_type, AVG(health_score) as avg_health 
                     FROM iot_device_health 
                     WHERE created_at >= ?
                     GROUP BY device_type",
                    [$dateFilter['start']]
                ),
                
                'alert_summary' => $this->db->fetchAll(
                    "SELECT alert_type, COUNT(*) as count 
                     FROM iot_device_alerts 
                     WHERE created_at >= ?
                     GROUP BY alert_type",
                    [$dateFilter['start']]
                )
            ];
        }, 3600); // 1 hour cache
    }
    
    /**
     * Process smart home automation
     */
    public function processHomeAutomation($userId, $automationData)
    {
        $automation = [
            'user_id' => $userId,
            'automation_name' => $automationData['name'],
            'trigger_conditions' => json_encode($automationData['triggers']),
            'actions' => json_encode($automationData['actions']),
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $automationId = $this->db->insert('iot_home_automations', $automation);
            
            return [
                'success' => true,
                'automation_id' => $automationId
            ];
        } catch (\Exception $e) {
            error_log("Home automation creation error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Automation creation failed'];
        }
    }
    
    // Private helper methods
    
    private function getDevice($deviceId)
    {
        return $this->db->fetch(
            "SELECT * FROM iot_devices WHERE id = ?",
            [$deviceId]
        );
    }
    
    private function generateDeviceKey()
    {
        return 'iot_' . bin2hex(random_bytes(16));
    }
    
    private function initializeDeviceSettings($deviceId, $deviceType)
    {
        $defaultSettings = $this->getDefaultDeviceSettings($deviceType);
        
        foreach ($defaultSettings as $setting) {
            $this->db->insert('iot_device_settings', [
                'device_id' => $deviceId,
                'setting_key' => $setting['key'],
                'setting_value' => $setting['value'],
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
    
    private function getDefaultDeviceSettings($deviceType)
    {
        $settings = [
            'smart_feeder' => [
                ['key' => 'auto_feeding', 'value' => 'false'],
                ['key' => 'portion_size', 'value' => '100'],
                ['key' => 'feeding_interval', 'value' => '8']
            ],
            'gps_tracker' => [
                ['key' => 'tracking_interval', 'value' => '5'],
                ['key' => 'battery_saver', 'value' => 'true'],
                ['key' => 'emergency_mode', 'value' => 'false']
            ],
            'health_monitor' => [
                ['key' => 'monitoring_interval', 'value' => '10'],
                ['key' => 'heart_rate_alerts', 'value' => 'true'],
                ['key' => 'temperature_alerts', 'value' => 'true']
            ]
        ];
        
        return $settings[$deviceType] ?? [];
    }
    
    private function executeDeviceCommand($device, $command, $parameters)
    {
        // This would send actual command to IoT device
        // For now, return mock response
        return [
            'success' => true,
            'response' => 'Command executed successfully',
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    private function processSensorData($deviceId, $sensorData)
    {
        // Process sensor data based on type
        switch ($sensorData['sensor_type']) {
            case 'temperature':
                $this->processTemperatureData($deviceId, $sensorData);
                break;
            case 'heart_rate':
                $this->processHeartRateData($deviceId, $sensorData);
                break;
            case 'activity':
                $this->processActivityData($deviceId, $sensorData);
                break;
            case 'location':
                $this->processLocationData($deviceId, $sensorData);
                break;
        }
    }
    
    private function processTemperatureData($deviceId, $sensorData)
    {
        // Analyze temperature trends and detect anomalies
        $avgTemperature = $this->getAverageSensorValue($deviceId, 'temperature', 24);
        
        if ($sensorData['sensor_value'] > $avgTemperature * 1.1) {
            $this->createDeviceAlert($deviceId, 'high_temperature', [
                'current' => $sensorData['sensor_value'],
                'average' => $avgTemperature
            ]);
        }
    }
    
    private function processHeartRateData($deviceId, $sensorData)
    {
        // Analyze heart rate patterns
        $avgHeartRate = $this->getAverageSensorValue($deviceId, 'heart_rate', 24);
        
        if ($sensorData['sensor_value'] > $avgHeartRate * 1.2) {
            $this->createDeviceAlert($deviceId, 'elevated_heart_rate', [
                'current' => $sensorData['sensor_value'],
                'average' => $avgHeartRate
            ]);
        }
    }
    
    private function processActivityData($deviceId, $sensorData)
    {
        // Track activity patterns and detect changes
        $dailyActivity = $this->getDailyActivitySum($deviceId, 'activity');
        
        if ($dailyActivity < 1000) { // Low activity threshold
            $this->createDeviceAlert($deviceId, 'low_activity', [
                'daily_activity' => $dailyActivity
            ]);
        }
    }
    
    private function processLocationData($deviceId, $sensorData)
    {
        // Check geo-fence violations
        $fences = $this->db->fetchAll(
            "SELECT * FROM iot_geo_fences WHERE device_id = ? AND is_active = 1",
            [$deviceId]
        );
        
        foreach ($fences as $fence) {
            $distance = $this->calculateDistance(
                $sensorData['metadata']['latitude'] ?? 0,
                $sensorData['metadata']['longitude'] ?? 0,
                $fence['center_latitude'],
                $fence['center_longitude']
            );
            
            if ($distance > $fence['radius_meters']) {
                $this->createDeviceAlert($deviceId, 'geo_fence_violation', [
                    'fence_name' => $fence['fence_name'],
                    'distance' => $distance,
                    'radius' => $fence['radius_meters']
                ]);
            }
        }
    }
    
    private function checkDeviceAlerts($deviceId, $sensorData)
    {
        // Check for device-specific alerts
        $device = $this->getDevice($deviceId);
        
        switch ($device['device_type']) {
            case 'smart_feeder':
                $this->checkFeederAlerts($deviceId, $sensorData);
                break;
            case 'gps_tracker':
                $this->checkTrackerAlerts($deviceId, $sensorData);
                break;
            case 'health_monitor':
                $this->checkHealthMonitorAlerts($deviceId, $sensorData);
                break;
        }
    }
    
    private function checkFeederAlerts($deviceId, $sensorData)
    {
        if ($sensorData['sensor_type'] === 'food_level' && $sensorData['sensor_value'] < 10) {
            $this->createDeviceAlert($deviceId, 'low_food_level', [
                'current_level' => $sensorData['sensor_value']
            ]);
        }
    }
    
    private function checkTrackerAlerts($deviceId, $sensorData)
    {
        if ($sensorData['sensor_type'] === 'battery_level' && $sensorData['sensor_value'] < 20) {
            $this->createDeviceAlert($deviceId, 'low_battery', [
                'battery_level' => $sensorData['sensor_value']
            ]);
        }
    }
    
    private function checkHealthMonitorAlerts($deviceId, $sensorData)
    {
        // Health-specific alert checks
        if ($sensorData['sensor_type'] === 'temperature' && $sensorData['sensor_value'] > 39.5) {
            $this->createDeviceAlert($deviceId, 'high_body_temperature', [
                'temperature' => $sensorData['sensor_value']
            ]);
        }
    }
    
    private function createDeviceAlert($deviceId, $alertType, $alertData)
    {
        $alert = [
            'device_id' => $deviceId,
            'alert_type' => $alertType,
            'alert_data' => json_encode($alertData),
            'severity' => $this->getAlertSeverity($alertType),
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $this->db->insert('iot_device_alerts', $alert);
            
            // Send notification to user
            $this->sendIoTAlertNotification($deviceId, $alertType, $alertData);
        } catch (\Exception $e) {
            error_log("Device alert creation error: " . $e->getMessage());
        }
    }
    
    private function getAlertSeverity($alertType)
    {
        $severities = [
            'high_temperature' => 'high',
            'elevated_heart_rate' => 'medium',
            'low_activity' => 'low',
            'geo_fence_violation' => 'high',
            'low_food_level' => 'medium',
            'low_battery' => 'low',
            'high_body_temperature' => 'high'
        ];
        
        return $severities[$alertType] ?? 'medium';
    }
    
    private function sendIoTAlertNotification($deviceId, $alertType, $alertData)
    {
        // Send notification to device owner
        error_log("IoT alert notification sent for device {$deviceId}: {$alertType}");
    }
    
    private function calculateDeviceHealth($deviceId)
    {
        // Calculate device health based on various factors
        $healthScore = 100;
        
        // Check last seen time
        $device = $this->getDevice($deviceId);
        $lastSeen = strtotime($device['last_seen']);
        $timeSinceLastSeen = time() - $lastSeen;
        
        if ($timeSinceLastSeen > 300) { // 5 minutes
            $healthScore -= 20;
        }
        
        // Check for recent alerts
        $recentAlerts = $this->db->fetch(
            "SELECT COUNT(*) as count FROM iot_device_alerts 
             WHERE device_id = ? AND created_at >= ? AND severity = 'high'",
            [$deviceId, date('Y-m-d H:i:s', strtotime('-1 hour'))]
        )['count'];
        
        $healthScore -= $recentAlerts * 10;
        
        return [
            'health_score' => max(0, $healthScore),
            'status' => $healthScore > 80 ? 'excellent' : ($healthScore > 60 ? 'good' : ($healthScore > 40 ? 'fair' : 'poor')),
            'last_updated' => date('Y-m-d H:i:s')
        ];
    }
    
    private function getDeviceAlerts($deviceId)
    {
        return $this->db->fetchAll(
            "SELECT * FROM iot_device_alerts 
             WHERE device_id = ? AND status = 'active'
             ORDER BY created_at DESC 
             LIMIT 10",
            [$deviceId]
        );
    }
    
    private function isDeviceOnline($deviceId)
    {
        $lastSeen = $this->db->fetch(
            "SELECT last_seen FROM iot_devices WHERE id = ?",
            [$deviceId]
        )['last_seen'];
        
        return strtotime($lastSeen) > (time() - 300); // 5 minutes
    }
    
    private function getAverageSensorValue($deviceId, $sensorType, $hours = 24)
    {
        $result = $this->db->fetch(
            "SELECT AVG(sensor_value) as avg_value FROM iot_sensor_data 
             WHERE device_id = ? AND sensor_type = ? AND created_at >= ?",
            [$deviceId, $sensorType, date('Y-m-d H:i:s', strtotime("-{$hours} hours"))]
        );
        
        return $result['avg_value'] ?? 0;
    }
    
    private function getDailyActivitySum($deviceId, $sensorType)
    {
        $result = $this->db->fetch(
            "SELECT SUM(sensor_value) as total FROM iot_sensor_data 
             WHERE device_id = ? AND sensor_type = ? AND DATE(created_at) = CURDATE()",
            [$deviceId, $sensorType]
        );
        
        return $result['total'] ?? 0;
    }
    
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Earth's radius in meters
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earthRadius * $c;
    }
    
    private function analyzeHealthTrends($deviceIds, $startDate)
    {
        $placeholders = implode(',', array_fill(0, count($deviceIds), '?'));
        
        return $this->db->fetchAll(
            "SELECT sensor_type, DATE(created_at) as date, AVG(sensor_value) as avg_value
             FROM iot_sensor_data 
             WHERE device_id IN ({$placeholders}) AND created_at >= ?
             GROUP BY sensor_type, DATE(created_at)
             ORDER BY date",
            array_merge($deviceIds, [$startDate])
        );
    }
    
    private function analyzeBehaviorPatterns($deviceIds, $startDate)
    {
        $placeholders = implode(',', array_fill(0, count($deviceIds), '?'));
        
        return $this->db->fetchAll(
            "SELECT HOUR(created_at) as hour, AVG(sensor_value) as avg_value
             FROM iot_sensor_data 
             WHERE device_id IN ({$placeholders}) AND sensor_type = 'activity' AND created_at >= ?
             GROUP BY HOUR(created_at)
             ORDER BY hour",
            array_merge($deviceIds, [$startDate])
        );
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
