@extends('layouts.app')

@section('content')
<div class="container">

    <h3 class="mb-4">إضافة خياط</h3>

    <form action="{{ route('tailors.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>اسم الخياط</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>الهاتف</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <div class="mb-3">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label>العنوان</label>
            <input type="text" name="address" class="form-control">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="active" id="active"
                   class="form-check-input" checked>
            <label class="form-check-label" for="active">نشط</label>
        </div>

        <button class="btn btn-success">حفظ</button>

    </form>

</div>
@endsection
