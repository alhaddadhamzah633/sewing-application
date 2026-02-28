@extends('layouts.app')

@section('title','إضافة مستخدم')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">إضافة مستخدم جديد</h3>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        @include('users._form', [
            'user'          => $user,
            'roles'         => $roles,
            'selectedRoles' => $selectedRoles,
        ])

        <button class="btn btn-primary">حفظ</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
