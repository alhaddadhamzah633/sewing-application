@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>ترميز الأطوال</h3>
        <a href="{{ route('length-encodings.create') }}" class="btn btn-primary">
            إضافة ترميز
        </a>
    </div>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>نوع التفصيل</th>
                <th>من</th>
                <th>إلى</th>
                <th>استهلاك قماش عرض مفرد</th>
                <th>استهلاك قماش عرض مزدوج</th>
                <th>خيارات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($encodings as $e)
            <tr>
                <td>{{ $e->id }}</td>
                <td>{{ $e->detailType->name ?? '-' }}</td>
                <td>{{ $e->from_length }}</td>
                <td>{{ $e->to_length }}</td>
                <td>{{ $e->single_width_fabric_consumption }}</td>
                <td>{{ $e->double_width_fabric_consumption }}</td>

                <td>
                    <a href="{{ route('length-encodings.edit', $e) }}" class="btn btn-sm btn-warning">تعديل</a>

                    <form action="{{ route('length-encodings.destroy', $e) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('حذف؟')">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $encodings->links() }}

</div>

@endsection
