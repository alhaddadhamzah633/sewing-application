<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\LengthEncoding;
use Illuminate\Http\Request;

class LengthEncodingController extends Controller
{
    public function index()
    {
        return LengthEncoding::with('detailType')
           
            ->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'detail_type_id' => 'required|exists:detail_types,id',
            'from_length' => 'required|numeric|min:0',
            'to_length' => 'required|numeric|gt:from_length',
            'single_width_fabric_consumption' => 'required|numeric|min:0',
            'double_width_fabric_consumption' => 'required|numeric|min:0',
        ]);

        // Check for overlapping ranges for the same detail type
        $overlapping = LengthEncoding::where('detail_type_id', $validated['detail_type_id'])
            ->where(function($query) use ($validated) {
                $query->whereBetween('from_length', [$validated['from_length'], $validated['to_length']])
                      ->orWhereBetween('to_length', [$validated['from_length'], $validated['to_length']])
                      ->orWhere(function($query) use ($validated) {
                          $query->where('from_length', '<=', $validated['from_length'])
                                ->where('to_length', '>=', $validated['to_length']);
                      });
            })
            ->exists();

        if ($overlapping) {
            return response()->json([
                'success' => false,
                'message' => 'يوجد تداخل في نطاقات الأطوال لنفس نوع التفصيل'
            ], 422);
        }

        $encoding = LengthEncoding::create($validated);

        return response()->json([
            'success' => true,
            'data' => $encoding->load('detailType')
        ], 201);
    }

    public function show(LengthEncoding $lengthEncoding)
    {
        return response()->json([
            'success' => true,
            'data' => $lengthEncoding->load('detailType')
        ]);
    }

    public function update(Request $request, LengthEncoding $lengthEncoding)
    {
        $validated = $request->validate([
            'detail_type_id' => 'sometimes|required|exists:detail_types,id',
            'from_length' => 'sometimes|required|numeric|min:0',
            'to_length' => 'sometimes|required|numeric|gt:from_length',
            'single_width_fabric_consumption' => 'sometimes|required|numeric|min:0',
            'double_width_fabric_consumption' => 'sometimes|required|numeric|min:0',
        ]);

        // Check for overlapping ranges for the same detail type (excluding current record)
        if ($request->has('from_length') || $request->has('to_length') || $request->has('detail_type_id')) {
            $overlapping = LengthEncoding::where('detail_type_id', $validated['detail_type_id'] ?? $lengthEncoding->detail_type_id)
                ->where('id', '!=', $lengthEncoding->id)
                ->where(function($query) use ($validated, $lengthEncoding) {
                    $from = $validated['from_length'] ?? $lengthEncoding->from_length;
                    $to = $validated['to_length'] ?? $lengthEncoding->to_length;
                    
                    $query->whereBetween('from_length', [$from, $to])
                          ->orWhereBetween('to_length', [$from, $to])
                          ->orWhere(function($query) use ($from, $to) {
                              $query->where('from_length', '<=', $from)
                                    ->where('to_length', '>=', $to);
                          });
                })
                ->exists();

            if ($overlapping) {
                return response()->json([
                    'success' => false,
                    'message' => 'يوجد تداخل في نطاقات الأطوال لنفس نوع التفصيل'
                ], 422);
            }
        }

        $lengthEncoding->update($validated);

        return response()->json([
            'success' => true,
            'data' => $lengthEncoding->load('detailType')
        ]);
    }

    public function destroy(LengthEncoding $lengthEncoding)
    {
        $lengthEncoding->delete();
        return response()->noContent();
    }

    public function getByDetailType($detailTypeId)
    {
        $encodings = LengthEncoding::where('detail_type_id', $detailTypeId)
            ->orderBy('from_length')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $encodings
        ]);
    }
}