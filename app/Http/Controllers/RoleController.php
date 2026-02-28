<?php

// namespace App\Http\Controllers;

// use App\Models\Role;
// use App\Models\Permission;
// use App\Models\User;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Validation\Rule;
// use Illuminate\Support\Facades\Auth;

// class RoleController extends Controller
// {
//     /**
//      * عرض قائمة الأدوار
//      */
//     public function index(Request $request)
//     {
//         $query = Role::withCount('users');

//         if ($request->has('search') && $request->search != '') {
//             $query->where('RoleName', 'like', "%{$request->search}%")
//                 ->orWhere('Description', 'like', "%{$request->search}%");
//         }

//         $roles = $query->paginate(10);
//         return view('roles.index', compact('roles'));
//     }

//     /**
//      * عرض نموذج إضافة دور
//      */
//     public function create()
//     {
//         $permissions = Permission::where('isActive', true)->get();
//         return view('roles.create', compact('permissions'));
//     }

//     /**
//      * حفظ الدور الجديد
//      */
//     public function store(Request $request)
//     {
//         $validated = $request->validate([
//             'RoleName' => 'required|string|max:50|unique:roles,RoleName',
//             'Description' => 'nullable|string|max:255',
//             'permissions' => 'nullable|array',
//             'permissions.*' => 'exists:permissions,id',
//             'isActive' => 'boolean'
//         ]);

//         DB::beginTransaction();
//         try {
//             $role = Role::create([
//                 'RoleName' => $validated['RoleName'],
//                 'Description' => $validated['Description'],
//                 'isActive' => $validated['isActive'] ?? true,
//             ]);

//             // إضافة الصلاحيات إذا وجدت
//             if (isset($validated['permissions'])) {
//                 $role->permissions()->sync($validated['permissions']);
//             }

//             DB::commit();

//             AuditTrailController::log('roles', $role->id, 'I', 'إنشاء دور جديد: ' . $role->RoleName,   Auth::id());

//             return redirect()->route('roles.index')
//                 ->with('success', 'تم إضافة الدور بنجاح.');
//         } catch (\Exception $e) {
//             DB::rollBack();
//             return back()->with('error', 'حدث خطأ أثناء إضافة الدور: ' . $e->getMessage());
//         }
//     }

//     /**
//      * عرض بيانات دور
//      */
//     public function show(Role $role)
//     {
//         $role->load('permissions', 'users');
//         return view('roles.show', compact('role'));
//     }

//     /**
//      * عرض نموذج تعديل دور
//      */
//     public function edit(Role $role)
//     {
//         $permissions = Permission::where('isActive', true)->get();
//         $role->load('permissions');

//         return view('roles.edit', compact('role', 'permissions'));
//     }

//     /**
//      * تحديث بيانات الدور
//      */
//     public function update(Request $request, Role $role)
//     {
//         $validated = $request->validate([
//             'RoleName' => [
//                 'required',
//                 'string',
//                 'max:50',
//                 Rule::unique('roles')->ignore($role->id)
//             ],
//             'Description' => 'nullable|string|max:255',
//             'permissions' => 'nullable|array',
//             'permissions.*' => 'exists:permissions,id',
//             'isActive' => 'boolean'
//         ]);

//         DB::beginTransaction();
//         try {
//             $role->update([
//                 'RoleName' => $validated['RoleName'],
//                 'Description' => $validated['Description'],
//                 'isActive' => $validated['isActive'] ?? $role->isActive,
//             ]);

//             // التصحيح: استخدام sync() مع array فارغ إذا لم يتم إرسال أي صلاحيات
//             $permissions = $validated['permissions'] ?? [];
//             $role->permissions()->sync($permissions);

//             DB::commit();

//             AuditTrailController::log('roles', $role->id, 'U', 'تحديث بيانات الدور: ' . $role->RoleName,  Auth::id());

//             return redirect()->route('roles.index')
//                 ->with('success', 'تم تحديث الدور بنجاح.');
//         } catch (\Exception $e) {
//             DB::rollBack();
//             return back()->with('error', 'حدث خطأ أثناء تحديث الدور: ' . $e->getMessage());
//         }
//     }

//     /**
//      * إدارة صلاحيات الدور
//      */
//     public function permissions(Role $role)
//     {
//         $permissions = Permission::where('isActive', true)->get();
//         $role->load('permissions');

//         // تصنيف الصلاحيات بناءً على الاسم (بدون حقل category)
//         $permissionGroups = $this->categorizePermissions($permissions);

//         return view('roles.permissions', compact('role', 'permissions', 'permissionGroups'));
//     }

//     /**
//      * دالة مساعدة لتصنيف الصلاحيات تلقائياً بناءً على الاسم
//      */
//     private function categorizePermissions($permissions)
//     {
//         $groups = [
//             'system' => [],
//             'accounting' => [],
//             'reports' => [],
//             'general' => []
//         ];

//         foreach ($permissions as $permission) {
//             $name = strtolower($permission->PermissionName);

//             if (str_contains($name, 'system') || str_contains($name, 'user') || str_contains($name, 'role') || str_contains($name, 'permission')) {
//                 $groups['system'][] = $permission;
//             } elseif (str_contains($name, 'account') || str_contains($name, 'financial') || str_contains($name, 'invoice') || str_contains($name, 'transaction')) {
//                 $groups['accounting'][] = $permission;
//             } elseif (str_contains($name, 'report') || str_contains($name, 'analytics') || str_contains($name, 'statistic')) {
//                 $groups['reports'][] = $permission;
//             } else {
//                 $groups['general'][] = $permission;
//             }
//         }

//         return $groups;
//     }

//     /**
//      * حذف دور
//      */
//     public function destroy(Role $role)
//     {
//         // منع حذف الأدوار التي لها مستخدمين
//         if ($role->users()->count() > 0) {
//             return back()->with('error', 'لا يمكن حذف الدور لأنه مرتبط بمستخدمين.');
//         }

//         DB::beginTransaction();
//         try {
//             AuditTrailController::log('roles', $role->id, 'D', 'حذف الدور: ' . $role->RoleName,   Auth::id());

//             // إزالة العلاقات أولاً
//             $role->permissions()->detach();
//             $role->users()->detach();

//             $role->delete();

//             DB::commit();

//             return redirect()->route('roles.index')
//                 ->with('success', 'تم حذف الدور بنجاح.');
//         } catch (\Exception $e) {
//             DB::rollBack();
//             return back()->with('error', 'حدث خطأ أثناء حذف الدور: ' . $e->getMessage());
//         }
//     }


//     /** 
//      * تحديث صلاحيات الدور
//      */
//     public function updatePermissions(Request $request, Role $role)
//     {
//         $validated = $request->validate([
//             'permissions' => 'nullable|array',
//             'permissions.*' => 'exists:permissions,id'
//         ]);

//         DB::beginTransaction();
//         try {
//             // التصحيح: استخدام array فارغ إذا لم يتم إرسال أي صلاحيات
//             $permissions = $validated['permissions'] ?? [];
//             $role->permissions()->sync($permissions);

//             DB::commit();

//             AuditTrailController::log('roles', $role->id, 'U', 'تحديث صلاحيات الدور: ' . $role->RoleName,   Auth::id());

//             return redirect()->route('roles.index')
//                 ->with('success', 'تم تحديث صلاحيات الدور بنجاح.');
//         } catch (\Exception $e) {
//             DB::rollBack();
//             return back()->with('error', 'حدث خطأ أثناء تحديث الصلاحيات: ' . $e->getMessage());
//         }
//     }


//     /**
//      * تفعيل/تعطيل الدور
//      */
//     public function toggleStatus(Role $role)
//     {
//         $role->update(['isActive' => !$role->isActive]);

//         $status = $role->isActive ? 'تفعيل' : 'تعطيل';
//         AuditTrailController::log('roles', $role->id, 'U', $status . ' الدور: ' . $role->RoleName,   Auth::id());

//         return back()->with('success', "تم {$status} الدور بنجاح.");
//     }
// }


namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    /* ======================= صفحات العرض ======================= */

    public function index(Request $request)
    {
        [$roles, $filters] = $this->search($request);
        $permissions = Permission::where('isActive', true)->get();
        // عند AJAX: رجّع tbody فقط (واختياري: ترقيم)
        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            $rowsHtml = view('roles._tbody', compact('roles'))->render();
            $paginationHtml = view($roles->links()->getName(), ['paginator' => $roles])->render();

            return response()->json([
                'ok'              => true,
                'tbody_html'      => $rowsHtml,
                'pagination_html' => $paginationHtml,
            ]);
        }

        $lookups = $this->loadFormLookups();

        return view('roles.manage', array_merge($lookups, [
            'roles'   => $roles,
            'filters' => $filters,
            'role'    => null,
            'permissions' => $permissions
        ]));
    }

    protected function search(Request $request): array
    {
        $q        = $request->input('q') ?? $request->input('search');
        $status   = $request->input('status'); // active / inactive / 1 / 0

        $query = Role::query()
            ->withCount('users')
            ->with(['permissions'])
            ->orderByDesc('id');

        if ($q) {
            $query->where(function ($qq) use ($q) {
                $qq->where('RoleName', 'like', "%{$q}%")
                    ->orWhere('Description', 'like', "%{$q}%");
            });
        }

        if ($status !== null && $status !== '') {
            $isActive = in_array($status, ['active', '1', 1, true], true);
            $query->where('isActive', $isActive ? 1 : 0);
        }

        $roles = $query->paginate(15)->appends($request->query());

        return [$roles, [
            'q'      => $q,
            'status' => $status,
        ]];
    }

    public function create(Request $request)
    {
        $lookups = $this->loadFormLookups();
        [$roles, $filters] = $this->search($request);

        return view('roles.manage', array_merge($lookups, [
            'roles'   => $roles,
            'filters' => $filters,
            'role'    => null,
        ]));
    }

    public function show(Request $request, Role $role)
    {
        $role->load(['permissions:id,PermissionName,Description', 'users:id,name']);

        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            return response()->json([
                'ok'   => true,
                'role' => [
                    'id'          => $role->id,
                    'RoleName'    => $role->RoleName,
                    'Description' => $role->Description,
                    'isActive'    => (bool) $role->isActive,
                    'updated_at'  => optional($role->updated_at)->toDateTimeString(),
                    'permissions' => $role->permissions->map(fn($p) => [
                        'id'          => $p->id,
                        'name'        => $p->PermissionName,
                        'description' => $p->Description,
                    ])->values(),
                ],
            ]);
        }

        // زيارات غير AJAX: افتح نفس الصفحة بنمط التحرير
        return redirect()->route('roles.edit', $role);
    }


    public function edit(Request $request, Role $role)
    {
        $role->load(['permissions', 'users']);

        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            return response()->json([
                'ok'   => true,
                'role' => $role,
            ]);
        }

        $lookups = $this->loadFormLookups();
        [$roles, $filters] = $this->search($request);

        return view('roles.manage', array_merge($lookups, [
            'role'    => $role,
            'roles'   => $roles,
            'filters' => $filters,
        ]));
    }

    /* ======================= إنشاء / تحديث / حذف ======================= */

    public function store(Request $request)
    {
        $data = $request->validate([
            'RoleName'     => ['required', 'string', 'max:50', 'unique:roles,RoleName'],
            'Description'  => ['nullable', 'string', 'max:255'],
            'permissions'  => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
            'isActive'     => ['nullable', 'boolean'],
        ]);

        $data['isActive'] = array_key_exists('isActive', $data) ? (int)(bool)$data['isActive'] : 1;

        $role = DB::transaction(function () use ($data) {
            /** @var Role $role */
            $role = Role::create([
                'RoleName'    => $data['RoleName'],
                'Description' => $data['Description'] ?? null,
                'isActive'    => $data['isActive'],
            ]);

            // sync صلاحيات مع pivot isActive=true
            if (!empty($data['permissions'])) {
                $sync = [];
                foreach ($data['permissions'] as $pid) {
                    $sync[(int)$pid] = ['isActive' => true];
                }
                $role->permissions()->sync($sync);
            }

            if (class_exists(\App\Http\Controllers\AuditTrailController::class)) {
                AuditTrailController::log('roles', $role->id, 'I', 'إنشاء دور جديد: ' . $role->RoleName, Auth::id());
            }

            return $role->load(['permissions', 'users']);
        });

        if ($request->ajax() || $request->wantsJson()) {
            return $this->jsonOk('تمت إضافة الدور بنجاح.', $role);
        }
        return back()->with('success', 'تمت الإضافة بنجاح.');
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'RoleName'     => ['required', 'string', 'max:50', Rule::unique('roles', 'RoleName')->ignore($role->id)],
            'Description'  => ['nullable', 'string', 'max:255'],
            'permissions'  => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
            'isActive'     => ['nullable', 'boolean'],
        ]);

        if (array_key_exists('isActive', $data)) {
            $data['isActive'] = (int)(bool)$data['isActive'];
        }

        DB::transaction(function () use ($role, $data) {
            $role->update([
                'RoleName'    => $data['RoleName'],
                'Description' => $data['Description'] ?? $role->Description,
                'isActive'    => $data['isActive'] ?? $role->isActive,
            ]);

            // sync الصلاحيات (حتى لو فاضي يفصل الكل)
            $sync = [];
            foreach ((array)($data['permissions'] ?? []) as $pid) {
                $sync[(int)$pid] = ['isActive' => true];
            }
            $role->permissions()->sync($sync);

            if (class_exists(\App\Http\Controllers\AuditTrailController::class)) {
                AuditTrailController::log('roles', $role->id, 'U', 'تحديث بيانات الدور: ' . $role->RoleName, Auth::id());
            }
        });

        $role->load(['permissions', 'users']);

        if ($request->ajax() || $request->wantsJson()) {
            return $this->jsonOk('تم حفظ التعديلات.', $role);
        }
        return back()->with('success', 'تم حفظ التعديلات.');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->count() > 0) {
            $msg = 'لا يمكن حذف الدور لأنه مرتبط بمستخدمين.';
            if (request()->ajax() || request()->wantsJson()) {
                return $this->jsonErr(['role' => [$msg]], 422);
            }
            return back()->with('error', $msg);
        }

        DB::transaction(function () use ($role) {
            if (class_exists(\App\Http\Controllers\AuditTrailController::class)) {
                AuditTrailController::log('roles', $role->id, 'D', 'حذف الدور: ' . $role->RoleName, Auth::id());
            }
            $role->permissions()->detach();
            $role->users()->detach();
            $role->delete();
        });

        if (request()->ajax() || request()->wantsJson()) {
            return $this->jsonOk('تم حذف الدور.');
        }
        return redirect()->route('roles.index')->with('success', 'تم حذف الدور.');
    }

    /* ======================= تفعيل / تعطيل ======================= */

    public function activate(Role $role)
    {
        $role->update(['isActive' => 1]);
        $role->refresh()->load(['permissions', 'users']);

        if (class_exists(\App\Http\Controllers\AuditTrailController::class)) {
            AuditTrailController::log('roles', $role->id, 'U', 'تفعيل الدور: ' . $role->RoleName, Auth::id());
        }

        return $this->jsonOk('تم تفعيل الدور.', $role);
    }

    public function deactivate(Role $role)
    {
        $role->update(['isActive' => 0]);
        $role->refresh()->load(['permissions', 'users']);

        if (class_exists(\App\Http\Controllers\AuditTrailController::class)) {
            AuditTrailController::log('roles', $role->id, 'U', 'تعطيل الدور: ' . $role->RoleName, Auth::id());
        }

        return $this->jsonOk('تم تعطيل الدور.', $role);
    }

    /* ======================= تحديث صلاحيات الدور (منفصل) ======================= */

    public function updatePermissions(Request $request, Role $role)
    {
        $data = $request->validate([
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        DB::transaction(function () use ($role, $data) {
            $sync = [];
            foreach ((array)($data['permissions'] ?? []) as $pid) {
                $sync[(int)$pid] = ['isActive' => true];
            }
            $role->permissions()->sync($sync);

            if (class_exists(\App\Http\Controllers\AuditTrailController::class)) {
                AuditTrailController::log('roles', $role->id, 'U', 'تحديث صلاحيات الدور: ' . $role->RoleName, Auth::id());
            }
        });

        $role->load(['permissions', 'users']);

        if ($request->ajax() || $request->wantsJson()) {
            return $this->jsonOk('تم تحديث الصلاحيات.', $role);
        }
        return back()->with('success', 'تم تحديث صلاحيات الدور بنجاح.');
    }

    /* ======================= مساعدات ======================= */

    protected function loadFormLookups(): array
    {
        $permissions = Permission::query()
            ->where('isActive', true)
            ->orderBy('PermissionName')
            ->get(['id', 'PermissionName', 'Description']); // ← أضف Description

        return [
            'permissions' => $permissions,
        ];
    }


    protected function rowHtml(Role $role): string
    {
        return view('roles._row', ['row' => $role])->render();
    }

    protected function jsonOk($message, $role = null)
    {
        return response()->json([
            'ok'       => true,
            'message'  => $message,
            'role'     => $role,
            'row_html' => $role ? $this->rowHtml($role) : null,
        ]);
    }

    protected function jsonErr($errors, $status = 422)
    {
        return response()->json([
            'ok'     => false,
            'errors' => $errors instanceof \Illuminate\Support\MessageBag ? $errors->toArray() : (array)$errors,
        ], $status);
    }
}
