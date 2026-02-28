@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">تعديل النموذج</h3>

    <form action="{{ route('model-types.update', $modelType) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>اسم النموذج</label>
            <input type="text" name="name" class="form-control" value="{{ $modelType->name }}" required>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="active" class="form-check-input" id="activeCheck"
                {{ $modelType->active ? 'checked' : '' }}>
            <label class="form-check-label" for="activeCheck">نشط</label>
        </div>

        <button class="btn btn-success">تحديث</button>

    </form>

</div>

@endsection
