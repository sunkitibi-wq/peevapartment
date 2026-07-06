<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'tenant_id', 'category', 'name', 'description', 'price',
        'image_url', 'dietary_info', 'prep_time_minutes', 'is_available',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
        'dietary_info' => 'array',
    ];

    protected $guarded = ['id'];
}
