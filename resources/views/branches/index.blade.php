@extends('layouts.app')

@section('title','الفروع')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>قائمة الفروع</h3>
        <a href="{{ route('branches.create') }}" class="btn btn-primary">فرع جديد</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>رقم الفرع</th>
                <th>الاسم</th>
                <th>الهاتف</th>
                <th>الحالة</th>
                <th>الشعار</th>
                <th>الإجراءات</th>
            </tr>
        </thead>

        <tbody>
        @forelse($branches as $branch)
            <tr>
                <td>{{ $branch->id }}</td>
                <td>{{ $branch->branch_number }}</td>
                <td>{{ $branch->name_ar }}</td>
                <td>{{ $branch->phone_1 }}</td>
                <td>{{ $branch->active ? 'نشط' : 'موقوف' }}</td>

                <td>
                    @if($branch->logo_url)
                        <img src="{{ $branch->logo_url }}" width="50">
                    @else
                        —
                    @endif
                </td>

                <td>
                    <a href="{{ route('branches.edit', $branch) }}"
                       class="btn btn-sm btn-warning">تعديل</a>

                    <form action="{{ route('branches.destroy', $branch) }}"
                          method="POST"
                          style="display:inline-block"
                          onsubmit="return confirm('هل أنت متأكد؟');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>

                    @if($branch->trashed())
                        <form action="{{ route('branches.restore', $branch->id) }}"
                              method="POST"
                              style="display:inline-block;">
                            @csrf
                            <button class="btn btn-sm btn-secondary">استعادة</button>
                        </form>
                    @endif
                </td>
            </tr>

        @empty
            <tr><td colspan="7">لا توجد فروع.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $branches->links() }}
</div>
@endsection
