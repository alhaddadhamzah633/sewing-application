<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ExpenseType;
use Illuminate\Http\Request;

class ExpenseTypeController extends Controller
{
    public function index()
    {
        return ExpenseType::where('active', true)->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'link_to_cuttings' => 'boolean',
            'link_to_tailors' => 'boolean',
            'link_to_employees' => 'boolean',
            'active' => 'boolean'
        ]);

        return ExpenseType::create($validated);
    }

    public function show(ExpenseType $expenseType)
    {
        return $expenseType;
    }

    public function update(Request $request, ExpenseType $expenseType)
    {
        $validated = $request->validate([
            'name_ar' => 'sometimes|required|string|max:255',
            'name_en' => 'sometimes|required|string|max:255',
            'link_to_cuttings' => 'boolean',
            'link_to_tailors' => 'boolean',
            'link_to_employees' => 'boolean',
            'active' => 'boolean'
        ]);

        $expenseType->update($validated);
        return $expenseType;
    }

    public function destroy(ExpenseType $expenseType)
    {
        $expenseType->delete();
        return response()->noContent();
    }
}