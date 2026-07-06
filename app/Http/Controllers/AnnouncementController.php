<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        return response()->json(Announcement::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable',
            'content' => 'nullable',
            'date' => 'nullable',
            'author' => 'nullable',
            'likes' => 'nullable',
        ]);

        $item = Announcement::create($data);
        return response()->json($item, 201);
    }

    public function show(Announcement $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, Announcement $item)
    {
        $data = $request->validate([
            'title' => 'nullable',
            'content' => 'nullable',
            'date' => 'nullable',
            'author' => 'nullable',
            'likes' => 'nullable',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(Announcement $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}
