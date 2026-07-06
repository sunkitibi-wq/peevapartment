<?php

namespace App\Http\Controllers;

use App\Models\FbMenuStatus;
use Illuminate\Http\Request;

class FbMenuStatusController extends Controller
{
    public function index()
    {
        return response()->json(FbMenuStatus::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'nullable',
            'status' => 'nullable',
        ]);

        $item = FbMenuStatus::create($data);
        return response()->json($item, 201);
    }

    public function show(FbMenuStatus $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, FbMenuStatus $item)
    {
        $data = $request->validate([
            'item_id' => 'nullable',
            'status' => 'nullable',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(FbMenuStatus $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}
