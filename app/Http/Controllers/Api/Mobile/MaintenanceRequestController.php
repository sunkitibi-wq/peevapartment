<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;

class MaintenanceRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = MaintenanceRequest::query();

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        return response()->json([
            'data' => $query->orderBy('created_at', 'desc')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => 'nullable|string',
            'public_area' => 'nullable|string',
            'category' => 'required|string',
            'description' => 'required|string|min:10|max:2000',
            'priority' => 'nullable|in:Low,Medium,High,Emergency',
            'before_photos' => 'nullable|array',
            'before_photos.*' => 'string',
        ]);

        $validated['reported_by'] = auth()->id();
        $validated['status'] = 'Reported';

        $request = MaintenanceRequest::create($validated);

        return response()->json(['data' => $request], 201);
    }

    public function show(MaintenanceRequest $maintenanceRequest)
    {
        return response()->json(['data' => $maintenanceRequest]);
    }

    public function update(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        $validated = $request->validate([
            'status' => 'nullable|string',
            'assigned_to' => 'nullable|exists:staff_accounts,id',
            'priority' => 'nullable|in:Low,Medium,High,Emergency',
            'notes' => 'nullable|string',
        ]);

        if (isset($validated['status']) && $validated['status'] === 'Resolved') {
            $validated['resolved_at'] = now();
        }

        if (isset($validated['assigned_to'])) {
            $validated['assigned_at'] = now();
        }

        $maintenanceRequest->update($validated);

        return response()->json(['data' => $maintenanceRequest]);
    }

    public function destroy(MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->delete();
        return response()->json(null, 204);
    }
}
