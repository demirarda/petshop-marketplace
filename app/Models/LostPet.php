<?php

namespace App\Models;

class LostPet extends Model
{
    protected $table = 'lost_posts';
    protected $fillable = [
        'id', 'user_id', 'title', 'pet_type', 'breed', 'color', 'size', 'age_months',
        'gender', 'last_seen_lat', 'last_seen_lng', 'last_seen_address', 'last_seen_at',
        'description', 'photo_path', 'contact_phone', 'contact_email', 'reward_amount',
        'status', 'is_verified', 'view_count', 'created_at', 'updated_at'
    ];

    // Explicit property declarations to avoid deprecation warnings
    public $id;
    public $user_id;
    public $title;
    public $pet_type;
    public $breed;
    public $color;
    public $size;
    public $age_months;
    public $gender;
    public $last_seen_lat;
    public $last_seen_lng;
    public $last_seen_address;
    public $last_seen_at;
    public $description;
    public $photo_path;
    public $contact_phone;
    public $contact_email;
    public $reward_amount;
    public $status;
    public $is_verified;
    public $view_count;
    public $created_at;
    public $updated_at;

    public function user()
    {
        return User::find($this->user_id);
    }

    public function getStatusText()
    {
        switch ($this->status) {
            case 'found':
                return 'Bulundu';
            case 'closed':
                return 'Kapalı';
            default:
                return 'Hala Kayıp';
        }
    }

    public function getStatusColor()
    {
        switch ($this->status) {
            case 'found':
                return 'green';
            case 'closed':
                return 'gray';
            default:
                return 'red';
        }
    }

    public function getFormattedDate()
    {
        return date('d.m.Y', strtotime($this->created_at));
    }

    public function getLastSeenDateFormatted()
    {
        return date('d.m.Y', strtotime($this->last_seen_at));
    }

    public function getPetName()
    {
        return $this->title;
    }
}
