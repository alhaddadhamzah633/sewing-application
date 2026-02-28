@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">تعديل طريقة الدفع</h3>

    <form action="{{ route('payment-methods.update', $paymentMethod) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>الاسم بالعربي</label>
            <input type="text" name="name_ar" class="form-control"
                   value="{{ $paymentMethod->name_ar }}" required>
        </div>

        <div class="mb-3">
            <label>الاسم بالإنجليزي</label>
            <input type="text" name="name_en" class="form-control"
                   value="{{ $paymentMethod->name_en }}">
        </div>

        <div class="mb-3">
            <label>النوع</label>
            <input type="text" name="type" class="form-control"
                   value="{{ $paymentMethod->type }}">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="active" class="form-check-input"
                   id="activeCheck" {{ $paymentMethod->active ? 'checked' : '' }}>
            <label class="form-check-label" for="activeCheck">نشط</label>
        </div>

        <button class="btn btn-success">تحديث</button>

    </form>

</div>

@endsection
