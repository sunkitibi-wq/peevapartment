<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'subdomain',
        'owner_email',
        'phone',
        'plan',
        'subscription_status',
        'subscription_ends_at',
        'paystack_customer_code',
        'paystack_subscription_code',
        'custom_domain',
    ];

    protected $casts = [
        'subscription_ends_at' => 'datetime',
    ];

    public function staffJobs()
    {
        return $this->hasMany(StaffJob::class);
    }

    public function isSubscriptionActive()
    {
        // Active or trialing, and end date hasn't passed
        if (in_array($this->subscription_status, ['active', 'trialing'])) {
            if ($this->subscription_ends_at && $this->subscription_ends_at->isPast()) {
                return false;
            }
            return true;
        }

        return false;
    }
}
