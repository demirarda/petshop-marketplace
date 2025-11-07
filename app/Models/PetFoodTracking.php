<?php

namespace App\Models;

class PetFoodTracking extends Model
{
    protected $table = 'pet_food_tracking';
    protected $fillable = [
        'user_id', 'order_id', 'product_id', 'pet_id', 'product_name', 
        'product_weight', 'daily_portion', 'start_date', 'estimated_end_date',
        'current_remaining_weight', 'is_active', 'ai_notes', 'created_at', 'updated_at'
    ];

    public function user()
    {
        return User::find($this->user_id);
    }

    public function pet()
    {
        return UserPet::find($this->pet_id);
    }

    public function product()
    {
        return Product::find($this->product_id);
    }

    public function consumptionLogs()
    {
        $db = \Core\Database::getInstance();
        return $db->fetchAll(
            "SELECT * FROM pet_food_consumption_log WHERE tracking_id = ? ORDER BY consumption_date DESC",
            [$this->id]
        );
    }

    public function getDaysRemaining()
    {
        $endDate = new \DateTime($this->estimated_end_date);
        $today = new \DateTime();
        $diff = $today->diff($endDate);
        return $diff->days;
    }

    public function getConsumptionPercentage()
    {
        $consumed = $this->product_weight - $this->current_remaining_weight;
        return ($consumed / $this->product_weight) * 100;
    }

    public function getDailyConsumptionAverage()
    {
        $db = \Core\Database::getInstance();
        $logs = $db->fetchAll(
            "SELECT consumed_weight FROM pet_food_consumption_log 
             WHERE tracking_id = ? AND consumption_date >= date('now', '-7 days')",
            [$this->id]
        );
        
        if (empty($logs)) {
            return 0;
        }
        
        $totalConsumed = array_sum(array_column($logs, 'consumed_weight'));
        $days = count($logs);
        
        return $days > 0 ? $totalConsumed / $days : 0;
    }

    public function updateRemainingWeight($consumedWeight)
    {
        $newRemaining = max(0, $this->current_remaining_weight - $consumedWeight);
        
        $db = \Core\Database::getInstance();
        $db->update('pet_food_tracking', [
            'current_remaining_weight' => $newRemaining,
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$this->id]);
        
        $this->current_remaining_weight = $newRemaining;
        
        // Check if food is running low
        $this->checkLowStock();
        
        return $newRemaining;
    }

    private function checkLowStock()
    {
        $percentage = $this->getConsumptionPercentage();
        
        if ($percentage >= 80 && $percentage < 90) {
            $this->createNotification('low_stock', 'Mama stokunuz %20\'nin altına düştü. Yeni mama siparişi vermeyi düşünün.');
        } elseif ($percentage >= 90) {
            $this->createNotification('almost_empty', 'Mama stokunuz çok azaldı! Hemen yeni mama siparişi verin.');
        }
    }

    private function createNotification($type, $message)
    {
        $db = \Core\Database::getInstance();
        
        // Check if notification already exists
        $existing = $db->fetch(
            "SELECT id FROM pet_food_notifications 
             WHERE tracking_id = ? AND notification_type = ? AND is_sent = 0",
            [$this->id, $type]
        );
        
        if (!$existing) {
            $db->insert('pet_food_notifications', [
                'tracking_id' => $this->id,
                'notification_type' => $type,
                'message' => $message,
                'scheduled_date' => date('Y-m-d H:i:s'),
                'is_sent' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    public static function calculateDailyPortion($pet, $productWeight)
    {
        $db = \Core\Database::getInstance();
        
        // Get AI recommendations based on pet characteristics
        $recommendation = $db->fetch(
            "SELECT * FROM ai_feeding_recommendations 
             WHERE pet_type = ? 
             AND (breed IS NULL OR breed = ? OR breed = '')
             AND (age_months IS NULL OR age_months <= ?)
             AND (weight_range_min IS NULL OR weight_range_min <= ?)
             AND (weight_range_max IS NULL OR weight_range_max >= ?)
             ORDER BY 
                CASE WHEN breed = ? THEN 1 ELSE 2 END,
                CASE WHEN age_months IS NOT NULL THEN 1 ELSE 2 END
             LIMIT 1",
            [
                $pet['pet_type'],
                $pet['breed'] ?? '',
                $pet['age_months'] ?? 12,
                $pet['weight'] ?? 5,
                $pet['weight'] ?? 5,
                $pet['breed'] ?? ''
            ]
        );
        
        if ($recommendation) {
            $basePortion = $recommendation['recommended_daily_portion'];
            
            // Adjust based on pet's actual weight
            $weightFactor = 1.0;
            if ($pet['weight']) {
                $expectedWeight = ($recommendation['weight_range_min'] + $recommendation['weight_range_max']) / 2;
                $weightFactor = $pet['weight'] / $expectedWeight;
                $weightFactor = max(0.5, min(2.0, $weightFactor)); // Limit between 0.5x and 2x
            }
            
            // Adjust based on age
            $ageFactor = 1.0;
            if ($pet['age_months'] && $pet['age_months'] < 12) {
                $ageFactor = 1.2; // Puppies need more food
            } elseif ($pet['age_months'] && $pet['age_months'] > 84) { // 7+ years
                $ageFactor = 0.8; // Senior pets need less
            }
            
            $finalPortion = $basePortion * $weightFactor * $ageFactor;
            
            return round($finalPortion, 1);
        }
        
        // Fallback calculation
        $basePortion = 50; // Default 50g per day
        if ($pet['weight']) {
            $basePortion = $pet['weight'] * 3; // 3g per kg body weight
        }
        
        return round($basePortion, 1);
    }

    public static function calculateEndDate($startDate, $totalWeight, $dailyPortion)
    {
        $start = new \DateTime($startDate);
        $days = floor(($totalWeight * 1000) / $dailyPortion); // Convert kg to grams
        $start->add(new \DateInterval('P' . $days . 'D'));
        
        return $start->format('Y-m-d');
    }

    public function getFeedingSchedule()
    {
        $db = \Core\Database::getInstance();
        $schedule = $db->fetch(
            "SELECT * FROM pet_feeding_schedule WHERE pet_id = ? AND is_active = 1",
            [$this->pet_id]
        );
        
        if ($schedule) {
            return json_decode($schedule['feeding_times'], true);
        }
        
        // Default feeding times based on pet type
        $pet = $this->pet();
        if ($pet && $pet['pet_type'] === 'cat') {
            return ['08:00', '20:00']; // Cats: morning and evening
        } else {
            return ['08:00', '18:00']; // Dogs: morning and evening
        }
    }

    public function getNextFeedingTime()
    {
        $schedule = $this->getFeedingSchedule();
        $now = new \DateTime();
        $currentTime = $now->format('H:i');
        
        foreach ($schedule as $time) {
            if ($time > $currentTime) {
                return $time;
            }
        }
        
        // If no more feedings today, return first time tomorrow
        return $schedule[0];
    }

    public function shouldSendFeedingReminder()
    {
        $nextFeeding = $this->getNextFeedingTime();
        $now = new \DateTime();
        $nextFeedingTime = new \DateTime($now->format('Y-m-d') . ' ' . $nextFeeding);
        
        // Send reminder 30 minutes before feeding time
        $reminderTime = clone $nextFeedingTime;
        $reminderTime->sub(new \DateInterval('PT30M'));
        
        return $now >= $reminderTime && $now < $nextFeedingTime;
    }
}
