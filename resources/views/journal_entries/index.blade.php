@extends('layouts.app')

@section('content')
@php
    $u = auth()->user();
    $canCreate = $u?->hasPermission('journal_entries.create') ?? false;
    $canUpdate = $u?->hasPermission('journal_entries.update') ?? false;
    $canDelete = $u?->hasPermission('journal_entries.delete') ?? false;
    $canPost   = $u?->hasPermission('journal_entries.post') ?? false;
    $canUnpost = $u?->hasPermission('journal_entries.unpost') ?? false;
@endphp

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">قيود اليومية</h4>

        @if($canCreate)
            <a href="{{ route('journal-entries.create') }}" class="btn btn-primary">
                + قيد جديد
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>رقم القيد</th>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>العملية</th>
                            <th>السنة المالية</th>
                            <th>البيان</th>
                            <th class="text-end">مدين</th>
                            <th class="text-end">دائن</th>
                            <th>الحالة</th>
                            <th style="width:260px;">إجراءات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($journalEntries as $e)
                            <tr>
                                <td>{{ $e->id }}</td>
                                <td>
                                    <a href="{{ route('journal-entries.show', $e->id) }}">
                                        {{ $e->entry_number }}
                                    </a>
                                </td>
                                <td>{{ optional($e->entry_date)->format('Y-m-d') }}</td>
                                <td>{{ $e->entry_type }}</td>
                                <td>{{ $e->operationType?->name ?? '—' }}</td>
                                <td>{{ $e->fiscalYear?->name ?? '—' }}</td>
                                <td>{{ $e->description ?? '—' }}</td>
                                <td class="text-end">{{ number_format((float)$e->total_debit, 2) }}</td>
                                <td class="text-end">{{ number_format((float)$e->total_credit, 2) }}</td>
                                <td>
                                    @if($e->posted)
                                        <span class="badge bg-success">مرحّل</span>
                                    @else
                                        <span class="badge bg-secondary">مسودة</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('journal-entries.show', $e->id) }}">
                                            عرض
                                        </a>

                                        @if(!$e->posted && $canUpdate)
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('journal-entries.edit', $e->id) }}">
                                                تعديل
                                            </a>
                                        @endif

                                        @if(!$e->posted && $canPost)
                                            <form method="POST" action="{{ route('journal-entries.post', $e->id) }}">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-success"
                                                        onclick="return confirm('ترحيل القيد؟');">
                                                    ترحيل
                                                </button>
                                            </form>
                                        @endif

                                        @if($e->posted && $canUnpost)
                                            <form method="POST" action="{{ route('journal-entries.unpost', $e->id) }}">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-warning"
                                                        onclick="return confirm('إلغاء الترحيل؟');">
                                                    إلغاء الترحيل
                                                </button>
                                            </form>
                                        @endif

                                        @if(!$e->posted && $canDelete)
                                            <form method="POST" action="{{ route('journal-entries.destroy', $e->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger"
                                                        onclick="return confirm('حذف القيد؟');">
                                                    حذف
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center p-4">لا توجد قيود.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $journalEntries->links() }}
    </div>
</div>
@endsection
