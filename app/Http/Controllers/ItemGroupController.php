<?php

namespace App\Http\Controllers;

use App\Models\ItemGroup;
use App\Models\Account;
use Illuminate\Http\Request;

class ItemGroupController extends Controller
{
    public function index()
    {
        $groups = ItemGroup::orderBy('id', 'DESC')->paginate(20);
        return view('item-groups.index', compact('groups'));
    }

    public function create()
    {
        // جلب الحسابات الفرعية فقط
        $accounts = Account::where('is_active', 1)
                           ->where('is_leaf', 1)
                           ->get();

        return view('item-groups.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'active'        => 'nullable|boolean',
            'account_id'    => 'nullable|exists:accounts,id', // الحساب الفرعي المرتبط
        ]);

        ItemGroup::create([
            'name'       => $request->name,
            'active'     => $request->active ?? true,
            'account_id' => $request->account_id,
        ]);

        return redirect()->route('item-groups.index')
            ->with('success', 'تم إضافة المجموعة بنجاح');
    }

    public function edit(ItemGroup $itemGroup)
    {
        // جلب الحسابات الفرعية فقط
        $accounts = Account::where('is_active', 1)
                           ->where('is_leaf', 1)
                           ->get();

        return view('item-groups.edit', compact('itemGroup', 'accounts'));
    }

    public function update(Request $request, ItemGroup $itemGroup)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'active'        => 'nullable|boolean',
            'account_id'    => 'nullable|exists:accounts,id',
        ]);

        $itemGroup->update([
            'name'       => $request->name,
            'active'     => $request->active ?? false,
            'account_id' => $request->account_id,
        ]);

        return redirect()->route('item-groups.index')
            ->with('success', 'تم تحديث المجموعة بنجاح');
    }

    public function destroy(ItemGroup $itemGroup)
    {
        $itemGroup->delete();

        return redirect()->route('item-groups.index')
            ->with('success', 'تم حذف المجموعة');
    }

    public function restore($id)
    {
        $group = ItemGroup::withTrashed()->findOrFail($id);
        $group->restore();

        return redirect()->route('item-groups.index')
            ->with('success', 'تم استعادة المجموعة');
    }
}
