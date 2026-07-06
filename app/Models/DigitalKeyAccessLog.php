<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DigitalKeyAccessLog extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'digital_key_id', 'timestamp', 'method', 'granted', 'reason', 'device_id',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'granted' => 'boolean',
    ];

    public function digitalKey()
    {
        return $this->belongsTo(DigitalKey::class);
    }
}
