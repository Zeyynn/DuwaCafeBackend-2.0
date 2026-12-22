<?php

namespace Modules\Store\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Models\User;

class CafeClosure extends Model
{
    protected $fillable = ['starts_on', 'ends_on', 'reason', 'created_by'];

    protected function casts(): array
    {
        return ['starts_on' => 'date', 'ends_on' => 'date'];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
