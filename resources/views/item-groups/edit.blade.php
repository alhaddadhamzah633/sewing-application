@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">تعديل مجموعة</h3>

    <form action="{{ route('item-groups.update', $itemGroup) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>اسم المجموعة</label>
            <input type="text" name="name" class="form-control" value="{{ $itemGroup->name }}" required>
        </div>

        <div class="mb-3">
            <label>الحساب المرتبط</label>
            <select name="account_id" class="form-select">
                <option value="">-- اختر الحساب الفرعي --</option>
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}" 
                        {{ $itemGroup->account_id == $account->id ? 'selected' : '' }}>
                        {{ $account->full_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="active" class="form-check-input" id="activeCheck"
                   {{ $itemGroup->active ? 'checked' : '' }}>
            <label class="form-check-label" for="activeCheck">مفعل</label>
        </div>

        <button class="btn btn-success">تحديث</button>
    </form>

</div>

@endsection
