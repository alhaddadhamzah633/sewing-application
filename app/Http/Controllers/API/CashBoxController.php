<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CashBox;
use Illuminate\Http\Request;

class CashBoxController extends Controller
{
    public function index()
    {
        return CashBox::where('active', true)->get(); // تم التعديل هنا
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'type' => 'required|string|in:صندوق,بنك',
            'is_default' => 'boolean',
            'active' => 'boolean' // تمت إضافته هنا
        ]);

        if ($request->is_default) {
            CashBox::where('is_default', true)->update(['is_default' => false]);
        }

        return CashBox::create($validated);
    }

    public function show(CashBox $cashBox)
    {
        return $cashBox;
    }

    public function update(Request $request, CashBox $cashBox)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'name_en' => 'sometimes|required|string|max:255',
            'type' => 'sometimes|required|string|in:صندوق,بنك',
            'is_default' => 'boolean',
            'active' => 'boolean' // تمت إضافته هنا
        ]);

        if ($request->is_default) {
            CashBox::where('is_default', true)->where('id', '!=', $cashBox->id)->update(['is_default' => false]);
        }

        $cashBox->update($validated);
        return $cashBox;
    }

    public function destroy(CashBox $cashBox)
    {
        $cashBox->delete();
        return response()->noContent();
    }
}