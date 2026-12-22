<?php

namespace Modules\Store\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Modules\Order\Models\Order;

class DiningTable extends Model
{
    protected $fillable = ['label', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(fn (DiningTable $table) => $table->qr_token ??= Str::random(40));
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
