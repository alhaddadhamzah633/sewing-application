<?php

namespace App\Http\Controllers;

use App\Models\InventoryBalance;
use App\Models\Item;
use App\Models\ItemGroup;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryBalanceController extends Controller
{
    /**
     * عرض قائمة أرصدة المخزون
     */
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));
        $warehouseId = $request->get('warehouse_id', '');
        $itemGroupId = $request->get('item_group_id', '');
        $showLowStock = $request->get('show_low_stock', '');
        $sortBy = $request->get('sort_by', 'item_name');
        $sortOrder = $request->get('sort_order', 'asc');

        // استعلام الأرصدة مع التحميل المسبق
        $query = InventoryBalance::with(['item.group', 'warehouse'])
            ->select('inventory_balances.*')
            ->addSelect(DB::raw('items.name as item_name'))
            ->join('items', 'inventory_balances.item_id', '=', 'items.id')
            ->orderBy($sortBy, $sortOrder);

        // بحث باسم الصنف أو الكود
        if ($q) {
            $query->where(function($w) use ($q) {
                $w->where('items.name', 'like', "%{$q}%")
                  ->orWhere('items.barcode', 'like', "%{$q}%");
            });
        }

        // فلتر حسب المستودع
        if ($warehouseId) {
            $query->where('inventory_balances.warehouse_id', $warehouseId);
        }

        // فلتر حسب مجموعة الصنف
        if ($itemGroupId) {
            $query->where('items.item_group_id', $itemGroupId);
        }

        // عرض الأصناف المنخفضة فقط
        if ($showLowStock) {
            $query->where('inventory_balances.qty_on_hand', '<=', DB::raw('items.min_stock_level'));
        }

        $balances = $query->paginate(30)->withQueryString();
        
        $warehouses = Warehouse::where('active', true)->orderBy('name')->get();
        $itemGroups = ItemGroup::where('active', true)->orderBy('name')->get();

        // حسابات ملخصة
        $totalItems = $balances->count();
        $totalValue = $balances->sum('total_cost');
        $lowStockCount = $balances->where('qty_on_hand', '<=', function($balance) {
            return $balance->item->min_stock_level ?? 0;
        })->count();

        return view('inventory-balances.index', compact(
            'balances',
            'warehouses',
            'itemGroups',
            'q',
            'warehouseId',
            'itemGroupId',
            'showLowStock',
            'sortBy',
            'sortOrder',
            'totalItems',
            'totalValue',
            'lowStockCount'
        ));
    }

    /**
     * عرض تفاصيل رصيد صنف محدد
     */
    public function show(InventoryBalance $inventoryBalance)
    {
        $inventoryBalance->load([
            'item.group',
            'warehouse',
            'item' => function($q) {
                $q->withCount(['purchaseLines', 'orderItems']);
            }
        ]);

        // جلب آخر 10 حركات لهذا الصنف في هذا المستودع
        $recentTransactions = DB::table('inventory_transaction_lines as itl')
            ->join('inventory_transactions as it', 'itl.inventory_transaction_id', '=', 'it.id')
            ->where('itl.item_id', $inventoryBalance->item_id)
            ->where('itl.warehouse_id', $inventoryBalance->warehouse_id)
            ->select(
                'it.tx_number',
                'it.tx_date',
                'it.tx_type',
                'itl.qty_in',
                'itl.qty_out',
                'itl.unit_cost',
                'itl.total_cost',
                'it.notes'
            )
            ->orderBy('it.tx_date', 'desc')
            ->orderBy('it.id', 'desc')
            ->limit(10)
            ->get();

        return view('inventory-balances.show', compact('inventoryBalance', 'recentTransactions'));
    }

    /**
     * تصدير أرصدة المخزون إلى Excel
     */
    public function export(Request $request)
    {
        // يمكنك إضافة منطق التصدير هنا
        return response()->download(storage_path('app/inventory-balances.xlsx'));
    }

    /**
     * تحديث الحد الأدنى للمخزون (AJAX)
     */
    public function updateMinStock(Request $request, InventoryBalance $inventoryBalance)
    {
        $request->validate([
            'min_stock_level' => 'required|numeric|min:0'
        ]);

        $inventoryBalance->item()->update([
            'min_stock_level' => $request->min_stock_level
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الحد الأدنى للمخزون بنجاح'
        ]);
    }
}