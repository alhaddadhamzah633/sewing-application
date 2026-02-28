@extends('layouts.app')

@section('title', 'فواتير الشراء')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-receipt me-2"></i> فواتير الشراء
                    </h4>
                    @if(auth()->user()->hasPermission('purchase_invoices.create'))
                        <a href="{{ route('purchase-invoices.create') }}" class="btn btn-light">
                            <i class="bi bi-plus-circle me-1"></i> فاتورة شراء جديدة
                        </a>
                    @endif
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- فلاتر البحث -->
                    <form method="GET" action="{{ route('purchase-invoices.index') }}" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <input type="text" name="q" class="form-control" 
                                       placeholder="بحث برقم الفاتورة أو الملاحظات" 
                                       value="{{ request('q') }}">
                            </div>
                            <div class="col-md-3">
                                <select name="supplier_id" class="form-select">
                                    <option value="">الكل - جميع الموردين</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" 
                                                {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="status" class="form-select">
                                    <option value="all">الكل - جميع الحالات</option>
                                    <option value="DRAFT" {{ request('status') == 'DRAFT' ? 'selected' : '' }}>مسودة</option>
                                    <option value="APPROVED" {{ request('status') == 'APPROVED' ? 'selected' : '' }}>معتمدة</option>
                                    <option value="RECEIVED" {{ request('status') == 'RECEIVED' ? 'selected' : '' }}>مستلمة</option>
                                    <option value="CANCELLED" {{ request('status') == 'CANCELLED' ? 'selected' : '' }}>ملغاة</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-1"></i> بحث
                                </button>
                            </div>
                            <div class="col-md-2">
                                <a href="{{ route('purchase-invoices.index') }}" class="btn btn-secondary w-100">
                                    <i class="bi bi-arrow-clockwise me-1"></i> إعادة تعيين
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- جدول الفواتير -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 80px;">#</th>
                                    <th>رقم الفاتورة</th>
                                    <th>المورد</th>
                                    <th>المستودع</th>
                                    <th>التاريخ</th>
                                    <th>الإجمالي</th>
                                    <th>الحالة</th>
                                    <th style="width: 120px;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($purchaseInvoices as $index => $invoice)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $invoice->invoice_number }}</strong></td>
                                        <td>{{ $invoice->supplier->name ?? '-' }}</td>
                                        <td>{{ $invoice->warehouse->name ?? '-' }}</td>
                                        <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                                        <td>
                                            <strong class="text-success">
                                                {{ number_format($invoice->total, 2) }} ريال
                                            </strong>
                                        </td>
                                        <td>
                                            @if($invoice->status === 'DRAFT')
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-pencil me-1"></i> مسودة
                                                </span>
                                            @elseif($invoice->status === 'APPROVED')
                                                <span class="badge bg-info text-dark">
                                                    <i class="bi bi-check-circle me-1"></i> معتمدة
                                                </span>
                                            @elseif($invoice->status === 'RECEIVED')
                                                <span class="badge bg-success">
                                                    <i class="bi bi-box-arrow-in-right me-1"></i> مستلمة
                                                </span>
                                            @elseif($invoice->status === 'CANCELLED')
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-x-circle me-1"></i> ملغاة
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('purchase-invoices.show', $invoice->id) }}" 
                                                   class="btn btn-info" title="عرض">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                
                                                @if($invoice->status === 'DRAFT' && auth()->user()->hasPermission('purchase_invoices.update'))
                                                    <a href="{{ route('purchase-invoices.edit', $invoice->id) }}" 
                                                       class="btn btn-warning" title="تعديل">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                @endif
                                                
                                                @if($invoice->status === 'DRAFT' && auth()->user()->hasPermission('purchase_invoices.delete'))
                                                    <form action="{{ route('purchase-invoices.destroy', $invoice->id) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger" 
                                                                onclick="return confirm('هل أنت متأكد من حذف هذه الفاتورة؟')"
                                                                title="حذف">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                            <p class="text-muted mb-0">لا يوجد فواتير شراء</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($purchaseInvoices->hasPages())
                        <div class="mt-4">
                            {{ $purchaseInvoices->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection