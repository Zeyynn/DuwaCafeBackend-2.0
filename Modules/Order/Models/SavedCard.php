<?php

namespace Modules\Order\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Models\User;

class SavedCard extends Model
{
    protected $fillable = [
        'user_id', 'gateway', 'gateway_token', 'brand', 'last_four',
        'exp_month', 'exp_year', 'holder_name', 'is_default',
    ];

    protected $hidden = ['gateway_token', 'gateway_token_hash'];

    protected function casts(): array
    {
        return ['gateway_token' => 'encrypted', 'is_default' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saving(fn (SavedCard $card) => $card->gateway_token_hash = hash('sha256', $card->gateway_token));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
