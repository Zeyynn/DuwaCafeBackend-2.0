<?php

namespace Modules\Order\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Order\Enums\PaymentMethod;
use Modules\Order\Enums\PaymentStatus;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'method', 'bank_name', 'saved_card_id', 'card_brand', 'card_last_four',
        'gateway', 'gateway_reference', 'amount_sen', 'status', 'failure_reason', 'paid_at', 'refunded_at',
    ];

    protected function casts(): array
    {
        return [
            'method' => PaymentMethod::class,
            'status' => PaymentStatus::class,
            'paid_at' => 'datetime',
            'refunded_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function savedCard()
    {
        return $this->belongsTo(SavedCard::class);
    }
}
