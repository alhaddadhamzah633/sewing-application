@extends('layouts.app')

@section('content')
<div class="container mt-4">

<h3>إضافة نوع مصروف</h3>
<hr>

<form method="POST" action="{{ route('expense-types.store') }}">
    @csrf

    <div class="mb-3">
        <label>الاسم بالعربي</label>
        <input type="text" name="name_ar" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>الاسم بالإنجليزي</label>
        <input type="text" name="name_en" class="form-control">
    </div>
 <div class="mb-3">
        <label>الحساب المرتبط</label>
        <select name="account_id" class="form-control" required>
            <option value="">-- اختر الحساب --</option>
            @foreach($accounts as $acc)
                <option value="{{ $acc->id }}">
                    {{ $acc->full_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>ارتباط</label>

        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="link_to_cuttings">
            <label class="form-check-label">قصّافين</label>
        </div>

        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="link_to_tailors">
            <label class="form-check-label">خياطين</label>
        </div>

        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="link_to_employees">
            <label class="form-check-label">موظفين</label>
        </div>
    </div>

    <button class="btn btn-success">حفظ</button>
    <a href="{{ route('expense-types.index') }}" class="btn btn-secondary">رجوع</a>

</form>

</div>
@endsection
