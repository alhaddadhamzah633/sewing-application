<?php

namespace App\Http\Controllers\API;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

class CompanyController extends Controller
{
    public function show()
    {
        $company = Company::where('active', true)->first();

        if (!$company) {
            return response()->json([
                'success' => false,
                'message' => 'No active company found'
            ], 404);
        }

        $companyData = $company->toArray();

        if ($company->logo) {
            // الرابط مباشرة إلى public folder
            $companyData['logo_url'] = url('sewing_app/public/company-logos/' . $company->logo);
        }

        return response()->json([
            'success' => true,
            'data' => $companyData
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        Company::query()->update(['active' => false]);

        $logoName = null;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $logoName = Str::random(20) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('company-logos'), $logoName);
        }

        $company = Company::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'logo' => $logoName,
            'active' => true,
        ]);

        $companyData = $company->toArray();
        if ($company->logo) {
            $companyData['logo_url'] = url('sewing_app/public/company-logos/' . $company->logo);
        }

        return response()->json([
            'success' => true,
            'data' => $companyData
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $company = Company::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'sometimes|boolean',
        ]);

        $data = $request->only(['name', 'phone', 'email', 'address', 'active']);

        if ($request->hasFile('logo')) {
            // حذف القديم إذا موجود
            if ($company->logo && file_exists(public_path('company-logos/' . $company->logo))) {
                unlink(public_path('company-logos/' . $company->logo));
            }

            $file = $request->file('logo');
            $logoName = Str::random(20) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('company-logos'), $logoName);
            $data['logo'] = $logoName;
        }

        if ($request->has('active') && $request->active) {
            Company::where('id', '!=', $company->id)->update(['active' => false]);
        }

        $company->update($data);

        $companyData = $company->toArray();
        if ($company->logo) {
            $companyData['logo_url'] = url('sewing_app/public/company-logos/' . $company->logo);
        }

        return response()->json([
            'success' => true,
            'data' => $companyData
        ]);
    }
}
