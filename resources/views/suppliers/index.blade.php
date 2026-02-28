@extends('layouts.app')

@section('content')

<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>الموردين</h3>

        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> إضافة مورد
        </a>
    </div>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>الهاتف</th>
                <th>الجوال</th>
                <th>رقم الضريبة</th>
                <th>الحالة</th>
                <th width="180">خيارات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($suppliers as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->name }}</td>
                <td>{{ $s->phone }}</td>
                <td>{{ $s->mobile }}</td>
                <td>{{ $s->tax_number }}</td>

                <td>
                    <span class="badge bg-{{ $s->active ? 'success' : 'secondary' }}">
                        {{ $s->active ? 'نشط' : 'موقوف' }}
                    </span>
                </td>

                <td>
                    <a href="{{ route('suppliers.edit', $s) }}" class="btn btn-warning btn-sm">تعديل</a>

                    <form action="{{ route('suppliers.destroy', $s) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('حذف؟')">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

    {{ $suppliers->links() }}

</div>

@endsection
