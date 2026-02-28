@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>نماذج الموديلات</h3>
        <a href="{{ route('model-types.create') }}" class="btn btn-primary">
            <i class="bi bi-plus"></i> إضافة نموذج
        </a>
    </div>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>الحالة</th>
                <th width="160">خيارات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($models as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td>{{ $m->name }}</td>
                <td>
                    <span class="badge bg-{{ $m->active ? 'success' : 'secondary' }}">
                        {{ $m->active ? 'نشط' : 'موقوف' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('model-types.edit', $m) }}" class="btn btn-warning btn-sm">تعديل</a>

                    <form action="{{ route('model-types.destroy', $m) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('حذف؟')">
                            حذف
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $models->links() }}

</div>

@endsection
