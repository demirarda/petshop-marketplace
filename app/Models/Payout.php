<?php

namespace App\Models;

class Payout extends Model
{
    protected $table = 'payouts';
    protected $fillable = [
        'vendor_id', 'amount', 'iban', 'account_holder', 'status',
        'processed_at', 'notes', 'created_at'
    ];

    public function vendor()
    {
        return Vendor::find($this->vendor_id);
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

    public function getStatusName()
    {
        $statuses = [
            'pending' => 'Beklemede',
            'processing' => 'İşleniyor',
            'completed' => 'Tamamlandı',
            'failed' => 'Başarısız',
            'cancelled' => 'İptal Edildi'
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
            'cancelled' => 'gray'
        ];

        return $colors[$this->status] ?? 'gray';
    }

    public function getFormattedAmount()
    {
        return number_format($this->amount, 2, ',', '.') . ' ₺';
    }

    public function getMaskedIban()
    {
        if (strlen($this->iban) < 8) {
            return $this->iban;
        }

        $start = substr($this->iban, 0, 4);
        $end = substr($this->iban, -4);
        $middle = str_repeat('*', strlen($this->iban) - 8);

        return $start . $middle . $end;
    }

    public function markAsProcessing()
    {
        $this->status = 'processing';
        $this->processed_at = date('Y-m-d H:i:s');
        return $this->save();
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

    public function toArray()
    {
        $array = parent::toArray();
        $array['status_name'] = $this->getStatusName();
        $array['status_color'] = $this->getStatusColor();
        $array['formatted_amount'] = $this->getFormattedAmount();
        $array['masked_iban'] = $this->getMaskedIban();
        return $array;
    }
}
