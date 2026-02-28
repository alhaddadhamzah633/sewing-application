<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\DetailInvoice;
use App\Models\Item;
use App\Models\DetailType;
use App\Models\Cutter;
use App\Models\Tailor;
use App\Models\Model_Type;
use App\Models\MeasurementEncoding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderItemController extends Controller
{
    /**
     * عرض صفحة إنشاء طلب جديد
     */
    public function create(Request $request)
    {
        $invoice_id = $request->get('invoice_id');

        if (!$invoice_id) {
            return redirect()->route('detail-invoices.index')
                             ->with('error', 'معرف الفاتورة مطلوب.');
        }

        $invoice     = DetailInvoice::findOrFail($invoice_id);
        $items       = Item::all();
        $detailTypes = DetailType::all();
        $cutters     = Cutter::all();
        $tailors     = Tailor::all();

        // الحصول على الرقم التالي تلقائياً
        $nextOrderNumber = $this->getNextOrderNumber();

        return view('order-items.create', compact(
            'invoice',
            'items',
            'detailTypes',
            'cutters',
            'tailors',
            'nextOrderNumber'
        ));
    }

    /**
     * الحصول على الرقم التالي للطلب
     */
    private function getNextOrderNumber()
    {
        $maxNumber = OrderItem::withTrashed()
            ->selectRaw('MAX(CAST(order_number AS UNSIGNED)) as max_number')
            ->value('max_number');

        return ((int) $maxNumber) + 1;
    }

    /**
     * API للحصول على الرقم التالي (للاستخدام في AJAX إذا لزم الأمر)
     */
    public function getNextOrderNumberApi()
    {
        $nextNumber = $this->getNextOrderNumber();

        return response()->json([
            'next_number' => $nextNumber,
        ]);
    }

    /**
     * حفظ الطلب الجديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'order_number'      => 'required|unique:order_items,order_number',
            'detail_invoice_id' => 'required|exists:detail_invoices,id',
            'detail_type_id'    => 'required|exists:detail_types,id',
            'cutter_id'         => 'nullable|exists:cutters,id',
            'tailor_id'         => 'nullable|exists:tailors,id',
            'fabric_type'       => 'required|string|max:255',
            'item_id'           => 'required|exists:items,id',
            'quantity'          => 'required|integer|min:1',
            'price'             => 'required|numeric|min:0',
            'service_price'     => 'nullable|numeric|min:0',
            'service_type'      => 'nullable|string|max:255',
            'note'              => 'nullable|string', // ← حقل الملاحظة
        ]);

        $data = $request->all();

        $data['total']  = $data['quantity'] * $data['price'] + ($data['service_price'] ?? 0);
        $data['user_id'] = auth()->id();

        OrderItem::create($data);

        return redirect()->route('detail-invoices.show', $request->detail_invoice_id)
                         ->with('success', 'تمت إضافة الطلب بنجاح.');
    }

    /**
     * عرض صفحة التعديل
     */
    public function edit($id)
    {
        $order       = OrderItem::findOrFail($id);
        $items       = Item::all();
        $detailTypes = DetailType::all();
        $cutters     = Cutter::all();
        $tailors     = Tailor::all();

        return view('order-items.edit', compact(
            'order',
            'items',
            'detailTypes',
            'cutters',
            'tailors'
        ));
    }

    /**
     * تحديث الطلب
     */
    public function update(Request $request, $id)
    {
        $order = OrderItem::findOrFail($id);

        $request->validate([
            'order_number'   => 'required|unique:order_items,order_number,' . $id,
            'detail_type_id' => 'required|exists:detail_types,id',
            'cutter_id'      => 'nullable|exists:cutters,id',
            'tailor_id'      => 'nullable|exists:tailors,id',
            'fabric_type'    => 'required|string|max:255|in:W,CR,CR-D,W+CR,W+CR-D,رصاصي',
            'item_id'        => 'required|exists:items,id',
            'quantity'       => 'required|integer|min:1',
            'price'          => 'required|numeric|min:0',
            'service_price'  => 'nullable|numeric|min:0',
            'service_type'   => 'nullable|string|max:255',
            'note'           => 'nullable|string', // ← حقل الملاحظة
        ]);

        // حساب الإجمالي الجديد
        $total = ($request->quantity * $request->price) + ($request->service_price ?? 0);

        $data          = $request->all();
        $data['total'] = $total;

        // تحديث الطلب
        $order->update($data);

        // تحديث إجمالي الفاتورة أيضاً
        $this->updateInvoiceTotal($order->detail_invoice_id);

        return redirect()->route('detail-invoices.show', $order->detail_invoice_id)
                         ->with('success', 'تم تحديث الطلب بنجاح.');
    }

    /**
     * تحديث إجمالي الفاتورة (اختياري)
     */
    private function updateInvoiceTotal($invoiceId)
    {
        try {
            $invoice = DetailInvoice::find($invoiceId);
            if ($invoice) {
                $totalAmount = OrderItem::where('detail_invoice_id', $invoiceId)
                                        ->sum('total');

                $invoice->total_amount = $totalAmount;

                // حساب المبلغ المتبقي إذا كان هناك مدفوعات
                if ($invoice->paid_amount > 0) {
                    $invoice->remaining_amount = $totalAmount - $invoice->paid_amount;
                } else {
                    $invoice->remaining_amount = $totalAmount;
                }

                $invoice->save();
            }
        } catch (\Exception $e) {
            \Log::error('Error updating invoice total: ' . $e->getMessage());
        }
    }

    /**
     * عرض تفاصيل الطلب
     */
    public function show($id)
    {
        $order = OrderItem::with([
            'detailInvoice',
            'item',
            'detailType',
            'cutter',
            'tailor',
            'orderMeasurements.measurementEncoding',
            'orderItemImages.image',
            'orderItemImages.model.images',
            'accessories.embroideryType',
            'accessories.accessoryType',
        ])->findOrFail($id);

        $measurements = MeasurementEncoding::where('active', true)->orderBy('order')->get();
        $modelTypes   = Model_Type::with('images')->where('active', true)->get();

        $accessoryTypes  = \App\Models\AccessoryType::where('active', true)->get();
        $embroideryTypes = \App\Models\EmbroideryType::where('active', true)->get();

        return view('order-items.show', compact(
            'order',
            'measurements',
            'modelTypes',
            'accessoryTypes',
            'embroideryTypes'
        ));
    }

    /**
     * حذف الطلب
     */
    public function destroy($id)
    {
        $order      = OrderItem::findOrFail($id);
        $invoice_id = $order->detail_invoice_id;

        $order->delete();

        return redirect()->route('detail-invoices.show', $invoice_id)
                         ->with('success', 'تم حذف الطلب بنجاح.');
    }

    public function showimage($filename)
    {
        $filePath = 'public/uploads/' . $filename;

        if (!Storage::exists($filePath)) {
            abort(404, 'الصورة غير موجودة');
        }

        return response()->file(storage_path('app/' . $filePath));
    }
}
