<?php

namespace App\Http\Controllers;

use App\Models\InventoryBalance;
use App\Models\InventoryTransaction;
use App\Models\InventoryTransactionLine;
use App\Models\Item;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockCountController extends Controller
{
    /**
     * عرض صفحة الجرد الرئيسية
     */
    public function index()
    {
        $warehouses = Warehouse::where('active', true)->orderBy('name')->get();
        $pendingCounts = DB::table('stock_count_sessions')
            ->where('status', 'pending')
            ->count();
        
        return view('stock-count.index', compact('warehouses', 'pendingCounts'));
    }

    /**
     * إنشاء جلسة جرد جديدة
     */
    public function createSession(Request $request)
    {
        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'count_type' => 'required|in:full,partial',
            'item_ids' => 'array|required_if:count_type,partial'
        ]);

        try {
            DB::beginTransaction();

            // إنشاء جلسة جرد جديدة
            $sessionId = DB::table('stock_count_sessions')->insertGetId([
                'warehouse_id' => $request->warehouse_id,
                'count_type' => $request->count_type,
                'status' => 'pending',
                'created_by' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // جلب الأصناف للجرد
            $itemsQuery = Item::where('active', true);
            
            if ($request->count_type === 'partial' && $request->item_ids) {
                $itemsQuery->whereIn('id', $request->item_ids);
            }
            
            $items = $itemsQuery->get();

            // إنشاء سجلات الجرد لكل صنف
            foreach ($items as $item) {
                // الحصول على الرصيد النظامي
                $balance = InventoryBalance::where('warehouse_id', $request->warehouse_id)
                    ->where('item_id', $item->id)
                    ->first();
                
                DB::table('stock_count_items')->insert([
                    'session_id' => $sessionId,
                    'item_id' => $item->id,
                    'system_qty' => $balance ? $balance->qty_on_hand : 0,
                    'counted_qty' => null,
                    'difference' => null,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            DB::commit();

            return redirect()->route('stock-count.session', $sessionId)
                ->with('success', 'تم إنشاء جلسة الجرد بنجاح. يمكنك الآن بدء العد.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في إنشاء جلسة الجرد: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ أثناء إنشاء جلسة الجرد.');
        }
    }

    /**
     * عرض جلسة جرد محددة
     */
    public function session($sessionId)
    {
        $session = DB::table('stock_count_sessions')
            ->join('warehouses', 'stock_count_sessions.warehouse_id', '=', 'warehouses.id')
            ->select('stock_count_sessions.*', 'warehouses.name as warehouse_name')
            ->where('stock_count_sessions.id', $sessionId)
            ->first();

        if (!$session) {
            abort(404);
        }

        $countItems = DB::table('stock_count_items')
            ->join('items', 'stock_count_items.item_id', '=', 'items.id')
            ->leftJoin('item_groups', 'items.item_group_id', '=', 'item_groups.id')
            ->select(
                'stock_count_items.*',
                'items.name as item_name',
                'items.barcode',
                'item_groups.name as group_name'
            )
            ->where('stock_count_items.session_id', $sessionId)
            ->orderBy('items.name')
            ->get();

        $items = Item::with('group')->where('active', true)->orderBy('name')->get();
        $warehouse = Warehouse::findOrFail($session->warehouse_id);

        return view('stock-count.session', compact('session', 'countItems', 'items', 'warehouse'));
    }

    /**
     * تسجيل الكمية المعدودة
     */
    public function updateCount(Request $request, $sessionId)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'counted_qty' => 'required|numeric|min:0'
        ]);

        try {
            $countItem = DB::table('stock_count_items')
                ->where('session_id', $sessionId)
                ->where('item_id', $request->item_id)
                ->first();

            if (!$countItem) {
                return response()->json(['success' => false, 'message' => 'الصنف غير موجود في جلسة الجرد']);
            }

            $difference = $request->counted_qty - $countItem->system_qty;

            DB::table('stock_count_items')
                ->where('id', $countItem->id)
                ->update([
                    'counted_qty' => $request->counted_qty,
                    'difference' => $difference,
                    'status' => 'counted',
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل الكمية بنجاح',
                'difference' => $difference,
                'difference_formatted' => number_format($difference, 2)
            ]);

        } catch (\Exception $e) {
            \Log::error('خطأ في تسجيل الكمية: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'حدث خطأ أثناء التسجيل']);
        }
    }

    /**
     * إنهاء جلسة الجرد وتطبيق التعديلات
     */
    public function finalizeSession($sessionId)
    {
        try {
            DB::beginTransaction();

            $session = DB::table('stock_count_sessions')->where('id', $sessionId)->first();
            
            if (!$session || $session->status !== 'pending') {
                return back()->with('error', 'جلسة الجرد غير صالحة أو تم إنهاؤها مسبقًا.');
            }

            // جلب جميع الأصناف التي تم عدها
            $countedItems = DB::table('stock_count_items')
                ->where('session_id', $sessionId)
                ->where('status', 'counted')
                ->get();

            if ($countedItems->isEmpty()) {
                return back()->with('error', 'لم يتم عد أي أصناف. يرجى عد الأصناف أولاً.');
            }

            // إنشاء حركة جرد
            $txNumber = 'CNT-' . date('Ymd') . '-' . str_pad($sessionId, 6, '0', STR_PAD_LEFT);
            
            $transaction = InventoryTransaction::create([
                'tx_number' => $txNumber,
                'tx_date' => now(),
                'tx_type' => 'STOCK_COUNT',
                'posted' => true,
                'posted_at' => now(),
                'posted_by' => Auth::id(),
                'notes' => "جرد مخزون - المستودع: {$session->warehouse_id} - الجلسة: {$sessionId}",
                'created_by' => Auth::id(),
            ]);

            // معالجة كل صنف
            foreach ($countedItems as $item) {
                if ($item->difference == 0) {
                    continue; // لا يوجد فرق
                }

                $userId = Auth::id();
                $warehouseId = $session->warehouse_id;
                $itemId = $item->item_id;
                $quantity = abs($item->difference);
                $unitCost = 0;

                // الحصول على متوسط التكلفة
                $balance = InventoryBalance::where('warehouse_id', $warehouseId)
                    ->where('item_id', $itemId)
                    ->first();
                
                if ($balance) {
                    $unitCost = $balance->avg_cost;
                }

                $totalCost = round($quantity * $unitCost, 6);

                // تحديد نوع الحركة
                if ($item->difference > 0) {
                    // جرد زائد - إضافة للمخزون
                    InventoryTransactionLine::create([
                        'inventory_transaction_id' => $transaction->id,
                        'warehouse_id' => $warehouseId,
                        'item_id' => $itemId,
                        'description' => "جرد زائد - {$item->item_name}",
                        'qty_in' => $quantity,
                        'qty_out' => 0,
                        'unit_cost' => $unitCost,
                        'total_cost' => $totalCost,
                        'created_by' => $userId,
                    ]);

                    // تحديث الرصيد
                    if ($balance) {
                        $balance->qty_on_hand += $quantity;
                        $balance->total_cost = round($balance->qty_on_hand * $balance->avg_cost, 6);
                        $balance->save();
                    } else {
                        InventoryBalance::create([
                            'warehouse_id' => $warehouseId,
                            'item_id' => $itemId,
                            'qty_on_hand' => $quantity,
                            'avg_cost' => $unitCost,
                            'total_cost' => $totalCost,
                        ]);
                    }
                } else {
                    // جرد ناقص - خصم من المخزون
                    InventoryTransactionLine::create([
                        'inventory_transaction_id' => $transaction->id,
                        'warehouse_id' => $warehouseId,
                        'item_id' => $itemId,
                        'description' => "جرد ناقص - {$item->item_name}",
                        'qty_in' => 0,
                        'qty_out' => $quantity,
                        'unit_cost' => $unitCost,
                        'total_cost' => $totalCost,
                        'created_by' => $userId,
                    ]);

                    // تحديث الرصيد
                    if ($balance) {
                        $balance->qty_on_hand -= $quantity;
                        if ($balance->qty_on_hand <= 0) {
                            $balance->delete();
                        } else {
                            $balance->total_cost = round($balance->qty_on_hand * $balance->avg_cost, 6);
                            $balance->save();
                        }
                    }
                }
            }

            // تحديث حالة الجلسة
            DB::table('stock_count_sessions')
                ->where('id', $sessionId)
                ->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                    'completed_by' => Auth::id()
                ]);

            DB::commit();

            return redirect()->route('stock-count.index')
                ->with('success', 'تم إنهاء جلسة الجرد بنجاح وتحديث المخزون.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في إنهاء جلسة الجرد: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ أثناء إنهاء الجلسة: ' . $e->getMessage());
        }
    }

    /**
     * إلغاء جلسة الجرد
     */
    public function cancelSession($sessionId)
    {
        DB::table('stock_count_sessions')
            ->where('id', $sessionId)
            ->update(['status' => 'cancelled']);

        DB::table('stock_count_items')
            ->where('session_id', $sessionId)
            ->delete();

        return redirect()->route('stock-count.index')
            ->with('success', 'تم إلغاء جلسة الجرد بنجاح.');
    }

    /**
     * عرض تقرير الجرد
     */
    public function report($sessionId)
    {
        $session = DB::table('stock_count_sessions')
            ->join('warehouses', 'stock_count_sessions.warehouse_id', '=', 'warehouses.id')
            ->select('stock_count_sessions.*', 'warehouses.name as warehouse_name')
            ->where('stock_count_sessions.id', $sessionId)
            ->first();

        $countItems = DB::table('stock_count_items')
            ->join('items', 'stock_count_items.item_id', '=', 'items.id')
            ->leftJoin('item_groups', 'items.item_group_id', '=', 'item_groups.id')
            ->select(
                'stock_count_items.*',
                'items.name as item_name',
                'items.barcode',
                'item_groups.name as group_name'
            )
            ->where('stock_count_items.session_id', $sessionId)
            ->get();

        return view('stock-count.report', compact('session', 'countItems'));
    }
}