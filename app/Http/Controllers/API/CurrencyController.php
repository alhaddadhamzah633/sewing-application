<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CurrencyController extends Controller
{
    /**
     * عرض جميع العملات
     */
    public function index()
    {
        $currencies = Currency::all();
        return response()->json([
            'success' => true,
            'data' => $currencies
        ]);
    }

    /**
     * إنشاء عملة جديدة
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|size:3|unique:currencies',
            'is_local' => 'sometimes|boolean',
            'active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // إذا كانت العملة محلية، نقوم بتعطيل أي عملة محلية أخرى
        if ($request->is_local) {
            Currency::where('is_local', true)->update(['is_local' => false]);
        }

        // إذا كانت العملة مفعلة، نقوم بتعطيل أي عملة أخرى
        // if ($request->active) {
        //     Currency::where('active', true)->update(['active' => false]);
        // }

        $currency = Currency::create($request->all());

        return response()->json([
            'success' => true,
            'data' => $currency
        ], 201);
    }

    /**
     * عرض عملة محددة
     */
    public function show(Currency $currency)
    {
        return response()->json([
            'success' => true,
            'data' => $currency
        ]);
    }

    /**
     * تحديث العملة
     */
    public function update(Request $request, Currency $currency)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'code' => 'sometimes|required|string|size:3|unique:currencies,code,'.$currency->id,
            'is_local' => 'sometimes|boolean',
            'active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        if ($request->has('is_local') && $request->is_local) {
            Currency::where('id', '!=', $currency->id)->update(['is_local' => false]);
        }

        // if ($request->has('active') && $request->active) {
        //     Currency::where('id', '!=', $currency->id)->update(['active' => false]);
        // }

        $currency->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $currency
        ]);
    }

    /**
     * حذف العملة
     */
    public function destroy(Currency $currency)
    {
        if ($currency->is_local || $currency->active) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف العملة المحلية أو المفعلة'
            ], 400);
        }

        $currency->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف العملة بنجاح'
        ]);
    }

    /**
     * الحصول على العملة المحلية المفعلة
     */
    public function getLocalActive()
    {
        $currency = Currency::where('is_local', true)
                          ->where('active', true)
                          ->first();

        if (!$currency) {
            return response()->json([
                'success' => false,
                'message' => 'لا توجد عملة محلية مفعلة'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $currency
        ]);
    }
}