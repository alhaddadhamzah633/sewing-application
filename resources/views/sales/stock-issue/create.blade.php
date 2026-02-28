@extends('layouts.app')

@section('title', 'صرف المنتجات النهائية - ' . $detailInvoice->invoice_number)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">
                            <i class="bi bi-cart-check me-2"></i> صرف المنتجات النهائية
                        </h4>
                        <small class="text-light">
                            فاتورة التفصيل: <strong>{{ $detailInvoice->invoice_number }}</strong> | 
                            العميل: <strong>{{ $detailInvoice->customer->name }}</strong> |
                            عدد الطلبات: <strong>{{ $detailInvoice->orderItems->count() }}</strong>
                        </small>
                    </div>
                    <a href="{{ route('detail-invoices.show', $detailInvoice->id) }}" class="btn btn-light btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> رجوع
                    </a>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>خطأ في البيانات:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- ملخص الطلبات -->
                    <div class="card mb-4 border-info">
                        <div class="card-header bg-info text-dark">
                            <h5 class="mb-0"><i class="bi bi-list-ul me-1"></i> ملخص الطلبات</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>رقم الطلب</th>
                                            <th>النوع</th>
                                            <th>الكمية</th>
                                            <th>الحالة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($detailInvoice->orderItems as $order)
                                            <tr>
                                                <td><strong>{{ $order->order_number }}</strong></td>
                                                <td>{{ $order->detailType->name }}</td>
                                                <td class="text-center">{{ $order->quantity }}</td>
                                                <td>
                                                    @if($order->order_status === \App\Models\OrderItem::STATUS_COMPLETED)
                                                        <span class="badge bg-success">
                                                            <i class="bi bi-check-circle me-1"></i> مكتمل
                                                        </span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">
                                                            <i class="bi bi-clock me-1"></i> {{ $order->order_status }}
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('sales.stock-issue.store', $detailInvoice->id) }}" method="POST" id="issueForm">
                        @csrf

                        <!-- المنتجات النهائية الجاهزة -->
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="bi bi-box-seam me-1"></i> المنتجات النهائية الجاهزة</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info mb-3">
                                    <i class="bi bi-info-circle me-1"></i>
                                    <strong>ملاحظة:</strong> سيتم صرف المنتجات النهائية الجاهزة من المخزون عند التأكيد.
                                    تأكد من أن جميع الثياب المطلوبة جاهزة للتسليم.
                                </div>

                                @if($finishedGoods->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th style="width: 5%;">#</th>
                                                    <th>المنتج</th>
                                                    <th>المستودع</th>
                                                    <th class="text-center">الرصيد المتوفر</th>
                                                    <th class="text-center">مقترح من الطلبات</th>
                                                    <th class="text-center">تكلفة الوحدة (ريال)</th>
                                                    <th class="text-center">الكمية المراد صرفها</th>
                                                    <th class="text-center">الوحدة</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $suggestedFilled = []; @endphp
                                                @foreach($finishedGoods as $index => $balance)
                                                    @php
                                                        $suggested = (int) ($suggestedQuantities[$balance->item_id] ?? 0);
                                                        $defaultQty = 0;
                                                        if ($suggested > 0 && !isset($suggestedFilled[$balance->item_id])) {
                                                            $defaultQty = min($suggested, (int) $balance->qty_on_hand);
                                                            $suggestedFilled[$balance->item_id] = true;
                                                        }
                                                    @endphp
                                                    <tr data-unit-cost="{{ number_format((float)$balance->avg_cost, 4, '.', '') }}">
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>
                                                            <strong>{{ $balance->item->name }}</strong>
                                                            @if($balance->item->group)
                                                                <br><small class="text-muted">{{ $balance->item->group->name }}</small>
                                                            @endif
                                                        </td>
                                                        <td>{{ $balance->warehouse->name }}</td>
                                                        <td class="text-center fw-bold">
                                                            <span class="badge bg-info text-dark">{{ number_format($balance->qty_on_hand, 0) }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            @if($suggested > 0)
                                                                <span class="badge bg-primary">{{ $suggested }}</span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="text-success fw-bold">{{ number_format((float)$balance->avg_cost, 2) }}</span>
                                                        </td>
                                                        <td>
                                                            <input type="hidden" name="items[{{ $index }}][item_id]" value="{{ $balance->item_id }}">
                                                            <input type="hidden" name="items[{{ $index }}][warehouse_id]" value="{{ $balance->warehouse_id }}">
                                                            <input type="hidden" name="items[{{ $index }}][item_name]" value="{{ $balance->item->name }}">
                                                            <input type="number" 
                                                                   name="items[{{ $index }}][quantity]" 
                                                                   class="form-control text-center" 
                                                                   step="1" 
                                                                   min="0" 
                                                                   max="{{ $balance->qty_on_hand }}"
                                                                   value="{{ $defaultQty }}">
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge bg-secondary">{{ $balance->item->unit_of_measure ?? 'قطعة' }}</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-warning text-center mb-0">
                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                        لا توجد منتجات نهائية جاهزة في المخزون
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- ملخص الكمية -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="bi bi-calculator me-1"></i> ملخص الكمية</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="text-center p-3 bg-light rounded">
                                            <div class="display-6 text-primary" id="totalItems">0</div>
                                            <small class="text-muted">إجمالي القطع</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-center p-3 bg-light rounded">
                                            <div class="display-6 text-success" id="totalOrders">{{ $detailInvoice->orderItems->count() }}</div>
                                            <small class="text-muted">عدد الطلبات</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-center p-3 bg-light rounded">
                                            <div class="display-6 text-info" id="totalValue">0.00</div>
                                            <small class="text-muted">القيمة التقريبية (ريال)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            <strong>تنبيه هام:</strong>
                            <ul class="mb-0 mt-2">
                                <li>سيتم خصم المنتجات من المخزون فور التأكيد</li>
                                <li>لا يمكن تعديل الكمية بعد الصرف (يمكن الإلغاء فقط)</li>
                                <li>تأكد من أن جميع الثياب جاهزة ومطابقة لطلب العميل</li>
                                <li>بعد الصرف، تكون الفاتورة جاهزة للتسليم</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('detail-invoices.show', $detailInvoice->id) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> رجوع
                            </a>
                            <button type="submit" class="btn btn-success btn-lg px-5" id="confirmBtn">
                                <i class="bi bi-check-circle me-1"></i> تأكيد صرف المنتجات
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // حساب الملخص عند تغيير الكميات
    $('input[name*="quantity"]').on('input', function() {
        calculateSummary();
    });

    // دالة حساب الملخص
    function calculateSummary() {
        let totalItems = 0;
        let totalValue = 0;

        $('input[name*="quantity"]').each(function() {
            const quantity = parseInt($(this).val()) || 0;
            const balanceRow = $(this).closest('tr');
            const unitCost = parseFloat(balanceRow.attr('data-unit-cost') || 0);
            
            totalItems += quantity;
            totalValue += quantity * unitCost;
        });

        $('#totalItems').text(totalItems);
        $('#totalValue').text(totalValue.toFixed(2));
    }

    // تأكيد قبل الإرسال
    $('#issueForm').on('submit', function(e) {
        const totalItems = parseInt($('#totalItems').text());
        
        if (totalItems === 0) {
            e.preventDefault();
            alert('يرجى تحديد الكمية المراد صرفها');
            return;
        }

        if (!confirm('هل أنت متأكد من صرف المنتجات النهائية؟ سيتم الخصم الفوري من المخزون.')) {
            e.preventDefault();
        }
    });

    // تحميل القيم الافتراضية (كمية كل طلب)
    @php
        $orderCounts = $detailInvoice->orderItems->count();
    @endphp
    // يمكن تعيين الكمية الافتراضية هنا إذا لزم الأمر
});
</script>
@endpush
@endsection