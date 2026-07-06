<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\HousekeepingTask;
use Illuminate\Http\Request;

class HousekeepingTaskController extends Controller
{
    public function index(Request $request)
    {
        $query = HousekeepingTask::query();

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->assigned_to) {
            $query->where('assigned_to', $request->assigned_to);
        }

        return response()->json([
            'data' => $query->orderBy('scheduled_date', 'desc')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => 'required|string',
            'block' => 'required|string',
            'task_type' => 'required|string',
            'priority' => 'nullable|string',
            'status' => 'nullable|string',
            'scheduled_date' => 'required|date',
            'assigned_to' => 'nullable|exists:staff_accounts,id',
            'notes' => 'nullable|string',
            'guest_in_room' => 'nullable|boolean',
            'do_not_disturb' => 'nullable|boolean',
        ]);

        $validated['assigned_by'] = auth()->id();

        $task = HousekeepingTask::create($validated);

        return response()->json(['data' => $task], 201);
    }

    public function show(HousekeepingTask $housekeepingTask)
    {
        return response()->json(['data' => $housekeepingTask]);
    }

    public function update(Request $request, HousekeepingTask $housekeepingTask)
    {
        $housekeepingTask->update($request->all());
        return response()->json(['data' => $housekeepingTask]);
    }

    public function complete(Request $request, HousekeepingTask $housekeepingTask)
    {
        $validated = $request->validate([
            'condition_after' => 'required|string',
            'after_photos' => 'nullable|array',
            'after_photos.*' => 'string',
            'supplies_used' => 'nullable|array',
            'notes' => 'nullable|string',
        ]);

        $housekeepingTask->update([
            'status' => 'Completed',
            'condition_after' => $validated['condition_after'],
            'after_photos' => $validated['after_photos'] ?? [],
            'supplies_used' => $validated['supplies_used'] ?? [],
            'notes' => $validated['notes'] ?? null,
            'completed_at' => now(),
        ]);

        return response()->json(['data' => $housekeepingTask]);
    }

    public function destroy(HousekeepingTask $housekeepingTask)
    {
        $housekeepingTask->delete();
        return response()->json(null, 204);
    }
}
