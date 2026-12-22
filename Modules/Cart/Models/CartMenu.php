<?php

namespace Modules\Cart\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Modules\Cart\Observers\CartObserver;
use Modules\Menu\Enums\Temperature;
use Modules\Menu\Models\Menu;

#[ObservedBy([CartObserver::class])]
class CartMenu extends Model
{
    protected $table = 'cart_items';

    protected $fillable = [
        'cart_id',
        'menu_item_id',
        'temperature',
        'quantity',
        'notes',
    ];

    protected function casts(): array
    {
        return ['temperature' => Temperature::class];
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_item_id');
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function getUserAttribute()
    {
        return $this->cart->user;
    }

    public function getTotalPriceAttribute(): float
    {
        return $this->quantity * $this->menu->priceSenFor($this->temperature) / 100;
    }
}
