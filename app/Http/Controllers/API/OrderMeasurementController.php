<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\OrderMeasurement;
use App\Models\OrderItem;
use App\Models\MeasurementEncoding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DetailInvoice;

class OrderMeasurementController extends Controller
{
    /**
     * عرض جميع مقاسات الطلبات
     */
    public function index()
    {
        return OrderMeasurement::with(['orderItem', 'measurementEncoding'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * عرض مقاسات طلب معين
     */
    public function getByOrderItem($orderItemId)
    {
        $orderItem = OrderItem::findOrFail($orderItemId);
        
        return OrderMeasurement::where('order_item_id', $orderItemId)
            ->with('measurementEncoding')
            ->orderBy('measurement_encoding_id')
            ->get();
    }

    /**
     * إنشاء مقاسات جديدة لطلب
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'measurements' => 'required|array',
            'measurements.*.measurement_encoding_id' => 'required|exists:measurement_encodings,id',
            'measurements.*.value' => 'required|numeric|min:0'
        ]);

        DB::beginTransaction();
        try {
            $createdMeasurements = [];
            
            foreach ($validated['measurements'] as $measurementData) {
                // التحقق من عدم وجود مقياس مكرر لنفس الطلب ونفس الترميز
                $existingMeasurement = OrderMeasurement::where('order_item_id', $validated['order_item_id'])
                    ->where('measurement_encoding_id', $measurementData['measurement_encoding_id'])
                    ->first();

                if ($existingMeasurement) {
                    // إذا وجد مقياس موجود، نقوم بتحديثه
                    $existingMeasurement->update(['value' => $measurementData['value']]);
                    $createdMeasurements[] = $existingMeasurement;
                } else {
                    // إذا لم يوجد، نقوم بإنشاء مقياس جديد
                    $measurement = OrderMeasurement::create([
                        'order_item_id' => $validated['order_item_id'],
                        'measurement_encoding_id' => $measurementData['measurement_encoding_id'],
                        'value' => $measurementData['value']
                    ]);
                    $createdMeasurements[] = $measurement;
                }
            }

            DB::commit();
            
            return response()->json([
                'message' => 'تم حفظ المقاسات بنجاح',
                'measurements' => $createdMeasurements
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'فشل في حفظ المقاسات: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * عرض مقياس معين
     */
    public function show(OrderMeasurement $orderMeasurement)
    {
        return $orderMeasurement->load(['orderItem', 'measurementEncoding']);
    }

    /**
     * تحديث مقياس معين
     */
    public function update(Request $request, OrderMeasurement $orderMeasurement)
    {
        $validated = $request->validate([
            'value' => 'required|numeric|min:0'
        ]);

        $orderMeasurement->update($validated);

        return response()->json([
            'message' => 'تم تحديث المقياس بنجاح',
            'measurement' => $orderMeasurement->load('measurementEncoding')
        ]);
    }

    /**
     * حذف مقياس معين
     */
    public function destroy(OrderMeasurement $orderMeasurement)
    {
        $orderMeasurement->delete();
        return response()->noContent();
    }

    /**
     * حذف جميع مقاسات طلب معين
     */
    public function destroyByOrderItem($orderItemId)
    {
        OrderMeasurement::where('order_item_id', $orderItemId)->delete();
        return response()->noContent();
    }

    /**
     * الحصول على المقاسات مع أسماء الترميز لطلب معين
     */
    public function getMeasurementsWithNames($orderItemId)
    {
        $measurements = OrderMeasurement::where('order_item_id', $orderItemId)
            ->with('measurementEncoding')
            ->get()
            ->map(function ($measurement) {
                return [
                    'id' => $measurement->id,
                    'name' => $measurement->measurementEncoding->name,
                    'value' => $measurement->value,
                    'encoding_id' => $measurement->measurement_encoding_id
                ];
            });

        return response()->json($measurements);
    }

    /**
     * الحصول على المقاسات النشطة لطلب معين
     */
    public function getActiveMeasurements($orderItemId)
    {
        $measurements = OrderMeasurement::where('order_item_id', $orderItemId)
            ->whereHas('measurementEncoding', function ($query) {
                $query->where('active', true);
            })
            ->with('measurementEncoding')
            ->get();

        return response()->json($measurements);
    }

    /**
     * استيراد مقاسات من طلب إلى آخر
     */
    public function importFromOrder(Request $request)
    {
        $validated = $request->validate([
            'source_order_item_id' => 'required|exists:order_items,id',
            'target_order_item_id' => 'required|exists:order_items,id'
        ]);

        $sourceMeasurements = OrderMeasurement::where('order_item_id', $validated['source_order_item_id'])->get();

        DB::beginTransaction();
        try {
            foreach ($sourceMeasurements as $sourceMeasurement) {
                // التحقق من عدم وجود مقياس مكرر في الطلب الهدف
                $existingMeasurement = OrderMeasurement::where('order_item_id', $validated['target_order_item_id'])
                    ->where('measurement_encoding_id', $sourceMeasurement->measurement_encoding_id)
                    ->first();

                if ($existingMeasurement) {
                    $existingMeasurement->update(['value' => $sourceMeasurement->value]);
                } else {
                    OrderMeasurement::create([
                        'order_item_id' => $validated['target_order_item_id'],
                        'measurement_encoding_id' => $sourceMeasurement->measurement_encoding_id,
                        'value' => $sourceMeasurement->value
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'تم استيراد المقاسات بنجاح'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'فشل في استيراد المقاسات: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * الحصول على إحصائيات المقاسات
     */
    public function getStats()
    {
        $totalMeasurements = OrderMeasurement::count();
        $measurementsWithValues = OrderMeasurement::whereNotNull('value')->count();
        $recentMeasurements = OrderMeasurement::with(['orderItem', 'measurementEncoding'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'total_measurements' => $totalMeasurements,
            'measurements_with_values' => $measurementsWithValues,
            'recent_measurements' => $recentMeasurements
        ]);
    }
    public function checkExists($orderItemId)
{
    $exists = OrderMeasurement::where('order_item_id', $orderItemId)->exists();
    return response()->json(['exists' => $exists]);
}

    /**
 * البحث عن المقاسات بناءً على معايير متعددة
 */
public function searchMeasurements(Request $request)
{
    $validated = $request->validate([
        'invoice_number' => 'nullable|string',
        'order_number' => 'nullable|string',
        'customer_id' => 'nullable|exists:customers,id',
        'customer_name' => 'nullable|string',
        'customer_phone' => 'nullable|string',
    ]);

    $query = OrderMeasurement::with([
        'orderItem.detailInvoice.customer',
        'measurementEncoding'
    ]);

    $hasSearchCriteria = false;

    // البحث برقم الطلب: إرجاع جميع مقاسات الطلب المحدد (مستقل عن الباقي)
    if (!empty($validated['order_number'])) {
        $query->whereHas('orderItem', function ($q) use ($validated) {
            $q->where('order_number', 'like', '%' . $validated['order_number'] . '%');
        });
        $hasSearchCriteria = true;
    } 

    // البحث برقم الفاتورة: إرجاع مقاسات آخر طلب في الفاتورة
    if (!empty($validated['invoice_number'])) {
        $latestOrderItem = OrderItem::whereHas('detailInvoice', function ($q) use ($validated) {
                $q->where('invoice_number', 'like', '%' . $validated['invoice_number'] . '%');
            })
            ->whereHas('measurements') // فقط الطلبات التي تحتوي على مقاسات
            ->orderBy('created_at', 'desc')
            ->first();
            
        if ($latestOrderItem) {
            $query->where('order_item_id', $latestOrderItem->id);
        } else {
            $query->where('order_item_id', 0); // لا توجد نتائج
        }
        $hasSearchCriteria = true;
    }

    // البحث بالعميل (رقم، اسم، هاتف): إرجاع آخر مقاسات للعميل
    if (!empty($validated['customer_id']) || !empty($validated['customer_name']) || !empty($validated['customer_phone'])) {
        
        $customerQuery = DetailInvoice::query();
        
        if (!empty($validated['customer_id'])) {
            $customerQuery->where('customer_id', $validated['customer_id']);
        }
        if (!empty($validated['customer_name'])) {
            $customerQuery->whereHas('customer', function ($q) use ($validated) {
                $q->where('name', 'like', '%' . $validated['customer_name'] . '%');
            });
        }
        if (!empty($validated['customer_phone'])) {
            $customerQuery->whereHas('customer', function ($q) use ($validated) {
                $q->where('phone', 'like', '%' . $validated['customer_phone'] . '%');
            });
        }

        // جلب آخر OrderItem يحتوي على مقاسات للعميل
        $latestOrderItemWithMeasurements = OrderItem::whereIn('detail_invoice_id', $customerQuery->pluck('id'))
            ->whereHas('orderMeasurements') // تأكد أن الطلب يحتوي على مقاسات
            ->orderBy('created_at', 'desc')
            ->first();
            
        if ($latestOrderItemWithMeasurements) {
            $query->where('order_item_id', $latestOrderItemWithMeasurements->id);
        } else {
            $query->where('order_item_id', 0); // لا توجد نتائج
        }
        
        $hasSearchCriteria = true;
    }

    if (!$hasSearchCriteria) {
        return response()->json([
            'measurements' => [],
            'total' => 0,
            'message' => 'يرجى تحديد معيار بحث'
        ]);
    }

    $measurements = $query->get();

    return response()->json([
        'measurements' => $measurements,
        'total' => $measurements->count()
    ]);
}

}