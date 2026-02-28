@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">تعديل الصورة</h3>

    <form action="{{ route('images.update', $image) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>اسم الصورة</label>
            <input type="text" name="name" value="{{ $image->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>الصورة الحالية:</label><br>
            <img src="{{ asset($image->path) }}" width="90">
        </div>

        <div class="mb-3">
            <label>رفع صورة جديدة (اختياري)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-success">تحديث</button>
    </form>

</div>

@endsection
