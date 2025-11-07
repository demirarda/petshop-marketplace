<?php

namespace App\Models;

class AppointmentSlot extends Model
{
    protected $table = 'appointment_slots';
    protected $fillable = [
        'vet_id', 'date', 'start_time', 'end_time', 'duration_minutes',
        'is_available', 'is_blocked', 'block_reason', 'max_appointments',
        'current_appointments', 'created_at', 'updated_at'
    ];

    // Explicit property declarations to avoid deprecation warnings
    public $id;
    public $vet_id;
    public $date;
    public $start_time;
    public $end_time;
    public $duration_minutes;
    public $is_available;
    public $is_blocked;
    public $block_reason;
    public $max_appointments;
    public $current_appointments;
    public $created_at;
    public $updated_at;

    public function vet()
    {
        return Vet::find($this->vet_id);
    }

    public function appointments()
    {
        return Appointment::where('vet_id', '=', $this->vet_id)
                         ->where('start_time', '>=', $this->date . ' ' . $this->start_time)
                         ->where('end_time', '<=', $this->date . ' ' . $this->end_time);
    }

    public function isAvailable()
    {
        return $this->is_available == 1 && 
               $this->is_blocked == 0 && 
               $this->current_appointments < $this->max_appointments;
    }

    public function isBlocked()
    {
        return $this->is_blocked == 1;
    }

    public function isFull()
    {
        return $this->current_appointments >= $this->max_appointments;
    }

    public function getRemainingSlots()
    {
        return max(0, $this->max_appointments - $this->current_appointments);
    }

    public function block($reason = 'Veteriner müsait değil')
    {
        $this->is_blocked = 1;
        $this->block_reason = $reason;
        $this->is_available = 0;
        return $this->save();
    }

    public function unblock()
    {
        $this->is_blocked = 0;
        $this->block_reason = null;
        $this->is_available = 1;
        return $this->save();
    }

    public function incrementAppointments()
    {
        $this->current_appointments++;
        return $this->save();
    }

    public function decrementAppointments()
    {
        if ($this->current_appointments > 0) {
            $this->current_appointments--;
            return $this->save();
        }
        return false;
    }

    public static function generateSlots($vetId, $date, $workingHours = null)
    {
        $vet = Vet::find($vetId);
        if (!$vet) {
            return false;
        }

        $hours = $workingHours ?: $vet->getWorkingHours();
        $dayOfWeek = strtolower(date('l', strtotime($date)));
        
        if (!isset($hours[$dayOfWeek]) || $hours[$dayOfWeek]['closed']) {
            return false;
        }

        $startTime = strtotime($date . ' ' . $hours[$dayOfWeek]['start']);
        $endTime = strtotime($date . ' ' . $hours[$dayOfWeek]['end']);
        $duration = 30; // Default 30 minutes
        
        $slots = [];
        $currentTime = $startTime;

        while ($currentTime + ($duration * 60) <= $endTime) {
            $slot = new static([
                'vet_id' => $vetId,
                'date' => $date,
                'start_time' => date('H:i', $currentTime),
                'end_time' => date('H:i', $currentTime + ($duration * 60)),
                'duration_minutes' => $duration,
                'is_available' => 1,
                'is_blocked' => 0,
                'max_appointments' => 1, // Default 1 appointment per slot
                'current_appointments' => 0
            ]);

            if ($slot->save()) {
                $slots[] = $slot;
            }

            $currentTime += ($duration * 60);
        }

        return $slots;
    }

    public static function getAvailableSlots($vetId, $date, $duration = 30)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT * FROM appointment_slots 
             WHERE vet_id = ? AND date = ? AND is_available = 1 AND is_blocked = 0 
             AND current_appointments < max_appointments 
             AND duration_minutes = ?
             ORDER BY start_time",
            [$vetId, $date, $duration]
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public function hasConflict()
    {
        // Check for overlapping appointments
        $conflicts = $this->db->fetchAll(
            "SELECT COUNT(*) as count FROM appointments 
             WHERE vet_id = ? AND status IN ('confirmed', 'pending') 
             AND ((start_time < ? AND end_time > ?) OR 
                  (start_time < ? AND end_time > ?) OR 
                  (start_time >= ? AND end_time <= ?))",
            [
                $this->vet_id,
                $this->date . ' ' . $this->start_time,
                $this->date . ' ' . $this->start_time,
                $this->date . ' ' . $this->end_time,
                $this->date . ' ' . $this->end_time,
                $this->date . ' ' . $this->start_time,
                $this->date . ' ' . $this->end_time
            ]
        );

        return $conflicts[0]['count'] > 0;
    }

    public function canBookAppointment()
    {
        return $this->isAvailable() && 
               !$this->hasConflict() && 
               strtotime($this->date . ' ' . $this->start_time) > time();
    }

    public function getFormattedTime()
    {
        return $this->start_time . ' - ' . $this->end_time;
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['is_available'] = $this->isAvailable();
        $array['is_blocked'] = $this->isBlocked();
        $array['is_full'] = $this->isFull();
        $array['remaining_slots'] = $this->getRemainingSlots();
        $array['formatted_time'] = $this->getFormattedTime();
        $array['can_book'] = $this->canBookAppointment();
        return $array;
    }
}
