<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Tenant;

class CheckTenantSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenantId = app()->bound('tenant_id') ? app('tenant_id') : null;

        if (!$tenantId && auth()->check()) {
            $tenantId = auth()->user()->tenant_id;
        }

        if ($tenantId) {
            $tenant = Tenant::find($tenantId);

            if ($tenant && !$tenant->isSubscriptionActive()) {
                return response()->json([
                    'message' => 'Subscription Expired. Please renew your subscription to continue using the system.',
                    'error_code' => 'SUBSCRIPTION_EXPIRED'
                ], 402);
            }
        }

        return $next($request);
    }
}
