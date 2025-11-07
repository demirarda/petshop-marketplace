<?php

namespace App\Models;

class OrderItem extends Model
{
    protected $table = 'order_items';
    protected $fillable = [
        'order_id', 'product_id', 'vendor_id', 'qty', 'unit_price', 'total',
        'commission_rate', 'commission_amount', 'net_to_vendor', 'created_at'
    ];

    public function order()
    {
        return Order::find($this->order_id);
    }

    public function product()
    {
        return Product::find($this->product_id);
    }

    public function vendor()
    {
        return Vendor::find($this->vendor_id);
    }

    public function getFormattedUnitPrice()
    {
        return number_format($this->unit_price, 2, ',', '.') . ' ₺';
    }

    public function getFormattedTotal()
    {
        return number_format($this->total, 2, ',', '.') . ' ₺';
    }

    public function getFormattedCommissionAmount()
    {
        return number_format($this->commission_amount, 2, ',', '.') . ' ₺';
    }

    public function getFormattedNetToVendor()
    {
        return number_format($this->net_to_vendor, 2, ',', '.') . ' ₺';
    }

    public function getCommissionPercentage()
    {
        return round($this->commission_rate * 100, 1);
    }

    public function calculateCommission()
    {
        $this->commission_amount = $this->commission_rate * $this->total;
        $this->net_to_vendor = $this->total - $this->commission_amount;
        return $this;
    }

    public static function createFromCartItem($cartItem, $orderId)
    {
        $product = Product::find($cartItem['product_id']);
        if (!$product) {
            return false;
        }

        $vendor = $product->vendor();
        if (!$vendor) {
            return false;
        }

        $unitPrice = $product->price;
        $total = $unitPrice * $cartItem['quantity'];
        $commissionRate = $vendor->commission_rate;

        $orderItem = new static([
            'order_id' => $orderId,
            'product_id' => $product->id,
            'vendor_id' => $vendor->id,
            'qty' => $cartItem['quantity'],
            'unit_price' => $unitPrice,
            'total' => $total,
            'commission_rate' => $commissionRate
        ]);

        $orderItem->calculateCommission();
        return $orderItem->save() ? $orderItem : false;
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['formatted_unit_price'] = $this->getFormattedUnitPrice();
        $array['formatted_total'] = $this->getFormattedTotal();
        $array['formatted_commission_amount'] = $this->getFormattedCommissionAmount();
        $array['formatted_net_to_vendor'] = $this->getFormattedNetToVendor();
        $array['commission_percentage'] = $this->getCommissionPercentage();
        return $array;
    }
}
