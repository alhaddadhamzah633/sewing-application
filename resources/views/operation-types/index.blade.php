@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>أنواع العمليات المحاسبية</h3>
        <a href="{{ route('operation-types.create') }}" class="btn btn-primary">نوع جديد</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center align-middle">
        <thead>
        <tr>
            <th>#</th>
            <th>الاسم</th>
            <th>الاسم البرمجي (Model)</th>
            <th>الوصف</th>
            <th>نشط</th>
            <th width="150">إجراءات</th>
        </tr>
        </thead>

        <tbody>
        @forelse($types as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>{{ $t->name }}</td>
                <td>{{ $t->model_name }}</td>
                <td>{{ $t->description }}</td>

                <td>
                    <span class="badge bg-{{ $t->active ? 'success' : 'secondary' }}">
                        {{ $t->active ? '✔' : '✖' }}
                    </span>
                </td>

                <td>
                    <a href="{{ route('operation-types.edit', $t) }}"
                       class="btn btn-warning btn-sm">تعديل</a>

                    <form action="{{ route('operation-types.destroy', $t) }}"
                          method="POST" style="display:inline-block"
                          onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">حذف</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">لا توجد بيانات.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $types->links() }}
</div>
@endsection
