@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>قائمة الموظفين</h3>
        <a href="{{ route('employees.create') }}" class="btn btn-primary">موظف جديد</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>رقم الهاتف</th>
                <th>البريد الإلكتروني</th>
                <th>العنوان</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>

        <tbody>
        @forelse($employees as $emp)
            <tr>
                <td>{{ $emp->id }}</td>
                <td>{{ $emp->name }}</td>
                <td>{{ $emp->phone }}</td>
                <td>{{ $emp->email }}</td>
                <td>{{ $emp->address }}</td>
                <td>{{ $emp->active ? 'نشط' : 'موقوف' }}</td>

                <td>
                    <a href="{{ route('employees.edit', $emp) }}" class="btn btn-sm btn-warning">
                        تعديل
                    </a>

                    <form action="{{ route('employees.destroy', $emp) }}"
                          method="POST"
                          style="display:inline-block"
                          onsubmit="return confirm('هل أنت متأكد؟');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">لا توجد بيانات.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $employees->links() }}

</div>
@endsection
