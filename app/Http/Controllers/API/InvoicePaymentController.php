<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\InvoicePayment;
use App\Models\DetailInvoice;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class InvoicePaymentController extends Controller
{
    /**
     * عرض جميع المدفوعات
     */
    public function index()
    {
        $payments = InvoicePayment::with([
            'detailInvoice.customer',
            'paymentMethod',
            'user'
        ])->get();

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }

    
   /**
 * إنشاء دفعة جديدة (جزئية أو كلية)
 */
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'detail_invoice_id' => 'required|exists:detail_invoices,id',
        'payment_method_id' => 'required|exists:payment_methods,id',
        'paid_amount' => 'required|numeric|min:0',
        'payment_date' => 'required|date',
        'notes' => 'nullable|string',
        'user_id' => 'required|exists:users,id'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    return DB::transaction(function () use ($request) {
        // الحصول على الفاتورة والمدفوعات السابقة
        $invoice = DetailInvoice::with('orderItems.accessories')->findOrFail($request->detail_invoice_id);
        $previousPayments = InvoicePayment::where('detail_invoice_id', $request->detail_invoice_id)
            ->where('status', '!=', InvoicePayment::STATUS_CANCELLED)
            ->sum('paid_amount');

        // حساب إجمالي الفاتورة
        $ordersTotal = $invoice->orderItems->sum('total');
        $accessoriesTotal = $invoice->orderItems->flatMap->accessories->sum('total');
        $subtotal = $ordersTotal + $accessoriesTotal;
        
        $finalTotal = $subtotal;

        // المبلغ المتبقي قبل هذه الدفعة
        $remainingBeforePayment = $finalTotal - $previousPayments;

        // التحقق من أن المبلغ المدفوع لا يتجاوز المتبقي
        if ($request->paid_amount > $remainingBeforePayment) {
            return response()->json([
                'success' => false,
                'message' => 'المبلغ المدفوع يتجاوز المبلغ المتبقي: ' . $remainingBeforePayment
            ], 422);
        }

        // إنشاء الدفعة أولاً بدون رقم (سيتم تعيينه لاحقاً)
        $payment = InvoicePayment::create([
            'payment_number' => 'temp', // رقم مؤقت
            'detail_invoice_id' => $request->detail_invoice_id,
            'payment_method_id' => $request->payment_method_id,
            'orders_total' => $ordersTotal,
            'accessories_total' => $accessoriesTotal,
            'subtotal' => $subtotal,
            'discount' => 0,
            'tax' => 0,
            'invoice_value' => $subtotal,
            'final_total' => $finalTotal,
            'paid_amount' => $request->paid_amount,
            'remaining_amount' => $remainingBeforePayment - $request->paid_amount,
            'status' => $remainingBeforePayment - $request->paid_amount <= 0 
                ? InvoicePayment::STATUS_COMPLETED 
                : InvoicePayment::STATUS_PENDING,
            'payment_date' => $request->payment_date,
            'notes' => $request->notes,
            'user_id' => $request->user_id
        ]);

        // الآن بعد الحصول على ID، نحدث رقم الدفعة
        $paymentNumber = 'PAY-' . date('Ymd') . '-' . str_pad($payment->id, 3, '0', STR_PAD_LEFT);
        $payment->update(['payment_number' => $paymentNumber]);

        // تحديث حالة الدفع في الفاتورة
        $this->updateInvoicePaymentStatus($request->detail_invoice_id);

        return response()->json([
            'success' => true,
            'message' => 'تم تسجيل الدفعة بنجاح',
            'data' => $payment->fresh(['detailInvoice', 'paymentMethod', 'user'])
        ], 201);
    });
}

    /**
     * عرض دفعة محددة
     */
    public function show(InvoicePayment $invoicePayment)
    {
        return response()->json([
            'success' => true,
            'data' => $invoicePayment->load([
                'detailInvoice.customer',
                'paymentMethod',
                'user'
            ])
        ]);
    }

    /**
     * تحديث دفعة
     */
    public function update(Request $request, InvoicePayment $invoicePayment)
    {
        $validator = Validator::make($request->all(), [
            'payment_method_id' => 'sometimes|required|exists:payment_methods,id',
            'paid_amount' => 'sometimes|required|numeric|min:0',
            'payment_date' => 'sometimes|required|date',
            'notes' => 'nullable|string',
            'status' => 'sometimes|in:معلق,مكتمل,ملغى'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        return DB::transaction(function () use ($request, $invoicePayment) {
            $originalAmount = $invoicePayment->paid_amount;
            
            $invoicePayment->update($request->only([
                'payment_method_id', 'paid_amount', 'payment_date', 'notes', 'status'
            ]));

            // إذا تم تغيير المبلغ، نقوم بإعادة حساب المتبقي
            if ($request->has('paid_amount') && $request->paid_amount != $originalAmount) {
                $otherPayments = InvoicePayment::where('detail_invoice_id', $invoicePayment->detail_invoice_id)
                    ->where('id', '!=', $invoicePayment->id)
                    ->where('status', '!=', InvoicePayment::STATUS_CANCELLED)
                    ->sum('paid_amount');

                $totalPaid = $otherPayments + $request->paid_amount;
                $remaining = $invoicePayment->final_total - $totalPaid;

                $invoicePayment->update([
                    'remaining_amount' => max(0, $remaining)
                ]);

                // تحديث حالة الدفع في الفاتورة
                $this->updateInvoicePaymentStatus($invoicePayment->detail_invoice_id);
            }

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الدفعة بنجاح',
                'data' => $invoicePayment->fresh(['detailInvoice', 'paymentMethod', 'user'])
            ]);
        });
    }

/**
 * إلغاء دفعة
 */
public function cancelPayment($id)
{
    return DB::transaction(function () use ($id) {
        $invoicePayment = InvoicePayment::findOrFail($id);
        $invoiceId = $invoicePayment->detail_invoice_id;
        
        $invoicePayment->update([
            'status' => InvoicePayment::STATUS_CANCELLED // التصحيح هنا
        ]);

        // تحديث حالة الدفع في الفاتورة
        $this->updateInvoicePaymentStatus($invoiceId);

        return response()->json([
            'success' => true,
            'message' => 'تم إلغاء الدفعة بنجاح',
            'data' => $invoicePayment->fresh(),
            'invoice_id' => $invoiceId
        ]);
    });
}

/**
 * حذف دفعة
 */
public function destroy($id)
{
    return DB::transaction(function () use ($id) {
        $invoicePayment = InvoicePayment::findOrFail($id);
        $invoiceId = $invoicePayment->detail_invoice_id;
        
        $invoicePayment->delete();

        // تحديث حالة الدفع في الفاتورة
        $this->updateInvoicePaymentStatus($invoiceId);

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الدفعة بنجاح',
            'invoice_id' => $invoiceId
        ]);
    });
} 
   /**
 * الحصول على مدفوعات فاتورة محددة
 */
public function getByInvoice($invoiceId)
{
    $payments = InvoicePayment::where('detail_invoice_id', $invoiceId)
        ->with(['paymentMethod', 'user'])
        ->orderBy('created_at', 'desc')
        ->get();

    $invoice = DetailInvoice::with(['orderItems.accessories'])->findOrFail($invoiceId);
    
    // حساب إجماليات الفاتورة
    $ordersTotal = $invoice->orderItems->sum('total');
    $accessoriesTotal = $invoice->orderItems->flatMap(function ($orderItem) {
        return $orderItem->accessories;
    })->sum('total');
    
    $subtotal = $ordersTotal + $accessoriesTotal;
    $finalTotal = $subtotal; // يمكن إضافة الخصم والضريبة إذا كانت موجودة

    $totalPaid = $payments->where('status', '!=', InvoicePayment::STATUS_CANCELLED)
        ->sum('paid_amount');
    
    $remaining = $finalTotal - $totalPaid;

    return response()->json([
        'success' => true,
        'data' => [
            'payments' => $payments,
            'invoice_totals' => [
                'orders_total' => $ordersTotal,
                'accessories_total' => $accessoriesTotal,
                'subtotal' => $subtotal,
                'final_total' => $finalTotal,
                'total_paid' => $totalPaid,
                'remaining_amount' => $remaining
            ]
        ]
    ]);
}

/**
 * تحديث حالة الدفع في الفاتورة
 */
public function updateInvoiceStatus($invoiceId)
{
    try {
        $invoice = DetailInvoice::with(['orderItems.accessories'])->findOrFail($invoiceId);
        
        // حساب إجمالي المدفوعات غير الملغاة
        $totalPaid = InvoicePayment::where('detail_invoice_id', $invoiceId)
            ->where('status', '!=', InvoicePayment::STATUS_CANCELLED)
            ->sum('paid_amount');
        
        // حساب إجمالي الفاتورة
        $ordersTotal = $invoice->orderItems->sum('total');
        $accessoriesTotal = $invoice->orderItems->flatMap->accessories->sum('total');
        $finalTotal = $ordersTotal + $accessoriesTotal;
        
        // تحديث حالة الدفع بناءً على المبلغ المدفوع
        if ($totalPaid >= $finalTotal) {
            $invoice->update(['payment_status' => 'مدفوع كلياً']);
        } elseif ($totalPaid > 0) {
            $invoice->update(['payment_status' => 'مدفوع جزئياً']);
        } else {
            $invoice->update(['payment_status' => 'غير مدفوع']);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'تم تحديث حالة الدفع بنجاح',
            'payment_status' => $invoice->payment_status
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'فشل تحديث حالة الدفع',
            'error' => $e->getMessage()
        ], 500);
    }
}

   

    /**
     * تحديث حالة الدفع في الفاتورة بناءً على المدفوعات
     */
    /**
 * تحديث حالة الدفع في الفاتورة
 */
public function updateInvoicePaymentStatus($invoiceId)
{
    //try {
        $invoice = DetailInvoice::with(['orderItems.accessories'])->findOrFail($invoiceId);
        
        // حساب إجمالي المدفوعات غير الملغاة (المكتملة والمعلقة فقط)
        $totalPaid = InvoicePayment::where('detail_invoice_id', $invoiceId)
            ->where('status', '!=', InvoicePayment::STATUS_CANCELLED) // استبعاد الملغاة فقط
            ->sum('paid_amount');
        
        // حساب إجمالي الفاتورة
        $ordersTotal = $invoice->orderItems->sum('total');
        $accessoriesTotal = $invoice->orderItems->flatMap->accessories->sum('total');
        $finalTotal = $ordersTotal + $accessoriesTotal;
        
        // تحديث حالة الدفع بناءً على المبلغ المدفوع
        if ($totalPaid <= 0) {
            $invoice->update(['payment_status' => 'غير مدفوع']);
        } elseif ($totalPaid >= $finalTotal) {
            $invoice->update(['payment_status' => 'مدفوع كلياً']);
        } else {
            $invoice->update(['payment_status' => 'مدفوع جزئياً']);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'تم تحديث حالة الدفع بنجاح',
            'payment_status' => $invoice->payment_status,
            'total_paid' => $totalPaid,
            'final_total' => $finalTotal
        ]);
        
    // } catch (\Exception $e) {
    //     return response()->json([
    //         'success' => false,
    //         'message' => 'فشل تحديث حالة الدفع',
    //         'error' => $e->getMessage()
    //     ], 500);
    // }
}

    /**
     * الحصول على إحصائيات المدفوعات
     */
    public function getPaymentStats()
    {
        $stats = [
            'total_payments' => InvoicePayment::count(),
            'total_amount' => InvoicePayment::where('status', '!=', InvoicePayment::STATUS_CANCELLED)->sum('paid_amount'),
            'pending_payments' => InvoicePayment::where('status', InvoicePayment::STATUS_PENDING)->count(),
            'completed_payments' => InvoicePayment::where('status', InvoicePayment::STATUS_COMPLETED)->count(),
            'cancelled_payments' => InvoicePayment::where('status', InvoicePayment::STATUS_CANCELLED)->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * الحصول على المدفوعات حسب التاريخ
     */
    public function getPaymentsByDate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $payments = InvoicePayment::whereBetween('payment_date', [
                $request->start_date,
                $request->end_date ?? $request->start_date
            ])
            ->with(['detailInvoice.customer', 'paymentMethod'])
            ->orderBy('payment_date')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }
    
}