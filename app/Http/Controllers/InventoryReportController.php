<?php

namespace App\Http\Controllers;

use App\Models\InventoryBalance;
use App\Models\InventoryTransaction;
use App\Models\Item;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryReportController extends Controller
{
    /**
     * صفحة اختيار التقارير
     */
    public function index()
    {
        return view('inventory-reports.index');
    }

    /**
     * تقرير المخزون المنخفض
     */
    public function lowStock(Request $request)
    {
        $warehouseId = $request->get('warehouse_id', '');
        $itemGroupId = $request->get('item_group_id', '');

        $query = InventoryBalance::with(['item.group', 'warehouse'])
            ->whereColumn('qty_on_hand', '<=', DB::raw('COALESCE(items.min_stock_level, 0)'))
            ->join('items', 'inventory_balances.item_id', '=', 'items.id')
            ->select('inventory_balances.*');

        if ($warehouseId) {
            $query->where('inventory_balances.warehouse_id', $warehouseId);
        }

        if ($itemGroupId) {
            $query->where('items.item_group_id', $itemGroupId);
        }

        $lowStockItems = $query->orderBy('qty_on_hand', 'asc')->get();
        
        $warehouses = Warehouse::where('active', true)->orderBy('name')->get();
        $itemGroups = \App\Models\ItemGroup::where('active', true)->orderBy('name')->get();

        return view('inventory-reports.low-stock', compact('lowStockItems', 'warehouses', 'itemGroups', 'warehouseId', 'itemGroupId'));
    }

    /**
     * تقرير تقييم المخزون
     */
    public function valuation(Request $request)
    {
        $warehouseId = $request->get('warehouse_id', '');
        $itemGroupId = $request->get('item_group_id', '');

        $query = InventoryBalance::with(['item.group', 'warehouse'])
            ->join('items', 'inventory_balances.item_id', '=', 'items.id')
            ->select(
                'inventory_balances.*',
                'items.name as item_name',
                'items.item_group_id'
            );

        if ($warehouseId) {
            $query->where('inventory_balances.warehouse_id', $warehouseId);
        }

        if ($itemGroupId) {
            $query->where('items.item_group_id', $itemGroupId);
        }

        $balances = $query->get();
        
        // تجميع حسب المجموعة
        $groupedBalances = $balances->groupBy(function($balance) {
            return $balance->item->group->name ?? 'غير مصنف';
        });

        $warehouses = Warehouse::where('active', true)->orderBy('name')->get();
        $itemGroups = \App\Models\ItemGroup::where('active', true)->orderBy('name')->get();

        $totalValue = $balances->sum('total_cost');
        $totalCount = $balances->sum('qty_on_hand');

        return view('inventory-reports.valuation', compact(
            'groupedBalances',
            'warehouses',
            'itemGroups',
            'warehouseId',
            'itemGroupId',
            'totalValue',
            'totalCount'
        ));
    }

    /**
     * تقرير حركة صنف محدد
     */
    public function itemMovement(Request $request)
    {
        $itemId = $request->get('item_id', '');
        $warehouseId = $request->get('warehouse_id', '');
        $dateFrom = $request->get('date_from', now()->subMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $items = Item::where('active', true)->orderBy('name')->get();
        $warehouses = Warehouse::where('active', true)->orderBy('name')->get();

        $movements = collect();
        $item = null;
        $openingBalance = 0;
        $totalIn = 0;
        $totalOut = 0;

        if ($itemId) {
            $item = Item::with('group')->findOrFail($itemId);
            
            // حساب الرصيد الافتتاحي قبل الفترة
            $openingBalance = InventoryTransaction::join('inventory_transaction_lines as itl', 'inventory_transactions.id', '=', 'itl.inventory_transaction_id')
                ->where('itl.item_id', $itemId)
                ->when($warehouseId, function($q) use ($warehouseId) {
                    return $q->where('itl.warehouse_id', $warehouseId);
                })
                ->where('inventory_transactions.tx_date', '<', $dateFrom)
                ->select(
                    DB::raw('SUM(itl.qty_in) as total_in'),
                    DB::raw('SUM(itl.qty_out) as total_out')
                )
                ->first();
            
            $openingBalance = ($openingBalance->total_in ?? 0) - ($openingBalance->total_out ?? 0);

            // جلب الحركات خلال الفترة
            $movements = DB::table('inventory_transaction_lines as itl')
                ->join('inventory_transactions as it', 'itl.inventory_transaction_id', '=', 'it.id')
                ->where('itl.item_id', $itemId)
                ->when($warehouseId, function($q) use ($warehouseId) {
                    return $q->where('itl.warehouse_id', $warehouseId);
                })
                ->whereBetween('it.tx_date', [$dateFrom, $dateTo])
                ->select(
                    'it.tx_number',
                    'it.tx_date',
                    'it.tx_type',
                    'it.notes',
                    'itl.qty_in',
                    'itl.qty_out',
                    'itl.unit_cost',
                    'itl.total_cost',
                    'itl.warehouse_id'
                )
                ->orderBy('it.tx_date', 'asc')
                ->orderBy('it.id', 'asc')
                ->get();

            $totalIn = $movements->sum('qty_in');
            $totalOut = $movements->sum('qty_out');
        }

        return view('inventory-reports.item-movement', compact(
            'items',
            'warehouses',
            'itemId',
            'warehouseId',
            'dateFrom',
            'dateTo',
            'movements',
            'item',
            'openingBalance',
            'totalIn',
            'totalOut'
        ));
    }

    /**
     * تقرير ملخص المخزون
     */
    public function summary()
    {
        // إجمالي قيمة المخزون
        $totalInventoryValue = InventoryBalance::sum('total_cost');
        
        // عدد الأصناف
        $totalItems = InventoryBalance::count();
        
        // عدد الأصناف المنخفضة
        $lowStockCount = InventoryBalance::whereColumn('qty_on_hand', '<=', DB::raw('COALESCE((SELECT min_stock_level FROM items WHERE id = inventory_balances.item_id), 0)'))
            ->count();
        
        // توزيع المخزون حسب المجموعة
        $inventoryByGroup = DB::table('inventory_balances as ib')
            ->join('items', 'ib.item_id', '=', 'items.id')
            ->join('item_groups', 'items.item_group_id', '=', 'item_groups.id')
            ->select(
                'item_groups.name as group_name',
                DB::raw('SUM(ib.qty_on_hand) as total_qty'),
                DB::raw('SUM(ib.total_cost) as total_value'),
                DB::raw('COUNT(DISTINCT ib.item_id) as item_count')
            )
            ->groupBy('item_groups.id', 'item_groups.name')
            ->orderBy('total_value', 'desc')
            ->get();
        
        // توزيع المخزون حسب المستودع
        $inventoryByWarehouse = DB::table('inventory_balances')
            ->join('warehouses', 'inventory_balances.warehouse_id', '=', 'warehouses.id')
            ->select(
                'warehouses.name as warehouse_name',
                DB::raw('SUM(qty_on_hand) as total_qty'),
                DB::raw('SUM(total_cost) as total_value'),
                DB::raw('COUNT(DISTINCT item_id) as item_count')
            )
            ->groupBy('warehouses.id', 'warehouses.name')
            ->orderBy('total_value', 'desc')
            ->get();
        
        // آخر 10 حركات
        $recentTransactions = InventoryTransaction::with(['lines.item', 'lines.warehouse'])
            ->orderBy('tx_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        return view('inventory-reports.summary', compact(
            'totalInventoryValue',
            'totalItems',
            'lowStockCount',
            'inventoryByGroup',
            'inventoryByWarehouse',
            'recentTransactions'
        ));
    }

    /**
     * تصدير تقرير إلى Excel
     */
    public function export(Request $request, $reportType)
    {
        // يمكنك إضافة منطق التصدير هنا
        $fileName = 'inventory-report-' . $reportType . '-' . date('Y-m-d') . '.xlsx';
        return response()->download(storage_path('app/' . $fileName));
    }
}