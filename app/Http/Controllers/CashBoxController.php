<?php

namespace App\Http\Controllers;

use App\Models\CashBox;
use App\Models\Account;
use Illuminate\Http\Request;

class CashBoxController extends Controller
{
    /**
     * عرض قائمة الصناديق
     */
    public function index()
    {
        $cashboxes = CashBox::orderBy('id', 'DESC')->paginate(15);
        return view('cashboxes.index', compact('cashboxes'));
    }

    /**
     * فورم إنشاء صندوق جديد
     */
    public function create()
{
    // جلب الحسابات الفعّالة فقط أو حسب ما تريد
   // $accounts = \App\Models\Account::orderBy('code')->get();
$accounts = Account::where('is_leaf', 1)->where('is_active', 1)->get();

    return view('cashboxes.create', compact('accounts'));
}

    /**
     * حفظ صندوق جديد
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'name'       => 'required|string|max:255',
    //         'name_en'    => 'nullable|string|max:255',
    //         'type'       => 'required|in:cash,bank,other',
    //         'is_default' => 'nullable|boolean',
    //         'active'     => 'nullable|boolean',
    //     ]);

    //     $data = $request->all();
    //     $data['is_default'] = $request->boolean('is_default');
    //     $data['active']     = $request->boolean('active');

    //     // إذا تم تعيين كافتراضي → إلغاء الافتراضي عن البقية
    //     if ($data['is_default']) {
    //         CashBox::where('is_default', true)->update(['is_default' => false]);
    //     }

    //     CashBox::create($data);

    //     return redirect()->route('cashboxes.index')
    //         ->with('success', 'تم إضافة الصندوق بنجاح.');
    // }
    public function store(Request $request)
{
    $request->validate([
        'name'       => 'required|string|max:255',
        'name_en'    => 'nullable|string|max:255',
        'type'       => 'required|in:cash,bank,other',
        'is_default' => 'nullable|boolean',
        'active'     => 'nullable|boolean',
    ]);

    $data = $request->all();
    $data['is_default'] = $request->boolean('is_default');
    $data['active']     = $request->boolean('active');

    if ($data['is_default']) {
        CashBox::where('is_default', true)->update(['is_default' => false]);
    }

    // إنشاء حساب محاسبي تلقائياً
    $account = \App\Models\Account::create([
        'name' => $data['name'],
        'code' => time(), // تحتاج طريقة أفضل للكود
        'account_type_id' => 1, // تحدد نوع الحساب المناسب
        'is_leaf' => true,
        'is_active' => true,
    ]);

    // ربط الحساب بالصندوق
    $data['account_id'] = $account->id;

    CashBox::create($data);

    return redirect()->route('cashboxes.index')
        ->with('success', 'تم إضافة الصندوق بنجاح.');
}


    /**
     * فورم تعديل صندوق
     */
   public function edit(CashBox $cashbox)
{
    //$accounts = \App\Models\Account::orderBy('code')->get();
$accounts = Account::where('is_leaf', 1)->where('is_active', 1)->get();

    return view('cashboxes.edit', compact('cashbox', 'accounts'));
}


public function update(Request $request, CashBox $cashbox)
{
    $request->validate([
        'name'       => 'required|string|max:255',
        'name_en'    => 'nullable|string|max:255',
        'type'       => 'required|in:cash,bank,other',
        'is_default' => 'nullable|boolean',
        'active'     => 'nullable|boolean',
        'account_id' => 'nullable|exists:accounts,id',
    ]);

    $data = $request->all();
    $data['is_default'] = $request->boolean('is_default');
    $data['active']     = $request->boolean('active');

    if ($data['is_default']) {
        CashBox::where('id', '!=', $cashbox->id)
            ->where('is_default', true)
            ->update(['is_default' => false]);
    }

    $cashbox->update($data);

    return redirect()->route('cashboxes.index')
        ->with('success', 'تم تحديث بيانات الصندوق بنجاح.');
}

    /**
     * تحديث بيانات الصندوق
     */
    // public function update(Request $request, CashBox $cashbox)
    // {
    //     $request->validate([
    //         'name'       => 'required|string|max:255',
    //         'name_en'    => 'nullable|string|max:255',
    //         'type'       => 'required|in:cash,bank,other',
    //         'is_default' => 'nullable|boolean',
    //         'active'     => 'nullable|boolean',
    //     ]);

    //     $data = $request->all();
    //     $data['is_default'] = $request->boolean('is_default');
    //     $data['active']     = $request->boolean('active');

    //     // إذا أصبح افتراضياً → إلغاء الافتراضي للبقية
    //     if ($data['is_default']) {
    //         CashBox::where('id', '!=', $cashbox->id)
    //             ->where('is_default', true)
    //             ->update(['is_default' => false]);
    //     }

    //     $cashbox->update($data);

    //     return redirect()->route('cashboxes.index')
    //         ->with('success', 'تم تحديث بيانات الصندوق بنجاح.');
    // }

    /**
     * حذف صندوق (SoftDelete)
     */
    public function destroy(CashBox $cashbox)
    {
        $cashbox->delete();

        return redirect()->route('cashboxes.index')
            ->with('success', 'تم حذف الصندوق.');
    }

    /**
     * استعادة صندوق محذوف
     */
    public function restore($id)
    {
        $cashbox = CashBox::withTrashed()->findOrFail($id);
        $cashbox->restore();

        return redirect()->route('cashboxes.index')
            ->with('success', 'تم استعادة الصندوق.');
    }
}
