<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string)$request->get('q', ''));

        $query = Warehouse::query()
            ->with('company')
            ->orderByDesc('is_default')
            ->orderBy('code');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('code', 'like', "%{$q}%")
                  ->orWhere('name', 'like', "%{$q}%");
            });
        }

        $warehouses = $query->paginate(20)->withQueryString();

        return view('warehouses.index', compact('warehouses', 'q'));
    }

    public function create()
    {
        $company = $this->currentCompany();
        if (!$company) return back()->with('error', 'لا توجد شركة فعالة.');

        return view('warehouses.create', compact('company'));
    }

    public function store(Request $request)
    {
        $company = $this->currentCompany();
        if (!$company) return back()->with('error', 'لا توجد شركة فعالة.');

        $data = $request->validate([
            'code'       => ['required', 'string', 'max:50'],
            'name'       => ['required', 'string', 'max:255'],
            'is_default' => ['nullable', 'boolean'],
            'active'     => ['nullable', 'boolean'],
        ]);

        $userId = Auth::id();

        DB::transaction(function () use ($company, $data, $userId) {
            if (!empty($data['is_default'])) {
                Warehouse::where('company_id', $company->id)->update(['is_default' => false]);
            }

            Warehouse::create([
                'company_id'  => $company->id,
                'code'        => $data['code'],
                'name'        => $data['name'],
                'is_default'  => (bool)($data['is_default'] ?? false),
                'active'      => (bool)($data['active'] ?? true),
                'created_by'  => $userId,
                'updated_by'  => $userId,
            ]);
        });

        return redirect()->route('warehouses.index')->with('success', 'تم إنشاء المستودع بنجاح.');
    }

    // ========== أضف هذه الدالة هنا ==========
    /**
     * Display the specified warehouse.
     */
    public function show(Warehouse $warehouse)
    {
        $warehouse->load([
            'balances.item.group',
            'creator',
            'updater',
            'company'
        ]);

        return view('warehouses.show', compact('warehouse'));
    }
    // =====================================

    public function edit(Warehouse $warehouse)
    {
        return view('warehouses.edit', compact('warehouse'));
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $data = $request->validate([
            'code'       => ['required', 'string', 'max:50'],
            'name'       => ['required', 'string', 'max:255'],
            'is_default' => ['nullable', 'boolean'],
            'active'     => ['nullable', 'boolean'],
        ]);

        $userId = Auth::id();

        DB::transaction(function () use ($warehouse, $data, $userId) {
            if (!empty($data['is_default'])) {
                Warehouse::where('company_id', $warehouse->company_id)->update(['is_default' => false]);
            }

            $warehouse->update([
                'code'       => $data['code'],
                'name'       => $data['name'],
                'is_default' => (bool)($data['is_default'] ?? false),
                'active'     => (bool)($data['active'] ?? true),
                'updated_by' => $userId,
            ]);
        });

        return redirect()->route('warehouses.index')->with('success', 'تم تحديث المستودع بنجاح.');
    }

    public function destroy(Warehouse $warehouse)
    {
        if ($warehouse->balances()->count() > 0) {
            return back()->with('error', 'لا يمكن حذف المستودع لأنه يحتوي على أرصدة أصناف.');
        }

        if ($warehouse->is_default) {
            return back()->with('error', 'لا يمكن حذف المستودع الافتراضي.');
        }

        $warehouse->delete();
        return back()->with('success', 'تم حذف المستودع بنجاح.');
    }

    // ---------------- Helpers ----------------

    protected function currentCompany(): ?Company
    {
        if (Auth::check() && !empty(Auth::user()->company_id)) {
            return Company::find(Auth::user()->company_id);
        }

        return Company::where('active', true)->orderBy('id')->first();
    }
}