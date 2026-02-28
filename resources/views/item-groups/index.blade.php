@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>مجموعات الأصناف</h3>

        <a href="{{ route('item-groups.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> إضافة مجموعة
        </a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم المجموعة</th>
                        <th>الحساب المرتبط</th>
                <th>الحالة</th>
                
                <th width="160">خيارات</th>
            </tr>
        </thead>

        <tbody>
        @foreach($groups as $g)
            <tr>
                <td>{{ $g->id }}</td>
                <td>{{ $g->name }}</td>
  <td>{{ $g->account ? $g->account->full_name : '-' }}</td>
                <td>
                    <span class="badge bg-{{ $g->active ? 'success' : 'secondary' }}">
                        {{ $g->active ? 'مفعل' : 'غير مفعل' }}
                    </span>
                </td>

                <td>
                    <a href="{{ route('item-groups.edit', $g) }}" class="btn btn-warning btn-sm">تعديل</a>

                    <form action="{{ route('item-groups.destroy', $g) }}" class="d-inline" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('حذف المجموعة؟')">حذف</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>

    {{ $groups->links() }}

</div>

@endsection
