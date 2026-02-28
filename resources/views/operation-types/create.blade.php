@extends('layouts.app')

@section('content')
<div class="container mt-4">

<h3>إضافة نوع عملية</h3>
<hr>

<form method="POST" action="{{ route('operation-types.store') }}">
    @csrf

    <div class="mb-3">
        <label>الاسم</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>الاسم البرمجي للموديل (model name)</label>
        <input type="text" name="model_name" class="form-control" required>
        <small class="text-muted">مثال: Invoice, Expense, Salary</small>
    </div>

    <div class="mb-3">
        <label>الوصف</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <input type="checkbox" name="active" checked>
        <label>نشط</label>
    </div>

    <button class="btn btn-success">حفظ</button>
    <a href="{{ route('operation-types.index') }}" class="btn btn-secondary">رجوع</a>
</form>

</div>
@endsection
