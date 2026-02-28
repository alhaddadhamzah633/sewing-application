@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>تعديل القصّاف</h3>
    <hr>

    <form method="POST" action="{{ route('cutters.update', $cutter) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>الاسم</label>
            <input type="text" name="name" class="form-control"
                   value="{{ $cutter->name }}" required>
        </div>

        <div class="mb-3">
            <label>الهاتف</label>
            <input type="text" name="phone" class="form-control"
                   value="{{ $cutter->phone }}">
        </div>

        <div class="mb-3">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control"
                   value="{{ $cutter->email }}">
        </div>

        <div class="mb-3">
            <label>العنوان</label>
            <textarea name="address" class="form-control">{{ $cutter->address }}</textarea>
        </div>

        <button class="btn btn-success">تحديث</button>
        <a href="{{ route('cutters.index') }}" class="btn btn-secondary">رجوع</a>

    </form>

</div>
@endsection
