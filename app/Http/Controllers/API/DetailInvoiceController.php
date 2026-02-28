<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\DetailInvoice;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\OrderItemImage;

class DetailInvoiceController extends Controller
{
    public function index()
    {
        return DetailInvoice::with(['customer', 'user'])->get();
    }
    
        public function store(Request $request)
{
    // التحقق من البيانات
    $validated = $request->validate([
        'invoice_number' => 'nullable|string|unique:detail_invoices',
        'date' => 'required|date',
        'sewing_type' => 'required|in:حباكة,دعسة,جينز',
        'clothes_count' => 'required|integer|min:1',
        'customer_id' => 'nullable|exists:customers,id',
        'transferred' => 'boolean',
        'delivery_date' => 'required|date',
        'sewing_date' => 'nullable|date',
        'status' => 'nullable|in:مسودة,جاري,جاهز,منتهي',
        'payment_status' => 'nullable|in:غير مدفوع,مدفوع جزئياً,مدفوع كلياً',
        'user_id' => 'required|exists:users,id',
        'customer' => 'nullable|array'
    ]);

    // // توليد رقم الفاتورة تلقائيًا إذا مش مرسل
    // if (empty($validated['invoice_number'])) {
    //     $maxNumber = DetailInvoice::withTrashed=>max('invoice_number');
    //     $validated['invoice_number'] = $maxNumber ? $maxNumber + 1 : 1;
    // }

    // إنشاء عميل جديد إذا تم إرسال بياناته
    if (isset($validated['customer']) && !isset($validated['customer_id'])) {
        $customer = Customer::create([
            'name' => $validated['customer']['name'],
            'phone' => $validated['customer']['phone'] ?? null,
            'email' => $validated['customer']['email'] ?? null,
            'address' => $validated['customer']['address'] ?? null,
            'active' => true
        ]);

        $validated['customer_id'] = $customer->id;
    }

    // إنشاء الفاتورة
    $invoice = DetailInvoice::create($validated);

    return response()->json($invoice->load('customer'), 201);
}

    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'invoice_number' => 'required|string|unique:detail_invoices',
    //         'date' => 'required|date',
    //         'sewing_type' => 'required|in:حباكة,دعسة,جينز',
    //         'clothes_count' => 'required|integer|min:1',
    //         'customer_id' => 'required|exists:customers,id',
    //         'transferred' => 'boolean',
    //         'delivery_date' => 'required|date',
    //         'sewing_date' => 'nullable|date',
    //         'status' => 'in:مسودة,جاري,جاهز,منتهي',
    //         'payment_status' => 'in:غير مدفوع,مدفوع جزئياً,مدفوع كلياً',
    //         'user_id' => 'required|exists:users,id'
    //     ]);

    //     return DetailInvoice::create($validated);
    // }

    public function show(DetailInvoice $detailInvoice)
    {
        return $detailInvoice->load(['customer', 'user']);
    }

    // public function update(Request $request, DetailInvoice $detailInvoice)
    // {
    //     $validated = $request->validate([
    //         'invoice_number' => 'sometimes|required|string|unique:detail_invoices,invoice_number,'.$detailInvoice->id,
    //         'date' => 'sometimes|required|date',
    //         'sewing_type' => 'sometimes|required|in:حباكة,دعسة,جينز',
    //         'clothes_count' => 'sometimes|required|integer|min:1',
    //         'customer_id' => 'sometimes|required|exists:customers,id',
    //         'transferred' => 'boolean',
    //         'delivery_date' => 'sometimes|required|date',
    //         'sewing_date' => 'nullable|date',
    //         'status' => 'sometimes|in:مسودة,جاري,جاهز,منتهي',
    //         'payment_status' => 'sometimes|in:غير مدفوع,مدفوع جزئياً,مدفوع كلياً',
    //         'user_id' => 'sometimes|required|exists:users,id'
    //     ]);

    //     $detailInvoice->update($validated);
    //     return $detailInvoice;
    // }
public function update(Request $request, DetailInvoice $detailInvoice)
{
    $validated = $request->validate([
        'invoice_number' => 'sometimes|required|string|unique:detail_invoices,invoice_number,'.$detailInvoice->id,
        'date' => 'sometimes|required|date',
        'sewing_type' => 'sometimes|required|in:حباكة,دعسة,جينز',
        'clothes_count' => 'sometimes|required|integer|min:1',
        'customer_id' => 'nullable|exists:customers,id',
        'transferred' => 'boolean',
        'delivery_date' => 'sometimes|required|date',
        'sewing_date' => 'nullable|date',
        'status' => 'sometimes|in:مسودة,جاري,جاهز,منتهي',
        'payment_status' => 'sometimes|in:غير مدفوع,مدفوع جزئياً,مدفوع كلياً',
        'user_id' => 'sometimes|required|exists:users,id',
        'customer' => 'nullable|array'
    ]);

    // إذا كان هناك عميل جديد
    if (isset($validated['customer']) && !isset($validated['customer_id'])) {
        $customer = Customer::create([
            'name' => $validated['customer']['name'],
            'phone' => $validated['customer']['phone'] ?? null,
            'email' => $validated['customer']['email'] ?? null,
            'address' => $validated['customer']['address'] ?? null,
            'active' => true
        ]);
        $validated['customer_id'] = $customer->id;
    }

    $detailInvoice->update($validated);
    return response()->json($detailInvoice->load('customer'), 200);
}
    public function destroy(DetailInvoice $detailInvoice)
    {
        $detailInvoice->delete();
        return response()->noContent();
    }
    // في App\Http\Controllers\API\DetailInvoiceController

public function getByPaymentStatus($status)
{
    return DetailInvoice::where('payment_status', $status)->get();
}

public function getByStatus($status)
{
    return DetailInvoice::where('status', $status)->get();
}

public function getByCustomer($customerId)
{
    return DetailInvoice::where('customer_id', $customerId)->get();
}

public function getTrashed()
{
    return DetailInvoice::onlyTrashed()->get();
}

public function restore($id)
{
    DetailInvoice::withTrashed()->find($id)->restore();
    return response()->json(['message' => 'Invoice restored successfully']);
}

public function forceDelete($id)
{
    DetailInvoice::withTrashed()->find($id)->forceDelete();
    return response()->noContent();
}
// في DetailInvoiceController
public function getNextInvoiceNumber()
{
    $maxNumber = DetailInvoice::withTrashed()
        ->selectRaw('MAX(CAST(invoice_number AS UNSIGNED)) as max_number')
        ->value('max_number');

    return response()->json([
        'next_number' => ((int) $maxNumber) + 1
    ]);
}


    public function getInvoiceDetails($invoiceId)
    {
        try {
            // جلب الفاتورة مع جميع العلاقات بما فيها الصور
            $invoice = DetailInvoice::with([
                'customer',
                'user',
                'orderItems.detailType',
                'orderItems.cutter',
                'orderItems.tailor',
                'orderItems.item',
                'orderItems.orderMeasurements.measurementEncoding',
                'orderItems.orderItemImages.image',
                'orderItems.orderItemImages.model', // إضافة العلاقة مع modelType
                'orderItems.accessories.embroideryType',
                'orderItems.accessories.accessoryType',
                'payments.paymentMethod',
                'payments.user'
            ])->findOrFail($invoiceId);


        // توليد URL لكل صورة
        foreach ($invoice->orderItems as $orderItem) {
            foreach ($orderItem->orderItemImages as $orderItemImage) {
                $image = $orderItemImage->image;
                if ($image && $image->path) {
                    $filename = basename($image->path);
                    $image->url = route('images.show', ['filename' => $filename]);
                } else {
                    $image->url = null;
                }
            }
        }
            // جلب بيانات الشركة
            $company = Company::where('active', true)->first();

            // حساب الإجماليات
            $this->calculateInvoiceTotals($invoice);

            // استخدام الـ Resources إذا كنت تستخدمها
            return response()->json([
                'success' => true,
                'data' => [
                    'invoice' => $invoice,
                    'company' => $company
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invoice not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }
     /**
     * حساب الإجماليات للفاتورة
     */
    private function calculateInvoiceTotals($invoice)
    {
        // حساب إجمالي الطلبات
        $ordersTotal = $invoice->orderItems->sum('total');
        
        // حساب إجمالي الإكسسوارات
        $accessoriesTotal = 0;
        foreach ($invoice->orderItems as $orderItem) {
            $accessoriesTotal += $orderItem->accessories->sum('total');
        }

        // حساب المبلغ المدفوع
        $paidAmount = $invoice->payments
            ->where('status', '!=', 'ملغى')
            ->sum('paid_amount');

        // إضافة الحسابات إلى الفاتورة كخصائص ديناميكية
        $invoice->orders_total = (float) $ordersTotal;
        $invoice->accessories_total = (float) $accessoriesTotal;
        $invoice->subtotal = (float) ($ordersTotal + $accessoriesTotal);
        $invoice->paid_amount = (float) $paidAmount;
        $invoice->remaining_amount = (float) ($invoice->subtotal - $paidAmount);
    }


}