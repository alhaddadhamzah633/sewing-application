@extends('layouts.app')

@section('content')
@php
    $u = auth()->user();
    $canPost = ($u?->hasPermission('journal_entries.post') ?? false) || ($u?->hasPermission('journal_entries.create') ?? false);
@endphp

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">عرض الرصيد الافتتاحي</h4>
            <div class="text-muted">
                رقم القيد: <strong>{{ $entry->entry_number }}</strong>
                — التاريخ: <strong>{{ optional($entry->entry_date)->format('Y-m-d') }}</strong>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('opening_balance.create') }}" class="btn btn-outline-secondary">+ قيد جديد</a>

            @if(!$entry->posted && $canPost)
                <form method="POST" action="{{ route('opening_balance.post', $entry->id) }}">
                    @csrf
                    <button class="btn btn-primary"
                            onclick="return confirm('هل تريد ترحيل هذا القيد الآن؟');">
                        ترحيل
                    </button>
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
                    @if($entry->posted)
                        <span class="badge bg-success">مرحّل</span>
                    @else
                        <span class="badge bg-secondary">مسودة</span>
                    @endif
                </div>

                <div class="col-md-4">
                    <div class="text-muted">السنة المالية</div>
                    <div>{{ $entry->fiscalYear?->name ?? '—' }}</div>
                </div>

                <div class="col-md-5">
                    <div class="text-muted">البيان</div>
                    <div>{{ $entry->description ?: '—' }}</div>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-6">
                    <div class="text-muted">الإجمالي مدين</div>
                    <div class="fw-bold">{{ number_format((float)$entry->total_debit, 2) }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">الإجمالي دائن</div>
                    <div class="fw-bold">{{ number_format((float)$entry->total_credit, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-bold">السطور</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الحساب</th>
                            <th>الشريك</th>
                            <th>البيان</th>
                            <th class="text-end">مدين</th>
                            <th class="text-end">دائن</th>
                            <th>العملة</th>
                            <th>الاستحقاق</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($entry->lines as $i => $line)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $line->account?->code }} - {{ $line->account?->name }}</td>
                                <td>{{ $line->partner?->name ?? '—' }}</td>
                                <td>{{ $line->description ?? '—' }}</td>
                                <td class="text-end">{{ number_format((float)$line->debit, 2) }}</td>
                                <td class="text-end">{{ number_format((float)$line->credit, 2) }}</td>
                                <td>{{ $line->currency_code }}</td>
                                <td>{{ optional($line->due_date)->format('Y-m-d') ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">الإجمالي</th>
                            <th class="text-end">{{ number_format((float)$entry->total_debit, 2) }}</th>
                            <th class="text-end">{{ number_format((float)$entry->total_credit, 2) }}</th>
                            <th colspan="2"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
