@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">فاتورة بيع: {{ $salesInvoice->invoice_number }}</h4>
            <div class="text-muted">
                التاريخ: {{ optional($salesInvoice->invoice_date)->format('Y-m-d') }}
                — الحالة: <span class="badge bg-secondary">{{ $salesInvoice->status }}</span>
                — محاسبيًا:
                @if($salesInvoice->transferred)
                    <span class="badge bg-success">تم إنشاء القيود (مسودة)</span>
                @else
                    <span class="badge bg-warning text-dark">لم يتم إنشاء القيود بعد</span>
                @endif
            </div>
        </div>

        <div class="d-flex gap-2">
            @if($salesInvoice->detailInvoice)
                <a href="{{ route('detail-invoices.show', $salesInvoice->detail_invoice_id) }}" class="btn btn-outline-secondary">رجوع لفاتورة المقاسات</a>
            @endif

            @if(!$salesInvoice->transferred)
                <form method="POST" action="{{ route('sales-invoices.transfer-accounting', $salesInvoice->id) }}">
                    @csrf
                    <button class="btn btn-primary" onclick="return confirm('إنشاء قيدين محاسبيين (مسودة)؟');">
                        ترحيل محاسبي (إنشاء القيود)
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-3">
                    <div class="text-muted">الإجمالي</div>
                    <div class="fw-bold">{{ number_format((float)$salesInvoice->total, 2) }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">الضريبة</div>
                    <div class="fw-bold">{{ number_format((float)$salesInvoice->tax, 2) }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">الخصم</div>
                    <div class="fw-bold">{{ number_format((float)$salesInvoice->discount, 2) }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">العميل</div>
                    <div class="fw-bold">{{ $salesInvoice->customer?->name ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- خطوط الفاتورة --}}
    <div class="card mb-3">
        <div class="card-header fw-bold">السطور</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>النوع</th>
                            <th>الوصف</th>
                            <th class="text-end">الكمية</th>
                            <th class="text-end">سعر الوحدة</th>
                            <th class="text-end">الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($salesInvoice->lines as $i => $l)
                            <tr>
                                <td>{{ $i+1 }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $l->line_type }}</span></td>
                                <td>{{ $l->description }}</td>
                                <td class="text-end">{{ number_format((float)$l->quantity, 2) }}</td>
                                <td class="text-end">{{ number_format((float)$l->unit_price, 2) }}</td>
                                <td class="text-end fw-bold">{{ number_format((float)$l->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- القيود المرتبطة --}}
    <div class="card">
        <div class="card-header fw-bold">القيود المرتبطة (Draft)</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>رقم القيد</th>
                            <th>التاريخ</th>
                            <th>البيان</th>
                            <th>الحالة</th>
                            <th class="text-end">مدين</th>
                            <th class="text-end">دائن</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $entries = $salesInvoice->journalEntries?->sortBy('id') ?? collect();
                        @endphp

                        @forelse($entries as $j => $e)
                            <tr>
                                <td>{{ $j+1 }}</td>
                                <td>{{ $e->entry_number }}</td>
                                <td>{{ optional($e->entry_date)->format('Y-m-d') }}</td>
                                <td>{{ $e->description }}</td>
                                <td>
                                    @if($e->posted)
                                        <span class="badge bg-success">مرحّل</span>
                                    @else
                                        <span class="badge bg-secondary">مسودة</span>
                                    @endif
                                </td>
                                <td class="text-end">{{ number_format((float)$e->total_debit, 2) }}</td>
                                <td class="text-end">{{ number_format((float)$e->total_credit, 2) }}</td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('journal-entries.show', $e->id) }}">
                                        عرض القيد
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted">لا توجد قيود بعد</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
