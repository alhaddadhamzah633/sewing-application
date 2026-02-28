@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>طرق الدفع</h3>

        <a href="{{ route('payment-methods.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> إضافة طريقة
        </a>
    </div>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم (AR)</th>
                <th>الاسم (EN)</th>
                <th>النوع</th>
                <th>الحالة</th>
                <th width="180">خيارات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($methods as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td>{{ $m->name_ar }}</td>
                <td>{{ $m->name_en ?? '-' }}</td>
                <td>{{ $m->type ?? '-' }}</td>
                <td>
                    <span class="badge bg-{{ $m->active ? 'success' : 'secondary' }}">
                        {{ $m->active ? 'نشط' : 'موقوف' }}
                    </span>
                </td>

                <td>
                    <a href="{{ route('payment-methods.edit', $m) }}" class="btn btn-warning btn-sm">
                        تعديل
                    </a>

                    <form action="{{ route('payment-methods.destroy', $m) }}"
                          method="POST" class="d-inline">
                        @csrf @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('حذف؟')">
                            حذف
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $methods->links() }}

</div>

@endsection
