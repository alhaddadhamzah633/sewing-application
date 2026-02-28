<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index()
    {
        return Item::with('group')->where('active', true)->get();
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'barcode' => 'nullable|string|unique:items,barcode',
        'item_group_id' => 'required|exists:item_groups,id',
        'active' => 'required|integer|in:0,1' // غير إلى integer بدلاً من boolean
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('items', 'public');
    }

    $item = Item::create($validated);

    return response()->json([
        'message' => 'Item created successfully',
        'data' => $item
    ], 201);
}

    public function show(Item $item)
    {
        return $item->load('group');
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'barcode' => 'nullable|string|unique:items,barcode,'.$item->id,
            'item_group_id' => 'sometimes|required|exists:item_groups,id',
            'active' => 'boolean'
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $validated['image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($validated);
        return $item;
    }

    public function destroy(Item $item)
    {
        // Delete image if exists
        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }
        
        $item->delete();
        return response()->noContent();
    }
}