<?php

namespace App\Models;

class BreedingPost extends Model
{
    protected $table = 'breeding_posts';
    protected $fillable = [
        'id', 'user_id', 'title', 'pet_type', 'breed', 'gender', 'age_months',
        'weight', 'color', 'location', 'description', 'photo_path',
        'contact_phone', 'contact_email', 'price', 'is_free', 'status',
        'is_verified', 'view_count', 'created_at', 'updated_at'
    ];

    // Explicit property declarations to avoid deprecation warnings
    public $id;
    public $user_id;
    public $title;
    public $pet_type;
    public $breed;
    public $gender;
    public $age_months;
    public $weight;
    public $color;
    public $location;
    public $description;
    public $photo_path;
    public $contact_phone;
    public $contact_email;
    public $price;
    public $is_free;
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

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isInactive()
    {
        return $this->status === 'inactive';
    }

    public function isSold()
    {
        return $this->status === 'sold';
    }

    public function isAdopted()
    {
        return $this->status === 'adopted';
    }

    public function isVerified()
    {
        return $this->is_verified == 1;
    }

    public function isFree()
    {
        return $this->is_free == 1;
    }

    public function getStatusName()
    {
        $statuses = [
            'active' => 'Aktif',
            'inactive' => 'Pasif',
            'sold' => 'Satıldı',
            'adopted' => 'Sahiplendirildi'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    public function getStatusColor()
    {
        $colors = [
            'active' => 'green',
            'inactive' => 'gray',
            'sold' => 'blue',
            'adopted' => 'purple'
        ];

        return $colors[$this->status] ?? 'gray';
    }

    public function getGenderName()
    {
        $genders = [
            'male' => 'Erkek',
            'female' => 'Dişi'
        ];

        return $genders[$this->gender] ?? $this->gender;
    }

    public function getFormattedPrice()
    {
        if ($this->isFree()) {
            return 'Ücretsiz';
        }

        if (!$this->price) {
            return 'Fiyat Belirtilmemiş';
        }

        return number_format($this->price, 2, ',', '.') . ' ₺';
    }

    public function getPhotoUrl()
    {
        if (!$this->photo_path) {
            return null;
        }

        $config = require __DIR__ . '/../../config/app.php';
        return rtrim($config['asset_url'], '/') . '/uploads/breeding/' . $this->photo_path;
    }

    public function hasPhoto()
    {
        return !empty($this->photo_path) && file_exists(__DIR__ . '/../../storage/uploads/breeding/' . $this->photo_path);
    }

    public function incrementViewCount()
    {
        $this->view_count++;
        $this->save();
    }

    public function markAsSold()
    {
        $this->status = 'sold';
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function markAsAdopted()
    {
        $this->status = 'adopted';
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function deactivate()
    {
        $this->status = 'inactive';
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function activate()
    {
        $this->status = 'active';
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function verify()
    {
        $this->is_verified = 1;
        return $this->save();
    }

    public function unverify()
    {
        $this->is_verified = 0;
        return $this->save();
    }

    public function getPetDescription()
    {
        $parts = [];

        if ($this->pet_type) {
            $parts[] = $this->pet_type;
        }

        if ($this->breed) {
            $parts[] = $this->breed;
        }

        if ($this->color) {
            $parts[] = $this->color;
        }

        if ($this->gender) {
            $parts[] = $this->getGenderName();
        }

        if ($this->age_months) {
            $age = $this->age_months;
            if ($age < 12) {
                $parts[] = $age . ' aylık';
            } else {
                $years = floor($age / 12);
                $months = $age % 12;
                $ageText = $years . ' yaş';
                if ($months > 0) {
                    $ageText .= ' ' . $months . ' ay';
                }
                $parts[] = $ageText;
            }
        }

        if ($this->weight) {
            $parts[] = $this->weight . ' kg';
        }

        return implode(', ', $parts);
    }

    public function getAgeText()
    {
        if (!$this->age_months) {
            return null;
        }

        $age = $this->age_months;
        if ($age < 12) {
            return $age . ' aylık';
        } else {
            $years = floor($age / 12);
            $months = $age % 12;
            $ageText = $years . ' yaş';
            if ($months > 0) {
                $ageText .= ' ' . $months . ' ay';
            }
            return $ageText;
        }
    }

    public function getTimeAgo()
    {
        $diff = time() - strtotime($this->created_at);
        
        if ($diff < 60) {
            return 'Az önce';
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return $minutes . ' dakika önce';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' saat önce';
        } elseif ($diff < 2592000) {
            $days = floor($diff / 86400);
            return $days . ' gün önce';
        } elseif ($diff < 31536000) {
            $months = floor($diff / 2592000);
            return $months . ' ay önce';
        } else {
            $years = floor($diff / 31536000);
            return $years . ' yıl önce';
        }
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['status_name'] = $this->getStatusName();
        $array['status_color'] = $this->getStatusColor();
        $array['gender_name'] = $this->getGenderName();
        $array['formatted_price'] = $this->getFormattedPrice();
        $array['photo_url'] = $this->getPhotoUrl();
        $array['has_photo'] = $this->hasPhoto();
        $array['pet_description'] = $this->getPetDescription();
        $array['age_text'] = $this->getAgeText();
        $array['time_ago'] = $this->getTimeAgo();
        return $array;
    }
}
