@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>صور الموديلات</h3>

        @can('images.create')
        <a href="{{ route('images.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> إضافة صورة
        </a>
        @endcan
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>الصورة</th>
                <th>الاسم</th>
                <th>النموذج</th>
                <th>الحالة</th>
                <th width="160">خيارات</th>
            </tr>
        </thead>
        <tbody>

        @foreach($images as $img)
            <tr>
                <td>{{ $img->id }}</td>

                <td>
                    @if($img->path && file_exists(public_path($img->path)))
                        <img src="{{ asset($img->path) }}" width="60">
                    @else
                        <span class="text-danger"> لا يوجد </span>
                    @endif
                </td>

                <td>{{ $img->name }}</td>

                <td>{{ $img->model_id }}</td>

                <td>
                    <span class="badge bg-{{ $img->active ? 'success' : 'secondary' }}">
                        {{ $img->active ? 'مفعل' : 'غير مفعل' }}
                    </span>
                </td>

                <td>

                    @can('images.update')
                    <a href="{{ route('images.edit', $img) }}" class="btn btn-sm btn-warning">
                        تعديل
                    </a>
                    @endcan

                    @can('images.delete')
                    <form action="{{ route('images.destroy', $img) }}" method="POST"
                          class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('حذف الصورة؟')"
                                class="btn btn-sm btn-danger">
                            حذف
                        </button>
                    </form>
                    @endcan

                </td>

            </tr>
        @endforeach

        </tbody>
    </table>

    {{ $images->links() }}

</div>

@endsection
