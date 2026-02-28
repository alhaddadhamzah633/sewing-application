<?php

namespace App\Http\Controllers;

use App\Models\FiscalYear;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FiscalYearController extends Controller
{
    public function index()
    {
        $query = FiscalYear::query();

        // إذا عندك علاقة company في الموديل سيعمل with
        if (method_exists(FiscalYear::class, 'company')) {
            $query->with('company');
        }

        $fiscalYears = $query
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->paginate(20);

        return view('fiscal_years.index', compact('fiscalYears'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get(['id', 'name']);

        return view('fiscal_years.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_id'  => ['nullable', 'exists:companies,id'],
            'name'        => ['required', 'string', 'max:255'],
            'start_date'  => ['required', 'date'],
            'end_date'    => ['required', 'date', 'after_or_equal:start_date'],
            'is_active'   => ['nullable', 'boolean'],
            'is_closed'   => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        $data['is_closed'] = (bool) ($data['is_closed'] ?? false);

        // لو السنة مقفلة لا يمكن تكون نشطة
        if ($data['is_closed']) {
            $data['is_active'] = false;
        }

        DB::transaction(function () use ($data) {
            // إذا تم تفعيل سنة => عطّل باقي السنوات لنفس الشركة
            if ($data['is_active']) {
                FiscalYear::where('company_id', $data['company_id'] ?? null)
                    ->update(['is_active' => false]);
            }

            FiscalYear::create($data);
        });

        return redirect()->route('fiscal-years.index')
            ->with('success', 'تم إنشاء السنة المالية بنجاح.');
    }

    public function edit(FiscalYear $fiscalYear)
    {
        $companies = Company::orderBy('name')->get(['id', 'name']);

        return view('fiscal_years.edit', compact('fiscalYear', 'companies'));
    }

    public function update(Request $request, FiscalYear $fiscalYear)
    {
        $data = $request->validate([
            'company_id'  => ['nullable', 'exists:companies,id'],
            'name'        => ['required', 'string', 'max:255'],
            'start_date'  => ['required', 'date'],
            'end_date'    => ['required', 'date', 'after_or_equal:start_date'],
            'is_active'   => ['nullable', 'boolean'],
            'is_closed'   => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        $data['is_closed'] = (bool) ($data['is_closed'] ?? false);

        if ($data['is_closed']) {
            $data['is_active'] = false;
        }

        DB::transaction(function () use ($data, $fiscalYear) {
            // إذا تم تفعيل سنة => عطّل باقي السنوات لنفس الشركة
            if ($data['is_active']) {
                FiscalYear::where('company_id', $data['company_id'] ?? null)
                    ->where('id', '!=', $fiscalYear->id)
                    ->update(['is_active' => false]);
            }

            $fiscalYear->update($data);
        });

        return redirect()->route('fiscal-years.index')
            ->with('success', 'تم تحديث السنة المالية بنجاح.');
    }

    public function destroy(FiscalYear $fiscalYear)
    {
        // حذف فعلي (لأن الموديل لا يحتوي SoftDeletes)
        $fiscalYear->delete();

        return redirect()->route('fiscal-years.index')
            ->with('success', 'تم حذف السنة المالية.');
    }

    /**
     * تفعيل سنة مالية (وتعطيل غيرها لنفس الشركة)
     */
    public function activate(FiscalYear $fiscalYear)
    {
        if ($fiscalYear->is_closed) {
            return back()->with('error', 'لا يمكن تفعيل سنة مالية مقفلة.');
        }

        DB::transaction(function () use ($fiscalYear) {
            FiscalYear::where('company_id', $fiscalYear->company_id)
                ->update(['is_active' => false]);

            $fiscalYear->update(['is_active' => true]);
        });

        return back()->with('success', 'تم تفعيل السنة المالية.');
    }

    /**
     * إقفال سنة مالية
     */
    public function close(FiscalYear $fiscalYear)
    {
        if ($fiscalYear->is_closed) {
            return back()->with('info', 'السنة المالية مقفلة بالفعل.');
        }

        $fiscalYear->update([
            'is_closed' => true,
            'is_active' => false,
        ]);

        return back()->with('success', 'تم إقفال السنة المالية.');
    }
}
