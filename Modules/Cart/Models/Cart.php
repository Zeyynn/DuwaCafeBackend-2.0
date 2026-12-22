<?php

namespace Modules\Cart\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Store\Models\DiningTable;
use Modules\User\Models\User;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'dining_table_id',
    ];

    public function items()
    {
        return $this->hasMany(CartMenu::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function diningTable()
    {
        return $this->belongsTo(DiningTable::class);
    }
}
