@extends('layouts.app')

@section('title','العملاء')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>العملاء</h4>

        <a href="{{ route('customers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> إضافة عميل
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered text-center align-middle">
                <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>الهاتف</th>
                    <th>الإيميل</th>
                    <th>العنوان</th>
                    <th>الحالة</th>
                    <th width="160">إجراءات</th>
                </tr>
                </thead>

                <tbody>
                @forelse($customers as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->name }}</td>
                        <td>{{ $c->phone }}</td>
                        <td>{{ $c->email }}</td>
                        <td>{{ $c->address }}</td>

                        <td>
                            @if($c->active)
                                <span class="badge bg-success">مفعّل</span>
                            @else
                                <span class="badge bg-danger">معطّل</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('customers.edit', $c->id) }}"
                               class="btn btn-sm btn-warning">
                                تعديل
                            </a>

                            <form action="{{ route('customers.destroy', $c->id) }}"
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('حذف العميل؟')"
                                        class="btn btn-sm btn-danger">
                                    حذف
                                </button>
                            </form>

                            @if($c->deleted_at)
                                <form action="{{ route('customers.restore', $c->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success">
                                        استعادة
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">لا توجد بيانات.</td></tr>
                @endforelse
                </tbody>
            </table>

            {{ $customers->links() }}

        </div>
    </div>

</div>
@endsection
