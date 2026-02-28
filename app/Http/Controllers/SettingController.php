<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Account;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // عندك سجل واحد فقط - نضمن وجوده
        $setting = Setting::firstOrCreate([]);

        // جلب الحسابات الفرعية فقط (Leaf)
        $accounts = Account::query()
            ->where('is_leaf', 1)
            ->where('is_active', 1)
            ->orderBy('code')
            ->get();

        return view('settings.index', compact('setting', 'accounts'));
    }

    public function update(Request $request)
    {
        $setting = Setting::firstOrCreate([]);

        $request->validate([
            // الحسابات القديمة
            'customer_account_id' => 'nullable|exists:accounts,id',
            'supplier_account_id' => 'nullable|exists:accounts,id',
            'employee_account_id' => 'nullable|exists:accounts,id',
            'tailor_account_id'   => 'nullable|exists:accounts,id',
            'cutter_account_id'   => 'nullable|exists:accounts,id',

            // إعدادات عامة
            'default_currency' => 'nullable|string|max:10',
            'vat_percent'      => 'nullable|numeric|min:0|max:100',

            // ✅ حسابات قيد فاتورة البيع
            'sales_revenue_account_id'  => 'nullable|exists:accounts,id',
            'vat_output_account_id'     => 'nullable|exists:accounts,id',
            'inventory_account_id'      => 'nullable|exists:accounts,id',
            'cogs_account_id'           => 'nullable|exists:accounts,id',
            'sales_discount_account_id' => 'nullable|exists:accounts,id',

            // ✅ خيارات
            'allow_zero_cogs'        => 'nullable|boolean',
            'sales_invoice_link_mode'=> 'required|in:poly,hybrid',
        ]);

        $data = $request->only([
            // القديمة
            'customer_account_id',
            'supplier_account_id',
            'employee_account_id',
            'tailor_account_id',
            'cutter_account_id',

            // العامة
            'default_currency',
            'vat_percent',

            // الجديدة
            'sales_revenue_account_id',
            'vat_output_account_id',
            'inventory_account_id',
            'cogs_account_id',
            'sales_discount_account_id',

            // link mode
            'sales_invoice_link_mode',
        ]);

        // checkbox مضبوط
        $data['allow_zero_cogs'] = $request->boolean('allow_zero_cogs');

        $setting->update($data);

        return back()->with('success', 'تم حفظ إعدادات الحسابات والقيود بنجاح');
    }
}
