@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>تعديل نوع تفصيل</h3>
    <hr>

    <form method="POST" action="{{ route('detail-types.update', $detailType) }}">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>الاسم</label>
            <input type="text" name="name"
                   value="{{ $detailType->name }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>الملاحظات</label>
            <textarea name="notes" class="form-control">{{ $detailType->notes }}</textarea>
        </div>

        <button class="btn btn-success">تحديث</button>
        <a href="{{ route('detail-types.index') }}" class="btn btn-secondary">رجوع</a>

    </form>

</div>
@endsection
