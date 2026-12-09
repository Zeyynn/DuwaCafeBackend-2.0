<?php

namespace Modules\Store\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Order\Models\Order;

class Store extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'address_line', 'city', 'state', 'postcode', 'country',
        'phone', 'latitude', 'longitude', 'opens_at', 'closes_at',
        'accepts_pickup', 'accepts_delivery', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'accepts_pickup' => 'boolean',
            'accepts_delivery' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
