<?php

namespace App\Http\Controllers;

use App\Models\Model_Type;
use Illuminate\Http\Request;

class ModelTypeController extends Controller
{
    public function index()
    {
        $models = Model_Type::orderBy('id','DESC')->paginate(20);
        return view('model-types.index', compact('models'));
    }

    public function create()
    {
        return view('model-types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'active' => 'nullable|boolean'
        ]);

        Model_Type::create([
            'name'   => $request->name,
            'active' => $request->active ?? true,
        ]);

        return redirect()->route('model-types.index')
            ->with('success','تم إضافة النموذج بنجاح');
    }

    public function edit(Model_Type $modelType)
    {
        return view('model-types.edit', compact('modelType'));
    }

    public function update(Request $request, Model_Type $modelType)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'active' => 'nullable|boolean'
        ]);

        $modelType->update([
            'name'   => $request->name,
            'active' => $request->active ?? false,
        ]);

        return redirect()->route('model-types.index')
            ->with('success','تم تحديث بيانات النموذج');
    }

    public function destroy(Model_Type $modelType)
    {
        $modelType->delete();

        return redirect()->route('model-types.index')
            ->with('success','تم حذف النموذج');
    }

    public function restore($id)
    {
        $m = Model_Type::withTrashed()->findOrFail($id);
        $m->restore();

        return redirect()->route('model-types.index')
            ->with('success','تم استعادة النموذج');
    }
}
