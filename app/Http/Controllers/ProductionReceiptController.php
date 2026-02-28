<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\InventoryBalance;
use App\Models\InventoryTransaction;
use App\Models\InventoryTransactionLine;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * استلام المنتج النهائي من الإنتاج (إيصال إنتاج)
 * يزيد رصيد الصنف في المستودع المحدد.
 */
class ProductionReceiptController extends Controller
{
    public function create(OrderItem $orderItem)
    {
        if (empty($orderItem->item_id)) {
            return redirect()->back()->with('error', 'الطلب غير مرتبط بصنف نهائي.');
        }

        $item = $orderItem->item;
        if (!$item) {
            return redirect()->back()->with('error', 'صنف الطلب غير موجود.');
        }

        $warehouses = Warehouse::where('active', true)->orderBy('name')->get();
        $defaultCost = (float) ($item->avg_cost ?? $item->cost_price ?? 0);

        return view('production.receipt.create', compact('orderItem', 'warehouses', 'defaultCost'));
    }

    public function store(Request $request, OrderItem $orderItem)
    {
        if (empty($orderItem->item_id)) {
            return back()->with('error', 'الطلب غير مرتبط بصنف نهائي.');
        }

        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit_cost' => 'nullable|numeric|min:0',
        ]);

        $quantity = (float) $request->quantity;
        $unitCost = (float) ($request->unit_cost ?? 0);
        $totalCost = round($quantity * $unitCost, 6);
        $userId = Auth::id();

        try {
            DB::beginTransaction();

            $txNumber = 'PROD-RCP-' . date('Ymd') . '-' . str_pad($orderItem->id, 6, '0', STR_PAD_LEFT);

            $transaction = InventoryTransaction::create([
                'tx_number' => $txNumber,
                'tx_date' => now(),
                'tx_type' => InventoryTransaction::TYPE_PRODUCTION_RECEIPT,
                'source_type' => OrderItem::class,
                'source_id' => $orderItem->id,
                'posted' => true,
                'posted_at' => now(),
                'posted_by' => $userId,
                'notes' => "استلام منتج نهائي من الإنتاج - الطلب: {$orderItem->order_number}",
                'created_by' => $userId,
            ]);

            InventoryTransactionLine::create([
                'inventory_transaction_id' => $transaction->id,
                'warehouse_id' => $request->warehouse_id,
                'item_id' => $orderItem->item_id,
                'description' => "استلام من إنتاج - {$orderItem->order_number}",
                'qty_in' => $quantity,
                'qty_out' => 0,
                'unit_cost' => $unitCost,
                'total_cost' => $totalCost,
                'created_by' => $userId,
            ]);

            $balance = InventoryBalance::where('warehouse_id', $request->warehouse_id)
                ->where('item_id', $orderItem->item_id)
                ->first();

            if ($balance) {
                $oldQty = (float) $balance->qty_on_hand;
                $oldTotal = (float) $balance->total_cost;
                $balance->qty_on_hand = round($oldQty + $quantity, 6);
                $balance->total_cost = round($oldTotal + $totalCost, 6);
                $balance->avg_cost = $balance->qty_on_hand > 0
                    ? round($balance->total_cost / $balance->qty_on_hand, 6)
                    : 0;
                $balance->save();
            } else {
                InventoryBalance::create([
                    'warehouse_id' => $request->warehouse_id,
                    'item_id' => $orderItem->item_id,
                    'qty_on_hand' => $quantity,
                    'avg_cost' => $unitCost,
                    'total_cost' => $totalCost,
                ]);
            }

            DB::commit();

            return redirect()->route('detail-invoices.show', $orderItem->detail_invoice_id)
                ->with('success', 'تم تسجيل استلام المنتج النهائي بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Production receipt error: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }
}
