<?php

namespace Modules\Order\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Engagement\Models\PointTransaction;
use Modules\Order\Enums\OrderStatus;
use Modules\Store\Models\DiningTable;
use Modules\User\Models\User;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'dining_table_id', 'table_label', 'status',
        'subtotal_sen', 'points_redeemed', 'points_discount_sen', 'total_sen', 'sst_rate', 'sst_sen',
        'points_earned', 'notes', 'paid_at', 'served_at', 'cancelled_at', 'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'sst_rate' => 'decimal:2',
            'paid_at' => 'datetime',
            'served_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function diningTable()
    {
        return $this->belongsTo(DiningTable::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(OrderStatusLog::class);
    }

    public function pointTransactions()
    {
        return $this->hasMany(PointTransaction::class);
    }
}
