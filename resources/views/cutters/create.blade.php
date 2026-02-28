@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>إضافة قصّاف جديد</h3>
    <hr>

    <form method="POST" action="{{ route('cutters.store') }}">
        @csrf

        <div class="mb-3">
            <label>الاسم</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>الهاتف</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <div class="mb-3">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label>العنوان</label>
            <textarea name="address" class="form-control"></textarea>
        </div>

        <button class="btn btn-success">حفظ</button>
        <a href="{{ route('cutters.index') }}" class="btn btn-secondary">رجوع</a>

    </form>

</div>
@endsection
