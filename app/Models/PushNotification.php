<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class PushNotification extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id', 'user_type', 'type', 'title', 'body', 'data',
        'read', 'read_at', 'sent_at', 'delivered_at',
    ];

    protected $casts = [
        'data' => 'json',
        'read' => 'boolean',
        'read_at' => 'datetime',
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
