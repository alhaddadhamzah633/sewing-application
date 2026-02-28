<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\OrderAccessory;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderAccessoryController extends Controller
{
    /**
     * الحصول على جميع اكسسوارات الطلبات
     */
    public function index()
    {
        return OrderAccessory::with([
            'embroideryType',
            'accessoryType',
            'orderItem.detailInvoice'
        ])->get();
    }

    /**
     * الحصول على اكسسوارات طلب محدد
     */
    public function getByOrderItem($orderItemId)
    {
        $orderItem = OrderItem::findOrFail($orderItemId);
        
        $accessories = OrderAccessory::where('order_item_id', $orderItemId)
            ->with(['embroideryType', 'accessoryType'])
            ->get();

        return response()->json([
            'order_item' => $orderItem,
            'accessories' => $accessories
        ]);
    }

    /**
     * إنشاء اكسسوار طلب جديد
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'embroidery_type_id' => 'nullable|exists:embroidery_types,id',
            'accessory_type_id' => 'nullable|exists:accessory_types,id',
            'order_item_id' => 'required|exists:order_items,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'total' => 'sometimes|numeric|min:0'
        ]);

        // التأكد من وجود نوع واحد على الأقل
        if (empty($validated['embroidery_type_id']) && empty($validated['accessory_type_id'])) {
            return response()->json([
                'error' => 'يجب تحديد نوع التطريز أو نوع الإكسسوار على الأقل'
            ], 422);
        }

        $orderAccessory = OrderAccessory::create($validated);
        
        return response()->json([
            'message' => 'تم إضافة الإكسسوار بنجاح',
            'data' => $orderAccessory->load(['embroideryType', 'accessoryType'])
        ], 201);
    }

    /**
     * عرض اكسسوار طلب محدد
     */
    public function show(OrderAccessory $orderAccessory)
    {
        return $orderAccessory->load([
            'embroideryType',
            'accessoryType',
            'orderItem.detailInvoice'
        ]);
    }

    /**
     * تحديث اكسسوار طلب
     */
    public function update(Request $request, OrderAccessory $orderAccessory)
    {
        $validated = $request->validate([
            'embroidery_type_id' => 'nullable|exists:embroidery_types,id',
            'accessory_type_id' => 'nullable|exists:accessory_types,id',
            'quantity' => 'sometimes|integer|min:1',
            'price' => 'sometimes|numeric|min:0',
            'total' => 'sometimes|numeric|min:0'
        ]);

        // التأكد من وجود نوع واحد على الأقل إذا تم التحديث
        if (isset($validated['embroidery_type_id']) && isset($validated['accessory_type_id'])) {
            if (empty($validated['embroidery_type_id']) && empty($validated['accessory_type_id'])) {
                return response()->json([
                    'error' => 'يجب تحديد نوع التطريز أو نوع الإكسسوار على الأقل'
                ], 422);
            }
        }

        $orderAccessory->update($validated);

        return response()->json([
            'message' => 'تم تحديث الإكسسوار بنجاح',
            'data' => $orderAccessory->fresh(['embroideryType', 'accessoryType'])
        ]);
    }

    /**
     * حذف اكسسوار طلب
     */
    public function destroy(OrderAccessory $orderAccessory)
    {
        $orderAccessory->delete();

        return response()->json([
            'message' => 'تم حذف الإكسسوار بنجاح'
        ], 200);
    }

    /**
     * الحصول على الإكسسوارات المحذوفة
     */
    public function getTrashed()
    {
        $trashedAccessories = OrderAccessory::onlyTrashed()
            ->with(['embroideryType', 'accessoryType', 'orderItem'])
            ->get();

        return response()->json([
            'trashed_accessories' => $trashedAccessories
        ]);
    }

    /**
     * استعادة إكسسوار محذوف
     */
    public function restore($id)
    {
        $orderAccessory = OrderAccessory::withTrashed()->findOrFail($id);
        $orderAccessory->restore();

        return response()->json([
            'message' => 'تم استعادة الإكسسوار بنجاح',
            'data' => $orderAccessory->load(['embroideryType', 'accessoryType'])
        ]);
    }

    /**
     * حذف نهائي لإكسسوار
     */
    public function forceDelete($id)
    {
        $orderAccessory = OrderAccessory::withTrashed()->findOrFail($id);
        $orderAccessory->forceDelete();

        return response()->json([
            'message' => 'تم الحذف النهائي للإكسسوار بنجاح'
        ], 200);
    }
}