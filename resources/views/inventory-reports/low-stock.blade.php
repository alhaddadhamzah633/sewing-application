@extends('layouts.app')

@section('title', 'تقرير المخزون المنخفض')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-exclamation-triangle me-2"></i> تقرير المخزون المنخفض
                    </h4>
                    <div>
                        @if(auth()->user()->hasPermission('reports.inventory.export'))
                            <a href="{{ route('inventory-reports.export', 'low-stock') }}" class="btn btn-outline-dark btn-sm">
                                <i class="bi bi-file-earmark-excel me-1"></i> تصدير Excel
                            </a>
                        @endif
                        <button onclick="window.print()" class="btn btn-outline-dark btn-sm ms-2">
                            <i class="bi bi-printer me-1"></i> طباعة
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- فلاتر -->
                    <form method="GET" action="{{ route('inventory-reports.low-stock') }}" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <select name="warehouse_id" class="form-select">
                                    <option value="">الكل - جميع المستودعات</option>
                                    @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}" {{ request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                            {{ $warehouse->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select name="item_group_id" class="form-select">
                                    <option value="">الكل - جميع المجموعات</option>
                                    @foreach($itemGroups as $group)
                                        <option value="{{ $group->id }}" {{ request('item_group_id') == $group->id ? 'selected' : '' }}>
                                            {{ $group->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-warning w-100">
                                    <i class="bi bi-funnel me-1"></i> تطبيق الفلاتر
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    @if($lowStockItems->count() > 0)
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>تنبيه:</strong> يوجد {{ $lowStockItems->count() }} صنف تحت مستوى الحد الأدنى للمخزون. 
                            يوصى باتخاذ إجراء فوري لتجنب توقف الإنتاج.
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>الصنف</th>
                                        <th>المجموعة</th>
                                        <th>المستودع</th>
                                        <th>الكمية المتاحة</th>
                                        <th>الحد الأدنى</th>
                                        <th>الفرق</th>
                                        <th>سعر التكلفة</th>
                                        <th>القيمة</th>
                                        <th>الإجراء الموصى به</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lowStockItems as $index => $balance)
                                        <tr class="table-danger">
                                            <td>{{ $index + 1 }}</td>
                                            <td><strong>{{ $balance->item->name }}</strong></td>
                                            <td>
                                                @if($balance->item->group)
                                                    <span class="badge bg-secondary">{{ $balance->item->group->name }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $balance->warehouse->name }}</td>
                                            <td class="text-center fw-bold text-danger">
                                                {{ number_format($balance->qty_on_hand, 2) }}
                                            </td>
                                            <td class="text-center">
                                                {{ number_format($balance->item->min_stock_level ?? 0, 2) }}
                                            </td>
                                            <td class="text-center fw-bold text-danger">
                                                {{ number_format(($balance->item->min_stock_level ?? 0) - $balance->qty_on_hand, 2) }}
                                            </td>
                                            <td class="text-center">{{ number_format($balance->avg_cost, 2) }} ريال</td>
                                            <td class="text-center">
                                                <strong>{{ number_format($balance->total_cost, 2) }} ريال</strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-bell me-1"></i> طلب شراء فوري
                                                </span>
                                                <br>
                                                <small class="text-muted">
                                                    يحتاج {{ number_format(($balance->item->min_stock_level ?? 0) - $balance->qty_on_hand, 2) }} وحدة
                                                </small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-dark">
                                    <tr>
                                        <th colspan="7" class="text-end">الإجمالي:</th>
                                        <th colspan="3" class="text-center">
                                            <strong class="fs-5">{{ number_format($lowStockItems->sum('total_cost'), 2) }} ريال</strong>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-check-circle fs-1 text-success d-block mb-3"></i>
                            <h4 class="text-success">ممتاز! لا يوجد أصناف منخفضة</h4>
                            <p class="text-muted">جميع الأصناف فوق مستوى الحد الأدنى للمخزون</p>
                            <a href="{{ route('inventory-balances.index') }}" class="btn btn-primary mt-3">
                                <i class="bi bi-boxes me-1"></i> عرض أرصدة المخزون
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print { display: none; }
    body { margin: 0; }
    .container-fluid { padding: 10px; }
}
</style>
@endsection