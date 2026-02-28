<?php

namespace App\Http\Controllers;

use App\Models\EmbroideryType;
use Illuminate\Http\Request;

class EmbroideryTypeController extends Controller
{
    public function index()
    {
        $embroideryTypes = EmbroideryType::orderBy('id', 'DESC')->paginate(15);
        return view('embroidery-types.index', compact('embroideryTypes'));
    }

    public function create()
    {
        return view('embroidery-types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:255',
        ]);

        EmbroideryType::create($request->all());

        return redirect()->route('embroidery-types.index')
            ->with('success', 'تم إضافة نوع التطريز بنجاح.');
    }

    public function edit(EmbroideryType $embroideryType)
    {
        return view('embroidery-types.edit', compact('embroideryType'));
    }

    public function update(Request $request, EmbroideryType $embroideryType)
    {
        $request->validate([
            'type' => 'required|string|max:255',
        ]);

        $embroideryType->update($request->all());

        return redirect()->route('embroidery-types.index')
            ->with('success', 'تم تحديث بيانات نوع التطريز.');
    }

    public function destroy(EmbroideryType $embroideryType)
    {
        $embroideryType->delete();

        return redirect()->route('embroidery-types.index')
            ->with('success', 'تم حذف نوع التطريز.');
    }

    public function restore($id)
    {
        $embroideryType = EmbroideryType::withTrashed()->findOrFail($id);
        $embroideryType->restore();

        return redirect()->route('embroidery-types.index')
            ->with('success', 'تم استعادة نوع التطريز.');
    }
}
