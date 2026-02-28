<?php

namespace App\Http\Controllers;

use App\Models\DetailType;
use Illuminate\Http\Request;

class DetailTypeController extends Controller
{
    public function index()
    {
        $detailTypes = DetailType::orderBy('id', 'DESC')->paginate(15);
        return view('detail-types.index', compact('detailTypes'));
    }

    public function create()
    {
        return view('detail-types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        DetailType::create($request->all());

        return redirect()->route('detail-types.index')
            ->with('success','تم إضافة نوع التفصيل بنجاح.');
    }

    public function edit(DetailType $detailType)
    {
        return view('detail-types.edit', compact('detailType'));
    }

    public function update(Request $request, DetailType $detailType)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $detailType->update($request->all());

        return redirect()->route('detail-types.index')
            ->with('success','تم تحديث بيانات نوع التفصيل.');
    }

    public function destroy(DetailType $detailType)
    {
        $detailType->delete();
        return redirect()->route('detail-types.index')
            ->with('success','تم حذف نوع التفصيل.');
    }

    public function restore($id)
    {
        $detailType = DetailType::withTrashed()->findOrFail($id);
        $detailType->restore();

        return redirect()->route('detail-types.index')
            ->with('success','تم استعادة نوع التفصيل.');
    }
}
