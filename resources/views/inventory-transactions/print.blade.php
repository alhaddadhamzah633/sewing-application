<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طباعة حركة مخزون - {{ $inventoryTransaction->tx_number }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 40px;
            direction: rtl;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #0d6efd;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .info-table td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        .info-table th {
            background-color: #0d6efd;
            color: white;
            text-align: right;
            padding: 8px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .items-table th {
            background-color: #f8f9fa;
            text-align: right;
            padding: 10px;
            border: 1px solid #ddd;
        }
        .items-table td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: right;
        }
        .total-row {
            font-weight: bold;
            background-color: #f8f9fa;
        }
        .signature {
            margin-top: 50px;
            text-align: center;
        }
        @media print {
            body { margin: 20px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>حركة مخزون</h2>
        <p>رقم الحركة: <strong>{{ $inventoryTransaction->tx_number }}</strong></p>
    </div>

    <table class="info-table">
        <tr>
            <th>التاريخ</th>
            <td>{{ $inventoryTransaction->tx_date->format('d/m/Y') }}</td>
            <th>الوقت</th>
            <td>{{ $inventoryTransaction->created_at->format('h:i A') }}</td>
        </tr>
        <tr>
            <th>النوع</th>
            <td colspan="3">
                @if($inventoryTransaction->tx_type === 'OPENING_BALANCE')
                    رصيد افتتاحي
                @elseif($inventoryTransaction->tx_type === 'PURCHASE_RECEIPT')
                    استلام شراء
                @elseif($inventoryTransaction->tx_type === 'SALE_ISSUE')
                    صرف مبيعات
                @elseif($inventoryTransaction->tx_type === 'PRODUCTION_ISSUE')
                    صرف إنتاج
                @elseif($inventoryTransaction->tx_type === 'PRODUCTION_RECEIPT')
                    استلام إنتاج
                @elseif($inventoryTransaction->tx_type === 'ADJUST_IN')
                    جرد زائد
                @elseif($inventoryTransaction->tx_type === 'ADJUST_OUT')
                    جرد ناقص
                @elseif($inventoryTransaction->tx_type === 'TRANSFER')
                    تحويل بين مستودعات
                @endif
            </td>
        </tr>
        <tr>
            <th>بواسطة</th>
            <td>{{ $inventoryTransaction->poster->name ?? 'نظام' }}</td>
            <th>الملاحظات</th>
            <td>{{ $inventoryTransaction->notes ?? '-' }}</td>
        </tr>
    </table>

    <h3>تفاصيل الأصناف</h3>
    <table class="items-table">
        <thead>
            <tr>
                <th>#</th>
                <th>الصنف</th>
                <th>المستودع</th>
                <th>الكمية الواردة</th>
                <th>الكمية المنصرفة</th>
                <th>سعر الوحدة</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inventoryTransaction->lines as $index => $line)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $line->item->name ?? '-' }}</td>
                    <td>{{ $line->warehouse->name ?? '-' }}</td>
                    <td>{{ $line->qty_in > 0 ? number_format($line->qty_in, 2) : '-' }}</td>
                    <td>{{ $line->qty_out > 0 ? number_format($line->qty_out, 2) : '-' }}</td>
                    <td>{{ number_format($line->unit_cost, 2) }} ريال</td>
                    <td>{{ number_format($line->total_cost, 2) }} ريال</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="6" style="text-align: left;">الإجمالي:</td>
                <td>{{ number_format($inventoryTransaction->lines->sum('total_cost'), 2) }} ريال</td>
            </tr>
        </tfoot>
    </table>

    <div class="signature">
        <p>_________________________</p>
        <p>ختم وتوقيع</p>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 30px;">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> طباعة
        </button>
        <a href="{{ route('inventory-transactions.show', $inventoryTransaction->id) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> رجوع
        </a>
    </div>
</body>
</html>