<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class CommunityPost extends TenantModel
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'authorName', 'authorEmail', 'date', 'likes', 'comments'];

    protected $casts = ['date' => 'datetime', 'likes' => 'array', 'comments' => 'array'];
}
