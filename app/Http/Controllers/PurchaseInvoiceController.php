<?php

namespace App\Http\Controllers;

use App\Models\PurchaseInvoice;
use App\Models\PurchaseInvoiceLine;
use App\Models\InventoryTransaction;
use App\Models\InventoryTransactionLine;
use App\Models\InventoryBalance;
use App\Models\Supplier;
use App\Models\Item;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchaseInvoiceController extends Controller
{
    /**
     * عرض قائمة فواتير الشراء
     */
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));
        $status = $request->get('status', '');
        $supplierId = $request->get('supplier_id', '');

        $query = PurchaseInvoice::with(['supplier', 'warehouse'])
            ->orderBy('invoice_date', 'desc')
            ->orderBy('id', 'desc');

        if ($q) {
            $query->where(function($w) use ($q) {
                $w->where('invoice_number', 'like', "%{$q}%")
                  ->orWhere('notes', 'like', "%{$q}%");
            });
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($supplierId) {
            $query->where('supplier_id', $supplierId);
        }

        $purchaseInvoices = $query->paginate(20)->withQueryString();
        $suppliers = Supplier::where('active', true)->orderBy('name')->get();

        return view('purchase-invoices.index', compact('purchaseInvoices', 'suppliers', 'q', 'status', 'supplierId'));
    }

    /**
     * عرض نموذج إنشاء فاتورة شراء جديدة
     */
    public function create()
    {
        $suppliers = Supplier::where('active', true)->orderBy('name')->get();
        $warehouses = Warehouse::where('active', true)->orderBy('name')->get();
        $items = Item::with('group')->where('active', true)->orderBy('name')->get();

        return view('purchase-invoices.create', compact('suppliers', 'warehouses', 'items'));
    }

    /**
     * حفظ فاتورة الشراء الجديدة
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'invoice_number' => 'required|string|max:100|unique:purchase_invoices',
            'invoice_date' => 'required|date',
            'warehouse_id' => 'required|exists:warehouses,id',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.unit_price' => 'required|numeric|min:0.01',
        ], [
            'supplier_id.required' => 'يرجى اختيار المورد',
            'invoice_number.required' => 'يرجى إدخال رقم الفاتورة',
            'invoice_number.unique' => 'رقم الفاتورة موجود مسبقًا',
            'invoice_date.required' => 'يرجى تحديد تاريخ الفاتورة',
            'warehouse_id.required' => 'يرجى اختيار المستودع',
            'items.*.item_id.required' => 'يرجى اختيار الصنف',
            'items.*.quantity.required' => 'يرجى إدخال الكمية',
            'items.*.unit_price.required' => 'يرجى إدخال سعر الوحدة',
        ]);

        try {
            DB::beginTransaction();

            $userId = Auth::id();
            $subtotal = 0;

            // حساب الإجمالي الفرعي
            foreach ($request->items as $item) {
                $subtotal += (float)$item['quantity'] * (float)$item['unit_price'];
            }

            // إنشاء فاتورة الشراء
            $purchaseInvoice = PurchaseInvoice::create([
                'supplier_id' => $request->supplier_id,
                'invoice_number' => $request->invoice_number,
                'invoice_date' => $request->invoice_date,
                'warehouse_id' => $request->warehouse_id,
                'subtotal' => $subtotal,
                'discount' => 0,
                'tax' => 0,
                'total' => $subtotal,
                'status' => PurchaseInvoice::STATUS_DRAFT,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            // إنشاء تفاصيل الفاتورة
            foreach ($request->items as $itemData) {
                $item = Item::findOrFail($itemData['item_id']);
                $quantity = (float)$itemData['quantity'];
                $unitPrice = (float)$itemData['unit_price'];
                $total = round($quantity * $unitPrice, 2);

                PurchaseInvoiceLine::create([
                    'purchase_invoice_id' => $purchaseInvoice->id,
                    'warehouse_id' => $request->warehouse_id,
                    'item_id' => $item->id,
                    'description' => $item->name,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total' => $total,
                    'created_by' => $userId,
                    'updated_by' => $userId,
                ]);
            }

            DB::commit();

            return redirect()->route('purchase-invoices.show', $purchaseInvoice->id)
                ->with('success', 'تم إنشاء فاتورة الشراء بنجاح.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في إنشاء فاتورة الشراء: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء إنشاء فاتورة الشراء.')
                ->withInput();
        }
    }

    /**
     * عرض تفاصيل فاتورة الشراء
     */
    public function show(PurchaseInvoice $purchaseInvoice)
    {
        $purchaseInvoice->load([
            'supplier',
            'warehouse',
            'lines.item.group',
            'creator'
        ]);

        return view('purchase-invoices.show', compact('purchaseInvoice'));
    }

    /**
     * عرض نموذج تعديل فاتورة الشراء
     */
    public function edit(PurchaseInvoice $purchaseInvoice)
    {
        if ($purchaseInvoice->status !== PurchaseInvoice::STATUS_DRAFT) {
            return redirect()->route('purchase-invoices.show', $purchaseInvoice->id)
                ->with('error', 'لا يمكن تعديل فاتورة غير في حالة مسودة.');
        }

        $suppliers = Supplier::where('active', true)->orderBy('name')->get();
        $warehouses = Warehouse::where('active', true)->orderBy('name')->get();
        $items = Item::with('group')->where('active', true)->orderBy('name')->get();

        return view('purchase-invoices.edit', compact('purchaseInvoice', 'suppliers', 'warehouses', 'items'));
    }

    /**
     * تحديث فاتورة الشراء
     */
    public function update(Request $request, PurchaseInvoice $purchaseInvoice)
    {
        if ($purchaseInvoice->status !== PurchaseInvoice::STATUS_DRAFT) {
            return redirect()->route('purchase-invoices.show', $purchaseInvoice->id)
                ->with('error', 'لا يمكن تعديل فاتورة غير في حالة مسودة.');
        }

        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'invoice_number' => 'required|string|max:100|unique:purchase_invoices,invoice_number,' . $purchaseInvoice->id,
            'invoice_date' => 'required|date',
            'warehouse_id' => 'required|exists:warehouses,id',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.unit_price' => 'required|numeric|min:0.01',
        ]);

        try {
            DB::beginTransaction();

            $userId = Auth::id();
            $subtotal = 0;

            foreach ($request->items as $item) {
                $subtotal += (float)$item['quantity'] * (float)$item['unit_price'];
            }

            // تحديث الفاتورة
            $purchaseInvoice->update([
                'supplier_id' => $request->supplier_id,
                'invoice_number' => $request->invoice_number,
                'invoice_date' => $request->invoice_date,
                'warehouse_id' => $request->warehouse_id,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'updated_by' => $userId,
            ]);

            // حذف التفاصيل القديمة وإضافة الجديدة
            $purchaseInvoice->lines()->delete();

            foreach ($request->items as $itemData) {
                $item = Item::findOrFail($itemData['item_id']);
                $quantity = (float)$itemData['quantity'];
                $unitPrice = (float)$itemData['unit_price'];
                $total = round($quantity * $unitPrice, 2);

                PurchaseInvoiceLine::create([
                    'purchase_invoice_id' => $purchaseInvoice->id,
                    'warehouse_id' => $request->warehouse_id,
                    'item_id' => $item->id,
                    'description' => $item->name,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total' => $total,
                    'created_by' => $userId,
                    'updated_by' => $userId,
                ]);
            }

            DB::commit();

            return redirect()->route('purchase-invoices.show', $purchaseInvoice->id)
                ->with('success', 'تم تحديث فاتورة الشراء بنجاح.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في تحديث فاتورة الشراء: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء تحديث فاتورة الشراء.')
                ->withInput();
        }
    }

    /**
     * اعتماد فاتورة الشراء
     */
    public function approve(PurchaseInvoice $purchaseInvoice)
    {
        if ($purchaseInvoice->status !== PurchaseInvoice::STATUS_DRAFT) {
            return back()->with('error', 'يمكن اعتماد الفواتير في حالة مسودة فقط.');
        }

        try {
            DB::beginTransaction();

            $purchaseInvoice->update([
                'status' => PurchaseInvoice::STATUS_APPROVED,
                'updated_by' => Auth::id(),
            ]);

            DB::commit();

            return back()->with('success', 'تم اعتماد فاتورة الشراء بنجاح.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في اعتماد فاتورة الشراء: ' . $e->getMessage());
            
            return back()->with('error', 'حدث خطأ أثناء اعتماد فاتورة الشراء.');
        }
    }

    /**
     * استلام فاتورة الشراء (تحديث المخزون)
     */
    public function receive(PurchaseInvoice $purchaseInvoice)
    {
        if ($purchaseInvoice->status !== PurchaseInvoice::STATUS_APPROVED && 
            $purchaseInvoice->status !== PurchaseInvoice::STATUS_RECEIVED) {
            return back()->with('error', 'يمكن استلام الفواتير المعتمدة فقط.');
        }

        try {
            DB::beginTransaction();

            // إذا كانت الفاتورة مستلمة مسبقًا
            if ($purchaseInvoice->received) {
                return back()->with('error', 'الفاتورة مستلمة مسبقًا.');
            }

            $userId = Auth::id();

            // إنشاء حركة مخزون
            $transaction = InventoryTransaction::create([
                'tx_number' => 'PUR-' . str_pad($purchaseInvoice->id, 6, '0', STR_PAD_LEFT),
                'tx_date' => now(),
                'tx_type' => InventoryTransaction::TYPE_PURCHASE_RECEIPT,
                'source_type' => PurchaseInvoice::class,
                'source_id' => $purchaseInvoice->id,
                'posted' => true,
                'posted_at' => now(),
                'posted_by' => $userId,
                'notes' => 'استلام فاتورة شراء: ' . $purchaseInvoice->invoice_number,
                'created_by' => $userId,
            ]);

            // إنشاء تفاصيل الحركة وتحديث الأرصدة
            foreach ($purchaseInvoice->lines as $line) {
                $quantity = (float)$line->quantity;
                $unitCost = (float)$line->unit_price;
                $totalCost = round($quantity * $unitCost, 6);

                // إنشاء سطر الحركة
                InventoryTransactionLine::create([
                    'inventory_transaction_id' => $transaction->id,
                    'warehouse_id' => $line->warehouse_id,
                    'item_id' => $line->item_id,
                    'description' => $line->description . ' - استلام شراء',
                    'qty_in' => $quantity,
                    'qty_out' => 0,
                    'unit_cost' => $unitCost,
                    'total_cost' => $totalCost,
                    'created_by' => $userId,
                ]);

                // تحديث رصيد المخزون
                $balance = InventoryBalance::where('warehouse_id', $line->warehouse_id)
                    ->where('item_id', $line->item_id)
                    ->first();

                if ($balance) {
                    // تحديث الرصيد الحالي
                    $oldQty = $balance->qty_on_hand;
                    $oldCost = $balance->total_cost;
                    
                    $balance->qty_on_hand += $quantity;
                    $balance->avg_cost = ($oldCost + $totalCost) / ($oldQty + $quantity);
                    $balance->total_cost = round($balance->qty_on_hand * $balance->avg_cost, 6);
                    $balance->save();
                } else {
                    // إنشاء رصيد جديد
                    InventoryBalance::create([
                        'warehouse_id' => $line->warehouse_id,
                        'item_id' => $line->item_id,
                        'qty_on_hand' => $quantity,
                        'avg_cost' => $unitCost,
                        'total_cost' => $totalCost,
                    ]);
                }
            }

            // تحديث حالة الفاتورة
            $purchaseInvoice->update([
                'status' => PurchaseInvoice::STATUS_RECEIVED,
                'received' => true,
                'received_at' => now(),
                'updated_by' => $userId,
            ]);

            // ربط الحركة بالفاتورة
            $purchaseInvoice->update([
                'inventory_transaction_id' => $transaction->id,
            ]);

            DB::commit();

            return back()->with('success', 'تم استلام الفاتورة وتحديث المخزون بنجاح.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في استلام فاتورة الشراء: ' . $e->getMessage());
            
            return back()->with('error', 'حدث خطأ أثناء استلام الفاتورة: ' . $e->getMessage());
        }
    }

    /**
     * إلغاء فاتورة الشراء
     */
    public function cancel(PurchaseInvoice $purchaseInvoice)
    {
        if ($purchaseInvoice->status === PurchaseInvoice::STATUS_CANCELLED) {
            return back()->with('error', 'الفاتورة ملغاة مسبقًا.');
        }

        try {
            DB::beginTransaction();

            $purchaseInvoice->update([
                'status' => PurchaseInvoice::STATUS_CANCELLED,
                'updated_by' => Auth::id(),
            ]);

            DB::commit();

            return back()->with('success', 'تم إلغاء فاتورة الشراء بنجاح.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في إلغاء فاتورة الشراء: ' . $e->getMessage());
            
            return back()->with('error', 'حدث خطأ أثناء إلغاء فاتورة الشراء.');
        }
    }

    /**
     * حذف فاتورة الشراء (مسودة فقط)
     */
    public function destroy(PurchaseInvoice $purchaseInvoice)
    {
        if ($purchaseInvoice->status !== PurchaseInvoice::STATUS_DRAFT) {
            return back()->with('error', 'يمكن حذف الفواتير في حالة مسودة فقط.');
        }

        try {
            DB::beginTransaction();

            // حذف التفاصيل أولاً
            $purchaseInvoice->lines()->delete();
            
            // حذف الفاتورة
            $purchaseInvoice->delete();

            DB::commit();

            return redirect()->route('purchase-invoices.index')
                ->with('success', 'تم حذف فاتورة الشراء بنجاح.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في حذف فاتورة الشراء: ' . $e->getMessage());
            
            return back()->with('error', 'حدث خطأ أثناء حذف فاتورة الشراء.');
        }
    }
}