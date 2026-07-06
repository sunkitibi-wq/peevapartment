<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Announcement extends TenantModel
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'date', 'author', 'likes'];

    protected $casts = ['date' => 'datetime', 'likes' => 'array'];
}
