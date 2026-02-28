@extends('layouts.app')

@section('title', 'أرصدة المخزون')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-graph-up me-2"></i> أرصدة المخزون
                    </h4>
                    @if(auth()->user()->hasPermission('inventory_balances.export'))
                        <a href="{{ route('inventory-balances.export') }}" class="btn btn-light">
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

                    <!-- فلاتر البحث -->
                    <form method="GET" action="{{ route('inventory-balances.index') }}" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <input type="text" name="q" class="form-control" 
                                       placeholder="بحث باسم الصنف أو الباركود" 
                                       value="{{ request('q') }}">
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
                                <select name="item_group_id" class="form-select">
                                    <option value="">الكل - جميع المجموعات</option>
                                    @foreach($itemGroups as $group)
                                        <option value="{{ $group->id }}" 
                                                {{ request('item_group_id') == $group->id ? 'selected' : '' }}>
                                            {{ $group->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <select name="show_low_stock" class="form-select">
                                    <option value="">عرض الكل</option>
                                    <option value="1" {{ request('show_low_stock') == '1' ? 'selected' : '' }}>
                                        الأصناف المنخفضة فقط
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-1"></i> بحث
                                </button>
                            </div>

                            <div class="col-md-1">
                                <a href="{{ route('inventory-balances.index') }}" class="btn btn-secondary w-100">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- ملخص الأرصدة -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h6 class="card-title mb-0">إجمالي الأصناف</h6>
                                    <h3 class="mb-0">{{ number_format($totalItems) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h6 class="card-title mb-0">القيمة الإجمالية</h6>
                                    <h3 class="mb-0">{{ number_format($totalValue, 2) }} ريال</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-dark">
                                <div class="card-body">
                                    <h6 class="card-title mb-0">أصناف منخفضة</h6>
                                    <h3 class="mb-0">{{ number_format($lowStockCount) }}</h3>
                                    <small class="text-muted">تحت الحد الأدنى</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h6 class="card-title mb-0">متوسط تكلفة الوحدة</h6>
                                    <h3 class="mb-0">
                                        @if($totalItems > 0)
                                            {{ number_format($totalValue / $balances->sum('qty_on_hand'), 2) }} ريال
                                        @else
                                            0.00 ريال
                                        @endif
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- جدول الأرصدة -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>
                                        <a href="?sort_by=item_name&sort_order={{ $sortOrder == 'asc' && $sortBy == 'item_name' ? 'desc' : 'asc' }}&{{ http_build_query(request()->except('sort_by', 'sort_order')) }}">
                                            الصنف
                                            @if($sortBy == 'item_name')
                                                <i class="bi bi-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }}"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>المجموعة</th>
                                    <th>المستودع</th>
                                    <th>
                                        <a href="?sort_by=qty_on_hand&sort_order={{ $sortOrder == 'asc' && $sortBy == 'qty_on_hand' ? 'desc' : 'asc' }}&{{ http_build_query(request()->except('sort_by', 'sort_order')) }}">
                                            الكمية
                                            @if($sortBy == 'qty_on_hand')
                                                <i class="bi bi-sort-{{ $sortOrder == 'asc' ? 'up' : 'down' }}"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>الحد الأدنى</th>
                                    <th>سعر التكلفة</th>
                                    <th>القيمة الإجمالية</th>
                                    <th style="width: 100px;">الحالة</th>
                                    <th style="width: 80px;">التفاصيل</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($balances as $index => $balance)
                                    <tr class="{{ $balance->qty_on_hand <= ($balance->item->min_stock_level ?? 0) ? 'table-warning' : '' }}">
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $balance->item->name }}</strong>
                                            @if($balance->item->barcode)
                                                <br><small class="text-muted">باركود: {{ $balance->item->barcode }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($balance->item->group)
                                                <span class="badge bg-secondary">{{ $balance->item->group->name }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-dark">{{ $balance->warehouse->name }}</span>
                                        </td>
                                        <td class="text-center fw-bold">
                                            <span class="badge bg-{{ $balance->qty_on_hand > 0 ? 'success' : 'danger' }}">
                                                {{ number_format($balance->qty_on_hand, 2) }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            {{ number_format($balance->item->min_stock_level ?? 0, 2) }}
                                        </td>
                                        <td class="text-center">{{ number_format($balance->avg_cost, 2) }} ريال</td>
                                        <td class="text-center">
                                            <strong class="text-success">
                                                {{ number_format($balance->total_cost, 2) }} ريال
                                            </strong>
                                        </td>
                                        <td class="text-center">
                                            @if($balance->qty_on_hand <= 0)
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-x-circle me-1"></i> نفذ
                                                </span>
                                            @elseif($balance->qty_on_hand <= ($balance->item->min_stock_level ?? 0))
                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-exclamation-triangle me-1"></i> منخفض
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i> متوفر
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('inventory-balances.show', $balance->id) }}" 
                                               class="btn btn-sm btn-info" title="عرض التفاصيل">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-5">
                                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                            <p class="text-muted mb-0">لا يوجد أرصدة مخزون</p>
                                            <a href="{{ route('inventory.opening-balance.index') }}" class="btn btn-primary mt-2">
                                                <i class="bi bi-plus-circle me-1"></i> تسجيل رصيد افتتاحي
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($balances->hasPages())
                        <div class="mt-4">
                            {{ $balances->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection