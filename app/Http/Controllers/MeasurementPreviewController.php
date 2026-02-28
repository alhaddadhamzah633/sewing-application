<?php

namespace App\Http\Controllers;

use App\Models\DetailInvoice;

class MeasurementPreviewController extends Controller
{
    public function preview($invoiceId)
    {
        $invoice = DetailInvoice::with([
            'customer',
            'orderItems.item',
            'orderItems.cutter',
            'orderItems.tailor',
            'orderItems.orderMeasurements.measurementEncoding',
            'payments',
        ])->findOrFail($invoiceId);

        // المتبقي (إن كان لديك عمود/حساب جاهز غيره هنا)
        $paid  = $invoice->payments->where('status', '!=', 'ملغى')->sum('paid_amount');
        $ordersTotal      = $invoice->orderItems->sum('total');
        $accessoriesTotal = $invoice->orderItems->flatMap->accessories->sum('total');
        $finalTotal       = $ordersTotal + $accessoriesTotal;
        $remaining_amount = max(0, $finalTotal - $paid);

        return view('prints.measurements', compact('invoice', 'remaining_amount'));
    }
}
