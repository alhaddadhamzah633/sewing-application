<?php

namespace App\Http\Controllers;

use App\Models\OrderMeasurement;
use Illuminate\Http\Request;

class OrderMeasurementController extends Controller
{
    public function store(Request $request)
    {
        try {
            $orderItemId = $request->order_item_id;
            $measurements = $request->measurements ?? [];

            foreach ($measurements as $measurementId => $value) {
                if ($value) {
                    OrderMeasurement::updateOrCreate(
                        [
                            'order_item_id' => $orderItemId,
                            'measurement_encoding_id' => $measurementId
                        ],
                        [
                            'value' => $value
                        ]
                    );
                } else {
                    // حذف المقاس إذا كانت القيمة فارغة
                    OrderMeasurement::where('order_item_id', $orderItemId)
                        ->where('measurement_encoding_id', $measurementId)
                        ->delete();
                }
            }

            return response()->json(['success' => true, 'message' => 'تم حفظ المقاسات بنجاح']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}