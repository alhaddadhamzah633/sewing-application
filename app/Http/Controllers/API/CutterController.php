<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cutter;
use Illuminate\Http\Request;

class CutterController extends Controller
{
    public function index()
    {
        return Cutter::where('active', true)->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'active' => 'boolean'
        ]);

        return Cutter::create($validated);
    }

    public function show(Cutter $cutter)
    {
        return $cutter;
    }

    public function update(Request $request, Cutter $cutter)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'active' => 'boolean'
        ]);

        $cutter->update($validated);
        return $cutter;
    }

    public function destroy(Cutter $cutter)
    {
        $cutter->delete();
        return response()->noContent();
    }
}