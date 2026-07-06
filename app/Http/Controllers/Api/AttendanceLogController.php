<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use Illuminate\Http\Request;

class AttendanceLogController extends Controller
{
    public function index()
    {
        return response()->json(AttendanceLog::all());
    }

    public function store(Request $request)
    {
        return response()->json(AttendanceLog::create($request->all()), 201);
    }

    public function show($id)
    {
        return response()->json(AttendanceLog::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $item = AttendanceLog::findOrFail($id);
        $item->update($request->all());
        return response()->json($item);
    }

    public function destroy($id)
    {
        $item = AttendanceLog::findOrFail($id);
        $item->delete();
        return response()->json(null, 204);
    }
}
