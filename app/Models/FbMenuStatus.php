<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class FbMenuStatus extends TenantModel
{
    use HasFactory;

    protected $fillable = ['item_id', 'status'];

    protected $casts = [];
}
