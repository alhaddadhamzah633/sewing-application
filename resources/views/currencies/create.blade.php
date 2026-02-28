@extends('layouts.app')

@section('title', 'إضافة عملة')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">إضافة عملة جديدة</h4>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('currencies.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">اسم العملة</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">كود العملة (مثال: YER)</label>
                        <input type="text" name="code" class="form-control" value="{{ old('code') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">رمز العملة (مثال: ر.ي ، $)</label>
                        <input type="text" name="symbol" class="form-control" value="{{ old('symbol') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">عملة محلية؟</label>
                        <select name="is_local" class="form-control">
                            <option value="1" {{ old('is_local', 0) == 1 ? 'selected' : '' }}>نعم</option>
                            <option value="0" {{ old('is_local', 0) == 0 ? 'selected' : '' }}>لا</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label d-block">عملة افتراضية للنظام؟</label>
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_default"
                                   value="1"
                                   id="is_default"
                                   {{ old('is_default') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_default">
                                اجعل هذه العملة الافتراضية للنظام
                            </label>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">الحالة</label>
                        <select name="active" class="form-control">
                            <option value="1" {{ old('active', 1) == 1 ? 'selected' : '' }}>مفعّل</option>
                            <option value="0" {{ old('active', 1) == 0 ? 'selected' : '' }}>معطّل</option>
                        </select>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary mt-3">
                    <i class="bi bi-save"></i> حفظ
                </button>

                <a href="{{ route('currencies.index') }}" class="btn btn-secondary mt-3">رجوع</a>

            </form>

        </div>
    </div>

</div>
@endsection
