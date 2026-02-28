<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\InventoryBalance;
use App\Models\InventoryTransaction;
use App\Models\InventoryTransactionLine;
use App\Models\LengthEncoding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProductionMaterialIssueController extends Controller
{
    /**
     * عرض صفحة صرف المواد لأمر إنتاج
     */
    public function create(OrderItem $orderItem)
    {
        // التحقق من أن المواد لم تُصرف مسبقًا
        if ($orderItem->materials_issued) {
            return redirect()->back()->with('error', 'تم صرف المواد لهذا الطلب مسبقًا.');
        }

        // حساب استهلاك القماش من ترميز الأطوال
        $lengthEncoding = LengthEncoding::where('detail_type_id', $orderItem->detail_type_id)
            ->whereRaw('? BETWEEN from_length AND to_length', [$orderItem->length_cm ?? 0])
            ->first();

        $fabricConsumption = $lengthEncoding 
            ? ($orderItem->quantity * $lengthEncoding->single_width_fabric_consumption)
            : 0;

        // جلب أرصدة القماش المتاحة
        $fabricBalances = InventoryBalance::with(['item.group', 'warehouse'])
            ->whereHas('item', function($q) {
                $q->where('is_fabric', true);
            })
            ->where('qty_on_hand', '>', 0)
            ->orderBy('qty_on_hand', 'desc')
            ->get();

        // جلب أرصدة الإكسسوارات المتاحة
        $accessoryBalances = InventoryBalance::with(['item.group', 'warehouse'])
            ->whereHas('item', function($q) {
                $q->where('is_fabric', false);
            })
            ->where('qty_on_hand', '>', 0)
            ->orderBy('item_id')
            ->get();

        return view('production.material-issue.create', compact(
            'orderItem',
            'fabricConsumption',
            'lengthEncoding',
            'fabricBalances',
            'accessoryBalances'
        ));
    }

    /**
     * تنفيذ صرف المواد
     */
    public function store(Request $request, OrderItem $orderItem)
    {
        // التحقق من عدم صرف المواد مسبقًا
        if ($orderItem->materials_issued) {
            return back()->with('error', 'تم صرف المواد مسبقًا لهذا الطلب.');
        }

        $request->validate([
            'fabric_balance_id' => 'required|exists:inventory_balances,id',
            'fabric_quantity' => 'required|numeric|min:0.01',
            'accessories' => 'array',
            'accessories.*.balance_id' => 'required_with:accessories|exists:inventory_balances,id',
            'accessories.*.quantity' => 'required_with:accessories|numeric|min:0.01',
        ]);

        try {
            DB::beginTransaction();

            $userId = Auth::id();
            $warehouseId = $request->fabric_warehouse_id;

            // 1. التحقق من توفر الكمية
            $fabricBalance = InventoryBalance::findOrFail($request->fabric_balance_id);
            if ($fabricBalance->qty_on_hand < $request->fabric_quantity) {
                throw new \Exception("الكمية غير متوفرة للقماش: {$fabricBalance->item->name}");
            }

            // 2. إنشاء حركة صرف إنتاج
            $txNumber = 'PROD-ISSUE-' . date('Ymd') . '-' . str_pad($orderItem->id, 6, '0', STR_PAD_LEFT);
            
            $transaction = InventoryTransaction::create([
                'tx_number' => $txNumber,
                'tx_date' => now(),
                'tx_type' => InventoryTransaction::TYPE_PRODUCTION_ISSUE,
                'source_type' => OrderItem::class,
                'source_id' => $orderItem->id,
                'posted' => true,
                'posted_at' => now(),
                'posted_by' => $userId,
                'notes' => "صرف مواد لإنتاج ثياب - الطلب: {$orderItem->order_number}",
                'created_by' => $userId,
            ]);

            // 3. صرف القماش
            $fabricLine = InventoryTransactionLine::create([
                'inventory_transaction_id' => $transaction->id,
                'warehouse_id' => $fabricBalance->warehouse_id,
                'item_id' => $fabricBalance->item_id,
                'description' => "صرف قماش لإنتاج ثوب - {$orderItem->order_number}",
                'qty_in' => 0,
                'qty_out' => $request->fabric_quantity,
                'unit_cost' => $fabricBalance->avg_cost,
                'total_cost' => round($request->fabric_quantity * $fabricBalance->avg_cost, 6),
                'created_by' => $userId,
            ]);

            // تحديث رصيد القماش
            $fabricBalance->qty_on_hand -= $request->fabric_quantity;
            $fabricBalance->total_cost = round($fabricBalance->qty_on_hand * $fabricBalance->avg_cost, 6);
            $fabricBalance->save();

            // 4. صرف الإكسسوارات (إن وجدت)
            $accessoryLines = [];
            if ($request->accessories) {
                foreach ($request->accessories as $accessory) {
                    if (empty($accessory['balance_id']) || empty($accessory['quantity'])) continue;
                    
                    $accBalance = InventoryBalance::findOrFail($accessory['balance_id']);
                    
                    if ($accBalance->qty_on_hand < $accessory['quantity']) {
                        throw new \Exception("الكمية غير متوفرة للإكسسوار: {$accBalance->item->name}");
                    }

                    $accessoryLines[] = InventoryTransactionLine::create([
                        'inventory_transaction_id' => $transaction->id,
                        'warehouse_id' => $accBalance->warehouse_id,
                        'item_id' => $accBalance->item_id,
                        'description' => "صرف إكسسوار لإنتاج ثوب - {$orderItem->order_number}",
                        'qty_in' => 0,
                        'qty_out' => $accessory['quantity'],
                        'unit_cost' => $accBalance->avg_cost,
                        'total_cost' => round($accessory['quantity'] * $accBalance->avg_cost, 6),
                        'created_by' => $userId,
                    ]);

                    // تحديث رصيد الإكسسوار
                    $accBalance->qty_on_hand -= $accessory['quantity'];
                    $accBalance->total_cost = round($accBalance->qty_on_hand * $accBalance->avg_cost, 6);
                    $accBalance->save();
                }
            }

            // 5. تحديث حالة الطلب
            $orderItem->update([
                'materials_issued' => true,
                'issued_at' => now(),
                'issued_by' => $userId,
                'fabric_consumption_meters' => $request->fabric_quantity,
                'fabric_roll_id' => $request->fabric_roll_id ?? null,
            ]);

            DB::commit();

            return redirect()->route('detail-invoices.show', $orderItem->detail_invoice_id)
                ->with('success', 'تم صرف المواد بنجاح. يمكن الآن البدء في عملية القص والخياطة.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في صرف المواد: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ أثناء صرف المواد: ' . $e->getMessage());
        }
    }

    /**
     * إلغاء صرف المواد (عكس الحركة)
     */
    public function cancel(OrderItem $orderItem)
    {
        if (!$orderItem->materials_issued) {
            return back()->with('error', 'لم يتم صرف مواد لهذا الطلب.');
        }

        try {
            DB::beginTransaction();

            // البحث عن حركة الصرف المرتبطة
            $transaction = InventoryTransaction::where('source_type', OrderItem::class)
                ->where('source_id', $orderItem->id)
                ->where('tx_type', InventoryTransaction::TYPE_PRODUCTION_ISSUE)
                ->first();

            if (!$transaction) {
                throw new \Exception('لم يتم العثور على حركة الصرف المرتبطة.');
            }

            // عكس كل سطر في الحركة
            foreach ($transaction->lines as $line) {
                $balance = InventoryBalance::where('warehouse_id', $line->warehouse_id)
                    ->where('item_id', $line->item_id)
                    ->first();

                if ($balance) {
                    // إعادة الكمية للرصيد
                    $balance->qty_on_hand += $line->qty_out;
                    $balance->total_cost = round($balance->qty_on_hand * $balance->avg_cost, 6);
                    $balance->save();
                } else {
                    // إنشاء رصيد جديد إذا لم يكن موجودًا
                    InventoryBalance::create([
                        'warehouse_id' => $line->warehouse_id,
                        'item_id' => $line->item_id,
                        'qty_on_hand' => $line->qty_out,
                        'avg_cost' => $line->unit_cost,
                        'total_cost' => $line->total_cost,
                    ]);
                }
            }

            // حذف حركة الصرف
            $transaction->lines()->delete();
            $transaction->delete();

            // تحديث حالة الطلب
            $orderItem->update([
                'materials_issued' => false,
                'issued_at' => null,
                'issued_by' => null,
                'fabric_consumption_meters' => null,
                'fabric_roll_id' => null,
            ]);

            DB::commit();

            return back()->with('success', 'تم إلغاء صرف المواد بنجاح وإعادة الكمية للمخزون.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في إلغاء صرف المواد: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ أثناء إلغاء الصرف: ' . $e->getMessage());
        }
    }

    /**
     * تقرير استهلاك المواد للإنتاج
     */
    public function report(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $detailTypeId = $request->get('detail_type_id', '');

        $query = OrderItem::with(['detailInvoice.customer', 'detailType', 'item'])
            ->where('materials_issued', true)
            ->whereBetween('issued_at', [$startDate, $endDate]);

        if ($detailTypeId) {
            $query->where('detail_type_id', $detailTypeId);
        }

        $productionOrders = $query->orderBy('issued_at', 'desc')->paginate(30)->withQueryString();

        $detailTypes = \App\Models\DetailType::where('active', true)->orderBy('name')->get();

        // حسابات ملخصة
        $totalFabricConsumed = $productionOrders->sum('fabric_consumption_meters');
        $totalOrders = $productionOrders->count();
        $avgFabricPerOrder = $totalOrders > 0 ? $totalFabricConsumed / $totalOrders : 0;

        return view('production.material-issue.report', compact(
            'productionOrders',
            'detailTypes',
            'startDate',
            'endDate',
            'detailTypeId',
            'totalFabricConsumed',
            'totalOrders',
            'avgFabricPerOrder'
        ));
    }
}