<?php

// namespace App\Http\Controllers;

// use App\Models\Permission;
// use App\Models\Role;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Validation\Rule;
// use Illuminate\Support\Facades\Auth;

// class PermissionController extends Controller
// {
//     /**
//      * عرض قائمة الصلاحيات
//      */
//     public function index(Request $request)
//     {
//         $query = Permission::withCount('roles');

//         if ($request->has('search') && $request->search != '') {
//             $query->where('PermissionName', 'like', "%{$request->search}%")
//                 ->orWhere('Description', 'like', "%{$request->search}%");
//         }

//         $permissions = $query->paginate(15);
//         return view('permissions.index', compact('permissions'));
//     }

//     /**
//      * عرض نموذج إضافة صلاحية
//      */
//     public function create()
//     {
//         return view('permissions.form');
//     }

//     /**
//      * حفظ الصلاحية الجديدة
//      */
//     /**
//      * حفظ الصلاحية الجديدة (الطريقة البديلة)
//      */
//     public function store(Request $request)
//     {
//         // التحقق أولاً إذا كانت هناك صلاحية محذوفة بنفس الاسم
//         $deletedPermission = Permission::withTrashed()
//             ->where('PermissionName', $request->PermissionName)
//             ->whereNotNull('deleted_at')
//             ->first();

//         if ($deletedPermission) {
//             return back()->with('error', 'هذا الاسم مستخدم سابقاً في صلاحية محذوفة. يرجى استخدام اسم مختلف.')
//                 ->withInput();
//         }

//         $validated = $request->validate([
//             'PermissionName' => [
//                 'required',
//                 'string',
//                 'max:100',
//                 Rule::unique('permissions')->whereNull('deleted_at')
//             ],
//             'Description' => 'nullable|string|max:255',
//             'isActive' => 'boolean'
//         ]);

//         DB::beginTransaction();
//         try {
//             $permission = Permission::create([
//                 'PermissionName' => $validated['PermissionName'],
//                 'Description' => $validated['Description'],
//                 'isActive' => $validated['isActive'] ?? true,
//             ]);

//             DB::commit();

//             AuditTrailController::log('permissions', $permission->id, 'I', 'إنشاء صلاحية جديدة: ' . $permission->PermissionName,   Auth::id());

//             return redirect()->route('permissions.index')
//                 ->with('success', 'تم إضافة الصلاحية بنجاح.');
//         } catch (\Exception $e) {
//             DB::rollBack();
//             return back()->with('error', 'حدث خطأ أثناء إضافة الصلاحية: ' . $e->getMessage())
//                 ->withInput();
//         }
//     }

//     /**
//      * عرض بيانات صلاحية
//      */
//     public function show(Permission $permission)
//     {
//         $permission->load('roles');
//         return view('permissions.show', compact('permission'));
//     }

//     /**
//      * عرض نموذج تعديل صلاحية
//      */
//     public function edit(Permission $permission)
//     {
//         return view('permissions.form', compact('permission'));
//     }

//     /**
//      * تحديث بيانات الصلاحية
//      */
//     public function update(Request $request, Permission $permission)
//     {
//         $validated = $request->validate([
//             'PermissionName' => [
//                 'required',
//                 'string',
//                 'max:100',
//                 Rule::unique('permissions')->ignore($permission->id)
//             ],
//             'Description' => 'nullable|string|max:255',
//             'isActive' => 'boolean'
//         ]);

//         DB::beginTransaction();
//         try {
//             $permission->update([
//                 'PermissionName' => $validated['PermissionName'],
//                 'Description' => $validated['Description'],
//                 'isActive' => $validated['isActive'] ?? $permission->isActive,
//             ]);

//             DB::commit();

//             AuditTrailController::log('permissions', $permission->id, 'U', 'تحديث بيانات الصلاحية: ' . $permission->PermissionName,   Auth::id());

//             return redirect()->route('permissions.index')
//                 ->with('success', 'تم تحديث الصلاحية بنجاح.');
//         } catch (\Exception $e) {
//             DB::rollBack();
//             return back()->with('error', 'حدث خطأ أثناء تحديث الصلاحية: ' . $e->getMessage());
//         }
//     }

//     /**
//      * حذف صلاحية
//      */ /**
//      * حذف صلاحية
//      */
//     public function destroy(Permission $permission)
//     {
//         // منع حذف الصلاحيات المرتبطة بأدوار
//         if ($permission->roles()->count() > 0) {
//             return back()->with('error', 'لا يمكن حذف الصلاحية لأنها مرتبطة بأدوار.');
//         }

//         DB::beginTransaction();
//         try {
//             AuditTrailController::log('permissions', $permission->id, 'D', 'حذف الصلاحية: ' . $permission->PermissionName,   Auth::id());

//             $permission->delete();

//             DB::commit();

//             return redirect()->route('permissions.index')
//                 ->with('success', 'تم حذف الصلاحية بنجاح.');
//         } catch (\Exception $e) {
//             DB::rollBack();
//             return back()->with('error', 'حدث خطأ أثناء حذف الصلاحية: ' . $e->getMessage());
//         }
//     }

//     /**
//      * تفعيل/تعطيل الصلاحية
//      */
//     public function toggleStatus(Permission $permission)
//     {
//         $permission->update(['isActive' => !$permission->isActive]);

//         $status = $permission->isActive ? 'تفعيل' : 'تعطيل';
//         AuditTrailController::log('permissions', $permission->id, 'U', $status . ' الصلاحية: ' . $permission->PermissionName,   Auth::id());

//         return back()->with('success', "تم {$status} الصلاحية بنجاح.");
//     }
// }
namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class PermissionController extends Controller
{
    /* ======================= صفحة الإدارة الرئيسية ======================= */

    public function index(Request $request)
    {
        [$permissions, $filters] = $this->search($request);

        // عند AJAX: رجّع tbody فقط + (اختياري) HTML الترقيم
        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            $rowsHtml       = view('permissions._tbody', compact('permissions'))->render();
            $paginationHtml = view($permissions->links()->getName(), ['paginator' => $permissions])->render();

            return response()->json([
                'ok'              => true,
                'tbody_html'      => $rowsHtml,
                'pagination_html' => $paginationHtml,
            ]);
        }

        return view('permissions.manage', [
            'permissions' => $permissions,
            'filters'     => $filters,
            'permission'  => null,
        ]);
    }

    protected function search(Request $request): array
    {
        $search = $request->input('search');       // نص البحث
        $status = $request->input('status');       // active / inactive

        $query = Permission::query()
            ->withCount('roles')
            ->orderBy('PermissionName');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('PermissionName', 'like', "%{$search}%")
                    ->orWhere('Description', 'like', "%{$search}%");
            });
        }

        if ($status === 'active') {
            $query->where('isActive', 1);
        } elseif ($status === 'inactive') {
            $query->where('isActive', 0);
        }

        $permissions = $query->paginate(15)->appends($request->query());

        return [$permissions, [
            'search' => $search,
            'status' => $status,
        ]];
    }

    /* ======================= عرض / تعديل (AJAX أولاً) ======================= */

    public function show(Request $request, Permission $permission)
    {
        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            $permission->load(['roles']);
            return response()->json([
                'ok'         => true,
                'permission' => $permission,
            ]);
        }

        // فتح مباشر (لو أحد دخل الرابط يدوي)
        return view('permissions.manage', [
            'permissions' => $this->search($request)[0],
            'filters'     => $this->search($request)[1],
            'permission'  => $permission->load('roles'),
        ]);
    }

    public function edit(Request $request, Permission $permission)
    {
        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            $permission->load(['roles']);
            return response()->json([
                'ok'         => true,
                'permission' => $permission,
            ]);
        }

        return view('permissions.manage', [
            'permissions' => $this->search($request)[0],
            'filters'     => $this->search($request)[1],
            'permission'  => $permission->load('roles'),
        ]);
    }

    /* ======================= إنشاء / تحديث ======================= */

    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        // تأكُّد من عدم وجود اسم محذوف بنفس الاسم (soft deleted)
        $deletedExists = Permission::withTrashed()
            ->where('PermissionName', $validated['PermissionName'])
            ->whereNotNull('deleted_at')
            ->exists();

        if ($deletedExists) {
            return $this->jsonErr(['PermissionName' => ['هذا الاسم مُستخدم سابقًا في صلاحية محذوفة. استخدم اسمًا مختلفًا.']]);
        }

        return DB::transaction(function () use ($validated) {
            $permission = Permission::create([
                'PermissionName' => $validated['PermissionName'],
                'Description'    => $validated['Description'] ?? null,
                'isActive'       => $validated['isActive'] ?? true,
            ])->loadCount('roles');

            // Audit
            AuditTrailController::log('permissions', $permission->id, 'I', 'إنشاء صلاحية جديدة: ' . $permission->PermissionName, Auth::id());

            // إرجاع صف HTML لتحديث الجدول مباشرة
            return $this->jsonOk('تمت الإضافة بنجاح.', $permission);
        });
    }

    public function update(Request $request, Permission $permission)
    {
        $validated = $this->validateData($request, $permission->id);

        return DB::transaction(function () use ($permission, $validated) {
            $permission->update([
                'PermissionName' => $validated['PermissionName'],
                'Description'    => $validated['Description'] ?? null,
                'isActive'       => $validated['isActive'] ?? $permission->isActive,
            ]);
            $permission->loadCount('roles');

            // Audit
            AuditTrailController::log('permissions', $permission->id, 'U', 'تحديث بيانات الصلاحية: ' . $permission->PermissionName, Auth::id());

            return $this->jsonOk('تم حفظ التعديلات.', $permission);
        });
    }

    /* ======================= حذف ======================= */

    public function destroy(Request $request, Permission $permission)
    {
        // منع حذف الصلاحيات المرتبطة بأدوار
        if ($permission->roles()->count() > 0) {
            return $this->jsonErr(['permission' => ['لا يمكن حذف الصلاحية لأنها مرتبطة بأدوار.']]);
        }

        return DB::transaction(function () use ($permission) {
            // Audit قبل الحذف
            AuditTrailController::log('permissions', $permission->id, 'D', 'حذف الصلاحية: ' . $permission->PermissionName, Auth::id());

            $permission->delete();

            return response()->json([
                'ok'      => true,
                'message' => 'تم حذف الصلاحية.',
            ]);
        });
    }

    /* ======================= تفعيل / تعطيل ======================= */

    public function activate(Request $request, Permission $permission)
    {
        return $this->setActive($permission, true);
    }

    public function deactivate(Request $request, Permission $permission)
    {
        return $this->setActive($permission, false);
    }

    protected function setActive(Permission $permission, bool $active)
    {
        $permission->update(['isActive' => $active]);
        $permission->loadCount('roles');

        $status = $active ? 'تفعيل' : 'تعطيل';
        AuditTrailController::log('permissions', $permission->id, 'U', $status . ' الصلاحية: ' . $permission->PermissionName, Auth::id());

        return $this->jsonOk("تم {$status} الصلاحية.", $permission);
    }

    /* ======================= مساعدات ======================= */

    protected function validateData(Request $request, ?int $id = null): array
    {
        $rules = [
            'PermissionName' => [
                'required',
                'string',
                'max:100',
                Rule::unique('permissions')->ignore($id)->where(function ($q) {
                    // نتأكد أن التحقق يستثني المحذوفين SoftDeletes (unique على السجلات غير المحذوفة)
                    return $q->whereNull('deleted_at');
                }),
            ],
            'Description' => ['nullable', 'string', 'max:255'],
            'isActive'    => ['nullable', 'boolean'],
        ];

        return $request->validate($rules);
    }

    protected function rowHtml(Permission $permission): string
    {
        // يَستخدم partial صف واحد
        return view('permissions._row', ['row' => $permission])->render();
    }

    protected function jsonOk(string $message, ?Permission $permission = null)
    {
        return response()->json([
            'ok'       => true,
            'message'  => $message,
            'permission' => $permission,
            'row_html' => $permission ? $this->rowHtml($permission) : null,
        ]);
    }

    protected function jsonErr($errors, int $status = 422)
    {
        return response()->json([
            'ok'     => false,
            'errors' => $errors instanceof \Illuminate\Support\MessageBag ? $errors->toArray() : (array)$errors,
        ], $status);
    }
}
