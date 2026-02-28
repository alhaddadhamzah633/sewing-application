@extends('layouts.app')

@section('title', 'تقرير صرف المنتجات النهائية')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-box-seam me-2"></i> تقرير صرف المنتجات النهائية
                    </h4>
                    <div class="d-flex gap-2">
                        @if(auth()->user()->hasPermission('reports.inventory'))
                            <a href="{{ route('sales.stock-issue.export', request()->only(['start_date','end_date','customer_id'])) }}" class="btn btn-light btn-sm">
                                <i class="bi bi-file-earmark-excel me-1"></i> تصدير Excel
                            </a>
                        @endif
                        <button type="button" onclick="window.print()" class="btn btn-light btn-sm">
                            <i class="bi bi-printer me-1"></i> طباعة
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <form method="GET" action="{{ route('sales.stock-issue.report') }}" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">من تاريخ</label>
                                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">إلى تاريخ</label>
                                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">العميل</label>
                                <select name="customer_id" class="form-select">
                                    <option value="">جميع العملاء</option>
                                    @foreach($customers as $c)
                                        <option value="{{ $c->id }}" {{ (string)$customerId === (string)$c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-funnel me-1"></i> تطبيق
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body py-2">
                                    <small class="text-muted">عدد الفواتير المصروف لها</small>
                                    <h5 class="mb-0">{{ number_format($totalSales) }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body py-2">
                                    <small class="text-muted">إجمالي القطع المصروفة</small>
                                    <h5 class="mb-0">{{ number_format($totalItemsIssued) }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body py-2">
                                    <small class="text-muted">إجمالي الإيرادات (ريال)</small>
                                    <h5 class="mb-0">{{ number_format($totalRevenue, 2) }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($salesIssues->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>رقم الفاتورة</th>
                                        <th>التاريخ</th>
                                        <th>العميل</th>
                                        <th class="text-center">الكمية المصروفة</th>
                                        <th class="text-end">الإيراد (ريال)</th>
                                        <th>الإجراء</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($salesIssues as $inv)
                                        <tr>
                                            <td>{{ $loop->iteration + ($salesIssues->currentPage() - 1) * $salesIssues->perPage() }}</td>
                                            <td>{{ $inv->invoice_number }}</td>
                                            <td>{{ $inv->issued_at ? $inv->issued_at->format('Y-m-d') : '-' }}</td>
                                            <td>{{ $inv->customer->name ?? '-' }}</td>
                                            <td class="text-center">{{ number_format($inv->orderItems->sum('quantity')) }}</td>
                                            <td class="text-end">{{ number_format($inv->total_amount ?? 0, 2) }}</td>
                                            <td>
                                                <a href="{{ route('detail-invoices.show', $inv->id) }}" class="btn btn-sm btn-outline-primary">عرض الفاتورة</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $salesIssues->links() }}
                        </div>
                    @else
                        <div class="alert alert-info text-center mb-0">
                            <i class="bi bi-info-circle me-2"></i> لا توجد فواتير مصروف لها منتجات في الفترة المحددة.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
