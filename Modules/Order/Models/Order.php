<?php

namespace Modules\Order\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Cart\Models\Cart;
use Modules\Order\Enums\OrderStatus;
use Modules\Order\Enums\OrderType;
use Modules\Store\Models\Store;
use Modules\User\Models\User;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'store_id', 'cart_id', 'order_type', 'status',
        'pickup_from', 'pickup_until',
        'delivery_address', 'delivery_city', 'delivery_state', 'delivery_postcode', 'contact_phone',
        'subtotal', 'sst_rate', 'sst_amount', 'delivery_fee', 'total',
        'points_earned', 'notes', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'order_type' => OrderType::class,
            'status' => OrderStatus::class,
            'pickup_from' => 'datetime',
            'pickup_until' => 'datetime',
            'cancelled_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'sst_rate' => 'decimal:2',
            'sst_amount' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'points_earned' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class, 'cart_id', 'cart_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
