<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\DetailInvoice;
use Illuminate\Http\Request;
use App\Models\DetailType;
use App\Models\Item;
use App\Models\Cutter;
use App\Models\Tailor;

class OrderItemController extends Controller
{
    public function index()
    {
        return OrderItem::with([
            'detailInvoice',
            'detailType',
            'cutter',
            'tailor',
            'item',
            'user'
        ])->get();
    }
public function create($invoice_id)
{
    // التحقق من وجود الفاتورة
    $invoice = DetailInvoice::find($invoice_id);
    if (!$invoice) {
        return redirect()->route('detail-invoices.index')
            ->with('error', 'الفاتورة غير موجودة');
    }

    // الحصول على رقم الطلب التالي
    $maxNumber = OrderItem::withTrashed()
        ->selectRaw('MAX(CAST(order_number AS UNSIGNED)) as max_number')
        ->value('max_number');
    $nextOrderNumber = ((int) $maxNumber) + 1;

    return view('order-items.create', [
        'invoice_id' => $invoice_id,
        'nextOrderNumber' => $nextOrderNumber,
        'detailTypes' => DetailType::all(),
        'items' => Item::all(),
        'cutters' => Cutter::all(),
        'tailors' => Tailor::all(),
    ]);
}
     public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'order_number' => 'required|string|unique:order_items',
            'detail_invoice_id' => 'required|exists:detail_invoices,id',
            'detail_type_id' => 'required|exists:detail_types,id',
            'cutter_id' => 'nullable|exists:cutters,id',
            'tailor_id' => 'nullable|exists:tailors,id',
            'fabric_type' => 'required|string',
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'service_price' => 'nullable|numeric|min:0',
            'service_type' => 'nullable|string',
            'order_status' => 'sometimes|in:مسودة,جاري القص,تم القص,جاري الحباكة, جاهز, تم التسليم,منتهي',
            'user_id' => 'required|exists:users,id'
        ]);

        if (!isset($validated['order_status'])) {
            $validated['order_status'] = 'مسودة';
        }

        $orderItem = OrderItem::create($validated);

        return response()->json([
            'success' => true,
            'data' => $orderItem
        ], 201);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

    public function show(OrderItem $orderItem)
    {
        
        return $orderItem->load([
            'detailInvoice',
            'detailType',
            'cutter',
            'tailor',
            'item',
            'user'
        ]);
    }

    public function update(Request $request, OrderItem $orderItem)
    {
        $validated = $request->validate([
            'order_number' => 'sometimes|required|string|unique:order_items,order_number,'.$orderItem->id,
            'detail_invoice_id' => 'sometimes|required|exists:detail_invoices,id',
            'detail_type_id' => 'sometimes|required|exists:detail_types,id',
            'cutter_id' => 'nullable|exists:cutters,id',
            'tailor_id' => 'nullable|exists:tailors,id',
            'fabric_type' => 'sometimes|required|string',
            'item_id' => 'sometimes|required|exists:items,id', // تم التصحيح
            'quantity' => 'sometimes|required|integer|min:1',
            'price' => 'sometimes|required|numeric|min:0',
            'total' => 'sometimes|required|numeric|min:0',
            'service_price' => 'nullable|numeric|min:0',
            'service_type' => 'nullable|string',
            'order_status' => 'sometimes|in:مسودة,جاري القص,تم القص,جاري الحباكة, جاهز, تم التسليم,منتهي', // تم الإضافة
            'user_id' => 'sometimes|required|exists:users,id'
        ]);

        $orderItem->update($validated);
        return $orderItem;
    }

    public function destroy(OrderItem $orderItem)
    {
        $orderItem->delete();
        return response()->noContent();
    }
public function getByDetailInvoice($detailInvoiceId)
{
    $orderItems = OrderItem::where('detail_invoice_id', $detailInvoiceId)
        ->with([
            'detailType', 
            'cutter', 
            'tailor', 
            'item',
            'accessories.embroideryType',
            'accessories.accessoryType'
        ])
        ->get()
        ->map(function ($orderItem) {
            // حساب إجمالي الإكسسوارات لهذا الطلب
            $accessoriesTotal = $orderItem->accessories->sum('total');
            $accessoriesCount = $orderItem->accessories->count();
            
            return [
                'id' => $orderItem->id,
                'order_number' => $orderItem->order_number,
                'detail_invoice_id' => $orderItem->detail_invoice_id,
                'detail_type_id' => $orderItem->detail_type_id,
                'detail_type' => $orderItem->detailType,
                'cutter_id' => $orderItem->cutter_id,
                'cutter' => $orderItem->cutter,
                'tailor_id' => $orderItem->tailor_id,
                'tailor' => $orderItem->tailor,
                'fabric_type' => $orderItem->fabric_type,
                'item_id' => $orderItem->item_id,
                'item' => $orderItem->item,
                'quantity' => $orderItem->quantity,
                'price' => $orderItem->price,
                'total' => $orderItem->total,
                'service_price' => $orderItem->service_price,
                'service_type' => $orderItem->service_type,
                'order_status' => $orderItem->order_status,
                'user_id' => $orderItem->user_id,
                'created_at' => $orderItem->created_at,
                'updated_at' => $orderItem->updated_at,
                
                // إضافة بيانات الإكسسوارات
                'accessories_total' => $accessoriesTotal,
                'accessories_count' => $accessoriesCount,
                'accessories' => $orderItem->accessories
            ];
        });

    return response()->json($orderItems);
}

    public function getTrashed()
    {
        return OrderItem::onlyTrashed()->get();
    }

    public function restore($id)
    {
        OrderItem::withTrashed()->find($id)->restore();
        return response()->json(['message' => 'Order item restored successfully']);
    }

    public function forceDelete($id)
    {
        OrderItem::withTrashed()->find($id)->forceDelete();
        return response()->noContent();
    }

    public function getNextOrderNumber()
    {
        $maxNumber = OrderItem::withTrashed()
        ->selectRaw('MAX(CAST(order_number AS UNSIGNED)) as max_number')
        ->value('max_number');
        return response()->json([
        'next_number' => ((int) $maxNumber) + 1
    ]);
    }

    // ========== دوال جديدة للتعامل مع حالة الطلب ==========

    /**
     * الحصول على العناصر حسب حالة الطلب
     */
    public function getByOrderStatus($status)
    {
        $validStatuses = ['مسودة', 'جاري القص', 'تم القص', 'جاري الحباكة', 'جاهز', 'تم التسليم','منتهي'];
        
        if (!in_array($status, $validStatuses)) {
            return response()->json(['error' => 'حالة الطلب غير صالحة'], 400);
        }

        return OrderItem::where('order_status', $status)
            ->with(['detailInvoice', 'detailType', 'cutter', 'tailor', 'item'])
            ->get();
    }

    /**
     * تحديث حالة طلب معين
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'order_status' => 'required|in:مسودة,جاري القص,تم القص,جاري الحباكة, جاهز, تم التسليم,منتهي'
        ]);

        $orderItem = OrderItem::findOrFail($id);
        $orderItem->update(['order_status' => $validated['order_status']]);

        return response()->json([
            'message' => 'تم تحديث حالة الطلب بنجاح',
            'order_item' => $orderItem->load(['detailInvoice', 'detailType'])
        ]);
    }

    /**
     * الحصول على إحصائيات حالات الطلبات
     */
    public function getOrderStatusStats()
    {
        $stats = OrderItem::selectRaw('order_status, COUNT(*) as count')
            ->groupBy('order_status')
            ->get()
            ->keyBy('order_status');

        return response()->json([
            'stats' => $stats,
            'total' => OrderItem::count()
        ]);
    }

    /**
     * الحصول على العناصر حسب الفاتورة والحالة
     */
    public function getByInvoiceAndStatus($detailInvoiceId, $status)
    {
        $validStatuses = ['مسودة', 'جاري القص', 'تم القص', 'جاري الحباكة', 'جاهز', 'تم التسليم','منتهي'];
        
        if (!in_array($status, $validStatuses)) {
            return response()->json(['error' => 'حالة الطلب غير صالحة'], 400);
        }

        return OrderItem::where('detail_invoice_id', $detailInvoiceId)
            ->where('order_status', $status)
            ->with(['detailType', 'cutter', 'tailor', 'item'])
            ->get();
    }
}