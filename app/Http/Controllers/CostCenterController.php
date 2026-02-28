<?php

namespace App\Http\Controllers;

use App\Models\CostCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CostCenterController extends Controller
{
    // عرض كافة المراكز
    public function index()
    {
        $centers = CostCenter::with('parent')->orderBy('id', 'desc')->paginate(20);
        return view('cost-centers.index', compact('centers'));
    }

    // صفحة إضافة
    public function create()
    {
        // لإتاحة اختيار مركز أب
        $parents = CostCenter::whereNull('parent_id')->get();
        return view('cost-centers.create', compact('parents'));
    }

    // تخزين
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'code'       => 'required|string|max:50|unique:cost_centers,code',
            'description'=> 'nullable|string',
            'parent_id'  => 'nullable|exists:cost_centers,id',
        ]);

        CostCenter::create([
            'name'        => $request->name,
            'code'        => $request->code,
            'description' => $request->description,
            'parent_id'   => $request->parent_id,
            'active'      => $request->has('active'),
            'created_by'  => Auth::id(),
        ]);

        return redirect()->route('cost-centers.index')
            ->with('success', 'تمت إضافة مركز تكلفة بنجاح');
    }

    // صفحة تعديل
    public function edit(CostCenter $costCenter)
    {
        $parents = CostCenter::whereNull('parent_id')->where('id', '!=', $costCenter->id)->get();
        return view('cost-centers.edit', compact('costCenter', 'parents'));
    }

    // تحديث
    public function update(Request $request, CostCenter $costCenter)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'code'       => 'required|string|max:50|unique:cost_centers,code,' . $costCenter->id,
            'description'=> 'nullable|string',
            'parent_id'  => 'nullable|exists:cost_centers,id',
        ]);

        $costCenter->update([
            'name'        => $request->name,
            'code'        => $request->code,
            'description' => $request->description,
            'parent_id'   => $request->parent_id,
            'active'      => $request->has('active'),
            'updated_by'  => Auth::id(),
        ]);

        return redirect()->route('cost-centers.index')
            ->with('success', 'تم تحديث مركز التكلفة بنجاح');
    }

    // حذف
    public function destroy(CostCenter $costCenter)
    {
        $costCenter->delete();

        return redirect()->route('cost-centers.index')
            ->with('success', 'تم حذف مركز التكلفة');
    }
}
