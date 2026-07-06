<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class UserDevice extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id', 'platform', 'device_id', 'device_name', 'push_token',
        'push_token_expires_at', 'biometric_key', 'is_trusted', 'last_used_at',
    ];

    protected $casts = [
        'is_trusted' => 'boolean',
        'push_token_expires_at' => 'datetime',
        'last_used_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
