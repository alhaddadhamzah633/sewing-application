<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\EmbroideryType;
use Illuminate\Http\Request;

class EmbroideryTypeController extends Controller
{
    public function index()
    {
        return EmbroideryType::where('active', true)->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'active' => 'boolean'
        ]);

        return EmbroideryType::create($validated);
    }

    public function show(EmbroideryType $embroideryType)
    {
        return $embroideryType;
    }

    public function update(Request $request, EmbroideryType $embroideryType)
    {
        $validated = $request->validate([
            'type' => 'sometimes|required|string|max:255',
            'active' => 'boolean'
        ]);

        $embroideryType->update($validated);
        return $embroideryType;
    }

    public function destroy(EmbroideryType $embroideryType)
    {
        $embroideryType->delete();
        return response()->noContent();
    }
}