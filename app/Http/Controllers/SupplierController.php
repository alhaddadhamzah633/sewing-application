<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\PartnerType;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * جلب ID نوع "supplier"
     */
    protected function supplierTypeId(): int
    {
        static $id = null;

        if ($id !== null) {
            return $id;
        }

        $id = (int) PartnerType::where('code', 'supplier')->value('id');

        if (!$id) {
            abort(500, "نوع الشريك (supplier) غير موجود في جدول partner_types.");
        }

        return $id;
    }

    /**
     * استعلام الموردين فقط
     */
    protected function suppliersQuery(bool $withTrashed = false)
    {
        $q = Partner::query()
            ->where('partner_type_id', $this->supplierTypeId());

        if ($withTrashed) {
            $q->withTrashed();
        }

        return $q;
    }

    public function index()
    {
        $suppliers = $this->suppliersQuery()
            ->orderBy('id', 'DESC')
            ->paginate(20);

        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'address'    => 'nullable|string|max:255',
            'mobile'     => 'nullable|string|max:20',
            'phone'      => 'nullable|string|max:20',
            'tax_number' => 'nullable|string|max:50',
            'active'     => 'sometimes|boolean',
        ]);

        Partner::create([
            'partner_type_id' => $this->supplierTypeId(),
            'name'            => $validated['name'],
            'address'         => $validated['address']    ?? null,
            'mobile'          => $validated['mobile']     ?? null,
            'phone'           => $validated['phone']      ?? null,
            'tax_number'      => $validated['tax_number'] ?? null,
            'active'          => $validated['active']     ?? true,
        ]);

        return redirect()->route('suppliers.index')
            ->with('success', 'تم إضافة المورد بنجاح.');
    }

    public function edit($id)
    {
        $supplier = $this->suppliersQuery(true)->findOrFail($id);

        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'address'    => 'nullable|string|max:255',
            'mobile'     => 'nullable|string|max:20',
            'phone'      => 'nullable|string|max:20',
            'tax_number' => 'nullable|string|max:50',
            'active'     => 'sometimes|boolean',
        ]);

        $supplier = $this->suppliersQuery(true)->findOrFail($id);

        $supplier->update([
            'name'       => $validated['name'],
            'address'    => $validated['address']    ?? null,
            'mobile'     => $validated['mobile']     ?? null,
            'phone'      => $validated['phone']      ?? null,
            'tax_number' => $validated['tax_number'] ?? null,
            // إذا لم يرسل active نخليه كما هو (أفضل من تحويله false تلقائيًا)
            'active'     => array_key_exists('active', $validated) ? $validated['active'] : $supplier->active,
        ]);

        return redirect()->route('suppliers.index')
            ->with('success', 'تم تحديث بيانات المورد.');
    }

    public function destroy($id)
    {
        $supplier = $this->suppliersQuery(true)->findOrFail($id);
        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'تم حذف المورد.');
    }

    public function restore($id)
    {
        $supplier = $this->suppliersQuery(true)->onlyTrashed()->findOrFail($id);
        $supplier->restore();

        return redirect()->route('suppliers.index')
            ->with('success', 'تم استعادة المورد.');
    }
}
