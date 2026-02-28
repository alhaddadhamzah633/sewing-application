@extends('layouts.app')

@section('title', 'جلسة جرد - ' . $session->id)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">
                            <i class="bi bi-clipboard-check me-2"></i> جلسة جرد #{{ $session->id }}
                        </h4>
                        <small class="text-muted">
                            المستودع: <strong>{{ $warehouse->name }}</strong> | 
                            النوع: <span class="badge bg-{{ $session->count_type === 'full' ? 'primary' : 'info' }}">{{ $session->count_type === 'full' ? 'كامل' : 'جزئي' }}</span> |
                            الحالة: <span class="badge bg-warning text-dark">قيد التنفيذ</span>
                        </small>
                    </div>
                    <div>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelModal">
                            <i class="bi bi-x-circle me-1"></i> إلغاء الجلسة
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- شريط التقدم -->
                    @php
                        $totalItems = $countItems->count();
                        $countedItems = $countItems->where('status', 'counted')->count();
                        $progress = $totalItems > 0 ? round(($countedItems / $totalItems) * 100) : 0;
                    @endphp
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>تم عد {{ $countedItems }} من أصل {{ $totalItems }} صنف</span>
                            <span>{{ $progress }}%</span>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progress }}%">
                                {{ $progress }}%
                            </div>
                        </div>
                    </div>
                    
                    <!-- جدول الأصناف للجرد -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th>الصنف</th>
                                    <th>المجموعة</th>
                                    <th class="text-center" style="width: 15%;">الباركود</th>
                                    <th class="text-center" style="width: 15%;">الرصيد النظامي</th>
                                    <th class="text-center" style="width: 20%;">
                                        <i class="bi bi-upc-scan me-1"></i> الكمية المعدودة
                                    </th>
                                    <th class="text-center" style="width: 15%;">الفرق</th>
                                    <th class="text-center" style="width: 10%;">الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($countItems as $index => $item)
                                    <tr class="{{ $item->status === 'counted' ? 'table-success' : '' }}">
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $item->item_name }}</strong></td>
                                        <td>
                                            @if($item->group_name)
                                                <span class="badge bg-secondary">{{ $item->group_name }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($item->barcode)
                                                <span class="badge bg-info text-dark">{{ $item->barcode }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center fw-bold">
                                            <span class="badge bg-primary">{{ number_format($item->system_qty, 2) }}</span>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input type="number" 
                                                       class="form-control counted-qty text-center" 
                                                       data-item-id="{{ $item->item_id }}"
                                                       data-session-id="{{ $session->id }}"
                                                       placeholder="أدخل الكمية"
                                                       {{ $item->status === 'counted' ? 'disabled' : '' }}
                                                       value="{{ $item->counted_qty ?? '' }}">
                                                <button class="btn btn-outline-primary scan-btn" type="button" title="مسح باركود">
                                                    <i class="bi bi-upc-scan"></i>
                                                </button>
                                            </div>
                                            @if($item->status === 'counted')
                                                <small class="text-success mt-1 d-block">
                                                    <i class="bi bi-check-circle me-1"></i> تم العد
                                                </small>
                                            @endif
                                        </td>
                                        <td class="text-center fw-bold">
                                            @if($item->difference !== null)
                                                @if($item->difference > 0)
                                                    <span class="badge bg-success">+{{ number_format($item->difference, 2) }}</span>
                                                @elseif($item->difference < 0)
                                                    <span class="badge bg-danger">{{ number_format($item->difference, 2) }}</span>
                                                @else
                                                    <span class="badge bg-secondary">0.00</span>
                                                @endif
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($item->status === 'counted')
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-lg me-1"></i> معدود
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-clock me-1"></i> متبقي
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- أزرار الإجراءات -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('stock-count.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> رجوع
                        </a>
                        <button type="button" 
                                class="btn btn-success btn-lg px-5 {{ $countedItems === 0 ? 'disabled' : '' }}" 
                                id="finalizeBtn"
                                {{ $countedItems === 0 ? 'disabled' : '' }}>
                            <i class="bi bi-check-circle me-1"></i> إنهاء الجلسة
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal إلغاء الجلسة -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-1"></i> تأكيد الإلغاء</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من إلغاء جلسة الجرد؟ سيتم حذف جميع البيانات وسيفقد التقدم المحرز.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <a href="{{ route('stock-count.cancel-session', $session->id) }}" class="btn btn-danger">
                    <i class="bi bi-x-circle me-1"></i> إلغاء الجلسة نهائياً
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal إنهاء الجلسة -->
<div class="modal fade" id="finalizeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-check-circle me-1"></i> تأكيد إنهاء الجلسة</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-1"></i>
                    <strong>ملاحظة هامة:</strong> بعد التأكيد، سيتم:
                    <ul class="mt-2 mb-0">
                        <li>إنشاء حركة جرد في سجل المخزون</li>
                        <li>تحديث أرصدة المخزون تلقائيًا</li>
                        <li>تسجيل الفروق (الجرد الزائد/الناقص) في النظام</li>
                    </ul>
                </div>
                
                <table class="table table-sm">
                    <tr>
                        <th>إجمالي الأصناف:</th>
                        <td>{{ $totalItems }}</td>
                    </tr>
                    <tr>
                        <th>تم عدها:</th>
                        <td><span class="badge bg-success">{{ $countedItems }}</span></td>
                    </tr>
                    <tr>
                        <th>متبقي:</th>
                        <td><span class="badge bg-warning text-dark">{{ $totalItems - $countedItems }}</span></td>
                    </tr>
                </table>
                
                @if($totalItems > $countedItems)
                    <div class="alert alert-warning mt-3">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        <strong>تنبيه:</strong> لم يتم عد جميع الأصناف. الأصناف غير المعدودة سيتم تجاهلها.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <a href="{{ route('stock-count.finalize-session', $session->id) }}" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i> تأكيد وإنهاء الجلسة
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // تسجيل الكمية عند الضغط على Enter
    $('.counted-qty').keypress(function(e) {
        if(e.which == 13) { // Enter key
            saveCount($(this));
        }
    });
    
    // تسجيل الكمية عند فقدان التركيز
    $('.counted-qty').blur(function() {
        if($(this).val().trim() !== '') {
            saveCount($(this));
        }
    });
    
    // دالة حفظ الكمية
    function saveCount(input) {
        const itemId = input.data('item-id');
        const sessionId = input.data('session-id');
        const countedQty = input.val();
        
        if(countedQty === '' || parseFloat(countedQty) < 0) {
            alert('يرجى إدخال كمية صحيحة');
            return;
        }
        
        $.ajax({
            url: '/stock-count/' + sessionId + '/update',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                item_id: itemId,
                counted_qty: countedQty
            },
            success: function(response) {
                if(response.success) {
                    // تحديث عرض الفرق
                    const row = input.closest('tr');
                    const diffCell = row.find('td:eq(6)');
                    
                    if(response.difference > 0) {
                        diffCell.html(`<span class="badge bg-success">+${response.difference_formatted}</span>`);
                    } else if(response.difference < 0) {
                        diffCell.html(`<span class="badge bg-danger">${response.difference_formatted}</span>`);
                    } else {
                        diffCell.html(`<span class="badge bg-secondary">0.00</span>`);
                    }
                    
                    // تحديث حالة الصنف
                    row.find('td:eq(7)').html(`
                        <span class="badge bg-success">
                            <i class="bi bi-check-lg me-1"></i> معدود
                        </span>
                    `);
                    
                    row.addClass('table-success');
                    input.prop('disabled', true);
                    
                    // تحديث شريط التقدم
                    location.reload();
                } else {
                    alert(response.message || 'حدث خطأ أثناء الحفظ');
                }
            },
            error: function() {
                alert('حدث خطأ أثناء الحفظ. يرجى المحاولة مرة أخرى.');
            }
        });
    }
    
    // فتح نافذة إنهاء الجلسة
    $('#finalizeBtn').click(function() {
        $('#finalizeModal').modal('show');
    });
    
    // مسح الباركود (سيتم تطويره لاحقًا)
    $('.scan-btn').click(function() {
        alert('ميزة مسح الباركود ستكون متاحة في التحديث القادم');
    });
});
</script>
@endpush
@endsection