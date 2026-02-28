<?php

namespace App\Http\Controllers;

use App\Models\MeasurementEncoding;
use Illuminate\Http\Request;

class MeasurementEncodingController extends Controller
{
    public function index()
    {
        $encodings = MeasurementEncoding::orderBy('order')->paginate(20);
        return view('measurement-encodings.index', compact('encodings'));
    }

    public function create()
    {
        return view('measurement-encodings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'order'       => 'nullable|numeric',
            'active'      => 'nullable|boolean'
        ]);

        MeasurementEncoding::create([
            'name'        => $request->name,
            'description' => $request->description,
            'order'       => $request->order ?? 0,
            'active'      => $request->active ?? true,
        ]);

        return redirect()->route('measurement-encodings.index')
            ->with('success', 'تم إضافة البند بنجاح');
    }

    public function edit(MeasurementEncoding $measurementEncoding)
    {
        return view('measurement-encodings.edit', compact('measurementEncoding'));
    }

    public function update(Request $request, MeasurementEncoding $measurementEncoding)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'order'       => 'nullable|numeric',
            'active'      => 'nullable|boolean'
        ]);

        $measurementEncoding->update([
            'name'        => $request->name,
            'description' => $request->description,
            'order'       => $request->order,
            'active'      => $request->active ?? false,
        ]);

        return redirect()->route('measurement-encodings.index')
            ->with('success', 'تم تحديث البند بنجاح');
    }

    public function destroy(MeasurementEncoding $measurementEncoding)
    {
        $measurementEncoding->delete();

        return redirect()->route('measurement-encodings.index')
            ->with('success', 'تم حذف البند');
    }

    public function restore($id)
    {
        $encoding = MeasurementEncoding::withTrashed()->findOrFail($id);
        $encoding->restore();

        return redirect()->route('measurement-encodings.index')
            ->with('success', 'تم استعادة البند');
    }
}
