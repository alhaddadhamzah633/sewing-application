<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\OrderItemImage;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
// طريقة 1: مع use
use Illuminate\Database\Eloquent\ModelNotFoundException;
class OrderItemImageController extends Controller
{
    /* ===== Helpers: إضافة رابط الصورة من public/uploads عبر asset() ===== */
    private function appendImageUrl($row)
    {
        if ($row && $row->image && $row->image->path) {
            $url = asset($row->image->path); // مثال: uploads/models/xxx.jpg
            $row->image->url = $url;         // للتوافق مع الواجهة
            $row->image->full_url = $url;    // نفس الشيء
        }
        return $row;
    }

    private function appendUrls($collection)
    {
        return $collection->map(fn ($r) => $this->appendImageUrl($r));
    }

    /**
     * جلب جميع صور عنصر طلب محدد
     */
    public function getOrderItemImages($orderItemId)
    {
        try {
            $images = OrderItemImage::with(['image', 'model'])
                ->where('order_item_id', $orderItemId)
                ->get();

            $images = $this->appendUrls($images);

            return response()->json([
                'success' => true,
                'data'    => $images,
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في جلب البيانات',
                'error'   => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * إضافة صورة جديدة لعنصر الطلب
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'image_id'      => 'required|exists:images,id',
                'order_item_id' => 'required|exists:order_items,id',
                'model_id'      => 'required|exists:model_types,id', // تصحيح الجدول
                'value'         => 'nullable|numeric|min:0',
            ]);

            // منع تكرار نفس (model_id) لذات (order_item_id) اختياري:
            // $request->validate([
            //     'model_id' => 'unique:order_item_images,model_id,NULL,id,order_item_id,' . $validated['order_item_id'],
            // ]);

            $row = OrderItemImage::create($validated)->load(['image', 'model']);
            $this->appendImageUrl($row);

            return response()->json([
                'success' => true,
                'message' => 'تمت الإضافة بنجاح',
                'data'    => $row,
            ], Response::HTTP_CREATED);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صالحة',
                'errors'  => $e->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في الإضافة',
                'error'   => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * تعديل صورة عنصر الطلب
     */
    public function update(Request $request, $id)
    {
        try {
            $row = OrderItemImage::findOrFail($id);

            $validated = $request->validate([
                'image_id' => 'sometimes|exists:images,id',
                'model_id' => 'sometimes|exists:model_types,id', // تصحيح الجدول
                'value'    => 'nullable|numeric|min:0',
            ]);

            // منع التكرار عند تغيير الموديل اختياري:
            // if (array_key_exists('model_id', $validated)) {
            //     $request->validate([
            //         'model_id' => 'unique:order_item_images,model_id,' . $row->id . ',id,order_item_id,' . $row->order_item_id,
            //     ]);
            // }

            $row->update($validated);

            $row = $row->fresh(['image', 'model']);
            $this->appendImageUrl($row);

            return response()->json([
                'success' => true,
                'message' => 'تم التعديل بنجاح',
                'data'    => $row,
            ], Response::HTTP_OK);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'السجل غير موجود',
            ], Response::HTTP_NOT_FOUND);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صالحة',
                'errors'  => $e->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في التعديل',
                'error'   => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * حذف صورة عنصر الطلب
     */
    public function destroy($id)
    {
        try {
            $row = OrderItemImage::findOrFail($id);
            $row->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم الحذف بنجاح',
            ], Response::HTTP_OK);

        } catch (Illuminate\Database\Eloquent.ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'السجل غير موجود',
            ], Response::HTTP_NOT_FOUND);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في الحذف',
                'error'   => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

// namespace App\Http\Controllers\API;

// use App\Http\Controllers\Controller;
// use App\Models\OrderItemImage;
// use Illuminate\Http\Request;
// use Illuminate\Http\Response;

// class OrderItemImageController extends Controller
// {
//     /**
//      * جلب جميع صور عنصر طلب محدد
//      */
//     public function getOrderItemImages($orderItemId)
//     {
//         try {
//             $images = OrderItemImage::with(['image', 'model'])
//                 ->where('order_item_id', $orderItemId)
//                 ->get();

//             return response()->json([
//                 'success' => true,
//                 'data' => $images
//             ], Response::HTTP_OK);

//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'فشل في جلب البيانات',
//                 'error' => $e->getMessage()
//             ], Response::HTTP_INTERNAL_SERVER_ERROR);
//         }
//     }

//     /**
//      * إضافة صورة جديدة لعنصر الطلب
//      */
//     public function store(Request $request)
//     {
//         try {
//             $validated = $request->validate([
//                 'image_id' => 'required|exists:images,id',
//                 'order_item_id' => 'required|exists:order_items,id',
//                 'model_id' => 'required|exists:models,id',
//                 'value' => 'nullable|numeric|min:0'
//             ]);

//             $orderItemImage = OrderItemImage::create($validated);

//             return response()->json([
//                 'success' => true,
//                 'message' => 'تمت الإضافة بنجاح',
//                 'data' => $orderItemImage->load(['image', 'model'])
//             ], Response::HTTP_CREATED);

//         } catch (\Illuminate\Validation\ValidationException $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'بيانات غير صالحة',
//                 'errors' => $e->errors()
//             ], Response::HTTP_UNPROCESSABLE_ENTITY);

//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'فشل في الإضافة',
//                 'error' => $e->getMessage()
//             ], Response::HTTP_INTERNAL_SERVER_ERROR);
//         }
//     }

//     /**
//      * تعديل صورة عنصر الطلب
//      */
//     public function update(Request $request, $id)
//     {
//         try {
//             $orderItemImage = OrderItemImage::findOrFail($id);

//             $validated = $request->validate([
//                 'image_id' => 'sometimes|exists:images,id',
//                 'model_id' => 'sometimes|exists:models,id',
//                 'value' => 'nullable|numeric|min:0'
//             ]);

//             $orderItemImage->update($validated);

//             return response()->json([
//                 'success' => true,
//                 'message' => 'تم التعديل بنجاح',
//                 'data' => $orderItemImage->fresh(['image', 'model'])
//             ], Response::HTTP_OK);

//         } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'السجل غير موجود'
//             ], Response::HTTP_NOT_FOUND);

//         } catch (\Illuminate\Validation\ValidationException $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'بيانات غير صالحة',
//                 'errors' => $e->errors()
//             ], Response::HTTP_UNPROCESSABLE_ENTITY);

//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'فشل في التعديل',
//                 'error' => $e->getMessage()
//             ], Response::HTTP_INTERNAL_SERVER_ERROR);
//         }
//     }

//     /**
//      * حذف صورة عنصر الطلب
//      */
//     public function destroy($id)
//     {
//         try {
//             $orderItemImage = OrderItemImage::findOrFail($id);
//             $orderItemImage->delete();

//             return response()->json([
//                 'success' => true,
//                 'message' => 'تم الحذف بنجاح'
//             ], Response::HTTP_OK);

//         } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'السجل غير موجود'
//             ], Response::HTTP_NOT_FOUND);

//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'فشل في الحذف',
//                 'error' => $e->getMessage()
//             ], Response::HTTP_INTERNAL_SERVER_ERROR);
//         }
//     }
// }
