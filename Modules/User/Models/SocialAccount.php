<?php

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Enums\SocialProvider;

class SocialAccount extends Model
{
    protected $table = 'user_social_accounts';

    protected $fillable = ['user_id', 'provider', 'provider_user_id'];

    protected function casts(): array
    {
        return ['provider' => SocialProvider::class];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
