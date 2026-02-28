@extends('layouts.app')

@section('title','إضافة بنوك/صندوق')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">إضافة  جديد</h3>

    <form action="{{ route('cashboxes.store') }}" method="POST">
        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">الاسم (عربي)</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">الاسم (English)</label>
                <input type="text" name="name_en" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">النوع</label>
                <select name="type" class="form-select" required>
                    <option value="cash">نقدا</option>
                    <option value="bank">بنك</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">افتراضي؟</label>
                <select name="is_default" class="form-select">
                    <option value="0">لا</option>
                    <option value="1">نعم</option>
                </select>
            </div>
<div class="form-group">
    <label for="account_id">الحساب المحاسبي</label>
    <select name="account_id" id="account_id" class="form-control">
        <option value="">-- بدون حساب --</option>
        @foreach($accounts as $account)
            <option value="{{ $account->id }}"
                {{ old('account_id', $cashbox->account_id ?? '') == $account->id ? 'selected' : '' }}>
                {{ $account->code }} - {{ $account->name }}
            </option>
        @endforeach
    </select>
</div>

            <div class="col-md-6 mb-3">
                <label class="form-label">الحالة</label>
                <select name="active" class="form-select">
                    <option value="1">نشط</option>
                    <option value="0">موقوف</option>
                </select>
            </div>

        </div>

        <button class="btn btn-primary mt-3">حفظ</button>
        <a href="{{ route('cashboxes.index') }}" class="btn btn-secondary mt-3">رجوع</a>
    </form>

</div>
@endsection
