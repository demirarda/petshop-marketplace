<?php

namespace App\Models;

class Order extends Model
{
    protected $table = 'orders';
    protected $fillable = [
        'user_id', 'order_number', 'status', 'payment_method', 'payment_status',
        'total_amount', 'shipping_amount', 'tax_amount', 'discount_amount',
        'shipping_address_id', 'billing_address_id', 'notes', 'shipped_at',
        'delivered_at', 'created_at', 'updated_at'
    ];

    public function user()
    {
        return User::find($this->user_id);
    }

    public function items()
    {
        return OrderItem::where('order_id', '=', $this->id);
    }

    public function shippingAddress()
    {
        return Address::find($this->shipping_address_id);
    }

    public function billingAddress()
    {
        return Address::find($this->billing_address_id);
    }

    public function payment()
    {
        return Payment::first('order_id', '=', $this->id);
    }

    public function reviews()
    {
        return Review::where('order_id', '=', $this->id);
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isPaid()
    {
        return $this->status === 'paid';
    }

    public function isProcessing()
    {
        return $this->status === 'processing';
    }

    public function isShipped()
    {
        return $this->status === 'shipped';
    }

    public function isDelivered()
    {
        return $this->status === 'delivered';
    }

    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    public function isRefunded()
    {
        return $this->status === 'refunded';
    }

    public function getStatusName()
    {
        $statuses = [
            'pending' => 'Beklemede',
            'paid' => 'Ödendi',
            'processing' => 'Hazırlanıyor',
            'shipped' => 'Kargoya Verildi',
            'delivered' => 'Teslim Edildi',
            'cancelled' => 'İptal Edildi',
            'refunded' => 'İade Edildi'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    public function getStatusColor()
    {
        $colors = [
            'pending' => 'yellow',
            'paid' => 'blue',
            'processing' => 'purple',
            'shipped' => 'indigo',
            'delivered' => 'green',
            'cancelled' => 'red',
            'refunded' => 'gray'
        ];

        return $colors[$this->status] ?? 'gray';
    }

    public function getPaymentStatusName()
    {
        $statuses = [
            'pending' => 'Beklemede',
            'paid' => 'Ödendi',
            'failed' => 'Başarısız',
            'refunded' => 'İade Edildi'
        ];

        return $statuses[$this->payment_status] ?? $this->payment_status;
    }

    public function getPaymentMethodName()
    {
        $methods = [
            'eft' => 'Havale/EFT',
            'cod' => 'Kapıda Ödeme',
            'card' => 'Kredi Kartı'
        ];

        return $methods[$this->payment_method] ?? $this->payment_method;
    }

    public function getTotalItems()
    {
        $result = $this->db->fetch(
            "SELECT SUM(qty) as total FROM order_items WHERE order_id = ?",
            [$this->id]
        );

        return $result ? $result['total'] : 0;
    }

    public function getTotalCommission()
    {
        $result = $this->db->fetch(
            "SELECT SUM(commission_amount) as total FROM order_items WHERE order_id = ?",
            [$this->id]
        );

        return $result ? $result['total'] : 0;
    }

    public function getNetTotal()
    {
        return $this->total_amount - $this->getTotalCommission();
    }

    public function getFormattedTotal()
    {
        return number_format($this->total_amount, 2, ',', '.') . ' ₺';
    }

    public function getFormattedShippingAmount()
    {
        return number_format($this->shipping_amount, 2, ',', '.') . ' ₺';
    }

    public function getFormattedTaxAmount()
    {
        return number_format($this->tax_amount, 2, ',', '.') . ' ₺';
    }

    public function getFormattedDiscountAmount()
    {
        return number_format($this->discount_amount, 2, ',', '.') . ' ₺';
    }

    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'paid', 'processing']);
    }

    public function canBeRefunded()
    {
        return in_array($this->status, ['delivered']);
    }

    public function cancel()
    {
        if (!$this->canBeCancelled()) {
            return false;
        }

        $this->status = 'cancelled';
        $this->updated_at = date('Y-m-d H:i:s');

        // Restore stock for all items
        foreach ($this->items() as $item) {
            $product = $item->product();
            if ($product) {
                $product->increaseStock($item->qty);
            }
        }

        return $this->save();
    }

    public function markAsPaid()
    {
        $this->status = 'paid';
        $this->payment_status = 'paid';
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function markAsProcessing()
    {
        $this->status = 'processing';
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function markAsShipped()
    {
        $this->status = 'shipped';
        $this->shipped_at = date('Y-m-d H:i:s');
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function markAsDelivered()
    {
        $this->status = 'delivered';
        $this->delivered_at = date('Y-m-d H:i:s');
        $this->updated_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function markAsRefunded()
    {
        if (!$this->canBeRefunded()) {
            return false;
        }

        $this->status = 'refunded';
        $this->payment_status = 'refunded';
        $this->updated_at = date('Y-m-d H:i:s');

        // Restore stock for all items
        foreach ($this->items() as $item) {
            $product = $item->product();
            if ($product) {
                $product->increaseStock($item->qty);
            }
        }

        return $this->save();
    }

    public static function generateOrderNumber()
    {
        $prefix = 'PS';
        $date = date('Ymd');
        $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        return $prefix . $date . $random;
    }

    public function getVendors()
    {
        $result = $this->db->fetchAll(
            "SELECT DISTINCT v.* FROM vendors v 
             JOIN order_items oi ON v.id = oi.vendor_id 
             WHERE oi.order_id = ?",
            [$this->id]
        );

        return array_map(function($row) {
            return new Vendor($row);
        }, $result);
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['status_name'] = $this->getStatusName();
        $array['status_color'] = $this->getStatusColor();
        $array['payment_status_name'] = $this->getPaymentStatusName();
        $array['payment_method_name'] = $this->getPaymentMethodName();
        $array['total_items'] = $this->getTotalItems();
        $array['total_commission'] = $this->getTotalCommission();
        $array['net_total'] = $this->getNetTotal();
        $array['formatted_total'] = $this->getFormattedTotal();
        $array['formatted_shipping_amount'] = $this->getFormattedShippingAmount();
        $array['formatted_tax_amount'] = $this->getFormattedTaxAmount();
        $array['formatted_discount_amount'] = $this->getFormattedDiscountAmount();
        $array['can_be_cancelled'] = $this->canBeCancelled();
        $array['can_be_refunded'] = $this->canBeRefunded();
        return $array;
    }
}
