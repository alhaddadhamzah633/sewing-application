@extends('layouts.app')

@section('title', 'تقارير المخزون')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-file-earmark-bar-graph me-2"></i> تقارير المخزون
                    </h4>
                </div>
                
                <div class="card-body">
                    <div class="row g-4">
                        <!-- تقرير المخزون المنخفض -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card border-warning h-100">
                                <div class="card-body text-center">
                                    <div class="display-4 text-warning mb-3">
                                        <i class="bi bi-exclamation-triangle"></i>
                                    </div>
                                    <h5 class="card-title">المخزون المنخفض</h5>
                                    <p class="card-text text-muted small">
                                        عرض الأصناف التي وصلت إلى الحد الأدنى أو أقل
                                    </p>
                                    <a href="{{ route('inventory-reports.low-stock') }}" class="btn btn-warning">
                                        <i class="bi bi-graph-down me-1"></i> عرض التقرير
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- تقرير تقييم المخزون -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card border-success h-100">
                                <div class="card-body text-center">
                                    <div class="display-4 text-success mb-3">
                                        <i class="bi bi-cash-coin"></i>
                                    </div>
                                    <h5 class="card-title">تقييم المخزون</h5>
                                    <p class="card-text text-muted small">
                                        عرض القيمة الإجمالية للمخزون مصنف حسب المجموعات
                                    </p>
                                    <a href="{{ route('inventory-reports.valuation') }}" class="btn btn-success">
                                        <i class="bi bi-receipt me-1"></i> عرض التقرير
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- تقرير حركة صنف -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card border-info h-100">
                                <div class="card-body text-center">
                                    <div class="display-4 text-info mb-3">
                                        <i class="bi bi-arrow-left-right"></i>
                                    </div>
                                    <h5 class="card-title">حركة صنف محدد</h5>
                                    <p class="card-text text-muted small">
                                        تتبع جميع حركات صنف معين خلال فترة زمنية
                                    </p>
                                    <a href="{{ route('inventory-reports.item-movement') }}" class="btn btn-info">
                                        <i class="bi bi-clock-history me-1"></i> عرض التقرير
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- تقرير ملخص المخزون -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card border-primary h-100">
                                <div class="card-body text-center">
                                    <div class="display-4 text-primary mb-3">
                                        <i class="bi bi-grid-3x3"></i>
                                    </div>
                                    <h5 class="card-title">ملخص المخزون</h5>
                                    <p class="card-text text-muted small">
                                        نظرة عامة شاملة على حالة المخزون الحالية
                                    </p>
                                    <a href="{{ route('inventory-reports.summary') }}" class="btn btn-primary">
                                        <i class="bi bi-graph-up me-1"></i> عرض التقرير
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info mt-4">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>ملاحظة:</strong> جميع التقارير قابلة للتصدير إلى Excel وطباعتها. 
                        يمكنك تصفية البيانات حسب المستودع والمجموعة والفترة الزمنية في كل تقرير.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection