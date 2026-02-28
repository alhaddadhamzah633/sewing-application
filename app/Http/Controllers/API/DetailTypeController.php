<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;

use App\Models\DetailType;
use Illuminate\Http\Request;

class DetailTypeController extends Controller
{
    public function index()
    {
        return DetailType::where('active', true)->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'active' => 'boolean'
        ]);

        return DetailType::create($validated);
    }

    public function show(DetailType $detailType)
    {
        return $detailType;
    }

    public function update(Request $request, DetailType $detailType)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'notes' => 'nullable|string',
            'active' => 'boolean'
        ]);

        $detailType->update($validated);
        return $detailType;
    }

    public function destroy(DetailType $detailType)
    {
        $detailType->delete();
        return response()->noContent();
    }
}