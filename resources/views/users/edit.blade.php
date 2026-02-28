@extends('layouts.app')

@section('title','تعديل مستخدم')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">تعديل بيانات المستخدم: {{ $user->name }}</h3>

    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        @include('users._form', [
            'user'          => $user,
            'roles'         => $roles,
            'selectedRoles' => $selectedRoles,
        ])

        <button class="btn btn-primary">تحديث</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
