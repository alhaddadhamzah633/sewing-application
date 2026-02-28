<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MeasurementEncoding;
use Illuminate\Http\Request;

class MeasurementEncodingController extends Controller
{
    public function index()
    {
        return MeasurementEncoding::orderBy('order')->where('active', true)->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'integer',
            'active' => 'boolean'
        ]);

        return MeasurementEncoding::create($validated);
    }

    public function show(MeasurementEncoding $measurementEncoding)
    {
        return $measurementEncoding;
    }

    public function update(Request $request, MeasurementEncoding $measurementEncoding)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'integer',
            'active' => 'boolean'
        ]);

        $measurementEncoding->update($validated);
        return $measurementEncoding;
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'encodings' => 'required|array',
            'encodings.*.id' => 'required|exists:measurement_encodings,id',
            'encodings.*.order' => 'required|integer'
        ]);

        foreach ($request->encodings as $encoding) {
            MeasurementEncoding::where('id', $encoding['id'])
                ->update(['order' => $encoding['order']]);
        }

        return response()->json(['message' => 'Order updated successfully']);
    }

    public function destroy(MeasurementEncoding $measurementEncoding)
    {
        $measurementEncoding->delete();
        return response()->noContent();
    }
}