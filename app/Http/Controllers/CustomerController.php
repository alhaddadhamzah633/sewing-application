<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\PartnerType;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * جلب ID نوع "customer" مرة واحدة في نفس الطلب
     */
    protected function customerTypeId(): int
    {
        static $id = null;

        if ($id !== null) {
            return $id;
        }

        $id = (int) PartnerType::where('code', 'customer')->value('id');

        if (!$id) {
            abort(500, "نوع الشريك (customer) غير موجود في جدول partner_types.");
        }

        return $id;
    }

    /**
     * استعلام جاهز للعملاء فقط
     */
    protected function customersQuery(bool $withTrashed = false)
    {
        $q = Partner::query()
            ->where('partner_type_id', $this->customerTypeId());

        if ($withTrashed) {
            $q->withTrashed();
        }

        return $q;
    }

    /**
     * عرض العملاء (من partners فقط + نوع customer)
     */
    public function index()
    {
        $customers = $this->customersQuery()
            ->orderBy('id', 'DESC')
            ->paginate(15);

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    /**
     * حفظ عميل جديد (Partner من نوع customer)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:30',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'active'  => 'required|boolean',
        ]);

        Partner::create([
            'partner_type_id' => $this->customerTypeId(),
            'name'            => $request->name,
            'phone'           => $request->phone,
            'email'           => $request->email,
            'address'         => $request->address,
            'active'          => $request->active,
        ]);

        return redirect()->route('customers.index')
            ->with('success', 'تم إضافة العميل بنجاح.');
    }

    /**
     * تعديل عميل
     */
    public function edit($id)
    {
        $customer = $this->customersQuery(true)->findOrFail($id);

        return view('customers.edit', compact('customer'));
    }

    /**
     * تحديث عميل
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:30',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'active'  => 'required|boolean',
        ]);

        $customer = $this->customersQuery(true)->findOrFail($id);

        $customer->update([
            'name'    => $request->name,
            'phone'   => $request->phone,
            'email'   => $request->email,
            'address' => $request->address,
            'active'  => $request->active,
        ]);

        return redirect()->route('customers.index')
            ->with('success', 'تم تحديث بيانات العميل.');
    }

    /**
     * حذف (Soft Delete)
     */
    public function destroy($id)
    {
        $customer = $this->customersQuery(true)->findOrFail($id);
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'تم حذف العميل.');
    }

    /**
     * استعادة (Restore)
     */
    public function restore($id)
    {
        $customer = $this->customersQuery(true)->onlyTrashed()->findOrFail($id);
        $customer->restore();

        return redirect()->route('customers.index')
            ->with('success', 'تم استعادة العميل.');
    }
}
