@extends('layouts.app')

@section('title', 'تحويلات المخزون')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-arrow-left-right me-2"></i> تحويلات المخزون
                    </h4>
                    @if(auth()->user()->hasPermission('inventory_transactions.create'))
                        <a href="{{ route('stock-transfers.create') }}" class="btn btn-light">
                            <i class="bi bi-plus-circle me-1"></i> تحويل جديد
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

                    <!-- فلاتر -->
                    <form method="GET" action="{{ route('stock-transfers.index') }}" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <input type="text" name="q" class="form-control" 
                                       placeholder="بحث برقم التحويل" 
                                       value="{{ request('q') }}">
                            </div>
                            <div class="col-md-2">
                                <select name="status" class="form-select">
                                    <option value="all">الكل - جميع الحالات</option>
                                    <option value="completed">مكتمل</option>
                                    <option value="pending">قيد التنفيذ</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-1"></i> بحث
                                </button>
                            </div>
                            <div class="col-md-2">
                                <a href="{{ route('stock-transfers.index') }}" class="btn btn-secondary w-100">
                                    <i class="bi bi-arrow-clockwise me-1"></i> إعادة تعيين
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- جدول التحويلات -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 80px;">#</th>
                                    <th>رقم التحويل</th>
                                    <th>التاريخ</th>
                                    <th>من مستودع</th>
                                    <th>إلى مستودع</th>
                                    <th>عدد الأصناف</th>
                                    <th>القيمة</th>
                                    <th>الحالة</th>
                                    <th style="width: 120px;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transfers as $index => $transfer)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $transfer->tx_number }}</strong></td>
                                        <td>{{ $transfer->tx_date->format('d/m/Y') }}</td>
                                        <td>
                                            @php
                                                $fromWarehouse = $transfer->lines->where('qty_out', '>', 0)->first();
                                            @endphp
                                            {{ $fromWarehouse ? $fromWarehouse->warehouse->name : '-' }}
                                        </td>
                                        <td>
                                            @php
                                                $toWarehouse = $transfer->lines->where('qty_in', '>', 0)->first();
                                            @endphp
                                            {{ $toWarehouse ? $toWarehouse->warehouse->name : '-' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-dark">
                                                {{ $transfer->lines->count() / 2 }} صنف
                                            </span>
                                        </td>
                                        <td>
                                            <strong class="text-success">
                                                {{ number_format($transfer->lines->sum('total_cost') / 2, 2) }} ريال
                                            </strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle me-1"></i> مكتمل
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('stock-transfers.show', $transfer->id) }}" 
                                                   class="btn btn-info" title="عرض التفاصيل">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                
                                                @if(auth()->user()->hasPermission('inventory_transactions.delete'))
                                                    <form action="{{ route('stock-transfers.cancel', $transfer->id) }}" 
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('هل أنت متأكد من إلغاء هذا التحويل؟ سيتم عكس الحركة.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger" title="إلغاء">
                                                            <i class="bi bi-x-circle"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                            <p class="text-muted mb-0">لا يوجد تحويلات</p>
                                            <a href="{{ route('stock-transfers.create') }}" class="btn btn-primary mt-2">
                                                <i class="bi bi-plus-circle me-1"></i> إنشاء تحويل جديد
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($transfers->hasPages())
                        <div class="mt-4">
                            {{ $transfers->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection