<?php

namespace App\Http\Controllers;

use App\Models\DetailInvoice;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;

/**
 * التقارير المالية والمحاسبية
 */
class FinancialReportController extends Controller
{
    /**
     * صفحة اختيار التقارير المالية
     */
    public function index()
    {
        return view('financial-reports.index');
    }

    /**
     * تقرير تكلفة المبيعات وهامش الربح (فواتير تم صرف منتجاتها)
     */
    public function salesCostMargin(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $customerId = $request->get('customer_id', '');

        $query = DetailInvoice::with(['customer', 'orderItems'])
            ->where('products_issued', true)
            ->whereBetween('issued_at', [$startDate, $endDate]);

        if ($customerId !== '') {
            $query->where('customer_id', $customerId);
        }

        $invoices = $query->orderBy('issued_at', 'desc')->get();

        $rows = [];
        foreach ($invoices as $inv) {
            $revenue = (float) ($inv->total_amount ?? 0);
            $cost = 0.0;
            $tx = InventoryTransaction::query()
                ->where('source_type', DetailInvoice::class)
                ->where('source_id', $inv->id)
                ->where('tx_type', InventoryTransaction::TYPE_SALE_ISSUE)
                ->with('lines')
                ->first();
            if ($tx && $tx->lines->isNotEmpty()) {
                $cost = (float) $tx->lines->sum('total_cost');
            }
            $profit = $revenue - $cost;
            $marginPct = $revenue > 0 ? round($profit / $revenue * 100, 1) : 0;

            $rows[] = (object) [
                'invoice' => $inv,
                'revenue' => $revenue,
                'cost' => $cost,
                'profit' => $profit,
                'margin_pct' => $marginPct,
            ];
        }

        $totals = (object) [
            'revenue' => array_sum(array_map(fn($r) => $r->revenue, $rows)),
            'cost' => array_sum(array_map(fn($r) => $r->cost, $rows)),
            'profit' => array_sum(array_map(fn($r) => $r->profit, $rows)),
        ];
        if ($totals->revenue > 0) {
            $totals->margin_pct = round($totals->profit / $totals->revenue * 100, 1);
        } else {
            $totals->margin_pct = 0;
        }

        $customers = \App\Models\Customer::where('active', true)->orderBy('name')->get();

        return view('financial-reports.sales-cost-margin', compact(
            'rows',
            'totals',
            'customers',
            'startDate',
            'endDate',
            'customerId'
        ));
    }
}
