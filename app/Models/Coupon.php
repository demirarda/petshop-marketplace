<?php

namespace App\Models;

class Coupon extends Model
{
    protected $table = 'coupons';
    protected $fillable = [
        'code', 'name', 'description', 'discount_type', 'discount_value', 
        'minimum_amount', 'maximum_discount', 'usage_limit', 'usage_count', 
        'user_limit', 'is_active', 'start_date', 'end_date', 'created_by'
    ];

    public function restrictions()
    {
        return CouponRestriction::where('coupon_id', '=', $this->id);
    }

    public function usages()
    {
        return CouponUsage::where('coupon_id', '=', $this->id);
    }

    public function creator()
    {
        return User::find($this->created_by);
    }

    public function isActive()
    {
        return $this->is_active == 1;
    }

    public function isPercentageDiscount()
    {
        return $this->discount_type === 'percentage';
    }

    public function isFixedAmountDiscount()
    {
        return $this->discount_type === 'fixed_amount';
    }

    public function isFreeShipping()
    {
        return $this->discount_type === 'free_shipping';
    }

    public function isExpired()
    {
        if (!$this->end_date) {
            return false;
        }
        return strtotime($this->end_date) < time();
    }

    public function isNotStarted()
    {
        if (!$this->start_date) {
            return false;
        }
        return strtotime($this->start_date) > time();
    }

    public function isValid()
    {
        return $this->isActive() && 
               !$this->isExpired() && 
               !$this->isNotStarted() && 
               ($this->usage_limit === null || $this->usage_count < $this->usage_limit);
    }

    public function hasReachedUsageLimit()
    {
        return $this->usage_limit !== null && $this->usage_count >= $this->usage_limit;
    }

    public function calculateDiscount($cartTotal, $cartItems = [])
    {
        if (!$this->isValid()) {
            return ['success' => false, 'error' => 'Kupon geçersiz.'];
        }

        // Check minimum amount
        if ($cartTotal < $this->minimum_amount) {
            return [
                'success' => false, 
                'error' => 'Minimum sepet tutarı: ' . number_format($this->minimum_amount, 2) . ' TL'
            ];
        }

        // Check restrictions
        $restrictionCheck = $this->checkRestrictions($cartItems);
        if (!$restrictionCheck['success']) {
            return $restrictionCheck;
        }

        $discountAmount = 0;

        if ($this->isPercentageDiscount()) {
            $discountAmount = ($cartTotal * $this->discount_value) / 100;
            
            // Apply maximum discount limit
            if ($this->maximum_discount && $discountAmount > $this->maximum_discount) {
                $discountAmount = $this->maximum_discount;
            }
        } elseif ($this->isFixedAmountDiscount()) {
            $discountAmount = $this->discount_value;
        } elseif ($this->isFreeShipping()) {
            // Free shipping discount would be calculated separately
            $discountAmount = 0;
        }

        return [
            'success' => true,
            'discount_amount' => $discountAmount,
            'discount_type' => $this->discount_type,
            'discount_value' => $this->discount_value
        ];
    }

    public function checkRestrictions($cartItems)
    {
        $restrictions = $this->restrictions()->all();

        foreach ($restrictions as $restriction) {
            switch ($restriction->restriction_type) {
                case 'category':
                    if (!$this->checkCategoryRestriction($restriction->restriction_value, $cartItems)) {
                        return ['success' => false, 'error' => 'Bu kupon sadece belirli kategorilerde geçerlidir.'];
                    }
                    break;

                case 'product':
                    if (!$this->checkProductRestriction($restriction->restriction_value, $cartItems)) {
                        return ['success' => false, 'error' => 'Bu kupon sadece belirli ürünlerde geçerlidir.'];
                    }
                    break;

                case 'vendor':
                    if (!$this->checkVendorRestriction($restriction->restriction_value, $cartItems)) {
                        return ['success' => false, 'error' => 'Bu kupon sadece belirli satıcılarda geçerlidir.'];
                    }
                    break;

                case 'user_role':
                    if (!$this->checkUserRoleRestriction($restriction->restriction_value)) {
                        return ['success' => false, 'error' => 'Bu kupon sadece belirli kullanıcı türleri için geçerlidir.'];
                    }
                    break;

                case 'user_id':
                    if (!$this->checkUserIdRestriction($restriction->restriction_value)) {
                        return ['success' => false, 'error' => 'Bu kupon sadece belirli kullanıcılar için geçerlidir.'];
                    }
                    break;

                case 'min_quantity':
                    if (!$this->checkMinQuantityRestriction($restriction->restriction_value, $cartItems)) {
                        return ['success' => false, 'error' => 'Bu kupon minimum ' . $restriction->restriction_value . ' adet ürün için geçerlidir.'];
                    }
                    break;
            }
        }

        return ['success' => true];
    }

    private function checkCategoryRestriction($categoryIds, $cartItems)
    {
        $allowedCategories = explode(',', $categoryIds);
        $allowedCategories = array_map('trim', $allowedCategories);

        foreach ($cartItems as $item) {
            $product = $item['product'] ?? null;
            if ($product && !in_array($product->category_id, $allowedCategories)) {
                return false;
            }
        }

        return true;
    }

    private function checkProductRestriction($productIds, $cartItems)
    {
        $allowedProducts = explode(',', $productIds);
        $allowedProducts = array_map('trim', $allowedProducts);

        foreach ($cartItems as $item) {
            $product = $item['product'] ?? null;
            if ($product && !in_array($product->id, $allowedProducts)) {
                return false;
            }
        }

        return true;
    }

    private function checkVendorRestriction($vendorIds, $cartItems)
    {
        $allowedVendors = explode(',', $vendorIds);
        $allowedVendors = array_map('trim', $allowedVendors);

        foreach ($cartItems as $item) {
            $product = $item['product'] ?? null;
            if ($product && !in_array($product->vendor_id, $allowedVendors)) {
                return false;
            }
        }

        return true;
    }

    private function checkUserRoleRestriction($allowedRoles)
    {
        if (!Auth::check()) {
            return false;
        }

        $userRoles = explode(',', $allowedRoles);
        $userRoles = array_map('trim', $userRoles);

        return in_array(Auth::user()->role, $userRoles);
    }

    private function checkUserIdRestriction($allowedUserIds)
    {
        if (!Auth::check()) {
            return false;
        }

        $userIds = explode(',', $allowedUserIds);
        $userIds = array_map('trim', $userIds);

        return in_array(Auth::user()->id, $userIds);
    }

    private function checkMinQuantityRestriction($minQuantity, $cartItems)
    {
        $totalQuantity = 0;
        foreach ($cartItems as $item) {
            $totalQuantity += $item['quantity'];
        }

        return $totalQuantity >= $minQuantity;
    }

    public function canBeUsedByUser($userId)
    {
        if (!$this->isValid()) {
            return false;
        }

        // Check user usage limit
        $userUsageCount = CouponUsage::where('coupon_id', '=', $this->id)
                                   ->where('user_id', '=', $userId)
                                   ->count();

        return $userUsageCount < $this->user_limit;
    }

    public function use($userId, $orderId = null, $discountAmount = 0)
    {
        if (!$this->canBeUsedByUser($userId)) {
            return false;
        }

        // Create usage record
        $usage = new CouponUsage([
            'coupon_id' => $this->id,
            'user_id' => $userId,
            'order_id' => $orderId,
            'discount_amount' => $discountAmount
        ]);

        if ($usage->save()) {
            // Increment usage count
            $this->usage_count++;
            $this->save();

            return $usage;
        }

        return false;
    }

    public function getDiscountText()
    {
        if ($this->isPercentageDiscount()) {
            return '%' . $this->discount_value . ' indirim';
        } elseif ($this->isFixedAmountDiscount()) {
            return number_format($this->discount_value, 2) . ' TL indirim';
        } elseif ($this->isFreeShipping()) {
            return 'Ücretsiz kargo';
        }

        return 'İndirim';
    }

    public function getValidityText()
    {
        if ($this->isExpired()) {
            return 'Süresi dolmuş';
        } elseif ($this->isNotStarted()) {
            return 'Henüz başlamamış';
        } elseif (!$this->isActive()) {
            return 'Pasif';
        } elseif ($this->hasReachedUsageLimit()) {
            return 'Kullanım limiti dolmuş';
        }

        return 'Geçerli';
    }

    public function getFormattedDates()
    {
        $dates = [];
        
        if ($this->start_date) {
            $dates['start'] = date('d.m.Y', strtotime($this->start_date));
        }
        
        if ($this->end_date) {
            $dates['end'] = date('d.m.Y', strtotime($this->end_date));
        }

        return $dates;
    }

    public static function findByCode($code)
    {
        $code = strtoupper(trim($code));
        return static::first('code', '=', $code);
    }

    public static function getActiveCoupons()
    {
        $instance = new static();
        $results = $instance->db->fetchAll(
            "SELECT * FROM coupons 
             WHERE is_active = 1 
             AND (end_date IS NULL OR end_date > ?) 
             AND (start_date IS NULL OR start_date <= ?) 
             AND (usage_limit IS NULL OR usage_count < usage_limit)",
            [date('Y-m-d H:i:s'), date('Y-m-d H:i:s')]
        );

        return array_map(function($row) {
            return new static($row);
        }, $results);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['is_valid'] = $this->isValid();
        $array['discount_text'] = $this->getDiscountText();
        $array['validity_text'] = $this->getValidityText();
        $array['formatted_dates'] = $this->getFormattedDates();
        return $array;
    }
}
