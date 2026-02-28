<?php

namespace App\Http\Controllers;

use App\Models\DetailInvoice;
use App\Models\InvoicePayment;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InvoicePaymentWebController extends Controller
{
    /**
     * جلب مدفوعات الفاتورة + ملخص الإجماليات (JSON)
     */
    public function index($invoiceId)
    {
        $invoice = DetailInvoice::with(['orderItems.accessories'])->findOrFail($invoiceId);

        $payments = InvoicePayment::where('detail_invoice_id', $invoiceId)
            ->with(['paymentMethod', 'user'])
            ->orderBy('payment_date', 'desc')
            ->get();

        $totals = $this->computeTotals($invoice);

        return response()->json([
            'success' => true,
            'data' => [
                'payments' => $payments,
                'invoice_totals' => $totals,
            ]
        ]);
    }

    /**
     * إنشاء دفعة جديدة (JSON) — مطابقة لمنطق الـ API
     */
    public function store(Request $request, $invoiceId)
    {
        $request->validate([
            'payment_method_id' => ['required','exists:payment_methods,id'],
            'paid_amount'       => ['required','numeric','min:0'],
            'payment_date'      => ['required','date'],
            'notes'             => ['nullable','string'],
        ]);

        return DB::transaction(function () use ($request, $invoiceId) {
            $invoice = DetailInvoice::with(['orderItems.accessories'])->findOrFail($invoiceId);

            $totals = $this->computeTotals($invoice);
            $previousPaid = InvoicePayment::where('detail_invoice_id', $invoiceId)
                ->where('status', '!=', InvoicePayment::STATUS_CANCELLED)
                ->sum('paid_amount');

            $remainingBefore = $totals['final_total'] - $previousPaid;

            if ($request->paid_amount > $remainingBefore) {
                return response()->json([
                    'success' => false,
                    'message' => 'المبلغ المدفوع يتجاوز المتبقي: ' . number_format($remainingBefore, 2)
                ], 422);
            }

            $payment = InvoicePayment::create([
                'payment_number'    => 'temp',
                'detail_invoice_id' => $invoiceId,
                'payment_method_id' => $request->payment_method_id,
                'orders_total'      => $totals['orders_total'],
                'accessories_total' => $totals['accessories_total'],
                'subtotal'          => $totals['subtotal'],
                'discount'          => 0,
                'tax'               => 0,
                'invoice_value'     => $totals['subtotal'],
                'final_total'       => $totals['final_total'],
                'paid_amount'       => $request->paid_amount,
                'remaining_amount'  => max(0, $remainingBefore - $request->paid_amount),
                'status'            => ($remainingBefore - $request->paid_amount) <= 0
                                        ? InvoicePayment::STATUS_COMPLETED
                                        : InvoicePayment::STATUS_PENDING,
                'payment_date'      => $request->payment_date,
                'notes'             => $request->notes,
                'user_id'           => Auth::id(),
            ]);

            $payment->update([
                'payment_number' => 'PAY-'.date('Ymd').'-'.str_pad($payment->id, 3, '0', STR_PAD_LEFT),
            ]);

            $this->updateInvoicePaymentStatus($invoiceId);

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل الدفعة بنجاح',
                'data'    => $payment->fresh(['paymentMethod','user']),
                'totals'  => $this->computeTotals($invoice->fresh(['orderItems.accessories'])),
            ], 201);
        });
    }

    /**
     * تحديث دفعة (JSON)
     */
    public function update(Request $request, $invoiceId, InvoicePayment $payment)
    {
        abort_if($payment->detail_invoice_id != $invoiceId, 404);

        $request->validate([
            'payment_method_id' => ['sometimes','required','exists:payment_methods,id'],
            'paid_amount'       => ['sometimes','required','numeric','min:0'],
            'payment_date'      => ['sometimes','required','date'],
            'notes'             => ['nullable','string'],
            'status'            => ['sometimes', Rule::in([InvoicePayment::STATUS_PENDING, InvoicePayment::STATUS_COMPLETED, InvoicePayment::STATUS_CANCELLED])],
        ]);

        return DB::transaction(function () use ($request, $invoiceId, $payment) {
            $invoice = DetailInvoice::with(['orderItems.accessories'])->findOrFail($invoiceId);
            $totals  = $this->computeTotals($invoice);

            $data = $request->only(['payment_method_id','paid_amount','payment_date','notes','status']);

            // لو تغيّر المبلغ، احسب المتبقي من جديد
            if ($request->has('paid_amount')) {
                $othersPaid = InvoicePayment::where('detail_invoice_id', $invoiceId)
                    ->where('id', '!=', $payment->id)
                    ->where('status', '!=', InvoicePayment::STATUS_CANCELLED)
                    ->sum('paid_amount');

                $totalPaid = $othersPaid + $request->paid_amount;
                $remaining = $totals['final_total'] - $totalPaid;

                $data['remaining_amount'] = max(0, $remaining);
            }

            $payment->update($data);

            $this->updateInvoicePaymentStatus($invoiceId);

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الدفعة بنجاح',
                'data'    => $payment->fresh(['paymentMethod','user']),
                'totals'  => $this->computeTotals($invoice->fresh(['orderItems.accessories'])),
            ]);
        });
    }

    /**
     * إلغاء دفعة (JSON)
     */
    public function cancel($invoiceId, InvoicePayment $payment)
    {
        abort_if($payment->detail_invoice_id != $invoiceId, 404);

        return DB::transaction(function () use ($invoiceId, $payment) {
            $payment->update(['status' => InvoicePayment::STATUS_CANCELLED]);

            $this->updateInvoicePaymentStatus($invoiceId);

            $invoice = DetailInvoice::with(['orderItems.accessories'])->findOrFail($invoiceId);

            return response()->json([
                'success' => true,
                'message' => 'تم إلغاء الدفعة بنجاح',
                'data'    => $payment->fresh(),
                'totals'  => $this->computeTotals($invoice),
            ]);
        });
    }

    /**
     * حذف دفعة (JSON)
     */
    public function destroy($invoiceId, InvoicePayment $payment)
    {
        abort_if($payment->detail_invoice_id != $invoiceId, 404);

        return DB::transaction(function () use ($invoiceId, $payment) {
            $payment->delete();

            $this->updateInvoicePaymentStatus($invoiceId);

            $invoice = DetailInvoice::with(['orderItems.accessories'])->findOrFail($invoiceId);

            return response()->json([
                'success' => true,
                'message' => 'تم حذف الدفعة بنجاح',
                'totals'  => $this->computeTotals($invoice),
            ]);
        });
    }

    /* =================== Helpers =================== */

    private function computeTotals(DetailInvoice $invoice): array
    {
        $ordersTotal      = $invoice->orderItems->sum('total');
        $accessoriesTotal = $invoice->orderItems->flatMap->accessories->sum('total');
        $subtotal         = $ordersTotal + $accessoriesTotal;
        $finalTotal       = $subtotal; // خصومات/ضرائب مستقبلًا

        $totalPaid = InvoicePayment::where('detail_invoice_id', $invoice->id)
            ->where('status', '!=', InvoicePayment::STATUS_CANCELLED)
            ->sum('paid_amount');

        return [
            'orders_total'      => (float)$ordersTotal,
            'accessories_total' => (float)$accessoriesTotal,
            'subtotal'          => (float)$subtotal,
            'final_total'       => (float)$finalTotal,
            'total_paid'        => (float)$totalPaid,
            'remaining_amount'  => (float)max(0, $finalTotal - $totalPaid),
        ];
    }

    private function updateInvoicePaymentStatus($invoiceId): void
    {
        $invoice = DetailInvoice::with(['orderItems.accessories'])->findOrFail($invoiceId);

        $totalPaid = InvoicePayment::where('detail_invoice_id', $invoiceId)
            ->where('status', '!=', InvoicePayment::STATUS_CANCELLED)
            ->sum('paid_amount');

        $ordersTotal      = $invoice->orderItems->sum('total');
        $accessoriesTotal = $invoice->orderItems->flatMap->accessories->sum('total');
        $finalTotal       = $ordersTotal + $accessoriesTotal;

        if ($totalPaid <= 0) {
            $invoice->update(['payment_status' => 'غير مدفوع']);
        } elseif ($totalPaid >= $finalTotal) {
            $invoice->update(['payment_status' => 'مدفوع كلياً']);
        } else {
            $invoice->update(['payment_status' => 'مدفوع جزئياً']);
        }
    }
}
