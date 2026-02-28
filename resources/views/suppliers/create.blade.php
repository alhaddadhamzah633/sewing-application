@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">إضافة مورد</h3>

    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>اسم المورد</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>العنوان</label>
            <input type="text" name="address" class="form-control">
        </div>

        <div class="mb-3">
            <label>الموبايل</label>
            <input type="text" name="mobile" class="form-control">
        </div>

        <div class="mb-3">
            <label>الهاتف</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <div class="mb-3">
            <label>رقم الضريبة</label>
            <input type="text" name="tax_number" class="form-control">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="active" checked class="form-check-input" id="active">
            <label for="active" class="form-check-label">نشط</label>
        </div>

        <button class="btn btn-success">حفظ</button>

    </form>

</div>

@endsection
