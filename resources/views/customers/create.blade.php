@extends('layouts.app')

@section('title','إضافة عميل')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">إضافة عميل جديد</h4>

    <div class="card">
        <div class="card-body">

            <form method="POST" action="{{ route('customers.store') }}">
                @csrf

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label>اسم العميل</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>الهاتف</label>
                        <input type="text" name="phone" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>الإيميل</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>العنوان</label>
                        <input type="text" name="address" class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>الحالة</label>
                        <select name="active" class="form-control">
                            <option value="1">مفعل</option>
                            <option value="0">معطل</option>
                        </select>
                    </div>

                </div>

                <button class="btn btn-primary mt-3">حفظ</button>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary mt-3">رجوع</a>

            </form>

        </div>
    </div>

</div>
@endsection
