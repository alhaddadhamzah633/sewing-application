@extends('layouts.app')

@section('title','المستخدمون')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>قائمة المستخدمين</h3>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            مستخدم جديد
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>رقم الهاتف</th>
                <th>البريد الإلكتروني</th>
                <th>الحالة</th>
                <th>الأدوار</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->phone }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->active ? 'نشط' : 'موقوف' }}</td>
                <td>
                    @foreach($user->roles as $role)
                        <span class="badge bg-secondary">{{ $role->RoleName }}</span>
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning">
                        تعديل
                    </a>

                    <form action="{{ route('users.destroy', $user) }}"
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
            <tr>
                <td colspan="7">لا توجد سجلات مستخدمين.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $users->links() }}
</div>
@endsection
