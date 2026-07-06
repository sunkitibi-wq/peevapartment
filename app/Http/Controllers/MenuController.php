<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $items = MenuItem::where('is_available', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');

        return response()->json(['data' => $items]);
    }

    public function show(MenuItem $menuItem)
    {
        return response()->json(['data' => $menuItem]);
    }
}
