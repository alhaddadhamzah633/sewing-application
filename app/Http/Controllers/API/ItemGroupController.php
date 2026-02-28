<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ItemGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ItemGroupController extends Controller
{
    public function index()
    {
        $itemGroups = ItemGroup::where('active', true)->get();
        return response()->json([
            'success' => true,
            'data' => $itemGroups
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:item_groups',
            'active' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $itemGroup = ItemGroup::create($request->all());

        return response()->json([
            'success' => true,
            'data' => $itemGroup
        ], 201);
    }

    public function show(ItemGroup $itemGroup)
    {
        return response()->json([
            'success' => true,
            'data' => $itemGroup
        ]);
    }

    public function update(Request $request, ItemGroup $itemGroup)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255|unique:item_groups,name,'.$itemGroup->id,
            'active' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $itemGroup->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $itemGroup
        ]);
    }

    public function destroy(ItemGroup $itemGroup)
    {
        if ($itemGroup->items()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف المجموعة لأنها تحتوي على أصناف'
            ], 400);
        }

        $itemGroup->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المجموعة بنجاح'
        ]);
    }
}