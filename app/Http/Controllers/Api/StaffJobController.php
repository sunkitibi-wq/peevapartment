<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StaffJob;
use Illuminate\Http\Request;

class StaffJobController extends Controller
{
    public function index()
    {
        // Because of the Global Scope, this automatically filters by the current user's tenant_id
        $jobs = StaffJob::all();
        return response()->json($jobs);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'nullable|string',
            'assignedTo' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $job = StaffJob::create($validated);
        return response()->json($job, 201);
    }

    public function show(StaffJob $staffJob)
    {
        return response()->json($staffJob);
    }

    public function update(Request $request, StaffJob $staffJob)
    {
        $staffJob->update($request->except('supplies_used'));
        
        if ($request->has('supplies_used') && is_array($request->supplies_used) && $request->status === 'Completed') {
            foreach ($request->supplies_used as $supply) {
                if (isset($supply['name']) && isset($supply['quantity'])) {
                    \App\Models\InventoryItem::deductAutomated(
                        $staffJob->tenant_id,
                        $supply['name'],
                        $supply['quantity'],
                        "Job Order #{$staffJob->id}",
                        "Automated deduction for Maintenance Job"
                    );
                }
            }
        }

        return response()->json($staffJob);
    }

    public function destroy(StaffJob $staffJob)
    {
        $staffJob->delete();
        return response()->json(null, 204);
    }
}
