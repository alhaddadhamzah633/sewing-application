@extends('layouts.app')

@section('title', 'تفاصيل المستودع')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-info text-dark d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-building me-2"></i> تفاصيل المستودع: {{ $warehouse->name }}
                    </h4>
                    <div>
                        <a href="{{ route('warehouses.edit', $warehouse->id) }}" class="btn btn-warning btn-sm me-2">
                            <i class="bi bi-pencil me-1"></i> تعديل
                        </a>
                        <a href="{{ route('warehouses.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> رجوع
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0"><i class="bi bi-tag me-1"></i> المعلومات الأساسية</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th style="width: 120px;">الكود:</th>
                                            <td><strong>{{ $warehouse->code }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>الاسم:</th>
                                            <td>{{ $warehouse->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>الشركة:</th>
                                            <td>
                                                @if($warehouse->company)
                                                    <span class="badge bg-info text-dark">{{ $warehouse->company->name }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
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
                                    <h6 class="mb-0"><i class="bi bi-info-circle me-1"></i> الحالة</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th style="width: 120px;">الحالة:</th>
                                            <td>
                                                @if($warehouse->active)
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle me-1"></i> نشط
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        <i class="bi bi-x-circle me-1"></i> غير نشط
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>افتراضي:</th>
                                            <td>
                                                @if($warehouse->is_default)
                                                    <span class="badge bg-primary">
                                                        <i class="bi bi-star-fill me-1"></i> نعم (افتراضي)
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="bi bi-x-lg me-1"></i> لا
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>رصيد الأصناف:</th>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ $warehouse->balances()->count() }} صنف
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="bi bi-clock-history me-1"></i> معلومات إضافية</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <tr>
                                    <th style="width: 150px;">تاريخ الإنشاء:</th>
                                    <td>{{ $warehouse->created_at->format('d/m/Y h:i A') }}</td>
                                    <th style="width: 150px;">بواسطة:</th>
                                    <td>{{ $warehouse->creator->name ?? 'غير معروف' }}</td>
                                </tr>
                                @if($warehouse->updated_at)
                                    <tr>
                                        <th>آخر تعديل:</th>
                                        <td>{{ $warehouse->updated_at->format('d/m/Y h:i A') }}</td>
                                        <th>بواسطة:</th>
                                        <td>{{ $warehouse->updater->name ?? 'غير معروف' }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    @if($warehouse->notes)
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="bi bi-sticky-note me-1"></i> ملاحظات</h6>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">{{ $warehouse->notes }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="bi bi-box-seam me-1"></i> الأصناف المتوفرة في هذا المستودع</h6>
                        </div>
                        <div class="card-body">
                            @if($warehouse->balances()->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>#</th>
                                                <th>الصنف</th>
                                                <th>المجموعة</th>
                                                <th>الكمية</th>
                                                <th>متوسط التكلفة</th>
                                                <th>القيمة الإجمالية</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($warehouse->balances as $index => $balance)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $balance->item->name ?? 'غير معروف' }}</td>
                                                    <td>
                                                        @if($balance->item->group)
                                                            <span class="badge bg-secondary">{{ $balance->item->group->name }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info text-dark">
                                                            {{ number_format($balance->qty_on_hand, 2) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ number_format($balance->avg_cost, 2) }} ريال</td>
                                                    <td>
                                                        <strong class="text-success">
                                                            {{ number_format($balance->total_cost, 2) }} ريال
                                                        </strong>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="table-dark">
                                            <tr>
                                                <th colspan="5" class="text-end">إجمالي قيمة المخزون:</th>
                                                <th>
                                                    <strong class="text-warning">
                                                        {{ number_format($warehouse->balances()->sum('total_cost'), 2) }} ريال
                                                    </strong>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="bi bi-inbox fs-2 text-muted d-block mb-2"></i>
                                    <p class="text-muted mb-0">لا يوجد أصناف مسجلة في هذا المستودع</p>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection