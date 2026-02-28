@extends('layouts.app')

@section('title', 'التقارير المالية')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-currency-exchange me-2"></i> التقارير المالية
                    </h4>
                </div>

                <div class="card-body">
                    <div class="row g-4">
                        @if(auth()->user()->hasPermission('journal_entries.read'))
                        <div class="col-md-6 col-lg-3">
                            <div class="card border-primary h-100">
                                <div class="card-body text-center">
                                    <div class="display-4 text-primary mb-3">
                                        <i class="bi bi-journal-bookmark"></i>
                                    </div>
                                    <h5 class="card-title">قيود اليومية</h5>
                                    <p class="card-text text-muted small">
                                        عرض وإدارة القيود المحاسبية
                                    </p>
                                    <a href="{{ route('journal-entries.index') }}" class="btn btn-primary">
                                        <i class="bi bi-list-ul me-1"></i> عرض القيود
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if(auth()->user()->hasPermission('opening_balance.read'))
                        <div class="col-md-6 col-lg-3">
                            <div class="card border-info h-100">
                                <div class="card-body text-center">
                                    <div class="display-4 text-info mb-3">
                                        <i class="bi bi-bank"></i>
                                    </div>
                                    <h5 class="card-title">الرصيد الافتتاحي</h5>
                                    <p class="card-text text-muted small">
                                        إعداد وعرض الرصيد الافتتاحي للحسابات
                                    </p>
                                    <a href="{{ route('opening_balance.create') }}" class="btn btn-info">
                                        <i class="bi bi-calculator me-1"></i> الرصيد الافتتاحي
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if(auth()->user()->hasPermission('accounts.read'))
                        <div class="col-md-6 col-lg-3">
                            <div class="card border-success h-100">
                                <div class="card-body text-center">
                                    <div class="display-4 text-success mb-3">
                                        <i class="bi bi-journal-text"></i>
                                    </div>
                                    <h5 class="card-title">دليل الحسابات</h5>
                                    <p class="card-text text-muted small">
                                        عرض دليل الحسابات المحاسبية
                                    </p>
                                    <a href="{{ route('accounts.index') }}" class="btn btn-success">
                                        <i class="bi bi-book me-1"></i> عرض الدليل
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if(auth()->user()->hasPermission('fiscal_years.read'))
                        <div class="col-md-6 col-lg-3">
                            <div class="card border-secondary h-100">
                                <div class="card-body text-center">
                                    <div class="display-4 text-secondary mb-3">
                                        <i class="bi bi-calendar-range"></i>
                                    </div>
                                    <h5 class="card-title">السنوات المالية</h5>
                                    <p class="card-text text-muted small">
                                        إدارة السنوات المالية والفترات
                                    </p>
                                    <a href="{{ route('fiscal-years.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-calendar3 me-1"></i> السنوات المالية
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if(auth()->user()->hasPermission('reports.accounting'))
                        <div class="col-md-6 col-lg-3">
                            <div class="card border-success h-100">
                                <div class="card-body text-center">
                                    <div class="display-4 text-success mb-3">
                                        <i class="bi bi-graph-up"></i>
                                    </div>
                                    <h5 class="card-title">تكلفة المبيعات وهامش الربح</h5>
                                    <p class="card-text text-muted small">
                                        تقرير إيرادات وتكلفة وربح الفواتير المصروف لها منتجات
                                    </p>
                                    <a href="{{ route('reports.financial.sales-cost-margin') }}" class="btn btn-success">
                                        <i class="bi bi-bar-chart me-1"></i> عرض التقرير
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="alert alert-info mt-4">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>ملاحظة:</strong> هذه الصفحة تجمع روابط الوصول السريع لأهم العمليات والتقارير المحاسبية.
                        تظهر أمامك فقط الخيارات التي تملك صلاحية الوصول إليها.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
