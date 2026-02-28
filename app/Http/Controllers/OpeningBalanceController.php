<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Company;
use App\Models\FiscalYear;
use App\Models\JournalEntry;
use App\Models\OperationType;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OpeningBalanceController extends Controller
{
    // ✅ لأن entry_type عندك Enum
    private const ENTRY_TYPE_OPENING = 'OPENING';

    /**
     * الشركة الحالية (حسب user->company_id إن وجد) وإلا أول شركة فعالة
     */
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

    /**
     * السنة المالية المفتوحة التي تغطي تاريخ معين
     */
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

    /**
     * جلب operation_type_id للرصيد الافتتاحي (اختياري)
     */
    protected function openingOperationTypeId(): ?int
    {
        if (!Schema::hasTable('operation_types')) {
            return null;
        }

        return OperationType::query()
            ->where('model_name', 'opening_balance')
            ->orWhere('name', 'رصيد افتتاحي')
            ->value('id');
    }

    /**
     * شاشة الإدخال
     */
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

        // للعرض فقط (سنة اليوم)
        $openFiscalYear = $this->openFiscalYearFor($company, now()->toDateString());

        return view('opening_balance.create', compact(
            'accounts',
            'partners',
            'company',
            'defaultCurrencyCode',
            'openFiscalYear'
        ));
    }

    /**
     * حفظ مسودة أو حفظ + ترحيل
     */
    public function store(Request $request)
    {
        $request->validate([
            'entry_date'  => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:500'],

            'lines'                  => ['required', 'array', 'min:1'],
            'lines.*.account_id'     => ['required', 'exists:accounts,id'],
            'lines.*.partner_id'     => ['nullable'],
            'lines.*.description'    => ['nullable', 'string', 'max:255'],
            'lines.*.debit'          => ['nullable', 'numeric', 'min:0'],
            'lines.*.credit'         => ['nullable', 'numeric', 'min:0'],

            'action'                 => ['nullable', 'in:draft,post'],
        ]);

        $company = $this->currentCompany();
        if (!$company) {
            return back()->withInput()->withErrors(['entry_date' => 'لا توجد شركة فعالة.']);
        }

        $defaultCurrencyCode = $company->currency?->code;
        if (!$defaultCurrencyCode) {
            return back()->withInput()->withErrors(['entry_date' => 'لا توجد عملة افتراضية للشركة.']);
        }

        $entryDate = $request->input('entry_date');

        // ✅ لازم سنة مالية مفتوحة تغطي التاريخ
        $fiscalYear = $this->openFiscalYearFor($company, $entryDate);
        if (!$fiscalYear) {
            return back()->withInput()->withErrors([
                'entry_date' => 'لا توجد سنة مالية مفتوحة تغطي تاريخ القيد.',
            ]);
        }

        $rawLines = $request->input('lines', []);

        // ✅ إجبار العملة لكل السطور = عملة الشركة + سعر صرف = 1
        $lines = collect($rawLines)
            ->map(function ($line) use ($defaultCurrencyCode) {
                $debit  = (float)($line['debit'] ?? 0);
                $credit = (float)($line['credit'] ?? 0);

                return [
                    'account_id'    => $line['account_id'] ?? null,
                    'partner_id'    => ($line['partner_id'] ?? null) !== '' ? ($line['partner_id'] ?? null) : null,
                    'description'   => $line['description'] ?? null,

                    'debit'         => $debit,
                    'credit'        => $credit,

                    // ثابت
                    'currency_code' => $defaultCurrencyCode,
                    'exchange_rate' => 1,

                    // base = نفس القيم
                    'base_debit'    => $debit,
                    'base_credit'   => $credit,
                ];
            })
            ->filter(function ($line) {
                return !empty($line['account_id']) && ($line['debit'] > 0 || $line['credit'] > 0);
            })
            ->values();

        if ($lines->isEmpty()) {
            return back()->withInput()->withErrors([
                'lines' => 'يجب إدخال سطر واحد على الأقل بقيمة مدين أو دائن.',
            ]);
        }

        // منع مدين ودائن معًا في نفس السطر
        $invalid = $lines->first(fn($l) => $l['debit'] > 0 && $l['credit'] > 0);
        if ($invalid) {
            return back()->withInput()->withErrors([
                'lines' => 'لا يمكن إدخال مدين ودائن في نفس السطر.',
            ]);
        }

        $totalDebit  = (float)$lines->sum('debit');
        $totalCredit = (float)$lines->sum('credit');

        // ✅ توازن
        if (round($totalDebit, 2) !== round($totalCredit, 2)) {
            return back()->withInput()->withErrors([
                'lines' => 'مجموع المدين يجب أن يساوي مجموع الدائن.',
            ]);
        }

        $action = $request->input('action', 'draft');
        $userId = Auth::id();
        $operationTypeId = $this->openingOperationTypeId();

        $journal = DB::transaction(function () use (
            $request, $entryDate, $lines, $totalDebit, $totalCredit,
            $company, $defaultCurrencyCode, $fiscalYear, $userId, $action, $operationTypeId
        ) {
            // رقم قيد
            $nextNumber  = (int) JournalEntry::max('id') + 1;
            $entryNumber = 'OB-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

            $journal = JournalEntry::create([
                'entry_number' => $entryNumber,
                'entry_date'   => $entryDate,

                // ✅ Enum
                'entry_type'   => self::ENTRY_TYPE_OPENING,

                'operation_type_id' => $operationTypeId,

                'source_type'    => null,
                'source_id'      => null,
                'cost_center_id' => null,

                'currency_id'   => $company->currency_id,
                'exchange_rate' => 1,

                'description' => $request->input('description'),

                'total_debit'  => $totalDebit,
                'total_credit' => $totalCredit,

                // مسودة
                'posted'    => false,
                'posted_at' => null,
                'posted_by' => null,

                'fiscal_year_id' => $fiscalYear->id,

                'cancelled'  => false,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            // أعمدة متوفرة عندك حسب الموديل:
            $hasPartner   = Schema::hasColumn('journal_entry_lines', 'partner_id');
            $hasBaseDebit = Schema::hasColumn('journal_entry_lines', 'base_debit');
            $hasBaseCred  = Schema::hasColumn('journal_entry_lines', 'base_credit');

            foreach ($lines as $line) {
                $data = [
                    'account_id'    => $line['account_id'],
                    'description'   => $line['description'],

                    'debit'         => $line['debit'],
                    'credit'        => $line['credit'],

                    // ✅ ثابت
                    'currency_code' => $defaultCurrencyCode,
                    'exchange_rate' => 1,

                    'line_status'   => 'normal',
                    'created_by'    => $userId,
                    'updated_by'    => $userId,
                ];

                if ($hasPartner)   $data['partner_id']  = $line['partner_id'];
                if ($hasBaseDebit) $data['base_debit']  = $line['base_debit'];
                if ($hasBaseCred)  $data['base_credit'] = $line['base_credit'];

                $journal->lines()->create($data);
            }

            // إذا ضغط ترحيل
            if ($action === 'post') {
                $this->doPost($journal->id);
                $journal->refresh();
            }

            return $journal;
        });

        return redirect()
            ->route('opening_balance.show', $journal->id)
            ->with('success', $action === 'post'
                ? 'تم حفظ وترحيل الرصيد الافتتاحي بنجاح.'
                : 'تم حفظ الرصيد الافتتاحي كمسودة.'
            );
    }

    /**
     * عرض القيد
     */
    public function show($id)
    {
        $entry = JournalEntry::with(['lines.account', 'lines.partner', 'fiscalYear'])
            ->where('entry_type', self::ENTRY_TYPE_OPENING)
            ->findOrFail($id);

        return view('opening_balance.show', compact('entry'));
    }

    /**
     * ترحيل
     */
    public function post($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $this->doPost($id);
            });

            return back()->with('success', 'تم ترحيل الرصيد الافتتاحي بنجاح.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * تنفيذ الترحيل (مع قفل)
     */
    protected function doPost(int $id): void
    {
        $entry = JournalEntry::with('lines')
            ->where('entry_type', self::ENTRY_TYPE_OPENING)
            ->lockForUpdate()
            ->findOrFail($id);

        if ((bool)$entry->cancelled) {
            throw new \RuntimeException('القيد ملغي ولا يمكن ترحيله.');
        }
        if ((bool)$entry->posted) {
            throw new \RuntimeException('القيد مُرحّل بالفعل.');
        }
        if ($entry->lines->isEmpty()) {
            throw new \RuntimeException('لا توجد سطور للقيد.');
        }

        if (round((float)$entry->total_debit, 2) !== round((float)$entry->total_credit, 2)) {
            throw new \RuntimeException('القيد غير متوازن.');
        }

        // السنة المالية
        if (empty($entry->fiscal_year_id)) {
            throw new \RuntimeException('القيد غير مرتبط بسنة مالية.');
        }

        $fy = FiscalYear::find($entry->fiscal_year_id);
        if (!$fy || $fy->is_closed) {
            throw new \RuntimeException('السنة المالية مغلقة أو غير موجودة.');
        }

        // (اختياري) منع أكثر من افتتاحي مُرحّل لنفس السنة
        $exists = JournalEntry::where('entry_type', self::ENTRY_TYPE_OPENING)
            ->where('posted', true)
            ->where('fiscal_year_id', $entry->fiscal_year_id)
            ->where('id', '!=', $entry->id)
            ->exists();

        if ($exists) {
            throw new \RuntimeException('يوجد رصيد افتتاحي مُرحّل لهذه السنة المالية بالفعل.');
        }

        $entry->update([
            'posted'    => true,
            'posted_at' => now(),
            'posted_by' => Auth::id(),
        ]);
    }

    /**
     * تصدير CSV
     */
    public function export()
    {
        $entries = JournalEntry::with(['lines.account', 'lines.partner'])
            ->where('entry_type', self::ENTRY_TYPE_OPENING)
            ->orderBy('entry_date')
            ->get();

        $filename = 'opening-balance.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($entries) {
            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($output, [
                'entry_number',
                'entry_date',
                'entry_description',
                'account_code',
                'account_name',
                'line_description',
                'debit',
                'credit',
                'partner_id',
                'partner_name',
            ]);

            foreach ($entries as $entry) {
                foreach ($entry->lines as $line) {
                    fputcsv($output, [
                        $entry->entry_number,
                        optional($entry->entry_date)->format('Y-m-d'),
                        $entry->description,
                        $line->account?->code,
                        $line->account?->name,
                        $line->description,
                        $line->debit,
                        $line->credit,
                        $line->partner_id,
                        $line->partner?->name,
                    ]);
                }
            }

            fclose($output);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * استيراد CSV (عملة ثابتة = عملة الشركة + rate=1)
     */
    public function import(Request $request)
    {
        $request->validate([
            'file'   => ['required', 'file', 'mimes:csv,txt'],
            'action' => ['nullable', 'in:draft,post'],
        ]);

        $company = $this->currentCompany();
        if (!$company || !$company->currency?->code) {
            return back()->with('error', 'لا توجد شركة/عملة افتراضية.');
        }

        $defaultCurrencyCode = $company->currency->code;

        $entryDate = now()->toDateString();
        $fiscalYear = $this->openFiscalYearFor($company, $entryDate);
        if (!$fiscalYear) {
            return back()->with('error', 'لا توجد سنة مالية مفتوحة تغطي تاريخ اليوم.');
        }

        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return back()->with('error', 'تعذر فتح ملف الاستيراد.');
        }

        $header = fgetcsv($handle) ?: [];
        $map = [];
        foreach ($header as $i => $col) {
            $map[trim((string)$col)] = $i;
        }

        $get = function(array $row, string $name, ?int $fallback=null) use ($map) {
            if (isset($map[$name])) return $row[$map[$name]] ?? null;
            return $fallback !== null ? ($row[$fallback] ?? null) : null;
        };

        $accountsByCode = Account::all()->keyBy('code');

        $lines = [];
        $skipped = 0;

        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            if (count($row) === 1 && trim((string)$row[0]) === '') continue;

            // متوافق مع export الذي فوق
            $accountCode = trim((string)$get($row, 'account_code', 3));
            $lineDesc    = trim((string)$get($row, 'line_description', 5));
            $debit       = (float)($get($row, 'debit', 6) ?? 0);
            $credit      = (float)($get($row, 'credit', 7) ?? 0);

            $partnerId   = $get($row, 'partner_id', 8);
            $partnerId   = ($partnerId !== null && $partnerId !== '') ? (int)$partnerId : null;

            if ($accountCode === '' || ($debit == 0 && $credit == 0) || ($debit > 0 && $credit > 0)) {
                $skipped++;
                continue;
            }

            $acc = $accountsByCode->get($accountCode);
            if (!$acc) {
                $skipped++;
                continue;
            }

            $lines[] = [
                'account_id'    => $acc->id,
                'partner_id'    => Schema::hasColumn('journal_entry_lines','partner_id') ? $partnerId : null,
                'description'   => $lineDesc ?: null,
                'debit'         => $debit,
                'credit'        => $credit,
                'base_debit'    => $debit,
                'base_credit'   => $credit,
            ];
        }

        fclose($handle);

        if (empty($lines)) {
            return back()->with('error', "لا توجد أسطر صالحة. أسطر متجاهلة: $skipped");
        }

        $totalDebit  = collect($lines)->sum('debit');
        $totalCredit = collect($lines)->sum('credit');

        if (round($totalDebit, 2) !== round($totalCredit, 2)) {
            return back()->with('error', 'القيد غير متوازن في الملف.');
        }

        $action = $request->input('action', 'draft');
        $userId = Auth::id();
        $operationTypeId = $this->openingOperationTypeId();

        $journal = DB::transaction(function () use (
            $company, $defaultCurrencyCode, $fiscalYear, $entryDate,
            $lines, $totalDebit, $totalCredit, $userId, $action, $operationTypeId
        ) {
            $nextNumber  = (int) JournalEntry::max('id') + 1;
            $entryNumber = 'OB-IMP-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

            $journal = JournalEntry::create([
                'entry_number' => $entryNumber,
                'entry_date'   => $entryDate,
                'entry_type'   => self::ENTRY_TYPE_OPENING,

                'operation_type_id' => $operationTypeId,

                'currency_id'   => $company->currency_id,
                'exchange_rate' => 1,

                'description' => 'استيراد رصيد افتتاحي من ملف',

                'total_debit'  => $totalDebit,
                'total_credit' => $totalCredit,

                'posted'    => false,
                'posted_at' => null,
                'posted_by' => null,

                'fiscal_year_id' => $fiscalYear->id,

                'cancelled'  => false,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            $hasPartner   = Schema::hasColumn('journal_entry_lines','partner_id');
            $hasBaseDebit = Schema::hasColumn('journal_entry_lines','base_debit');
            $hasBaseCred  = Schema::hasColumn('journal_entry_lines','base_credit');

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

                if ($hasPartner)   $data['partner_id']  = $line['partner_id'];
                if ($hasBaseDebit) $data['base_debit']  = $line['base_debit'];
                if ($hasBaseCred)  $data['base_credit'] = $line['base_credit'];

                $journal->lines()->create($data);
            }

            if ($action === 'post') {
                $this->doPost($journal->id);
                $journal->refresh();
            }

            return $journal;
        });

        return redirect()->route('opening_balance.show', $journal->id)
            ->with('success', $action === 'post'
                ? "تم الاستيراد والترحيل. أسطر متجاهلة: $skipped"
                : "تم الاستيراد كمسودة. أسطر متجاهلة: $skipped"
            );
    }
}
