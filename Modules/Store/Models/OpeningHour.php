<?php

namespace Modules\Store\Models;

use Illuminate\Database\Eloquent\Model;

class OpeningHour extends Model
{
    // weekday: 1 = Monday to 7 = Sunday
    protected $fillable = ['weekday', 'opens_at', 'closes_at', 'is_closed'];

    protected function casts(): array
    {
        return ['is_closed' => 'boolean'];
    }
}
