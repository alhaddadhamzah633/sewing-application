<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Company;
use App\Models\CostCenter;
use App\Models\FiscalYear;
use App\Models\JournalEntry;
use App\Models\OperationType;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class JournalEntryController extends Controller
{
    /**
     * قيم entry_type المسموحة حسب Enum لديك:
     * 'NORMAL','ADJUSTING','REVERSING','OPENING','CLOSING'
     * (هنا نستبعد OPENING لأنه له شاشة منفصلة)
     */
    private const ENTRY_TYPES = ['NORMAL', 'ADJUSTING', 'REVERSING', 'CLOSING'];

    protected function currentCompany(): ?Company
    {
        if (Auth::check() && !empty(Auth::user()->company_id)) {
            return Company::with('currency')->find(Auth::user()->company_id);
        }

        return Company::with('currency')
            ->where('active', true)
            ->orderBy('id')
            ->first();
    }

    protected function openFiscalYearFor(Company $company, string $date): ?FiscalYear
    {
        if (!Schema::hasTable('fiscal_years')) {
            return null;
        }

        return FiscalYear::query()
            ->where('company_id', $company->id)
            ->where('is_closed', false)
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->first();
    }

    protected function dailyOperationTypeId(): ?int
    {
        if (!Schema::hasTable('operation_types')) {
            return null;
        }

        return OperationType::query()
            ->where('model_name', 'daily_journal')
            ->orWhere('name', 'قيد يومية')
            ->value('id');
    }

    protected function makeEntryNumber(string $prefix = 'JV-'): string
    {
        $next = (int) JournalEntry::max('id') + 1;
        return $prefix . str_pad($next, 5, '0', STR_PAD_LEFT);
    }

    public function index()
    {
        $query = JournalEntry::query()
            ->with(['operationType', 'fiscalYear'])
            ->where('entry_type', '!=', 'OPENING')
            ->orderByDesc('id');

        $journalEntries = $query->paginate(20);

        return view('journal_entries.index', compact('journalEntries'));
    }

    public function create()
    {
        $company = $this->currentCompany();
        if (!$company) {
            return back()->with('error', 'لا توجد شركة فعالة.');
        }

        $defaultCurrencyCode = $company->currency?->code;
        if (!$defaultCurrencyCode) {
            return back()->with('error', 'لا توجد عملة افتراضية للشركة. حدّد العملة أولاً من إعدادات الشركة.');
        }

        $accounts = Account::query()
            ->where('is_leaf', true)
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $partners = Schema::hasTable('partners')
            ? Partner::query()->where('active', true)->orderBy('name')->get(['id', 'name'])
            : collect();

        $costCenters = Schema::hasTable('cost_centers')
            ? CostCenter::orderBy('code')->get(['id', 'code', 'name'])
            : collect();

        $operationTypes = Schema::hasTable('operation_types')
            ? OperationType::query()->where('active', 1)->orderBy('name')->get(['id', 'name'])
            : collect();

        $defaultOperationTypeId = $this->dailyOperationTypeId();

        $entryTypes = [
            'NORMAL'    => 'عادي',
            'ADJUSTING' => 'تسوية',
            'REVERSING' => 'عكسي',
            'CLOSING'   => 'إقفال',
        ];

        $openFiscalYear = $this->openFiscalYearFor($company, now()->toDateString());

        return view('journal_entries.create', compact(
            'company',
            'defaultCurrencyCode',
            'accounts',
            'partners',
            'costCenters',
            'operationTypes',
            'defaultOperationTypeId',
            'entryTypes',
            'openFiscalYear'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'entry_date'        => ['required', 'date'],
            'entry_type'        => ['required', 'in:' . implode(',', self::ENTRY_TYPES)],
            'operation_type_id' => ['nullable'],
            'description'       => ['nullable', 'string', 'max:500'],

            'lines'                  => ['required', 'array', 'min:1'],
            'lines.*.account_id'     => ['required', 'exists:accounts,id'],
            'lines.*.partner_id'     => ['nullable'],
            'lines.*.cost_center_id' => ['nullable'],
            'lines.*.due_date'       => ['nullable', 'date'], // (سيتم تجاهله وتعيينه = entry_date)
            'lines.*.description'    => ['nullable', 'string', 'max:255'],
            'lines.*.debit'          => ['nullable', 'numeric', 'min:0'],
            'lines.*.credit'         => ['nullable', 'numeric', 'min:0'],

            'action' => ['nullable', 'in:draft,post'],
        ]);

        if (Schema::hasTable('operation_types') && $request->filled('operation_type_id')) {
            $request->validate(['operation_type_id' => ['exists:operation_types,id']]);
        }

        if (Schema::hasTable('partners') && Schema::hasColumn('journal_entry_lines', 'partner_id')) {
            $request->validate(['lines.*.partner_id' => ['nullable', 'exists:partners,id']]);
        }

        if (Schema::hasTable('cost_centers') && Schema::hasColumn('journal_entry_lines', 'cost_center_id')) {
            $request->validate(['lines.*.cost_center_id' => ['nullable', 'exists:cost_centers,id']]);
        }

        $company = $this->currentCompany();
        if (!$company) {
            return back()->withInput()->withErrors(['entry_date' => 'لا توجد شركة فعالة.']);
        }

        $defaultCurrencyCode = $company->currency?->code;
        if (!$defaultCurrencyCode) {
            return back()->withInput()->withErrors(['entry_date' => 'لا توجد عملة افتراضية للشركة.']);
        }

        $entryDate = $request->input('entry_date');

        $fiscalYear = $this->openFiscalYearFor($company, $entryDate);
        if (!$fiscalYear) {
            return back()->withInput()->withErrors(['entry_date' => 'لا توجد سنة مالية مفتوحة تغطي تاريخ القيد.']);
        }

        $rawLines = $request->input('lines', []);

        // ✅ due_date لكل السطور = entry_date (مخفي في الواجهة + مفروض في السيرفر)
        $lines = collect($rawLines)
            ->map(function ($line) use ($defaultCurrencyCode, $entryDate) {
                $debit  = (float)($line['debit'] ?? 0);
                $credit = (float)($line['credit'] ?? 0);

                return [
                    'account_id'     => $line['account_id'] ?? null,
                    'partner_id'     => ($line['partner_id'] ?? null) !== '' ? ($line['partner_id'] ?? null) : null,
                    'cost_center_id' => ($line['cost_center_id'] ?? null) !== '' ? ($line['cost_center_id'] ?? null) : null,

                    'due_date'       => $entryDate, // ✅ هنا التعديل

                    'description'    => $line['description'] ?? null,

                    'debit'          => $debit,
                    'credit'         => $credit,

                    'currency_code'  => $defaultCurrencyCode,
                    'exchange_rate'  => 1,

                    'base_debit'     => $debit,
                    'base_credit'    => $credit,
                ];
            })
            ->filter(fn($l) => !empty($l['account_id']) && ($l['debit'] > 0 || $l['credit'] > 0))
            ->values();

        if ($lines->isEmpty()) {
            return back()->withInput()->withErrors(['lines' => 'يجب إدخال سطر واحد على الأقل بقيمة مدين أو دائن.']);
        }

        if ($lines->first(fn($l) => $l['debit'] > 0 && $l['credit'] > 0)) {
            return back()->withInput()->withErrors(['lines' => 'لا يمكن إدخال مدين ودائن في نفس السطر.']);
        }

        $totalDebit  = (float)$lines->sum('base_debit');
        $totalCredit = (float)$lines->sum('base_credit');

        if (round($totalDebit, 2) !== round($totalCredit, 2)) {
            return back()->withInput()->withErrors(['lines' => 'مجموع المدين يجب أن يساوي مجموع الدائن (بالعملة الأساسية).']);
        }

        $action = $request->input('action', 'draft');
        $userId = Auth::id();

        $operationTypeId = $request->input('operation_type_id') ?: $this->dailyOperationTypeId();

        $journal = DB::transaction(function () use (
            $request, $company, $defaultCurrencyCode, $fiscalYear, $entryDate,
            $lines, $totalDebit, $totalCredit, $action, $userId, $operationTypeId
        ) {
            $entryNumber = $this->makeEntryNumber('JV-');
            $posted = ($action === 'post');

            $journal = JournalEntry::create([
                'entry_number' => $entryNumber,
                'entry_date'   => $entryDate,
                'entry_type'   => $request->input('entry_type'),

                'operation_type_id' => $operationTypeId,

                'source_type'    => null,
                'source_id'      => null,
                'cost_center_id' => null,

                'currency_id'   => $company->currency_id,
                'exchange_rate' => 1,

                'description'   => $request->input('description'),

                'total_debit'   => $totalDebit,
                'total_credit'  => $totalCredit,

                'posted'    => $posted,
                'posted_at' => $posted ? now() : null,
                'posted_by' => $posted ? $userId : null,

                'fiscal_year_id' => $fiscalYear->id,

                'cancelled'  => false,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            $hasPartner    = Schema::hasColumn('journal_entry_lines', 'partner_id');
            $hasCostCenter = Schema::hasColumn('journal_entry_lines', 'cost_center_id');
            $hasDueDate    = Schema::hasColumn('journal_entry_lines', 'due_date');
            $hasBaseDebit  = Schema::hasColumn('journal_entry_lines', 'base_debit');
            $hasBaseCred   = Schema::hasColumn('journal_entry_lines', 'base_credit');

            foreach ($lines as $line) {
                $data = [
                    'account_id'    => $line['account_id'],
                    'description'   => $line['description'],

                    'debit'         => $line['debit'],
                    'credit'        => $line['credit'],

                    'currency_code' => $defaultCurrencyCode,
                    'exchange_rate' => 1,

                    'line_status'   => 'normal',
                    'created_by'    => $userId,
                    'updated_by'    => $userId,
                ];

                if ($hasPartner)    $data['partner_id']     = $line['partner_id'];
                if ($hasCostCenter) $data['cost_center_id'] = $line['cost_center_id'];
                if ($hasDueDate)    $data['due_date']       = $line['due_date'];   // ✅ = entry_date
                if ($hasBaseDebit)  $data['base_debit']     = $line['base_debit'];
                if ($hasBaseCred)   $data['base_credit']    = $line['base_credit'];

                $journal->lines()->create($data);
            }

            return $journal;
        });

        return redirect()
            ->route('journal-entries.show', $journal->id)
            ->with('success', $action === 'post' ? 'تم إنشاء وترحيل القيد بنجاح.' : 'تم حفظ القيد كمسودة.');
    }

    public function show(JournalEntry $journalEntry)
    {
        $journalEntry->load(['lines.account', 'lines.partner', 'lines.costCenter', 'operationType', 'fiscalYear']);
        return view('journal_entries.show', compact('journalEntry'));
    }

    public function edit(JournalEntry $journalEntry)
    {
        if ($journalEntry->posted) {
            return back()->with('error', 'لا يمكن تعديل قيد مُرحّل.');
        }
        if ($journalEntry->entry_type === 'OPENING') {
            return back()->with('error', 'قيد الرصيد الافتتاحي يتم تعديله من شاشة الرصيد الافتتاحي.');
        }

        $company = $this->currentCompany();
        if (!$company || !$company->currency?->code) {
            return back()->with('error', 'لا توجد شركة/عملة افتراضية.');
        }

        $defaultCurrencyCode = $company->currency->code;

        $accounts = Account::query()
            ->where('is_leaf', true)
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $partners = Schema::hasTable('partners')
            ? Partner::query()->where('active', true)->orderBy('name')->get(['id', 'name'])
            : collect();

        $costCenters = Schema::hasTable('cost_centers')
            ? CostCenter::orderBy('code')->get(['id', 'code', 'name'])
            : collect();

        $operationTypes = Schema::hasTable('operation_types')
            ? OperationType::query()->where('active', 1)->orderBy('name')->get(['id', 'name'])
            : collect();

        $defaultOperationTypeId = $this->dailyOperationTypeId();

        $entryTypes = [
            'NORMAL'    => 'عادي',
            'ADJUSTING' => 'تسوية',
            'REVERSING' => 'عكسي',
            'CLOSING'   => 'إقفال',
        ];

        $openFiscalYear = $this->openFiscalYearFor($company, now()->toDateString());

        $journalEntry->load(['lines']);

        return view('journal_entries.edit', compact(
            'journalEntry',
            'company',
            'defaultCurrencyCode',
            'accounts',
            'partners',
            'costCenters',
            'operationTypes',
            'defaultOperationTypeId',
            'entryTypes',
            'openFiscalYear'
        ));
    }

    public function update(Request $request, JournalEntry $journalEntry)
    {
        if ($journalEntry->posted) {
            return back()->with('error', 'لا يمكن تعديل قيد مُرحّل.');
        }
        if ($journalEntry->entry_type === 'OPENING') {
            return back()->with('error', 'قيد الرصيد الافتتاحي يتم تعديله من شاشة الرصيد الافتتاحي.');
        }

        $request->validate([
            'entry_date'        => ['required', 'date'],
            'entry_type'        => ['required', 'in:' . implode(',', self::ENTRY_TYPES)],
            'operation_type_id' => ['nullable'],
            'description'       => ['nullable', 'string', 'max:500'],

            'lines'                  => ['required', 'array', 'min:1'],
            'lines.*.account_id'     => ['required', 'exists:accounts,id'],
            'lines.*.partner_id'     => ['nullable'],
            'lines.*.cost_center_id' => ['nullable'],
            'lines.*.due_date'       => ['nullable', 'date'], // (سيتم تجاهله وتعيينه = entry_date)
            'lines.*.description'    => ['nullable', 'string', 'max:255'],
            'lines.*.debit'          => ['nullable', 'numeric', 'min:0'],
            'lines.*.credit'         => ['nullable', 'numeric', 'min:0'],

            'action' => ['nullable', 'in:draft,post'],
        ]);

        if (Schema::hasTable('operation_types') && $request->filled('operation_type_id')) {
            $request->validate(['operation_type_id' => ['exists:operation_types,id']]);
        }

        $company = $this->currentCompany();
        if (!$company || !$company->currency?->code) {
            return back()->withInput()->withErrors(['entry_date' => 'لا توجد شركة/عملة افتراضية.']);
        }

        $defaultCurrencyCode = $company->currency->code;
        $entryDate = $request->input('entry_date');

        $fiscalYear = $this->openFiscalYearFor($company, $entryDate);
        if (!$fiscalYear) {
            return back()->withInput()->withErrors(['entry_date' => 'لا توجد سنة مالية مفتوحة تغطي تاريخ القيد.']);
        }

        $rawLines = $request->input('lines', []);

        // ✅ due_date لكل السطور = entry_date
        $lines = collect($rawLines)
            ->map(function ($line) use ($defaultCurrencyCode, $entryDate) {
                $debit  = (float)($line['debit'] ?? 0);
                $credit = (float)($line['credit'] ?? 0);

                return [
                    'account_id'     => $line['account_id'] ?? null,
                    'partner_id'     => ($line['partner_id'] ?? null) !== '' ? ($line['partner_id'] ?? null) : null,
                    'cost_center_id' => ($line['cost_center_id'] ?? null) !== '' ? ($line['cost_center_id'] ?? null) : null,

                    'due_date'       => $entryDate, // ✅ هنا التعديل

                    'description'    => $line['description'] ?? null,

                    'debit'          => $debit,
                    'credit'         => $credit,

                    'currency_code'  => $defaultCurrencyCode,
                    'exchange_rate'  => 1,

                    'base_debit'     => $debit,
                    'base_credit'    => $credit,
                ];
            })
            ->filter(fn($l) => !empty($l['account_id']) && ($l['debit'] > 0 || $l['credit'] > 0))
            ->values();

        if ($lines->isEmpty()) {
            return back()->withInput()->withErrors(['lines' => 'يجب إدخال سطر واحد على الأقل بقيمة مدين أو دائن.']);
        }

        if ($lines->first(fn($l) => $l['debit'] > 0 && $l['credit'] > 0)) {
            return back()->withInput()->withErrors(['lines' => 'لا يمكن إدخال مدين ودائن في نفس السطر.']);
        }

        $totalDebit  = (float)$lines->sum('base_debit');
        $totalCredit = (float)$lines->sum('base_credit');

        if (round($totalDebit, 2) !== round($totalCredit, 2)) {
            return back()->withInput()->withErrors(['lines' => 'مجموع المدين يجب أن يساوي مجموع الدائن (بالعملة الأساسية).']);
        }

        $action = $request->input('action', 'draft');
        $userId = Auth::id();

        $operationTypeId = $request->input('operation_type_id') ?: $this->dailyOperationTypeId();

        DB::transaction(function () use (
            $journalEntry, $request, $company, $defaultCurrencyCode, $fiscalYear, $entryDate,
            $lines, $totalDebit, $totalCredit, $action, $userId, $operationTypeId
        ) {
            $journalEntry->update([
                'entry_date' => $entryDate,
                'entry_type' => $request->input('entry_type'),

                'operation_type_id' => $operationTypeId,

                'currency_id'   => $company->currency_id,
                'exchange_rate' => 1,

                'description' => $request->input('description'),

                'total_debit'  => $totalDebit,
                'total_credit' => $totalCredit,

                'fiscal_year_id' => $fiscalYear->id,

                'updated_by' => $userId,
            ]);

            // حذف السطور وإعادة إنشائها
            $journalEntry->lines()->delete();

            $hasPartner    = Schema::hasColumn('journal_entry_lines', 'partner_id');
            $hasCostCenter = Schema::hasColumn('journal_entry_lines', 'cost_center_id');
            $hasDueDate    = Schema::hasColumn('journal_entry_lines', 'due_date');
            $hasBaseDebit  = Schema::hasColumn('journal_entry_lines', 'base_debit');
            $hasBaseCred   = Schema::hasColumn('journal_entry_lines', 'base_credit');

            foreach ($lines as $line) {
                $data = [
                    'account_id'    => $line['account_id'],
                    'description'   => $line['description'],
                    'debit'         => $line['debit'],
                    'credit'        => $line['credit'],
                    'currency_code' => $defaultCurrencyCode,
                    'exchange_rate' => 1,
                    'line_status'   => 'normal',
                    'created_by'    => $userId,
                    'updated_by'    => $userId,
                ];

                if ($hasPartner)    $data['partner_id']     = $line['partner_id'];
                if ($hasCostCenter) $data['cost_center_id'] = $line['cost_center_id'];
                if ($hasDueDate)    $data['due_date']       = $line['due_date']; // ✅ = entry_date
                if ($hasBaseDebit)  $data['base_debit']     = $line['base_debit'];
                if ($hasBaseCred)   $data['base_credit']    = $line['base_credit'];

                $journalEntry->lines()->create($data);
            }

            if ($action === 'post') {
                $this->doPost($journalEntry->id);
            }
        });

        return redirect()
            ->route('journal-entries.show', $journalEntry->id)
            ->with('success', $action === 'post' ? 'تم تحديث وترحيل القيد.' : 'تم تحديث القيد كمسودة.');
    }

    public function destroy(JournalEntry $journalEntry)
    {
        if ($journalEntry->posted) {
            return back()->with('error', 'لا يمكن حذف قيد مُرحّل.');
        }

        $journalEntry->delete();

        return redirect()->route('journal-entries.index')
            ->with('success', 'تم حذف القيد.');
    }

    public function restore($id)
    {
        if (!method_exists(JournalEntry::query(), 'withTrashed')) {
            return back()->with('error', 'الاسترجاع غير متاح لأن SoftDeletes غير مفعّل على JournalEntry.');
        }

        $entry = JournalEntry::withTrashed()->findOrFail($id);
        $entry->restore();

        return back()->with('success', 'تم استرجاع القيد.');
    }

    public function post($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $this->doPost((int)$id);
            });

            return back()->with('success', 'تم ترحيل القيد بنجاح.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function unpost($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $entry = JournalEntry::lockForUpdate()->findOrFail($id);

                if (!$entry->posted) {
                    throw new \RuntimeException('القيد غير مُرحّل.');
                }

                $entry->update([
                    'posted'    => false,
                    'posted_at' => null,
                    'posted_by' => null,
                    'updated_by'=> Auth::id(),
                ]);
            });

            return back()->with('success', 'تم إلغاء ترحيل القيد.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    protected function doPost(int $id): void
    {
        $entry = JournalEntry::with('lines')
            ->lockForUpdate()
            ->findOrFail($id);

        if ($entry->cancelled) {
            throw new \RuntimeException('القيد ملغي ولا يمكن ترحيله.');
        }
        if ($entry->posted) {
            throw new \RuntimeException('القيد مُرحّل بالفعل.');
        }
        if ($entry->lines->isEmpty()) {
            throw new \RuntimeException('لا توجد سطور للقيد.');
        }

        if (round((float)$entry->total_debit, 2) !== round((float)$entry->total_credit, 2)) {
            throw new \RuntimeException('القيد غير متوازن.');
        }

        if (empty($entry->fiscal_year_id)) {
            throw new \RuntimeException('القيد غير مرتبط بسنة مالية.');
        }

        $fy = FiscalYear::find($entry->fiscal_year_id);
        if (!$fy || $fy->is_closed) {
            throw new \RuntimeException('السنة المالية مغلقة أو غير موجودة.');
        }

        $entry->update([
            'posted'    => true,
            'posted_at' => now(),
            'posted_by' => Auth::id(),
            'updated_by'=> Auth::id(),
        ]);
    }
}
