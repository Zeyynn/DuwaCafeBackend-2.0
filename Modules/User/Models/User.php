<?php

namespace Modules\User\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Cart\Models\Cart;
use Modules\Menu\Models\Menu;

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
        'social_provider',
        'social_id',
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
            'is_guest' => 'boolean',
        ];
    }

    public function carts() {
        return $this->hasMany(Cart::class, 'user_id', 'id');
    }

    public function menus() {
        return $this->hasManyThrough(Menu::class, Cart::class, 'user_id', 'menu_id', 'id', 'menu_id');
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
