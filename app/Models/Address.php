<?php

namespace App\Models;

class Address extends Model
{
    protected $table = 'addresses';
    protected $fillable = [
        'user_id', 'title', 'line1', 'line2', 'city', 'district', 
        'post_code', 'lat', 'lng', 'is_default', 'created_at', 'updated_at'
    ];

    public function user()
    {
        return User::find($this->user_id);
    }

    public function getFullAddress()
    {
        $parts = [
            $this->line1,
            $this->line2,
            $this->district,
            $this->city
        ];

        $address = implode(', ', array_filter($parts));
        
        if (!empty($this->post_code)) {
            $address .= ' ' . $this->post_code;
        }

        return $address;
    }

    public function getShortAddress()
    {
        return $this->district . ', ' . $this->city;
    }

    public function setAsDefault()
    {
        // Remove default from other addresses of this user
        $this->db->update(
            'addresses', 
            ['is_default' => 0], 
            'user_id = ? AND id != ?', 
            [$this->user_id, $this->id]
        );

        // Set this address as default
        $this->is_default = 1;
        return $this->save();
    }

    public static function getDefaultForUser($userId)
    {
        return static::first('user_id', '=', $userId) && 
               static::first('is_default', '=', 1);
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
}
