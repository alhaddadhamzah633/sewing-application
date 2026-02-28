@extends('layouts.app')

@section('title', 'أنواع الحسابات')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>أنواع الحسابات المالية</h4>
        <a href="{{ route('account-types.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> إضافة نوع حساب
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            حدثت أخطاء أثناء العملية.
        </div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered text-center align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم النوع</th>
                        <th>طبيعة الحساب</th>
                        <th>الوصف</th>
                        <th>الحالة</th>
                        <th width="210">إجراءات</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($accountTypes as $type)
                    <tr>
                        <td>{{ $type->id }}</td>
                        <td>{{ $type->name }}</td>
                        <td>
                            @if($type->nature === 'debit')
                                <span class="badge bg-info">مدين</span>
                            @else
                                <span class="badge bg-warning text-dark">دائن</span>
                            @endif
                        </td>
                        <td class="text-start">
                            {{ \Illuminate\Support\Str::limit($type->description, 80) }}
                        </td>
                        <td>
                            @if($type->active)
                                <span class="badge bg-success">مفعّل</span>
                            @else
                                <span class="badge bg-danger">معطّل</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('account-types.edit', $type->id) }}"
                               class="btn btn-sm btn-warning">
                                تعديل
                            </a>

                            <form action="{{ route('account-types.destroy', $type->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('هل تريد حذف نوع الحساب؟')">
                                    حذف
                                </button>
                            </form>

                            @if($type->deleted_at)
                                <form action="{{ route('account-types.restore', $type->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf

                                    <button type="submit" class="btn btn-sm btn-success">
                                        استعادة
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">لا توجد بيانات لأنواع الحسابات.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $accountTypes->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
