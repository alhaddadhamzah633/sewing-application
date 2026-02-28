<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\DetailInvoice;
use App\Models\FiscalYear;
use App\Models\InvoicePayment;
use App\Models\JournalEntry;
use App\Models\OperationType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SalesInvoicePostingController extends Controller
{
    private const ENTRY_TYPE = 'NORMAL';

    public function transfer(Request $request, DetailInvoice $detail_invoice)
    {
        try {
            DB::transaction(function () use ($detail_invoice) {

                $invoice = DetailInvoice::query()
                    ->with(['orderItems.item', 'payments'])
                    ->lockForUpdate()
                    ->findOrFail($detail_invoice->id);

                if ((bool)$invoice->transferred) {
                    throw new \RuntimeException('هذه الفاتورة مُرحّلة محاسبيًا بالفعل.');
                }

                $already = JournalEntry::query()
                    ->where('source_type', DetailInvoice::class)
                    ->where('source_id', $invoice->id)
                    ->exists();

                if ($already) {
                    throw new \RuntimeException('يوجد قيود محاسبية مرتبطة بهذه الفاتورة بالفعل (source_type/source_id).');
                }

                $company = $this->currentCompany();
                if (!$company || !$company->currency?->code) {
                    throw new \RuntimeException('لا توجد شركة/عملة افتراضية للشركة.');
                }

                $currencyCode = $company->currency->code;
                $entryDate = optional($invoice->date)->format('Y-m-d') ?: now()->toDateString();

                $fy = $this->openFiscalYearFor($company, $entryDate);
                if (!$fy) {
                    throw new \RuntimeException('لا توجد سنة مالية مفتوحة تغطي تاريخ الفاتورة.');
                }

                $acc = $this->accountsOrFail();

                // =========================
                // (A) قيد المبيعات/الذمم
                // =========================
                [$salesAmount, $tax, $finalTotal] = $this->resolveSalesAmounts($invoice);

                // إذا توجد ضريبة لازم حساب ضريبة مخرجات
                if ($tax > 0 && empty($acc['vat_out'])) {
                    throw new \RuntimeException('يوجد ضريبة على الفاتورة ولكن لم يتم تحديد حساب ضريبة المخرجات في الإعدادات.');
                }

                $salesEntry = JournalEntry::create([
                    'entry_number' => 'TMP',
                    'entry_date'   => $entryDate,
                    'entry_type'   => self::ENTRY_TYPE,

                    'operation_type_id' => $this->salesInvoiceOperationTypeId(),

                    'source_type'  => DetailInvoice::class,
                    'source_id'    => $invoice->id,

                    'cost_center_id' => null,

                    'currency_id'   => $company->currency_id,
                    'exchange_rate' => 1,

                    'description'   => 'قيد فاتورة بيع رقم: ' . ($invoice->invoice_number ?? $invoice->id),

                    'total_debit'   => $finalTotal,
                    'total_credit'  => $finalTotal,

                    'posted'        => true,
                    'posted_at'     => now(),
                    'posted_by'     => Auth::id(),

                    'fiscal_year_id'=> $fy->id,

                    'cancelled'     => false,
                    'created_by'    => Auth::id(),
                    'updated_by'    => Auth::id(),
                ]);

                $salesEntry->update([
                    'entry_number' => $this->makeEntryNumberById('SI-', $salesEntry->id),
                ]);

                // 1) ذمم العملاء (مدين)
                $this->addLine($salesEntry, [
                    'account_id'    => $acc['ar'],
                    'description'   => 'ذمم العملاء',
                    'debit'         => $finalTotal,
                    'credit'        => 0,
                    'currency_code' => $currencyCode,
                    'exchange_rate' => 1,
                    'due_date'      => $entryDate, // ✅ تاريخ الاستحقاق = تاريخ القيد
                    'partner_id'    => null,
                ]);

                // 2) المبيعات (دائن)
                $this->addLine($salesEntry, [
                    'account_id'    => $acc['sales'],
                    'description'   => 'المبيعات',
                    'debit'         => 0,
                    'credit'        => $salesAmount,
                    'currency_code' => $currencyCode,
                    'exchange_rate' => 1,
                    'due_date'      => $entryDate,
                    'partner_id'    => null,
                ]);

                // 3) ✅ سطر الضريبة فقط إذا tax > 0
                if ($tax > 0) {
                    $this->addLine($salesEntry, [
                        'account_id'    => $acc['vat_out'],
                        'description'   => 'ضريبة مخرجات',
                        'debit'         => 0,
                        'credit'        => $tax,
                        'currency_code' => $currencyCode,
                        'exchange_rate' => 1,
                        'due_date'      => $entryDate,
                        'partner_id'    => null,
                    ]);
                }

                // =========================
                // (B) قيد المخزون/التكلفة
                // =========================
                $cost = $this->computeInvoiceCostOrFail($invoice);

                $cogsEntry = JournalEntry::create([
                    'entry_number' => 'TMP',
                    'entry_date'   => $entryDate,
                    'entry_type'   => self::ENTRY_TYPE,

                    'operation_type_id' => $this->salesInvoiceCogsOperationTypeId(),

                    'source_type'  => DetailInvoice::class,
                    'source_id'    => $invoice->id,

                    'cost_center_id' => null,

                    'currency_id'   => $company->currency_id,
                    'exchange_rate' => 1,

                    'description'   => 'قيد تكلفة مبيعات/مخزون لفاتورة: ' . ($invoice->invoice_number ?? $invoice->id),

                    'total_debit'   => $cost,
                    'total_credit'  => $cost,

                    'posted'        => true,
                    'posted_at'     => now(),
                    'posted_by'     => Auth::id(),

                    'fiscal_year_id'=> $fy->id,

                    'cancelled'     => false,
                    'created_by'    => Auth::id(),
                    'updated_by'    => Auth::id(),
                ]);

                $cogsEntry->update([
                    'entry_number' => $this->makeEntryNumberById('SI-COGS-', $cogsEntry->id),
                ]);

                // مدين: تكلفة المبيعات
                $this->addLine($cogsEntry, [
                    'account_id'    => $acc['cogs'],
                    'description'   => 'تكلفة مبيعات',
                    'debit'         => $cost,
                    'credit'        => 0,
                    'currency_code' => $currencyCode,
                    'exchange_rate' => 1,
                    'due_date'      => $entryDate,
                    'partner_id'    => null,
                ]);

                // دائن: المخزون
                $this->addLine($cogsEntry, [
                    'account_id'    => $acc['inventory'],
                    'description'   => 'مخزون',
                    'debit'         => 0,
                    'credit'        => $cost,
                    'currency_code' => $currencyCode,
                    'exchange_rate' => 1,
                    'due_date'      => $entryDate,
                    'partner_id'    => null,
                ]);

                $invoice->update([
                    'transferred' => true,
                ]);
            });

            return back()->with('success', 'تم إنشاء قيدين للفاتورة: (مبيعات/ذمم) + (تكلفة/مخزون) بنجاح.');

        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // =========================
    // ✅ حساب صافي المبيعات والضريبة (اختياري)
    // =========================
    protected function resolveSalesAmounts(DetailInvoice $invoice): array
    {
        // إذا يوجد InvoicePayment نأخذ الضريبة منه
        $lastPay = $invoice->payments()
            ->where('status', '!=', InvoicePayment::STATUS_CANCELLED)
            ->latest('id')
            ->first();

        if ($lastPay) {
            $salesAmount = (float)($lastPay->invoice_value ?? 0);
            $tax         = (float)($lastPay->tax ?? 0);
        } else {
            // لا يوجد ضريبة (افتراضي) + صافي المبيعات = إجمالي الأصناف والخدمات
            $salesAmount = (float)($invoice->total_amount ?? 0);
            $tax         = 0.0;
        }

        $salesAmount = round($salesAmount, 2);
        $tax         = round($tax, 2);

        if ($salesAmount <= 0) {
            throw new \RuntimeException('قيمة الفاتورة (صافي المبيعات) صفر أو غير صالحة.');
        }
        if ($tax < 0) {
            throw new \RuntimeException('قيمة الضريبة غير صالحة.');
        }

        // ✅ الإجمالي النهائي = صافي المبيعات + الضريبة (حتى لو لا توجد ضريبة)
        $finalTotal = round($salesAmount + $tax, 2);

        return [$salesAmount, $tax, $finalTotal];
    }

    // ============================================================
    // Helpers (كما هي)
    // ============================================================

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
        if (!Schema::hasTable('fiscal_years')) return null;

        return FiscalYear::query()
            ->where('company_id', $company->id)
            ->where('is_closed', false)
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->first();
    }

    protected function salesInvoiceOperationTypeId(): ?int
    {
        if (!Schema::hasTable('operation_types')) return null;

        return OperationType::query()
            ->where('model_name', 'sales_invoice')
            ->orWhere('name', 'فاتورة بيع')
            ->value('id');
    }

    protected function salesInvoiceCogsOperationTypeId(): ?int
    {
        if (!Schema::hasTable('operation_types')) return null;

        return OperationType::query()
            ->where('model_name', 'sales_invoice_cogs')
            ->orWhere('name', 'تكلفة مبيعات')
            ->value('id');
    }

    protected function makeEntryNumberById(string $prefix, int $id): string
    {
        return $prefix . str_pad((string)$id, 6, '0', STR_PAD_LEFT);
    }

    protected function accountsOrFail(): array
    {
        $accounts = (array) config('accounting.accounts', []);

        foreach (['ar','sales','inventory','cogs'] as $k) {
            if (empty($accounts[$k])) {
                throw new \RuntimeException("لم يتم تحديد حساب الربط المطلوب: $k داخل config/accounting.php أو env.");
            }
        }

        // vat_out اختياري (نستخدمه فقط إذا tax > 0)
        return $accounts;
    }

    protected function addLine(JournalEntry $entry, array $line): void
    {
        $userId = Auth::id();
        $debit  = (float)($line['debit'] ?? 0);
        $credit = (float)($line['credit'] ?? 0);

        $payload = [
            'account_id'    => $line['account_id'],
            'description'   => $line['description'] ?? null,
            'debit'         => $debit,
            'credit'        => $credit,
            'currency_code' => $line['currency_code'],
            'exchange_rate' => (float)($line['exchange_rate'] ?? 1),
            'line_status'   => 'normal',
            'created_by'    => $userId,
            'updated_by'    => $userId,
        ];

        if (Schema::hasColumn('journal_entry_lines', 'partner_id')) {
            $payload['partner_id'] = $line['partner_id'] ?? null;
        }

        if (Schema::hasColumn('journal_entry_lines', 'due_date')) {
            $payload['due_date'] = $line['due_date'] ?? null;
        }

        if (Schema::hasColumn('journal_entry_lines', 'base_debit')) {
            $payload['base_debit'] = (float)($line['base_debit'] ?? $debit);
        }

        if (Schema::hasColumn('journal_entry_lines', 'base_credit')) {
            $payload['base_credit'] = (float)($line['base_credit'] ?? $credit);
        }

        if (Schema::hasColumn('journal_entry_lines', 'cost_center_id')) {
            $payload['cost_center_id'] = $line['cost_center_id'] ?? null;
        }

        $entry->lines()->create($payload);
    }

    protected function computeInvoiceCostOrFail(DetailInvoice $invoice): float
    {
        // إذا تم صرف المنتجات، نستخدم تكلفة حركة الصرف الفعلية (من المخزون)
        if ($invoice->products_issued) {
            $transaction = \App\Models\InventoryTransaction::query()
                ->where('source_type', DetailInvoice::class)
                ->where('source_id', $invoice->id)
                ->where('tx_type', \App\Models\InventoryTransaction::TYPE_SALE_ISSUE)
                ->with('lines')
                ->first();

            if ($transaction && $transaction->lines->isNotEmpty()) {
                $costFromIssue = (float) $transaction->lines->sum('total_cost');
                if ($costFromIssue > 0) {
                    return round($costFromIssue, 2);
                }
            }

            $setting = \App\Models\Setting::current();
            if (!empty($setting->allow_zero_cogs)) {
                return 0.0;
            }
        }

        // الرجوع لحساب التكلفة من الأصناف (لل فواتير لم يُصرف لها مخزون بعد)
        $total = 0.0;
        $missing = [];

        foreach ($invoice->orderItems as $oi) {
            if (empty($oi->item_id)) continue;

            $qty = (float)($oi->quantity ?? 0);
            if ($qty <= 0) continue;

            $item = $oi->item;
            if (!$item) {
                $missing[] = "ItemID={$oi->item_id}";
                continue;
            }

            $unitCost = null;
            foreach (['cost_price','avg_cost','cost','purchase_price'] as $field) {
                if (isset($item->$field) && $item->$field !== null && $item->$field !== '') {
                    $unitCost = (float)$item->$field;
                    break;
                }
            }

            if ($unitCost === null) {
                $missing[] = $item->name ?? ("ItemID={$item->id}");
                continue;
            }

            $total += ($qty * $unitCost);
        }

        if (!empty($missing)) {
            throw new \RuntimeException('لا يمكن إنشاء قيد المخزون لأن تكلفة بعض الأصناف غير معرفة: ' . implode(', ', $missing));
        }

        $total = round($total, 2);
        if ($total <= 0) {
            throw new \RuntimeException('قيمة تكلفة الفاتورة = 0. تأكد أن الأصناف المخزنية لها تكلفة.');
        }

        return $total;
    }
}
