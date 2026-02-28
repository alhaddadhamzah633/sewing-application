@extends('layouts.app')

@section('title','تعديل صندوق')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">تعديل بيانات الصندوق/البنك</h3>

    <form action="{{ route('cashboxes.update', $cashbox->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">الاسم (عربي)</label>
                <input type="text" name="name" class="form-control" value="{{ $cashbox->name }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">الاسم (English)</label>
                <input type="text" name="name_en" class="form-control" value="{{ $cashbox->name_en }}">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">النوع</label>
                <select name="type" class="form-select">
                    <option value="cash"  {{ $cashbox->type=='cash' ? 'selected' : '' }}>صندوق</option>
                    <option value="bank"  {{ $cashbox->type=='bank' ? 'selected' : '' }}>بنك</option>
                    <option value="other" {{ $cashbox->type=='other' ? 'selected' : '' }}>غير ذلك</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">افتراضي؟</label>
                <select name="is_default" class="form-select">
                    <option value="0" {{ !$cashbox->is_default ? 'selected' : '' }}>لا</option>
                    <option value="1" {{ $cashbox->is_default ? 'selected' : '' }}>نعم</option>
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
                    <option value="1" {{ $cashbox->active ? 'selected' : '' }}>نشط</option>
                    <option value="0" {{ !$cashbox->active ? 'selected' : '' }}>موقوف</option>
                </select>
            </div>

        </div>

        <button class="btn btn-primary mt-3">تحديث</button>
        <a href="{{ route('cashboxes.index') }}" class="btn btn-secondary mt-3">رجوع</a>
    </form>

</div>
@endsection
