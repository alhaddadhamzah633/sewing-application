@extends('layouts.app')

@section('content')
<div class="container">

    <h3 class="mb-4">تعديل الخياط</h3>

    <form action="{{ route('tailors.update', $tailor) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>اسم الخياط</label>
            <input type="text" name="name" class="form-control"
                   value="{{ $tailor->name }}" required>
        </div>

        <div class="mb-3">
            <label>الهاتف</label>
            <input type="text" name="phone" class="form-control"
                   value="{{ $tailor->phone }}">
        </div>

        <div class="mb-3">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control"
                   value="{{ $tailor->email }}">
        </div>

        <div class="mb-3">
            <label>العنوان</label>
            <input type="text" name="address" class="form-control"
                   value="{{ $tailor->address }}">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="active" id="active"
                   class="form-check-input" {{ $tailor->active ? 'checked' : '' }}>
            <label class="form-check-label" for="active">نشط</label>
        </div>

        <button class="btn btn-success">تحديث</button>

    </form>

</div>
@endsection
