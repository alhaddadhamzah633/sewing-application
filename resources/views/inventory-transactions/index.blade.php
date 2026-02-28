@extends('layouts.app')

@section('title', 'حركات المخزون')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-arrow-left-right me-2"></i> حركات المخزون
                    </h4>
                    @if(auth()->user()->hasPermission('inventory_transactions.export'))
                        <a href="{{ route('inventory-transactions.export') }}" class="btn btn-light">
                            <i class="bi bi-file-earmark-excel me-1"></i> تصدير إلى Excel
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

                    <!-- فلاتر البحث المتقدمة -->
                    <form method="GET" action="{{ route('inventory-transactions.index') }}" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <input type="text" name="q" class="form-control" 
                                       placeholder="بحث برقم الحركة أو الملاحظات" 
                                       value="{{ request('q') }}">
                            </div>
                            
                            <div class="col-md-2">
                                <select name="tx_type" class="form-select">
                                    <option value="all">الكل - جميع الأنواع</option>
                                    <option value="OPENING_BALANCE" {{ request('tx_type') == 'OPENING_BALANCE' ? 'selected' : '' }}>
                                        رصيد افتتاحي
                                    </option>
                                    <option value="PURCHASE_RECEIPT" {{ request('tx_type') == 'PURCHASE_RECEIPT' ? 'selected' : '' }}>
                                        استلام شراء
                                    </option>
                                    <option value="SALE_ISSUE" {{ request('tx_type') == 'SALE_ISSUE' ? 'selected' : '' }}>
                                        صرف مبيعات
                                    </option>
                                    <option value="PRODUCTION_ISSUE" {{ request('tx_type') == 'PRODUCTION_ISSUE' ? 'selected' : '' }}>
                                        صرف إنتاج
                                    </option>
                                    <option value="PRODUCTION_RECEIPT" {{ request('tx_type') == 'PRODUCTION_RECEIPT' ? 'selected' : '' }}>
                                        استلام إنتاج
                                    </option>
                                    <option value="ADJUST_IN" {{ request('tx_type') == 'ADJUST_IN' ? 'selected' : '' }}>
                                        جرد زائد
                                    </option>
                                    <option value="ADJUST_OUT" {{ request('tx_type') == 'ADJUST_OUT' ? 'selected' : '' }}>
                                        جرد ناقص
                                    </option>
                                    <option value="TRANSFER" {{ request('tx_type') == 'TRANSFER' ? 'selected' : '' }}>
                                        تحويل بين مستودعات
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <select name="warehouse_id" class="form-select">
                                    <option value="">الكل - جميع المستودعات</option>
                                    @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}" 
                                                {{ request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                            {{ $warehouse->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <select name="item_id" class="form-select">
                                    <option value="">الكل - جميع الأصناف</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}" 
                                                {{ request('item_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-range"></i></span>
                                    <input type="date" name="date_from" class="form-control" 
                                           value="{{ request('date_from') }}" placeholder="من تاريخ">
                                    <input type="date" name="date_to" class="form-control" 
                                           value="{{ request('date_to') }}" placeholder="إلى تاريخ">
                                </div>
                            </div>

                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-1"></i> بحث
                                </button>
                            </div>

                            <div class="col-md-2">
                                <a href="{{ route('inventory-transactions.index') }}" class="btn btn-secondary w-100">
                                    <i class="bi bi-arrow-clockwise me-1"></i> إعادة تعيين
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- إحصائيات سريعة -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h6 class="card-title mb-0">إجمالي الحركات</h6>
                                    <h3 class="mb-0">{{ $transactions->total() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h6 class="card-title mb-0">اليوم</h6>
                                    <h3 class="mb-0">
                                        {{ $transactions->where('tx_date', today())->count() }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-dark">
                                <div class="card-body">
                                    <h6 class="card-title mb-0">هذا الأسبوع</h6>
                                    <h3 class="mb-0">
                                        {{ $transactions->where('tx_date', '>=', now()->subWeek())->count() }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h6 class="card-title mb-0">هذا الشهر</h6>
                                    <h3 class="mb-0">
                                        {{ $transactions->where('tx_date', '>=', now()->subMonth())->count() }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- جدول الحركات -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 80px;">#</th>
                                    <th>رقم الحركة</th>
                                    <th>التاريخ</th>
                                    <th>النوع</th>
                                    <th>المستودع</th>
                                    <th>عدد الأصناف</th>
                                    <th>الإجمالي</th>
                                    <th>الحالة</th>
                                    <th style="width: 100px;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $index => $transaction)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $transaction->tx_number }}</strong></td>
                                        <td>{{ $transaction->tx_date->format('d/m/Y') }}</td>
                                        <td>
                                            @if($transaction->tx_type === 'OPENING_BALANCE')
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-balance-scale me-1"></i> رصيد افتتاحي
                                                </span>
                                            @elseif($transaction->tx_type === 'PURCHASE_RECEIPT')
                                                <span class="badge bg-success">
                                                    <i class="bi bi-box-arrow-in-right me-1"></i> استلام شراء
                                                </span>
                                            @elseif($transaction->tx_type === 'SALE_ISSUE')
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-box-arrow-left me-1"></i> صرف مبيعات
                                                </span>
                                            @elseif($transaction->tx_type === 'PRODUCTION_ISSUE')
                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-scissors me-1"></i> صرف إنتاج
                                                </span>
                                            @elseif($transaction->tx_type === 'PRODUCTION_RECEIPT')
                                                <span class="badge bg-info text-dark">
                                                    <i class="bi bi-check-circle me-1"></i> استلام إنتاج
                                                </span>
                                            @elseif($transaction->tx_type === 'ADJUST_IN')
                                                <span class="badge bg-primary">
                                                    <i class="bi bi-plus-circle me-1"></i> جرد زائد
                                                </span>
                                            @elseif($transaction->tx_type === 'ADJUST_OUT')
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-dash-circle me-1"></i> جرد ناقص
                                                </span>
                                            @elseif($transaction->tx_type === 'TRANSFER')
                                                <span class="badge bg-purple">
                                                    <i class="bi bi-arrow-left-right me-1"></i> تحويل
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($transaction->lines->count() > 0)
                                                <span class="badge bg-info text-dark">
                                                    {{ $transaction->lines->first()->warehouse->name ?? '-' }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ $transaction->lines->count() }} صنف
                                            </span>
                                        </td>
                                        <td>
                                            <strong class="text-success">
                                                {{ number_format($transaction->lines->sum('total_cost'), 2) }} ريال
                                            </strong>
                                        </td>
                                        <td>
                                            @if($transaction->posted)
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i> مرحّل
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-clock me-1"></i> قيد الانتظار
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('inventory-transactions.show', $transaction->id) }}" 
                                                   class="btn btn-info" title="عرض التفاصيل">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                
                                                @if(auth()->user()->hasPermission('inventory_transactions.print'))
                                                    <a href="{{ route('inventory-transactions.print', $transaction->id) }}" 
                                                       target="_blank" class="btn btn-primary" title="طباعة">
                                                        <i class="bi bi-printer"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                            <p class="text-muted mb-0">لا يوجد حركات مخزون</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($transactions->hasPages())
                        <div class="mt-4">
                            {{ $transactions->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection