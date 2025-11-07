<?php

namespace App\Models;

class Vet extends Model
{
    protected $table = 'vets';
    protected $fillable = [
        'id', 'user_id', 'clinic_name', 'description', 'is_emergency', 'phone', 'email',
        'city', 'district', 'address', 'lat', 'lng', 'working_hours', 'services',
        'license_number', 'experience_years', 'rating', 'review_count', 'is_active',
        'created_at', 'updated_at'
    ];

    // Explicit property declarations to avoid deprecation warnings
    public $id;
    public $user_id;
    public $clinic_name;
    public $description;
    public $is_emergency;
    public $phone;
    public $email;
    public $city;
    public $district;
    public $address;
    public $lat;
    public $lng;
    public $working_hours;
    public $services;
    public $license_number;
    public $experience_years;
    public $rating;
    public $review_count;
    public $is_active;
    public $created_at;
    public $updated_at;

    public function user()
    {
        return $this->user_id ? User::find($this->user_id) : null;
    }

    public function appointments()
    {
        return Appointment::where('vet_id', '=', $this->id);
    }

    public function reviews()
    {
        return Review::where('target_type', '=', 'vet') && 
               Review::where('target_id', '=', $this->id);
    }

    public function isEmergency()
    {
        return $this->is_emergency == 1;
    }

    public function isActive()
    {
        return $this->is_active == 1;
    }

    public function getWorkingHours()
    {
        if (!$this->working_hours) {
            return null;
        }

        return json_decode($this->working_hours, true);
    }

    public function setWorkingHours($hours)
    {
        $this->working_hours = json_encode($hours);
    }

    public function getServices()
    {
        if (!$this->services) {
            return [];
        }

        return json_decode($this->services, true);
    }

    public function setServices($services)
    {
        $this->services = json_encode($services);
    }

    public function getFullAddress()
    {
        $parts = [
            $this->address,
            $this->district,
            $this->city
        ];

        return implode(', ', array_filter($parts));
    }

    public function hasCoordinates()
    {
        return !empty($this->lat) && !empty($this->lng);
    }

    public function getDistanceFrom($lat, $lng)
    {
        if (!$this->hasCoordinates()) {
            return null;
        }

        $earthRadius = 6371; // km

        $lat1 = deg2rad($this->lat);
        $lng1 = deg2rad($this->lng);
        $lat2 = deg2rad($lat);
        $lng2 = deg2rad($lng);

        $dlat = $lat2 - $lat1;
        $dlng = $lng2 - $lng1;

        $a = sin($dlat/2) * sin($dlat/2) + cos($lat1) * cos($lat2) * sin($dlng/2) * sin($dlng/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }

    public function getAverageRating()
    {
        return $this->rating;
    }

    public function getMainImage()
    {
        // For now, return null as vet images are not implemented
        // This can be extended later with a vet_images table
        return null;
    }

    public function getReviewCount()
    {
        return $this->review_count;
    }

    public function getWorkingHoursText()
    {
        if (!$this->working_hours) {
            return 'Çalışma saatleri belirtilmemiş';
        }

        $hours = json_decode($this->working_hours, true);
        if (!$hours) {
            return 'Geçersiz çalışma saatleri formatı';
        }

        $days = [
            'monday' => 'Pazartesi',
            'tuesday' => 'Salı',
            'wednesday' => 'Çarşamba',
            'thursday' => 'Perşembe',
            'friday' => 'Cuma',
            'saturday' => 'Cumartesi',
            'sunday' => 'Pazar'
        ];

        $workingDays = [];
        foreach ($days as $day => $dayName) {
            if (isset($hours[$day])) {
                if ($hours[$day]['closed']) {
                    $workingDays[] = $dayName . ': Kapalı';
                } else {
                    $workingDays[] = $dayName . ': ' . $hours[$day]['start'] . ' - ' . $hours[$day]['end'];
                }
            }
        }

        return implode(', ', $workingDays);
    }

    public function isOpenNow()
    {
        if (!$this->working_hours) {
            return false;
        }

        $hours = json_decode($this->working_hours, true);
        if (!$hours) {
            return false;
        }

        $now = new \DateTime();
        $currentDay = strtolower($now->format('l')); // monday, tuesday, etc.
        $currentTime = $now->format('H:i');

        if (!isset($hours[$currentDay]) || $hours[$currentDay]['closed']) {
            return false;
        }

        $startTime = $hours[$currentDay]['start'];
        $endTime = $hours[$currentDay]['end'];

        return $currentTime >= $startTime && $currentTime <= $endTime;
    }

    public function updateRating()
    {
        $result = $this->db->fetch(
            "SELECT AVG(rating) as average, COUNT(*) as count FROM reviews WHERE target_type = 'vet' AND target_id = ?",
            [$this->id]
        );

        if ($result) {
            $this->rating = round($result['average'], 1);
            $this->review_count = $result['count'];
            $this->save();
        }
    }

    public function getAvailableSlots($date, $duration = 30)
    {
        $date = date('Y-m-d', strtotime($date));
        $workingHours = $this->getWorkingHours();
        
        if (!$workingHours) {
            return [];
        }

        $dayOfWeek = strtolower(date('l', strtotime($date)));
        $dayHours = $workingHours[$dayOfWeek] ?? null;

        if (!$dayHours || $dayHours['closed']) {
            return [];
        }

        $startTime = strtotime($date . ' ' . $dayHours['start']);
        $endTime = strtotime($date . ' ' . $dayHours['end']);
        $slots = [];

        // Get existing appointments for this date
        $existingAppointments = $this->db->fetchAll(
            "SELECT start_time, end_time FROM appointments WHERE vet_id = ? AND DATE(start_time) = ? AND status IN ('confirmed', 'pending')",
            [$this->id, $date]
        );

        $bookedSlots = [];
        foreach ($existingAppointments as $appointment) {
            $bookedSlots[] = [
                'start' => strtotime($appointment['start_time']),
                'end' => strtotime($appointment['end_time'])
            ];
        }

        // Generate available slots
        $currentTime = $startTime;
        while ($currentTime + ($duration * 60) <= $endTime) {
            $slotStart = $currentTime;
            $slotEnd = $currentTime + ($duration * 60);

            // Check if slot conflicts with existing appointments
            $isAvailable = true;
            foreach ($bookedSlots as $bookedSlot) {
                if (($slotStart >= $bookedSlot['start'] && $slotStart < $bookedSlot['end']) ||
                    ($slotEnd > $bookedSlot['start'] && $slotEnd <= $bookedSlot['end']) ||
                    ($slotStart <= $bookedSlot['start'] && $slotEnd >= $bookedSlot['end'])) {
                    $isAvailable = false;
                    break;
                }
            }

            if ($isAvailable) {
                $slots[] = [
                    'start' => date('H:i', $slotStart),
                    'end' => date('H:i', $slotEnd),
                    'start_timestamp' => $slotStart,
                    'end_timestamp' => $slotEnd
                ];
            }

            $currentTime += ($duration * 60);
        }

        return $slots;
    }

    public function isAvailableAt($startTime, $endTime)
    {
        $date = date('Y-m-d', strtotime($startTime));
        $dayOfWeek = strtolower(date('l', strtotime($date)));
        $workingHours = $this->getWorkingHours();
        
        if (!$workingHours || !isset($workingHours[$dayOfWeek]) || $workingHours[$dayOfWeek]['closed']) {
            return false;
        }

        $dayStart = strtotime($date . ' ' . $workingHours[$dayOfWeek]['start']);
        $dayEnd = strtotime($date . ' ' . $workingHours[$dayOfWeek]['end']);
        $requestStart = strtotime($startTime);
        $requestEnd = strtotime($endTime);

        // Check if within working hours
        if ($requestStart < $dayStart || $requestEnd > $dayEnd) {
            return false;
        }

        // Check for conflicts with existing appointments
        $conflicts = $this->db->fetchAll(
            "SELECT COUNT(*) as count FROM appointments WHERE vet_id = ? AND start_time < ? AND end_time > ? AND status IN ('confirmed', 'pending')",
            [$this->id, $endTime, $startTime]
        );

        return $conflicts[0]['count'] == 0;
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['working_hours'] = $this->getWorkingHours();
        $array['services'] = $this->getServices();
        $array['full_address'] = $this->getFullAddress();
        $array['has_coordinates'] = $this->hasCoordinates();
        $array['average_rating'] = $this->getAverageRating();
        $array['review_count'] = $this->getReviewCount();
        return $array;
    }
}
