<?php

namespace App\Models;

class Appointment extends Model
{
    protected $table = 'appointments';
    protected $fillable = [
        'vet_id', 'user_id', 'start_time', 'end_time', 'duration_minutes',
        'status', 'pet_name', 'pet_type', 'pet_breed', 'pet_age_months',
        'notes', 'vet_notes', 'cancelled_at', 'cancelled_by', 'cancellation_reason',
        'created_at', 'updated_at'
    ];

    public function vet()
    {
        return Vet::find($this->vet_id);
    }

    public function user()
    {
        return User::find($this->user_id);
    }

    public function cancelledBy()
    {
        return $this->cancelled_by ? User::find($this->cancelled_by) : null;
    }

    public function reviews()
    {
        return Review::where('appointment_id', '=', $this->id);
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isConfirmed()
    {
        return $this->status === 'confirmed';
    }

    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    public function isNoShow()
    {
        return $this->status === 'noshow';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function getStatusName()
    {
        $statuses = [
            'pending' => 'Beklemede',
            'confirmed' => 'Onaylandı',
            'cancelled' => 'İptal Edildi',
            'noshow' => 'Gelmedi',
            'completed' => 'Tamamlandı'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    public function getStatusColor()
    {
        $colors = [
            'pending' => 'yellow',
            'confirmed' => 'blue',
            'cancelled' => 'red',
            'noshow' => 'gray',
            'completed' => 'green'
        ];

        return $colors[$this->status] ?? 'gray';
    }

    public function getFormattedStartTime()
    {
        return date('d.m.Y H:i', strtotime($this->start_time));
    }

    public function getFormattedEndTime()
    {
        return date('d.m.Y H:i', strtotime($this->end_time));
    }

    public function getFormattedDate()
    {
        return date('d.m.Y', strtotime($this->start_time));
    }

    public function getFormattedTime()
    {
        return date('H:i', strtotime($this->start_time)) . ' - ' . date('H:i', strtotime($this->end_time));
    }

    public function getDurationText()
    {
        return $this->duration_minutes . ' dakika';
    }

    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'confirmed']) && 
               strtotime($this->start_time) > time();
    }

    public function canBeConfirmed()
    {
        return $this->status === 'pending';
    }

    public function canBeCompleted()
    {
        return $this->status === 'confirmed' && 
               strtotime($this->start_time) <= time();
    }

    public function cancel($cancelledBy, $reason = null)
    {
        if (!$this->canBeCancelled()) {
            return false;
        }

        $this->status = 'cancelled';
        $this->cancelled_at = date('Y-m-d H:i:s');
        $this->cancelled_by = $cancelledBy;
        $this->cancellation_reason = $reason;
        $this->updated_at = date('Y-m-d H:i:s');

        return $this->save();
    }

    public function confirm()
    {
        if (!$this->canBeConfirmed()) {
            return false;
        }

        $this->status = 'confirmed';
        $this->updated_at = date('Y-m-d H:i:s');

        return $this->save();
    }

    public function markAsNoShow()
    {
        if (!$this->canBeCompleted()) {
            return false;
        }

        $this->status = 'noshow';
        $this->updated_at = date('Y-m-d H:i:s');

        return $this->save();
    }

    public function complete()
    {
        if (!$this->canBeCompleted()) {
            return false;
        }

        $this->status = 'completed';
        $this->updated_at = date('Y-m-d H:i:s');

        return $this->save();
    }

    public function isPast()
    {
        return strtotime($this->start_time) < time();
    }

    public function isToday()
    {
        return date('Y-m-d', strtotime($this->start_time)) === date('Y-m-d');
    }

    public function isTomorrow()
    {
        return date('Y-m-d', strtotime($this->start_time)) === date('Y-m-d', strtotime('+1 day'));
    }

    public function getPetInfo()
    {
        $info = $this->pet_name;
        
        if ($this->pet_type) {
            $info .= ' (' . $this->pet_type;
            if ($this->pet_breed) {
                $info .= ' - ' . $this->pet_breed;
            }
            $info .= ')';
        }

        if ($this->pet_age_months) {
            $age = $this->pet_age_months;
            if ($age < 12) {
                $info .= ' - ' . $age . ' aylık';
            } else {
                $years = floor($age / 12);
                $months = $age % 12;
                $info .= ' - ' . $years . ' yaş';
                if ($months > 0) {
                    $info .= ' ' . $months . ' ay';
                }
            }
        }

        return $info;
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['status_name'] = $this->getStatusName();
        $array['status_color'] = $this->getStatusColor();
        $array['formatted_start_time'] = $this->getFormattedStartTime();
        $array['formatted_end_time'] = $this->getFormattedEndTime();
        $array['formatted_date'] = $this->getFormattedDate();
        $array['formatted_time'] = $this->getFormattedTime();
        $array['duration_text'] = $this->getDurationText();
        $array['can_be_cancelled'] = $this->canBeCancelled();
        $array['can_be_confirmed'] = $this->canBeConfirmed();
        $array['can_be_completed'] = $this->canBeCompleted();
        $array['is_past'] = $this->isPast();
        $array['is_today'] = $this->isToday();
        $array['is_tomorrow'] = $this->isTomorrow();
        $array['pet_info'] = $this->getPetInfo();
        return $array;
    }
}
