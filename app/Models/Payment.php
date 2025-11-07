<?php

namespace App\Models;

class Payment extends Model
{
    protected $table = 'payments';
    protected $fillable = [
        'order_id', 'provider', 'provider_transaction_id', 'status', 'amount',
        'commission_total', 'net_total', 'currency', 'payment_method',
        'gateway_response', 'processed_at', 'created_at'
    ];

    public function order()
    {
        return Order::find($this->order_id);
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isProcessing()
    {
        return $this->status === 'processing';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isFailed()
    {
        return $this->status === 'failed';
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
            'processing' => 'İşleniyor',
            'completed' => 'Tamamlandı',
            'failed' => 'Başarısız',
            'cancelled' => 'İptal Edildi',
            'refunded' => 'İade Edildi'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    public function getStatusColor()
    {
        $colors = [
            'pending' => 'yellow',
            'processing' => 'blue',
            'completed' => 'green',
            'failed' => 'red',
            'cancelled' => 'gray',
            'refunded' => 'orange'
        ];

        return $colors[$this->status] ?? 'gray';
    }

    public function getFormattedAmount()
    {
        return number_format($this->amount, 2, ',', '.') . ' ' . $this->currency;
    }

    public function getFormattedCommissionTotal()
    {
        return number_format($this->commission_total, 2, ',', '.') . ' ' . $this->currency;
    }

    public function getFormattedNetTotal()
    {
        return number_format($this->net_total, 2, ',', '.') . ' ' . $this->currency;
    }

    public function getGatewayResponse()
    {
        if (!$this->gateway_response) {
            return null;
        }

        return json_decode($this->gateway_response, true);
    }

    public function setGatewayResponse($response)
    {
        $this->gateway_response = json_encode($response);
    }

    public function markAsCompleted()
    {
        $this->status = 'completed';
        $this->processed_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function markAsFailed()
    {
        $this->status = 'failed';
        $this->processed_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function markAsCancelled()
    {
        $this->status = 'cancelled';
        $this->processed_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function markAsRefunded()
    {
        $this->status = 'refunded';
        $this->processed_at = date('Y-m-d H:i:s');
        return $this->save();
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['status_name'] = $this->getStatusName();
        $array['status_color'] = $this->getStatusColor();
        $array['formatted_amount'] = $this->getFormattedAmount();
        $array['formatted_commission_total'] = $this->getFormattedCommissionTotal();
        $array['formatted_net_total'] = $this->getFormattedNetTotal();
        $array['gateway_response'] = $this->getGatewayResponse();
        return $array;
    }
}
