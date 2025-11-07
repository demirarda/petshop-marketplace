<?php

namespace App\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentSlot;
use App\Models\Vet;
use App\Models\Notification;

class AdvancedAppointmentController extends Controller
{
    public function generateSlots($vetId)
    {
        if (!$this->requireVet()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'date' => 'required|date|after_or_equal:today',
            'duration' => 'required|integer|min:15|max:120',
            'max_per_slot' => 'required|integer|min:1|max:5'
        ];

        if (!$this->validate($data, $rules)) {
            $this->json(['success' => false, 'errors' => $this->getValidationErrors()], 400);
            return;
        }

        $vet = Vet::find($vetId);
        if (!$vet || $vet->user_id != $this->user->id) {
            $this->json(['success' => false, 'message' => 'Veteriner bulunamadı.'], 404);
            return;
        }

        // Delete existing slots for this date
        $this->db->delete(
            'appointment_slots',
            'vet_id = ? AND date = ?',
            [$vetId, $data['date']]
        );

        // Generate new slots
        $slots = AppointmentSlot::generateSlots($vetId, $data['date']);
        
        if ($slots) {
            // Update slot settings
            foreach ($slots as $slot) {
                $slot->max_appointments = $data['max_per_slot'];
                $slot->duration_minutes = $data['duration'];
                $slot->save();
            }
        }

        $this->json([
            'success' => true,
            'message' => 'Randevu slotları oluşturuldu.',
            'slot_count' => count($slots)
        ]);
    }

    public function blockSlots($vetId)
    {
        if (!$this->requireVet()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'slot_ids' => 'required|array',
            'reason' => 'required|min:5|max:200'
        ];

        if (!$this->validate($data, $rules)) {
            $this->json(['success' => false, 'errors' => $this->getValidationErrors()], 400);
            return;
        }

        $vet = Vet::find($vetId);
        if (!$vet || $vet->user_id != $this->user->id) {
            $this->json(['success' => false, 'message' => 'Veteriner bulunamadı.'], 404);
            return;
        }

        $blockedCount = 0;
        foreach ($data['slot_ids'] as $slotId) {
            $slot = AppointmentSlot::find($slotId);
            if ($slot && $slot->vet_id == $vetId) {
                if ($slot->block($data['reason'])) {
                    $blockedCount++;
                    
                    // Cancel existing appointments in blocked slots
                    $this->cancelAppointmentsInSlot($slot);
                }
            }
        }

        $this->json([
            'success' => true,
            'message' => "{$blockedCount} slot engellendi.",
            'blocked_count' => $blockedCount
        ]);
    }

    public function unblockSlots($vetId)
    {
        if (!$this->requireVet()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'slot_ids' => 'required|array'
        ];

        if (!$this->validate($data, $rules)) {
            $this->json(['success' => false, 'errors' => $this->getValidationErrors()], 400);
            return;
        }

        $vet = Vet::find($vetId);
        if (!$vet || $vet->user_id != $this->user->id) {
            $this->json(['success' => false, 'message' => 'Veteriner bulunamadı.'], 404);
            return;
        }

        $unblockedCount = 0;
        foreach ($data['slot_ids'] as $slotId) {
            $slot = AppointmentSlot::find($slotId);
            if ($slot && $slot->vet_id == $vetId) {
                if ($slot->unblock()) {
                    $unblockedCount++;
                }
            }
        }

        $this->json([
            'success' => true,
            'message' => "{$unblockedCount} slot açıldı.",
            'unblocked_count' => $unblockedCount
        ]);
    }

    public function getSlots($vetId)
    {
        $date = $_GET['date'] ?? date('Y-m-d');
        $duration = (int)($_GET['duration'] ?? 30);

        $vet = Vet::find($vetId);
        if (!$vet) {
            $this->json(['success' => false, 'message' => 'Veteriner bulunamadı.'], 404);
            return;
        }

        $slots = AppointmentSlot::getAvailableSlots($vetId, $date, $duration);

        $this->json([
            'success' => true,
            'data' => $slots
        ]);
    }

    public function bookAdvancedAppointment()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'vet_id' => 'required|integer',
            'slot_id' => 'required|integer',
            'pet_name' => 'required|min:2|max:50',
            'pet_type' => 'required|min:2|max:30',
            'pet_breed' => 'max:50',
            'pet_age_months' => 'integer|min:1|max:240',
            'notes' => 'max:500'
        ];

        if (!$this->validate($data, $rules)) {
            $this->json(['success' => false, 'errors' => $this->getValidationErrors()], 400);
            return;
        }

        $slot = AppointmentSlot::find($data['slot_id']);
        if (!$slot || !$slot->canBookAppointment()) {
            $this->json(['success' => false, 'message' => 'Bu slot müsait değil.'], 400);
            return;
        }

        // Check for existing appointments in the same time slot
        $existingAppointment = Appointment::first('user_id', '=', $this->user->id)
                                         ->where('start_time', '=', $slot->date . ' ' . $slot->start_time);

        if ($existingAppointment) {
            $this->json(['success' => false, 'message' => 'Bu saatte zaten bir randevunuz var.'], 400);
            return;
        }

        // Create appointment
        $appointment = new Appointment([
            'vet_id' => $data['vet_id'],
            'user_id' => $this->user->id,
            'start_time' => $slot->date . ' ' . $slot->start_time,
            'end_time' => $slot->date . ' ' . $slot->end_time,
            'duration_minutes' => $slot->duration_minutes,
            'status' => 'pending',
            'pet_name' => $data['pet_name'],
            'pet_type' => $data['pet_type'],
            'pet_breed' => $data['pet_breed'] ?? null,
            'pet_age_months' => $data['pet_age_months'] ?? null,
            'notes' => $data['notes'] ?? null
        ]);

        if ($appointment->save()) {
            // Update slot
            $slot->incrementAppointments();

            // Send notification to vet
            Notification::createForUser(
                $slot->vet()->user_id,
                'new_appointment',
                'Yeni Randevu',
                $this->user->name . ' yeni bir randevu aldı.',
                [
                    'appointment_id' => $appointment->id,
                    'user_name' => $this->user->name,
                    'pet_name' => $data['pet_name'],
                    'appointment_time' => $appointment->getFormattedStartTime()
                ]
            );

            $this->json([
                'success' => true,
                'message' => 'Randevunuz başarıyla alındı.',
                'appointment_id' => $appointment->id
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Randevu oluşturulamadı.'], 500);
        }
    }

    public function markNoShow($appointmentId)
    {
        if (!$this->requireVet()) {
            return;
        }

        $appointment = Appointment::find($appointmentId);
        if (!$appointment) {
            $this->json(['success' => false, 'message' => 'Randevu bulunamadı.'], 404);
            return;
        }

        // Check if vet owns this appointment
        if ($appointment->vet()->user_id != $this->user->id) {
            $this->json(['success' => false, 'message' => 'Bu randevuya erişim yetkiniz yok.'], 403);
            return;
        }

        if (!$appointment->canBeCompleted()) {
            $this->json(['success' => false, 'message' => 'Bu randevu no-show olarak işaretlenemez.'], 400);
            return;
        }

        if ($appointment->markAsNoShow()) {
            // Send notification to user
            Notification::createForUser(
                $appointment->user_id,
                'appointment_no_show',
                'Randevuya Gelinmedi',
                'Randevunuza gelmediğiniz için no-show olarak işaretlendi.',
                [
                    'appointment_id' => $appointment->id,
                    'appointment_time' => $appointment->getFormattedStartTime()
                ]
            );

            $this->json([
                'success' => true,
                'message' => 'Randevu no-show olarak işaretlendi.'
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'İşlem başarısız.'], 500);
        }
    }

    public function cancelWithRules($appointmentId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $appointment = Appointment::find($appointmentId);
        if (!$appointment || $appointment->user_id != $this->user->id) {
            $this->json(['success' => false, 'message' => 'Randevu bulunamadı.'], 404);
            return;
        }

        $data = $_POST;
        $rules = [
            'reason' => 'required|min:5|max:200'
        ];

        if (!$this->validate($data, $rules)) {
            $this->json(['success' => false, 'errors' => $this->getValidationErrors()], 400);
            return;
        }

        // Check cancellation rules
        $cancellationRules = $this->getCancellationRules($appointment);
        
        if (!$cancellationRules['can_cancel']) {
            $this->json([
                'success' => false, 
                'message' => $cancellationRules['message']
            ], 400);
            return;
        }

        if ($appointment->cancel($this->user->id, $data['reason'])) {
            // Update slot
            $slot = AppointmentSlot::first('vet_id', '=', $appointment->vet_id)
                                  ->where('date', '=', date('Y-m-d', strtotime($appointment->start_time)))
                                  ->where('start_time', '=', date('H:i', strtotime($appointment->start_time)));
            
            if ($slot) {
                $slot->decrementAppointments();
            }

            // Send notification to vet
            Notification::createForUser(
                $appointment->vet()->user_id,
                'appointment_cancelled',
                'Randevu İptal Edildi',
                $this->user->name . ' randevusunu iptal etti.',
                [
                    'appointment_id' => $appointment->id,
                    'user_name' => $this->user->name,
                    'pet_name' => $appointment->pet_name,
                    'cancellation_reason' => $data['reason']
                ]
            );

            $this->json([
                'success' => true,
                'message' => 'Randevunuz iptal edildi.'
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'İptal işlemi başarısız.'], 500);
        }
    }

    private function cancelAppointmentsInSlot($slot)
    {
        $appointments = Appointment::where('vet_id', '=', $slot->vet_id)
                                 ->where('start_time', '>=', $slot->date . ' ' . $slot->start_time)
                                 ->where('end_time', '<=', $slot->date . ' ' . $slot->end_time)
                                 ->where('status', 'IN', ['pending', 'confirmed']);

        foreach ($appointments as $appointment) {
            $appointment->cancel(
                $slot->vet()->user_id, 
                'Slot engellendi: ' . $slot->block_reason
            );

            // Send notification to user
            Notification::createForUser(
                $appointment->user_id,
                'appointment_cancelled_by_vet',
                'Randevu İptal Edildi',
                'Veterineriniz tarafından randevunuz iptal edildi.',
                [
                    'appointment_id' => $appointment->id,
                    'cancellation_reason' => $slot->block_reason
                ]
            );
        }
    }

    private function getCancellationRules($appointment)
    {
        $appointmentTime = strtotime($appointment->start_time);
        $currentTime = time();
        $hoursUntilAppointment = ($appointmentTime - $currentTime) / 3600;

        // Cancellation rules
        if ($hoursUntilAppointment < 2) {
            return [
                'can_cancel' => false,
                'message' => 'Randevu saatinden 2 saat öncesine kadar iptal edebilirsiniz.'
            ];
        }

        if ($hoursUntilAppointment < 24) {
            return [
                'can_cancel' => true,
                'message' => 'Randevu iptal edilebilir.',
                'penalty' => 'Geç iptal'
            ];
        }

        return [
            'can_cancel' => true,
            'message' => 'Randevu iptal edilebilir.',
            'penalty' => false
        ];
    }

    private function getValidationErrors()
    {
        return $_SESSION['errors'] ?? [];
    }

    private function db()
    {
        return \Core\Database::getInstance();
    }
}
