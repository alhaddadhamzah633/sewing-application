<?php

namespace App\Http\Controllers;

use App\Models\InventoryTransaction;
use App\Models\InventoryTransactionLine;
use App\Models\InventoryBalance;
use App\Models\Item;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockTransferController extends Controller
{
    /**
     * عرض قائمة التحويلات
     */
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));
        $status = $request->get('status', '');
        $fromWarehouse = $request->get('from_warehouse', '');
        $toWarehouse = $request->get('to_warehouse', '');

        $query = InventoryTransaction::with(['lines.item', 'lines.warehouse'])
            ->where('tx_type', InventoryTransaction::TYPE_TRANSFER)
            ->orderBy('tx_date', 'desc')
            ->orderBy('id', 'desc');

        if ($q) {
            $query->where('tx_number', 'like', "%{$q}%");
        }

        if ($status && $status !== 'all') {
            if ($status === 'completed') {
                $query->where('notes', 'like', '%مكتمل%');
            } else {
                $query->where('notes', 'not like', '%مكتمل%');
            }
        }

        $transfers = $query->paginate(20)->withQueryString();
        
        $warehouses = Warehouse::where('active', true)->orderBy('name')->get();

        return view('stock-transfers.index', compact('transfers', 'warehouses', 'q', 'status', 'fromWarehouse', 'toWarehouse'));
    }

    /**
     * عرض نموذج إنشاء تحويل جديد
     */
    public function create()
    {
        $warehouses = Warehouse::where('active', true)->orderBy('name')->get();
        $items = Item::with('group')->where('active', true)->orderBy('name')->get();

        return view('stock-transfers.create', compact('warehouses', 'items'));
    }

    /**
     * حفظ التحويل الجديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'from_warehouse_id' => 'required|exists:warehouses,id',
            'to_warehouse_id' => 'required|exists:warehouses,id|different:from_warehouse_id',
            'transfer_date' => 'required|date',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.001',
        ], [
            'from_warehouse_id.required' => 'يرجى اختيار المستودع المصدر',
            'to_warehouse_id.required' => 'يرجى اختيار المستودع الهدف',
            'to_warehouse_id.different' => 'يجب أن يكون المستودع الهدف مختلف عن المصدر',
            'transfer_date.required' => 'يرجى تحديد تاريخ التحويل',
            'items.*.item_id.required' => 'يرجى اختيار الصنف',
            'items.*.quantity.required' => 'يرجى إدخال الكمية',
        ]);

        try {
            DB::beginTransaction();

            $userId = Auth::id();
            $fromWarehouseId = $request->from_warehouse_id;
            $toWarehouseId = $request->to_warehouse_id;

            // التحقق من توفر الكمية في المستودع المصدر
            foreach ($request->items as $itemData) {
                $balance = InventoryBalance::where('warehouse_id', $fromWarehouseId)
                    ->where('item_id', $itemData['item_id'])
                    ->first();

                if (!$balance || $balance->qty_on_hand < $itemData['quantity']) {
                    $item = Item::find($itemData['item_id']);
                    throw new \Exception("الكمية غير متوفرة للصنف: {$item->name}");
                }
            }

            // إنشاء رقم تحويل فريد
            $lastTransfer = InventoryTransaction::where('tx_number', 'like', 'TRF-%')
                ->where('tx_type', InventoryTransaction::TYPE_TRANSFER)
                ->orderBy('id', 'desc')
                ->first();
            
            $sequence = $lastTransfer ? intval(substr($lastTransfer->tx_number, 4)) + 1 : 1;
            $txNumber = 'TRF-' . str_pad($sequence, 6, '0', STR_PAD_LEFT);

            // إنشاء حركة التحويل
            $transfer = InventoryTransaction::create([
                'tx_number' => $txNumber,
                'tx_date' => $request->transfer_date,
                'tx_type' => InventoryTransaction::TYPE_TRANSFER,
                'posted' => true,
                'posted_at' => now(),
                'posted_by' => $userId,
                'notes' => "تحويل من {$request->from_warehouse_name} إلى {$request->to_warehouse_name}",
                'created_by' => $userId,
            ]);

            // إنشاء حركات الخروج من المستودع المصدر
            foreach ($request->items as $itemData) {
                $item = Item::findOrFail($itemData['item_id']);
                $quantity = (float)$itemData['quantity'];
                
                // الحصول على متوسط التكلفة من المستودع المصدر
                $sourceBalance = InventoryBalance::where('warehouse_id', $fromWarehouseId)
                    ->where('item_id', $item->id)
                    ->first();
                
                $unitCost = $sourceBalance ? $sourceBalance->avg_cost : 0;
                $totalCost = round($quantity * $unitCost, 6);

                // خروج من المستودع المصدر
                InventoryTransactionLine::create([
                    'inventory_transaction_id' => $transfer->id,
                    'warehouse_id' => $fromWarehouseId,
                    'item_id' => $item->id,
                    'description' => "تحويل إلى {$request->to_warehouse_name} - {$item->name}",
                    'qty_in' => 0,
                    'qty_out' => $quantity,
                    'unit_cost' => $unitCost,
                    'total_cost' => $totalCost,
                    'created_by' => $userId,
                ]);

                // تحديث رصيد المستودع المصدر (خصم)
                $sourceBalance->qty_on_hand -= $quantity;
                $sourceBalance->total_cost = round($sourceBalance->qty_on_hand * $sourceBalance->avg_cost, 6);
                $sourceBalance->save();

                // دخول للمستودع الهدف
                $targetBalance = InventoryBalance::where('warehouse_id', $toWarehouseId)
                    ->where('item_id', $item->id)
                    ->first();

                if ($targetBalance) {
                    // تحديث الرصيد الحالي
                    $oldQty = $targetBalance->qty_on_hand;
                    $oldCost = $targetBalance->total_cost;
                    
                    $targetBalance->qty_on_hand += $quantity;
                    $targetBalance->avg_cost = ($oldCost + $totalCost) / ($oldQty + $quantity);
                    $targetBalance->total_cost = round($targetBalance->qty_on_hand * $targetBalance->avg_cost, 6);
                    $targetBalance->save();
                } else {
                    // إنشاء رصيد جديد
                    InventoryBalance::create([
                        'warehouse_id' => $toWarehouseId,
                        'item_id' => $item->id,
                        'qty_on_hand' => $quantity,
                        'avg_cost' => $unitCost,
                        'total_cost' => $totalCost,
                    ]);
                }

                // دخول للمستودع الهدف
                InventoryTransactionLine::create([
                    'inventory_transaction_id' => $transfer->id,
                    'warehouse_id' => $toWarehouseId,
                    'item_id' => $item->id,
                    'description' => "تحويل من {$request->from_warehouse_name} - {$item->name}",
                    'qty_in' => $quantity,
                    'qty_out' => 0,
                    'unit_cost' => $unitCost,
                    'total_cost' => $totalCost,
                    'created_by' => $userId,
                ]);
            }

            DB::commit();

            return redirect()->route('stock-transfers.show', $transfer->id)
                ->with('success', 'تم إنشاء التحويل بنجاح.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في إنشاء التحويل: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * عرض تفاصيل التحويل
     */
    public function show(InventoryTransaction $stockTransfer)
    {
        if ($stockTransfer->tx_type !== InventoryTransaction::TYPE_TRANSFER) {
            abort(404);
        }

        $stockTransfer->load([
            'lines.item.group',
            'lines.warehouse',
            'poster'
        ]);

        return view('stock-transfers.show', compact('stockTransfer'));
    }

    /**
     * إلغاء التحويل (عكس الحركة)
     */
    public function cancel(InventoryTransaction $stockTransfer)
    {
        if ($stockTransfer->tx_type !== InventoryTransaction::TYPE_TRANSFER) {
            abort(404);
        }

        try {
            DB::beginTransaction();

            // عكس جميع حركات التحويل
            foreach ($stockTransfer->lines as $line) {
                if ($line->qty_out > 0) {
                    // إعادة الكمية للمستودع المصدر
                    $balance = InventoryBalance::where('warehouse_id', $line->warehouse_id)
                        ->where('item_id', $line->item_id)
                        ->first();
                    
                    if ($balance) {
                        $balance->qty_on_hand += $line->qty_out;
                        $balance->total_cost = round($balance->qty_on_hand * $balance->avg_cost, 6);
                        $balance->save();
                    }
                } elseif ($line->qty_in > 0) {
                    // خصم الكمية من المستودع الهدف
                    $balance = InventoryBalance::where('warehouse_id', $line->warehouse_id)
                        ->where('item_id', $line->item_id)
                        ->first();
                    
                    if ($balance) {
                        $balance->qty_on_hand -= $line->qty_in;
                        if ($balance->qty_on_hand <= 0) {
                            $balance->delete();
                        } else {
                            $balance->total_cost = round($balance->qty_on_hand * $balance->avg_cost, 6);
                            $balance->save();
                        }
                    }
                }
            }

            // حذف حركات التحويل
            $stockTransfer->lines()->delete();
            
            // حذف التحويل
            $stockTransfer->delete();

            DB::commit();

            return redirect()->route('stock-transfers.index')
                ->with('success', 'تم إلغاء التحويل بنجاح.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في إلغاء التحويل: ' . $e->getMessage());
            
            return back()->with('error', 'حدث خطأ أثناء إلغاء التحويل.');
        }
    }
}