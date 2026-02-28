@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>تعديل بيانات موظف</h3>
    <hr>

    <form method="POST" action="{{ route('employees.update', $employee) }}">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>الاسم</label>
            <input type="text" name="name" value="{{ $employee->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>رقم الهاتف</label>
            <input type="text" name="phone" value="{{ $employee->phone }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" value="{{ $employee->email }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>العنوان</label>
            <textarea name="address" class="form-control">{{ $employee->address }}</textarea>
        </div>

        <button class="btn btn-success">تحديث</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">رجوع</a>

    </form>

</div>
@endsection
