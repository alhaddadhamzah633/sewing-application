<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Model_Type;
use Illuminate\Http\Request;

class ModelController extends Controller
{
    public function index()
    {
        return Model_Type::where('active', true)->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'active' => 'boolean'
        ]);

        return Model_Type::create($validated);
    }

    public function show(Model_Type $model)
    {
        return $model;
    }

    public function update(Request $request, Model_Type $model)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'active' => 'boolean'
        ]);

        $model->update($validated);
        return $model;
    }

    public function destroy(Model_Type $model)
    {
        $model->delete();
        return response()->noContent();
    }
   
}