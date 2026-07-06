<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class GymMember extends TenantModel
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'membership_type', 'status', 'joined_at'];

    protected $casts = ['joined_at' => 'datetime'];
}
