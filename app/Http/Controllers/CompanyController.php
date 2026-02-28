<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Currency;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * وظيفة لرفع الشعار داخل:
     * public_html/sewing_app/public/company-logos
     */
    private function uploadCompanyLogo($file)
    {
        // المسار الصحيح داخل مشروع Laravel في الاستضافة
        $folder = base_path('public/company-logos');

        // لو المجلد مش موجود → أنشئه
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        // اسم الصورة
        $name = time() . '_' . $file->getClientOriginalName();

        // رفع الصورة داخل المجلد
        $file->move($folder, $name);

        return $name;
    }

    /**
     * عرض قائمة الشركات
     */
    public function index()
    {
        $companies = Company::with('currency')
            ->orderBy('id', 'DESC')
            ->paginate(15);

        return view('companies.index', compact('companies'));
    }

    /**
     * صفحة إنشاء شركة جديدة
     */
    public function create()
    {
        // جلب العملات المفعّلة لاختيار عملة افتراضية للشركة
        $currencies = Currency::where('active', true)
            ->orderBy('name')
            ->get();

        return view('companies.create', compact('currencies'));
    }

    /**
     * حفظ شركة جديدة
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'phone'       => 'nullable|string',
            'email'       => 'nullable|email',
            'logo'        => 'nullable|image|max:2048',
            'currency_id' => 'required|exists:currencies,id',
            'active'      => 'nullable|boolean',
        ]);

        // استثناء الشعار لأنه يعالج بشكل خاص
        $data = $request->except('logo');

        // ضبط القيمة المنطقية لحقل active (من checkbox مثلاً)
        $data['active'] = $request->boolean('active');

        // رفع الشعار إذا موجود
        if ($request->hasFile('logo')) {
            $data['logo'] = $this->uploadCompanyLogo($request->file('logo'));
        }

        Company::create($data);

        return redirect()->route('companies.index')
            ->with('success', 'تم إضافة الشركة بنجاح.');
    }

    /**
     * صفحة تعديل
     */
    public function edit(Company $company)
    {
        $currencies = Currency::where('active', true)
            ->orderBy('name')
            ->get();

        return view('companies.edit', compact('company', 'currencies'));
    }

    /**
     * تحديث البيانات
     */
    public function update(Request $request, Company $company)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'phone'       => 'nullable|string',
            'email'       => 'nullable|email',
            'logo'        => 'nullable|image|max:2048',
            'currency_id' => 'required|exists:currencies,id',
            'active'      => 'nullable|boolean',
        ]);

        $data = $request->except('logo');

        // ضبط القيمة المنطقية لحقل active
        $data['active'] = $request->boolean('active');

        // لو في صورة جديدة
        if ($request->hasFile('logo')) {

            // حذف القديمة إن وُجدت
            $old = base_path('public/company-logos/' . $company->logo);
            if ($company->logo && file_exists($old)) {
                @unlink($old);
            }

            // رفع الجديدة
            $data['logo'] = $this->uploadCompanyLogo($request->file('logo'));
        }

        $company->update($data);

        return redirect()->route('companies.index')
            ->with('success', 'تم تحديث بيانات الشركة بنجاح.');
    }

    /**
     * حذف شركة (Soft Delete)
     */
    public function destroy(Company $company)
    {
        $company->delete();

        return redirect()->route('companies.index')
            ->with('success', 'تم حذف الشركة.');
    }

    /**
     * استعادة شركة محذوفة
     */
    public function restore($id)
    {
        $company = Company::withTrashed()->findOrFail($id);
        $company->restore();

        return redirect()->route('companies.index')
            ->with('success', 'تم استعادة الشركة.');
    }
}
