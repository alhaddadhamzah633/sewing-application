@extends('layouts.app')

@section('title', 'تعديل مستودع')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil-square me-2"></i> تعديل مستودع: {{ $warehouse->name }}
                    </h4>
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

                    <form action="{{ route('warehouses.update', $warehouse->id) }}" method="POST" id="warehouseForm">
                        @csrf
                        @method('PUT')

                        <!-- معلومات الشركة (للعرض فقط) -->
                        <div class="alert alert-info mb-4">
                            <i class="bi bi-building me-1"></i> 
                            <strong>الشركة:</strong> {{ $warehouse->company->name ?? 'غير محدد' }}
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-tag me-1"></i> كود المستودع <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="code" 
                                       class="form-control @error('code') is-invalid @enderror" 
                                       value="{{ old('code', $warehouse->code) }}" 
                                       placeholder="WH-001" 
                                       maxlength="20"
                                       required>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">رمز مختصر للمستودع</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-building me-1"></i> اسم المستودع <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="name" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $warehouse->name) }}" 
                                       placeholder="المستودع الرئيسي" 
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-star me-1"></i> المستودع الافتراضي
                                </label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="is_default" 
                                           id="isDefault" 
                                           value="1" 
                                           {{ old('is_default', $warehouse->is_default) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isDefault">
                                        جعل هذا المستودع افتراضيًا
                                    </label>
                                </div>
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i>
                                    سيتم استخدام هذا المستودع تلقائيًا في عمليات الشراء والمخزون
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-toggle-on me-1"></i> الحالة
                                </label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="active" 
                                           id="isActive" 
                                           value="1" 
                                           {{ old('active', $warehouse->active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isActive">
                                        نشط (يمكن استخدامه في العمليات)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-info-circle me-1"></i> ملاحظات إضافية
                            </label>
                            <textarea name="notes" 
                                      class="form-control @error('notes') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="ملاحظات أو تعليمات خاصة بالمستودع">{{ old('notes', $warehouse->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-1"></i>
                            <strong>معلومات المستودع:</strong><br>
                            <small>
                                • تاريخ الإنشاء: {{ $warehouse->created_at->format('d/m/Y h:i A') }}<br>
                                • تم الإنشاء بواسطة: {{ $warehouse->creator->name ?? 'غير معروف' }}<br>
                                @if($warehouse->updated_at)
                                    • آخر تعديل: {{ $warehouse->updated_at->diffForHumans() }}
                                @endif
                            </small>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('warehouses.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> رجوع للقائمة
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-check-circle me-1"></i> تحديث المستودع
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
    // التحقق من فراغ النموذج قبل الإرسال
    $('#warehouseForm').on('submit', function(e) {
        let code = $('input[name="code"]').val().trim();
        let name = $('input[name="name"]').val().trim();
        
        if(!code || !name) {
            e.preventDefault();
            alert('يرجى ملء جميع الحقول المطلوبة');
            return false;
        }
    });
});
</script>
@endpush
@endsection