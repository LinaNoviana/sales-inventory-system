<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Payment extends Model
{
    protected $primaryKey = 'payment_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'payment_created_at';
    const UPDATED_AT = 'payment_updated_at';

    protected $fillable = [
        'payment_id',
        'order_id',
        'payment_status',
        'payment_method',
        'payment_sender_bank',
        'payment_sender_name',
        'payment_proof',
    ];

    // --- Backward Compatibility Accessors ---
    public function getSenderBankAttribute() { return $this->payment_sender_bank; }
    public function setSenderBankAttribute($value) { $this->payment_sender_bank = $value; }

    public function getSenderNameAttribute() { return $this->payment_sender_name; }
    public function setSenderNameAttribute($value) { $this->payment_sender_name = $value; }

    public function order(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public static function generateNewId()
    {
        $prefix = 'PY';
        $latestPayment = self::where('payment_id', 'LIKE', $prefix . '%')
            ->orderBy('payment_id', 'desc')
            ->first();

        $nextNumber = 1;
        if ($latestPayment) {
            $numberStr = substr($latestPayment->payment_id, strlen($prefix));
            if (is_numeric($numberStr)) {
                $nextNumber = intval($numberStr) + 1;
            }
        }
        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
