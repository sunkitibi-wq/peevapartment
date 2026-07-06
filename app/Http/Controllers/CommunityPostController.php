<?php

namespace App\Http\Controllers;

use App\Models\CommunityPost;
use Illuminate\Http\Request;

class CommunityPostController extends Controller
{
    public function index()
    {
        return response()->json(CommunityPost::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable',
            'content' => 'nullable',
            'authorName' => 'nullable',
            'authorEmail' => 'nullable',
            'date' => 'nullable',
            'likes' => 'nullable',
            'comments' => 'nullable',
        ]);

        $item = CommunityPost::create($data);
        return response()->json($item, 201);
    }

    public function show(CommunityPost $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, CommunityPost $item)
    {
        $data = $request->validate([
            'title' => 'nullable',
            'content' => 'nullable',
            'authorName' => 'nullable',
            'authorEmail' => 'nullable',
            'date' => 'nullable',
            'likes' => 'nullable',
            'comments' => 'nullable',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(CommunityPost $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}
