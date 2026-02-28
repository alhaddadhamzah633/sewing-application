@extends('layouts.app')

@section('content')
@php
    $u = auth()->user();
    $canUpdate = $u?->hasPermission('journal_entries.update') ?? false;
    $canPost   = $u?->hasPermission('journal_entries.post') ?? false;
    $canUnpost = $u?->hasPermission('journal_entries.unpost') ?? false;
@endphp

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">عرض قيد يومية</h4>
            <div class="text-muted">
                رقم: <strong>{{ $journalEntry->entry_number }}</strong>
                — التاريخ: <strong>{{ optional($journalEntry->entry_date)->format('Y-m-d') }}</strong>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('journal-entries.index') }}" class="btn btn-outline-secondary">رجوع</a>

            @if(!$journalEntry->posted && $canUpdate)
                <a href="{{ route('journal-entries.edit', $journalEntry->id) }}" class="btn btn-outline-primary">تعديل</a>
            @endif

            @if(!$journalEntry->posted && $canPost)
                <form method="POST" action="{{ route('journal-entries.post', $journalEntry->id) }}">
                    @csrf
                    <button class="btn btn-primary" onclick="return confirm('ترحيل القيد؟');">ترحيل</button>
                </form>
            @endif

            @if($journalEntry->posted && $canUnpost)
                <form method="POST" action="{{ route('journal-entries.unpost', $journalEntry->id) }}">
                    @csrf
                    <button class="btn btn-warning" onclick="return confirm('إلغاء الترحيل؟');">إلغاء الترحيل</button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-3">
                    <div class="text-muted">الحالة</div>
                    @if($journalEntry->posted)
                        <span class="badge bg-success">مرحّل</span>
                    @else
                        <span class="badge bg-secondary">مسودة</span>
                    @endif
                </div>
                <div class="col-md-3">
                    <div class="text-muted">النوع</div>
                    <div class="fw-bold">{{ $journalEntry->entry_type }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">العملية</div>
                    <div>{{ $journalEntry->operationType?->name ?? '—' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">السنة المالية</div>
                    <div>{{ $journalEntry->fiscalYear?->name ?? '—' }}</div>
                </div>

                <div class="col-md-12 mt-2">
                    <div class="text-muted">البيان</div>
                    <div>{{ $journalEntry->description ?: '—' }}</div>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-6">
                    <div class="text-muted">الإجمالي مدين</div>
                    <div class="fw-bold">{{ number_format((float)$journalEntry->total_debit, 2) }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">الإجمالي دائن</div>
                    <div class="fw-bold">{{ number_format((float)$journalEntry->total_credit, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-bold">السطور</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الحساب</th>
                            <th>الشريك</th>
                            <th>مركز تكلفة</th>
                            <th>البيان</th>
                            <th class="text-end">مدين</th>
                            <th class="text-end">دائن</th>
                            <th>العملة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($journalEntry->lines as $i => $line)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $line->account?->code }} - {{ $line->account?->name }}</td>
                                <td>{{ $line->partner?->name ?? '—' }}</td>
                                <td>{{ $line->costCenter?->code ?? '—' }}</td>
                                <td>{{ $line->description ?? '—' }}</td>
                                <td class="text-end">{{ number_format((float)$line->debit, 2) }}</td>
                                <td class="text-end">{{ number_format((float)$line->credit, 2) }}</td>
                                <td>{{ $line->currency_code }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-end">الإجمالي</th>
                            <th class="text-end">{{ number_format((float)$journalEntry->total_debit, 2) }}</th>
                            <th class="text-end">{{ number_format((float)$journalEntry->total_credit, 2) }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
