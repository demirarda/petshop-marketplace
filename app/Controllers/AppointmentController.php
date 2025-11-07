<?php

namespace App\Controllers;

use App\Models\Appointment;
use App\Models\Vet;
use App\Models\AppointmentSlot;

class AppointmentController extends Controller
{
    public function index()
    {
        // Get all vets for appointment booking
        $db = \Core\Database::getInstance();
        $vetResults = $db->fetchAll("SELECT * FROM vets WHERE is_active = 1 ORDER BY clinic_name");
        
        $vets = array_map(function($row) {
            return (object) $row;
        }, $vetResults);

        // Check if request wants JSON
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        if (strpos($acceptHeader, 'application/json') !== false || (isset($_GET['format']) && $_GET['format'] === 'json')) {
            header('Content-Type: application/json');
            // Convert objects to arrays for JSON encoding
            $vetsArray = array_map(function($vet) {
                return (array) $vet;
            }, $vets);
            echo json_encode([
                'success' => true,
                'vets' => $vetsArray
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $data = [
            'vets' => $vets
        ];

        \Core\View::render('appointments/index', $data, [
            'title' => 'Veteriner Randevuları',
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Veteriner randevusu alın',
            'user' => \Core\Auth::user()
        ]);
    }

    public function showVet($vetId)
    {
        $db = \Core\Database::getInstance();
        $vetResult = $db->fetch("SELECT * FROM vets WHERE id = ? AND is_active = 1", [$vetId]);
        if (!$vetResult) {
            // Check if request wants JSON
            $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
            if (strpos($acceptHeader, 'application/json') !== false || (isset($_GET['format']) && $_GET['format'] === 'json')) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Veteriner bulunamadı'
                ], JSON_UNESCAPED_UNICODE);
                return;
            }
            $this->notFound();
            return;
        }
        $vet = (object) $vetResult;

        // Get available slots for the next 7 days
        $db = \Core\Database::getInstance();
        $slots = $db->fetchAll(
            "SELECT * FROM appointment_slots WHERE vet_id = ? AND date >= date('now') AND date <= date('now', '+7 days') AND is_available = 1 ORDER BY date, start_time",
            [$vetId]
        );

        // Check if request wants JSON
        $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
        if (strpos($acceptHeader, 'application/json') !== false || (isset($_GET['format']) && $_GET['format'] === 'json')) {
            header('Content-Type: application/json');
            // Convert objects to arrays for JSON encoding
            $vetArray = (array) $vet;
            $slotsArray = array_map(function($slot) {
                return (array) $slot;
            }, $slots);
            echo json_encode([
                'success' => true,
                'vet' => $vetArray,
                'slots' => $slotsArray
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $data = [
            'vet' => $vet,
            'slots' => $slots
        ];

        \Core\View::render('appointments/show-vet', $data, [
            'title' => $vet->clinic_name . ' - Veteriner',
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Veteriner randevusu alın',
            'user' => \Core\Auth::user()
        ]);
    }

    public function book()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'vet_id' => 'required|integer',
            'slot_id' => 'required|integer',
            'pet_id' => 'required|integer',
            'reason' => 'required|string|max:500',
            'phone' => 'required|string|max:20'
        ];

        if (!$this->validate($data, $rules)) {
            $this->json(['success' => false, 'message' => 'Geçersiz veri.'], 400);
            return;
        }

        // Check if slot is still available
        $slot = AppointmentSlot::find($data['slot_id']);
        if (!$slot || !$slot->is_available || $slot->vet_id != $data['vet_id']) {
            $this->json(['success' => false, 'message' => 'Bu randevu saati artık müsait değil.'], 400);
            return;
        }

        // Check if user already has an appointment at this time
        $db = \Core\Database::getInstance();
        $existingAppointment = $db->fetch(
            "SELECT * FROM appointments WHERE user_id = ? AND slot_id = ?",
            [\Core\Auth::user()->id, $data['slot_id']]
        );

        if ($existingAppointment) {
            $this->json(['success' => false, 'message' => 'Bu saat için zaten bir randevunuz var.'], 400);
            return;
        }

        // Get pet information
        $db = \Core\Database::getInstance();
        $pet = $db->fetch("SELECT * FROM user_pets WHERE id = ? AND user_id = ?", [$data['pet_id'], \Core\Auth::user()->id]);
        
        if (!$pet) {
            $this->json(['success' => false, 'message' => 'Hayvan bulunamadı.'], 400);
            return;
        }

        // Get slot information
        $slotInfo = $db->fetch("SELECT * FROM appointment_slots WHERE id = ?", [$data['slot_id']]);
        
        // Create appointment
        $appointment = new Appointment([
            'user_id' => \Core\Auth::user()->id,
            'vet_id' => $data['vet_id'],
            'slot_id' => $data['slot_id'],
            'pet_id' => $data['pet_id'],
            'start_time' => $slotInfo['date'] . ' ' . $slotInfo['start_time'],
            'end_time' => $slotInfo['date'] . ' ' . $slotInfo['end_time'],
            'duration_minutes' => 30,
            'pet_name' => $pet['name'],
            'pet_type' => $pet['pet_type'],
            'pet_breed' => $pet['breed'],
            'pet_age_months' => $pet['birth_date'] ? floor((time() - strtotime($pet['birth_date'])) / (365 * 24 * 60 * 60)) * 12 : null,
            'notes' => $data['reason'],
            'status' => 'confirmed',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        if ($appointment->save()) {
            // Mark slot as unavailable
            $slot->is_available = 0;
            $slot->save();

            $this->json([
                'success' => true,
                'message' => 'Randevunuz başarıyla oluşturuldu.',
                'appointment_id' => $appointment->id
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Randevu oluşturulurken bir hata oluştu.'], 500);
        }
    }

    public function myAppointments()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $db = \Core\Database::getInstance();
        $appointments = $db->fetchAll(
            "SELECT a.*, v.clinic_name, v.address, v.phone as vet_phone,
                    date(a.start_time) as date, time(a.start_time) as time,
                    a.pet_age_months as pet_age, a.notes as reason
             FROM appointments a
             JOIN vets v ON a.vet_id = v.id
             WHERE a.user_id = ? AND a.status != 'cancelled'
             ORDER BY a.start_time DESC",
            [\Core\Auth::user()->id]
        );

        $cancelledAppointments = $db->fetchAll(
            "SELECT a.*, v.clinic_name, v.address, v.phone as vet_phone,
                    date(a.start_time) as date, time(a.start_time) as time,
                    a.pet_age_months as pet_age, a.notes as reason,
                    a.cancelled_at
             FROM appointments a
             JOIN vets v ON a.vet_id = v.id
             WHERE a.user_id = ? AND a.status = 'cancelled'
             ORDER BY a.cancelled_at DESC",
            [\Core\Auth::user()->id]
        );

        $data = [
            'appointments' => $appointments,
            'cancelledAppointments' => $cancelledAppointments
        ];

        $this->render('appointments.my-appointments', $data);
    }

    public function cancel($appointmentId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $appointment = Appointment::find($appointmentId);
        if (!$appointment || $appointment->user_id != \Core\Auth::user()->id) {
            $this->json(['success' => false, 'message' => 'Randevu bulunamadı.'], 404);
            return;
        }

        if ($appointment->status === 'cancelled') {
            $this->json(['success' => false, 'message' => 'Bu randevu zaten iptal edilmiş.'], 400);
            return;
        }

        // Check if appointment can be cancelled (at least 2 hours before)
        $appointmentDateTime = $appointment->start_time;
        $twoHoursBefore = date('Y-m-d H:i:s', strtotime('-2 hours', strtotime($appointmentDateTime)));

        if (date('Y-m-d H:i:s') > $twoHoursBefore) {
            $this->json(['success' => false, 'message' => 'Randevu saatinden en az 2 saat önce iptal edebilirsiniz.'], 400);
            return;
        }

        // Cancel appointment
        $db = \Core\Database::getInstance();
        $result = $db->query(
            "UPDATE appointments SET status = 'cancelled', cancelled_at = ? WHERE id = ?",
            [date('Y-m-d H:i:s'), $appointmentId]
        );

        if ($result) {
            $this->json([
                'success' => true,
                'message' => 'Randevu başarıyla iptal edildi.'
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Randevu iptal edilirken bir hata oluştu.'], 500);
        }
    }
}
