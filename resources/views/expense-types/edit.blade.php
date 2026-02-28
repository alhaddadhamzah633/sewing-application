@extends('layouts.app')

@section('content')
<div class="container mt-4">

<h3>تعديل نوع المصروف</h3>
<hr>

<form method="POST" action="{{ route('expense-types.update', $expenseType) }}">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>الاسم بالعربي</label>
        <input type="text" name="name_ar" class="form-control" value="{{ $expenseType->name_ar }}" required>
    </div>

    <div class="mb-3">
        <label>الاسم بالإنجليزي</label>
        <input type="text" name="name_en" class="form-control" value="{{ $expenseType->name_en }}">
    </div>
 <div class="mb-3">
        <label>الحساب المرتبط</label>
        <select name="account_id" class="form-control" required>
            <option value="">-- اختر الحساب --</option>
            @foreach($accounts as $acc)
                <option value="{{ $acc->id }}" 
                    {{ $expenseType->account_id == $acc->id ? 'selected' : '' }}>
                    {{ $acc->full_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>ارتباط</label>

        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="link_to_cuttings"
                   {{ $expenseType->link_to_cuttings ? 'checked' : '' }}>
            <label class="form-check-label">قصّافين</label>
        </div>

        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="link_to_tailors"
                   {{ $expenseType->link_to_tailors ? 'checked' : '' }}>
            <label class="form-check-label">خياطين</label>
        </div>

        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="link_to_employees"
                   {{ $expenseType->link_to_employees ? 'checked' : '' }}>
            <label class="form-check-label">موظفين</label>
        </div>
    </div>

    <div class="mb-3">
        <label>نشط</label>
        <input class="form-check-input" type="checkbox" name="active"
               {{ $expenseType->active ? 'checked' : '' }}>
    </div>

    <button class="btn btn-success">تحديث</button>
    <a href="{{ route('expense-types.index') }}" class="btn btn-secondary">رجوع</a>

</form>

</div>
@endsection
