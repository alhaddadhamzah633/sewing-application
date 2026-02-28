@extends('layouts.app')

@section('title','تعديل فرع')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">تعديل فرع</h3>

    <form action="{{ route('branches.update', $branch) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>رقم الفرع</label>
                <input name="branch_number" class="form-control" value="{{ $branch->branch_number }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>الاسم (عربي)</label>
                <input name="name_ar" class="form-control" value="{{ $branch->name_ar }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>الهاتف 1</label>
                <input name="phone_1" class="form-control" value="{{ $branch->phone_1 }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>تغيير الشعار</label>
                <input type="file" name="logo" class="form-control">

                @if($branch->logo_url)
                    <img src="{{ $branch->logo_url }}" width="60" class="mt-2">
                @endif
            </div>

        </div>

        <button class="btn btn-success">تحديث</button>
        <a href="{{ route('branches.index') }}" class="btn btn-secondary">رجوع</a>

    </form>
</div>
@endsection
