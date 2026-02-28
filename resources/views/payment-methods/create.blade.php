@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">إضافة طريقة دفع</h3>

    <form action="{{ route('payment-methods.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>الاسم بالعربي</label>
            <input type="text" name="name_ar" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>الاسم بالإنجليزي</label>
            <input type="text" name="name_en" class="form-control">
        </div>

        <div class="mb-3">
            <label>النوع (اختياري)</label>
            <input type="text" name="type" class="form-control">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="active" class="form-check-input" id="activeCheck" checked>
            <label class="form-check-label" for="activeCheck">نشط</label>
        </div>

        <button class="btn btn-success">حفظ</button>

    </form>

</div>

@endsection
