<?php

namespace Modules\Store\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * The cafe's one settings row, created by the migration. Read it with CafeSetting::current().
 */
class CafeSetting extends Model
{
    protected $fillable = [
        'name', 'phone', 'email', 'address', 'is_accepting_orders', 'sst_rate', 'iced_extra_sen',
        'earn_sen_per_point', 'redeem_points', 'redeem_value_sen', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_accepting_orders' => 'boolean',
            'sst_rate' => 'decimal:2',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrFail();
    }
}
