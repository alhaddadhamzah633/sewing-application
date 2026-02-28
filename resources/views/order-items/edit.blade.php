@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card table-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">تعديل الطلب #{{ $order->order_number }} - الفاتورة #{{ $order->detailInvoice->invoice_number }}</h5>
                    <a href="{{ route('detail-invoices.show', $order->detail_invoice_id) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-right me-1"></i> رجوع
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('order-items.update', $order->id) }}" method="POST" id="orderForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="detail_invoice_id" value="{{ $order->detail_invoice_id }}">

                        <!-- معلومات أساسية -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 text-primary">المعلومات الأساسية</h6>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="order_number" class="form-label fw-semibold">رقم الطلب</label>
                                    <input type="text" class="form-control @error('order_number') is-invalid @enderror" 
                                           id="order_number" name="order_number" value="{{ old('order_number', $order->order_number) }}" 
                                           required readonly>
                                    <small class="form-text text-muted">لا يمكن تعديل رقم الطلب</small>
                                    @error('order_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="detail_type_id" class="form-label fw-semibold">نوع التفاصيل</label>
                                    <select class="form-select @error('detail_type_id') is-invalid @enderror" id="detail_type_id" name="detail_type_id" required>
                                        <option value="">اختر نوع التفاصيل</option>
                                        @foreach($detailTypes as $type)
                                            <option value="{{ $type->id }}" {{ old('detail_type_id', $order->detail_type_id) == $type->id ? 'selected' : '' }}>
                                                {{ $type->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('detail_type_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="fabric_type" class="form-label fw-semibold">نوع القماش</label>
                                    <select class="form-select @error('fabric_type') is-invalid @enderror" id="fabric_type" name="fabric_type" required>
                                        <option value="">اختر نوع القماش</option>
                                        <option value="W" {{ old('fabric_type', $order->fabric_type) == 'W' ? 'selected' : '' }}>W</option>
                                        <option value="CR" {{ old('fabric_type', $order->fabric_type) == 'CR' ? 'selected' : '' }}>CR</option>
                                        <option value="CR-D" {{ old('fabric_type', $order->fabric_type) == 'CR-D' ? 'selected' : '' }}>CR-D</option>
                                        <option value="W+CR" {{ old('fabric_type', $order->fabric_type) == 'W+CR' ? 'selected' : '' }}>W+CR</option>
                                        <option value="W+CR-D" {{ old('fabric_type', $order->fabric_type) == 'W+CR-D' ? 'selected' : '' }}>W+CR-D</option>
                                        <option value="رصاصي" {{ old('fabric_type', $order->fabric_type) == 'رصاصي' ? 'selected' : '' }}>رصاصي</option>
                                    </select>
                                    @error('fabric_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- الفريق والصنف -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 text-primary">الفريق والصنف</h6>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="cutter_id" class="form-label fw-semibold">القصاص</label>
                                    <select class="form-select @error('cutter_id') is-invalid @enderror" id="cutter_id" name="cutter_id">
                                        <option value="">اختر القصاص</option>
                                        @foreach($cutters as $cutter)
                                            <option value="{{ $cutter->id }}" {{ old('cutter_id', $order->cutter_id) == $cutter->id ? 'selected' : '' }}>
                                                {{ $cutter->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cutter_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="tailor_id" class="form-label fw-semibold">الخياط</label>
                                    <select class="form-select @error('tailor_id') is-invalid @enderror" id="tailor_id" name="tailor_id">
                                        <option value="">اختر الخياط</option>
                                        @foreach($tailors as $tailor)
                                            <option value="{{ $tailor->id }}" {{ old('tailor_id', $order->tailor_id) == $tailor->id ? 'selected' : '' }}>
                                                {{ $tailor->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('tailor_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="item_id" class="form-label fw-semibold">الصنف</label>
                                    <select class="form-select @error('item_id') is-invalid @enderror" id="item_id" name="item_id" required>
                                        <option value="">اختر الصنف</option>
                                        @foreach($items as $item)
                                            <option value="{{ $item->id }}" {{ old('item_id', $order->item_id) == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('item_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="quantity" class="form-label fw-semibold">الكمية</label>
                                    <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                           id="quantity" name="quantity" value="{{ old('quantity', $order->quantity) }}" 
                                           min="1" required>
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- الأسعار والخدمات -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 text-primary">الأسعار والخدمات</h6>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="price" class="form-label fw-semibold">السعر</label>
                                    <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                                           id="price" name="price" value="{{ old('price', $order->price) }}" 
                                           min="0" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="service_type" class="form-label fw-semibold">نوع الخدمة</label>
                                    <input type="text" class="form-control @error('service_type') is-invalid @enderror" 
                                           id="service_type" name="service_type" value="{{ old('service_type', $order->service_type) }}">
                                    @error('service_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="service_price" class="form-label fw-semibold">سعر الخدمة</label>
                                    <input type="number" step="0.01" class="form-control @error('service_price') is-invalid @enderror" 
                                           id="service_price" name="service_price" value="{{ old('service_price', $order->service_price) }}" 
                                           min="0">
                                    @error('service_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
 <!-- ملاحظات الطلب -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 text-primary">ملاحظات الطلب</h6>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="note" class="form-label fw-semibold">ملاحظات</label>
                                    <textarea
                                        class="form-control @error('note') is-invalid @enderror"
                                        id="note"
                                        name="note"
                                        rows="3"
                                        placeholder="أي ملاحظات خاصة بالطلب">{{ old('note', $order->note) }}</textarea>
                                    @error('note')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <!-- الإجمالي -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong class="fw-semibold">الإجمالي الحالي: </strong>
                                        <span class="fs-4 fw-bold">{{ number_format($order->total, 2) }} ر.س</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <strong class="fw-semibold">الإجمالي بعد التعديل: </strong>
                                        <span id="total_amount" class="fs-4 fw-bold text-success">0.00 ر.س</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- معلومات إضافية -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 text-primary">معلومات إضافية</h6>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">تاريخ الإنشاء</label>
                                    <input type="text" class="form-control" 
                                    value="{{ $order->created_at->format('Y-m-d H:i') }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">آخر تحديث</label>
                                    <input type="text" class="form-control"
                                    value="{{ $order->updated_at->format('Y-m-d H:i') }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('detail-invoices.show', $order->detail_invoice_id) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i> إلغاء
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i> حفظ التعديلات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // حساب الإجمالي تلقائياً
    function calculateTotal() {
        const quantity = parseFloat(document.getElementById('quantity').value) || 0;
        const price = parseFloat(document.getElementById('price').value) || 0;
        const servicePrice = parseFloat(document.getElementById('service_price').value) || 0;
        
        const total = (quantity * price) + servicePrice;
        document.getElementById('total_amount').textContent = total.toFixed(2) + ' ر.س';
    }

    // إضافة مستمعين للأحداث
    document.getElementById('quantity').addEventListener('input', calculateTotal);
    document.getElementById('price').addEventListener('input', calculateTotal);
    document.getElementById('service_price').addEventListener('input', calculateTotal);

    // حساب الإجمالي عند تحميل الصفحة
    document.addEventListener('DOMContentLoaded', function() {
        calculateTotal();
    });
</script>

<style>
    /* تنسيقات النصوص للألوان في الوضع الداكن */
    body.dark-mode .form-label {
        color: #e2e8f0 !important;
    }
    
    body.dark-mode h5,
    body.dark-mode h6,
    body.dark-mode .card-header h5 {
        color: #e2e8f0 !important;
    }
    
    body.dark-mode .text-primary {
        color: #60a5fa !important;
    }
    
    body.dark-mode .form-control,
    body.dark-mode .form-select {
        background-color: #1e293b !important;
        border-color: #475569 !important;
        color: #e2e8f0 !important;
    }
    
    body.dark-mode .form-control:focus,
    body.dark-mode .form-select:focus {
        background-color: #1e293b !important;
        border-color: #2e8b57 !important;
        color: #e2e8f0 !important;
        box-shadow: 0 0 0 0.2rem rgba(46, 139, 87, 0.25) !important;
    }
    
    body.dark-mode .form-control::placeholder {
        color: #94a3b8 !important;
    }
    
    body.dark-mode .alert-info {
        background-color: #1e3a8a !important;
        border-color: #3b82f6 !important;
        color: #dbeafe !important;
    }
    
    body.dark-mode .border-bottom {
        border-color: #2e8b57 !important;
    }
    
    body.dark-mode .invalid-feedback {
        color: #fca5a5 !important;
    }
    
    body.dark-mode .btn-outline-secondary {
        color: #cbd5e1 !important;
        border-color: #475569 !important;
    }
    
    body.dark-mode .btn-outline-secondary:hover {
        background-color: #475569 !important;
        color: #f1f5f9 !important;
    }

    /* تنسيقات عامة */
    .border-bottom {
        border-color: #2e8b57 !important;
    }
    
    h6 {
        font-weight: 600;
    }
    
    .form-label {
        margin-bottom: 0.5rem;
        font-weight: 600;
    }
    
    body.light-mode h6 {
        color: #2e8b57;
    }
    
    body.light-mode .text-primary {
        color: #2e8b57 !important;
    }
    
    .text-success {
        color: #22c55e !important;
    }
    
    body.dark-mode .text-success {
        color: #4ade80 !important;
    }
</style>
@endsection