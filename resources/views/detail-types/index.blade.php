@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>أنواع التفصيل</h3>
        <a href="{{ route('detail-types.create') }}" class="btn btn-primary">نوع جديد</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>ملاحظات</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
        @forelse($detailTypes as $type)
            <tr>
                <td>{{ $type->id }}</td>
                <td>{{ $type->name }}</td>
                <td>{{ $type->notes }}</td>

                <td>
                    <a href="{{ route('detail-types.edit', $type) }}" class="btn btn-sm btn-warning">تعديل</a>

                    <form action="{{ route('detail-types.destroy', $type) }}"
                          method="POST"
                          style="display:inline-block"
                          onsubmit="return confirm('هل أنت متأكد؟');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">لا توجد بيانات.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $detailTypes->links() }}

</div>
@endsection
