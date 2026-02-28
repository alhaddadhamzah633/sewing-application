<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\InventoryBalance;
use App\Models\InventoryTransaction;
use App\Models\InventoryTransactionLine;
use App\Models\SalesInvoice;
use App\Models\Setting;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SalesInvoiceStockController extends Controller
{
    /**
     * صرف مخزون فاتورة بيع (SALE_ISSUE)
     * - يحدث InventoryBalance (qty_on_hand/total_cost/avg_cost)
     * - يكتب cost_total في sales_invoice_lines
     */
    public function issue(SalesInvoice $sales_invoice): RedirectResponse
    {
        try {
            DB::transaction(function () use ($sales_invoice) {

                /** @var SalesInvoice $sales */
                $sales = SalesInvoice::lockForUpdate()
                    ->with(['lines.item', 'company.currency'])
                    ->findOrFail($sales_invoice->id);

                $settings = Setting::current();
                $company  = $sales->company ?: $this->currentCompany();

                if (!$company) {
                    throw new \RuntimeException('لا توجد شركة فعالة.');
                }

                $txDate = optional($sales->invoice_date)->format('Y-m-d') ?: now()->toDateString();
                $userId = Auth::id();

                // هل تم الصرف مسبقًا؟
                $exists = InventoryTransaction::query()
                    ->where('source_type', SalesInvoice::class)
                    ->where('source_id', $sales->id)
                    ->where('tx_type', InventoryTransaction::TYPE_SALE_ISSUE)
                    ->where('cancelled', false)
                    ->lockForUpdate()
                    ->first();

                if ($exists) {
                    throw new \RuntimeException('تم صرف المخزون لهذه الفاتورة مسبقًا.');
                }

                $warehouseId = $this->resolveWarehouseIdForSales($sales, $settings, $company);

                // إعدادات: السماح بالبيع بدون مخزون
                $allowNegative = (bool)($settings->allow_negative_stock ?? false);

                // إنشاء حركة صرف
                $tx = InventoryTransaction::create([
                    'company_id'  => $company->id,
                    'tx_number'   => $this->makeInventoryTxNumber('INV-SALE-'),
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

                    // نصرف فقط السطور التي لها item_id (مخزنية)
                    if (empty($line->item_id)) continue;

                    $qtyOut = (float)($line->quantity ?? 0);
                    if ($qtyOut <= 0) continue;

                    // الرصيد + التكلفة من InventoryBalance (متوسط مرجح)
                    $bal = InventoryBalance::query()
                        ->where('warehouse_id', $warehouseId)
                        ->where('item_id', $line->item_id)
                        ->lockForUpdate()
                        ->first();

                    $onHand = (float)($bal->qty_on_hand ?? 0);
                    $avgCost = (float)($bal->avg_cost ?? 0);

                    if (!$allowNegative && $onHand < $qtyOut) {
                        $itemName = $line->item?->name ?? ("Item #".$line->item_id);
                        throw new \RuntimeException("لا يوجد رصيد كافي للصنف: {$itemName}. المتاح={$onHand} والمطلوب={$qtyOut}");
                    }

                    $unitCost  = $avgCost; // متوسط مرجح
                    $lineCost  = round($qtyOut * $unitCost, 6);

                    // سطر حركة مخزون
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

                    // ✅ خزّن تكلفة هذا السطر في فاتورة البيع (للتقارير)
                    // موجود عندك cost_total في SalesInvoiceLine
                    $line->update([
                        'cost_total' => round($lineCost, 2),
                        'updated_by' => $userId,
                    ]);

                    // ✅ حدّث الرصيد (نقص)
                    $this->decreaseBalance($warehouseId, $line->item_id, $qtyOut, $lineCost);

                    $cogsTotal += $lineCost;
                }

                // (اختياري) خزّن tx id داخل sales_invoices إذا موجود عمود
                if (Schema::hasColumn('sales_invoices', 'inventory_transaction_id')) {
                    $sales->update([
                        'inventory_transaction_id' => $tx->id,
                        'updated_by' => $userId,
                    ]);
                }

                // لو ما فيه أي أصناف مخزنية، تظل COGS = 0 وهذا طبيعي
                // (مثلاً لو كل الفاتورة خدمات/تفصيل فقط)
            });

            return back()->with('success', 'تم صرف المخزون وحساب التكلفة بنجاح (SALE_ISSUE).');

        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // ---------------- Helpers ----------------

    protected function currentCompany(): ?Company
    {
        if (Auth::check() && !empty(Auth::user()->company_id)) {
            return Company::with('currency')->find(Auth::user()->company_id);
        }
        return Company::with('currency')->where('active', true)->orderBy('id')->first();
    }

    protected function makeInventoryTxNumber(string $prefix): string
    {
        $next = (int)InventoryTransaction::max('id') + 1;
        return $prefix . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    /**
     * اختيار المستودع:
     * 1) sales_invoices.warehouse_id إذا موجود
     * 2) settings.default_warehouse_id إذا موجود
     * 3) warehouse الافتراضي للشركة
     */
    protected function resolveWarehouseIdForSales(SalesInvoice $sales, Setting $settings, Company $company): int
    {
        // 1) من الفاتورة
        if (Schema::hasColumn('sales_invoices', 'warehouse_id') && !empty($sales->warehouse_id)) {
            return (int)$sales->warehouse_id;
        }

        // 2) من الإعدادات
        if (!empty($settings->default_warehouse_id)) {
            return (int)$settings->default_warehouse_id;
        }

        // 3) من مستودع افتراضي للشركة
        $wh = Warehouse::query()
            ->where('company_id', $company->id)
            ->where('active', true)
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->first();

        if (!$wh) {
            throw new \RuntimeException('لا يوجد مستودع فعّال. أنشئ مستودع أولاً.');
        }

        return (int)$wh->id;
    }

    /**
     * تحديث InventoryBalance عند الصرف:
     * - qty_on_hand -= qtyOut
     * - total_cost  -= issuedCost
     * - avg_cost = total_cost / qty_on_hand (إذا qty_on_hand != 0)
     */
    protected function decreaseBalance(int $warehouseId, int $itemId, float $qtyOut, float $issuedCost): void
    {
        $bal = InventoryBalance::query()
            ->where('warehouse_id', $warehouseId)
            ->where('item_id', $itemId)
            ->lockForUpdate()
            ->first();

        if (!$bal) {
            // إذا السماح بالسالب: أنشئ رصيد سالب
            $bal = InventoryBalance::create([
                'warehouse_id' => $warehouseId,
                'item_id'      => $itemId,
                'qty_on_hand'  => 0,
                'avg_cost'     => 0,
                'total_cost'   => 0,
            ]);
        }

        $oldQty  = (float)$bal->qty_on_hand;
        $oldCost = (float)$bal->total_cost;

        $newQty  = $oldQty - $qtyOut;
        $newCost = $oldCost - $issuedCost;

        $newAvg = ($newQty != 0) ? ($newCost / $newQty) : 0;

        $bal->update([
            'qty_on_hand' => round($newQty, 3),
            'total_cost'  => round($newCost, 6),
            'avg_cost'    => round($newAvg, 6),
        ]);
    }
}
