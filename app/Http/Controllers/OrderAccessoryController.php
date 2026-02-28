<?php

namespace App\Http\Controllers;

use App\Models\OrderAccessory;
use App\Models\OrderItem;
use App\Models\AccessoryType;
use App\Models\EmbroideryType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderAccessoryController extends Controller
{
    /**
     * صفحة إنشاء إكسسوار/تطريز لطلب معيّن.
     * GET order-items/{order}/accessories/create
     */
    public function create(OrderItem $order)
    {
        $accessoryTypes  = AccessoryType::orderBy('type')->get();
        $embroideryTypes = EmbroideryType::orderBy('type')->get();

        return view('order_accessories.create', compact('order','accessoryTypes','embroideryTypes'));
    }

    /**
     * حفظ عنصر جديد.
     * POST order-items/accessories/store  (name: order-items.accessories.store)
     * - يعيد Redirect إلى صفحة عرض الطلب
     * - أو JSON لو الطلب AJAX فيه redirect URL
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'order_item_id'      => 'required|exists:order_items,id',
                'accessory_type_id'  => 'nullable|exists:accessory_types,id',
                'embroidery_type_id' => 'nullable|exists:embroidery_types,id',
                'quantity'           => 'required|integer|min:1',
                'price'              => 'required|numeric|min:0',
            ]);

            if (empty($validated['accessory_type_id']) && empty($validated['embroidery_type_id'])) {
                return $this->fail('يجب اختيار نوع الإكسسوار أو التطريز', 422, $request);
            }
            if (!empty($validated['accessory_type_id']) && !empty($validated['embroidery_type_id'])) {
                return $this->fail('لا يمكن اختيار الإكسسوار والتطريز معاً', 422, $request);
            }

            $validated['total'] = round($validated['quantity'] * $validated['price'], 2);
            $accessory = OrderAccessory::create($validated);

            $redirectUrl = route('order-items.show', ['id' => $validated['order_item_id']]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success'  => true,
                    'message'  => 'تمت الإضافة بنجاح',
                    'redirect' => $redirectUrl,
                    'data'     => $accessory,
                ]);
            }

            return redirect($redirectUrl)->with('status', 'تمت إضافة العنصر بنجاح');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationFail($e, $request);
        } catch (\Exception $e) {
            Log::error('Accessory store error: '.$e->getMessage());
            return $this->fail('حدث خطأ أثناء الحفظ: '.$e->getMessage(), 500, $request);
        }
    }

    /**
     * صفحة تعديل كاملة لعنصر إكسسوار/تطريز.
     * GET order-items/accessories/{accessory}/edit
     */
    public function editForm(OrderAccessory $accessory)
    {
        $order = OrderItem::findOrFail($accessory->order_item_id);
        $accessoryTypes  = AccessoryType::orderBy('type')->get();
        $embroideryTypes = EmbroideryType::orderBy('type')->get();

        return view('order_accessories.edit', compact('order','accessory','accessoryTypes','embroideryTypes'));
    }

    /**
     * جلب بيانات عنصر واحد كـ JSON (للتحرير بالـ AJAX).
     * GET order-accessories/{id}/edit
     */
    public function edit($id)
    {
        try {
            $accessory = OrderAccessory::with(['accessoryType','embroideryType'])->find($id);
            if (!$accessory) {
                return response()->json(['success' => false, 'message' => 'العنصر غير موجود'], 404);
            }

            return response()->json([
                'success' => true,
                'data'    => [
                    'id'                 => $accessory->id,
                    'order_item_id'      => $accessory->order_item_id,
                    'accessory_type_id'  => $accessory->accessory_type_id,
                    'embroidery_type_id' => $accessory->embroidery_type_id,
                    'quantity'           => (int) $accessory->quantity,
                    'price'              => (float) $accessory->price,
                    'total'              => (float) $accessory->total,
                    'accessory_type'     => $accessory->accessoryType,
                    'embroidery_type'    => $accessory->embroideryType,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Accessory edit error: '.$e->getMessage());
            return response()->json(['success' => false, 'message' => 'حدث خطأ في تحميل البيانات: '.$e->getMessage()], 500);
        }
    }

    /**
     * تحديث عنصر موجود.
     * POST order-accessories/update
     * - Redirect إلى عرض الطلب أو JSON مع redirect
     */
    public function update(Request $request)
    {
        try {
            $validated = $request->validate([
                'accessory_id'        => 'required|exists:order_accessories,id',
                'order_item_id'       => 'required|exists:order_items,id',
                'accessory_type_id'   => 'nullable|exists:accessory_types,id',
                'embroidery_type_id'  => 'nullable|exists:embroidery_types,id',
                'quantity'            => 'required|integer|min:1',
                'price'               => 'required|numeric|min:0',
            ]);

            if (empty($validated['accessory_type_id']) && empty($validated['embroidery_type_id'])) {
                return $this->fail('يجب اختيار نوع الإكسسوار أو التطريز', 422, $request);
            }
            if (!empty($validated['accessory_type_id']) && !empty($validated['embroidery_type_id'])) {
                return $this->fail('لا يمكن اختيار الإكسسوار والتطريز معاً', 422, $request);
            }

            $accessory = OrderAccessory::findOrFail($validated['accessory_id']);

            $payload = [
                'order_item_id'      => (int) $validated['order_item_id'],
                'accessory_type_id'  => $validated['accessory_type_id'] ?? null,
                'embroidery_type_id' => $validated['embroidery_type_id'] ?? null,
                'quantity'           => (int) $validated['quantity'],
                'price'              => (float) $validated['price'],
                'total'              => round($validated['quantity'] * $validated['price'], 2),
            ];

            $accessory->update($payload);

            $redirectUrl = route('order-items.show', ['id' => $validated['order_item_id']]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success'  => true,
                    'message'  => 'تم تعديل العنصر بنجاح',
                    'redirect' => $redirectUrl,
                    'data'     => $accessory,
                ]);
            }

            return redirect($redirectUrl)->with('status', 'تم تعديل العنصر بنجاح');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationFail($e, $request);
        } catch (\Exception $e) {
            Log::error('Accessory update error: '.$e->getMessage());
            return $this->fail('حدث خطأ أثناء التحديث: '.$e->getMessage(), 500, $request);
        }
    }

    /**
     * حذف عنصر.
     * DELETE order-items/accessories/{id}
     */
    public function destroy($id, Request $request)
    {
        try {
            $accessory   = OrderAccessory::findOrFail($id);
            $orderItemId = $accessory->order_item_id;
            $accessory->delete();

            $redirectUrl = route('order-items.show', ['id' => $orderItemId]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success'  => true,
                    'message'  => 'تم الحذف بنجاح',
                    'redirect' => $redirectUrl,
                ]);
            }

            return redirect($redirectUrl)->with('status', 'تم حذف العنصر بنجاح');

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'حدث خطأ أثناء الحذف: '.$e->getMessage()], 500);
            }
            return back()->with('error', 'حدث خطأ أثناء الحذف: '.$e->getMessage());
        }
    }

    /* ================= Helpers ================= */

    private function fail(string $message, int $status, Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'message' => $message], $status);
        }
        return back()->with('error', $message)->withInput();
    }

    private function validationFail(\Illuminate\Validation\ValidationException $e, Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في التحقق من البيانات',
                'errors'  => $e->errors(),
            ], 422);
        }
        return back()->withErrors($e->errors())->withInput();
    }
}
