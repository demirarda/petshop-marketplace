<?php

namespace App\Models;

class Review extends Model
{
    protected $table = 'reviews';
    protected $fillable = [
        'user_id', 'target_type', 'target_id', 'order_id', 'appointment_id',
        'rating', 'title', 'comment', 'is_verified', 'is_approved',
        'helpful_count', 'created_at', 'updated_at'
    ];

    // Dynamic properties to avoid PHP 8.4 deprecation warnings
    public $id;
    public $user_id;
    public $target_type;
    public $target_id;
    public $order_id;
    public $appointment_id;
    public $rating;
    public $title;
    public $comment;
    public $is_verified;
    public $is_approved;
    public $helpful_count;
    public $created_at;
    public $updated_at;

    public function user()
    {
        return User::find($this->user_id);
    }

    public function order()
    {
        return $this->order_id ? Order::find($this->order_id) : null;
    }

    public function appointment()
    {
        return $this->appointment_id ? Appointment::find($this->appointment_id) : null;
    }

    public function target()
    {
        switch ($this->target_type) {
            case 'product':
                return Product::find($this->target_id);
            case 'vendor':
                return Vendor::find($this->target_id);
            case 'vet':
                return Vet::find($this->target_id);
            default:
                return null;
        }
    }

    public function isVerified()
    {
        return $this->is_verified == 1;
    }

    public function isApproved()
    {
        return $this->is_approved == 1;
    }

    public function getRatingStars()
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $this->rating) {
                $stars .= '★';
            } else {
                $stars .= '☆';
            }
        }
        return $stars;
    }

    public function getRatingText()
    {
        $texts = [
            1 => 'Çok Kötü',
            2 => 'Kötü',
            3 => 'Orta',
            4 => 'İyi',
            5 => 'Mükemmel'
        ];

        return $texts[$this->rating] ?? 'Bilinmiyor';
    }

    public function getTargetTypeName()
    {
        $types = [
            'product' => 'Ürün',
            'vendor' => 'Satıcı',
            'vet' => 'Veteriner'
        ];

        return $types[$this->target_type] ?? $this->target_type;
    }

    public function approve()
    {
        $this->is_approved = 1;
        return $this->save();
    }

    public function disapprove()
    {
        $this->is_approved = 0;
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

    public function incrementHelpfulCount()
    {
        $this->helpful_count++;
        return $this->save();
    }

    public function decrementHelpfulCount()
    {
        if ($this->helpful_count > 0) {
            $this->helpful_count--;
            return $this->save();
        }
        return false;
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

    public function getShortComment($limit = 100)
    {
        if (strlen($this->comment) <= $limit) {
            return $this->comment;
        }

        return substr($this->comment, 0, $limit) . '...';
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['rating_stars'] = $this->getRatingStars();
        $array['rating_text'] = $this->getRatingText();
        $array['target_type_name'] = $this->getTargetTypeName();
        $array['time_ago'] = $this->getTimeAgo();
        $array['short_comment'] = $this->getShortComment();
        return $array;
    }
}
