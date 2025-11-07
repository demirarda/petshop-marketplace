<?php

namespace App\Models;

class Vendor extends Model
{
    protected $table = 'vendors';
    protected $fillable = [
        'user_id', 'shop_name', 'description', 'tax_no', 'iban', 
        'status', 'commission_rate', 'balance', 'created_at', 'updated_at'
    ];

    // Explicit property declarations to avoid deprecation warnings
    public $user_id;
    public $shop_name;
    public $description;
    public $tax_no;
    public $iban;
    public $status;
    public $commission_rate;
    public $balance;
    public $created_at;
    public $updated_at;

    public function user()
    {
        return User::find($this->user_id);
    }

    public function products()
    {
        return Product::where('vendor_id', '=', $this->id);
    }

    public function activeProducts()
    {
        return Product::where('vendor_id', '=', $this->id) && 
               Product::where('is_active', '=', 1);
    }

    public function orders()
    {
        $orderItems = OrderItem::where('vendor_id', '=', $this->id);
        $orderIds = [];
        
        foreach ($orderItems as $item) {
            $orderIds[] = $item->order_id;
        }

        if (empty($orderIds)) {
            return [];
        }

        $placeholders = str_repeat('?,', count($orderIds) - 1) . '?';
        $results = $this->db->fetchAll(
            "SELECT DISTINCT * FROM orders WHERE id IN ({$placeholders}) ORDER BY created_at DESC",
            $orderIds
        );

        return array_map(function($row) {
            return new Order($row);
        }, $results);
    }

    public function payouts()
    {
        return Payout::where('vendor_id', '=', $this->id);
    }

    public function pendingPayouts()
    {
        return Payout::where('vendor_id', '=', $this->id) && 
               Payout::where('status', '=', 'pending');
    }

    public function reviews()
    {
        return Review::where('target_type', '=', 'vendor') && 
               Review::where('target_id', '=', $this->id);
    }

    public function getAverageRating()
    {
        $result = $this->db->fetch(
            "SELECT AVG(rating) as average FROM reviews WHERE target_type = 'vendor' AND target_id = ?",
            [$this->id]
        );

        return $result ? round($result['average'], 1) : 0;
    }

    public function getReviewCount()
    {
        return Review::count() && 
               Review::where('target_type', '=', 'vendor') && 
               Review::where('target_id', '=', $this->id);
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    public function isSuspended()
    {
        return $this->status === 'suspended';
    }

    public function getStatusName()
    {
        $statuses = [
            'pending' => 'Beklemede',
            'approved' => 'Onaylandı',
            'rejected' => 'Reddedildi',
            'suspended' => 'Askıya Alındı'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    public function getStatusColor()
    {
        $colors = [
            'pending' => 'yellow',
            'approved' => 'green',
            'rejected' => 'red',
            'suspended' => 'gray'
        ];

        return $colors[$this->status] ?? 'gray';
    }

    public function approve()
    {
        $this->status = 'approved';
        return $this->save();
    }

    public function reject()
    {
        $this->status = 'rejected';
        return $this->save();
    }

    public function suspend()
    {
        $this->status = 'suspended';
        return $this->save();
    }

    public function addBalance($amount)
    {
        $this->balance += $amount;
        return $this->save();
    }

    public function subtractBalance($amount)
    {
        if ($this->balance >= $amount) {
            $this->balance -= $amount;
            return $this->save();
        }
        return false;
    }

    public function canRequestPayout($amount)
    {
        return $this->balance >= $amount && $this->isApproved();
    }

    public function requestPayout($amount, $iban, $accountHolder)
    {
        if (!$this->canRequestPayout($amount)) {
            return false;
        }

        $payout = new Payout([
            'vendor_id' => $this->id,
            'amount' => $amount,
            'iban' => $iban,
            'account_holder' => $accountHolder,
            'status' => 'pending'
        ]);

        if ($payout->save()) {
            $this->subtractBalance($amount);
            return $payout;
        }

        return false;
    }

    public function getTotalSales()
    {
        $result = $this->db->fetch(
            "SELECT SUM(net_to_vendor) as total FROM order_items WHERE vendor_id = ?",
            [$this->id]
        );

        return $result ? $result['total'] : 0;
    }

    public function getTotalCommission()
    {
        $result = $this->db->fetch(
            "SELECT SUM(commission_amount) as total FROM order_items WHERE vendor_id = ?",
            [$this->id]
        );

        return $result ? $result['total'] : 0;
    }

    public function getMonthlySales($month = null, $year = null)
    {
        if (!$month) $month = date('m');
        if (!$year) $year = date('Y');

        $result = $this->db->fetch(
            "SELECT SUM(oi.net_to_vendor) as total 
             FROM order_items oi 
             JOIN orders o ON oi.order_id = o.id 
             WHERE oi.vendor_id = ? 
             AND strftime('%m', o.created_at) = ? 
             AND strftime('%Y', o.created_at) = ?",
            [$this->id, $month, $year]
        );

        return $result ? $result['total'] : 0;
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['status_name'] = $this->getStatusName();
        $array['status_color'] = $this->getStatusColor();
        $array['average_rating'] = $this->getAverageRating();
        $array['review_count'] = $this->getReviewCount();
        $array['total_sales'] = $this->getTotalSales();
        $array['total_commission'] = $this->getTotalCommission();
        return $array;
    }
}
