<?php

namespace App\Http\Controllers;

use App\Models\OrderItemImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderItemImageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'model_images'  => 'array',
            'model_images.*.image_id' => 'nullable|exists:images,id',
            'model_images.*.value'    => 'nullable|string',
            'model_images.*.note'     => 'nullable|string|max:2000',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $orderItemId = $request->order_item_id;
                $modelImages = $request->model_images ?? [];

                foreach ($modelImages as $modelId => $data) {
    $orderItemId = $request->order_item_id;

    $keys = [
        'order_item_id' => $orderItemId,
        'model_id'      => $modelId,
    ];

    // حقل الإلغاء القادم من النموذج
    $clear  = !empty($data['clear']);

    $imageId = $data['image_id'] ?? null;
    $value   = $data['value'] ?? null;
    $note    = isset($data['note']) ? trim((string)$data['note']) : null;

    // اجلب السجل حتى لو كان محذوفًا منطقيًا
    $existing = OrderItemImage::withTrashed()->where($keys)->first();

    // 1) لو تم الضغط على زر الإلغاء → حذف السجل (سوفت ديليت) والخروج
    if ($clear) {
        if ($existing) {
            $existing->delete();
        }
        continue;
    }

    // 2) لو في صورة + قيمة → تحديث/إنشاء كامل الحقول مع الملاحظة
    if ($imageId && $value) {
        if ($existing) {
            $existing->fill([
                'image_id' => $imageId,
                'value'    => $value,
                'note'     => $note,
            ]);
            if ($existing->trashed()) { 
                $existing->restore(); 
            }
            $existing->save();
        } else {
            OrderItemImage::create($keys + [
                'image_id' => $imageId,
                'value'    => $value,
                'note'     => $note,
            ]);
        }

    // 3) لو في سجل موجود وملاحظة فقط → تحدّث الملاحظة فقط
    } elseif ($existing && $note !== null) {
        if ($existing->trashed()) { 
            $existing->restore(); 
        }
        $existing->note = $note;
        $existing->save();

    // 4) غير ذلك → حذف السجل
    } else {
        OrderItemImage::where($keys)->delete();
    }
}

            });

            return response()->json([
                'success' => true,
                'message' => 'تم حفظ موديلات الصور بنجاح'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    private function getFirstImageId($modelId)
    {
        $modelType = \App\Models\Model_Type::with('images')->find($modelId);
        return $modelType->images->first()->id ?? null;
    }
}
