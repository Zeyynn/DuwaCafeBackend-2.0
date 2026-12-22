<?php

namespace Modules\Order\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Menu\Enums\Temperature;
use Modules\Menu\Models\Menu;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'menu_item_id', 'name', 'temperature', 'unit_price_sen', 'quantity', 'line_total_sen', 'notes'];

    protected function casts(): array
    {
        return ['temperature' => Temperature::class];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_item_id')->withTrashed();
    }
}
