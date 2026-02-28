@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>مراكز التكلفة</h3>
        <a href="{{ route('cost-centers.create') }}" class="btn btn-primary">مركز جديد</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center align-middle">
        <thead>
        <tr>
            <th>#</th>
            <th>الكود</th>
            <th>الاسم</th>
            <th>الأب</th>
            <th>نشط</th>
            <th width="150">إجراءات</th>
        </tr>
        </thead>

        <tbody>
        @forelse($centers as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->code }}</td>
                <td>{{ $c->name }}</td>

                <td>{{ $c->parent ? $c->parent->name : '-' }}</td>

                <td>
                    <span class="badge bg-{{ $c->active ? 'success' : 'secondary' }}">
                        {{ $c->active ? '✔' : '✖' }}
                    </span>
                </td>

                <td>
                    <a href="{{ route('cost-centers.edit', $c) }}"
                       class="btn btn-warning btn-sm">تعديل</a>

                    <form action="{{ route('cost-centers.destroy', $c) }}"
                          method="POST" style="display:inline-block"
                          onsubmit="return confirm('حذف المركز؟')">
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

    {{ $centers->links() }}

</div>
@endsection
