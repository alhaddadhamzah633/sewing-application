@extends('layouts.app')

@section('title', 'تفاصيل رصيد المخزون')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-info text-dark d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-box-seam me-2"></i> تفاصيل رصيد: {{ $inventoryBalance->item->name }}
                    </h4>
                    <a href="{{ route('inventory-balances.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> رجوع للقائمة
                    </a>
                </div>

                <div class="card-body">
                    <!-- معلومات الرصيد الأساسية -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0"><i class="bi bi-info-circle me-1"></i> معلومات الصنف</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th style="width: 120px;">اسم الصنف:</th>
                                            <td><strong>{{ $inventoryBalance->item->name }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>الباركود:</th>
                                            <td>{{ $inventoryBalance->item->barcode ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>المجموعة:</th>
                                            <td>
                                                @if($inventoryBalance->item->group)
                                                    <span class="badge bg-secondary">{{ $inventoryBalance->item->group->name }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>الوصف:</th>
                                            <td>{{ $inventoryBalance->item->description ?? '-' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="bi bi-building me-1"></i> معلومات المستودع</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th style="width: 120px;">اسم المستودع:</th>
                                            <td><strong>{{ $inventoryBalance->warehouse->name }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>الكود:</th>
                                            <td>{{ $inventoryBalance->warehouse->code }}</td>
                                        </tr>
                                        <tr>
                                            <th>الحالة:</th>
                                            <td>
                                                @if($inventoryBalance->warehouse->active)
                                                    <span class="badge bg-success">نشط</span>
                                                @else
                                                    <span class="badge bg-danger">غير نشط</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>افتراضي:</th>
                                            <td>
                                                @if($inventoryBalance->warehouse->is_default)
                                                    <span class="badge bg-primary">نعم</span>
                                                @else
                                                    <span class="badge bg-secondary">لا</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- بطاقة الرصيد الرئيسية -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card border-info">
                                <div class="card-body text-center">
                                    <h5 class="text-info mb-2">
                                        <i class="bi bi-boxes me-1"></i> الكمية المتاحة
                                    </h5>
                                    <h1 class="mb-0 text-info">{{ number_format($inventoryBalance->qty_on_hand, 2) }}</h1>
                                    <small class="text-muted">وحدة</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-warning">
                                <div class="card-body text-center">
                                    <h5 class="text-warning mb-2">
                                        <i class="bi bi-cash-coin me-1"></i> متوسط التكلفة
                                    </h5>
                                    <h1 class="mb-0 text-warning">{{ number_format($inventoryBalance->avg_cost, 2) }}</h1>
                                    <small class="text-muted">ريال للوحدة</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-success">
                                <div class="card-body text-center">
                                    <h5 class="text-success mb-2">
                                        <i class="bi bi-graph-up me-1"></i> القيمة الإجمالية
                                    </h5>
                                    <h1 class="mb-0 text-success">{{ number_format($inventoryBalance->total_cost, 2) }}</h1>
                                    <small class="text-muted">ريال</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- معلومات إضافية ومؤشرات -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="bi bi-bar-chart-line me-1"></i> مؤشرات المخزون</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">الحد الأدنى للمخزون</label>
                                        <div class="input-group">
                                            <input type="number" 
                                                   class="form-control" 
                                                   id="minStockInput" 
                                                   value="{{ $inventoryBalance->item->min_stock_level ?? 0 }}"
                                                   min="0"
                                                   step="0.01">
                                            <button class="btn btn-primary" type="button" id="updateMinStockBtn">
                                                <i class="bi bi-check-circle"></i> تحديث
                                            </button>
                                        </div>
                                        <small class="text-muted">سيتم تنبيهك عند الوصول لهذا المستوى</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">حالة المخزون</label>
                                        @if($inventoryBalance->qty_on_hand <= 0)
                                            <div class="alert alert-danger">
                                                <i class="bi bi-x-circle me-1"></i> نفذ من المخزون - عاجل للطلب
                                            </div>
                                        @elseif($inventoryBalance->qty_on_hand <= ($inventoryBalance->item->min_stock_level ?? 0))
                                            <div class="alert alert-warning">
                                                <i class="bi bi-exclamation-triangle me-1"></i> مستوى منخفض - يوصى بالطلب
                                            </div>
                                        @else
                                            <div class="alert alert-success">
                                                <i class="bi bi-check-circle me-1"></i> مستوى مخزون جيد
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">إحصائيات الصنف</label>
                                        <ul class="list-unstyled mb-0">
                                            <li><i class="bi bi-receipt me-1"></i> مشتريات: <strong>{{ $inventoryBalance->item->purchase_lines_count ?? 0 }}</strong> عملية</li>
                                            <li><i class="bi bi-scissors me-1"></i> استخدامات في الإنتاج: <strong>{{ $inventoryBalance->item->order_items_count ?? 0 }}</strong> طلب</li>
                                            <li><i class="bi bi-clock-history me-1"></i> آخر تحديث: {{ $inventoryBalance->updated_at->diffForHumans() }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- آخر الحركات -->
                    <div class="card">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><i class="bi bi-clock-history me-1"></i> آخر 10 حركات لهذا الصنف</h6>
                            <a href="{{ route('inventory-transactions.index', ['item_id' => $inventoryBalance->item_id]) }}" 
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-list-ul me-1"></i> عرض جميع الحركات
                            </a>
                        </div>
                        <div class="card-body">
                            @if($recentTransactions->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>رقم الحركة</th>
                                                <th>التاريخ</th>
                                                <th>النوع</th>
                                                <th>الكمية الواردة</th>
                                                <th>الكمية المنصرفة</th>
                                                <th>سعر الوحدة</th>
                                                <th>القيمة</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($recentTransactions as $tx)
                                                <tr>
                                                    <td><strong>{{ $tx->tx_number }}</strong></td>
                                                    <td>{{ \Carbon\Carbon::parse($tx->tx_date)->format('d/m/Y') }}</td>
                                                    <td>
                                                        @if($tx->tx_type === 'OPENING_BALANCE')
                                                            <span class="badge bg-secondary">رصيد افتتاحي</span>
                                                        @elseif($tx->tx_type === 'PURCHASE_RECEIPT')
                                                            <span class="badge bg-success">استلام شراء</span>
                                                        @elseif($tx->tx_type === 'SALE_ISSUE')
                                                            <span class="badge bg-danger">صرف مبيعات</span>
                                                        @elseif($tx->tx_type === 'PRODUCTION_ISSUE')
                                                            <span class="badge bg-warning text-dark">صرف إنتاج</span>
                                                        @elseif($tx->tx_type === 'PRODUCTION_RECEIPT')
                                                            <span class="badge bg-info text-dark">استلام إنتاج</span>
                                                        @elseif($tx->tx_type === 'ADJUST_IN')
                                                            <span class="badge bg-primary">جرد زائد</span>
                                                        @elseif($tx->tx_type === 'ADJUST_OUT')
                                                            <span class="badge bg-danger">جرد ناقص</span>
                                                        @elseif($tx->tx_type === 'TRANSFER')
                                                            <span class="badge bg-purple">تحويل</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if($tx->qty_in > 0)
                                                            <span class="badge bg-success">{{ number_format($tx->qty_in, 2) }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if($tx->qty_out > 0)
                                                            <span class="badge bg-danger">{{ number_format($tx->qty_out, 2) }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">{{ number_format($tx->unit_cost, 2) }} ريال</td>
                                                    <td class="text-center">
                                                        <strong>{{ number_format($tx->total_cost, 2) }} ريال</strong>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="bi bi-inbox fs-2 text-muted d-block mb-2"></i>
                                    <p class="text-muted mb-0">لا توجد حركات لهذا الصنف</p>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // تحديث الحد الأدنى للمخزون
    $('#updateMinStockBtn').on('click', function() {
        const minStock = $('#minStockInput').val();
        const balanceId = {{ $inventoryBalance->id }};
        
        if(minStock === '' || parseFloat(minStock) < 0) {
            alert('يرجى إدخال قيمة صحيحة للحد الأدنى');
            return;
        }
        
        $.ajax({
            url: '/inventory-balances/' + balanceId + '/update-min-stock',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                min_stock_level: minStock
            },
            success: function(response) {
                if(response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم التحديث',
                        text: response.message,
                        timer: 2000
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: 'حدث خطأ أثناء التحديث',
                });
            }
        });
    });
});
</script>
@endpush
@endsection