<?php

namespace Modules\Engagement\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Engagement\Enums\ContactStatus;
use Modules\Engagement\Enums\ContactTopic;
use Modules\User\Models\User;

class ContactMessage extends Model
{
    protected $fillable = ['user_id', 'full_name', 'phone', 'email', 'topic', 'message', 'status', 'handled_by'];

    protected function casts(): array
    {
        return ['topic' => ContactTopic::class, 'status' => ContactStatus::class];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
