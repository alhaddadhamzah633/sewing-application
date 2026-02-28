<?php

namespace App\Http\Controllers;

use App\Models\ExpenseType;
use App\Models\Account;
use Illuminate\Http\Request;

class ExpenseTypeController extends Controller
{
    public function index()
    {
        $types = ExpenseType::orderBy('id','DESC')->paginate(15);
        return view('expense-types.index', compact('types'));
    }

    public function create()
    {
        // جلب الحسابات الفرعية فقط
        $accounts = Account::where('is_active', 1)
                           ->where('is_leaf', 1)
                           ->get();

        return view('expense-types.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_ar'           => 'required|string|max:255',
            'name_en'           => 'nullable|string|max:255',
            'link_to_cuttings'  => 'boolean',
            'link_to_tailors'   => 'boolean',
            'link_to_employees' => 'boolean',
            'account_id'        => 'nullable|exists:accounts,id',
        ]);

        ExpenseType::create([
            'name_ar'           => $request->name_ar,
            'name_en'           => $request->name_en,
            'link_to_cuttings'  => $request->link_to_cuttings ? 1 : 0,
            'link_to_tailors'   => $request->link_to_tailors ? 1 : 0,
            'link_to_employees' => $request->link_to_employees ? 1 : 0,
            'active'            => 1,
            'account_id'        => $request->account_id,
        ]);

        return redirect()->route('expense-types.index')
            ->with('success','تم إضافة نوع المصروف بنجاح.');
    }

    public function edit(ExpenseType $expenseType)
    {
        // جلب الحسابات الفرعية فقط
        $accounts = Account::where('is_active', 1)
                           ->where('is_leaf', 1)
                           ->get();

        return view('expense-types.edit', compact('expenseType', 'accounts'));
    }

    public function update(Request $request, ExpenseType $expenseType)
    {
        $request->validate([
            'name_ar'           => 'required|string|max:255',
            'name_en'           => 'nullable|string|max:255',
            'link_to_cuttings'  => 'boolean',
            'link_to_tailors'   => 'boolean',
            'link_to_employees' => 'boolean',
            'account_id'        => 'nullable|exists:accounts,id',
        ]);

        $expenseType->update([
            'name_ar'           => $request->name_ar,
            'name_en'           => $request->name_en,
            'link_to_cuttings'  => $request->link_to_cuttings ? 1 : 0,
            'link_to_tailors'   => $request->link_to_tailors ? 1 : 0,
            'link_to_employees' => $request->link_to_employees ? 1 : 0,
            'active'            => $request->has('active') ? 1 : 0,
            'account_id'        => $request->account_id,
        ]);

        return redirect()->route('expense-types.index')
            ->with('success','تم تحديث نوع المصروف.');
    }

    public function destroy(ExpenseType $expenseType)
    {
        $expenseType->delete();

        return redirect()->route('expense-types.index')
            ->with('success','تم حذف نوع المصروف.');
    }

    public function restore($id)
    {
        $type = ExpenseType::withTrashed()->findOrFail($id);
        $type->restore();

        return redirect()->route('expense-types.index')
            ->with('success','تم استعادة نوع المصروف.');
    }
}
