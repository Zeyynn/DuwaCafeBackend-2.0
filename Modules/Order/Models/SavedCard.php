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

    protected $hidden = ['gateway_token'];

    protected function casts(): array
    {
        return ['is_default' => 'boolean'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
