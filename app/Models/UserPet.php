<?php

namespace App\Models;

class UserPet extends Model
{
    protected $table = 'user_pets';
    protected $fillable = [
        'user_id', 'name', 'pet_type', 'breed', 'gender', 'birth_date', 
        'age_months', 'weight', 'color', 'microchip_number', 'photo_path',
        'description', 'special_notes', 'is_active', 'created_at', 'updated_at'
    ];

    public function user()
    {
        return User::find($this->user_id);
    }

    public function healthRecords()
    {
        $db = \Core\Database::getInstance();
        return $db->fetchAll(
            "SELECT * FROM user_pet_health_records WHERE pet_id = ? ORDER BY record_date DESC",
            [$this->id]
        );
    }

    public function getAge()
    {
        if ($this->birth_date) {
            $birthDate = new \DateTime($this->birth_date);
            $today = new \DateTime();
            $age = $today->diff($birthDate);
            
            if ($age->y > 0) {
                return $age->y . ' yaşında';
            } else {
                return $age->m . ' aylık';
            }
        }
        
        if ($this->age_months) {
            $years = floor($this->age_months / 12);
            $months = $this->age_months % 12;
            
            if ($years > 0) {
                return $years . ' yaşında' . ($months > 0 ? ', ' . $months . ' aylık' : '');
            } else {
                return $months . ' aylık';
            }
        }
        
        return 'Bilinmiyor';
    }

    public function getPhotoUrl()
    {
        if ($this->photo_path) {
            // If path is already a full URL
            if (strpos($this->photo_path, 'http://') === 0 || strpos($this->photo_path, 'https://') === 0) {
                return $this->photo_path;
            }
            return '/uploads/pets/' . $this->photo_path;
        }
        
        // Default pet images based on type
        $defaults = [
            'dog' => 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=400',
            'cat' => 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=400',
            'bird' => 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=400',
            'rabbit' => 'https://images.unsplash.com/photo-1585110396000-c9ffd4e4b308?w=400',
            'hamster' => 'https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=400',
        ];
        
        return $defaults[$this->pet_type] ?? 'https://via.placeholder.com/400x400?text=Pet';
    }

    public function getPetTypeLabel()
    {
        $types = [
            'dog' => 'Köpek',
            'cat' => 'Kedi',
            'bird' => 'Kuş',
            'rabbit' => 'Tavşan',
            'hamster' => 'Hamster',
            'fish' => 'Balık',
            'other' => 'Diğer'
        ];
        
        return $types[$this->pet_type] ?? 'Bilinmiyor';
    }

    public function getGenderLabel()
    {
        $genders = [
            'male' => 'Erkek',
            'female' => 'Dişi',
            'unknown' => 'Bilinmiyor'
        ];
        
        return $genders[$this->gender ?? 'unknown'] ?? 'Bilinmiyor';
    }

    public function getNextVaccination()
    {
        $db = \Core\Database::getInstance();
        $record = $db->fetch(
            "SELECT * FROM user_pet_health_records 
             WHERE pet_id = ? 
             AND record_type = 'vaccination' 
             AND next_due_date IS NOT NULL 
             AND next_due_date >= date('now')
             ORDER BY next_due_date ASC 
             LIMIT 1",
            [$this->id]
        );
        
        return $record;
    }

    public function getUpcomingCheckup()
    {
        $db = \Core\Database::getInstance();
        $record = $db->fetch(
            "SELECT * FROM user_pet_health_records 
             WHERE pet_id = ? 
             AND record_type = 'checkup' 
             AND next_due_date IS NOT NULL 
             AND next_due_date >= date('now')
             ORDER BY next_due_date ASC 
             LIMIT 1",
            [$this->id]
        );
        
        return $record;
    }
}

