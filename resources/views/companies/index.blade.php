@extends('layouts.app')

@section('title','الشركات')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>قائمة الشركات</h3>
        <a href="{{ route('companies.create') }}" class="btn btn-primary">إضافة شركة</a>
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
                <th>البريد الإلكتروني</th>
                <th>العملة الافتراضية</th>
                <th>الشعار</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>

        @forelse($companies as $company)
            <tr>
                <td>{{ $company->id }}</td>
                <td>{{ $company->name }}</td>
                <td>{{ $company->phone }}</td>
                <td>{{ $company->email }}</td>
                <td>
                    @if($company->currency)
                        {{ $company->currency->name }}
                        ({{ $company->currency->code }})
                    @else
                        —
                    @endif
                </td>
                <td>
                    @if($company->logo)
                        <img src="{{ asset('company-logos/'.$company->logo) }}"
                             width="45" height="45" style="object-fit:cover;">
                    @else
                        —
                    @endif
                </td>
                <td>
                    @if($company->active)
                        <span class="badge bg-success">نشطة</span>
                    @else
                        <span class="badge bg-danger">موقوفة</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('companies.edit', $company) }}"
                       class="btn btn-sm btn-warning">تعديل</a>

                    <form action="{{ route('companies.destroy', $company) }}"
                          method="POST"
                          style="display:inline-block"
                          onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8">لا توجد شركات.</td></tr>
        @endforelse

        </tbody>
    </table>

    {{ $companies->links() }}
</div>
@endsection
