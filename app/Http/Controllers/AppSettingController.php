<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\Request;

class AppSettingController extends Controller
{
    public function index()
    {
        return response()->json(AppSetting::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'key' => 'nullable',
            'value' => 'nullable',
        ]);

        if (!empty($data['key'])) {
            $item = AppSetting::updateOrCreate(
                ['key' => $data['key']],
                ['value' => $data['value']]
            );
            return response()->json($item, 201);
        }

        $item = AppSetting::create($data);
        return response()->json($item, 201);
    }

    public function show(AppSetting $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, AppSetting $item)
    {
        $data = $request->validate([
            'key' => 'nullable',
            'value' => 'nullable',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(AppSetting $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}
