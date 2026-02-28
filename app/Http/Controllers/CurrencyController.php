<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    /**
     * عرض قائمة العملات
     */
    public function index()
    {
        $currencies = Currency::orderBy('id', 'DESC')->paginate(15);
        return view('currencies.index', compact('currencies'));
    }

    /**
     * صفحة إنشاء عملة جديدة
     */
    public function create()
    {
        return view('currencies.create');
    }

    /**
     * حفظ العملة الجديدة
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'code'       => 'required|string|max:10|unique:currencies,code',
            'symbol'     => 'nullable|string|max:10',
            'is_local'   => 'required|boolean',
            'is_default' => 'nullable|boolean',
            'active'     => 'nullable|boolean',
        ]);

        $data = [
            'name'       => $request->input('name'),
            'code'       => $request->input('code'),
            'symbol'     => $request->input('symbol'),
            'is_local'   => $request->boolean('is_local'),
            'is_default' => $request->boolean('is_default'),
            'active'     => $request->boolean('active'),
        ];

        // لو تم اختيار هذه العملة كعملة افتراضية
        if ($data['is_default']) {
            Currency::where('is_default', true)->update(['is_default' => false]);
        }

        Currency::create($data);

        return redirect()->route('currencies.index')
            ->with('success', 'تم إضافة العملة بنجاح.');
    }

    /**
     * صفحة تعديل عملة
     */
   public function edit(Currency $currency)
{
    // إذا كانت هذه العملة هي العملة الرئيسية
    $exchangeRates = [];

    if ($currency->is_default) {
        // أحضر كل العملات الأخرى وسعر صرفها
        $exchangeRates = Currency::where('id', '!=', $currency->id)
            ->with('exchangeRate')
            ->orderBy('name')
            ->get();
    }

    return view('currencies.edit', compact('currency', 'exchangeRates'));
}


    /**
     * تحديث العملة
     */
    public function update(Request $request, Currency $currency)
{
    $request->validate([
        'name'       => 'required|string|max:255',
        'code'       => 'required|string|max:10|unique:currencies,code,' . $currency->id,
        'symbol'     => 'nullable|string|max:10',
        'is_local'   => 'required|boolean',
        'is_default' => 'nullable|boolean',
        'active'     => 'nullable|boolean',
    ]);

    $data = [
        'name'       => $request->input('name'),
        'code'       => $request->input('code'),
        'symbol'     => $request->input('symbol'),
        'is_local'   => $request->boolean('is_local'),
        'is_default' => $request->boolean('is_default'),
        'active'     => $request->boolean('active'),
    ];

    // إذا تم تحديدها كعملة رئيسية
    if ($data['is_default']) {
        Currency::where('id', '!=', $currency->id)
            ->where('is_default', true)
            ->update(['is_default' => false]);
    }

    // تحديث بيانات العملة
    $currency->update($data);

    /**
     * حفظ أسعار الصرف إذا كانت العملة هي الرئيسية
     */
    if ($currency->is_default && $request->has('rates')) {
        foreach ($request->rates as $currency_id => $rate) {

            $rate = $rate ?: null; // تحويل القيمة الفارغة إلى null

            \App\Models\ExchangeRate::updateOrCreate(
                ['currency_id' => $currency_id],
                ['rate' => $rate]
            );
        }
    }

    return redirect()->route('currencies.index')
        ->with('success', 'تم تحديث بيانات العملة وأسعار الصرف بنجاح.');
}


    /**
     * حذف العملة (Soft Delete)
     */
    public function destroy(Currency $currency)
    {
        $currency->delete();

        return redirect()->route('currencies.index')
            ->with('success', 'تم حذف العملة.');
    }

    /**
     * استعادة عملة محذوفة
     */
    public function restore($id)
    {
        $currency = Currency::withTrashed()->findOrFail($id);
        $currency->restore();

        return redirect()->route('currencies.index')
            ->with('success', 'تم استعادة العملة.');
    }
}
