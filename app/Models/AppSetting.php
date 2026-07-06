<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppSetting extends TenantModel
{
    use HasFactory;

    protected $fillable = ['key', 'value'];

    protected $casts = [];
}
