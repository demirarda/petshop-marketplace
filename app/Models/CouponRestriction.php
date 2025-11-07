<?php

namespace App\Models;

class CouponRestriction extends Model
{
    protected $table = 'coupon_restrictions';
    protected $fillable = [
        'coupon_id', 'restriction_type', 'restriction_value'
    ];

    public function coupon()
    {
        return Coupon::find($this->coupon_id);
    }

    public function getTypeName()
    {
        $types = [
            'category' => 'Kategori',
            'product' => 'Ürün',
            'vendor' => 'Satıcı',
            'user_role' => 'Kullanıcı Rolü',
            'user_id' => 'Kullanıcı',
            'min_quantity' => 'Minimum Miktar'
        ];

        return $types[$this->restriction_type] ?? $this->restriction_type;
    }

    public function getValueText()
    {
        switch ($this->restriction_type) {
            case 'category':
                $categoryIds = explode(',', $this->restriction_value);
                $categories = [];
                foreach ($categoryIds as $id) {
                    $category = Category::find(trim($id));
                    if ($category) {
                        $categories[] = $category->name;
                    }
                }
                return implode(', ', $categories);

            case 'product':
                $productIds = explode(',', $this->restriction_value);
                $products = [];
                foreach ($productIds as $id) {
                    $product = Product::find(trim($id));
                    if ($product) {
                        $products[] = $product->title;
                    }
                }
                return implode(', ', $products);

            case 'vendor':
                $vendorIds = explode(',', $this->restriction_value);
                $vendors = [];
                foreach ($vendorIds as $id) {
                    $vendor = Vendor::find(trim($id));
                    if ($vendor) {
                        $vendors[] = $vendor->business_name;
                    }
                }
                return implode(', ', $vendors);

            case 'user_role':
                $roles = explode(',', $this->restriction_value);
                $roleNames = [];
                foreach ($roles as $role) {
                    $roleNames[] = $this->getRoleName(trim($role));
                }
                return implode(', ', $roleNames);

            case 'user_id':
                $userIds = explode(',', $this->restriction_value);
                $users = [];
                foreach ($userIds as $id) {
                    $user = User::find(trim($id));
                    if ($user) {
                        $users[] = $user->name;
                    }
                }
                return implode(', ', $users);

            case 'min_quantity':
                return $this->restriction_value . ' adet';

            default:
                return $this->restriction_value;
        }
    }

    private function getRoleName($role)
    {
        $roles = [
            'customer' => 'Müşteri',
            'vendor' => 'Satıcı',
            'vet' => 'Veteriner',
            'admin' => 'Yönetici'
        ];

        return $roles[$role] ?? $role;
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['type_name'] = $this->getTypeName();
        $array['value_text'] = $this->getValueText();
        return $array;
    }
}
