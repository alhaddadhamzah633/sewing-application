@extends('layouts.app')

@section('title', 'استلام منتج نهائي من الإنتاج - ' . $orderItem->order_number)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">
                            <i class="bi bi-box-arrow-in-down me-2"></i> استلام منتج نهائي من الإنتاج
                        </h4>
                        <small class="text-light">
                            الطلب: <strong>{{ $orderItem->order_number }}</strong> |
                            الصنف: <strong>{{ $orderItem->item->name ?? '-' }}</strong> |
                            الكمية في الطلب: <strong>{{ $orderItem->quantity }}</strong>
                        </small>
                    </div>
                    <a href="{{ route('detail-invoices.show', $orderItem->detail_invoice_id) }}" class="btn btn-light btn-sm">
                        <i class="bi bi-arrow-right me-1"></i> رجوع
                    </a>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <ul class="mb-0">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-1"></i>
                        تسجيل استلام المنتج النهائي يزيد رصيد الصنف في المستودع المحدد (حركة إيصال إنتاج).
                    </div>

                    <form action="{{ route('production.receipt.store', $orderItem->id) }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">المستودع <span class="text-danger">*</span></label>
                                <select name="warehouse_id" class="form-select" required>
                                    <option value="">-- اختر المستودع --</option>
                                    @foreach($warehouses as $w)
                                        <option value="{{ $w->id }}" {{ old('warehouse_id') == $w->id ? 'selected' : '' }}>{{ $w->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">الكمية المستلمة <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" class="form-control" step="0.001" min="0.01" value="{{ old('quantity', $orderItem->quantity) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">تكلفة الوحدة (ريال) <small class="text-muted">اختياري</small></label>
                                <input type="number" name="unit_cost" class="form-control" step="0.01" min="0" value="{{ old('unit_cost', $defaultCost) }}">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-lg me-1"></i> تسجيل الاستلام
                                </button>
                                <a href="{{ route('detail-invoices.show', $orderItem->detail_invoice_id) }}" class="btn btn-secondary">إلغاء</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
