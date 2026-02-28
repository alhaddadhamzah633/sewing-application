@extends('layouts.app')

@section('title', 'تفاصيل حركة المخزون')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-info text-dark d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-arrow-left-right me-2"></i> تفاصيل حركة المخزون: {{ $inventoryTransaction->tx_number }}
                    </h4>
                    <div class="btn-group">
                        @if(auth()->user()->hasPermission('inventory_transactions.print'))
                            <a href="{{ route('inventory-transactions.print', $inventoryTransaction->id) }}" 
                               target="_blank" class="btn btn-primary btn-sm">
                                <i class="bi bi-printer me-1"></i> طباعة
                            </a>
                        @endif
                        <a href="{{ route('inventory-transactions.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> رجوع للقائمة
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- معلومات الحركة الأساسية -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0"><i class="bi bi-file-earmark-text me-1"></i> معلومات الحركة</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th style="width: 120px;">رقم الحركة:</th>
                                            <td><strong>{{ $inventoryTransaction->tx_number }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>التاريخ:</th>
                                            <td>{{ $inventoryTransaction->tx_date->format('d/m/Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>الوقت:</th>
                                            <td>{{ $inventoryTransaction->created_at->format('h:i A') }}</td>
                                        </tr>
                                        <tr>
                                            <th>النوع:</th>
                                            <td>
                                                @if($inventoryTransaction->tx_type === 'OPENING_BALANCE')
                                                    <span class="badge bg-secondary fs-6">
                                                        <i class="bi bi-balance-scale me-1"></i> رصيد افتتاحي
                                                    </span>
                                                @elseif($inventoryTransaction->tx_type === 'PURCHASE_RECEIPT')
                                                    <span class="badge bg-success fs-6">
                                                        <i class="bi bi-box-arrow-in-right me-1"></i> استلام شراء
                                                    </span>
                                                @elseif($inventoryTransaction->tx_type === 'SALE_ISSUE')
                                                    <span class="badge bg-danger fs-6">
                                                        <i class="bi bi-box-arrow-left me-1"></i> صرف مبيعات
                                                    </span>
                                                @elseif($inventoryTransaction->tx_type === 'PRODUCTION_ISSUE')
                                                    <span class="badge bg-warning text-dark fs-6">
                                                        <i class="bi bi-scissors me-1"></i> صرف إنتاج
                                                    </span>
                                                @elseif($inventoryTransaction->tx_type === 'PRODUCTION_RECEIPT')
                                                    <span class="badge bg-info text-dark fs-6">
                                                        <i class="bi bi-check-circle me-1"></i> استلام إنتاج
                                                    </span>
                                                @elseif($inventoryTransaction->tx_type === 'ADJUST_IN')
                                                    <span class="badge bg-primary fs-6">
                                                        <i class="bi bi-plus-circle me-1"></i> جرد زائد
                                                    </span>
                                                @elseif($inventoryTransaction->tx_type === 'ADJUST_OUT')
                                                    <span class="badge bg-danger fs-6">
                                                        <i class="bi bi-dash-circle me-1"></i> جرد ناقص
                                                    </span>
                                                @elseif($inventoryTransaction->tx_type === 'TRANSFER')
                                                    <span class="badge bg-purple fs-6">
                                                        <i class="bi bi-arrow-left-right me-1"></i> تحويل بين مستودعات
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>الحالة:</th>
                                            <td>
                                                @if($inventoryTransaction->posted)
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle me-1"></i> مرحّل
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="bi bi-clock me-1"></i> قيد الانتظار
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="bi bi-person me-1"></i> معلومات إضافية</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th style="width: 120px;">المصدر:</th>
                                            <td>
                                                @if($inventoryTransaction->source)
                                                    @if($inventoryTransaction->source_type === 'App\Models\PurchaseInvoice')
                                                        <span class="badge bg-info">
                                                            <i class="bi bi-receipt me-1"></i> فاتورة شراء
                                                        </span>
                                                        <br>
                                                        <small class="text-muted">
                                                            {{ $inventoryTransaction->source->invoice_number ?? '-' }}
                                                        </small>
                                                    @elseif($inventoryTransaction->source_type === 'App\Models\SalesInvoice')
                                                        <span class="badge bg-danger">
                                                            <i class="bi bi-cart me-1"></i> فاتورة مبيعات
                                                        </span>
                                                    @elseif($inventoryTransaction->source_type === 'App\Models\ProductionOrder')
                                                        <span class="badge bg-warning text-dark">
                                                            <i class="bi bi-scissors me-1"></i> أمر إنتاج
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>بواسطة:</th>
                                            <td>
                                                {{ $inventoryTransaction->poster->name ?? 'نظام' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>الملاحظات:</th>
                                            <td>
                                                {{ $inventoryTransaction->notes ?? '-' }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- تفاصيل الأصناف -->
                    <div class="card mb-4">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="bi bi-list-ul me-1"></i> تفاصيل الأصناف</h5>
                            <span class="badge bg-info text-dark">
                                {{ $inventoryTransaction->lines->count() }} صنف
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>الصنف</th>
                                            <th>المجموعة</th>
                                            <th>المستودع</th>
                                            <th>الكمية الواردة</th>
                                            <th>الكمية المنصرفة</th>
                                            <th>سعر الوحدة</th>
                                            <th>الإجمالي</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($inventoryTransaction->lines as $index => $line)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td><strong>{{ $line->item->name ?? '-' }}</strong></td>
                                                <td>
                                                    @if($line->item->group)
                                                        <span class="badge bg-secondary">{{ $line->item->group->name }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-info text-dark">
                                                        {{ $line->warehouse->name ?? '-' }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    @if($line->qty_in > 0)
                                                        <span class="badge bg-success">
                                                            {{ number_format($line->qty_in, 2) }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($line->qty_out > 0)
                                                        <span class="badge bg-danger">
                                                            {{ number_format($line->qty_out, 2) }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">{{ number_format($line->unit_cost, 2) }} ريال</td>
                                                <td class="text-center">
                                                    <strong class="text-success">
                                                        {{ number_format($line->total_cost, 2) }} ريال
                                                    </strong>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="6" class="text-end">الإجمالي:</th>
                                            <th colspan="2" class="text-center">
                                                <strong class="fs-5 text-danger">
                                                    {{ number_format($inventoryTransaction->lines->sum('total_cost'), 2) }} ريال
                                                </strong>
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- ملخص الحركة -->
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0"><i class="bi bi-graph-up me-1"></i> ملخص الحركة</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card border-success">
                                        <div class="card-body text-center">
                                            <h6 class="text-success mb-2">
                                                <i class="bi bi-box-arrow-in-right me-1"></i> إجمالي الوارد
                                            </h6>
                                            <h3 class="mb-0 text-success">
                                                {{ number_format($inventoryTransaction->lines->sum('qty_in'), 2) }}
                                            </h3>
                                            <small class="text-muted">وحدة</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-danger">
                                        <div class="card-body text-center">
                                            <h6 class="text-danger mb-2">
                                                <i class="bi bi-box-arrow-left me-1"></i> إجمالي المنصرف
                                            </h6>
                                            <h3 class="mb-0 text-danger">
                                                {{ number_format($inventoryTransaction->lines->sum('qty_out'), 2) }}
                                            </h3>
                                            <small class="text-muted">وحدة</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-info">
                                        <div class="card-body text-center">
                                            <h6 class="text-info mb-2">
                                                <i class="bi bi-cash-coin me-1"></i> القيمة الإجمالية
                                            </h6>
                                            <h3 class="mb-0 text-info">
                                                {{ number_format($inventoryTransaction->lines->sum('total_cost'), 2) }}
                                            </h3>
                                            <small class="text-muted">ريال</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection