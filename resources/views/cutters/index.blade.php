@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>قائمة القصّافين</h3>
        <a href="{{ route('cutters.create') }}" class="btn btn-primary">قصّاف جديد</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>الهاتف</th>
                <th>البريد</th>
                <th>العنوان</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
        @forelse($cutters as $cutter)
            <tr>
                <td>{{ $cutter->id }}</td>
                <td>{{ $cutter->name }}</td>
                <td>{{ $cutter->phone }}</td>
                <td>{{ $cutter->email }}</td>
                <td>{{ $cutter->address }}</td>

                <td>
                    <a href="{{ route('cutters.edit', $cutter) }}" class="btn btn-sm btn-warning">تعديل</a>

                    <form action="{{ route('cutters.destroy', $cutter) }}"
                          method="POST" style="display:inline-block"
                          onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">لا توجد بيانات.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $cutters->links() }}

</div>
@endsection
