<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tenant;
use Illuminate\Support\Carbon;

class SubscriptionController extends Controller
{
    public function status(Request $request)
    {
        $tenantId = app()->bound('tenant_id') ? app('tenant_id') : auth()->user()->tenant_id;
        $tenant = Tenant::findOrFail($tenantId);

        return response()->json([
            'status' => $tenant->subscription_status,
            'ends_at' => $tenant->subscription_ends_at,
            'plan' => $tenant->plan,
            'is_active' => $tenant->isSubscriptionActive(),
        ]);
    }

    public function subscribe(Request $request)
    {
        $tenantId = app()->bound('tenant_id') ? app('tenant_id') : auth()->user()->tenant_id;
        $tenant = Tenant::findOrFail($tenantId);

        $validated = $request->validate([
            'plan' => 'required|string',
            'duration_days' => 'required|integer',
            'payment_reference' => 'required|string'
        ]);

        // In a real scenario, we would verify the payment_reference with Paystack here.
        // For now, we simulate success if a reference is provided.

        $tenant->update([
            'subscription_status' => 'active',
            'plan' => $validated['plan'],
            'subscription_ends_at' => Carbon::now()->addDays($validated['duration_days']),
            'paystack_subscription_code' => $validated['payment_reference']
        ]);

        return response()->json([
            'message' => 'Subscription successfully activated/renewed.',
            'status' => $tenant->subscription_status,
            'ends_at' => $tenant->subscription_ends_at,
            'is_active' => $tenant->isSubscriptionActive()
        ]);
    }
}
