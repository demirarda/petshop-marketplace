<?php

namespace App\Models;

class LostPost extends Model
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
    
    // Additional fields from JOIN queries
    public $owner_name;
    public $owner_phone;

    public function user()
    {
        return User::find($this->user_id);
    }

    public function hasPhoto()
    {
        return !empty($this->photo_path);
    }

    public function getPhotoUrl()
    {
        if ($this->hasPhoto()) {
            return '/uploads/lost_pets/' . $this->photo_path;
        }
        return 'https://via.placeholder.com/300x300?text=No+Photo';
    }

    public function getPetDescription()
    {
        $parts = [];
        
        if (!empty($this->pet_type)) {
            $parts[] = $this->pet_type;
        }
        
        if (!empty($this->breed)) {
            $parts[] = $this->breed;
        }
        
        if (!empty($this->color)) {
            $parts[] = $this->color;
        }
        
        if (!empty($this->size)) {
            $parts[] = $this->size;
        }
        
        if (!empty($this->age_months)) {
            $age = $this->age_months;
            if ($age < 12) {
                $parts[] = $age . ' aylık';
            } else {
                $years = floor($age / 12);
                $months = $age % 12;
                if ($months > 0) {
                    $parts[] = $years . ' yaş ' . $months . ' aylık';
                } else {
                    $parts[] = $years . ' yaşında';
                }
            }
        }
        
        if (!empty($this->gender)) {
            $genderMap = [
                'male' => 'Erkek',
                'female' => 'Dişi'
            ];
            $parts[] = $genderMap[$this->gender] ?? $this->gender;
        }
        
        return implode(', ', $parts);
    }

    public function getTimeAgo()
    {
        if (!$this->created_at) {
            return 'Bilinmiyor';
        }

        $now = new \DateTime();
        $created = new \DateTime($this->created_at);
        $diff = $now->diff($created);

        if ($diff->days > 0) {
            return $diff->days . ' gün önce';
        } elseif ($diff->h > 0) {
            return $diff->h . ' saat önce';
        } elseif ($diff->i > 0) {
            return $diff->i . ' dakika önce';
        } else {
            return 'Az önce';
        }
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

    public function incrementViewCount()
    {
        $this->view_count = ($this->view_count ?? 0) + 1;
        $this->save();
    }
}