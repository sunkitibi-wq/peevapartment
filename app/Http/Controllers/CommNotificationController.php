<?php

namespace App\Http\Controllers;

use App\Models\CommNotification;
use Illuminate\Http\Request;

class CommNotificationController extends Controller
{
    public function index()
    {
        return response()->json(CommNotification::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'nullable',
            'message' => 'nullable',
            'targetEmail' => 'nullable',
            'isAdmin' => 'nullable',
            'read' => 'nullable',
            'date' => 'nullable',
            'relatedId' => 'nullable',
        ]);

        $item = CommNotification::create($data);
        return response()->json($item, 201);
    }

    public function show(CommNotification $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, CommNotification $item)
    {
        $data = $request->validate([
            'type' => 'nullable',
            'message' => 'nullable',
            'targetEmail' => 'nullable',
            'isAdmin' => 'nullable',
            'read' => 'nullable',
            'date' => 'nullable',
            'relatedId' => 'nullable',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(CommNotification $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}
