@extends('layouts.app')

@section('title','فرع جديد')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">إضافة فرع جديد</h3>

    <form action="{{ route('branches.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>رقم الفرع</label>
                <input name="branch_number" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>الاسم (عربي)</label>
                <input name="name_ar" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>الهاتف 1</label>
                <input name="phone_1" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>الشعار (Logo)</label>
                <input type="file" name="logo" class="form-control">
            </div>

        </div>

        <button class="btn btn-success">حفظ</button>
        <a href="{{ route('branches.index') }}" class="btn btn-secondary">رجوع</a>

    </form>
</div>
@endsection
