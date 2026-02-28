<div dir="rtl" style="font-family: dejavusans, Arial; font-size: 12px;">
    <h2 style="text-align: center;">فاتورة تفصيل</h2>
    <table width="100%" cellpadding="4" border="0" style="margin-bottom: 15px;">
        <tr>
            <td width="50%"><strong>رقم الفاتورة:</strong> {{ $invoice->invoice_number }}</td>
            <td width="50%"><strong>التاريخ:</strong> {{ $invoice->date ? $invoice->date->format('Y-m-d') : '' }}</td>
        </tr>
        <tr>
            <td><strong>العميل:</strong> {{ $invoice->customer->name ?? '-' }}</td>
            <td><strong>تاريخ التسليم:</strong> {{ $invoice->delivery_date ? $invoice->delivery_date->format('Y-m-d') : '-' }}</td>
        </tr>
        <tr>
            <td><strong>نوع الخياطة:</strong> {{ $invoice->sewing_type ?? '-' }}</td>
            <td><strong>عدد القطع:</strong> {{ $invoice->clothes_count ?? '-' }}</td>
        </tr>
    </table>

    <table width="100%" cellpadding="6" border="1" style="border-collapse: collapse; margin-bottom: 15px;">
        <thead>
            <tr style="background: #f0f0f0;">
                <th>#</th>
                <th>الصنف / الوصف</th>
                <th>الكمية</th>
                <th>السعر</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->orderItems as $i => $oi)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $oi->item->name ?? 'طلب #' . $oi->order_number }}</td>
                <td>{{ $oi->quantity }}</td>
                <td>{{ number_format($oi->price ?? 0, 2) }}</td>
                <td>{{ number_format($oi->total ?? 0, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table width="100%" cellpadding="4" border="0">
        <tr>
            <td width="60%"></td>
            <td width="40%">
                <table width="100%" border="0">
                    <tr><td><strong>إجمالي الفاتورة:</strong></td><td style="text-align: left;">{{ number_format($totalAmount ?? 0, 2) }} ر.س</td></tr>
                    <tr><td><strong>المدفوع:</strong></td><td style="text-align: left;">{{ number_format($paidAmount ?? 0, 2) }} ر.س</td></tr>
                    <tr><td><strong>المتبقي:</strong></td><td style="text-align: left;">{{ number_format($remainingAmount ?? 0, 2) }} ر.س</td></tr>
                </table>
            </td>
        </tr>
    </table>

    @if(!empty($invoice->note))
    <p style="margin-top: 20px;"><strong>ملاحظات:</strong> {{ $invoice->note }}</p>
    @endif
</div>
