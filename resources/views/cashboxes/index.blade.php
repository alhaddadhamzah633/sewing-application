@extends('layouts.app')

@section('title','الصناديق')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>قائمة الصناديق/البنوك</h3>
        <a href="{{ route('cashboxes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> صندوق جديد
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم (عربي)</th>
                <th>الاسم (EN)</th>
                <th>النوع</th>
                <th>افتراضي</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
        @forelse($cashboxes as $box)
            <tr>
                <td>{{ $box->id }}</td>
                <td>{{ $box->name }}</td>
                <td>{{ $box->name_en }}</td>
                <td>
                    <span class="badge bg-info">{{ $box->type }}</span>
                </td>
                <td>
                    @if($box->is_default)
                        <span class="badge bg-success">افتراضي</span>
                    @else
                        <span class="badge bg-secondary">لا</span>
                    @endif
                </td>
                <td>
                    @if($box->active)
                        <span class="badge bg-success">نشط</span>
                    @else
                        <span class="badge bg-danger">موقوف</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('cashboxes.edit',$box->id) }}" class="btn btn-sm btn-warning">
                        تعديل
                    </a>

                    <form action="{{ route('cashboxes.destroy',$box->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>

                    @if($box->trashed())
                        <form action="{{ route('cashboxes.restore',$box->id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-secondary">استعادة</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">لا توجد صناديق.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $cashboxes->links() }}
</div>
@endsection
