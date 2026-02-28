<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\PartnerType;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * جلب ID نوع "employee"
     */
    protected function employeeTypeId(): int
    {
        static $id = null;

        if ($id !== null) {
            return $id;
        }

        $id = (int) PartnerType::where('code', 'employee')->value('id');

        if (!$id) {
            abort(500, "نوع الشريك (employee) غير موجود في جدول partner_types.");
        }

        return $id;
    }

    /**
     * استعلام الموظفين فقط
     */
    protected function employeesQuery(bool $withTrashed = false)
    {
        $q = Partner::query()
            ->where('partner_type_id', $this->employeeTypeId());

        if ($withTrashed) {
            $q->withTrashed();
        }

        return $q;
    }

    public function index()
    {
        $employees = $this->employeesQuery()
            ->orderBy('id', 'DESC')
            ->paginate(15);

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:30',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            // إذا عندك active في الفورم:
            'active'  => 'sometimes|boolean',
        ]);

        Partner::create([
            'partner_type_id' => $this->employeeTypeId(),
            'name'            => $validated['name'],
            'phone'           => $validated['phone']   ?? null,
            'email'           => $validated['email']   ?? null,
            'address'         => $validated['address'] ?? null,
            'active'          => $validated['active']  ?? true,
        ]);

        return redirect()->route('employees.index')
            ->with('success','تم إضافة الموظف بنجاح.');
    }

    public function edit($id)
    {
        $employee = $this->employeesQuery(true)->findOrFail($id);

        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:30',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'active'  => 'sometimes|boolean',
        ]);

        $employee = $this->employeesQuery(true)->findOrFail($id);

        $employee->update([
            'name'    => $validated['name'],
            'phone'   => $validated['phone']   ?? null,
            'email'   => $validated['email']   ?? null,
            'address' => $validated['address'] ?? null,
            'active'  => $validated['active']  ?? $employee->active,
        ]);

        return redirect()->route('employees.index')
            ->with('success','تم تحديث بيانات الموظف.');
    }

    public function destroy($id)
    {
        $employee = $this->employeesQuery(true)->findOrFail($id);
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success','تم حذف الموظف.');
    }

    public function restore($id)
    {
        $employee = $this->employeesQuery(true)->onlyTrashed()->findOrFail($id);
        $employee->restore();

        return redirect()->route('employees.index')
            ->with('success','تم استعادة الموظف.');
    }
}
