<?php

namespace App\Http\Controllers;

use App\Models\LengthEncoding;
use App\Models\DetailType;
use Illuminate\Http\Request;

class LengthEncodingController extends Controller
{
    public function index()
    {
        $encodings = LengthEncoding::with('detailType')
            ->orderBy('id', 'DESC')
            ->paginate(20);

        return view('length-encodings.index', compact('encodings'));
    }

    public function create()
    {
        $types = DetailType::where('active', true)->get();
        return view('length-encodings.create', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'detail_type_id' => 'required|exists:detail_types,id',
            'from_length' => 'required|numeric',
            'to_length' => 'required|numeric',
            'single_width_fabric_consumption' => 'required|numeric',
            'double_width_fabric_consumption' => 'required|numeric'
        ]);

        LengthEncoding::create($request->all());

        return redirect()->route('length-encodings.index')
            ->with('success', 'تم إضافة الترميز بنجاح');
    }

    public function edit(LengthEncoding $lengthEncoding)
    {
        $types = DetailType::where('active', true)->get();
        return view('length-encodings.edit', compact('lengthEncoding', 'types'));
    }

    public function update(Request $request, LengthEncoding $lengthEncoding)
    {
        $request->validate([
            'detail_type_id' => 'required|exists:detail_types,id',
            'from_length' => 'required|numeric',
            'to_length' => 'required|numeric',
            'single_width_fabric_consumption' => 'required|numeric',
            'double_width_fabric_consumption' => 'required|numeric'
        ]);

        $lengthEncoding->update($request->all());

        return redirect()->route('length-encodings.index')
            ->with('success', 'تم تحديث الترميز بنجاح');
    }

    public function destroy(LengthEncoding $lengthEncoding)
    {
        $lengthEncoding->delete();

        return redirect()->route('length-encodings.index')
            ->with('success', 'تم حذف الترميز');
    }

    public function restore($id)
    {
        $encoding = LengthEncoding::withTrashed()->findOrFail($id);
        $encoding->restore();

        return redirect()->route('length-encodings.index')
            ->with('success', 'تم استعادة الترميز');
    }
}
