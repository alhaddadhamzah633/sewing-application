@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>إضافة نوع تفصيل</h3>
    <hr>

    <form method="POST" action="{{ route('detail-types.store') }}">
        @csrf

        <div class="mb-3">
            <label>الاسم</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>الملاحظات</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>

        <button class="btn btn-success">حفظ</button>
        <a href="{{ route('detail-types.index') }}" class="btn btn-secondary">رجوع</a>

    </form>

</div>
@endsection
