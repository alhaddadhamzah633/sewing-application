@extends('layouts.app')

@section('title','تعديل شركة')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">تعديل الشركة</h3>

    <form action="{{ route('companies.update', $company) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">اسم الشركة</label>
            <input value="{{ old('name', $company->name) }}"
                   type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">الهاتف</label>
            <input value="{{ old('phone', $company->phone) }}"
                   type="text" name="phone" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input value="{{ old('email', $company->email) }}"
                   type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">العملة الافتراضية</label>
            <select name="currency_id" class="form-control" required>
                <option value="">اختر العملة...</option>
                @foreach($currencies as $currency)
                    <option value="{{ $currency->id }}"
                        {{ old('currency_id', $company->currency_id) == $currency->id ? 'selected' : '' }}>
                        {{ $currency->name }} ({{ $currency->code }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">الحالة</label>
            <select name="active" class="form-control">
                <option value="1" {{ old('active', $company->active) ? 'selected' : '' }}>نشطة</option>
                <option value="0" {{ !old('active', $company->active) ? 'selected' : '' }}>موقوفة</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">الشعار</label><br>
            @if($company->logo)
                <img src="{{ asset('company-logos/'.$company->logo) }}" width="80" class="mb-2">
            @endif
            <input type="file" name="logo" class="form-control">
        </div>

        <button class="btn btn-primary">تحديث</button>
        <a href="{{ route('companies.index') }}" class="btn btn-secondary">رجوع</a>

    </form>

</div>
@endsection
