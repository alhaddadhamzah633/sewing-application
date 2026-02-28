@extends('layouts.app')

@section('title', 'تفاصيل التحويل')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-info text-dark d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-arrow-left-right me-2"></i> تفاصيل التحويل: {{ $stockTransfer->tx_number }}
                    </h4>
                    <div class="btn-group">
                        <a href="{{ route('stock-transfers.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> رجوع للقائمة
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- معلومات التحويل -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0"><i class="bi bi-file-earmark-text me-1"></i> معلومات التحويل</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th style="width: 120px;">رقم التحويل:</th>
                                            <td><strong>{{ $stockTransfer->tx_number }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>التاريخ:</th>
                                            <td>{{ $stockTransfer->tx_date->format('d/m/Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>الوقت:</th>
                                            <td>{{ $stockTransfer->created_at->format('h:i A') }}</td>
                                        </tr>
                                        <tr>
                                            <th>الحالة:</th>
                                            <td>
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i> مكتمل
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>بواسطة:</th>
                                            <td>{{ $stockTransfer->poster->name ?? 'نظام' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="bi bi-arrow-left-right me-1"></i> مسار التحويل</h6>
                                </div>
                                <div class="card-body">
                                    @php
                                        $fromWarehouse = $stockTransfer->lines->where('qty_out', '>', 0)->first();
                                        $toWarehouse = $stockTransfer->lines->where('qty_in', '>', 0)->first();
                                    @endphp
                                    <table class="table table-sm">
                                        <tr>
                                            <th style="width: 120px;">من مستودع:</th>
                                            <td>
                                                <span class="badge bg-danger">
                                                    {{ $fromWarehouse ? $fromWarehouse->warehouse->name : '-' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>إلى مستودع:</th>
                                            <td>
                                                <span class="badge bg-success">
                                                    {{ $toWarehouse ? $toWarehouse->warehouse->name : '-' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>عدد الأصناف:</th>
                                            <td>
                                                <span class="badge bg-info text-dark">
                                                    {{ $stockTransfer->lines->count() / 2 }} صنف
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>القيمة الإجمالية:</th>
                                            <td>
                                                <strong class="text-success">
                                                    {{ number_format($stockTransfer->lines->sum('total_cost') / 2, 2) }} ريال
                                                </strong>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- تفاصيل الأصناف المحولة -->
                    <div class="card mb-4">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="bi bi-list-ul me-1"></i> تفاصيل الأصناف المحولة</h5>
                            <span class="badge bg-primary">
                                {{ $stockTransfer->lines->count() / 2 }} صنف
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
                                            <th>من مستودع</th>
                                            <th>إلى مستودع</th>
                                            <th>الكمية</th>
                                            <th>متوسط التكلفة</th>
                                            <th>القيمة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $outLines = $stockTransfer->lines->where('qty_out', '>', 0);
                                        @endphp
                                        @foreach($outLines as $index => $line)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td><strong>{{ $line->item->name }}</strong></td>
                                                <td>
                                                    @if($line->item->group)
                                                        <span class="badge bg-secondary">{{ $line->item->group->name }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-danger">{{ $line->warehouse->name }}</span>
                                                </td>
                                                <td>
                                                    @php
                                                        $inLine = $stockTransfer->lines->where('item_id', $line->item_id)
                                                            ->where('qty_in', '>', 0)
                                                            ->first();
                                                    @endphp
                                                    <span class="badge bg-success">{{ $inLine ? $inLine->warehouse->name : '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info text-dark">{{ number_format($line->qty_out, 2) }}</span>
                                                </td>
                                                <td class="text-center">{{ number_format($line->unit_cost, 2) }} ريال</td>
                                                <td class="text-center">
                                                    <strong class="text-success">{{ number_format($line->total_cost, 2) }} ريال</strong>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="6" class="text-end">الإجمالي:</th>
                                            <th colspan="2" class="text-center">
                                                <strong class="fs-5 text-danger">
                                                    {{ number_format($stockTransfer->lines->sum('total_cost') / 2, 2) }} ريال
                                                </strong>
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- ملاحظات -->
                    @if($stockTransfer->notes)
                        <div class="card">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="bi bi-chat-left-text me-1"></i> ملاحظات</h6>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">{{ $stockTransfer->notes }}</p>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection