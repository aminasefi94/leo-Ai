<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
        ]);

        return response()->json(Device::create($data), 201);
    }

    public function destroy(Device $device)
    {
        if ($device->status === 'busy') {
            return response()->json(['message' => 'دستگاه در حال اجاره است.'], 422);
        }
        $device->delete();

        return response()->json(['ok' => true]);
    }
}
