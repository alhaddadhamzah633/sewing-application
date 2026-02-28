@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">إضافة صورة جديدة</h3>

    <form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>النموذج (model_id)</label>
            <input type="number" name="model_id" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>اسم الصورة</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>الصورة</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <button class="btn btn-success">حفظ</button>
    </form>

</div>

@endsection
