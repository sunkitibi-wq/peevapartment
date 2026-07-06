<?php

namespace App\Http\Controllers;

use App\Models\HelpdeskTicket;
use Illuminate\Http\Request;

class HelpdeskTicketController extends Controller
{
    public function index()
    {
        return response()->json(HelpdeskTicket::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'guestName' => 'nullable',
            'guestEmail' => 'nullable',
            'subject' => 'nullable',
            'category' => 'nullable',
            'status' => 'nullable',
            'date' => 'nullable',
            'messages' => 'nullable',
        ]);

        $item = HelpdeskTicket::create($data);
        return response()->json($item, 201);
    }

    public function show(HelpdeskTicket $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, HelpdeskTicket $item)
    {
        $data = $request->validate([
            'guestName' => 'nullable',
            'guestEmail' => 'nullable',
            'subject' => 'nullable',
            'category' => 'nullable',
            'status' => 'nullable',
            'date' => 'nullable',
            'messages' => 'nullable',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(HelpdeskTicket $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}
