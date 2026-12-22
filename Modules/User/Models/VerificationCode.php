<?php

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Enums\VerificationChannel;

class VerificationCode extends Model
{
    /** Wrong tries allowed before a code stops working. */
    public const MAX_ATTEMPTS = 5;

    protected $fillable = [
        'user_id',
        'channel',
        'code_hash',
        'attempts',
        'expires_at',
        'used_at',
    ];

    protected function casts(): array
    {
        return [
            'channel' => VerificationChannel::class,
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
