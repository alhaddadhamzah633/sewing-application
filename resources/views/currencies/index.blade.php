@extends('layouts.app')

@section('title', 'العملات')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>العملات</h4>
        <a href="{{ route('currencies.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> إضافة عملة
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered text-center align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم العملة</th>
                        <th>الكود</th>
                        <th>الرمز</th>
                        <th>عملة محلية؟</th>
                        <th>افتراضية؟</th>
                        <th>الحالة</th>
                        <th width="220">إجراءات</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($currencies as $currency)
                    <tr>
                        <td>{{ $currency->id }}</td>
                        <td>{{ $currency->name }}</td>
                        <td>{{ $currency->code }}</td>
                        <td>{{ $currency->symbol ?? '—' }}</td>

                        <td>
                            @if($currency->is_local)
                                <span class="badge bg-success">نعم</span>
                            @else
                                <span class="badge bg-secondary">لا</span>
                            @endif
                        </td>

                        <td>
                            @if($currency->is_default)
                                <span class="badge bg-primary">افتراضية</span>
                            @else
                                <span class="badge bg-light text-dark">غير افتراضية</span>
                            @endif
                        </td>

                        <td>
                            @if($currency->active)
                                <span class="badge bg-success">مفعّل</span>
                            @else
                                <span class="badge bg-danger">معطّل</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('currencies.edit', $currency->id) }}"
                               class="btn btn-sm btn-warning">
                                تعديل
                            </a>

                            <form action="{{ route('currencies.destroy', $currency->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('هل تريد حذف العملة؟')">
                                    حذف
                                </button>
                            </form>

                            @if($currency->deleted_at)
                                <form action="{{ route('currencies.restore', $currency->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf

                                    <button type="submit" class="btn btn-sm btn-success">
                                        استعادة
                                    </button>
                                </form>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8">لا توجد بيانات.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $currencies->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
