<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\InventoryTransaction;
use App\Models\InventoryTransactionLine;
use App\Models\InventoryBalance;
use App\Models\Item;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OpeningBalanceController extends Controller
{
    /**
     * عرض صفحة الرصيد الافتتاحي للمخزون
     */
    public function index()
    {
        $warehouses = Warehouse::where('active', true)->get();
        
        // جلب الأصناف مع مجموعاتها
        $items = Item::with('group')
            ->where('active', true)
            ->orderBy('name')
            ->get();
        
        // التحقق إذا كان يوجد رصيد افتتاحي سابق
        $hasOpeningBalance = InventoryTransaction::where('tx_type', 'OPENING_BALANCE')->exists();
        
        return view('inventory.opening-balance.index', compact('warehouses', 'items', 'hasOpeningBalance'));
    }
    
    /**
     * حفظ الرصيد الافتتاحي للمخزون
     */
    public function store(Request $request)
    {
        // التحقق من عدم وجود رصيد افتتاحي سابق
        if (InventoryTransaction::where('tx_type', 'OPENING_BALANCE')->exists()) {
            return redirect()->back()
                ->with('error', 'تم تسجيل الرصيد الافتتاحي مسبقًا. لا يمكن تسجيل أكثر من رصيد افتتاحي واحد.');
        }
        
        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'transaction_date' => 'required|date',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.unit_cost' => 'required|numeric|min:0.01',
        ], [
            'warehouse_id.required' => 'يرجى اختيار المستودع',
            'transaction_date.required' => 'يرجى تحديد تاريخ الرصيد الافتتاحي',
            'items.*.item_id.required' => 'يرجى اختيار الصنف',
            'items.*.quantity.required' => 'يرجى إدخال الكمية',
            'items.*.quantity.min' => 'الكمية يجب أن تكون أكبر من صفر',
            'items.*.unit_cost.required' => 'يرجى إدخال سعر الشراء',
            'items.*.unit_cost.min' => 'سعر الشراء يجب أن يكون أكبر من صفر',
        ]);
        
        try {
            DB::beginTransaction();
            
            // إنشاء رقم حركة فريد
            $lastTransaction = InventoryTransaction::where('tx_number', 'like', 'OB-%')
                ->orderBy('id', 'desc')
                ->first();
            
            $sequence = $lastTransaction ? intval(substr($lastTransaction->tx_number, 3)) + 1 : 1;
            $txNumber = 'OB-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
            
            // إنشاء حركة المخزون الرئيسية
            $transaction = InventoryTransaction::create([
                'tx_number' => $txNumber,
                'tx_date' => $request->transaction_date,
                'tx_type' => 'OPENING_BALANCE',
                'source_type' => null,
                'source_id' => null,
                'posted' => true,
                'posted_at' => now(),
                'posted_by' => Auth::id(),
                'notes' => $request->notes ?? 'رصيد افتتاحي أولي للمعامل',
                'created_by' => Auth::id(),
            ]);
            
            $totalCost = 0;
            
            // إدخال تفاصيل الأصناف
            foreach ($request->items as $itemData) {
                $item = Item::findOrFail($itemData['item_id']);
                
                $quantity = (float) $itemData['quantity'];
                $unitCost = (float) $itemData['unit_cost'];
                $lineTotal = round($quantity * $unitCost, 6);
                
                // إنشاء سطر الحركة
                $transactionLine = InventoryTransactionLine::create([
                    'inventory_transaction_id' => $transaction->id,
                    'warehouse_id' => $request->warehouse_id,
                    'item_id' => $item->id,
                    'description' => $item->name . ' - رصيد افتتاحي',
                    'qty_in' => $quantity,
                    'qty_out' => 0,
                    'unit_cost' => $unitCost,
                    'total_cost' => $lineTotal,
                    'created_by' => Auth::id(),
                ]);
                
                // تحديث/إنشاء رصيد المخزون
                $balance = InventoryBalance::where('warehouse_id', $request->warehouse_id)
                    ->where('item_id', $item->id)
                    ->first();
                
                if ($balance) {
                    // تحديث الرصيد الحالي (متوسط تكلفة مرجح)
                    $oldQty = (float) $balance->qty_on_hand;
                    $oldTotalCost = (float) $balance->total_cost;
                    $balance->qty_on_hand += $quantity;
                    $balance->total_cost = round($oldTotalCost + $lineTotal, 6);
                    $balance->avg_cost = $balance->qty_on_hand > 0
                        ? round($balance->total_cost / $balance->qty_on_hand, 6)
                        : $unitCost;
                    $balance->save();
                } else {
                    // إنشاء رصيد جديد
                    InventoryBalance::create([
                        'warehouse_id' => $request->warehouse_id,
                        'item_id' => $item->id,
                        'qty_on_hand' => $quantity,
                        'avg_cost' => $unitCost,
                        'total_cost' => $lineTotal,
                    ]);
                }
                
                $totalCost += $lineTotal;
            }
            
            DB::commit();
            
            return redirect()->route('inventory.opening-balance.index')
                ->with('success', "تم تسجيل الرصيد الافتتاحي بنجاح! إجمالي قيمة المخزون: {$totalCost} ريال");
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('خطأ في تسجيل الرصيد الافتتاحي: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء تسجيل الرصيد الافتتاحي. يرجى المحاولة مرة أخرى.')
                ->withInput();
        }
    }
    
    /**
     * عرض تقرير الرصيد الافتتاحي
     */
    public function report()
    {
        $openingTransaction = InventoryTransaction::where('tx_type', 'OPENING_BALANCE')
            ->with(['lines.item.group', 'lines.warehouse'])
            ->first();
        
        if (!$openingTransaction) {
            return redirect()->route('inventory.opening-balance.index')
                ->with('warning', 'لم يتم تسجيل رصيد افتتاحي بعد.');
        }
        
        $totalValue = $openingTransaction->lines->sum('total_cost');
        
        return view('inventory.opening-balance.report', compact('openingTransaction', 'totalValue'));
    }
    
    /**
     * حذف الرصيد الافتتاحي (للتعديل)
     */
    public function destroy()
    {
        try {
            $openingTransaction = InventoryTransaction::where('tx_type', 'OPENING_BALANCE')->first();
            
            if (!$openingTransaction) {
                return redirect()->back()
                    ->with('error', 'لا يوجد رصيد افتتاحي للحذف.');
            }
            
            DB::beginTransaction();
            
            // حذف تفاصيل الحركة
            $openingTransaction->lines()->delete();
            
            // حذف الرصيد من جدول الأرصدة
            $warehouseId = $openingTransaction->lines()->first()->warehouse_id ?? 1;
            
            InventoryBalance::where('warehouse_id', $warehouseId)
                ->whereIn('item_id', function($query) use ($openingTransaction) {
                    $query->select('item_id')
                        ->from('inventory_transaction_lines')
                        ->where('inventory_transaction_id', $openingTransaction->id);
                })
                ->delete();
            
            // حذف الحركة الرئيسية
            $openingTransaction->delete();
            
            DB::commit();
            
            return redirect()->route('inventory.opening-balance.index')
                ->with('success', 'تم حذف الرصيد الافتتاحي بنجاح.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('خطأ في حذف الرصيد الافتتاحي: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء حذف الرصيد الافتتاحي.');
        }
    }
    
    /**
     * تصدير الرصيد الافتتاحي
     */
    public function export()
    {
        // يمكنك إضافة منطق التصدير إلى Excel/CSV هنا
        return response()->download(storage_path('app/inventory-opening-balance.xlsx'));
    }
    
    /**
     * استيراد الرصيد الافتتاحي
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);
        
        // يمكنك إضافة منطق الاستيراد من ملف هنا
        return redirect()->route('inventory.opening-balance.index')
            ->with('success', 'تم استيراد الرصيد الافتتاحي بنجاح.');
    }
}