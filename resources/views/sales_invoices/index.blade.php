@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">قائمة فواتير البيع</h4>
            <div class="text-muted">عرض الفواتير المولّدة من فواتير المقاسات</div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('detail-invoices.index') }}" class="btn btn-outline-secondary">
                رجوع لفواتير المقاسات
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Filters --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('sales-invoices.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">بحث</label>
                    <input type="text" name="q" class="form-control"
                           value="{{ request('q') }}"
                           placeholder="رقم فاتورة البيع أو العميل أو رقم فاتورة المقاسات">
                </div>

                <div class="col-md-2">
                    <label class="form-label">الحالة</label>
                    <select name="status" class="form-select">
                        <option value="">الكل</option>
                        @foreach($statusOptions as $k => $label)
                            <option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">محاسبيًا</label>
                    <select name="transferred" class="form-select">
                        <option value="">الكل</option>
                        <option value="1" @selected(request('transferred') === '1')>تم إنشاء القيود</option>
                        <option value="0" @selected(request('transferred') === '0')>لم يتم إنشاء القيود</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">من تاريخ</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">إلى تاريخ</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>

                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary">تصفية</button>
                    <a href="{{ route('sales-invoices.index') }}" class="btn btn-outline-secondary">مسح</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-header fw-bold">الفواتير</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>رقم فاتورة البيع</th>
                            <th>تاريخها</th>
                            <th>رقم فاتورة المقاسات</th>
                            <th>العميل</th>
                            <th class="text-end">الإجمالي</th>
                            <th class="text-end">المدفوع</th>
                            <th class="text-end">المتبقي</th>
                            <th>الحالة</th>
                            <th>محاسبيًا</th>
                            <th style="width: 260px;">إجراءات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($salesInvoices as $i => $inv)
                            @php
                                $rowNo = ($salesInvoices->currentPage() - 1) * $salesInvoices->perPage() + ($i + 1);
                            @endphp
                            <tr>
                                <td>{{ $rowNo }}</td>

                                <td class="fw-bold">{{ $inv->invoice_number }}</td>

                                <td>{{ optional($inv->invoice_date)->format('Y-m-d') }}</td>

                                <td>
                                    @if($inv->detailInvoice)
                                        <a href="{{ route('detail-invoices.show', $inv->detail_invoice_id) }}">
                                            {{ $inv->detailInvoice->invoice_number }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>{{ $inv->customer?->name ?? '—' }}</td>

                                <td class="text-end">{{ number_format((float)$inv->total, 2) }}</td>
                                <td class="text-end text-success">{{ number_format((float)$inv->paid_amount, 2) }}</td>
                                <td class="text-end text-danger">{{ number_format((float)$inv->remaining_amount, 2) }}</td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $statusOptions[$inv->status] ?? $inv->status }}
                                    </span>
                                </td>

                                <td>
                                    @if($inv->transferred)
                                        <span class="badge bg-success">تم إنشاء القيود</span>
                                    @else
                                        <span class="badge bg-warning text-dark">لم يتم</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a href="{{ route('sales-invoices.show', $inv->id) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            عرض
                                        </a>

                                        @if(!$inv->transferred)
                                            <form method="POST" action="{{ route('sales-invoices.transfer-accounting', $inv->id) }}">
                                                @csrf
                                                <button type="submit"
                                                        class="btn btn-sm btn-primary"
                                                        onclick="return confirm('إنشاء قيدين محاسبيين (مسودة) لهذه الفاتورة؟');">
                                                    إنشاء القيود
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted small align-self-center">
                                                القيود موجودة (اذهب للعرض)
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">
                                    لا توجد فواتير بيع
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($salesInvoices->hasPages())
            <div class="card-footer">
                {{ $salesInvoices->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
