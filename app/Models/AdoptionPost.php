<?php

namespace App\Models;

class AdoptionPost extends Model
{
    protected $table = 'adoption_posts';
    protected $fillable = [
        'id', 'user_id', 'title', 'pet_type', 'breed', 'age_months', 'gender', 'size',
        'weight', 'color', 'location', 'address', 'lat', 'lng', 'description',
        'health_info', 'care_requirements', 'photo_path', 'additional_photos',
        'contact_phone', 'contact_email', 'is_free', 'adoption_fee', 'status',
        'is_verified', 'view_count', 'inquiry_count', 'is_urgent', 'created_at', 'updated_at'
    ];

    // Explicit property declarations
    public $id;
    public $user_id;
    public $title;
    public $pet_type;
    public $breed;
    public $age_months;
    public $gender;
    public $size;
    public $weight;
    public $color;
    public $location;
    public $address;
    public $lat;
    public $lng;
    public $description;
    public $health_info;
    public $care_requirements;
    public $photo_path;
    public $additional_photos;
    public $contact_phone;
    public $contact_email;
    public $is_free;
    public $adoption_fee;
    public $status;
    public $is_verified;
    public $view_count;
    public $inquiry_count;
    public $is_urgent;
    public $created_at;
    public $updated_at;
    
    // Additional fields from JOIN queries
    public $owner_name;
    public $owner_phone;

    public function user()
    {
        return User::find($this->user_id);
    }

    public function isAvailable()
    {
        return $this->status === 'available';
    }

    public function isPending()
    {
        return $this->status === 'pending';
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

    public function isUrgent()
    {
        return $this->is_urgent == 1;
    }

    public function getStatusText()
    {
        $statuses = [
            'available' => 'Sahiplendirilebilir',
            'pending' => 'Beklemede',
            'adopted' => 'Sahiplendirildi',
            'cancelled' => 'İptal Edildi'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    public function getStatusColor()
    {
        switch ($this->status) {
            case 'available':
                return 'green';
            case 'pending':
                return 'yellow';
            case 'adopted':
                return 'blue';
            case 'cancelled':
                return 'gray';
            default:
                return 'gray';
        }
    }

    public function getGenderText()
    {
        $genders = [
            'male' => 'Erkek',
            'female' => 'Dişi',
            'unknown' => 'Bilinmiyor'
        ];

        return $genders[$this->gender] ?? 'Bilinmiyor';
    }

    public function getSizeText()
    {
        $sizes = [
            'small' => 'Küçük',
            'medium' => 'Orta',
            'large' => 'Büyük',
            'extra_large' => 'Çok Büyük'
        ];

        return $sizes[$this->size] ?? 'Orta';
    }

    public function getPetTypeText()
    {
        $types = [
            'dog' => 'Köpek',
            'cat' => 'Kedi',
            'bird' => 'Kuş',
            'fish' => 'Balık',
            'other' => 'Diğer'
        ];

        return $types[$this->pet_type] ?? $this->pet_type;
    }

    public function hasPhoto()
    {
        return !empty($this->photo_path);
    }

    public function getPhotoUrl()
    {
        if ($this->hasPhoto()) {
            return '/uploads/adoptions/' . $this->photo_path;
        }
        return '/assets/images/default-pet.jpg';
    }

    public function getAdditionalPhotos()
    {
        if (empty($this->additional_photos)) {
            return [];
        }
        
        $photos = json_decode($this->additional_photos, true);
        return is_array($photos) ? $photos : [];
    }

    public function getAdditionalPhotoUrls()
    {
        $photos = $this->getAdditionalPhotos();
        return array_map(function($photo) {
            return '/uploads/adoptions/' . $photo;
        }, $photos);
    }

    public function getPriceText()
    {
        if ($this->isFree()) {
            return 'Ücretsiz';
        }
        return number_format($this->adoption_fee, 2) . ' TL';
    }

    public function incrementViewCount()
    {
        $this->view_count = ($this->view_count ?? 0) + 1;
        $db = \Core\Database::getInstance();
        $db->query(
            "UPDATE adoption_posts SET view_count = view_count + 1 WHERE id = ?",
            [$this->id]
        );
    }

    public function incrementInquiryCount()
    {
        $this->inquiry_count = ($this->inquiry_count ?? 0) + 1;
        $db = \Core\Database::getInstance();
        $db->query(
            "UPDATE adoption_posts SET inquiry_count = inquiry_count + 1 WHERE id = ?",
            [$this->id]
        );
    }

    public function getAgeText()
    {
        if (!$this->age_months) {
            return 'Bilinmiyor';
        }
        
        if ($this->age_months < 12) {
            return $this->age_months . ' Ay';
        }
        
        $years = floor($this->age_months / 12);
        $months = $this->age_months % 12;
        
        if ($months > 0) {
            return $years . ' Yaş ' . $months . ' Ay';
        }
        
        return $years . ' Yaş';
    }

    public function getFormattedDate()
    {
        return date('d.m.Y', strtotime($this->created_at));
    }

    public function getFormattedDateTime()
    {
        return date('d.m.Y H:i', strtotime($this->created_at));
    }

    public static function getRecent($limit = 10)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT a.*, u.name as owner_name, u.phone as owner_phone 
             FROM adoption_posts a
             LEFT JOIN users u ON a.user_id = u.id
             WHERE a.status = 'available'
             ORDER BY a.is_urgent DESC, a.created_at DESC 
             LIMIT ?",
            [$limit]
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public static function getByPetType($petType, $limit = 20)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT a.*, u.name as owner_name, u.phone as owner_phone 
             FROM adoption_posts a
             LEFT JOIN users u ON a.user_id = u.id
             WHERE a.status = 'available' AND a.pet_type = ?
             ORDER BY a.is_urgent DESC, a.created_at DESC 
             LIMIT ?",
            [$petType, $limit]
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public static function getByLocation($location, $limit = 20)
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT a.*, u.name as owner_name, u.phone as owner_phone 
             FROM adoption_posts a
             LEFT JOIN users u ON a.user_id = u.id
             WHERE a.status = 'available' AND a.location LIKE ?
             ORDER BY a.is_urgent DESC, a.created_at DESC 
             LIMIT ?",
            ['%' . $location . '%', $limit]
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public static function search($query, $filters = [], $limit = 20)
    {
        $instance = new static();
        $conditions = ["a.status = 'available'"];
        $params = [];

        // Search query
        if (!empty($query)) {
            $conditions[] = "(a.title LIKE ? OR a.description LIKE ? OR a.breed LIKE ?)";
            $params[] = '%' . $query . '%';
            $params[] = '%' . $query . '%';
            $params[] = '%' . $query . '%';
        }

        // Filters
        if (!empty($filters['pet_type'])) {
            $conditions[] = "a.pet_type = ?";
            $params[] = $filters['pet_type'];
        }

        if (!empty($filters['location'])) {
            $conditions[] = "a.location LIKE ?";
            $params[] = '%' . $filters['location'] . '%';
        }

        if (isset($filters['is_free'])) {
            $conditions[] = "a.is_free = ?";
            $params[] = $filters['is_free'] ? 1 : 0;
        }

        if (!empty($filters['gender'])) {
            $conditions[] = "a.gender = ?";
            $params[] = $filters['gender'];
        }

        $whereClause = implode(' AND ', $conditions);
        $params[] = $limit;

        $results = $instance->db->fetchAll(
            "SELECT a.*, u.name as owner_name, u.phone as owner_phone 
             FROM adoption_posts a
             LEFT JOIN users u ON a.user_id = u.id
             WHERE {$whereClause}
             ORDER BY a.is_urgent DESC, a.created_at DESC 
             LIMIT ?",
            $params
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }
}

