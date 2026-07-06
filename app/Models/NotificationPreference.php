<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class NotificationPreference extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id', 'user_type', 'push_enabled', 'email_enabled',
        'sms_enabled', 'quiet_hours_start', 'quiet_hours_end', 'preferences',
    ];

    protected $casts = [
        'push_enabled' => 'boolean',
        'email_enabled' => 'boolean',
        'sms_enabled' => 'boolean',
        'quiet_hours_start' => 'datetime',
        'quiet_hours_end' => 'datetime',
        'preferences' => 'json',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
