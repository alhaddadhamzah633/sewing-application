<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AccessoryType;
use Illuminate\Http\Request;

class AccessoryTypeController extends Controller
{
    public function index()
    {
        return AccessoryType::where('active', true)->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'active' => 'boolean'
        ]);

        return AccessoryType::create($validated);
    }

    public function show(AccessoryType $accessoryType)
    {
        return $accessoryType;
    }

    public function update(Request $request, AccessoryType $accessoryType)
    {
        $validated = $request->validate([
            'type' => 'sometimes|required|string|max:255',
            'active' => 'boolean'
        ]);

        $accessoryType->update($validated);
        return $accessoryType;
    }

    public function destroy(AccessoryType $accessoryType)
    {
        $accessoryType->delete();
        return response()->noContent();
    }
}