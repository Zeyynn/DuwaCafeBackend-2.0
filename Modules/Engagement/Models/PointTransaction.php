<?php

namespace Modules\Engagement\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Engagement\Enums\PointTransactionType;
use Modules\Order\Models\Order;
use Modules\User\Models\User;

class PointTransaction extends Model
{
    // Rows are only ever added.
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'order_id', 'type', 'points', 'balance_after', 'created_by', 'note'];

    protected function casts(): array
    {
        return [
            'type' => PointTransactionType::class,
            'points' => 'integer',
            'balance_after' => 'integer',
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
