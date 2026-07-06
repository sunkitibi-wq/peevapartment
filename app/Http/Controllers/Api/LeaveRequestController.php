<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index()
    {
        return response()->json(LeaveRequest::all());
    }

    public function store(Request $request)
    {
        return response()->json(LeaveRequest::create($request->all()), 201);
    }

    public function show($id)
    {
        return response()->json(LeaveRequest::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $item = LeaveRequest::findOrFail($id);
        $item->update($request->all());
        return response()->json($item);
    }

    public function destroy($id)
    {
        $item = LeaveRequest::findOrFail($id);
        $item->delete();
        return response()->json(null, 204);
    }
}
