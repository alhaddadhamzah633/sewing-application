<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::orderBy('id','DESC')->paginate(20);
        return view('payment-methods.index', compact('methods'));
    }

    public function create()
    {
        return view('payment-methods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'type'    => 'nullable|string|max:255',
            'active'  => 'nullable|boolean',
        ]);

        PaymentMethod::create([
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en,
            'type'    => $request->type,
            'active'  => $request->active ?? true,
        ]);

        return redirect()->route('payment-methods.index')
            ->with('success', 'تم إضافة طريقة الدفع بنجاح.');
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        return view('payment-methods.edit', compact('paymentMethod'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'type'    => 'nullable|string|max:255',
            'active'  => 'nullable|boolean',
        ]);

        $paymentMethod->update([
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en,
            'type'    => $request->type,
            'active'  => $request->active ?? false,
        ]);

        return redirect()->route('payment-methods.index')
            ->with('success', 'تم تحديث البيانات بنجاح.');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        $paymentMethod->delete();

        return redirect()->route('payment-methods.index')
            ->with('success', 'تم حذف طريقة الدفع.');
    }

    public function restore($id)
    {
        $method = PaymentMethod::withTrashed()->findOrFail($id);
        $method->restore();

        return redirect()->route('payment-methods.index')
            ->with('success', 'تم استعادة طريقة الدفع.');
    }
}
