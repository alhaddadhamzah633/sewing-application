@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>أنواع المصروفات</h3>
        <a href="{{ route('expense-types.create') }}" class="btn btn-primary">نوع جديد</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center align-middle">
        <thead>
        <tr>
            <th>#</th>
            <th>الاسم (عربي)</th>
            <th>الاسم (إنجليزي)</th>
            <th>قصّاف</th>
            <th>خياط</th>
            <th>موظف</th>
            <th>نشط</th>
            <th>إجراءات</th>
        </tr>
        </thead>

        <tbody>
        @forelse($types as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>{{ $t->name_ar }}</td>
                <td>{{ $t->name_en }}</td>
                <td>{{ $t->link_to_cuttings ? '✔' : '✖' }}</td>
                <td>{{ $t->link_to_tailors ? '✔' : '✖' }}</td>
                <td>{{ $t->link_to_employees ? '✔' : '✖' }}</td>
                <td>{{ $t->active ? '✔' : '✖' }}</td>

                <td>
                    <a href="{{ route('expense-types.edit', $t) }}" class="btn btn-sm btn-warning">تعديل</a>

                    <form method="POST" action="{{ route('expense-types.destroy', $t) }}"
                          style="display:inline-block"
                          onsubmit="return confirm('هل أنت متأكد؟')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8">لا توجد بيانات.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $types->links() }}

</div>
@endsection
