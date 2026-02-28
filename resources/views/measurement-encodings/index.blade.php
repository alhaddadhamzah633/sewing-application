@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>ترميز القياسات</h3>
        <a href="{{ route('measurement-encodings.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> إضافة بند
        </a>
    </div>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>البند</th>
                <th>الوصف</th>
                <th>الترتيب</th>
                <th>الحالة</th>
                <th width="160">خيارات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($encodings as $e)
            <tr>
                <td>{{ $e->id }}</td>
                <td>{{ $e->name }}</td>
                <td>{{ $e->description }}</td>
                <td>{{ $e->order }}</td>
                <td>
                    <span class="badge bg-{{ $e->active ? 'success' : 'secondary' }}">
                        {{ $e->active ? 'نشط' : 'موقوف' }}
                    </span>
                </td>

                <td>
                    <a href="{{ route('measurement-encodings.edit', $e) }}" class="btn btn-warning btn-sm">تعديل</a>

                    <form action="{{ route('measurement-encodings.destroy', $e) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('حذف؟')">حذف</button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $encodings->links() }}

</div>

@endsection
