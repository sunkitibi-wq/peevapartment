<?php

namespace App\Http\Controllers;

use App\Models\FinanceLedger;
use Illuminate\Http\Request;

class FinanceLedgerController extends Controller
{
    public function index()
    {
        return response()->json(FinanceLedger::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'month' => 'nullable',
            'revenue' => 'nullable',
            'expense' => 'nullable',
            'profit' => 'nullable',
        ]);

        $item = FinanceLedger::create($data);
        return response()->json($item, 201);
    }

    public function show(FinanceLedger $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, FinanceLedger $item)
    {
        $data = $request->validate([
            'month' => 'nullable',
            'revenue' => 'nullable',
            'expense' => 'nullable',
            'profit' => 'nullable',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(FinanceLedger $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}
