@extends('layouts.app')

@section('title', 'جرد المخزون')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-clipboard-check me-2"></i> جرد المخزون
                    </h4>
                </div>
                
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>تعليمات الجرد:</strong>
                        <ol class="mb-0 mt-2">
                            <li>اختر المستودع الذي تريد جرده</li>
                            <li>اختر نوع الجرد (كامل أو جزئي)</li>
                            <li>إذا اخترت جزئي، حدد الأصناف المراد جردها</li>
                            <li>بعد الانتهاء من العد، أنهِ الجلسة لتحديث المخزون تلقائيًا</li>
                        </ol>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="bi bi-plus-circle me-1"></i> إنشاء جلسة جرد جديدة</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('stock-count.create-session') }}" method="POST">
                                        @csrf
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">المستودع <span class="text-danger">*</span></label>
                                            <select name="warehouse_id" class="form-select" required>
                                                <option value="">اختر المستودع</option>
                                                @foreach($warehouses as $warehouse)
                                                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">نوع الجرد <span class="text-danger">*</span></label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="count_type" id="countTypeFull" value="full" checked>
                                                <label class="form-check-label" for="countTypeFull">
                                                    جرد كامل (جميع الأصناف في المستودع)
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="count_type" id="countTypePartial" value="partial">
                                                <label class="form-check-label" for="countTypePartial">
                                                    جرد جزئي (أصناف محددة)
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div id="partialItemsSection" class="mb-3" style="display:none;">
                                            <label class="form-label fw-bold">اختر الأصناف <span class="text-danger">*</span></label>
                                            <select name="item_ids[]" class="form-select select2-multiple" multiple="multiple" disabled>
                                                @foreach($items as $item)
                                                    <option value="{{ $item->id }}">{{ $item->name }} ({{ $item->group->name ?? '-' }})</option>
                                                @endforeach
                                            </select>
                                            <small class="text-muted">اضغط Ctrl لاختيار عدة أصناف</small>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="bi bi-play-circle me-1"></i> بدء جلسة جرد جديدة
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="bi bi-list-ul me-1"></i> الجلسات النشطة</h5>
                                </div>
                                <div class="card-body">
                                    @if($pendingCounts > 0)
                                        <div class="alert alert-warning">
                                            <i class="bi bi-exclamation-triangle me-1"></i>
                                            لديك <strong>{{ $pendingCounts }}</strong> جلسة جرد نشطة لم تكتمل بعد.
                                            <a href="{{ route('stock-count.sessions') }}" class="alert-link">عرض الجلسات</a>
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <i class="bi bi-check-circle fs-1 text-success d-block mb-2"></i>
                                            <p class="text-muted mb-0">لا توجد جلسات جرد نشطة</p>
                                        </div>
                                    @endif
                                    
                                    <div class="mt-4">
                                        <h6 class="fw-bold mb-3">إحصائيات الجرد</h6>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="card bg-light">
                                                    <div class="card-body text-center">
                                                        <div class="display-6 text-primary">12</div>
                                                        <small>جرد هذا الشهر</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="card bg-light">
                                                    <div class="card-body text-center">
                                                        <div class="display-6 text-success">98.5%</div>
                                                        <small>مطابقة المخزون</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
    // تفعيل/تعطيل اختيار الأصناف حسب نوع الجرد
    $('input[name="count_type"]').change(function() {
        if($(this).val() === 'partial') {
            $('#partialItemsSection').show();
            $('select[name="item_ids[]"]').prop('disabled', false);
        } else {
            $('#partialItemsSection').hide();
            $('select[name="item_ids[]"]').prop('disabled', true);
        }
    });
    
    // تفعيل Select2 للأصناف المتعددة
    $('.select2-multiple').select2({
        placeholder: "اختر الأصناف...",
        width: '100%'
    });
});
</script>
@endpush
@endsection