<?php

namespace App\Controllers;

use App\Models\Vet;
use App\Models\AppointmentSlot;

class AppointmentSlotController extends Controller
{
    public function generateSlots($vetId, $days = 7)
    {
        $vet = Vet::find($vetId);
        if (!$vet) {
            $this->json(['success' => false, 'message' => 'Veteriner bulunamadı.'], 404);
            return;
        }

        if (!$vet->working_hours) {
            $this->json(['success' => false, 'message' => 'Veteriner çalışma saatleri tanımlanmamış.'], 400);
            return;
        }

        $hours = json_decode($vet->working_hours, true);
        if (!$hours) {
            $this->json(['success' => false, 'message' => 'Geçersiz çalışma saatleri formatı.'], 400);
            return;
        }

        $db = \Core\Database::getInstance();
        $generatedCount = 0;
        $skippedCount = 0;

        // Generate slots for the next N days
        for ($i = 0; $i < $days; $i++) {
            $date = date('Y-m-d', strtotime("+{$i} days"));
            $dayName = strtolower(date('l', strtotime($date)));

            // Check if vet works on this day
            if (!isset($hours[$dayName]) || $hours[$dayName]['closed']) {
                $skippedCount++;
                continue;
            }

            $startTime = $hours[$dayName]['start'];
            $endTime = $hours[$dayName]['end'];
            $duration = 30; // 30 minutes per slot

            // Check if slots already exist for this date
            $existingSlots = $db->fetchAll(
                "SELECT COUNT(*) as count FROM appointment_slots WHERE vet_id = ? AND date = ?",
                [$vetId, $date]
            );

            if ($existingSlots[0]['count'] > 0) {
                $skippedCount++;
                continue;
            }

            // Generate time slots
            $currentTime = $startTime;
            while ($currentTime < $endTime) {
                $endSlotTime = date('H:i', strtotime($currentTime . ' +' . $duration . ' minutes'));
                
                // Don't create slot if it would exceed working hours
                if ($endSlotTime > $endTime) {
                    break;
                }

                // Create slot
                $slot = new AppointmentSlot([
                    'vet_id' => $vetId,
                    'date' => $date,
                    'start_time' => $currentTime,
                    'end_time' => $endSlotTime,
                    'duration_minutes' => $duration,
                    'is_available' => 1,
                    'is_blocked' => 0,
                    'max_appointments' => 1,
                    'current_appointments' => 0,
                    'created_at' => date('Y-m-d H:i:s')
                ]);

                if ($slot->save()) {
                    $generatedCount++;
                }

                // Move to next slot
                $currentTime = $endSlotTime;
            }
        }

        $this->json([
            'success' => true,
            'message' => "{$generatedCount} randevu saati oluşturuldu.",
            'generated_count' => $generatedCount,
            'skipped_count' => $skippedCount
        ]);
    }

    public function clearSlots($vetId, $days = 7)
    {
        $vet = Vet::find($vetId);
        if (!$vet) {
            $this->json(['success' => false, 'message' => 'Veteriner bulunamadı.'], 404);
            return;
        }

        $db = \Core\Database::getInstance();
        
        // Clear future slots
        $result = $db->query(
            "DELETE FROM appointment_slots WHERE vet_id = ? AND date >= date('now') AND date <= date('now', '+{$days} days')",
            [$vetId]
        );

        if ($result) {
            $deletedCount = $db->getLastInsertRowId();
            $this->json([
                'success' => true,
                'message' => 'Randevu saatleri temizlendi.',
                'deleted_count' => $deletedCount
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Randevu saatleri temizlenirken bir hata oluştu.'], 500);
        }
    }

    public function regenerateSlots($vetId, $days = 7)
    {
        // First clear existing slots
        $this->clearSlots($vetId, $days);
        
        // Then generate new ones
        $this->generateSlots($vetId, $days);
    }

    // Test method without auth
    public function testGenerateSlots($vetId = 1)
    {
        $vet = Vet::find($vetId);
        if (!$vet) {
            echo "Veteriner bulunamadı.\n";
            return;
        }

        if (!$vet->working_hours) {
            echo "Çalışma saatleri tanımlanmamış.\n";
            return;
        }

        $hours = json_decode($vet->working_hours, true);
        if (!$hours) {
            echo "Geçersiz çalışma saatleri formatı.\n";
            return;
        }

        echo "Veteriner: " . $vet->clinic_name . "\n";
        echo "Çalışma saatleri:\n";
        
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        $dayNames = ['Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi', 'Pazar'];
        
        foreach ($days as $index => $day) {
            if (isset($hours[$day])) {
                if ($hours[$day]['closed']) {
                    echo "- {$dayNames[$index]}: Kapalı\n";
                } else {
                    echo "- {$dayNames[$index]}: {$hours[$day]['start']} - {$hours[$day]['end']}\n";
                }
            }
        }

        // Generate slots for today and tomorrow
        $db = \Core\Database::getInstance();
        $generatedCount = 0;

        for ($i = 0; $i < 2; $i++) {
            $date = date('Y-m-d', strtotime("+{$i} days"));
            $dayName = strtolower(date('l', strtotime($date)));

            if (!isset($hours[$dayName]) || $hours[$dayName]['closed']) {
                echo "Bugün {$dayNames[array_search($dayName, $days)]} - Kapalı\n";
                continue;
            }

            $startTime = $hours[$dayName]['start'];
            $endTime = $hours[$dayName]['end'];
            $duration = 30;

            echo "\n{$date} ({$dayNames[array_search($dayName, $days)]}) için slot'lar:\n";

            $currentTime = $startTime;
            while ($currentTime < $endTime) {
                $endSlotTime = date('H:i', strtotime($currentTime . ' +' . $duration . ' minutes'));
                
                if ($endSlotTime > $endTime) {
                    break;
                }

                $slot = new AppointmentSlot([
                    'vet_id' => $vetId,
                    'date' => $date,
                    'start_time' => $currentTime,
                    'end_time' => $endSlotTime,
                    'duration_minutes' => $duration,
                    'is_available' => 1,
                    'is_blocked' => 0,
                    'max_appointments' => 1,
                    'current_appointments' => 0,
                    'created_at' => date('Y-m-d H:i:s')
                ]);

                if ($slot->save()) {
                    echo "- {$currentTime} - {$endSlotTime}\n";
                    $generatedCount++;
                }

                $currentTime = $endSlotTime;
            }
        }

        echo "\nToplam {$generatedCount} slot oluşturuldu.\n";
    }
}
