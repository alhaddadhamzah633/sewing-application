<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * عرض قائمة المستخدمين مع الأدوار
     */
    public function index(Request $request)
    {
        $users = User::with('roles')
            ->orderBy('name')
            ->paginate(15);

        return view('users.index', compact('users'));
    }

    /**
     * نموذج إضافة مستخدم جديد
     */
    public function create()
    {
        $roles = Role::active()->orderBy('RoleName')->get();

        return view('users.create', [
            'user'          => new User(),
            'roles'         => $roles,
            'selectedRoles' => [],
        ]);
    }

    /**
     * حفظ مستخدم جديد + تعيين الأدوار
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'phone'    => ['required', 'string', 'max:20', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'active'   => ['nullable', 'boolean'],

            'roles'    => ['nullable', 'array'],
            'roles.*'  => ['integer', 'exists:roles,id'],
        ]);

        $user = new User();
        $user->name   = $data['name'];
        $user->email  = $data['email'] ?? null;
        $user->phone  = $data['phone'];
        $user->active = $request->boolean('active', true);

        // عندك في الـ casts: 'password' => 'hashed'
        // يكفي تمريرها نص عادي وسيتم تشفيرها تلقائياً
        $user->password = $data['password'];
        $user->save();

        // تعيين الأدوار (user_roles)
        $user->roles()->sync($data['roles'] ?? []);

        return redirect()
            ->route('users.index')
            ->with('success', 'تم إنشاء المستخدم وتعيين الأدوار بنجاح.');
    }

    /**
     * عرض تفاصيل مستخدم (اختياري)
     */
    public function show(User $user)
    {
        $user->load('roles');

        return view('users.show', compact('user'));
    }

    /**
     * نموذج تعديل مستخدم
     */
    public function edit(User $user)
    {
        $roles = Role::active()->orderBy('RoleName')->get();

        // جلب الأدوار الحالية للمستخدم كـ مصفوفة IDs
        $selectedRoles = $user->roles()->pluck('roles.id')->toArray();

        return view('users.edit', compact('user', 'roles', 'selectedRoles'));
    }

    /**
     * تحديث بيانات المستخدم + الأدوار
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone'    => [
                'required',
                'string',
                'max:20',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'active'   => ['nullable', 'boolean'],

            'roles'    => ['nullable', 'array'],
            'roles.*'  => ['integer', 'exists:roles,id'],
        ]);

        $user->name   = $data['name'];
        $user->email  = $data['email'] ?? null;
        $user->phone  = $data['phone'];
        $user->active = $request->boolean('active', true);

        // تعديل كلمة المرور فقط إذا تم إدخالها
        if (!empty($data['password'])) {
            $user->password = $data['password']; // سيتم تشفيرها من الـ cast
        }

        $user->save();

        // تحديث الأدوار
        $user->roles()->sync($data['roles'] ?? []);

        return redirect()
            ->route('users.index')
            ->with('success', 'تم تحديث المستخدم والأدوار بنجاح.');
    }

    /**
     * حذف (soft delete) مستخدم
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'تم حذف المستخدم بنجاح.');
    }
}
