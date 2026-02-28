@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- بطاقات ملخص عملياتية -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-md-4">
                <div class="card border-primary h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-primary text-white rounded-circle p-3 me-3"><i class="bi bi-box-seam fs-4"></i></div>
                        <div>
                            <h4 class="mb-0">{{ $invoicesReadyForIssue->count() }}</h4>
                            <small class="text-muted">فاتورة جاهزة لصرف المنتجات</small>
                        </div>
                    </div>
                    @if($invoicesReadyForIssue->count() > 0 && auth()->user()->hasPermission('inventory_transactions.create'))
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('detail-invoices.show', $invoicesReadyForIssue->first()->id) }}" class="btn btn-sm btn-primary">عرض الأولى</a>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <div class="card border-success h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-success text-white rounded-circle p-3 me-3"><i class="bi bi-journal-check fs-4"></i></div>
                        <div>
                            <h4 class="mb-0">{{ $invoicesIssuedNotTransferred->count() }}</h4>
                            <small class="text-muted">مصروف ولم يُحوّل محاسبياً</small>
                        </div>
                    </div>
                    @if($invoicesIssuedNotTransferred->count() > 0 && auth()->user()->hasPermission('journal_entries.create'))
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('detail-invoices.show', $invoicesIssuedNotTransferred->first()->id) }}" class="btn btn-sm btn-success">عرض الأولى</a>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <div class="card border-warning h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-warning text-dark rounded-circle p-3 me-3"><i class="bi bi-exclamation-triangle fs-4"></i></div>
                        <div>
                            <h4 class="mb-0">{{ $lowStockCount }}</h4>
                            <small class="text-muted">صنف تحت الحد الأدنى</small>
                        </div>
                    </div>
                    @if($lowStockCount > 0 && auth()->user()->hasPermission('reports.inventory'))
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('inventory-reports.low-stock') }}" class="btn btn-sm btn-warning text-dark">تقرير المخزون المنخفض</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="row">
            @if($invoicesReadyForIssue->count() > 0)
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-box-seam me-1"></i> فواتير جاهزة لصرف المنتجات</span>
                        <a href="{{ route('detail-invoices.index') }}" class="btn btn-light btn-sm">كل الفواتير</a>
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach($invoicesReadyForIssue->take(5) as $inv)
                            <a href="{{ route('detail-invoices.show', $inv->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between">
                                <span>{{ $inv->invoice_number }} — {{ $inv->customer->name ?? '-' }}</span>
                                <span class="badge bg-primary">صرف</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            @if($invoicesIssuedNotTransferred->count() > 0)
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-journal-check me-1"></i> مصروف ولم يُحوّل محاسبياً</span>
                        <a href="{{ route('detail-invoices.index') }}" class="btn btn-light btn-sm">كل الفواتير</a>
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach($invoicesIssuedNotTransferred->take(5) as $inv)
                            <a href="{{ route('detail-invoices.show', $inv->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between">
                                <span>{{ $inv->invoice_number }} — {{ $inv->customer->name ?? '-' }}</span>
                                <span class="badge bg-success">تحويل</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection