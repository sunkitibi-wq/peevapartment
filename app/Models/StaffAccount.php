<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class StaffAccount extends TenantModel
{
    use HasApiTokens, HasFactory;

    protected $fillable = ['name', 'email', 'role', 'phone', 'password_hash', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
