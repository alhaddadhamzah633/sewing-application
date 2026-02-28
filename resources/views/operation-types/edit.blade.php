@extends('layouts.app')

@section('content')
<div class="container mt-4">

<h3>تعديل نوع العملية</h3>
<hr>

<form method="POST" action="{{ route('operation-types.update', $operationType) }}">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>الاسم</label>
        <input type="text" name="name" class="form-control"
               value="{{ $operationType->name }}" required>
    </div>

    <div class="mb-3">
        <label>الاسم البرمجي للموديل</label>
        <input type="text" name="model_name" class="form-control"
               value="{{ $operationType->model_name }}" required>
    </div>

    <div class="mb-3">
        <label>الوصف</label>
        <textarea name="description" class="form-control">{{ $operationType->description }}</textarea>
    </div>

    <div class="mb-3">
        <input type="checkbox" name="active"
               {{ $operationType->active ? 'checked' : '' }}>
        <label>نشط</label>
    </div>

    <button class="btn btn-success">تحديث</button>
    <a href="{{ route('operation-types.index') }}" class="btn btn-secondary">رجوع</a>
</form>

</div>
@endsection
