<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    /**
     * قائمة الصور
     */
    public function index()
    {
        $images = Image::orderBy('id', 'DESC')->paginate(20);
        return view('images.index', compact('images'));
    }

    /**
     * نموذج إضافة صورة جديدة
     */
    public function create()
    {
        return view('images.create');
    }

    /**
     * حفظ صورة جديدة في public/uploads وتخزين المسار في قاعدة البيانات
     */
    public function store(Request $request)
    {
        $request->validate([
            'model_id' => 'required|integer',
            'name'     => 'required|string|max:255',
            'image'    => 'required|image|max:4096',
        ]);

        // التأكد من وجود مجلد uploads داخل public
        $uploadPath = public_path('uploads');
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // رفع الملف
        $file = $request->file('image');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move($uploadPath, $fileName);

        // حفظ في قاعدة البيانات
        Image::create([
            'model_id' => $request->model_id,
            'name'     => $request->name,
            'path'     => 'uploads/' . $fileName,   // هذا الذي ستستعمله في asset()
            'active'   => 1,
        ]);

        return redirect()
            ->route('images.index')
            ->with('success', 'تم رفع الصورة بنجاح.');
    }

    /**
     * نموذج تعديل صورة
     */
    public function edit(Image $image)
    {
        return view('images.edit', compact('image'));
    }

    /**
     * تحديث بيانات الصورة (مع إمكانية تغيير الصورة نفسها)
     */
    public function update(Request $request, Image $image)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|max:4096',
        ]);

        $data = [
            'name' => $request->name,
        ];

        // لو فيه صورة جديدة
        if ($request->hasFile('image')) {

            // حذف القديمة إن وجدت
            if ($image->path && file_exists(public_path($image->path))) {
                @unlink(public_path($image->path));
            }

            $uploadPath = public_path('uploads');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move($uploadPath, $fileName);

            $data['path'] = 'uploads/' . $fileName;
        }

        $image->update($data);

        return redirect()
            ->route('images.index')
            ->with('success', 'تم تحديث الصورة.');
    }

    /**
     * حذف صورة
     */
    public function destroy(Image $image)
    {
        if ($image->path && file_exists(public_path($image->path))) {
            @unlink(public_path($image->path));
        }

        $image->delete();

        return redirect()
            ->route('images.index')
            ->with('success', 'تم حذف الصورة.');
    }

    /**
     * استعادة صورة محذوفة
     */
    public function restore($id)
    {
        $image = Image::withTrashed()->findOrFail($id);
        $image->restore();

        return redirect()
            ->route('images.index')
            ->with('success', 'تم استعادة الصورة.');
    }
}
