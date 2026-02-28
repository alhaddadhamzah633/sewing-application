<?php

namespace App\Http\Controllers;

    use App\Models\InventoryTransaction;
use App\Models\Account;
use App\Models\Company;
use App\Models\DetailInvoice;
use App\Models\FiscalYear;
use App\Models\InvoicePayment;
use App\Models\JournalEntry;
use App\Models\OperationType;
use App\Models\SalesInvoice;
use App\Models\SalesInvoiceLine;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
 use Illuminate\Http\Request;
 use App\Models\InventoryBalance;
use App\Models\InventoryTransactionLine;
use App\Models\Warehouse;
class SalesInvoiceController extends Controller
{
    private const ENTRY_TYPE_NORMAL = 'NORMAL';

   

public function index(Request $request)
{
    $q = trim((string)$request->get('q', ''));
    $status = $request->get('status');
    $transferred = $request->get('transferred'); // 1|0|null
    $dateFrom = $request->get('date_from');
    $dateTo   = $request->get('date_to');

    $query = SalesInvoice::query()
        ->with(['customer', 'detailInvoice'])
        ->orderByDesc('id');

    if ($q !== '') {
        $query->where(function ($w) use ($q) {
            $w->where('invoice_number', 'like', "%{$q}%")
              ->orWhereHas('customer', function ($c) use ($q) {
                  $c->where('name', 'like', "%{$q}%");
              })
              ->orWhereHas('detailInvoice', function ($d) use ($q) {
                  $d->where('invoice_number', 'like', "%{$q}%");
              });
        });
    }

    if (!empty($status)) {
        $query->where('status', $status);
    }

    if ($transferred === '1' || $transferred === '0') {
        $query->where('transferred', $transferred === '1');
    }

    if (!empty($dateFrom)) {
        $query->whereDate('invoice_date', '>=', $dateFrom);
    }

    if (!empty($dateTo)) {
        $query->whereDate('invoice_date', '<=', $dateTo);
    }

    $salesInvoices = $query->paginate(20)->withQueryString();

    $statusOptions = [
        'DRAFT'   => 'مسودة',
        'PARTIAL' => 'مدفوعة جزئيًا',
        'PAID'    => 'مدفوعة',
    ];

    return view('sales_invoices.index', compact('salesInvoices', 'statusOptions'));
}

    /**
     * (1) توليد فاتورة بيع Draft من فاتورة المقاسات (مرة واحدة)
     */
    public function generateFromDetailInvoice(DetailInvoice $detail_invoice): RedirectResponse
    {
        try {
            $sales = DB::transaction(function () use ($detail_invoice) {

                $invoice = DetailInvoice::lockForUpdate()
                    ->with(['customer', 'orderItems.item', 'orderItems.accessories', 'payments'])
                    ->findOrFail($detail_invoice->id);

                $existing = SalesInvoice::where('detail_invoice_id', $invoice->id)->first();
                if ($existing) {
                    return $existing;
                }

                $company = $this->currentCompany();
                if (!$company) {
                    throw new \RuntimeException('لا توجد شركة فعالة.');
                }

                $currencyId = $company->currency_id;
                $userId = Auth::id();

                $ordersTotal = (float)$invoice->orderItems->sum('total');
                $accessoriesTotal = (float)$invoice->orderItems->flatMap->accessories->sum('total');

                $subtotal = $ordersTotal + $accessoriesTotal;

                $discount = 0.0;
                $tax = 0.0;
                if ($invoice->payments && $invoice->payments->count() > 0) {
                    $p = $invoice->payments->sortByDesc('id')->first();
                    $discount = (float)($p->discount ?? 0);
                    $tax      = (float)($p->tax ?? 0);
                }

                $total = max(0, $subtotal - $discount + $tax);

                $paid = (float)$invoice->payments()
                    ->where('status', '!=', InvoicePayment::STATUS_CANCELLED)
                    ->sum('paid_amount');

                $remaining = max(0, $total - $paid);

                $status = 'DRAFT';
                if ($remaining <= 0 && $total > 0) $status = 'PAID';
                elseif ($paid > 0) $status = 'PARTIAL';

                $sales = SalesInvoice::create([
                    'detail_invoice_id' => $invoice->id,
                    'invoice_number'    => $this->makeSalesInvoiceNumber(),
                    'invoice_date'      => optional($invoice->date)->format('Y-m-d') ?: now()->toDateString(),

                    'customer_id' => $invoice->customer_id,
                    'company_id'  => $company->id,
                    'currency_id' => $currencyId,

                    'orders_total'      => $ordersTotal,
                    'accessories_total' => $accessoriesTotal,
                    'subtotal'          => $subtotal,
                    'discount'          => $discount,
                    'tax'               => $tax,
                    'total'             => $total,

                    'paid_amount'      => $paid,
                    'remaining_amount' => $remaining,

                    'status'      => $status,
                    'transferred' => false,

                    'created_by' => $userId,
                    'updated_by' => $userId,
                ]);

                foreach ($invoice->orderItems as $oi) {

                    SalesInvoiceLine::create([
                        'sales_invoice_id' => $sales->id,
                        'line_type'        => 'ITEM',
                        'order_item_id'    => $oi->id,
                        'item_id'          => $oi->item_id,
                        'description'      => $oi->item?->name ? ($oi->item->name . " ({$oi->order_number})") : "OrderItem #{$oi->id}",
                        'quantity'         => (float)($oi->quantity ?? 0),
                        'unit_price'       => (float)($oi->price ?? 0),
                        'total'            => (float)($oi->total ?? 0),
                        'created_by'       => $userId,
                        'updated_by'       => $userId,
                    ]);

                    foreach ($oi->accessories as $acc) {
                        SalesInvoiceLine::create([
                            'sales_invoice_id'   => $sales->id,
                            'line_type'          => 'ACCESSORY',
                            'order_item_id'      => $oi->id,
                            'order_accessory_id' => $acc->id,
                            'item_id'            => null,
                            'description'        => 'Accessory #' . $acc->id,
                            'quantity'           => (float)($acc->quantity ?? 0),
                            'unit_price'         => (float)($acc->price ?? 0),
                            'total'              => (float)($acc->total ?? 0),
                            'created_by'         => $userId,
                            'updated_by'         => $userId,
                        ]);
                    }
                }

                return $sales;
            });

            return redirect()
                ->route('sales-invoices.show', $sales->id)
                ->with('success', 'تم توليد فاتورة البيع كمسودة (بدون قيود محاسبية).');

        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * (2) إنشاء قيدين Draft (مبيعات + COGS) — لا يتم Posted هنا
     */
    public function transferAccounting(SalesInvoice $sales_invoice): RedirectResponse
    {
        try {
            DB::transaction(function () use ($sales_invoice) {

                $sales = SalesInvoice::lockForUpdate()
                    ->with(['detailInvoice', 'lines.item'])
                    ->findOrFail($sales_invoice->id);

                if ($sales->transferred) {
                    throw new \RuntimeException('تم إنشاء القيود لهذه الفاتورة مسبقًا.');
                }

                $company = $this->currentCompany();
                if (!$company || !$company->currency_id) {
                    throw new \RuntimeException('لا توجد شركة/عملة افتراضية.');
                }

                $settings = Setting::current();

                // ✅ أهم نقطة: الحسابات تؤخذ من settings
                $arId    = $this->requiredAccountId($settings->customer_account_id, 'حساب ذمم العملاء (customer_account_id)');
                $salesId = $this->requiredAccountId($settings->sales_revenue_account_id, 'حساب المبيعات (sales_revenue_account_id)');

                $invId  = $this->requiredAccountId($settings->inventory_account_id, 'حساب المخزون (inventory_account_id)');
                $cogsId = $this->requiredAccountId($settings->cogs_account_id, 'حساب تكلفة المبيعات (cogs_account_id)');

                $discountId = null;
                if (!empty($settings->sales_discount_account_id)) {
                    $discountId = $this->requiredAccountId($settings->sales_discount_account_id, 'حساب خصم المبيعات (sales_discount_account_id)');
                }

                $entryDate = optional($sales->invoice_date)->format('Y-m-d') ?: now()->toDateString();

                $fiscalYear = $this->openFiscalYearFor($company, $entryDate);
                if (!$fiscalYear) {
                    throw new \RuntimeException('لا توجد سنة مالية مفتوحة تغطي تاريخ فاتورة البيع.');
                }

                $currencyCode = $company->currency?->code ?? ($settings->default_currency ?: 'SAR');
                $userId = Auth::id();

                // مبالغ الفاتورة
                $subtotal = (float)$sales->subtotal;
                $discount = (float)$sales->discount;
                $tax      = (float)$sales->tax;
                $total    = (float)$sales->total;

                $hasTax = $tax > 0;

                // VAT account مطلوب فقط إذا في ضريبة فعلاً
                $vatId = null;
                if ($hasTax) {
                    $vatId = $this->requiredAccountId($settings->vat_output_account_id, 'حساب ضريبة المخرجات (vat_output_account_id)');
                }

                // الخصم: إذا يوجد حساب خصم -> سطر مستقل
                $useDiscountAccount = ($discount > 0 && $discountId);

                $salesRevenueAmount = $useDiscountAccount
                    ? $subtotal
                    : max(0, $subtotal - $discount);

                $arAmount = $total;

                $salesEntryTotal = $useDiscountAccount
                    ? ($arAmount + $discount)
                    : $arAmount;

                // operation type IDs
                $salesOpTypeId = $this->operationTypeId('sales_invoice') ?? $this->dailyOperationTypeId();
                $cogsOpTypeId  = $this->operationTypeId('sales_invoice_cogs') ?? $this->dailyOperationTypeId();

                $dueDate = $entryDate; // ✅ due_date مخفي = تاريخ القيد

                // ---------------- قيد المبيعات (Draft) ----------------
                $salesEntry = JournalEntry::create([
                    'entry_number' => $this->makeEntryNumber('JV-SI-'),
                    'entry_date'   => $entryDate,
                    'entry_type'   => self::ENTRY_TYPE_NORMAL,

                    'operation_type_id' => $salesOpTypeId,

                    'source_type' => SalesInvoice::class,
                    'source_id'   => $sales->id,

                    'currency_id'   => $company->currency_id,
                    'exchange_rate' => 1,

                    'description' => "قيد مبيعات - فاتورة بيع {$sales->invoice_number}",

                    'total_debit'  => $salesEntryTotal,
                    'total_credit' => $salesEntryTotal,

                    'posted'    => false,
                    'posted_at' => null,
                    'posted_by' => null,

                    'fiscal_year_id' => $fiscalYear->id,

                    'cancelled'  => false,
                    'created_by' => $userId,
                    'updated_by' => $userId,
                ]);

                // Dr AR
                $this->createLine($salesEntry, [
                    'account_id'    => $arId,
                    'description'   => "ذمم العملاء - فاتورة {$sales->invoice_number}",
                    'debit'         => $arAmount,
                    'credit'        => 0,
                    'base_debit'    => $arAmount,
                    'base_credit'   => 0,
                    'currency_code' => $currencyCode,
                    'exchange_rate' => 1,
                    'due_date'      => $dueDate,
                    'line_status'   => 'normal',
                    'created_by'    => $userId,
                    'updated_by'    => $userId,
                ]);

                // Dr Discount (اختياري)
                if ($useDiscountAccount) {
                    $this->createLine($salesEntry, [
                        'account_id'    => $discountId,
                        'description'   => "خصم مبيعات - فاتورة {$sales->invoice_number}",
                        'debit'         => $discount,
                        'credit'        => 0,
                        'base_debit'    => $discount,
                        'base_credit'   => 0,
                        'currency_code' => $currencyCode,
                        'exchange_rate' => 1,
                        'due_date'      => $dueDate,
                        'line_status'   => 'normal',
                        'created_by'    => $userId,
                        'updated_by'    => $userId,
                    ]);
                }

                // Cr Sales
                $this->createLine($salesEntry, [
                    'account_id'    => $salesId,
                    'description'   => "مبيعات - فاتورة {$sales->invoice_number}",
                    'debit'         => 0,
                    'credit'        => $salesRevenueAmount,
                    'base_debit'    => 0,
                    'base_credit'   => $salesRevenueAmount,
                    'currency_code' => $currencyCode,
                    'exchange_rate' => 1,
                    'due_date'      => $dueDate,
                    'line_status'   => 'normal',
                    'created_by'    => $userId,
                    'updated_by'    => $userId,
                ]);

                // Cr VAT (اختياري)
                if ($hasTax) {
                    $this->createLine($salesEntry, [
                        'account_id'    => $vatId,
                        'description'   => "ضريبة مخرجات - فاتورة {$sales->invoice_number}",
                        'debit'         => 0,
                        'credit'        => $tax,
                        'base_debit'    => 0,
                        'base_credit'   => $tax,
                        'currency_code' => $currencyCode,
                        'exchange_rate' => 1,
                        'due_date'      => $dueDate,
                        'line_status'   => 'normal',
                        'created_by'    => $userId,
                        'updated_by'    => $userId,
                    ]);
                }

                // ---------------- قيد المخزون/COGS (Draft) ----------------
              $cogsTotal = $this->createSaleIssueAndGetCogs($sales, $settings, $company, $entryDate);

                $allowZeroCogs = (bool)($settings->allow_zero_cogs ?? false);

                if ($cogsTotal <= 0 && !$allowZeroCogs) {
                    throw new \RuntimeException(
                        'لا يمكن إنشاء قيد المخزون/تكلفة المبيعات لأن تكلفة الأصناف غير متوفرة. ' .
                        'أضف عمود cost_price (أو ما يعادله) في items أو فعّل allow_zero_cogs من الإعدادات.'
                    );
                }

                $cogsEntry = JournalEntry::create([
                    'entry_number' => $this->makeEntryNumber('JV-COGS-'),
                    'entry_date'   => $entryDate,
                    'entry_type'   => self::ENTRY_TYPE_NORMAL,

                    'operation_type_id' => $cogsOpTypeId,

                    'source_type' => SalesInvoice::class,
                    'source_id'   => $sales->id,

                    'currency_id'   => $company->currency_id,
                    'exchange_rate' => 1,

                    'description' => "قيد مخزون/تكلفة مبيعات - فاتورة بيع {$sales->invoice_number}",

                    'total_debit'  => $cogsTotal,
                    'total_credit' => $cogsTotal,

                    'posted'    => false,
                    'posted_at' => null,
                    'posted_by' => null,

                    'fiscal_year_id' => $fiscalYear->id,

                    'cancelled'  => false,
                    'created_by' => $userId,
                    'updated_by' => $userId,
                ]);

                // Dr COGS
                $this->createLine($cogsEntry, [
                    'account_id'    => $cogsId,
                    'description'   => "تكلفة مبيعات - فاتورة {$sales->invoice_number}",
                    'debit'         => $cogsTotal,
                    'credit'        => 0,
                    'base_debit'    => $cogsTotal,
                    'base_credit'   => 0,
                    'currency_code' => $currencyCode,
                    'exchange_rate' => 1,
                    'due_date'      => $dueDate,
                    'line_status'   => 'normal',
                    'created_by'    => $userId,
                    'updated_by'    => $userId,
                ]);

                // Cr Inventory
                $this->createLine($cogsEntry, [
                    'account_id'    => $invId,
                    'description'   => "تخفيض مخزون - فاتورة {$sales->invoice_number}",
                    'debit'         => 0,
                    'credit'        => $cogsTotal,
                    'base_debit'    => 0,
                    'base_credit'   => $cogsTotal,
                    'currency_code' => $currencyCode,
                    'exchange_rate' => 1,
                    'due_date'      => $dueDate,
                    'line_status'   => 'normal',
                    'created_by'    => $userId,
                    'updated_by'    => $userId,
                ]);

                // تحديث فاتورة البيع
                $updateData = [
                    'transferred' => true,
                    'updated_by'  => $userId,
                ];

                // mode من settings بدل config
                $linkMode = (string)($settings->sales_invoice_link_mode ?? 'poly');

                if ($linkMode === 'hybrid') {
                    if (Schema::hasColumn('sales_invoices', 'sales_journal_entry_id')) {
                        $updateData['sales_journal_entry_id'] = $salesEntry->id;
                    }
                    if (Schema::hasColumn('sales_invoices', 'cogs_journal_entry_id')) {
                        $updateData['cogs_journal_entry_id'] = $cogsEntry->id;
                    }
                }

                $sales->update($updateData);

                // (اختياري) تمييز فاتورة المقاسات
                if ($sales->detailInvoice) {
                    $sales->detailInvoice->update(['transferred' => true]);
                }
            });

            return back()->with('success', 'تم إنشاء قيدين محاسبيين (مسودة). يقوم المحاسب بترحيلهما لاحقًا.');

        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function show(SalesInvoice $sales_invoice)
    {
        $sales_invoice->load([
            'detailInvoice',
            'customer',
            'lines.item',
            'journalEntries',
            'journalEntries.lines',
        ]);

        return view('sales_invoices.show', ['salesInvoice' => $sales_invoice]);
    }

    // ---------------- Helpers ----------------

    protected function currentCompany(): ?Company
    {
        if (Auth::check() && !empty(Auth::user()->company_id)) {
            return Company::with('currency')->find(Auth::user()->company_id);
        }

        return Company::with('currency')->where('active', true)->orderBy('id')->first();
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

    protected function dailyOperationTypeId(): ?int
    {
        if (!Schema::hasTable('operation_types')) return null;

        return OperationType::query()
            ->where('model_name', 'daily_journal')
            ->orWhere('name', 'قيد يومية')
            ->value('id');
    }

    protected function operationTypeId(string $modelName): ?int
    {
        if (!Schema::hasTable('operation_types')) return null;

        return OperationType::query()
            ->where('model_name', $modelName)
            ->value('id');
    }

    protected function makeSalesInvoiceNumber(): string
    {
        $next = (int)SalesInvoice::max('id') + 1;
        return 'SI-' . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    protected function makeEntryNumber(string $prefix): string
    {
        $next = (int)JournalEntry::max('id') + 1;
        return $prefix . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    protected function requiredAccountId($accountId, string $label): int
    {
        $id = (int)($accountId ?? 0);
        if ($id <= 0) {
            throw new \RuntimeException("يرجى ضبط {$label} من شاشة الإعدادات.");
        }

        $acc = Account::find($id);
        if (!$acc) {
            throw new \RuntimeException("الحساب المحدد غير موجود: {$label} (ID={$id}).");
        }

        return $acc->id;
    }

    protected function createLine(JournalEntry $entry, array $data): void
    {
        $hasDueDate    = Schema::hasColumn('journal_entry_lines', 'due_date');
        $hasBaseDebit  = Schema::hasColumn('journal_entry_lines', 'base_debit');
        $hasBaseCredit = Schema::hasColumn('journal_entry_lines', 'base_credit');

        if (!$hasDueDate) unset($data['due_date']);
        if (!$hasBaseDebit) unset($data['base_debit']);
        if (!$hasBaseCredit) unset($data['base_credit']);

        $entry->lines()->create($data);
    }

    protected function calculateCogsTotal(SalesInvoice $sales): float
    {
        $total = 0.0;

        foreach ($sales->lines as $line) {
            if ($line->line_type !== 'ITEM') continue;
            if (!$line->item) continue;

            $cost = $this->itemCost($line->item);
            $qty  = (float)($line->quantity ?? 0);

            $total += ($cost * $qty);
        }

        return round($total, 2);
    }

    protected function itemCost($item): float
    {
        $candidates = ['cost_price', 'cost', 'avg_cost', 'purchase_price'];

        foreach ($candidates as $col) {
            if (Schema::hasTable('items') && Schema::hasColumn('items', $col)) {
                return (float)($item->{$col} ?? 0);
            }
        }

        return 0.0;
    }


protected function ensureSaleIssueAndGetCogs(SalesInvoice $sales, Setting $settings, Company $company, string $txDate): float
{
    // هل يوجد صرف سابق؟
    $tx = InventoryTransaction::query()
        ->where('source_type', SalesInvoice::class)
        ->where('source_id', $sales->id)
        ->where('tx_type', InventoryTransaction::TYPE_SALE_ISSUE)
        ->where('cancelled', false)
        ->lockForUpdate()
        ->first();

    if (!$tx) {
        // إذا ما تبغى كنترول منفصل: نفّذ نفس منطق الصرف هنا
        // الأفضل: استدعاء نفس المنطق (نسخه كـ service)، لكن حالياً بنادي الكنترول بشكل غير مباشر غير مناسب.
        // لذلك: انسخ/انقل منطق issue إلى private method داخل هذا الكنترول.
        throw new \RuntimeException('لم يتم صرف المخزون لهذه الفاتورة. نفّذ SALE_ISSUE أولاً أو اجعله تلقائيًا داخل الترحيل.');
    }

    return (float)$tx->lines()->sum('total_cost');
}

protected function createSaleIssueAndGetCogs(SalesInvoice $sales, Setting $settings, Company $company, string $txDate): float
{
    $userId = Auth::id();

    // منع التكرار
    $exists = InventoryTransaction::query()
        ->where('source_type', SalesInvoice::class)
        ->where('source_id', $sales->id)
        ->where('tx_type', InventoryTransaction::TYPE_SALE_ISSUE)
        ->where('cancelled', false)
        ->lockForUpdate()
        ->first();

    if ($exists) {
        return (float)$exists->lines()->sum('total_cost');
    }

    // تحديد المستودع
    $warehouseId = null;

    if (Schema::hasColumn('sales_invoices', 'warehouse_id') && !empty($sales->warehouse_id)) {
        $warehouseId = (int)$sales->warehouse_id;
    } elseif (!empty($settings->default_warehouse_id)) {
        $warehouseId = (int)$settings->default_warehouse_id;
    } else {
        $wh = Warehouse::query()
            ->where('company_id', $company->id)
            ->where('active', true)
            ->orderByDesc('is_default')->orderBy('id')
            ->first();

        if (!$wh) throw new \RuntimeException('لا يوجد مستودع فعّال.');
        $warehouseId = (int)$wh->id;
    }

    $allowNegative = (bool)($settings->allow_negative_stock ?? false);

    $tx = InventoryTransaction::create([
        'company_id'  => $company->id,
        'tx_number'   => 'INV-SALE-' . str_pad(((int)InventoryTransaction::max('id') + 1), 6, '0', STR_PAD_LEFT),
        'tx_date'     => $txDate,
        'tx_type'     => InventoryTransaction::TYPE_SALE_ISSUE,
        'source_type' => SalesInvoice::class,
        'source_id'   => $sales->id,
        'posted'      => true,
        'posted_at'   => now(),
        'posted_by'   => $userId,
        'cancelled'   => false,
        'notes'       => "صرف مخزون فاتورة بيع {$sales->invoice_number}",
        'created_by'  => $userId,
        'updated_by'  => $userId,
    ]);

    $cogsTotal = 0.0;

    foreach ($sales->lines as $line) {
        if (empty($line->item_id)) continue;

        $qtyOut = (float)($line->quantity ?? 0);
        if ($qtyOut <= 0) continue;

        $bal = InventoryBalance::query()
            ->where('warehouse_id', $warehouseId)
            ->where('item_id', $line->item_id)
            ->lockForUpdate()
            ->first();

        $onHand  = (float)($bal->qty_on_hand ?? 0);
        $avgCost = (float)($bal->avg_cost ?? 0);

        if (!$allowNegative && $onHand < $qtyOut) {
            $itemName = $line->item?->name ?? ("Item #".$line->item_id);
            throw new \RuntimeException("لا يوجد رصيد كافي للصنف: {$itemName}. المتاح={$onHand} والمطلوب={$qtyOut}");
        }

        $unitCost = $avgCost;
        $lineCost = round($qtyOut * $unitCost, 6);

        InventoryTransactionLine::create([
            'inventory_transaction_id' => $tx->id,
            'warehouse_id' => $warehouseId,
            'item_id'      => $line->item_id,
            'description'  => $line->description ?? ("Sale {$sales->invoice_number}"),
            'qty_in'       => 0,
            'qty_out'      => $qtyOut,
            'unit_cost'    => $unitCost,
            'total_cost'   => $lineCost,
            'created_by'   => $userId,
            'updated_by'   => $userId,
        ]);

        // خزّن تكلفة السطر داخل فاتورة البيع
        $line->update([
            'cost_total' => round($lineCost, 2),
            'updated_by' => $userId,
        ]);

        // تحديث الرصيد
        if (!$bal) {
            $bal = InventoryBalance::create([
                'warehouse_id' => $warehouseId,
                'item_id'      => $line->item_id,
                'qty_on_hand'  => 0,
                'avg_cost'     => 0,
                'total_cost'   => 0,
            ]);
        }

        $newQty  = (float)$bal->qty_on_hand - $qtyOut;
        $newCost = (float)$bal->total_cost - $lineCost;
        $newAvg  = ($newQty != 0) ? ($newCost / $newQty) : 0;

        $bal->update([
            'qty_on_hand' => round($newQty, 3),
            'total_cost'  => round($newCost, 6),
            'avg_cost'    => round($newAvg, 6),
        ]);

        $cogsTotal += $lineCost;
    }

    return round($cogsTotal, 2);
}

}
