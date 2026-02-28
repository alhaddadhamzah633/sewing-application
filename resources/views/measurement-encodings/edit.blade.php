@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">تعديل البند</h3>

    <form action="{{ route('measurement-encodings.update', $measurementEncoding) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>البند</label>
            <input type="text" name="name" class="form-control"
                   value="{{ $measurementEncoding->name }}" required>
        </div>

        <div class="mb-3">
            <label>الوصف</label>
            <textarea name="description" class="form-control">{{ $measurementEncoding->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>الترتيب</label>
            <input type="number" name="order" class="form-control"
                   value="{{ $measurementEncoding->order }}">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="active" class="form-check-input" id="activeCheck"
                   {{ $measurementEncoding->active ? 'checked' : '' }}>
            <label class="form-check-label" for="activeCheck">نشط</label>
        </div>

        <button class="btn btn-success">تحديث</button>

    </form>

</div>

@endsection
