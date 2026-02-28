<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Image;
use App\Models\Model_Type;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    /* ========= Helpers: رفع/حذف في public/uploads ========= */

    private function uploadToPublic(Request $request, string $field = 'image'): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }

        $dir = public_path('uploads');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $file = $request->file($field);
        $ext  = strtolower($file->getClientOriginalExtension());
        $name = uniqid('img_', true) . ($ext ? '.' . $ext : '');
        $file->move($dir, $name);

        // مسار نسبي من داخل public
        return 'uploads/' . $name;
    }

    private function deleteFromPublic(?string $relativePath): void
    {
        if (!$relativePath) return;
        $full = public_path(ltrim($relativePath, '/'));
        if (is_file($full)) @unlink($full);
    }

    /* ==================== API ==================== */

    /** جلب كل الصور النشطة */
    public function index()
    {
        $images = Image::with('model:id,name')
            ->where('active', true)
            ->get()
            ->map(function ($image) {
                // نخزن في DB مسارًا مثل: uploads/xyz.jpg
                $image->url = $image->path ? asset($image->path) : null;
                return $image;
            });

        return response()->json([
            'success' => true,
            'data' => $images
        ]);
    }

    /** عرض ملف من public/uploads عبر الاسم */
    public function show(string $filename)
    {
        $filename = basename(urldecode($filename)); // أمان
        $path = public_path('uploads/' . $filename);

        if (!is_file($path)) {
            abort(404, 'الصورة غير موجودة');
        }

        return response()->file($path, [
            'Cache-Control'  => 'public, max-age=31536000',
            'Last-Modified'  => gmdate('D, d M Y H:i:s', filemtime($path)) . ' GMT',
        ]);
    }

    /** رفع صورة جديدة */
    public function store(Request $request)
    {
        $request->validate([
            // عدّل اسم الجدول إن كان مختلفًا لديك
            'model_id' => 'required|exists:model_types,id',
            'name'     => 'nullable|string|max:255',
            'image'    => 'required|image',
            'active'   => 'boolean',
        ]);

        $relative = $this->uploadToPublic($request, 'image');

        $image = Image::create([
            'model_id' => $request->model_id,
            'name'     => $request->name,
            'path'     => $relative,                 // مثال: uploads/xxxx.jpg
            'active'   => $request->boolean('active', true),
        ])->load('model');

        $image->url = $relative ? asset($relative) : null;

        return response()->json($image, 201);
    }

    /** تحديث صورة أو بيانات الصورة */
    public function update(Request $request, $id)
    {
        $image = Image::find($id);
        if (!$image) {
            return response()->json(['message' => 'Image not found'], 404);
        }

        $validated = $request->validate([
            'model_id' => 'sometimes|required|exists:model_types,id',
            'name'     => 'nullable|string|max:255',
            'active'   => 'boolean',
            'image'    => 'sometimes|image',
        ]);

        if ($request->hasFile('image')) {
            // حذف القديم ثم رفع الجديد
            $this->deleteFromPublic($image->path);
            $image->path = $this->uploadToPublic($request, 'image');
        }

        $image->model_id = $validated['model_id'] ?? $image->model_id;
        $image->name     = $validated['name'] ?? $image->name;
        if (array_key_exists('active', $validated)) {
            $image->active = (bool) $validated['active'];
        }

        $image->save();

        $image->url = $image->path ? asset($image->path) : null;

        return response()->json($image->load('model'));
    }

    /** حذف صورة */
    public function destroy($id)
    {
        $image = Image::find($id);
        if (!$image) {
            return response()->json(['message' => 'Image not found'], 404);
        }

        $this->deleteFromPublic($image->path);
        $image->delete();

        return response()->noContent(); // 204
    }

    /** بديل show إن أردت إبقاءه */
    public function getImage($filename)
    {
        $filename = basename(urldecode($filename));
        $path = public_path('uploads/' . $filename);

        if (!is_file($path)) {
            return response()->json(['message' => 'Image not found'], 404);
        }

        return response()->file($path);
    }

    /** جلب موديلات للاختيار */
    public function getModelsForSelect()
    {
        return Model_Type::select('id', 'name as text')->get();
    }
}
