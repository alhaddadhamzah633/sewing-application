@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">إضافة مجموعة</h3>

    <form action="{{ route('item-groups.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>اسم المجموعة</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>الحساب المرتبط</label>
            <select name="account_id" class="form-select">
                <option value="">-- اختر الحساب الفرعي --</option>
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}">{{ $account->full_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="active" class="form-check-input" id="activeCheck" checked>
            <label class="form-check-label" for="activeCheck">مفعل</label>
        </div>

        <button class="btn btn-success">حفظ</button>
    </form>

</div>

@endsection
