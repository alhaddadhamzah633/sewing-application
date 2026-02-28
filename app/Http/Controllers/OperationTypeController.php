<?php

namespace App\Http\Controllers;

use App\Models\OperationType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OperationTypeController extends Controller
{
    // عرض القائمة
    public function index()
    {
        $types = OperationType::orderBy('id', 'desc')->paginate(20);
        return view('operation-types.index', compact('types'));
    }

    // عرض صفحة الإنشاء
    public function create()
    {
        return view('operation-types.create');
    }

    // تخزين سجل جديد
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'model_name' => 'required|string|max:255',
            'description'=> 'nullable|string',
        ]);

        OperationType::create([
            'name'        => $request->name,
            'model_name'  => $request->model_name,
            'description' => $request->description,
            'active'      => $request->has('active'),
            'created_by'  => Auth::id(),
        ]);

        return redirect()->route('operation-types.index')
            ->with('success', 'تمت إضافة نوع العملية بنجاح');
    }

    // صفحة التعديل
    public function edit(OperationType $operationType)
    {
        return view('operation-types.edit', compact('operationType'));
    }

    // تحديث
    public function update(Request $request, OperationType $operationType)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'model_name' => 'required|string|max:255',
            'description'=> 'nullable|string',
        ]);

        $operationType->update([
            'name'        => $request->name,
            'model_name'  => $request->model_name,
            'description' => $request->description,
            'active'      => $request->has('active'),
            'updated_by'  => Auth::id(),
        ]);

        return redirect()->route('operation-types.index')
            ->with('success', 'تم تحديث نوع العملية بنجاح');
    }

    // حذف
    public function destroy(OperationType $operationType)
    {
        $operationType->delete();

        return redirect()->route('operation-types.index')
            ->with('success', 'تم حذف نوع العملية');
    }
}
