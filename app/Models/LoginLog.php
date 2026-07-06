<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoginLog extends TenantModel
{
    use HasFactory;

    protected $fillable = ['email', 'role', 'status', 'ip_address', 'logged_at'];

    protected $casts = ['logged_at' => 'datetime'];
}
