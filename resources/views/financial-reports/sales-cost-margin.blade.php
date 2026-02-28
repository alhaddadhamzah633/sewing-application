@extends('layouts.app')

@section('title', 'تقرير تكلفة المبيعات وهامش الربح')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-graph-up me-2"></i> تقرير تكلفة المبيعات وهامش الربح
                    </h4>
                    <a href="{{ route('reports.financial') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-arrow-right me-1"></i> العودة للتقارير المالية
                    </a>
                </div>

                <div class="card-body">
                    <p class="text-muted small">
                        يعرض الفواتير التي تم صرف منتجاتها فقط. التكلفة مأخوذة من حركة صرف المخزون (صرف المبيعات).
                    </p>

                    <form method="GET" action="{{ route('reports.financial.sales-cost-margin') }}" class="mb-4">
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
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-funnel me-1"></i> تطبيق
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body py-2">
                                    <small class="text-muted">إجمالي الإيرادات (ريال)</small>
                                    <h5 class="mb-0 text-success">{{ number_format($totals->revenue, 2) }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body py-2">
                                    <small class="text-muted">إجمالي التكلفة (ريال)</small>
                                    <h5 class="mb-0 text-danger">{{ number_format($totals->cost, 2) }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body py-2">
                                    <small class="text-muted">إجمالي الربح (ريال)</small>
                                    <h5 class="mb-0 text-primary">{{ number_format($totals->profit, 2) }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body py-2">
                                    <small class="text-muted">هامش الربح %</small>
                                    <h5 class="mb-0">{{ number_format($totals->margin_pct, 1) }}%</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(count($rows) > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>رقم الفاتورة</th>
                                        <th>التاريخ</th>
                                        <th>العميل</th>
                                        <th class="text-end">الإيراد (ريال)</th>
                                        <th class="text-end">التكلفة (ريال)</th>
                                        <th class="text-end">الربح (ريال)</th>
                                        <th class="text-center">هامش الربح %</th>
                                        <th>رابط</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rows as $idx => $r)
                                        <tr>
                                            <td>{{ $idx + 1 }}</td>
                                            <td>{{ $r->invoice->invoice_number }}</td>
                                            <td>{{ $r->invoice->issued_at ? $r->invoice->issued_at->format('Y-m-d') : '-' }}</td>
                                            <td>{{ $r->invoice->customer->name ?? '-' }}</td>
                                            <td class="text-end">{{ number_format($r->revenue, 2) }}</td>
                                            <td class="text-end">{{ number_format($r->cost, 2) }}</td>
                                            <td class="text-end">{{ number_format($r->profit, 2) }}</td>
                                            <td class="text-center">{{ number_format($r->margin_pct, 1) }}%</td>
                                            <td>
                                                <a href="{{ route('detail-invoices.show', $r->invoice->id) }}" class="btn btn-sm btn-outline-primary">عرض</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-secondary fw-bold">
                                    <tr>
                                        <td colspan="4" class="text-end">الإجمالي</td>
                                        <td class="text-end">{{ number_format($totals->revenue, 2) }}</td>
                                        <td class="text-end">{{ number_format($totals->cost, 2) }}</td>
                                        <td class="text-end">{{ number_format($totals->profit, 2) }}</td>
                                        <td class="text-center">{{ number_format($totals->margin_pct, 1) }}%</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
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
