<?php

namespace Modules\User\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Cart\Models\Cart;
use Modules\Menu\Models\Menu;
use Modules\User\Enums\UserRole;

#[UseFactory(UserFactory::class)]
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_code',
        'phone_number',
        'is_guest',
    ];

    protected $attributes = [
        'role' => 'user',
        'is_guest' => false,
        'points_balance' => 0,
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_guest' => 'boolean',
            'points_balance' => 'integer',
        ];
    }

    public function cart() {
        return $this->hasOne(Cart::class);
    }

    public function favourites() {
        return $this->belongsToMany(Menu::class, 'favourites', 'user_id', 'menu_item_id')->withPivot('created_at');
    }

    public function socialAccounts() {
        return $this->hasMany(SocialAccount::class);
    }

    public function savedCards() {
        return $this->hasMany(\Modules\Order\Models\SavedCard::class);
    }

    public function orders() {
        return $this->hasMany(\Modules\Order\Models\Order::class);
    }

    public function pointTransactions() {
        return $this->hasMany(\Modules\Engagement\Models\PointTransaction::class);
    }

    public function verificationCodes() {
        return $this->hasMany(VerificationCode::class);
    }
}
