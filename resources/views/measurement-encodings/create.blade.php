@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">إضافة بند جديد</h3>

    <form action="{{ route('measurement-encodings.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>البند</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>الوصف</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>الترتيب</label>
            <input type="number" name="order" class="form-control">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="active" class="form-check-input" id="activeCheck" checked>
            <label class="form-check-label" for="activeCheck">نشط</label>
        </div>

        <button class="btn btn-success">حفظ</button>

    </form>

</div>

@endsection
