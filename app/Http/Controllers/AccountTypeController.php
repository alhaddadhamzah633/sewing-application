<?php

namespace App\Http\Controllers;

use App\Models\AccountType;
use Illuminate\Http\Request;

class AccountTypeController extends Controller
{
    /**
     * عرض قائمة أنواع الحسابات
     */
    public function index()
    {
        $accountTypes = AccountType::orderBy('id', 'DESC')->paginate(15);

        return view('account_types.index', compact('accountTypes'));
    }

    /**
     * صفحة إنشاء نوع حساب جديد
     */
    public function create()
    {
        return view('account_types.create');
    }

    /**
     * حفظ نوع الحساب الجديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'nature'      => 'required|in:debit,credit',
            'description' => 'nullable|string',
            'active'      => 'nullable|boolean',
        ]);

        $data = [
            'name'        => $request->input('name'),
            'nature'      => $request->input('nature'),
            'description' => $request->input('description'),
            'active'      => $request->boolean('active'),
        ];

        AccountType::create($data);

        return redirect()->route('account-types.index')
            ->with('success', 'تم إضافة نوع الحساب بنجاح.');
    }

    /**
     * صفحة تعديل نوع حساب
     */
    public function edit(AccountType $accountType)
    {
        return view('account_types.edit', compact('accountType'));
    }

    /**
     * تحديث نوع الحساب
     */
    public function update(Request $request, AccountType $accountType)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'nature'      => 'required|in:debit,credit',
            'description' => 'nullable|string',
            'active'      => 'nullable|boolean',
        ]);

        $data = [
            'name'        => $request->input('name'),
            'nature'      => $request->input('nature'),
            'description' => $request->input('description'),
            'active'      => $request->boolean('active'),
        ];

        $accountType->update($data);

        return redirect()->route('account-types.index')
            ->with('success', 'تم تحديث نوع الحساب بنجاح.');
    }

    /**
     * حذف نوع الحساب (Soft Delete)
     */
    public function destroy(AccountType $accountType)
    {
        $accountType->delete();

        return redirect()->route('account-types.index')
            ->with('success', 'تم حذف نوع الحساب.');
    }

    /**
     * استعادة نوع حساب محذوف
     */
    public function restore($id)
    {
        $accountType = AccountType::withTrashed()->findOrFail($id);
        $accountType->restore();

        return redirect()->route('account-types.index')
            ->with('success', 'تم استعادة نوع الحساب.');
    }
}
