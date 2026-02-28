@extends('layouts.app')

@section('title','إضافة شركة')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">إضافة شركة جديدة</h3>

    <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">اسم الشركة</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">الهاتف</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">العملة الافتراضية</label>
            <select name="currency_id" class="form-control" required>
                <option value="">اختر العملة...</option>
                @foreach($currencies as $currency)
                    <option value="{{ $currency->id }}"
                        {{ old('currency_id') == $currency->id ? 'selected' : '' }}>
                        {{ $currency->name }} ({{ $currency->code }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">الحالة</label>
            <select name="active" class="form-control">
                <option value="1" {{ old('active', 1) == 1 ? 'selected' : '' }}>نشطة</option>
                <option value="0" {{ old('active', 1) == 0 ? 'selected' : '' }}>موقوفة</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">الشعار</label>
            <input type="file" name="logo" class="form-control">
        </div>

        <button class="btn btn-success">حفظ</button>
        <a href="{{ route('companies.index') }}" class="btn btn-secondary">رجوع</a>
    </form>

</div>
@endsection
