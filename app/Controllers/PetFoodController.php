<?php

namespace App\Controllers;

use App\Models\PetFoodTracking;
use App\Models\UserPet;

class PetFoodController extends Controller
{
    public function selectPets($orderId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        // Get order details
        $db = \Core\Database::getInstance();
        $order = $db->fetch(
            "SELECT o.*, oi.product_id, oi.quantity, p.title as product_name, p.weight as product_weight
             FROM orders o
             JOIN order_items oi ON o.id = oi.order_id
             JOIN products p ON oi.product_id = p.id
             WHERE o.id = ? AND o.user_id = ? AND p.category_id IN (
                 SELECT id FROM categories WHERE name LIKE '%mama%' OR name LIKE '%food%' OR name LIKE '%feed%'
             )",
            [$orderId, \Core\Auth::user()->id]
        );

        if (!$order) {
            $this->notFound();
            return;
        }

        // Get user's pets
        $pets = $db->fetchAll(
            "SELECT * FROM user_pets WHERE user_id = ? AND is_active = 1 ORDER BY name",
            [\Core\Auth::user()->id]
        );

        $this->render('orders/select-pets', [
            'order' => $order,
            'pets' => $pets
        ]);
    }

    public function setupTracking()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $input = $_POST;
        
        if (empty($input['order_id']) || empty($input['product_id']) || empty($input['pet_ids'])) {
            $this->json(['success' => false, 'message' => 'Gerekli bilgiler eksik.'], 400);
            return;
        }

        $db = \Core\Database::getInstance();
        
        try {
            // Get order and product details
            $order = $db->fetch(
                "SELECT o.*, p.title as product_name, p.weight as product_weight 
                 FROM orders o 
                 JOIN products p ON p.id = ?
                 WHERE o.id = ? AND o.user_id = ?",
                [$input['product_id'], $input['order_id'], \Core\Auth::user()->id]
            );

            if (!$order) {
                $this->json(['success' => false, 'message' => 'Sipariş bulunamadı.'], 404);
                return;
            }

            $petIds = is_array($input['pet_ids']) ? $input['pet_ids'] : [$input['pet_ids']];
            $trackingIds = [];

            foreach ($petIds as $petId) {
                $pet = $db->fetch(
                    "SELECT * FROM user_pets WHERE id = ? AND user_id = ? AND is_active = 1",
                    [$petId, \Core\Auth::user()->id]
                );

                if (!$pet) {
                    continue;
                }

                // Calculate AI recommendations
                $dailyPortion = PetFoodTracking::calculateDailyPortion($pet, $order['product_weight']);
                $estimatedEndDate = PetFoodTracking::calculateEndDate(
                    date('Y-m-d'), 
                    $order['product_weight'], 
                    $dailyPortion
                );

                // Generate AI notes
                $aiNotes = $this->generateAINotes($pet, $dailyPortion);

                // Create tracking record
                $trackingId = $db->insert('pet_food_tracking', [
                    'user_id' => \Core\Auth::user()->id,
                    'order_id' => $input['order_id'],
                    'product_id' => $input['product_id'],
                    'pet_id' => $petId,
                    'product_name' => $order['product_name'],
                    'product_weight' => $order['product_weight'],
                    'daily_portion' => $dailyPortion,
                    'start_date' => date('Y-m-d'),
                    'estimated_end_date' => $estimatedEndDate,
                    'current_remaining_weight' => $order['product_weight'],
                    'is_active' => 1,
                    'ai_notes' => $aiNotes,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

                if ($trackingId) {
                    $trackingIds[] = $trackingId;
                    
                    // Create feeding schedule if not exists
                    $this->createFeedingSchedule($petId, $pet);
                }
            }

            if (!empty($trackingIds)) {
                $this->json([
                    'success' => true, 
                    'message' => 'Mama takibi başlatıldı! AI önerileriniz hazır.',
                    'redirect' => '/profile/food-tracking'
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'Takip oluşturulamadı.'], 500);
            }

        } catch (\Exception $e) {
            error_log("Food tracking setup error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Bir hata oluştu: ' . $e->getMessage()], 500);
        }
    }

    public function index()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $db = \Core\Database::getInstance();
        $trackings = $db->fetchAll(
            "SELECT ft.*, up.name as pet_name, up.pet_type, up.breed, up.weight as pet_weight
             FROM pet_food_tracking ft
             JOIN user_pets up ON ft.pet_id = up.id
             WHERE ft.user_id = ? AND ft.is_active = 1
             ORDER BY ft.created_at DESC",
            [\Core\Auth::user()->id]
        );

        $this->render('profile/food-tracking', ['trackings' => $trackings]);
    }

    public function show($id)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $db = \Core\Database::getInstance();
        $tracking = $db->fetch(
            "SELECT ft.*, up.name as pet_name, up.pet_type, up.breed, up.weight as pet_weight, up.photo_path
             FROM pet_food_tracking ft
             JOIN user_pets up ON ft.pet_id = up.id
             WHERE ft.id = ? AND ft.user_id = ? AND ft.is_active = 1",
            [$id, \Core\Auth::user()->id]
        );

        if (!$tracking) {
            $this->notFound();
            return;
        }

        // Get consumption logs
        $logs = $db->fetchAll(
            "SELECT * FROM pet_food_consumption_log 
             WHERE tracking_id = ? 
             ORDER BY consumption_date DESC 
             LIMIT 30",
            [$id]
        );

        $this->render('profile/food-tracking-detail', [
            'tracking' => $tracking,
            'logs' => $logs
        ]);
    }

    public function logConsumption()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $input = $_POST;
        
        if (empty($input['tracking_id']) || empty($input['consumed_weight'])) {
            $this->json(['success' => false, 'message' => 'Tüketim miktarı gerekli.'], 400);
            return;
        }

        $db = \Core\Database::getInstance();
        
        try {
            $tracking = $db->fetch(
                "SELECT * FROM pet_food_tracking WHERE id = ? AND user_id = ?",
                [$input['tracking_id'], \Core\Auth::user()->id]
            );

            if (!$tracking) {
                $this->json(['success' => false, 'message' => 'Takip kaydı bulunamadı.'], 404);
                return;
            }

            // Log consumption
            $logId = $db->insert('pet_food_consumption_log', [
                'tracking_id' => $input['tracking_id'],
                'consumption_date' => $input['consumption_date'] ?? date('Y-m-d'),
                'consumed_weight' => (float)$input['consumed_weight'],
                'notes' => $input['notes'] ?? null,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            if ($logId) {
                // Update remaining weight
                $trackingObj = new PetFoodTracking($tracking);
                $newRemaining = $trackingObj->updateRemainingWeight((float)$input['consumed_weight']);
                
                $this->json([
                    'success' => true, 
                    'message' => 'Tüketim kaydedildi.',
                    'remaining_weight' => $newRemaining
                ]);
            } else {
                $this->json(['success' => false, 'message' => 'Kayıt eklenemedi.'], 500);
            }

        } catch (\Exception $e) {
            error_log("Consumption logging error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Bir hata oluştu: ' . $e->getMessage()], 500);
        }
    }

    private function generateAINotes($pet, $dailyPortion)
    {
        $notes = [];
        
        // Age-based recommendations
        if ($pet['age_months'] && $pet['age_months'] < 12) {
            $notes[] = "Yavru hayvan - günde 3 öğün verilmesi önerilir";
        } elseif ($pet['age_months'] && $pet['age_months'] > 84) {
            $notes[] = "Yaşlı hayvan - düşük kalorili mama tercih edin";
        }
        
        // Weight-based recommendations
        if ($pet['weight']) {
            if ($pet['weight'] < 5) {
                $notes[] = "Küçük ırk - küçük porsiyonlar halinde verin";
            } elseif ($pet['weight'] > 30) {
                $notes[] = "Büyük ırk - eklem sağlığı için özel mama gerekebilir";
            }
        }
        
        // Breed-specific recommendations
        if ($pet['breed']) {
            if (stripos($pet['breed'], 'husky') !== false) {
                $notes[] = "Husky - yüksek enerji ihtiyacı, aktif beslenme gerekli";
            } elseif (stripos($pet['breed'], 'persian') !== false) {
                $notes[] = "Persian - uzun tüy bakımı için özel beslenme";
            }
        }
        
        // Activity level recommendations
        $notes[] = "Günlük önerilen porsiyon: {$dailyPortion}g";
        $notes[] = "Mama her zaman temiz su ile birlikte verilmelidir";
        
        return implode('. ', $notes);
    }

    private function createFeedingSchedule($petId, $pet)
    {
        $db = \Core\Database::getInstance();
        
        // Check if schedule already exists
        $existing = $db->fetch(
            "SELECT id FROM pet_feeding_schedule WHERE pet_id = ? AND is_active = 1",
            [$petId]
        );
        
        if (!$existing) {
            // Create default feeding schedule
            $feedingTimes = $pet['pet_type'] === 'cat' ? 
                ['08:00', '20:00'] : ['08:00', '18:00'];
            
            $db->insert('pet_feeding_schedule', [
                'pet_id' => $petId,
                'feeding_times' => json_encode($feedingTimes),
                'portion_per_meal' => 0, // Will be calculated per tracking
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
}
