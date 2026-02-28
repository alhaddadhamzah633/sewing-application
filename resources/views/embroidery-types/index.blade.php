@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>أنواع التطريز</h3>
        <a href="{{ route('embroidery-types.create') }}" class="btn btn-primary">نوع جديد</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>النوع</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>

        <tbody>
        @forelse($embroideryTypes as $type)
            <tr>
                <td>{{ $type->id }}</td>
                <td>{{ $type->type }}</td>
                <td>{{ $type->active ? 'نشط' : 'موقوف' }}</td>

                <td>
                    <a href="{{ route('embroidery-types.edit', $type) }}" class="btn btn-sm btn-warning">
                        تعديل
                    </a>

                    <form action="{{ route('embroidery-types.destroy', $type) }}"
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

    {{ $embroideryTypes->links() }}

</div>
@endsection
