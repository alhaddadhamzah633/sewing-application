@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">تعديل المورد</h3>

    <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>اسم المورد</label>
            <input type="text" name="name" class="form-control" value="{{ $supplier->name }}" required>
        </div>

        <div class="mb-3">
            <label>العنوان</label>
            <input type="text" name="address" class="form-control" value="{{ $supplier->address }}">
        </div>

        <div class="mb-3">
            <label>الموبايل</label>
            <input type="text" name="mobile" class="form-control" value="{{ $supplier->mobile }}">
        </div>

        <div class="mb-3">
            <label>الهاتف</label>
            <input type="text" name="phone" class="form-control" value="{{ $supplier->phone }}">
        </div>

        <div class="mb-3">
            <label>رقم الضريبة</label>
            <input type="text" name="tax_number" class="form-control" value="{{ $supplier->tax_number }}">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="active" class="form-check-input" id="active"
                   {{ $supplier->active ? 'checked' : '' }}>
            <label class="form-check-label" for="active">نشط</label>
        </div>

        <button class="btn btn-success">تحديث</button>

    </form>

</div>

@endsection
