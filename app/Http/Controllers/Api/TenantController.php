<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TenantController extends Controller
{
    public function index()
    {
        return response()->json(Tenant::orderBy('created_at', 'desc')->get());
    }

    public function show($subdomain)
    {
        $tenant = Tenant::where('subdomain', $subdomain)->firstOrFail();
        return response()->json($tenant);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subdomain' => 'nullable|string|max:255|unique:tenants,subdomain',
            'owner_email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'plan' => 'required|string|max:255',
            'custom_domain' => 'nullable|string|max:255',
            'subscription_status' => 'nullable|string|max:255',
            'subscription_ends_at' => 'nullable|date',
        ]);

        if (empty($validated['subdomain'])) {
            $validated['subdomain'] = Str::slug($validated['name']);
            // Make sure it's unique
            $originalSubdomain = $validated['subdomain'];
            $counter = 1;
            while (Tenant::where('subdomain', $validated['subdomain'])->exists()) {
                $validated['subdomain'] = $originalSubdomain . '-' . $counter;
                $counter++;
            }
        }

        $tenant = Tenant::create($validated);

        return response()->json([
            'message' => 'Tenant created successfully',
            'tenant' => $tenant
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $tenant = Tenant::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subdomain' => 'nullable|string|max:255|unique:tenants,subdomain,' . $id,
            'owner_email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'plan' => 'required|string|max:255',
            'custom_domain' => 'nullable|string|max:255',
            'subscription_status' => 'nullable|string|max:255',
            'subscription_ends_at' => 'nullable|date',
        ]);

        if (empty($validated['subdomain'])) {
            $validated['subdomain'] = Str::slug($validated['name']);
            // Make sure it's unique
            $originalSubdomain = $validated['subdomain'];
            $counter = 1;
            while (Tenant::where('subdomain', $validated['subdomain'])->where('id', '!=', $id)->exists()) {
                $validated['subdomain'] = $originalSubdomain . '-' . $counter;
                $counter++;
            }
        }

        $tenant->update($validated);

        return response()->json([
            'message' => 'Tenant updated successfully',
            'tenant' => $tenant
        ]);
    }

    public function destroy($id)
    {
        $tenant = Tenant::findOrFail($id);
        $tenant->delete();

        return response()->json(['message' => 'Tenant deleted successfully']);
    }
}
