@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">السنوات المالية</h4>
        <a href="{{ route('fiscal-years.create') }}" class="btn btn-primary">+ إضافة سنة مالية</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الشركة</th>
                            <th>الاسم</th>
                            <th>بداية</th>
                            <th>نهاية</th>
                            <th>نشطة</th>
                            <th>مقفلة</th>
                            <th style="width: 260px;">إجراءات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($fiscalYears as $fy)
                            <tr>
                                <td>{{ $fy->id }}</td>
                                <td>{{ $fy->company?->name ?? '—' }}</td>
                                <td class="fw-bold">{{ $fy->name }}</td>
                                <td>{{ optional($fy->start_date)->format('Y-m-d') }}</td>
                                <td>{{ optional($fy->end_date)->format('Y-m-d') }}</td>

                                <td>
                                    @if($fy->is_active)
                                        <span class="badge bg-success">نعم</span>
                                    @else
                                        <span class="badge bg-secondary">لا</span>
                                    @endif
                                </td>

                                <td>
                                    @if($fy->is_closed)
                                        <span class="badge bg-danger">نعم</span>
                                    @else
                                        <span class="badge bg-secondary">لا</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a href="{{ route('fiscal-years.edit', $fy->id) }}" class="btn btn-sm btn-outline-primary">
                                            تعديل
                                        </a>

                                        @if(!$fy->is_closed && !$fy->is_active)
                                            <form method="POST" action="{{ route('fiscal-years.activate', $fy->id) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success"
                                                    onclick="return confirm('تفعيل هذه السنة المالية؟');">
                                                    تفعيل
                                                </button>
                                            </form>
                                        @endif

                                        @if(!$fy->is_closed)
                                            <form method="POST" action="{{ route('fiscal-years.close', $fy->id) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('هل تريد إقفال السنة المالية؟');">
                                                    إقفال
                                                </button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('fiscal-years.destroy', $fy->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('هل تريد حذف السنة المالية؟');">
                                                حذف
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center p-4">لا توجد سنوات مالية.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $fiscalYears->links() }}
    </div>

</div>
@endsection
