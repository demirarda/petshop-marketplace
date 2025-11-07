<?php

namespace App\Models;

class CouponUsage extends Model
{
    protected $table = 'coupon_usage';
    protected $fillable = [
        'coupon_id', 'user_id', 'order_id', 'discount_amount', 'used_at'
    ];

    public function coupon()
    {
        return Coupon::find($this->coupon_id);
    }

    public function user()
    {
        return User::find($this->user_id);
    }

    public function order()
    {
        return Order::find($this->order_id);
    }

    public function getFormattedDiscountAmount()
    {
        return number_format($this->discount_amount, 2) . ' TL';
    }

    public function getFormattedUsedAt()
    {
        return date('d.m.Y H:i', strtotime($this->used_at));
    }

    public static function getUsageCountForCoupon($couponId)
    {
        $instance = new static();
        $result = $instance->db->fetch(
            "SELECT COUNT(*) as count FROM coupon_usage WHERE coupon_id = ?",
            [$couponId]
        );

        return $result ? $result['count'] : 0;
    }

    public static function getUsageCountForUser($userId, $couponId = null)
    {
        $instance = new static();
        
        if ($couponId) {
            $result = $instance->db->fetch(
                "SELECT COUNT(*) as count FROM coupon_usage WHERE user_id = ? AND coupon_id = ?",
                [$userId, $couponId]
            );
        } else {
            $result = $instance->db->fetch(
                "SELECT COUNT(*) as count FROM coupon_usage WHERE user_id = ?",
                [$userId]
            );
        }

        return $result ? $result['count'] : 0;
    }

    public static function getUsageStats($couponId = null)
    {
        $instance = new static();
        
        if ($couponId) {
            $result = $instance->db->fetch(
                "SELECT COUNT(*) as total_usage, SUM(discount_amount) as total_discount 
                 FROM coupon_usage WHERE coupon_id = ?",
                [$couponId]
            );
        } else {
            $result = $instance->db->fetch(
                "SELECT COUNT(*) as total_usage, SUM(discount_amount) as total_discount 
                 FROM coupon_usage"
            );
        }

        return $result ?: ['total_usage' => 0, 'total_discount' => 0];
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['formatted_discount_amount'] = $this->getFormattedDiscountAmount();
        $array['formatted_used_at'] = $this->getFormattedUsedAt();
        return $array;
    }
}
