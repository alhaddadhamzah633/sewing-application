@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>الأصناف</h3>

        @can('items.create')
        <a href="{{ route('items.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> إضافة صنف
        </a>
        @endcan
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>الصورة</th>
                <th>الاسم</th>
                <th>الباركود</th>
                <th>المجموعة</th>
                <th>الحالة</th>
                <th width="160">خيارات</th>
            </tr>
        </thead>

        <tbody>
        @foreach($items as $item)
            <tr>
                <td>{{ $item->id }}</td>

                <td>
                    @if($item->image && file_exists(public_path($item->image)))
                        <img src="{{ asset($item->image) }}" width="60">
                    @else
                        <span class="text-danger">لا يوجد صورة</span>
                    @endif
                </td>

                <td>{{ $item->name }}</td>
                <td>{{ $item->barcode }}</td>
                <td>{{ $item->group->name ?? '-' }}</td>

                <td>
                    <span class="badge bg-{{ $item->active ? 'success' : 'secondary' }}">
                        {{ $item->active ? 'مفعل' : 'غير مفعل' }}
                    </span>
                </td>

                <td>
                    @can('items.update')
                    <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-warning">
                        تعديل
                    </a>
                    @endcan

                    @can('items.delete')
                    <form action="{{ route('items.destroy', $item) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('حذف الصنف؟')" class="btn btn-sm btn-danger">
                            حذف
                        </button>
                    </form>
                    @endcan
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>

    {{ $items->links() }}

</div>

@endsection
