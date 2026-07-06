<?php

namespace App\Models;

class Apartment extends TenantModel
{
    protected $fillable = [
        'name',
        'type',
        'capacity',
        'price',
        'description',
        'status',
        'amenities',
        'imageUrl',
        'images',
    ];

    protected $casts = [
        'amenities' => 'array',
        'images' => 'array',
    ];
}
