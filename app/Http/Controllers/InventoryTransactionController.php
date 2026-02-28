<?php

namespace App\Http\Controllers;

use App\Models\InventoryTransaction;
use App\Models\InventoryTransactionLine;
use App\Models\Item;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryTransactionController extends Controller
{
    /**
     * عرض قائمة حركات المخزون
     */
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));
        $txType = $request->get('tx_type', '');
        $warehouseId = $request->get('warehouse_id', '');
        $itemId = $request->get('item_id', '');
        $dateFrom = $request->get('date_from', '');
        $dateTo = $request->get('date_to', '');

        $query = InventoryTransaction::with(['lines.item', 'lines.warehouse', 'poster'])
            ->orderBy('tx_date', 'desc')
            ->orderBy('id', 'desc');

        // بحث برقم الحركة أو الملاحظات
        if ($q) {
            $query->where(function($w) use ($q) {
                $w->where('tx_number', 'like', "%{$q}%")
                  ->orWhere('notes', 'like', "%{$q}%");
            });
        }

        // فلتر حسب نوع الحركة
        if ($txType && $txType !== 'all') {
            $query->where('tx_type', $txType);
        }

        // فلتر حسب المستودع
        if ($warehouseId) {
            $query->whereHas('lines', function($q) use ($warehouseId) {
                $q->where('warehouse_id', $warehouseId);
            });
        }

        // فلتر حسب الصنف
        if ($itemId) {
            $query->whereHas('lines', function($q) use ($itemId) {
                $q->where('item_id', $itemId);
            });
        }

        // فلتر حسب التاريخ
        if ($dateFrom) {
            $query->where('tx_date', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->where('tx_date', '<=', $dateTo);
        }

        $transactions = $query->paginate(20)->withQueryString();
        
        $warehouses = Warehouse::where('active', true)->orderBy('name')->get();
        $items = Item::where('active', true)->orderBy('name')->get();

        return view('inventory-transactions.index', compact(
            'transactions', 
            'warehouses', 
            'items', 
            'q', 
            'txType', 
            'warehouseId', 
            'itemId', 
            'dateFrom', 
            'dateTo'
        ));
    }

    /**
     * عرض تفاصيل حركة مخزون محددة
     */
    public function show(InventoryTransaction $inventoryTransaction)
    {
        $inventoryTransaction->load([
            'lines.item.group',
            'lines.warehouse',
            'poster',
            'source'
        ]);

        return view('inventory-transactions.show', compact('inventoryTransaction'));
    }

    /**
     * طباعة حركة مخزون
     */
    public function print(InventoryTransaction $inventoryTransaction)
    {
        $inventoryTransaction->load(['lines.item', 'lines.warehouse', 'poster']);
        
        return view('inventory-transactions.print', compact('inventoryTransaction'));
    }

    /**
     * تصدير حركات المخزون إلى Excel
     */
    public function export(Request $request)
    {
        // يمكنك إضافة منطق التصدير هنا
        return response()->download(storage_path('app/inventory-transactions.xlsx'));
    }
}