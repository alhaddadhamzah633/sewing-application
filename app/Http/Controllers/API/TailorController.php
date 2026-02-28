<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Tailor;
use Illuminate\Http\Request;

class TailorController extends Controller
{
    public function index()
    {
        return Tailor::where('active', true)->get();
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

        return Tailor::create($validated);
    }

    public function show(Tailor $tailor)
    {
        return $tailor;
    }

    public function update(Request $request, Tailor $tailor)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'active' => 'boolean'
        ]);

        $tailor->update($validated);
        return $tailor;
    }

    public function destroy(Tailor $tailor)
    {
        $tailor->delete();
        return response()->noContent();
    }
}