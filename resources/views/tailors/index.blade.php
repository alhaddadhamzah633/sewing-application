@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>الخياطين</h3>

        <a href="{{ route('tailors.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> إضافة خياط
        </a>
    </div>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>الهاتف</th>
                <th>البريد</th>
                <th>العنوان</th>
                <th>الحالة</th>
                <th width="180">خيارات</th>
            </tr>
        </thead>

        <tbody>
        @foreach($tailors as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>{{ $t->name }}</td>
                <td>{{ $t->phone }}</td>
                <td>{{ $t->email }}</td>
                <td>{{ $t->address }}</td>

                <td>
                    <span class="badge bg-{{ $t->active ? 'success' : 'secondary' }}">
                        {{ $t->active ? 'نشط' : 'موقوف' }}
                    </span>
                </td>

                <td>
                    <a href="{{ route('tailors.edit', $t) }}" class="btn btn-warning btn-sm">تعديل</a>

                    <form action="{{ route('tailors.destroy', $t) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('هل تريد الحذف؟')" class="btn btn-danger btn-sm">
                            حذف
                        </button>
                    </form>
                </td>

            </tr>
        @endforeach
        </tbody>

    </table>

    {{ $tailors->links() }}

</div>
@endsection
