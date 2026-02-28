<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RolePermissionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('q');

        $roles = Role::active()->with(['permissions'])->orderBy('RoleName')->get();

        // جلب كل الصلاحيات + تجميعها حسب الموديول
        $permissions = Permission::active()
            ->search($search)
            ->orderBy('PermissionName')
            ->get()
            ->groupBy(function ($p) {
                return explode('.', $p->PermissionName)[0]; // module
            });

        return view('rbac.matrix', compact('roles', 'permissions', 'search'));
    }

    public function update(Request $request)
    {
        // expected payload: ['matrix' => ['{RoleID}' => ['{PermissionID}' => true/false]]]
        $matrix = $request->input('matrix', []);

        DB::transaction(function () use ($matrix) {
            foreach ($matrix as $roleId => $perms) {
                $role = Role::findOrFail($roleId);

                // نبني مصفوفة sync مع قيم pivot: ['PermissionID' => ['isActive' => 1]]
                $syncData = [];
                foreach ($perms as $permissionId => $isActive) {
                    if ($isActive) {
                        $syncData[$permissionId] = ['isActive' => true];
                    }
                }
                // لا تستخدم sync بدون شروط إن كنت تريد الحفاظ على باقي الصلاحيات غير المعروضة
                $role->permissions()->sync($syncData); // يحذف التي لم تُرسل ويضيف/يحدّث الموجودة
            }
        });

        return back()->with('success', 'تم تحديث صلاحيات الأدوار بنجاح');
    }
}
