@extends('layouts.app')

@section('title','تعديل عميل')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">تعديل بيانات العميل</h4>

    <div class="card">
        <div class="card-body">

            <form method="POST" action="{{ route('customers.update',$customer->id) }}">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label>اسم العميل</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ $customer->name }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>الهاتف</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ $customer->phone }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>الإيميل</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ $customer->email }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>العنوان</label>
                        <input type="text" name="address" class="form-control"
                               value="{{ $customer->address }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>الحالة</label>
                        <select name="active" class="form-control">
                            <option value="1" {{ $customer->active ? 'selected' : '' }}>مفعل</option>
                            <option value="0" {{ !$customer->active ? 'selected' : '' }}>معطل</option>
                        </select>
                    </div>

                </div>

                <button class="btn btn-primary mt-3">تحديث</button>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary mt-3">رجوع</a>

            </form>

        </div>
    </div>

</div>
@endsection
