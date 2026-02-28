<?php

namespace App\Http\Controllers;

use App\Http\Requests\AccessoryTypeRequest;
use App\Models\AccessoryType;
use Illuminate\Http\Request;

class AccessoryTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = AccessoryType::query()->latest();

        // بحث بالاسم
        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where('type', 'like', "%{$q}%");
        }

        // فلترة بالحالة
        if ($request->filled('status')) {
            switch ($request->string('status')) {
                case 'active':
                    $query->where('active', true);
                    break;
                case 'inactive':
                    $query->where('active', false);
                    break;
                case 'trashed':
                    $query->onlyTrashed();
                    break;
            }
        }

        $types = $query->paginate(12)->withQueryString();

        return view('accessory_types.index', compact('types'));
    }

    public function store(AccessoryTypeRequest $request)
    {
        $data = $request->validated();
        // في حالة عدم إرسال الحقل من الفورم نجعله مفعل افتراضيًا
        $data['active'] = array_key_exists('active', $data) ? (bool)$data['active'] : true;

        $type = AccessoryType::create($data);

        return back()->with('success', 'تم إضافة النوع بنجاح.');
    }

    public function edit(AccessoryType $accessoryType)
    {
        // هذا المسار مفيد لو أردت جلب البيانات بالـ AJAX
        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'data' => $accessoryType]);
        }

        // نستخدم مودال ضمن index، لذلك نعيد للتالي:
        return redirect()->route('accessory-types.index');
    }

    public function update(AccessoryTypeRequest $request, AccessoryType $accessoryType)
    {
        $data = $request->validated();
        // لا تغيّر حالة التفعيل إن لم تُرسل (المودال يرسلها دائمًا Hidden+Checkbox)
        if (! array_key_exists('active', $data)) {
            unset($data['active']);
        }

        $accessoryType->update($data);

        return back()->with('success', 'تم تحديث النوع بنجاح.');
    }

    public function destroy(AccessoryType $accessoryType)
    {
        $accessoryType->delete();
        return back()->with('success', 'تم حذف النوع (حذف منطقي).');
    }

    public function restore($id)
    {
        $type = AccessoryType::withTrashed()->findOrFail($id);
        $type->restore();

        return back()->with('success', 'تم استعادة النوع بنجاح.');
    }

    public function toggle(AccessoryType $accessoryType)
    {
        $accessoryType->update(['active' => ! $accessoryType->active]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'active'  => $accessoryType->active,
            ]);
        }

        return back()->with('success', 'تم تحديث حالة التفعيل.');
    }
}
