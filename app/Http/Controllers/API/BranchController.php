<?php

namespace App\Http\Controllers\API;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

class BranchController extends Controller
{
   public function index()
{
    $branches = Branch::where('active', true)->get();


    return response()->json([
        'success' => true,
        'data' => $branches
    ]);
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_number' => 'required|string|unique:branches',
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'address_ar' => 'required|string',
            'address_en' => 'required|string',
            'tax_number' => 'nullable|string',
            'phone_1' => 'required|string|max:20',
            'phone_2' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'manager_phone' => 'nullable|string|max:20',
            'commercial_registration_number' => 'nullable|string',
            'production_supervisor_phone' => 'nullable|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'boolean'
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            // الاسم يولد عشوائيًا فقط، بدون أي بادئة
            $logoName = Str::random(20) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('branch-logos'), $logoName);
            $validated['logo'] = $logoName;
        }

        $branch = Branch::create($validated);

        $branchData = $branch->toArray();
        if ($branch->logo) {
            $branchData['logo_url'] = url('sewing_app/public/branch-logos/' . $branch->logo);
        }

        return response()->json([
            'success' => true,
            'data' => $branchData
        ], 201);
    }

    public function show(Branch $branch)
    {
        $branchData = $branch->toArray();
        if ($branch->logo) {
            $branchData['logo_url'] = url('sewing_app/public/branch-logos/' . $branch->logo);
        }

        return response()->json([
            'success' => true,
            'data' => $branchData
        ]);
    }

    public function update(Request $request, $id)
    {
        $branch = Branch::findOrFail($id);

        $validated = $request->validate([
            'branch_number' => 'sometimes|required|string|unique:branches,branch_number,' . $branch->id,
            'name_ar' => 'sometimes|required|string|max:255',
            'name_en' => 'sometimes|required|string|max:255',
            'address_ar' => 'sometimes|required|string',
            'address_en' => 'sometimes|required|string',
            'tax_number' => 'nullable|string',
            'phone_1' => 'sometimes|required|string|max:20',
            'phone_2' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'manager_phone' => 'nullable|string|max:20',
            'commercial_registration_number' => 'nullable|string',
            'production_supervisor_phone' => 'nullable|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'boolean'
        ]);

        if ($request->hasFile('logo')) {
            if ($branch->logo && file_exists(public_path('branch-logos/' . $branch->logo))) {
                unlink(public_path('branch-logos/' . $branch->logo));
            }

            $file = $request->file('logo');
            $logoName = Str::random(20) . '.' . $file->getClientOriginalExtension(); // عشوائي فقط
            $file->move(public_path('branch-logos'), $logoName);
            $validated['logo'] = $logoName;
        }

        $branch->update($validated);

        $branchData = $branch->toArray();
        if ($branch->logo) {
            $branchData['logo_url'] = url('sewing_app/public/branch-logos/' . $branch->logo);
        }

        return response()->json([
            'success' => true,
            'data' => $branchData
        ]);
    }

    public function destroy(Branch $branch)
    {
        if ($branch->logo && file_exists(public_path('branch-logos/' . $branch->logo))) {
            unlink(public_path('branch-logos/' . $branch->logo));
        }

        $branch->delete();

        return response()->noContent();
    }
}
