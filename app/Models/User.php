<?php

namespace App\Models;

class User extends Model
{
    protected $table = 'users';
    protected $fillable = [
        'role', 'name', 'email', 'phone', 'password_hash', 'status', 
        'email_verified_at', 'created_at', 'updated_at'
    ];
    protected $hidden = ['password_hash'];

    public function addresses()
    {
        return Address::where('user_id', '=', $this->id);
    }

    public function defaultAddress()
    {
        return Address::first('user_id', '=', $this->id) && 
               Address::first('is_default', '=', 1);
    }

    public function orders()
    {
        return Order::where('user_id', '=', $this->id);
    }

    public function reviews()
    {
        return Review::where('user_id', '=', $this->id);
    }

    public function notifications()
    {
        return Notification::where('user_id', '=', $this->id);
    }

    public function unreadNotifications()
    {
        return Notification::where('user_id', '=', $this->id) && 
               Notification::where('is_read', '=', 0);
    }

    public function vendor()
    {
        return Vendor::first('user_id', '=', $this->id);
    }

    public function vet()
    {
        return Vet::first('user_id', '=', $this->id);
    }

    public function lostPosts()
    {
        return LostPost::where('user_id', '=', $this->id);
    }

    public function breedingPosts()
    {
        return BreedingPost::where('user_id', '=', $this->id);
    }

    public function appointments()
    {
        return Appointment::where('user_id', '=', $this->id);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isVendor()
    {
        return $this->role === 'vendor';
    }

    public function isVet()
    {
        return $this->role === 'vet';
    }

    public function isCustomer()
    {
        return $this->role === 'customer';
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isSuspended()
    {
        return $this->status === 'suspended';
    }

    public function getRoleName()
    {
        $roles = [
            'customer' => 'Müşteri',
            'vendor' => 'Satıcı',
            'vet' => 'Veteriner',
            'admin' => 'Yönetici'
        ];

        return $roles[$this->role] ?? $this->role;
    }

    public function getStatusName()
    {
        $statuses = [
            'pending' => 'Beklemede',
            'active' => 'Aktif',
            'suspended' => 'Askıya Alındı'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    public function getInitials()
    {
        $words = explode(' ', $this->name);
        $initials = '';
        
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper(substr($word, 0, 1));
            }
        }

        return substr($initials, 0, 2);
    }

    public function getAvatarUrl()
    {
        // For now, return a placeholder
        // In the future, this could be a real avatar URL
        return "https://ui-avatars.com/api/?name=" . urlencode($this->name) . "&background=random";
    }

    public function updatePassword($newPassword)
    {
        $this->password_hash = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->save();
    }

    public function verifyEmail()
    {
        $this->email_verified_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function suspend()
    {
        $this->status = 'suspended';
        return $this->save();
    }

    public function activate()
    {
        $this->status = 'active';
        return $this->save();
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['role_name'] = $this->getRoleName();
        $array['status_name'] = $this->getStatusName();
        $array['initials'] = $this->getInitials();
        $array['avatar_url'] = $this->getAvatarUrl();
        return $array;
    }
}
