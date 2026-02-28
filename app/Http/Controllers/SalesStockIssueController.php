<?php

namespace App\Http\Controllers;

use App\Models\DetailInvoice;
use App\Models\OrderItem;
use App\Models\InventoryBalance;
use App\Models\InventoryTransaction;
use App\Models\InventoryTransactionLine;
use App\Exports\SalesStockIssueExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class SalesStockIssueController extends Controller
{
    /**
     * عرض صفحة صرف المنتجات النهائية
     */
    public function create(DetailInvoice $detailInvoice)
    {
        // التحقق من أن الفاتورة تم تسليمها وأن المنتجات لم تُصرف مسبقًا
        if ($detailInvoice->products_issued) {
            return redirect()->back()->with('error', 'تم صرف المنتجات النهائية مسبقًا.');
        }

        // التحقق من أن جميع الطلبات في الفاتورة مكتملة
        $completedOrders = $detailInvoice->orderItems->where('order_status', OrderItem::STATUS_COMPLETED)->count();
        $totalOrders = $detailInvoice->orderItems->count();

        if ($completedOrders < $totalOrders) {
            return redirect()->back()->with('error', 
                "لا يمكن صرف المنتجات حتى يتم إكمال جميع الطلبات. 
                مكتمل: {$completedOrders}/{$totalOrders}");
        }

        $detailInvoice->load(['orderItems.detailType']);

        // جلب المنتجات النهائية الجاهزة في المخزون
        $finishedGoods = InventoryBalance::with(['item.group', 'warehouse'])
            ->whereHas('item', function($q) {
                $q->where('is_finished_good', true);
            })
            ->where('qty_on_hand', '>', 0)
            ->orderBy('item_id')
            ->get();

        // اقتراح كميات الصرف من بنود الطلبات (مجموع الكمية المطلوبة لكل صنف)
        $suggestedQuantities = $detailInvoice->orderItems->groupBy('item_id')->map->sum('quantity');

        return view('sales.stock-issue.create', compact('detailInvoice', 'finishedGoods', 'suggestedQuantities'));
    }

    /**
     * تنفيذ صرف المنتجات النهائية
     */
    public function store(Request $request, DetailInvoice $detailInvoice)
    {
        // التحقق من عدم صرف المنتجات مسبقًا
        if ($detailInvoice->products_issued) {
            return back()->with('error', 'تم صرف المنتجات مسبقًا.');
        }

        // التحقق من اكتمال جميع الطلبات
        $incompleteOrders = $detailInvoice->orderItems->where('order_status', '!=', OrderItem::STATUS_COMPLETED);
        if ($incompleteOrders->count() > 0) {
            return back()->with('error', 'يجب إكمال جميع الطلبات قبل صرف المنتجات.');
        }

        $request->validate([
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:1',
        ]);

        // التحقق من أن الكميات المصروفة لا تتجاوز كميات الطلبات لكل صنف
        $requestedByItem = collect($request->items)
            ->filter(fn($i) => !empty($i['item_id']) && (int)($i['quantity'] ?? 0) > 0)
            ->groupBy('item_id')
            ->map(fn($g) => $g->sum(fn($i) => (int)($i['quantity'] ?? 0)));
        foreach ($requestedByItem as $itemId => $requestedQty) {
            $orderQty = (int) $detailInvoice->orderItems->where('item_id', $itemId)->sum('quantity');
            if ($requestedQty > $orderQty) {
                $itemName = \App\Models\Item::find($itemId)->name ?? $itemId;
                return back()->with('error', "الكمية المصروفة للصنف «{$itemName}» ({$requestedQty}) تتجاوز كمية الطلبات ({$orderQty}).");
            }
        }

        try {
            DB::beginTransaction();

            $userId = Auth::id();

            // 1. إنشاء حركة صرف مبيعات
            $txNumber = 'SALE-ISSUE-' . date('Ymd') . '-' . str_pad($detailInvoice->id, 6, '0', STR_PAD_LEFT);
            
            $transaction = InventoryTransaction::create([
                'tx_number' => $txNumber,
                'tx_date' => now(),
                'tx_type' => InventoryTransaction::TYPE_SALE_ISSUE,
                'source_type' => DetailInvoice::class,
                'source_id' => $detailInvoice->id,
                'posted' => true,
                'posted_at' => now(),
                'posted_by' => $userId,
                'notes' => "صرف منتجات نهائية - فاتورة تفصيل: {$detailInvoice->invoice_number}",
                'created_by' => $userId,
            ]);

            // 2. صرف كل منتج (حسب الصنف والمستودع لضمان استخدام التكلفة الصحيحة)
            $totalCost = 0;
            foreach ($request->items as $itemData) {
                if (empty($itemData['item_id']) || empty($itemData['quantity']) || (int)$itemData['quantity'] <= 0) {
                    continue;
                }

                $quantity = (int)$itemData['quantity'];
                $query = InventoryBalance::where('item_id', $itemData['item_id'])
                    ->where('qty_on_hand', '>=', $quantity);
                if (!empty($itemData['warehouse_id'])) {
                    $query->where('warehouse_id', $itemData['warehouse_id']);
                }
                $balance = $query->first();

                if (!$balance) {
                    throw new \Exception("الكمية غير متوفرة للمنتج: " . ($itemData['item_name'] ?? $itemData['item_id']));
                }

                $lineCost = round($quantity * $balance->avg_cost, 6);
                $totalCost += $lineCost;

                // إنشاء سطر الحركة
                InventoryTransactionLine::create([
                    'inventory_transaction_id' => $transaction->id,
                    'warehouse_id' => $balance->warehouse_id,
                    'item_id' => $balance->item_id,
                    'description' => "صرف منتج نهائي - {$detailInvoice->invoice_number}",
                    'qty_in' => 0,
                    'qty_out' => $quantity,
                    'unit_cost' => $balance->avg_cost,
                    'total_cost' => $lineCost,
                    'created_by' => $userId,
                ]);

                // تحديث الرصيد
                $balance->qty_on_hand -= $quantity;
                $balance->total_cost = round($balance->qty_on_hand * $balance->avg_cost, 6);
                $balance->save();
            }

            // 3. تحديث حالة الفاتورة
            $detailInvoice->update([
                'products_issued' => true,
                'issued_at' => now(),
                'issued_by' => $userId,
            ]);

            DB::commit();

            return redirect()->route('detail-invoices.show', $detailInvoice->id)
                ->with('success', 'تم صرف المنتجات النهائية بنجاح. الفاتورة جاهزة للتسليم.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في صرف المنتجات: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ أثناء صرف المنتجات: ' . $e->getMessage());
        }
    }

    /**
     * إلغاء صرف المنتجات (عكس الحركة)
     */
    public function cancel(DetailInvoice $detailInvoice)
    {
        if (!$detailInvoice->products_issued) {
            return back()->with('error', 'لم يتم صرف منتجات لهذه الفاتورة.');
        }

        if ($detailInvoice->transferred) {
            return back()->with('error', 'لا يمكن إلغاء صرف المنتجات لأن الفاتورة تم تحويلها محاسبياً. يرجى معالجة قيد اليومية أولاً.');
        }

        try {
            DB::beginTransaction();

            // البحث عن حركة الصرف المرتبطة
            $transaction = InventoryTransaction::where('source_type', DetailInvoice::class)
                ->where('source_id', $detailInvoice->id)
                ->where('tx_type', InventoryTransaction::TYPE_SALE_ISSUE)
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
                    // إعادة الكمية والتكلفة للرصيد (متوسط مرجح)
                    $oldQty = $balance->qty_on_hand;
                    $oldTotalCost = (float) $balance->total_cost;
                    $returnedCost = (float) $line->total_cost;
                    $balance->qty_on_hand += $line->qty_out;
                    $balance->total_cost = round($oldTotalCost + $returnedCost, 6);
                    $balance->avg_cost = $balance->qty_on_hand > 0
                        ? round($balance->total_cost / $balance->qty_on_hand, 6)
                        : 0;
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

            // تحديث حالة الفاتورة
            $detailInvoice->update([
                'products_issued' => false,
                'issued_at' => null,
                'issued_by' => null,
            ]);

            DB::commit();

            return back()->with('success', 'تم إلغاء صرف المنتجات بنجاح وإعادة الكمية للمخزون.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('خطأ في إلغاء صرف المنتجات: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ أثناء إلغاء الصرف: ' . $e->getMessage());
        }
    }

    /**
     * تقرير صرف المنتجات النهائية
     */
    public function report(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $customerId = $request->get('customer_id', '');

        $query = DetailInvoice::with(['customer', 'orderItems'])
            ->where('products_issued', true)
            ->whereBetween('issued_at', [$startDate, $endDate]);

        if ($customerId) {
            $query->where('customer_id', $customerId);
        }

        $salesIssues = $query->orderBy('issued_at', 'desc')->paginate(30)->withQueryString();

        $customers = \App\Models\Customer::where('active', true)->orderBy('name')->get();

        // حسابات ملخصة
        $totalSales = $salesIssues->count();
        $totalItemsIssued = $salesIssues->sum(function($invoice) {
            return $invoice->orderItems->sum('quantity');
        });
        $totalRevenue = $salesIssues->sum('total_amount');

        return view('sales.stock-issue.report', compact(
            'salesIssues',
            'customers',
            'startDate',
            'endDate',
            'customerId',
            'totalSales',
            'totalItemsIssued',
            'totalRevenue'
        ));
    }

    /**
     * تصدير تقرير صرف المنتجات إلى Excel
     */
    public function export(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $customerId = $request->get('customer_id', '');

        $fileName = 'تقرير-صرف-المنتجات-' . $startDate . '-إلى-' . $endDate . '.xlsx';

        return Excel::download(
            new SalesStockIssueExport($startDate, $endDate, $customerId ?: null),
            $fileName
        );
    }
}