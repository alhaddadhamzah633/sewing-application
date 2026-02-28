@extends('layouts.app')

@section('title', 'تقرير الرصيد الافتتاحي')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-file-invoice-dollar"></i> تقرير الرصيد الافتتاحي للمخزون
                    </h4>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h6 class="card-title mb-0">رقم الحركة</h6>
                                    <h3 class="mb-0">{{ $openingTransaction->tx_number }}</h3>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h6 class="card-title mb-0">التاريخ</h6>
                                    <h3 class="mb-0">{{ $openingTransaction->tx_date->format('d/m/Y') }}</h3>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="card bg-warning text-dark">
                                <div class="card-body">
                                    <h6 class="card-title mb-0">عدد الأصناف</h6>
                                    <h3 class="mb-0">{{ $openingTransaction->lines->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h6 class="card-title mb-0">إجمالي القيمة</h6>
                                    <h3 class="mb-0">{{ number_format($totalValue, 2) }} ريال</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>الصنف</th>
                                    <th>المجموعة</th>
                                    <th>المستودع</th>
                                    <th>الكمية</th>
                                    <th>سعر الوحدة</th>
                                    <th>الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($openingTransaction->lines as $index => $line)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $line->item->name }}</td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ $line->item->group->name ?? 'غير محدد' }}
                                            </span>
                                        </td>
                                        <td>{{ $line->warehouse->name }}</td>
                                        <td>
                                            <span class="badge bg-info text-dark">
                                                {{ number_format($line->qty_in, 3) }}
                                            </span>
                                        </td>
                                        <td>{{ number_format($line->unit_cost, 2) }} ريال</td>
                                        <td>
                                            <strong class="text-success">
                                                {{ number_format($line->total_cost, 2) }} ريال
                                            </strong>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-dark">
                                <tr>
                                    <th colspan="5" class="text-end">المجموع الكلي:</th>
                                    <th colspan="2" class="text-end">
                                        <h4 class="mb-0">
                                            {{ number_format($totalValue, 2) }} ريال
                                        </h4>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="card mt-4">
                        <div class="card-header bg-light">
                            <h5>معلومات إضافية</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>تاريخ التسجيل:</strong> {{ $openingTransaction->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>تم التسجيل بواسطة:</strong> {{ $openingTransaction->creator->name ?? 'غير معروف' }}</p>
                            @if($openingTransaction->notes)
                                <p><strong>ملاحظات:</strong> {{ $openingTransaction->notes }}</p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('inventory.opening-balance.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> رجوع
                        </a>
                        
                        <button type="button" class="btn btn-primary" onclick="window.print()">
                            <i class="fas fa-print"></i> طباعة التقرير
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .card, .card * {
        visibility: visible;
    }
    .card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .btn {
        display: none;
    }
}
</style>
@endsection