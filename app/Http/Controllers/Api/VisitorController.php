<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function index()
    {
        return response()->json(Visitor::all());
    }

    public function store(Request $request)
    {
        return response()->json(Visitor::create($request->all()), 201);
    }

    public function show($id)
    {
        return response()->json(Visitor::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $item = Visitor::findOrFail($id);
        $item->update($request->all());
        return response()->json($item);
    }

    public function destroy($id)
    {
        $item = Visitor::findOrFail($id);
        $item->delete();
        return response()->json(null, 204);
    }
}
