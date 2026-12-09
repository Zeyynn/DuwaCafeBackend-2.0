<?php

namespace Modules\Engagement\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Engagement\Enums\PointTransactionType;
use Modules\Order\Models\Order;
use Modules\User\Models\User;

class PointTransaction extends Model
{
    protected $fillable = ['user_id', 'order_id', 'type', 'points', 'balance_after', 'note'];

    protected function casts(): array
    {
        return [
            'type' => PointTransactionType::class,
            'points' => 'decimal:2',
            'balance_after' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
