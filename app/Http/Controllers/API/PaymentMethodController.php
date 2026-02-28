<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentMethodController extends Controller
{
    /**
     * عرض جميع طرق الدفع
     */
    public function index()
    {
        $paymentMethods = PaymentMethod::all();
        return response()->json([
            'success' => true,
            'data' => $paymentMethods
        ]);
    }

    /**
     * إنشاء طريقة دفع جديدة
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'type' => 'required|in:cash,network',
            'active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $paymentMethod = PaymentMethod::create($request->all());

        return response()->json([
            'success' => true,
            'data' => $paymentMethod
        ], 201);
    }

    /**
     * عرض طريقة دفع محددة
     */
    public function show(PaymentMethod $paymentMethod)
    {
        return response()->json([
            'success' => true,
            'data' => $paymentMethod
        ]);
    }

    /**
     * تحديث طريقة الدفع
     */
    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $validator = Validator::make($request->all(), [
            'name_ar' => 'sometimes|required|string|max:255',
            'name_en' => 'sometimes|required|string|max:255',
            'type' => 'sometimes|required|in:cash,network',
            'active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $paymentMethod->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $paymentMethod
        ]);
    }

    /**
     * حذف طريقة الدفع
     */
    public function destroy(PaymentMethod $paymentMethod)
    {
        if ($paymentMethod->active) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف طريقة الدفع المفعلة'
            ], 400);
        }

        $paymentMethod->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف طريقة الدفع بنجاح'
        ]);
    }

    /**
     * الحصول على طرق الدفع المفعلة
     */
    public function getActiveMethods()
    {
        $paymentMethods = PaymentMethod::where('active', true)->get();

        if ($paymentMethods->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'لا توجد طرق دفع مفعلة'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $paymentMethods
        ]);
    }
}